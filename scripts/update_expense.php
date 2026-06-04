<?php
include('connection.php');

$id = $_POST['expense_id'];
$item = $_POST['expenses_item'];
$quantity = $_POST['expenses_quantity'];
$amount = $_POST['expenses_amount'];

$sql = "UPDATE `expenses` SET `item` = '$item', `quantity` = '$quantity', `amount` = '$amount' WHERE `id` = '$id'";

if (mysqli_query($conn, $sql)) {
    echo 1;
} else {
    echo 0;
}
mysqli_close($conn);
?>