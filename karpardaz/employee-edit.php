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




$message = '';
$message_type = '';

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: employees.php');
    exit;
}

// دریافت اطلاعات کاربر مورد نظر
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: employees.php');
    exit;
}

// دریافت لیست نقش‌ها
$roles_stmt = $pdo->query("SELECT * FROM roles ORDER BY id ASC");
$roles = $roles_stmt->fetchAll();

// پردازش فرم ویرایش
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name      = trim($_POST['full_name'] ?? '');
    $personnel_code = trim($_POST['personnel_code'] ?? '');
    $username       = trim($_POST['username'] ?? '');
    $role_id        = $_POST['role_id'] ?? '';
    $new_password   = trim($_POST['password'] ?? '');
    $monthly_salary = (float)($_POST['monthly_salary'] ?? 0);
    $mobile         = trim($_POST['mobile'] ?? '');

    // تبدیل اعداد فارسی موبایل به انگلیسی
    $mobile = str_replace(
        ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'],
        ['0','1','2','3','4','5','6','7','8','9'],
        $mobile
    );

    if (empty($full_name) || empty($personnel_code) || empty($username) || empty($role_id) || empty($mobile)) {
        $message = 'لطفاً تمامی فیلدهای ضروری، از جمله شماره موبایل، را پر کنید.';
        $message_type = 'error';
    } elseif (!preg_match('/^09\d{9}$/', $mobile)) {
        $message = 'شماره موبایل باید ۱۱ رقم و با 09 شروع شود؛ مثال: 09123456789';
        $message_type = 'error';
    } else {
        try {
            if (!empty($new_password)) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_stmt = $pdo->prepare("
                    UPDATE users 
                    SET full_name = ?, personnel_code = ?, username = ?, role_id = ?,
                        password = ?, monthly_salary = ?, mobile = ?
                    WHERE id = ?
                ");
                $update_stmt->execute([
                    $full_name, $personnel_code, $username, $role_id,
                    $hashed_password, $monthly_salary, $mobile, $id
                ]);
            } else {
                $update_stmt = $pdo->prepare("
                    UPDATE users 
                    SET full_name = ?, personnel_code = ?, username = ?, role_id = ?,
                        monthly_salary = ?, mobile = ?
                    WHERE id = ?
                ");
                $update_stmt->execute([
                    $full_name, $personnel_code, $username, $role_id,
                    $monthly_salary, $mobile, $id
                ]);
            }

            $message = 'اطلاعات پرسنل با موفقیت به‌روزرسانی شد.';
            $message_type = 'success';

            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $user = $stmt->fetch();

        } catch (PDOException $e) {
            $message = 'خطا در ثبت اطلاعات: نام کاربری یا کد پرسنلی تکراری است.';
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ویرایش پرسنل</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .main-content { margin-right: 250px; padding: 30px; }
        .form-card { background:#fff; padding:25px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,.05); max-width:600px; }
        .form-group { margin-bottom:15px; }
        .form-group label { display:block; margin-bottom:5px; font-weight:600; font-size:13px; }
        .form-group input, .form-group select { width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:6px; font-family:inherit; }
        .btn-submit { background:var(--sky,#72b8df); color:#fff; border:none; padding:10px 20px; border-radius:6px; font-weight:600; cursor:pointer; }
        .btn-submit:hover { background:var(--sky-dark,#4099c6); }
        .alert { padding:10px 15px; border-radius:6px; margin-bottom:20px; font-size:13px; }
        .alert.success { background:#d1fae5; color:#065f46; border:1px solid #a7f3d0; }
        .alert.error { background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }
    </style>
</head>
<body>

<div class="main-content">
    <h2>ویرایش مشخصات پرسنل</h2>
    <p style="color:var(--muted); margin-bottom:20px;">در این بخش می‌توانید اطلاعات حساب کاربری و نقش پرسنل را ویرایش کنید.</p>

    <?php if (!empty($message)): ?>
        <div class="alert <?php echo htmlspecialchars($message_type); ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="">
            <div class="form-group">
                <label>نام و نام خانوادگی:</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
            </div>

            <div class="form-group">
                <label>کد پرسنلی:</label>
                <input type="text" name="personnel_code" value="<?php echo htmlspecialchars($user['personnel_code']); ?>" required>
            </div>

            <div class="form-group">
                <label>نام کاربری:</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>

            <div class="form-group">
                <label>شماره موبایل:</label>
                <input type="tel" name="mobile" dir="ltr"
                       pattern="09[0-9]{9}" maxlength="11"
                       placeholder="09123456789"
                       value="<?php echo htmlspecialchars($user['mobile'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>نقش در سامانه:</label>
                <select name="role_id" required>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?php echo (int)$role['id']; ?>"
                            <?php echo ($user['role_id'] == $role['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($role['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>حقوق ماهانه (تومان):</label>
                <input type="number" name="monthly_salary" min="0" step="1000"
                       value="<?php echo htmlspecialchars($user['monthly_salary'] ?? 0); ?>" required>
            </div>

            <div class="form-group">
                <label>رمز عبور جدید (در صورت عدم تغییر، خالی بگذارید):</label>
                <input type="password" name="password" placeholder="فقط برای تغییر رمز عبور وارد کنید">
            </div>

            <div style="display:flex; gap:10px; margin-top:20px;">
                <button type="submit" class="btn-submit">ذخیره تغییرات</button>
                <a href="employees.php" style="background:#e2e8f0; color:#334155; padding:10px 20px; border-radius:6px; text-decoration:none; font-weight:600; display:inline-flex; align-items:center;">بازگشت</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
