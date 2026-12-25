
<?php
session_start();

include "includes/db.php";
include "includes/header.php";

$result = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">
    <h1>گالری پروژه‌ها</h1>

    <div class="gallery">

        <?php while($row = mysqli_fetch_assoc($result)){ ?>

            <div class="card">

                <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true){ ?>
                    <a href="delete.php?id=<?php echo (int)$row['id']; ?>"
                       onclick="return confirm('آیا مطمئن هستید؟')"
                       class="delete-btn">
                        🗑
                    </a>
                <?php } ?>

                <img src="uploads/<?php echo htmlspecialchars($row['image_name']); ?>" alt="">

                <h3>
                    <?php echo htmlspecialchars($row['title']); ?>
                </h3>

                <a href="view.php?id=<?php echo (int)$row['id']; ?>" class="btn">
                    مشاهده 360
                </a>

            </div>

        <?php } ?>

    </div>
</div>

<?php include "includes/footer.php"; ?>
