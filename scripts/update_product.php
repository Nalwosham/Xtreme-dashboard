<?php

include('connection.php');

$id = $_POST['product_id'];
$name = $_POST['product_name'];
$quantity = $_POST['quantity'];
$price = $_POST['price'];
$specifications = $_POST['specifications'];


$sql = "UPDATE `products` 
        SET `name` = '$name', 
            `quantity` = '$quantity', 
            `price` = '$price', 
            `specifications` = '$specifications' 
        WHERE `id` = '$id'";


if (mysqli_query($conn, $sql)) {
    echo 1;
 } else {
    echo 0;
 }

mysqli_close($conn);
?>