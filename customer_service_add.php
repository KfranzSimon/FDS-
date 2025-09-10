<?php
include 'connection.php';

if (isset($_POST['submits'])) {
    $customerID = $_POST['FK_Customer_ID'];
    $employeeID = $_POST['FK_Employee_ID'];
    $requestType = $_POST['Request_Type'];
    $dateTimeRequested = $_POST['Date_TIME_Requested'];
    $serviceDescription = $_POST['Service_Description'];
    $status = $_POST['Status'];
    $serviceFee = $_POST['Service_Fee'];

    $checkCustomerQuery = "SELECT * FROM customer WHERE PK_Customer_ID = '$customerID'";
    $checkCustomerResult = mysqli_query($conn, $checkCustomerQuery);
    if (mysqli_num_rows($checkCustomerResult) == 0) {
        echo "Error: Customer ID '$customerID' does not exist.";
        exit();
    }

    $checkEmployeeQuery = "SELECT * FROM employee WHERE PK_Employee_ID = '$employeeID'";
    $checkEmployeeResult = mysqli_query($conn, $checkEmployeeQuery);
    if (mysqli_num_rows($checkEmployeeResult) == 0) {
        echo "Error: Employee ID '$employeeID' does not exist.";
        exit();
    }

    $query = "INSERT INTO customer_service 
              (FK_Customer_ID, FK_Employee_ID, Request_Type, Date_TIME_Requested, Service_Description, Status, Service_Fee) 
              VALUES ('$customerID', '$employeeID', '$requestType', '$dateTimeRequested', '$serviceDescription', '$status', '$serviceFee')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header('location: customer_service.php');
        exit();
    } else {
        echo "Error: Could not insert data.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Customer Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body style="background-image: url(images/ferns.jpg);">
    <div class="container">
        <div class="row mb-5">
            <div class="col">
                <div class="card p-5 mt-5 bg-dark shadow">
                    <div class="card-title">
                        <a href="customer_service.php">
                            <input class="btn btn-warning" type="button" value="Back">
                        </a>
                        <h1 class="text-white text-center">Add Customer Service</h1>
                    </div>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <label for="customerID" class="text-white">FK_Customer_ID</label>
                        <input id="customerID" type="text" class="form-control w-100" placeholder="Customer ID" name="FK_Customer_ID">

                        <label class="mt-4 text-white" for="employeeID">FK_Employee_ID</label>
                        <input id="employeeID" type="text" class="form-control w-100" placeholder="Employee ID" name="FK_Employee_ID">

                        <label class="mt-4 text-white" for="requestType">Request Type</label>
                        <input id="requestType" type="text" class="form-control w-100" placeholder="Request Type" name="Request_Type">

                        <label class="mt-4 text-white" for="dateTimeRequested">Date/Time Requested</label>
                        <input id="dateTimeRequested" type="text" class="form-control w-100" placeholder="YYYY-MM-DD HH:MM:SS" name="Date_TIME_Requested">

                        <label class="mt-4 text-white" for="serviceDescription">Service Description</label>
                        <input id="serviceDescription" type="text" class="form-control w-100" placeholder="Service Description" name="Service_Description">

                        <label class="mt-4 text-white" for="status">Status</label>
                        <input id="status" type="text" class="form-control w-100" placeholder="Status" name="Status">

                        <label class="mt-4 text-white" for="serviceFee">Service Fee</label>
                        <input id="serviceFee" type="text" class="form-control w-100" placeholder="Service Fee" name="Service_Fee">

                        <center>
                            <input type="submit" class="btn btn-success mt-4 mb-3" name="submits" style="width: 300px;">
                        </center>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
