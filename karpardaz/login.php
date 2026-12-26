<?php
session_start();
require_once 'includes/db.php';

// اگر از قبل وارد شده، به داشبورد هدایت شود
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'لطفاً نام کاربری و رمز عبور را وارد کنید.';
    } else {
        $stmt = $pdo->prepare("
            SELECT u.*, r.title AS role_title, r.role_name 
            FROM users u 
            LEFT JOIN roles r ON u.role_id = r.id 
            WHERE u.username = ?
        ");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
            $_SESSION['user_id']        = $user['id'];
            $_SESSION['full_name']      = $user['full_name'];
            $_SESSION['personnel_code'] = $user['personnel_code'];
            $_SESSION['role_id']        = $user['role_id'];
            $_SESSION['role_name']      = $user['role_name'] ?? 'employee';
            $_SESSION['role'] = $_SESSION['role_name'];


            header('Location: index.php');
            exit;
        } else {
            $error = 'نام کاربری یا رمز عبور اشتباه است.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ورود به سامانه کارپرداز</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { 
            background-color: var(--page-bg, #f1f4f7); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            margin: 0; 
        }
        .login-card { 
            background: #fff; 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.08); 
            width: 360px; 
            border: 1px solid #e2e8f0;
        }
        .login-card h2 { 
            color: var(--brown, #8b6248); 
            text-align: center; 
            margin-bottom: 25px; 
            font-size: 22px;
        }
        .form-group { 
            margin-bottom: 18px; 
        }
        .form-group label { 
            display: block; 
            margin-bottom: 6px; 
            font-weight: 600; 
            font-size: 13px; 
            color: var(--text, #253344);
        }
        .form-group input { 
            width: 100%; 
            padding: 10px 12px; 
            border: 1px solid #cbd5e1; 
            border-radius: 6px; 
            box-sizing: border-box; 
            font-family: inherit; 
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-group input:focus {
            border-color: var(--sky, #72b8df);
        }
        .btn-submit { 
            width: 100%; 
            padding: 11px; 
            background-color: var(--sky, #72b8df); 
            color: #fff; 
            border: none; 
            border-radius: 6px; 
            font-weight: 600; 
            font-size: 14px;
            cursor: pointer; 
            transition: background-color 0.2s;
            margin-top: 5px;
        }
        .btn-submit:hover { 
            background-color: var(--sky-dark, #4099c6); 
        }
        .error-msg { 
            background: #fee2e2; 
            color: #991b1b; 
            padding: 10px; 
            border-radius: 6px; 
            margin-bottom: 18px; 
            font-size: 13px; 
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>سامانه کارپرداز</h2>
        <?php if (!empty($error)): ?>
            <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">نام کاربری:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">رمز عبور:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-submit">ورود به پنل</button>
        </form>
    </div>
</body>
</html>
