<?php

include('connection.php');


$item = $_POST['sales_item'];
$quantity = $_POST['sales_quantity'];
$amount = $_POST['sales_amount'];

$sql = "INSERT INTO sales (item,quantity, amount) VALUES ('$item','$quantity', '$amount')";

if (mysqli_query($conn, $sql)) {
 	echo 1;
 } else {
 	echo 0;
 }
  

?>