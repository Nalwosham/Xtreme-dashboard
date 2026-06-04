<?php

include('connection.php');


$name = $_POST['product_name'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$specifications = $_POST['specifications'];

$sql = "INSERT INTO products (name, price, quantity, specifications) VALUES ('$name', '$price', '$quantity', '$specifications')";

if (mysqli_query($conn, $sql)) {
 	echo 1;
 } else {
 	echo 0;
 }
  

?>