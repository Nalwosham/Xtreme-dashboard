<?php

include('connection.php');

if (isset($_POST['id']) && is_numeric($_POST['id'])) {

    $id = (int)$_POST['id'];

    $sql = "DELETE FROM `credits` WHERE `id` = " . $id;
    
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