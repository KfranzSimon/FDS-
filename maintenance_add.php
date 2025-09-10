<?php
    include 'connection.php';

    if(isset($_POST['submits'])){
        $Room_ID = $_POST['Room_ID'];         
        $Employee = $_POST['Employee'];
        $Resources_ID = $_POST['Resources_ID'];
        $Maintenance_type = $_POST['Maintenance_type'];
        $Maintenance_Description = $_POST['Maintenance_Description'];
        $Scheduled_Date = $_POST['Scheduled_Date'];
        $Maintenance_Status = $_POST['Maintenance_Status'];
        $Cost = $_POST['Cost'];

         //MAG CHECK KUNG MATCH AND FK NGA GE TAWAG DRI SA ORIGINAL TABLE
        $checkRoomQuery = "SELECT * FROM room WHERE PK_room_ID = '$Room_ID'";
        $checkRoomResult = mysqli_query($conn, $checkRoomQuery);

        if (mysqli_num_rows($checkRoomResult) > 0) {
            $query = "INSERT INTO maintenance (FK_Room_ID, FK_Employee, FK_Resources_ID, Maintenance_type, Maintenance_Description, Scheduled_Date, Maintenance_Status, `Maintenance_Cost_₱`) 
                VALUES('$Room_ID','$Employee','$Resources_ID','$Maintenance_type','$Maintenance_Description','$Scheduled_Date','$Maintenance_Status','$Cost')";
            $result = mysqli_query($conn, $query);

            if($result){
                header('location: maintenance.php');
                exit();
            } else {
                echo "Error: Could not insert data.";
            }
        } else {
            echo "Error: Room ID does not exist.";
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
                        <a href="maintenance.php"><input class="btn btn-warning" type="button" value="back"></a>
                        <h1 class="text-white text-center">Add Investors</h1>
                    </div>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <label for="rname" class="text-white" >FK_Room_ID</label>
                            <input id="rname"  type="text" class="form-control w-100 " placeholder="Company Name" name="Room_ID">
                            <label class="mt-4 text-white" for="roomtype" >FK_Employee</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="Email" name="Employee">
                            <label class="mt-4 text-white" for="roomtype" >FK_Resources_ID</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="Phone Number" name="Resources_ID">
                            <label class="mt-4 text-white" for="roomtype" >	Maintenance_type</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="Phone Number" name="Maintenance_type">
                            <label class="mt-4 text-white" for="roomtype" >Maintenance_Description</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="Phone Number" name="Maintenance_Description">
                            <label class="mt-4 text-white" for="roomtype" >Scheduled_Date</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="Phone Number" name="Scheduled_Date">
                            <label class="mt-4 text-white" for="roomtype" >Maintenance_Status</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="Phone Number" name="Maintenance_Status">
                            <label class="mt-4 text-white" for="roomtype" >Maintenance_Cost_₱</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="Phone Number" name="Cost">
                            <center><input type="submit"  class="btn btn-success mt-4 mb-3" name="submits" style="width: 300px;"></center>
                        </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>