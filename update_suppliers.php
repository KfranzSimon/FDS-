<?php
    include 'connection.php';

    $id = $_GET['ID'];
    $sql = "SELECT * FROM supplier WHERE PK_Supplier_ID = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if(isset($_POST['submits'])){
        $Supplier_Name = $_POST['Supplier_Name'];
        $Email = $_POST['Email'];
        $Phone_Number = $_POST['Phone_Number'];
        
        $query = "UPDATE supplier SET Supplier_Name='$Supplier_Name',Email='$Email',Phone_Number='$Phone_Number' WHERE PK_Supplier_ID = '$id'";
        $result = mysqli_query($conn, $query);
        if($result){
            header('location: suppliers.php');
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
                        <img class="card-image-top w-50" src="imagess/<?php ?>" alt="">
                    </div>
                    <div class="card-title">
                        <a href="suppliers.php"><input class="btn btn-warning" type="button" value="back"></a>
                        <h1 class="text-white text-center">update suppliers</h1>
                    </div>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <label for="rname" class="text-white" >Supplier_Name</label>
                            <input id="rname"  type="text" class="form-control w-100 " value="<?php echo $row['Supplier_Name']; ?>" name="Supplier_Name">
                            <label class="mt-4 text-white" for="roomtype" >Email</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" value="<?php echo  $row['Email'];?>" name="Email">
                            <label class="mt-4 text-white" for="roomtype" >Phone_Number</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" value="<?php echo  $row['Phone_Number'];?>" name="Phone_Number">
                            <center><input type="submit"  class="btn btn-success mt-4 mb-3" name="submits" style="width: 300px;"></center>
                        </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>