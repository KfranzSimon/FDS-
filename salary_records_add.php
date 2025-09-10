<?php
include 'connection.php';

if (isset($_POST['submits'])) {
    $employeeID = $_POST['FK_Employee_ID'];
    $bonuses = $_POST['Bonuses'];
    $deductions = $_POST['Deductions'];
    $netSalary = $_POST['Net_Salary'];
    $payrollDate = $_POST['Payroll_date'];
    $status = $_POST['Status'];

    //MAG CHECK KUNG MATCH AND FK NGA GE TAWAG DRI SA ORIGINAL TABLE
    $checkEmployeeQuery = "SELECT * FROM employee WHERE PK_Employee_ID = '$employeeID'";
    $checkEmployeeResult = mysqli_query($conn, $checkEmployeeQuery);
    if (mysqli_num_rows($checkEmployeeResult) == 0) {
        echo "Error: Employee ID '$employeeID' does not exist.";
        exit();
    }

    $query = "INSERT INTO employee_salary_record (FK_Employee_ID, Bonuses, Deductions, Net_Salary, Payroll_date, Status) 
              VALUES ('$employeeID', '$bonuses', '$deductions', '$netSalary', '$payrollDate', '$status')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        header('location: employee_salary.php');
        exit();
    } else {
        echo "Error: Could not insert data.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Salary Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body style="background-image: url(images/ferns.jpg);">
    <div class="container">
        <div class="row mb-5">
            <div class="col">
                <div class="card p-5 mt-5 bg-dark shadow">
                    <div class="card-title">
                        <a href="salary_records.php">
                            <input class="btn btn-warning" type="button" value="Back">
                        </a>
                        <h1 class="text-white text-center">Add Salary Record</h1>
                    </div>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <label for="employeeID" class="text-white">Employee ID</label>
                        <input id="employeeID" type="text" class="form-control w-100" placeholder="Employee ID" name="FK_Employee_ID">

                        <label class="mt-4 text-white" for="bonuses">Bonuses</label>
                        <input id="bonuses" type="text" class="form-control w-100" placeholder="Bonuses" name="Bonuses">

                        <label class="mt-4 text-white" for="deductions">Deductions</label>
                        <input id="deductions" type="text" class="form-control w-100" placeholder="Deductions" name="Deductions">

                        <label class="mt-4 text-white" for="netSalary">Net Salary</label>
                        <input id="netSalary" type="text" class="form-control w-100" placeholder="Net Salary" name="Net_Salary">

                        <label class="mt-4 text-white" for="payrollDate">Payroll Date</label>
                        <input id="payrollDate" type="date" class="form-control w-100" name="Payroll_date">

                        <label class="mt-4 text-white" for="status">Status</label>
                        <input id="status" type="text" class="form-control w-100" placeholder="Status" name="Status">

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
