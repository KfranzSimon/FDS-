<?php
    include 'connection.php';

    $id = $_GET['ID'];
    $sql = "SELECT * FROM inspection WHERE PK_Inspection_ID  = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);


    if(isset($_POST['submits'])){
        $FK_Maintenance_ID = $_POST['FK_Maintenance_ID'];
        $FK_Regulation_Unit_ID = $_POST['FK_Regulation_Unit_ID'];
        $Inspection_Type = $_POST['Inspection_Type'];
        $Inspection_Date = $_POST['Inspection_Date'];
        $Inspection_Status = $_POST['Inspection_Status'];
        $Compliance_Status = $_POST['Compliance_Status'];
        
        $query = "UPDATE inspection SET FK_Maintenance_ID='$FK_Maintenance_ID',FK_Regulation_Unit_ID='$FK_Regulation_Unit_ID',Inspection_Type='$Inspection_Type',Inspection_Date='$Inspection_Date',Inspection_Status='$Inspection_Status',
        Compliance_Status='$Compliance_Status' WHERE PK_Inspection_ID = '$id'";
        $result = mysqli_query($conn, $query);
        if($result){
            header('location: inspection.php');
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
                        <a href="investors.php"><input class="btn btn-warning" type="button" value="back"></a>
                        <h1 class="text-white text-center">update rooms</h1>
                    </div>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <label class="mt-4 text-white" for="roomtype" >Maintenance</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" value="<?php echo  $row['FK_Maintenance_ID'];?>" name="FK_Maintenance_ID">
                            <label class="mt-4 text-white" for="roomtype" >Reg. Unit</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" value="<?php echo  $row['FK_Regulation_Unit_ID '];?>" name="FK_Regulation_Unit_ID">
                            <label for="rname" class="text-white" >Type</label>
                            <input id="rname"  type="text" class="form-control w-100 " value="<?php echo $row['Inspection_Type']; ?>" name="Inspection_Type">
                            <label for="rname" class="text-white" >Schedule</label>
                            <input id="rname"  type="text" class="form-control w-100 " value="<?php echo $row['Inspection_Date']; ?>" name="Inspection_Date">
                            <label for="rname" class="text-white" >Inspection Status</label>
                            <input id="rname"  type="text" class="form-control w-100 " value="<?php echo $row['Inspection_Status']; ?>" name="Inspection_Status">
                            <label for="rname" class="text-white" >Compliance Status</label>
                            <input id="rname"  type="text" class="form-control w-100 " value="<?php echo $row['Compliance_Status']; ?>" name="Compliance_Status">
                            <center><input type="submit"  class="btn btn-success mt-4 mb-3" name="submits" style="width: 300px;"></center>
                        </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>