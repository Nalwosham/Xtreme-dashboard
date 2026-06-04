<?php
// scripts/delete_supplier.php
include('connection.php');

if (isset($_POST['id']) && is_numeric($_POST['id'])) {
    
    $supplier_id = (int)$_POST['id'];
    
    $sql = "DELETE FROM `suppliers` WHERE `id` = " . $supplier_id;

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