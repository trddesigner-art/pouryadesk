<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'includes/db.php';
require_once 'includes/sms.php';


$current_user_id = $_SESSION['user_id'] ?? 0;
$role_name = $_SESSION['role_name'] ?? '';
$is_admin = ($role_name === 'super_admin' || $role_name === 'manager');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $is_admin && isset($_POST['action'], $_POST['leave_id'])) {
    $leave_id = (int)$_POST['leave_id'];
    $action = $_POST['action'];

    if ($action === 'approve' || $action === 'reject') {
        $status = ($action === 'approve') ? 'approved' : 'rejected';

        // اطلاعات مرخصی و موبایل کارمند را قبل از UPDATE می‌گیریم
        $leave_stmt = $pdo->prepare("
            SELECT lr.*, u.full_name, u.mobile
            FROM leave_requests lr
            JOIN users u ON lr.user_id = u.id
            WHERE lr.id = ?
        ");
        $leave_stmt->execute([$leave_id]);
        $leave_info = $leave_stmt->fetch();

        $stmt = $pdo->prepare("UPDATE leave_requests SET status = ? WHERE id = ? AND status = 'pending'");
        $stmt->execute([$status, $leave_id]);

        // پیامک نتیجه فقط اگر وضعیت واقعاً تغییر کرده باشد
        if ($stmt->rowCount() > 0 && !empty($leave_info['mobile'])) {
            $result_text = ($status === 'approved') ? 'تأیید شد' : 'رد شد';

            $sms_text = "نتیجه درخواست مرخصی شما\n"
                . "وضعیت: {$result_text}\n"
                . "تاریخ: {$leave_info['start_date']}";

            if (
                !empty($leave_info['end_date']) &&
                $leave_info['end_date'] !== $leave_info['start_date'] &&
                empty($leave_info['is_hourly'])
            ) {
                $sms_text .= " تا {$leave_info['end_date']}";
            }

            sendSms($leave_info['mobile'], $sms_text);
        }
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM leave_requests WHERE id = ?");
        $stmt->execute([$leave_id]);
    }

    header("Location: leave-list.php");
    exit;
}

if ($is_admin) {
    $stmt = $pdo->query("
        SELECT lr.*, u.full_name, u.personnel_code 
        FROM leave_requests lr
        JOIN users u ON lr.user_id = u.id
        ORDER BY lr.id DESC
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT lr.*, u.full_name, u.personnel_code 
        FROM leave_requests lr
        JOIN users u ON lr.user_id = u.id
        WHERE lr.user_id = ?
        ORDER BY lr.id DESC
    ");
    $stmt->execute([$current_user_id]);
}
$leaves = $stmt->fetchAll();

function jalaliOrdinal($date) {
    $p = explode('/', trim((string)$date));
    if (count($p) !== 3) return 0;
    [$y, $m, $d] = [(int)$p[0], (int)$p[1], (int)$p[2]];
    $days = 0;
    for ($yy = 1300; $yy < $y; $yy++) {
        $days += in_array($yy % 33, [1,5,9,13,17,22,26,30]) ? 366 : 365;
    }
    $months = [31,31,31,31,31,31,30,30,30,30,30];
    for ($mm = 1; $mm < $m; $mm++) $days += $months[$mm-1];
    return $days + $d;
}

function leaveDays($leave) {
    $end = !empty($leave['end_date']) ? $leave['end_date'] : $leave['start_date'];
    return max(1, jalaliOrdinal($end) - jalaliOrdinal($leave['start_date']) + 1);
}

// ساعت مرخصی روزانه: شنبه تا چهارشنبه ۸، پنجشنبه ۶، جمعه ۰
// 1403/01/01 چهارشنبه = پنجشنبه نیست؛ مبنا: اختلاف روز نسبت به چهارشنبه
function dailyLeaveHours($start, $end) {
    $s = jalaliOrdinal($start); $e = jalaliOrdinal($end);
    if ($s <= 0 || $e < $s) return 0;
    $anchor = jalaliOrdinal('1403/01/01'); // چهارشنبه
    $hours = 0;
    for ($o = $s; $o <= $e; $o++) {
        $diff = ($o - $anchor) % 7; if ($diff < 0) $diff += 7;
        // 0=چهارشنبه،1=پنجشنبه،2=جمعه،3=شنبه،4=یکشنبه،5=دوشنبه،6=سه‌شنبه
        if ($diff === 1) $hours += 6;
        elseif ($diff === 2) $hours += 0;
        else $hours += 8;
    }
    return $hours;
}

// حقوق کاربر فعلی
$salary_stmt = $pdo->prepare("SELECT monthly_salary FROM users WHERE id = ?");
$salary_stmt->execute([$current_user_id]);
$monthly_salary = (float)($salary_stmt->fetchColumn() ?: 0);

// آمار: فقط مرخصی تأییدشدهٔ استحقاقی (daily/hourly)
$total_allowed_days = 26;
$weekly_work_hours = 46; // شنبه تا چهارشنبه ۸ ساعت + پنجشنبه ۶ ساعت
$average_workday_hours = $weekly_work_hours / 6;
$total_allowed_hours = $total_allowed_days * $average_workday_hours;

$used_daily_days = 0;
$used_hourly_minutes = 0;
$used_entitlement_hours = 0;

$stat_stmt = $pdo->prepare("SELECT type, is_hourly, start_time, end_time, start_date, end_date FROM leave_requests WHERE user_id = ? AND status = 'approved'");
$stat_stmt->execute([$current_user_id]);
foreach ($stat_stmt->fetchAll() as $l) {
    if (!in_array($l['type'], ['daily','hourly'], true)) continue;
    if ($l['is_hourly'] == 1 && !empty($l['start_time']) && !empty($l['end_time'])) {
        $diff = strtotime($l['end_time']) - strtotime($l['start_time']);
        if ($diff > 0) {
            $used_hourly_minutes += round($diff / 60);
            $used_entitlement_hours += round($diff / 60) / 60;
        }
    } elseif ($l['type'] === 'daily') {
        $used_daily_days += leaveDays($l);
        $used_entitlement_hours += dailyLeaveHours($l['start_date'], $l['end_date'] ?: $l['start_date']);
    }
}

$remaining_hours = max(0, $total_allowed_hours - $used_entitlement_hours);
$remaining_days = floor($remaining_hours / $average_workday_hours);
$remaining_extra_hours = $remaining_hours - ($remaining_days * $average_workday_hours);

$average_monthly_work_hours = $weekly_work_hours * 52 / 12;
$hourly_value = $monthly_salary / $average_monthly_work_hours;
$remaining_leave_value = $remaining_hours * $hourly_value;
$used_hours = (int)floor($used_hourly_minutes / 60);
$used_remaining_mins = (int)($used_hourly_minutes % 60);


// نمایش مانده به‌صورت تقریبی برحسب روز کاری میانگین
$remaining_display_days = floor($remaining_hours / $average_workday_hours);
$remaining_display_hours = round($remaining_hours - ($remaining_display_days * $average_workday_hours));

?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لیست مرخصی‌ها - کارپرداز</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/leave-list.css">
    <style>
        .emp-stats-grid { display: flex; gap: 15px; margin-bottom: 25px; flex-wrap: wrap; }
        .emp-stat-card { flex: 1; min-width: 180px; background: #fff; padding: 15px; border-radius: 8px; border-top: 4px solid #72b8df; box-shadow: 0 2px 6px rgba(0,0,0,0.05); text-align: center; }
        .emp-stat-card h4 { margin: 0 0 10px 0; color: #666; font-size: 0.9rem; }
        .emp-stat-card .val { font-size: 1.3rem; font-weight: bold; color: #8b6248; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .btn-edit { display:inline-block; background:#72b8df; color:#fff; padding:4px 10px; border-radius:4px; text-decoration:none; font-size:0.8rem; }
        .btn-delete { background:#fee2e2; color:#991b1b; border:none; padding:4px 10px; border-radius:4px; font-size:0.8rem; cursor:pointer; }
        .btn-action { padding:4px 10px; border-radius:4px; font-size:0.8rem; cursor:pointer; border:1px solid #cbd5e1; background:#fff; }
    </style>
</head>
<body>

<body>
<?php include 'includes/sidebar.php'; ?>
    <div class="dashboard-container">

    <div class="dashboard-container">
        <main class="main-content">
            <header class="top-header">
                <h1><?php echo $is_admin ? 'مدیریت و لیست کل مرخصی‌ها' : 'گزارش و لیست مرخصی‌های من'; ?></h1>
            </header>

            <?php if (!$is_admin): ?>
                <div class="emp-stats-grid">
                    <div class="emp-stat-card">
                        <h4>سقف مرخصی سالانه</h4>
                        <div class="val"><?php echo $total_allowed_days; ?> روز</div>
                    </div>
                    <div class="emp-stat-card">
                        <h4>مرخصی روزانه مصرف‌شده</h4>
                        <div class="val"><?php echo $used_daily_days; ?> روز</div>
                    </div>
                    <div class="emp-stat-card">
                        <h4>مرخصی ساعتی مصرف‌شده</h4>
                        <div class="val"><?php echo $used_hours . ' س ' . ($used_remaining_mins > 0 ? $used_remaining_mins . ' د' : ''); ?></div>
                    </div>
                    <div class="emp-stat-card" style="border-top-color: #28a745;">
                        <h4>مانده مرخصی استحقاقی</h4>
                        <div class="val" style="color: #28a745;">
                            <?php echo $remaining_days . ' روز'; ?>
                            <?php if ($remaining_extra_hours > 0): ?>و <?php echo (int)$remaining_extra_hours; ?> ساعت<?php endif; ?>
                        </div>
                    </div>
                    <div class="emp-stat-card" style="border-top-color: #d4a017;">
                        <h4>ارزش تقریبی مانده مرخصی</h4>
                        <div class="val"><?php echo number_format(round($remaining_leave_value)); ?> تومان</div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ردیف</th>
                            <?php if ($is_admin): ?><th>نام کارمند</th><?php endif; ?>
                            <th>نوع مرخصی</th>
                            <th>تاریخ</th>
                            <th>زمان / ساعت</th>
                            <th>توضیحات</th>
                            <th>وضعیت</th>
                            <?php if ($is_admin): ?><th>عملیات</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($leaves) > 0): ?>
                            <?php foreach ($leaves as $idx => $leave): ?>
                                <tr>
                                    <td><?php echo $idx + 1; ?></td>
                                    <?php if ($is_admin): ?>
                                        <td><?php echo htmlspecialchars($leave['full_name']); ?></td>
                                    <?php endif; ?>
                                    <td>
                                        <?php
                                            $types = ['daily'=>'روزانه (استحقاقی)','hourly'=>'ساعتی','sick'=>'روزانه (استعلاجی)','mission'=>'ماموریت'];
                                            echo $types[$leave['type']] ?? htmlspecialchars($leave['type']);
                                        ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($leave['start_date']); ?>
                                        <?php if (!empty($leave['end_date']) && $leave['end_date'] !== $leave['start_date'] && !$leave['is_hourly']): ?>
                                            تا <?php echo htmlspecialchars($leave['end_date']); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                            if ($leave['is_hourly']) {
                                                echo htmlspecialchars($leave['start_time'] . ' تا ' . $leave['end_time']);
                                            } else {
                                                echo leaveDays($leave) . ' روز';
                                            }
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($leave['description'] ?: '-'); ?></td>
                                    <td>
                                        <?php
                                            $status_texts = ['approved'=>'تأیید شده','pending'=>'در انتظار','rejected'=>'رد شده'];
                                            $status_label = $status_texts[$leave['status']] ?? $leave['status'];
                                            $status_class = ($leave['status'] === 'approved') ? 'badge badge-success'
                                                        : (($leave['status'] === 'rejected') ? 'badge badge-danger' : 'badge badge-warning');
                                        ?>
                                        <span class="<?php echo $status_class; ?>"><?php echo htmlspecialchars($status_label); ?></span>
                                    </td>
                                    <?php if ($is_admin): ?>
                                        <td>
                                            <?php if ($leave['status'] === 'pending'): ?>
                                                <form method="POST" style="display:inline;">
                                                    <input type="hidden" name="leave_id" value="<?php echo (int)$leave['id']; ?>">
                                                    <button type="submit" name="action" value="approve" class="btn-action">تأیید</button>
                                                    <button type="submit" name="action" value="reject" class="btn-action">رد</button>
                                                </form>
                                            <?php else: ?>—<?php endif; ?>

                                            <a class="btn-edit" href="leave-edit.php?id=<?php echo (int)$leave['id']; ?>">ویرایش</a>

                                            <form method="POST" style="display:inline;" onsubmit="return confirm('این مرخصی حذف شود؟');">
                                                <input type="hidden" name="leave_id" value="<?php echo (int)$leave['id']; ?>">
                                                <button type="submit" name="action" value="delete" class="btn-delete">حذف</button>
                                            </form>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?php echo $is_admin ? '8' : '6'; ?>" style="text-align: center; color: #888;">موردی یافت نشد.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
