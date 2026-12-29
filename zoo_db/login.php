<?php
include("includes/header.php");
if(isset($_SESSION["state_login"])&& $_SESSION["state_login"]===true){
	?>
	<script type="text/javascript">
<!--
location.replace("index.php");
-->
</script>
<?php }
?>
<br/>
<form name="login" action="action_login.php" method="post">
<table style="border:0;width:50%;margin-left: auto;margin-right: auto">
	<tr>
		<td>نام کاربری<span style="color: red;">*</span> </td>
		<td><input type="text" id="username" name="username"/></td>
		</tr>
	<tr>
		<td>کلمه عبور<span style="color: red;">*</span></td>
		<td><input type="password" id="password" name="password"/></td>
	</tr>
	<tr>
		<td></td>
		<td><input type="submit" value="ورود"/> <input type="reset" value="جدید"/></td>
	</tr>
	</table>
</form>
<?php
include("includes/footer.php");
?>