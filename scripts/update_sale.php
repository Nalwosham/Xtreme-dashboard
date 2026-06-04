// scripts/update_sale.php
<?php
include('connection.php');
$id = $_POST['sale_id'];
$item = $_POST['sales_item'];
$quantity = $_POST['sales_quantity'];
$amount = $_POST['sales_amount'];

$sql = "UPDATE `sales` SET `item`='$item', `quantity`='$quantity', `amount`='$amount' WHERE `id`='$id'";
echo mysqli_query($conn, $sql) ? 1 : 0;
mysqli_close($conn);
?>