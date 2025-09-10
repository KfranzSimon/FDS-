<?php
    include 'connection.php';
    session_start();

    $id = $_GET['ID'];
    $sql = "SELECT * FROM reservation WHERE FK_customer_ID = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body style="background-image: url('imagess/white_bgc.png')">
    <div class="container mt-5">
        <h1 class="text-center mb-4">Reservations</h1>
        <a href="cust_hello.php" class="btn btn-primary mb-4">Back to Dashboard</a>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Reservation ID</th>
                        <th>Employee Name</th>
                        <th>Reservation Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Total Service Fee</th>
                        <th>Total Amount Due</th>
                        <th>Payment Method</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['PK_reservationID'];?></td>
                            <td><?php echo $row['FK_Employee_ID']; ?></td>
                            <td><?php echo $row['reservation_date']; ?></td>
                            <td><?php echo $row['startTime']; ?></td>
                            <td><?php echo $row['endTime']; ?></td>
                            <td><?php echo $row['Total_Service_Fee']; ?></td>
                            <td><?php echo $row['total_Amount_Due']; ?></td>
                            <td><?php echo $row['Payment_Method']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning" role="alert">
                No reservations found.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
