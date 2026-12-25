<?php
require_once 'includes/db.php';

try {
    // 1. دریافت شناسه نقش مدیر ارشد
    $stmtRole = $pdo->prepare("SELECT id FROM roles WHERE role_name = 'super_admin'");
    $stmtRole->execute();
    $role = $stmtRole->fetch();
    $role_id = $role ? $role['id'] : 1;

    // 2. ساخت یا به‌روزرسانی کاربر مدیر
    $username = 'admin';
    $password = '123456';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $full_name = 'مدیر سیستم';
    $personnel_code = '1001';

    $stmtUser = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmtUser->execute([$username]);
    $user = $stmtUser->fetch();

    if (!$user) {
        $stmtInsert = $pdo->prepare("
            INSERT INTO users (personnel_code, full_name, role_id, username, password) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmtInsert->execute([$personnel_code, $full_name, $role_id, $username, $hashed_password]);
        echo "کاربر مدیر با موفقیت ساخته شد.<br>";
    } else {
        $stmtUpdate = $pdo->prepare("UPDATE users SET password = ?, role_id = ? WHERE username = ?");
        $stmtUpdate->execute([$hashed_password, $role_id, $username]);
        echo "اطلاعات کاربر مدیر به‌روزرسانی شد.<br>";
    }

    echo "<b>نام کاربری:</b> admin<br><b>رمز عبور:</b> 123456";

} catch (PDOException $e) {
    echo "خطا: " . $e->getMessage();
}
