<?php
session_start();
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>باغ وحش من</title>
<link href="css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
<div class="divTable">
	<div class="divTableRow">
		<div class="divTableCell">
			<header class="divTable">
				<div class="divTableRow">
					<div class="divTableCell">
			        <img src="images/animals/logo.png" class="logo-img" alt="لوگو باغ وحش من"/>
				</div>
			</header>
			
			<nav class="divTableRow">
				<ul class="divTableRow">
					<li class="divTableCell"><a class="set_style_link" href="index.php">صفحه اصلی</a></li>
					<li class="divTableCell"><a class="set_style_link" href="register.php">عضویت در سایت</a></li>
					<?php
					if(isset($_SESSION["state_login"]) && $_SESSION["state_login"]===true)
					{
						?>
					<li class="divTableCell"><a class="set_style_link" href="logout.php">خروج از سایت
						<?php echo($_SESSION["realname"]);?></a></li>
						<?php } else {
						?>
					<li class="divTableCell"><a class="set_style_link" href="login.php">ورود به سایت</a></li>
					<?php } ?>
					<li class="divTableCell"><a class="set_style_link" href="#">درباره ما</a></li>
					<li class="divTableCell"><a class="set_style_link" href="#">ارتباط با ما</a></li>
					<?php
					if(isset($_SESSION["state_login"]) && $_SESSION["state_login"]===true && $_SESSION["user_type"]=="admin")
					{
					?>
					<li class="divTableCell"><a class="set_style_link" href="admin_ticket.php">مدیریت بلیط</a></li>
					<?php
					}
					?>
				</ul>
			</nav>
			<section class="divTable">
				<div class="divTableRow">
					<aside class="divTableCell" style="width: 25%;">بخش امکانات سایت</aside>
					<section class="divTableCell" style="width:75%;">