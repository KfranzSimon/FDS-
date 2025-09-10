<?php
include 'connection.php';

if (isset($_POST['submits'])) {

    $FK_Maintenance_ID = mysqli_real_escape_string($conn, $_POST['FK_Maintenance_ID']);
    $FK_Regulation_Unit_ID = mysqli_real_escape_string($conn, $_POST['FK_Regulation_Unit_ID']);
    $Inspection_Type = mysqli_real_escape_string($conn, $_POST['Inspection_Type']);
    $Inspection_Date = mysqli_real_escape_string($conn, $_POST['Inspection_Date']);
    $Inspection_Status = mysqli_real_escape_string($conn, $_POST['Inspection_Status']);
    $Compliance_Status = mysqli_real_escape_string($conn, $_POST['Compliance_Status']);

    //MAG CHECK KUNG MATCH AND FK NGA GE TAWAG DRI SA ORIGINAL TABLE
    $checkMaintenanceQuery = "SELECT PK_Maintenance_ID FROM maintenance WHERE PK_Maintenance_ID = '$FK_Maintenance_ID'";
    $checkRegUnitQuery = "SELECT PK_RegulationUnit_ID FROM regulation_unit WHERE PK_RegulationUnit_ID = '$FK_Regulation_Unit_ID'";

    $maintenanceExists = mysqli_query($conn, $checkMaintenanceQuery);
    $regUnitExists = mysqli_query($conn, $checkRegUnitQuery);

    if (mysqli_num_rows($maintenanceExists) > 0 && mysqli_num_rows($regUnitExists) > 0) {

        $query = "INSERT INTO inspection (FK_Maintenance_ID, FK_Regulation_Unit_ID, Inspection_Type, Inspection_Date, Inspection_Status, Compliance_Status) 
                  VALUES ('$FK_Maintenance_ID', '$FK_Regulation_Unit_ID', '$Inspection_Type', '$Inspection_Date', '$Inspection_Status', '$Compliance_Status')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            header('location: inspection.php');
            exit();
        } else {
            echo "Error inserting data: " . mysqli_error($conn);
        }
    } else {

        if (mysqli_num_rows($maintenanceExists) === 0) {
            echo "Error: Maintenance ID '$FK_Maintenance_ID' does not exist.";
        }
        if (mysqli_num_rows($regUnitExists) === 0) {
            echo "Error: Regulation Unit ID '$FK_Regulation_Unit_ID' does not exist.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body style="background-image: url(images/ferns.jpg);">
    <div class="container">
        <div class="row mb-5">
            <div class="col">
                <div class="card p-5 mt-5 bg-dark shadow">
                    <div class="card-title">
                        <a href="inspection.php"><input class="btn btn-warning" type="button" value="back"></a>
                        <h1 class="text-white text-center">add inspections</h1>
                    </div>
                        <form action="" method="POST" enctype="multipart/form-data">
                        <label class="mt-4 text-white" for="roomtype" >Maintenance</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" name="FK_Maintenance_ID">
                            <label class="mt-4 text-white" for="roomtype" >Reg. Unit</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" name="FK_Regulation_Unit_ID">
                            <label for="rname" class="text-white" >Type</label>
                            <input id="rname"  type="text" class="form-control w-100 " name="Inspection_Type">
                            <label for="rname" class="text-white" >Schedule</label>
                            <input id="rname"  type="text" class="form-control w-100 " name="Inspection_Date">
                            <label for="rname" class="text-white" >Inspection Status</label>
                            <input id="rname"  type="text" class="form-control w-100 " name="Inspection_Status">
                            <label for="rname" class="text-white" >Compliance Status</label>
                            <input id="rname"  type="text" class="form-control w-100 " name="Compliance_Status">
                            <center><input type="submit"  class="btn btn-success mt-4 mb-3" name="submits" style="width: 300px;"></center>
                        </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>


