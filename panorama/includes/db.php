<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "panorama_db";

$conn = mysqli_connect($host, $user, $password, $database);

if(!$conn){
die("Database connection failed");
}

$conn = mysqli_connect("localhost","root","","panorama_db");

if(!$conn){
    die("خطا در اتصال دیتابیس");
}

?>
