<?php
include 'connection.php';
$id = $_GET["ID"];

$query = "SELECT * FROM inspection WHERE PK_Inspection_ID = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$sql = "DELETE FROM inspection WHERE PK_Inspection_ID = '$id'";
$result = mysqli_query($conn, $sql);

if($result){
    header('location:inspection.php');
    exit();
}else{
    echo ":( agoeis";
}

?>