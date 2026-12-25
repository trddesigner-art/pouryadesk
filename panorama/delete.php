<?php
session_start();
include "includes/db.php";

if(!isset($_SESSION['is_admin'])){
    die("دسترسی غیر مجاز");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT image_name FROM projects WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$image = $row['image_name'];

$file = "uploads/".$image;

if(file_exists($file)){
    unlink($file);
}

$stmt = $conn->prepare("DELETE FROM projects WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

header("Location: index.php");
exit;
?>
