<?php
include('connection.php');

if (isset($_POST['id'])) {
    // Cast to integer to prevent basic SQL injection
    $sale_id = (int)$_POST['id'];
    $sql = "DELETE FROM sales WHERE id = " . $sale_id;

    if (mysqli_query($conn, $sql)) {
        // Return 1 for success
        echo 1;
    } else {
        echo 0;
    }
} else {
    echo 0;
}

$conn->close();
?>