<?php


session_start();

$is_admin = in_array($_SESSION['role'] ?? '', ['super_admin', 'manager'], true);
// فقط مدیر ارشد و مدیر به این صفحه دسترسی دارند
if (!isset($_SESSION['user_id']) || !$is_admin) {
    header('Location: index.php');
    exit;
}


require_once 'includes/db.php';
require_once 'includes/sidebar.php';

// فقط مدیر ارشد و مدیر به این صفحه دسترسی دارند


$message = '';
$message_type = '';

// حذف پرسنل
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];

    // جلوگیری از حذف خود مدیر لاگین‌شده
    if ($delete_id === (int)$_SESSION['user_id']) {
        $message = 'شما نمی‌توانید حساب خودتان را حذف کنید!';
        $message_type = 'error';
    } else {
        try {
            $del_stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $del_stmt->execute([$delete_id]);
            $message = 'پرسنل مورد نظر با موفقیت حذف شد.';
            $message_type = 'success';
        } catch (PDOException $e) {
            $message = 'خطا در حذف پرسنل (ممکن است به جدول‌های دیگر وابسته باشد).';
            $message_type = 'error';
        }
    }
}

// ثبت کارمند جدید
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_employee'])) {
    $full_name      = trim($_POST['full_name'] ?? '');
    $personnel_code = trim($_POST['personnel_code'] ?? '');
    $username       = trim($_POST['username'] ?? '');
    $password       = trim($_POST['password'] ?? '');
    $role_id        = $_POST['role_id'] ?? '';
    $monthly_salary = (float)($_POST['monthly_salary'] ?? 0);
    $mobile         = trim($_POST['mobile'] ?? '');

    // اگر نام کاربری خالی بود، از کد پرسنلی استفاده شود
    if (empty($username)) {
        $username = $personnel_code;
    }

    if (
        empty($full_name) ||
        empty($personnel_code) ||
        empty($password) ||
        empty($role_id) ||
        empty($mobile)
    ) {
        $message = 'لطفاً همهٔ فیلدهای الزامی، از جمله شماره موبایل، را وارد کنید.';
        $message_type = 'error';
    } elseif (!preg_match('/^09\d{9}$/', $mobile)) {
        $message = 'شماره موبایل باید ۱۱ رقم و با 09 شروع شود.';
        $message_type = 'error';
    } else {
        try {
            // بررسی تکراری نبودن کد پرسنلی یا نام کاربری
            $check = $pdo->prepare("SELECT id FROM users WHERE personnel_code = ? OR username = ?");
            $check->execute([$personnel_code, $username]);

            if ($check->rowCount() > 0) {
                $message = 'کد پرسنلی یا نام کاربری قبلاً ثبت شده است.';
                $message_type = 'error';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $sql = "
                    INSERT INTO users
                    (personnel_code, full_name, role_id, username, password, monthly_salary, mobile)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $personnel_code,
                    $full_name,
                    $role_id,
                    $username,
                    $hashed_password,
                    $monthly_salary,
                    $mobile
                ]);

                $message = 'پرسنل جدید با موفقیت ثبت شد.';
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = 'خطای دیتابیس هنگام ثبت پرسنل.';
            $message_type = 'error';
        }
    }
}

// دریافت لیست نقش‌ها
$roles = $pdo->query("SELECT id, title FROM roles ORDER BY id ASC")->fetchAll();

