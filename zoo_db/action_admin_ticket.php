<?php
include("includes/header.php");
if(!isset($_SESSION['state_login']) || $_SESSION['state_login']!==true || $_SESSION['user_type']!="admin") {
?>
<script type="text/javascript">
location.replace("index.php");
</script>
<?php
exit;
}
if(isset($_POST['animal_code']) && !empty($_POST['animal_code']) &&
   isset($_POST['animal_name']) && !empty($_POST['animal_name']) &&
   isset($_POST['ticket_qty']) && !empty($_POST['ticket_qty']) &&
   isset($_POST['ticket_price']) && !empty($_POST['ticket_price']) &&
   isset($_POST['ticket_detail']) && !empty($_POST['ticket_detail'])) {
	
	$animal_code=$_POST['animal_code'];
	$animal_name=$_POST['animal_name'];
	$ticket_qty=$_POST['ticket_qty'];
	$ticket_price=$_POST['ticket_price'];
	$ticket_detail=$_POST['ticket_detail'];
	
	$link=mysqli_connect("localhost","root","","zoo_db");
	if(mysqli_connect_errno())
		exit("خطا در اتصال به پایگاه داده.");
	
	$animal_image = "";
	if(isset($_FILES["animal_image"]) && $_FILES["animal_image"]["error"] == 0 && $_FILES["animal_image"]["name"] != "") {
		
		$target_dir = "images/animals/";
		if (!file_exists($target_dir)) {
			mkdir($target_dir, 0777, true);
		}
		
		$imageFileType = strtolower(pathinfo($_FILES["animal_image"]["name"], PATHINFO_EXTENSION));
		
		$allowed_formats = array("jpg", "jpeg", "png", "gif");
		if(in_array($imageFileType, $allowed_formats)) {
			
			$new_filename = time() . "_" . rand(1000, 9999) . "." . $imageFileType;
			$target_file = $target_dir . $new_filename;
			
			if($_FILES["animal_image"]["size"] <= 500 * 1024) {
				
				if(move_uploaded_file($_FILES["animal_image"]["tmp_name"], $target_file)) {
					$animal_image = $new_filename;
					echo("آپلود عکس با موفقیت انجام شد.<br>");
				} else {
					echo("خطا در آپلود عکس به سرور.<br>");
				}
			} else {
				echo("حجم عکس باید کمتر از 500 کیلوبایت باشد.<br>");
			}
		} else {
			echo("فرمت عکس باید jpg، jpeg، png یا gif باشد.<br>");
		}
	} else {
		$animal_image = "default.jpg";
	}
	if($animal_image != "") {
		$query = "INSERT INTO animals 
		(animal_code, animal_name, ticket_qty, ticket_price, animal_image, ticket_detail) VALUES 
		('$animal_code', '$animal_name', '$ticket_qty', '$ticket_price', '$animal_image', '$ticket_detail')";
		
		if(mysqli_query($link, $query)) {
			echo("<p style='color:green;'>بلیط با موفقیت ثبت شد.</p>");
			echo('<script>setTimeout(function(){location.replace("admin_ticket.php");},2000);</script>');
		} else {
			echo("<p style='color:red;'>خطا در ثبت: " . mysqli_error($link) . "</p>");
		}
	} else {
		echo("<p style='color:red;'>به دلیل مشکل در آپلود عکس، ثبت انجام نشد.</p>");
	}
	
	mysqli_close($link);
}
else {
	exit("برخی از فیلدها مقدار خالی اند.");
}
include("includes/footer.php");
?>