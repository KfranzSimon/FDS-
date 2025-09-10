<?php
include 'connection.php';
$id = $_GET["ID"];

$query = "SELECT * FROM room WHERE PK_room_ID   = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$sql = "DELETE FROM room WHERE PK_room_ID = '$id'";
$result = mysqli_query($conn, $sql);

if($result){
    header('location: rooms.php');
    exit();
}else{
    echo ":( agoeis";
}

?>