// دریافت لیست پرسنل
$users = $pdo->query("
    SELECT u.id, u.personnel_code, u.full_name, u.username,
           u.monthly_salary, u.mobile, r.title AS role_title
    FROM users u
    LEFT JOIN roles r ON u.role_id = r.id
    ORDER BY u.id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مدیریت پرسنل - سامانه کارپرداز</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/employees.css">
    <style>
        .form-row { display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end; margin-bottom:15px; }
        .form-col { flex:1; min-width:150px; }
        .form-col label { display:block; margin-bottom:5px; font-weight:bold; font-size:.85rem; }
        .form-col input, .form-col select { width:100%; padding:8px 10px; border:1px solid #ccc; border-radius:4px; box-sizing:border-box; }
        .btn-add { background-color:#72b8df; color:white; border:none; padding:9px 18px; border-radius:4px; cursor:pointer; font-weight:bold; }
        .btn-add:hover { background-color:#5ea4cb; }
        .alert { padding:10px 15px; margin-bottom:15px; border-radius:4px; font-size:.9rem; }
        .alert-success { background:#d4edda; color:#155724; }
        .alert-error { background:#f8d7da; color:#721c24; }
        .role-badge { display:inline-block; padding:3px 8px; border-radius:4px; font-size:.8rem; background:#e8f4f8; color:#176585; }
        .btn-action { padding:4px 10px; border-radius:4px; font-size:12px; text-decoration:none; font-weight:bold; margin-left:5px; display:inline-block; }
        .btn-edit { background:#e0f2fe; color:#0369a1; }
        .btn-edit:hover { background:#bae6fd; }
        .btn-delete { background:#fee2e2; color:#991b1b; }
        .btn-delete:hover { background:#fecaca; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <main class="main-content">
            <header class="top-header">
                <h1>مدیریت پرسنل</h1>
            </header>

            <div class="content-box">
                <h3 style="color:#8b6248; border-bottom:2px solid #8b6248; padding-bottom:8px;">
                    افزودن پرسنل جدید
                </h3>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo htmlspecialchars($message_type); ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" style="margin-top:15px;">
                    <div class="form-row">
                        <div class="form-col">
                            <label for="full_name">نام و نام خانوادگی:</label>
                            <input type="text" id="full_name" name="full_name" placeholder="مثال: علی رضایی" required>
                        </div>

                        <div class="form-col">
                            <label for="personnel_code">کد پرسنلی:</label>
                            <input type="text" id="personnel_code" name="personnel_code" placeholder="مثال: 1092" required>
                        </div>

                        <div class="form-col">
                            <label for="username">نام کاربری (ورود):</label>
                            <input type="text" id="username" name="username" placeholder="مثال: ali (یا همان کد)">
                        </div>

                        <div class="form-col">
                            <label for="mobile">شماره موبایل:</label>
                            <input type="tel" id="mobile" name="mobile"
                                   placeholder="09123456789" pattern="09[0-9]{9}"
                                   maxlength="11" dir="ltr" required>
                        </div>

                        <div class="form-col">
                            <label for="password">رمز عبور:</label>
                            <input type="password" id="password" name="password" placeholder="رمز عبور" required>
                        </div>

                        <div class="form-col">
                            <label for="monthly_salary">حقوق ماهانه (تومان):</label>
                            <input type="number" id="monthly_salary" name="monthly_salary"
                                   min="0" step="1000" placeholder="مثال: 25000000" required>
                        </div>

                        <div class="form-col">
                            <label for="role_id">نقش سازمانی:</label>
                            <select id="role_id" name="role_id" required>
                                <?php foreach ($roles as $r): ?>
                                    <option value="<?php echo (int)$r['id']; ?>"
                                        <?php echo ($r['title'] === 'طراح') ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($r['title']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-col" style="flex:0 0 auto;">
                            <button type="submit" name="add_employee" class="btn-add">+ ثبت پرسنل</button>
                        </div>
                    </div>
                </form>

                <h3 style="color:#8b6248; border-bottom:2px solid #8b6248; padding-bottom:8px; margin-top:35px;">
                    لیست پرسنل
                </h3>

                <table class="data-table" style="width:100%; margin-top:15px; border-collapse:collapse;">
                    <thead>
                        <tr style="background:#f1f4f7; text-align:right;">
                            <th style="padding:10px;">ردیف</th>
                            <th style="padding:10px;">کد پرسنلی</th>
                            <th style="padding:10px;">نام و نام خانوادگی</th>
                            <th style="padding:10px;">نام کاربری</th>
                            <th style="padding:10px;">موبایل</th>
                            <th style="padding:10px;">حقوق ماهانه (تومان)</th>
                            <th style="padding:10px;">نقش سازمانی</th>
                            <th style="padding:10px; text-align:center;">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $index => $u): ?>
                            <tr style="border-bottom:1px solid #eee;">
                                <td style="padding:10px;"><?php echo $index + 1; ?></td>
                                <td style="padding:10px; font-weight:bold;"><?php echo htmlspecialchars($u['personnel_code']); ?></td>
                                <td style="padding:10px;"><?php echo htmlspecialchars($u['full_name']); ?></td>
                                <td style="padding:10px; font-family:monospace;"><?php echo htmlspecialchars($u['username']); ?></td>
                                <td style="padding:10px; direction:ltr; text-align:right;"><?php echo htmlspecialchars($u['mobile'] ?? ''); ?></td>
                                <td style="padding:10px;"><?php echo number_format((float)($u['monthly_salary'] ?? 0)); ?></td>
                                <td style="padding:10px;">
                                    <span class="role-badge"><?php echo htmlspecialchars($u['role_title'] ?? 'نامشخص'); ?></span>
                                </td>
                                <td style="padding:10px; text-align:center;">
                                    <a href="employee-edit.php?id=<?php echo (int)$u['id']; ?>" class="btn-action btn-edit">ویرایش</a>
                                    <a href="employees.php?delete_id=<?php echo (int)$u['id']; ?>"
                                       class="btn-action btn-delete"
                                       onclick="return confirm('آیا از حذف این پرسنل اطمینان دارید؟');">حذف</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
