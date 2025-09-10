<?php
    include 'connection.php';

    if(isset($_POST['submits'])){
        $employee = $_POST['employee'];
        $Campaign_Name = $_POST['Campaign_Name'];
        $type = $_POST['type'];
        $start = $_POST['start'];
        $end = $_POST['end'];
        $target = $_POST['target'];
        $Description = $_POST['Description'];
        
        $query = "INSERT INTO marketing (FK_employee_ID, Promotional_Campaign_Name, Type, start_Date, end_Date, target_Audience, Description) 
        VALUES('$employee','$Campaign_Name','$type','$start','$end','$target','$Description')";
        $result = mysqli_query($conn, $query);
        if($result){
            header('location: events_mrkt.php');
            exit();
        }else{
            echo "error";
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
                        <a href="events_mrkt.php"><input class="btn btn-warning" type="button" value="back"></a>
                        <h1 class="text-white text-center">update rooms</h1>
                    </div>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <label class="mt-4 text-white" for="roomtype" >employee ID</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="room type" name="employee">
                            <label class="mt-4 text-white" for="roomtype" >Campaign_Name</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="room type" name="Campaign_Name">
                            <label class="mt-4 text-white" for="roomtype" >type</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="room type" name="type">
                            <label class="mt-4 text-white" for="roomtype" >start Date</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="room type" name="start">
                            <label class="mt-4 text-white" for="roomtype" >end Date</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="room type" name="end">
                            <label class="mt-4 text-white" for="roomtype" >target Audience</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" placeholder="room type" name="target">
                            <label for="rname" class="text-white" >Description</label>
                            <input id="rname"  type="text" class="form-control w-100 " placeholder="room name" name="Description">
                            <center><input type="submit"  class="btn btn-success mt-4 mb-3" name="submits" style="width: 300px;"></center>
                        </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>