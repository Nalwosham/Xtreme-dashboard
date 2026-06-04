// scripts/update_credit.php
<?php
include('connection.php');
$id = $_POST['credit_id'];
$name = $_POST['credits_name'];
$item = $_POST['credits_item'];
$quantity = $_POST['credits_quantity'];
$amount = $_POST['credits_amount'];
$tel = $_POST['credits_tel'];

$sql = "UPDATE `credits` SET `name`='$name', `item`='$item', `quantity`='$quantity', `amount`='$amount', `tel`='$tel' WHERE `id`='$id'";
echo mysqli_query($conn, $sql) ? 1 : 0;
mysqli_close($conn);
?>