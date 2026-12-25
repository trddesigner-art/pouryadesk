<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// بررسی ورود
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_name = $_SESSION['full_name'] ?? 'کاربر';
$user_role = $_SESSION['role_name'] ?? 'employee';
$is_admin = ($user_role === 'super_admin' || $user_role === 'manager');

// تشخیص صفحه جاری جهت فعال بودن منو
$current_page = basename($_SERVER['PHP_SELF']);

$role_display = ($user_role === 'super_admin') ? 'مدیر ارشد' : (($user_role === 'manager') ? 'مدیر' : 'معمار');
?>
<aside class="sidebar">
    <div class="brand">سامانه کارپرداز</div>
    
    <div class="sidebar-profile">
        <div class="profile-avatar">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
        </div>
        <div class="profile-info">
            <div class="profile-name"><?php echo htmlspecialchars($user_name); ?></div>
            <div class="profile-role">نقش: <?php echo $role_display; ?></div>
        </div>
    </div>

    <nav class="sidebar-menu">
        <a href="index.php" class="menu-item <?php echo ($current_page === 'index.php') ? 'active' : ''; ?>"> داشبورد اصلی</a>
        
        <a href="leave-create.php" class="menu-item <?php echo ($current_page === 'leave-create.php') ? 'active' : ''; ?>"> ثبت مرخصی جدید</a>
        
        <a href="leave-list.php" class="menu-item <?php echo ($current_page === 'leave-list.php') ? 'active' : ''; ?>">لیست مرخصی‌ها</a>

        <?php if ($is_admin): ?>
            <a href="exit-reports.php" class="menu-item <?php echo ($current_page === 'exit-reports.php') ? 'active' : ''; ?>"> گزارش خروج پرسنل</a>
            <a href="employees.php" class="menu-item <?php echo ($current_page === 'employees.php') ? 'active' : ''; ?>">👥 مدیریت پرسنل</a>
        <?php endif; ?>

        <a href="logout.php" class="menu-item logout-btn">🚪 خروج از سامانه</a>
    </nav>
</aside>