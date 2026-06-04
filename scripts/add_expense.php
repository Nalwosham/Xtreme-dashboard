<?php

include('connection.php');


$item = $_POST['expenses_item'];
$quantity = $_POST['expenses_quantity'];
$amount = $_POST['expenses_amount'];

$sql = "INSERT INTO expenses (item,quantity, amount) VALUES ('$item','$quantity', '$amount')";

if (mysqli_query($conn, $sql)) {
 	echo 1;
 } else {
 	echo 0;
 }
  

?>