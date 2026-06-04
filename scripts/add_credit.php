<?php

include('connection.php');

$name = $_POST['credits_name'];
$item = $_POST['credits_item'];
$quantity = $_POST['credits_quantity'];
$amount = $_POST['credits_amount'];
$tel = $_POST['credits_tel'];

$sql = "INSERT INTO credits (name,item,quantity, amount,tel) VALUES ('$name','$item','$quantity', '$amount', '$tel')";

if (mysqli_query($conn, $sql)) {
 	echo 1;
 } else {
 	echo 0;
 }
  

?>