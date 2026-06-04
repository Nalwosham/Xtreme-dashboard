

<?php

session_start();

include('connection.php');

$request = $_REQUEST;

$uname = $request['username'];
$password = $request['password'];

$sql = "SELECT * FROM `login_tb` WHERE username = '$uname' AND password = '$password'";

$result = mysqli_query($conn,$sql);
// $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
      
$count = mysqli_num_rows($result);

if ($count == 1) {
    $row = mysqli_fetch_assoc($result);
    $_SESSION['user_id'] = $row['id'];
    
  
    if (strpos($row['username'], 'admin') !== false) {
        echo "Admin";
    } else {
        echo "Agent";
    }
} else {
    echo "0";
}

?>