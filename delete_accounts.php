<?php
include 'connection.php';
$id = $_GET["ID"];

$query = "SELECT * FROM customer WHERE PK_Customer_ID = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$sql = "DELETE FROM customer WHERE PK_Customer_ID = '$id'";
$result = mysqli_query($conn, $sql);

if($result){
    header('location:accounts.php');
    exit();
}else{
    echo ":( agoeis";
}

?>