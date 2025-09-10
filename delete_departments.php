<?php
include 'connection.php';
$id = $_GET["ID"];

$query = "SELECT * FROM department WHERE PK_Department_ID  = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$sql = "DELETE FROM department WHERE PK_Department_ID  = '$id'";
$result = mysqli_query($conn, $sql);

if($result){
    header('location:departments.php');
    exit();
}else{
    echo ":( agoeis";
}

?>