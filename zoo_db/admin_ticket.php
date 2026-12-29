<?php
include("includes/header.php");
?>
<form name="add_ticket" action="action_admin_ticket.php" method="POST" enctype="multipart/form-data">
	<table style="width:50%" border="0" style="margin-left: auto;margin-right: auto;">
		<tr>
			<td> کد حیوان <span style="color: red;">*</span></td>
			<td><input type="text" style="text-align: left" id="animal_code" name="animal_code"/></td>
		</tr>
		<tr>
			<td> نام حیوان <span style="color: red;">*</span></td>
			<td><input type="text" style="text-align: left" id="animal_name" name="animal_name"/></td>
		</tr>
		<tr>
			<td> موجودی بلیط <span style="color: red;">*</span></td>
			<td><input type="text" style="text-align: left" id="ticket_qty" name="ticket_qty"/></td>
		</tr>
		<tr>
			<td> قیمت بلیط <span style="color: red;">*</span></td>
			<td><input type="text" style="text-align: left" id="ticket_price" name="ticket_price"/>ريال</td>
		</tr>
		<tr>
			<td> آپلود تصاویر <span style="color: red;">*</span></td>
			<td><input type="file" style="text-align: left" id="animal_image" name="animal_image"/></td>
		</tr>
		<tr>
			<td> توضیحات تکمیلی بازدید <span style="color: red;">*</span></td>
			<td><textarea id="ticket_detail" name="ticket_detail" cols="45" rows="10" wrap="virtual">
				</textarea></td>
		</tr>
		<tr>
			<td><br/><br/></td>
			<td><input type="submit" value="افزودن"/>&nbsp;&nbsp;&nbsp;<input type="reset" value="جدید"/></td>
		</tr>
	</table>
</form>
<?php
include("includes/footer.php");
?>