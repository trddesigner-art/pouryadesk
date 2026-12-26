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

// پردازش ویرایش / ذخیره فرم و هر header() دیگری باید همین‌جا، قبل از سایدبار باشد

include 'includes/sidebar.php';
?>


// دریافت لیست تمام کارمندان برای منوی فیلتر
$empStmt = $pdo->query("SELECT id, personnel_code, full_name FROM users ORDER BY full_name ASC");
$all_employees = $empStmt->fetchAll();

// گرفتن شناسه کارمند انتخاب‌شده (اگر انتخاب نشده باشد، اولین کارمند را پیش‌فرض می‌گذارد)
$selected_user_id = $_GET['user_id'] ?? ($all_employees[0]['id'] ?? 0);

// دریافت مرخصی‌های فقط همان کارمند انتخاب‌شده
$query = "
    SELECT lr.*, u.full_name, u.personnel_code 
    FROM leave_requests lr
    JOIN users u ON lr.user_id = u.id
    WHERE lr.user_id = ?
    ORDER BY lr.id DESC
";
$stmt = $pdo->prepare($query);
$stmt->execute([$selected_user_id]);
$reports = $stmt->fetchAll();

// نام کارمند انتخاب‌شده
$selected_emp_name = '';
foreach ($all_employees as $emp) {
    if ($emp['id'] == $selected_user_id) {
        $selected_emp_name = $emp['full_name'];
        break;
    }
}

// متغیرهای محاسبه آمار اختصاصی همان کارمند
$total_hourly_minutes = 0;
$total_daily_days = 0;

foreach ($reports as $item) {
    if ($item['is_hourly'] == 1 && !empty($item['start_time']) && !empty($item['end_time'])) {
        $start = strtotime($item['start_time']);
        $end   = strtotime($item['end_time']);
        if ($end > $start) {
            $total_hourly_minutes += ($end - $start) / 60;
        }
    } else {
        $total_daily_days += 1;
    }
}

$hourly_hours = floor($total_hourly_minutes / 60);
$hourly_remaining_minutes = $total_hourly_minutes % 60;
$total_all_hours = round(($total_hourly_minutes / 60) + ($total_daily_days * 8), 1);
?>




<?php $currentPage = 'exit_reports'; ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>گزارش خروج - کارپرداز</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/exit-reports.css">
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <header class="topbar">
            <div class="search-box">
                <input type="search" placeholder="جستجو در گزارش خروج...">
            </div>

            <div class="user-profile">
                <span>مدیر سیستم</span>
                <div class="user-avatar">م</div>
            </div>
        </header>

        <section class="dashboard">
            <div class="page-header">
                <h1>گزارش خروج و تردد پرسنل</h1>
                <button class="btn btn-secondary" onclick="window.print()">چاپ / خروجی گزارش</button>
            </div>
            

            <div class="stats">
                <article class="stat-card">
                    <span class="stat-title">خروج‌های ثبت‌شده امروز</span>
                    <strong>۸ نفر</strong>
                </article>

                <article class="stat-card">
                    <span class="stat-title">مرخصی ساعتی فعال</span>
                    <strong>۳ نفر</strong>
                </article>

                <article class="stat-card">
                    <span class="stat-title">ماموریت روزانه</span>
                    <strong>۵ نفر</strong>
                </article>
            </div>

            <div class="panel">
<form method="GET" action="" class="filter-bar" style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px; flex-wrap: wrap;">
    <div class="form-group" style="margin-bottom: 0;">
        <label for="user_id" style="font-weight: bold; margin-left: 5px;">انتخاب :</label>
        <select name="user_id" id="user_id" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #ccc; font-family: inherit;">
            <?php foreach ($all_employees as $emp): ?>
                <option value="<?php echo $emp['id']; ?>" <?php echo ($selected_user_id == $emp['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($emp['full_name']) . ' (کد ' . htmlspecialchars($emp['personnel_code']) . ')'; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary" style="padding: 8px 16px; background-color: #8b6248; color: white; border: none; border-radius: 6px; cursor: pointer; font-family: inherit;">
        مشاهده آمار 
    </button>
</form>


                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ردیف</th>
                                <th>نام طراح</th>
                                <th>تاریخ</th>
                                <th>ساعت خروج</th>
                                <th>ساعت بازگشت</th>
                                <th>مدت زمان</th>
                                <th>علت خروج</th>
                                <th>وضعیت تایید</th>
                            </tr>
                        </thead>
                            <tbody>
                                <?php if (empty($reports)): ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 20px;">داده‌ای یافت نشد.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($reports as $row): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['personnel_code']); ?></td>
                                            <td><?php echo htmlspecialchars($row['type']); ?></td>
                                            <td><?php echo htmlspecialchars($row['start_date']); ?></td>
                                            <td><?php echo $row['is_hourly'] ? htmlspecialchars($row['start_time'] . ' تا ' . $row['end_time']) : 'کل روز'; ?></td>
                                            <td>
                                                <span class="badge <?php echo $row['status'] === 'تایید شده' ? 'badge-success' : ($row['status'] === 'رد شده' ? 'badge-danger' : 'badge-pending'); ?>">
                                                    <?php echo htmlspecialchars($row['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>

                    </table>
                </div>
            </div>

<div class="stats-grid">
    <div class="stat-card">
        <h3>جمع مرخصی‌های ساعتی (<?php echo htmlspecialchars($selected_emp_name); ?>)</h3>
        <p class="stat-number">
            <?php echo $hourly_hours . ' ساعت' . ($hourly_remaining_minutes > 0 ? ' و ' . $hourly_remaining_minutes . ' دقیقه' : ''); ?>
        </p>
    </div>

    <div class="stat-card">
        <h3>جمع مرخصی‌های روزانه (<?php echo htmlspecialchars($selected_emp_name); ?>)</h3>
        <p class="stat-number"><?php echo $total_daily_days; ?> روز</p>
    </div>

    <div class="stat-card">
        <h3>جمع کل مرخصی‌ها به ساعت (<?php echo htmlspecialchars($selected_emp_name); ?>)</h3>
        <p class="stat-number"><?php echo $total_all_hours; ?> ساعت</p>
    </div>
</div>



        </section>
    </main>

</body>
</html>
