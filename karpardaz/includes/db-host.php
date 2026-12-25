<?php
$host = "localhost";
$dbname = "zcaknhbw_karpardaz"; // نام دیتابیس
$username = "zcaknhbw_admin";    // نام کاربری دقیق از تصویر cPanel
$password = "12345678";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("خطا در اتصال به پایگاه داده: " . $e->getMessage());
}
?>
