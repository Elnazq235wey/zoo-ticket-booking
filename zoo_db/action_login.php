<?php
include("includes/header.php");

if(isset($_POST['username']) && !empty($_POST['username']) && isset($_POST['password']) && !empty($_POST['password']))
{
	$username = $_POST['username'];
	$password = $_POST['password'];
} else {
	exit("برخی از فیلدها مقدار دهی نشده است");
}

$link = mysqli_connect("localhost","root","","zoo_db");
if(mysqli_connect_error())
	exit("خطای با شرح زیر رخ داده است:".mysqli_connect_error());

$query = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($link, $query);
$row = mysqli_fetch_array($result);

if($row && password_verify($password, $row["password"])) {
    $_SESSION["state_login"] = true;
    $_SESSION["realname"] = $row["realname"];
    
    if($row["type"]==0)
        $_SESSION["user_type"]="public";
    elseif($row["type"]==1){
        $_SESSION["user_type"]="admin";
        ?>
        <script type="text/javascript">
        location.replace("admin_ticket.php");
        </script>
        <?php
    }
    echo("<p style='color:green;'><b>{$row['realname']} به باغ وحش من خوش آمدید</b></p>");
} else {
    echo("<p style='color:red;'><b>نام کاربری یا کلمه عبور یافت نشد</b></p>");
}
mysqli_close($link);
include("includes/footer.php");
?>