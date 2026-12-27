<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// تنظیمات اتصال به دیتابیس
$host     = 'localhost';
$dbname   = 'karpardaz_db';
$username = 'root';
$password = ''; // در XAMPP پیش‌فرض رمز خالی است

try {
    // ایجاد اتصال با استفاده از PDO و انکودینگ utf8mb4
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    // در صورت بروز خطا در اتصال
    die('خطا در اتصال به پایگاه داده: ' . $e->getMessage());
}
