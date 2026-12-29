<?php
include("includes/header.php");
$link = mysqli_connect("localhost","root","","zoo_db");
if(mysqli_connect_errno())
    exit("خطا در اتصال به پایگاه داده با شرح زیر رخ داده: ".mysqli_connect_error());

$query = "SELECT * FROM animals WHERE 1";
$result = mysqli_query($link, $query);

if (!$result) {
    exit("خطا در اجرای کوئری: " . mysqli_error($link));
}
?>
<table class="animals-table">
    <tr>
        <?php
        $counter = 0;
        while($row = mysqli_fetch_array($result)){
            $counter++;
        ?>
        <td class="animal-card">
            <h4 style='color: brown;'><?php echo($row['animal_name']);?></h4>
            <a href="ticket_detail.php?id=<?php echo($row['animal_code'])?>">
                <img src="images/animals/<?php echo($row['animal_image'])?>" width="150px" height="150px"/>
            </a>
            <br/>
            قیمت: <?php echo($row['ticket_price']) ?>&nbsp;ريال
            <br/>
            تعداد موجودی:<span style="color: red;"><?php echo($row['ticket_qty']);?></span>
            <br/>
            توضیحات:<span style="color: green;"><?php echo(substr($row['ticket_detail'],0,120));?>...</span>
            <br/><br/>
            <b><a href="ticket_detail.php?id=<?php echo($row['animal_code']);?>" style="text-decoration: none;">توضیحات تکمیلی و خرید</a></b>    
        </td>
<?php
        if($counter % 3 == 0) {
            echo("</tr><tr>");
        }
    }
    if($counter % 3 != 0) {
        echo("</tr>");
    }
    ?>
</table>
<?php
include("includes/footer.php");
?>