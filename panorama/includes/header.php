<header class="main-header">
    <div class="header-inner">
        <div class="logo">Panorama Viewer</div>
        <nav>
            <a href="index.php">گالری</a>
            <a href="upload.php">آپلود</a>
            <?php if(isset($_SESSION['user_id'])): ?>

    <a href="logout.php">خروج</a>

<?php else: ?>

    <a href="login.php">ورود</a>

<?php endif; ?>
        </nav>
    </div>
</header>
