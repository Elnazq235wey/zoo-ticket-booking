<?php
include("includes/header.php");

include("includes/connection.php");

if(isset($_POST['register'])) {
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($link, "INSERT INTO users (username, password, realname) VALUES ('{$_POST['username']}', '$hash', '{$_POST['realname']}')");
    echo "<p style='color:green; text-align:center;'>عضویت موفق! <a href='login.php'>ورود</a></p>";
}
if(isset($_SESSION["state_login"])&& $_SESSION["state_login"]===true){
	?>
	<script type="text/javascript">
<!--
location.replace("notallowed.php");
-->
</script>
<?php }
?>
<form method="POST" style="text-align:center;">
    <input type="text" name="username" placeholder="نام کاربری" required><br><br>
    <input type="password" name="password" placeholder="کلمه عبور" required><br><br>
    <input type="text" name="realname" placeholder="نام واقعی" required><br><br>
    <input type="submit" name="register" value="ثبت نام">
</form>

<?php include("includes/footer.php"); ?>