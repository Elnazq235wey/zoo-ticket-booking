<?php
$link = mysqli_connect("localhost", "root", "", "zoo_db");
$username = "admin";
$password = "password";

$query = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($link, $query);
$row = mysqli_fetch_array($result);

if(!$row) {
    echo "کاربر admin توی جدول users پیدا نشد!";
} else {
    echo "کاربر پیدا شد. هش توی دیتابیس: " . $row["password"] . "<br>";
    echo "نتیجه password_verify: " . (password_verify($password, $row["password"]) ? "TRUE ✅" : "FALSE ❌");
}
?>