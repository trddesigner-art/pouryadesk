<?php
$currentPage = 'dashboard';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد مدیریت - کارپرداز</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    

    <main class="main-content">
        <header class="topbar">
            <div class="search-box">
                <input type="search" placeholder="جستجو...">
            </div>

            <div class="user-profile">
                <span>مدیر سیستم</span>
                <div class="user-avatar">م</div>
            </div>
        </header>

        <section class="dashboard">
            <h1>داشبورد مدیریت</h1>

        
        </section>
    </main>

</body>
</html>
