<?php
include 'connection.php';
$id = $_GET["ID"];

$query = "SELECT * FROM regulation_unit WHERE PK_RegulationUnit_ID  = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$sql = "DELETE FROM regulation_unit WHERE PK_RegulationUnit_ID = '$id'";
$result = mysqli_query($conn, $sql);

if($result){
    header('location: Regulation_Unit.php');
    exit();
}else{
    echo ":( agoeis";
}

?>