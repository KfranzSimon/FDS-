<?php
    include 'connection.php';

    $id = $_GET['ID'];
    $sql = "SELECT * FROM regulation_unit WHERE PK_RegulationUnit_ID = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if(isset($_POST['submits'])){
        $Unit_Name = $_POST['Unit_Name'];
        $phone_Number = $_POST['phone_Number'];
        $Email = $_POST['Email'];
        $Address = $_POST['Address'];
        $Website = $_POST['Website'];

        $query = "UPDATE regulation_unit SET Unit_Name='$Unit_Name',phone_Number='$phone_Number',Email='$Email', Address='$Address',Website='$Website' WHERE PK_RegulationUnit_ID = '$id'";
        $result = mysqli_query($conn, $query);
        if($result){
            header('location: Regulation_Unit.php');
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
                    <div class="image-container d-flex justify-content-center" >
                        <img class="card-image-top w-50" src="imagess/" alt="">
                    </div>
                    <div class="card-title">
                        <a href="Regulation_Unit.php"><input class="btn btn-warning" type="button" value="back"></a>
                        <h1 class="text-white text-center">update regulation unit</h1>
                    </div>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <label for="rname" class="text-white" >Unit_Name</label>
                            <input id="rname"  type="text" class="form-control w-100 " value="<?php echo $row['Unit_Name']; ?>" name="Unit_Name">
                            <label class="mt-4 text-white" for="roomtype" >Phone Number</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" value="<?php echo  $row['phone_Number'];?>" name="phone_Number">
                            <label class="mt-4 text-white" for="roomtype" >Email</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" value="<?php echo  $row['Email'];?>" name="Email">
                            <label class="mt-4 text-white" for="roomtype" >Address</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" value="<?php echo  $row['Address'];?>" name="Address">
                            <label class="mt-4 text-white" for="roomtype" >Website</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" value="<?php echo  $row['Website'];?>" name="Website">
                            <center><input type="submit"  class="btn btn-success mt-4 mb-3" name="submits" style="width: 300px;"></center>
                        </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>