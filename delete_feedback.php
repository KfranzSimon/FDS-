<?php
include 'connection.php';
$id = $_GET["ID"];

$query = "SELECT * FROM feedback WHERE PK_Feedback_ID  = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$sql = "DELETE FROM feedback WHERE PK_Feedback_ID  = '$id'";
$result = mysqli_query($conn, $sql);

if($result){
    header('location: feedback.php');
    exit();
}else{
    echo ":( agoeis";
}

?>