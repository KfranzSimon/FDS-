<?php
    include 'connection.php';

    $id = $_GET['ID'];
    $sql = "SELECT * FROM department WHERE PK_Department_ID   = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);


    if(isset($_POST['submits'])){
        $Department_Role  = $_POST['Department_Role '];
        $Description = $_POST['Description'];
        $Default_Salary = $_POST['Default_Salary'];
        
        $query = "UPDATE department SET Department_Role='$Department_Role',Description='$Description',Default_Salary='$Default_Salary' WHERE PK_Department_ID = '$id'";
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
                        <a href="departments.php"><input class="btn btn-warning" type="button" value="back"></a>
                        <h1 class="text-white text-center">update rooms</h1>
                    </div>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <label class="mt-4 text-white" for="roomtype" >department role</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" value="<?php echo  $row['Department_Role'];?>" name="Department_Role">
                            <label for="rname" class="text-white" >Description</label>
                            <input id="rname"  type="text" class="form-control w-100 " value="<?php echo $row['Description']; ?>" name="Description">
                            <label for="rname" class="text-white" >Default_Salary</label>
                            <input id="rname"  type="text" class="form-control w-100 " value="<?php echo $row['Default_Salary']; ?>" name="Default_Salary">
                            <center><input type="submit"  class="btn btn-success mt-4 mb-3" name="submits" style="width: 300px;"></center>
                        </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>