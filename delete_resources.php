<?php
include 'connection.php';
$id = $_GET["ID"];

$query = "SELECT * FROM resource WHERE PK_Resource_ID  = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$sql = "DELETE FROM resource WHERE PK_Resource_ID  = '$id'";
$result = mysqli_query($conn, $sql);

if($result){
    header('location: resources.php');
    exit();
}else{
    echo ":( agoeis";
}

?>