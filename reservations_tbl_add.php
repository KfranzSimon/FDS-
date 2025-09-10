<?php
    include 'connection.php';

    if (isset($_POST['submits'])) {
        $PK_reservationID = $_POST['PK_reservationID'];
        $FK_customer_ID = $_POST['FK_customer_ID'];
        $FK_Employee_ID = $_POST['FK_Employee_ID'];
        $FK_room_ID = $_POST['FK_room_ID'];
        $reservation_date = $_POST['reservation_date'];
        $startTime = $_POST['startTime'];
        $endTime = $_POST['endTime'];
        $Total_Service_Fee = $_POST['Total_Service_Fee'];
        $total_Amount_Due = $_POST['total_Amount_Due'];
        $Payment_Method = $_POST['Payment_Method'];

        $checkCustomerQuery = "SELECT * FROM customer WHERE PK_Customer_ID = '$FK_customer_ID'";
        $checkCustomerResult = mysqli_query($conn, $checkCustomerQuery);

        if (mysqli_num_rows($checkCustomerResult) > 0) {
            $checkRoomQuery = "SELECT * FROM room WHERE PK_room_ID = '$FK_room_ID'";
            $checkRoomResult = mysqli_query($conn, $checkRoomQuery);

            if (mysqli_num_rows($checkRoomResult) > 0) {
                $query = "INSERT INTO reservation (PK_reservationID, FK_customer_ID, FK_Employee_ID, FK_room_ID, reservation_date, startTime, endTime, Total_Service_Fee, total_Amount_Due, Payment_Method)
                VALUES('$PK_reservationID', '$FK_customer_ID', '$FK_Employee_ID', '$FK_room_ID', '$reservation_date', '$startTime', '$endTime', '$Total_Service_Fee', '$total_Amount_Due', '$Payment_Method')";

                $result = mysqli_query($conn, $query);

                if ($result) {
                    header('Location: reservations.php');
                    exit();
                } else {
                    echo "Error: Could not insert data.";
                }
            } else {
                echo "Error: Room ID does not exist.";
            }
        } else {
            echo "Error: Customer ID does not exist.";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Add</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body style="background-image: url(images/ferns.jpg);">
    <div class="container">
        <div class="row mb-5">
            <div class="col">
                <div class="card p-5 mt-5 bg-dark shadow">
                    <div class="card-title">
                        <a href="reservations.php"><input class="btn btn-warning" type="button" value="Back"></a>
                        <h1 class="text-white text-center">Add Reservation</h1>
                    </div>
                    <form action="" method="POST">
                        <label for="PK_reservationID" class="mt-4 text-white">Reservation ID</label>
                        <input id="PK_reservationID" type="text" class="form-control w-100" name="PK_reservationID">

                        <label for="FK_customer_ID" class="mt-4 text-white">Customer ID</label>
                        <input id="FK_customer_ID" type="text" class="form-control w-100" name="FK_customer_ID">

                        <label for="FK_Employee_ID" class="mt-4 text-white">Employee ID</label>
                        <input id="FK_Employee_ID" type="text" class="form-control w-100" name="FK_Employee_ID">

                        <label for="FK_room_ID" class="mt-4 text-white">Room ID</label>
                        <input id="FK_room_ID" type="text" class="form-control w-100" name="FK_room_ID">

                        <label for="reservation_date" class="mt-4 text-white">Reservation Date</label>
                        <input id="reservation_date" type="date" class="form-control w-100" name="reservation_date">

                        <label for="startTime" class="mt-4 text-white">Start Time</label>
                        <input id="startTime" type="time" class="form-control w-100" name="startTime">

                        <label for="endTime" class="mt-4 text-white">End Time</label>
                        <input id="endTime" type="time" class="form-control w-100" name="endTime">

                        <label for="Total_Service_Fee" class="mt-4 text-white">Total Service Fee</label>
                        <input id="Total_Service_Fee" type="text" class="form-control w-100" name="Total_Service_Fee">

                        <label for="total_Amount_Due" class="mt-4 text-white">Total Amount Due</label>
                        <input id="total_Amount_Due" type="text" class="form-control w-100" name="total_Amount_Due">

                        <label for="Payment_Method" class="mt-4 text-white">Payment Method</label>
                        <input id="Payment_Method" type="text" class="form-control w-100" name="Payment_Method">

                        <center><input type="submit" class="btn btn-success mt-4 mb-3" name="submits" style="width: 300px;"></center>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
