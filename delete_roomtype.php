<?php
include 'connection.php';
$id = $_GET["ID"];

$query = "SELECT * FROM room_type WHERE PK_roomType_ID = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$sql = "DELETE FROM room_type WHERE PK_roomType_ID = '$id'";
$result = mysqli_query($conn, $sql);

if($result){
    header('location:room_type.php');
    exit();
}else{
    echo ":( agoeis";
}

?>