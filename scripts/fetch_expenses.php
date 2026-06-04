
<?php
include('connection.php');

$sql = "SELECT * FROM `expenses` " ;
$result = mysqli_query($conn, $sql);

$data = array();

foreach($result as $row){
    $data[] = $row;
}

print json_encode($data);


?>