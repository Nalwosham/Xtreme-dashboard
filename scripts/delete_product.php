<?php
include('connection.php');

if (isset($_POST['id'])) {
    
    $product_id = (int)$_POST['id'];
    $sql = "DELETE FROM products WHERE id = " . $product_id;

    if (mysqli_query($conn, $sql)) {
       
        echo 1;
    } else {
        echo 0;
    }
} else {
    echo 0;
}

$conn->close();
?>