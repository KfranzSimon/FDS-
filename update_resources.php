<?php
include 'connection.php';

$id = $_GET['ID'];
$sql = "SELECT * FROM resource WHERE PK_Resource_ID = '$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['submits'])) {
    $resourceName = $_POST['Resource_Name'];
    $fkSupplierId = $_POST['FK_Supplier_ID'];
    $fkInvestorId = $_POST['FK_Investor_ID'];
    $fkRoomId = $_POST['FK_Room_ID'];

    $checkSupplierQuery = "SELECT * FROM supplier WHERE PK_Supplier_ID = '$fkSupplierId'";
    $checkSupplierResult = mysqli_query($conn, $checkSupplierQuery);

    if (mysqli_num_rows($checkSupplierResult) == 0) {
        echo "Error: Supplier ID '$fkSupplierId' does not exist.";
        exit();
    }

    $checkInvestorQuery = "SELECT * FROM investors WHERE PK_Investor_ID = '$fkInvestorId'";
    $checkInvestorResult = mysqli_query($conn, $checkInvestorQuery);

    if (mysqli_num_rows($checkInvestorResult) == 0) {
        echo "Error: Investor ID '$fkInvestorId' does not exist.";
        exit();
    }

    $checkRoomQuery = "SELECT * FROM room WHERE PK_Room_ID = '$fkRoomId'";
    $checkRoomResult = mysqli_query($conn, $checkRoomQuery);

    if (mysqli_num_rows($checkRoomResult) == 0) {
        echo "Error: Room ID '$fkRoomId' does not exist.";
        exit();
    }

    $query = "UPDATE resource SET 
                Resource_Name = '$resourceName', 
                FK_Supplier_ID = '$fkSupplierId', 
                FK_Investor_ID = '$fkInvestorId', 
                FK_Room_ID = '$fkRoomId' 
              WHERE PK_Resource_ID = '$id'";

    $result = mysqli_query($conn, $query);

    if ($result) {
        header('location: resources.php');
        exit();
    } else {
        echo "Error: Could not update data.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Resource</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" 
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN6jIeHz" crossorigin="anonymous"></script>
</head>
<body style="background-image: url(images/ferns.jpg);">
    <div class="container">
        <div class="row mb-5">
            <div class="col">
                <div class="card p-5 mt-5 bg-dark shadow">
                    <div class="card-title">
                        <a href="resources.php"><input class="btn btn-warning" type="button" value="Back"></a>
                        <h1 class="text-white text-center">Update Resource</h1>
                    </div>
                    <form action="" method="POST">
                        <label for="Resource_Name" class="text-white">Resource Name</label>
                        <input id="Resource_Name" type="text" class="form-control w-100" 
                               value="<?php echo $row['Resource_Name']; ?>" name="Resource_Name">

                        <label for="FK_Supplier_ID" class="mt-4 text-white">Supplier ID</label>
                        <input id="FK_Supplier_ID" type="text" class="form-control w-100" 
                               value="<?php echo $row['FK_Supplier_ID']; ?>" name="FK_Supplier_ID">

                        <label for="FK_Investor_ID" class="mt-4 text-white">Investor ID</label>
                        <input id="FK_Investor_ID" type="text" class="form-control w-100" 
                               value="<?php echo $row['FK_Investor_ID']; ?>" name="FK_Investor_ID">

                        <label for="FK_Room_ID" class="mt-4 text-white">Room ID</label>
                        <input id="FK_Room_ID" type="text" class="form-control w-100" 
                               value="<?php echo $row['FK_Room_ID']; ?>" name="FK_Room_ID">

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
