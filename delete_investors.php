<?php
include 'connection.php';
$id = $_GET["ID"];

$query = "SELECT * FROM investors WHERE PK_Investor_ID = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$sql = "DELETE FROM investors WHERE PK_Investor_ID = '$id'";
$result = mysqli_query($conn, $sql);

if($result){
    header('location:investors.php');
    exit();
}else{
    echo ":( agoeis";
}

?>