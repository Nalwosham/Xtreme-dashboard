<?php

include('connection.php');

$name = $_POST['supplier_name'];
$item = $_POST['supplier_item'];
$quantity = $_POST['supplier_quantity'];
$amount = $_POST['supplier_amount'];
$tel = $_POST['supplier_tel'];

$sql = "INSERT INTO suppliers (name,item,quantity, amount,tel) VALUES ('$name','$item','$quantity', '$amount', '$tel')";

if (mysqli_query($conn, $sql)) {
 	echo 1;
 } else {
 	echo 0;
 }
  
?>