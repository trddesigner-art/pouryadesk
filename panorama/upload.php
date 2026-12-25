
<?php
session_start();
include "includes/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];

    $target_dir = "uploads/";
    $image_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {

        $sql = "INSERT INTO projects (title, image_name) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $title, $image_name);

        if ($stmt->execute()) {
            $project_id = $conn->insert_id;
            header("Location: view.php?id=" . $project_id);
            exit();
        } else {
            $error = "خطا در ذخیره اطلاعات در دیتابیس";
        }

    } else {
        $error = "آپلود فایل انجام نشد";
    }
}
?>


<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>آپلود تصویر 360 درجه</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<?php include "includes/header.php"; ?>


<body >
    

<div class="upload-page">

    <div class="upload-box">

        <h2>آپلود تصویر 360 درجه</h2>

        <form method="post" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="عنوان پروژه 360" required lang="fa" dir="rtl">

            <input type="file" name="image" required lang="fa" dir="rtl">

            <button type="submit">آپلود و نمایش</button>
        </form>

    </div>
</div>
    <?php if (isset($error)): ?>
        <div class="error"><?= $error; ?></div>
    <?php endif; ?>
</div>

</body>
</html>

<?php include "includes/footer.php"; ?>


