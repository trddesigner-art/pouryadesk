
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$is_admin = in_array($_SESSION['role_name'] ?? '', ['super_admin', 'manager'], true);
if (!$is_admin) {
    header('Location: index.php');
    exit;
}



require_once 'includes/db.php';
require_once 'includes/sidebar.php';

$role_name = $_SESSION['role_name'] ?? '';
$is_admin = ($role_name === 'super_admin' || $role_name === 'manager');
if (!$is_admin) { header('Location: index.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: leave-list.php'); exit; }

$stmt = $pdo->prepare("SELECT lr.*, u.full_name FROM leave_requests lr JOIN users u ON lr.user_id = u.id WHERE lr.id = ?");
$stmt->execute([$id]);
$leave = $stmt->fetch();
if (!$leave) { header('Location: leave-list.php'); exit; }

$message = ''; $message_type = '';

function jalaliOrdinal($date) {
    $p = explode('/', trim((string)$date));
    if (count($p) !== 3) return 0;
    [$y,$m,$d] = [(int)$p[0],(int)$p[1],(int)$p[2]];
    $days = 0;
    for ($yy = 1300; $yy < $y; $yy++) $days += in_array($yy % 33, [1,5,9,13,17,22,26,30]) ? 366 : 365;
    $months = [31,31,31,31,31,31,30,30,30,30,30];
    for ($mm = 1; $mm < $m; $mm++) $days += $months[$mm-1];
    return $days + $d;
}
function normalizeDate($d) {
    $d = str_replace(['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'], ['0','1','2','3','4','5','6','7','8','9'], trim($d));
    $p = explode('/', $d);
    if (count($p) !== 3) return '';
    return sprintf('%04d/%02d/%02d', (int)$p[0], (int)$p[1], (int)$p[2]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? 'daily';
    $is_hourly = (($type === 'hourly') ? 1 : 0);
    $start_date = normalizeDate($_POST['start_date'] ?? '');
    $end_date = normalizeDate($_POST['end_date'] ?? '');
    if (!$end_date) $end_date = $start_date;
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'pending';
    if (!in_array($type, ['daily','hourly','sick','mission'], true)) $type = 'daily';
    if (!in_array($status, ['approved','pending','rejected'], true)) $status = $leave['status'];

    $sOrd = jalaliOrdinal($start_date); $eOrd = jalaliOrdinal($end_date);
    if ($sOrd <= 0 || $eOrd < $sOrd) {
        $message = 'تاریخ‌ها نامعتبر است. قالب درست: 1405/10/19'; $message_type = 'error';
    } elseif ($is_hourly && (empty($start_time) || empty($end_time) || strtotime($end_time) <= strtotime($start_time))) {
        $message = 'در مرخصی ساعتی، ساعت پایان باید بعد از ساعت شروع باشد.'; $message_type = 'error';
    } else {
        if (!$is_hourly) { $start_time = null; $end_time = null; }
        $duration = $eOrd - $sOrd + 1;
        $upd = $pdo->prepare("UPDATE leave_requests SET type=?, is_hourly=?, start_date=?, end_date=?, start_time=?, end_time=?, duration=?, description=?, status=? WHERE id=?");
        $upd->execute([$type, $is_hourly, $start_date, $end_date, $start_time, $end_time, $duration, $description, $status, $id]);
        header('Location: leave-list.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<title>ویرایش مرخصی</title>
<link rel="stylesheet" href="css/style.css">
<style>
    .main-content{margin-right:250px;padding:30px}
    .form-card{background:#fff;padding:25px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,.05);max-width:600px}
    .form-group{margin-bottom:15px}
    .form-group label{display:block;margin-bottom:5px;font-weight:600;font-size:13px}
    .form-group input,.form-group select,.form-group textarea{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;font-family:inherit}
    .btn-submit{background:#72b8df;color:#fff;border:none;padding:10px 20px;border-radius:6px;font-weight:600;cursor:pointer}
    .alert{padding:10px 15px;border-radius:6px;margin-bottom:20px;font-size:13px}
    .alert.error{background:#fee2e2;color:#991b1b}
</style>
</head>
<body>
<div class="main-content">
    <h2>ویرایش مرخصی — <?php echo htmlspecialchars($leave['full_name']); ?></h2>
    <?php if ($message): ?><div class="alert <?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>نوع مرخصی:</label>
                <select name="type" id="type" onchange="toggleHourly()">
                    <?php foreach (['daily'=>'روزانه (استحقاقی)','hourly'=>'ساعتی','sick'=>'روزانه (استعلاجی)','mission'=>'ماموریت'] as $v=>$t): ?>
                        <option value="<?php echo $v; ?>" <?php echo $leave['type']===$v?'selected':''; ?>><?php echo $t; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>تاریخ شروع (شمسی):</label><input type="text" name="start_date" dir="ltr" value="<?php echo htmlspecialchars($leave['start_date']); ?>" required></div>
            <div class="form-group"><label>تاریخ پایان (شمسی):</label><input type="text" name="end_date" dir="ltr" value="<?php echo htmlspecialchars($leave['end_date'] ?: $leave['start_date']); ?>" required></div>
            <div class="form-group" id="hourly-start" style="display:none"><label>ساعت شروع:</label><input type="time" name="start_time" value="<?php echo htmlspecialchars($leave['start_time'] ?? ''); ?>"></div>
            <div class="form-group" id="hourly-end" style="display:none"><label>ساعت پایان:</label><input type="time" name="end_time" value="<?php echo htmlspecialchars($leave['end_time'] ?? ''); ?>"></div>
            <div class="form-group">
                <label>وضعیت:</label>
                <select name="status">
                    <?php foreach (['approved'=>'تأیید شده','pending'=>'در انتظار','rejected'=>'رد شده'] as $v=>$t): ?>
                        <option value="<?php echo $v; ?>" <?php echo $leave['status']===$v?'selected':''; ?>><?php echo $t; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>توضیحات:</label><textarea name="description"><?php echo htmlspecialchars($leave['description'] ?? ''); ?></textarea></div>
            <button type="submit" class="btn-submit">ذخیره تغییرات</button>
            <a href="leave-list.php" style="background:#e2e8f0;color:#334155;padding:10px 20px;border-radius:6px;text-decoration:none;font-weight:600;display:inline-flex;margin-right:10px">بازگشت</a>
        </form>
    </div>
</div>
<script>
function toggleHourly(){
    var h = document.getElementById('type').value === 'hourly';
    document.getElementById('hourly-start').style.display = h ? 'block' : 'none';
    document.getElementById('hourly-end').style.display = h ? 'block' : 'none';
}
toggleHourly();
</script>
</body>
</html>
