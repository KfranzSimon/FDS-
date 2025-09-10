<?php
include 'connection.php';
$id = $_GET["ID"];

$query = "SELECT * FROM employee_salary_record WHERE PK_Employee_Salary = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$sql = "DELETE FROM employee_salary_record WHERE PK_Employee_Salary = '$id'";
$result = mysqli_query($conn, $sql);

if($result){
    header('location:salary_records.php');
    exit();
}else{
    echo ":( agoeis";
}

?>