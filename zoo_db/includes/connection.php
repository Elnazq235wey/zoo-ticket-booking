<?php
$link = mysqli_connect("localhost", "root", "", "zoo_db");
if(mysqli_connect_errno()) {
    exit("خطا در اتصال به دیتابیس: " . mysqli_connect_error());
}
mysqli_set_charset($link, "utf8mb4");
?>