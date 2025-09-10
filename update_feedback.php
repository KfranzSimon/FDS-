<?php
    include 'connection.php';

    $id = $_GET['ID'];
    $sql = "SELECT * FROM feedback WHERE PK_Feedback_ID = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if(isset($_POST['submits'])){
        $FK_Customer_ID  = $_POST['FK_Customer_ID '];
        $FK_RoomID  = $_POST['FK_RoomID '];
        $Feedback_Date = $_POST['Feedback_Date'];
        $FK_FeedbackRating_ID = $_POST['FK_FeedbackRating_ID'];
        $Feedback_type = $_POST['Feedback_type'];
        $Comments = $_POST['Comments'];
        
        $query = "UPDATE feedback SET FK_Customer_ID='$FK_Customer_ID',FK_RoomID='$FK_RoomID',Feedback_Date='$Feedback_Date',FK_FeedbackRating_ID='$FK_FeedbackRating_ID',Feedback_type='$Feedback_type',Comments='$Comments' WHERE PK_Feedback_ID = '$id'";
        $result = mysqli_query($conn, $query);
        if($result){
            header('location: investors.php');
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
                        <a href="feedback.php"><input class="btn btn-warning" type="button" value="back"></a>
                        <h1 class="text-white text-center">update feedback</h1>
                    </div>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <label for="rname" class="text-white" >FK_Customer_ID</label>
                            <input id="rname"  type="text" class="form-control w-100 " value="<?php echo $row['FK_Customer_ID']; ?>" name="FK_Customer_ID">
                            <label class="mt-4 text-white" for="roomtype" >FK_RoomID</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" value="<?php echo  $row['FK_RoomID'];?>" name="FK_RoomID">
                            <label class="mt-4 text-white" for="roomtype" >Feedback_Date</label>
                            <input  id="roomtype"  type="text" class="form-control   w-100" value="<?php echo  $row['Feedback_Date'];?>" name="Feedback_Date">
                            <label for="rname" class="text-white" >FK_FeedbackRating_ID </label>
                            <input id="rname"  type="text" class="form-control w-100 " value="<?php echo $row['FK_FeedbackRating_ID']; ?>" name="FK_FeedbackRating_ID">
                            <label for="rname" class="text-white" >Feedback_type</label>
                            <input id="rname"  type="text" class="form-control w-100 " value="<?php echo $row['Feedback_type']; ?>" name="Feedback_type">
                            <label for="rname" class="text-white" >Comments</label>
                            <textarea name="Comments" class="mt-5" id="rname"></textarea>
                            <center><input type="submit"  class="btn btn-success mt-4 mb-3" name="submits" style="width: 300px;"></center>
                        </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>