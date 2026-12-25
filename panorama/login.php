<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/style.css">
</head>


<?php
session_start();
include "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password,$user['password'])) {

$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['is_admin'] = true;


            header("Location: index.php");
            exit();

        } else {
            $error = "رمز اشتباه است";
        }

    } else {
        $error = "کاربر پیدا نشد";
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="center">
<head>
    <meta charset="UTF-8">
    <title >ورود به پنل</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-box">
    <h2>ورود به پنل</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="نام کاربری" required>
        <input type="password" name="password" placeholder="رمز عبور" required>
        <button type="submit">ورود</button>

        <?php
        if (isset($error)) {
            echo "<div class='error'>$error</div>";
        }
        ?>
    </form>
</div>

</body>
</html>

<?php include "includes/footer.php"; ?>
