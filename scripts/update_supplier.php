// scripts/update_supplier.php
<?php
include('connection.php');
$id = $_POST['supplier_id'];
$name = $_POST['supplier_name'];
$item = $_POST['supplier_item'];
$quantity = $_POST['supplier_quantity'];
$amount = $_POST['supplier_amount'];
$tel = $_POST['supplier_tel'];

$sql = "UPDATE `suppliers` SET `name`='$name', `item`='$item', `quantity`='$quantity', `amount`='$amount', `tel`='$tel' WHERE `id`='$id'";
echo mysqli_query($conn, $sql) ? 1 : 0;
mysqli_close($conn);
?>