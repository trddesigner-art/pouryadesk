
<?php

include "includes/db.php";

$id = $_GET['id'];

$sql = "SELECT * FROM projects WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$project = $result->fetch_assoc();

$image = "uploads/" . $project['image_name'];
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $project['title']; ?></title>

<link rel="stylesheet" href="css/pannellum.css">
<script src="js/libpannellum.js"></script> <!-- این رو اضافه کن -->
<script src="js/pannellum.js"></script>


    <style>
        body{
            margin:0;
            font-family:sans-serif;
            background:#111;
            color:#fff;
        }

        .topbar{
            background:#222;
            padding:15px 20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .topbar h2{
            margin:0;
            font-size:18px;
        }

        .back-btn{
            color:#fff;
            text-decoration:none;
            background:#3498db;
            padding:8px 12px;
            border-radius:5px;
        }

        #panorama{
            width:100%;
            height:calc(100vh - 70px);
        }
    </style>
</head>

<body>

<div class="topbar">
    <h2><?php echo htmlspecialchars($project['title']); ?></h2>
    <a href="index.php" class="back-btn">بازگشت</a>
</div>


<div id="panorama"></div>

<script>
pannellum.viewer('panorama', {
    "type": "equirectangular",
    "panorama": "<?php echo $image; ?>",
    "autoLoad": true
});
</script>

</body>
</html>
