<?php
include 'connection.php';

if (isset($_POST['submits'])) {
    $resourceName = $_POST['Resource_Name'];
    $supplierID = $_POST['FK_Supplier_ID'];
    $investorID = $_POST['FK_Investor_ID'];
    $roomID = $_POST['FK_Room_ID'];

    //MAG CHECK KUNG MATCH AND FK NGA GE TAWAG DRI SA ORIGINAL TABLE
    $checkSupplierQuery = "SELECT * FROM supplier WHERE PK_Supplier_ID = '$supplierID'";
    $checkSupplierResult = mysqli_query($conn, $checkSupplierQuery);
    if (mysqli_num_rows($checkSupplierResult) == 0) {
        echo "Error: Supplier ID '$supplierID' does not exist.";
        exit();
    }
   //MAG CHECK KUNG MATCH AND FK NGA GE TAWAG DRI SA ORIGINAL TABLE
    $checkInvestorQuery = "SELECT * FROM investors WHERE PK_Investor_ID = '$investorID'";
    $checkInvestorResult = mysqli_query($conn, $checkInvestorQuery);
    if (mysqli_num_rows($checkInvestorResult) == 0) {
        echo "Error: Investor ID '$investorID' does not exist.";
        exit();
    }
   //MAG CHECK KUNG MATCH AND FK NGA GE TAWAG DRI SA ORIGINAL TABLE
    $checkRoomQuery = "SELECT * FROM room WHERE PK_room_ID = '$roomID'";
    $checkRoomResult = mysqli_query($conn, $checkRoomQuery);
    if (mysqli_num_rows($checkRoomResult) == 0) {
        echo "Error: Room ID '$roomID' does not exist.";
        exit();
    }

    $query = "INSERT INTO resource (Resource_Name, FK_Supplier_ID, FK_Investor_ID, FK_Room_ID) 
              VALUES ('$resourceName', '$supplierID', '$investorID', '$roomID')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header('location: resources.php');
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
    <title>Add Resource</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body style="background-image: url(images/ferns.jpg);">
    <div class="container">
        <div class="row mb-5">
            <div class="col">
                <div class="card p-5 mt-5 bg-dark shadow">
                    <div class="card-title">
                        <a href="resources.php">
                            <input class="btn btn-warning" type="button" value="Back">
                        </a>
                        <h1 class="text-white text-center">Add Resource</h1>
                    </div>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <label for="resourceName" class="text-white">Resource Name</label>
                        <input id="resourceName" type="text" class="form-control w-100" placeholder="Resource Name" name="Resource_Name">
                        
                        <label class="mt-4 text-white" for="supplierID">FK_Supplier_ID</label>
                        <input id="supplierID" type="text" class="form-control w-100" placeholder="Supplier ID" name="FK_Supplier_ID">
                        
                        <label class="mt-4 text-white" for="investorID">FK_Investor_ID</label>
                        <input id="investorID" type="text" class="form-control w-100" placeholder="Investor ID" name="FK_Investor_ID">
                        
                        <label class="mt-4 text-white" for="roomID">FK_Room_ID</label>
                        <input id="roomID" type="text" class="form-control w-100" placeholder="Room ID" name="FK_Room_ID">
                        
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
