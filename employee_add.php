<?php
include 'connection.php';

if (isset($_POST['submits'])) {
    $FK_Department_id = $_POST['FK_Department_id'];
    $First_Name = $_POST['First_Name'];
    $Last_Name = $_POST['Last_Name'];
    $Phone_Number = $_POST['Phone_Number'];
    $Email = $_POST['Email'];
    $SSS_ID = $_POST['SSS_ID'];
    $PAG_IBIG_ID = $_POST['PAG_IBIG_ID'];
    $PHILHEATH_ID = $_POST['PHILHEATH_ID'];
    $TIN_ID = $_POST['TIN_ID'];
    $HireDate = $_POST['HireDate'];
    $Birthdate = $_POST['Birthdate'];
    $Sex = $_POST['Sex'];
    $Marital_status = $_POST['Marital_status'];
    $Emergency_contact_name = $_POST['Emergency_contact_name'];
    $Emergency_contact_relationship = $_POST['Emergency_contact_relationship'];
    $Emergency_contact_number = $_POST['Emergency_contact_number'];
    $Dependent_name = $_POST['Dependent_name'];
    $Dependent_relationship = $_POST['Dependent_relationship'];

    //MAG CHECK KUNG MATCH AND FK NGA GE TAWAG DRI SA ORIGINAL TABLE
    $checkDepartmentQuery = "SELECT PK_Department_ID FROM department WHERE PK_Department_ID = '$FK_Department_id'";
    $departmentExists = mysqli_query($conn, $checkDepartmentQuery);

    if (mysqli_num_rows($departmentExists) > 0) {
        $query = 
        "INSERT INTO employee (FK_Department_id, First_Name, Last_Name, Phone_Number, Email, SSS_ID, PAG_IBIG_ID, PHILHEATH_ID, TIN_ID, HireDate, Birthdate, Sex, Marital_status, Emergency_contact_name, Emergency_contact_relationship, Emergency_contact_number, Dependent_name, Dependent_relationship) 
        VALUES('$FK_Department_id','$First_Name','$Last_Name','$Phone_Number','$Email','$SSS_ID','$PAG_IBIG_ID','$PHILHEATH_ID','$TIN_ID','$HireDate','$Birthdate','$Sex','$Marital_status','$Emergency_contact_name','$Emergency_contact_relationship','$Emergency_contact_number','$Dependent_name','$Dependent_relationship')";

        $result = mysqli_query($conn, $query);

        if ($result) {
            header('location: employees.php');
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Error: Department ID '$FK_Department_id' does not exist.";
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
                        <a href="employees.php"><input class="btn btn-warning" type="button" value="back"></a>
                        <h1 class="text-white text-center">employee add</h1>
                    </div>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <label class="mt-4 text-white" for="FK_Department_id" >FK_Department_id </label>
                            <input  id="FK_Department_id"  type="number" class="form-control   w-100" name="FK_Department_id">

                            <label class="mt-4 text-white" for="First_Name" >First_Name</label>
                            <input  id="First_Name"  type="text" class="form-control   w-100" name="First_Name">
                            
                            <label class="mt-4 text-white" for="Last_Name" >Last_Name</label>
                            <input  id="Last_Name"  type="text" class="form-control   w-100" name="Last_Name">
                            
                            <label class="mt-4 text-white" for="Phone_Number" >Phone_Number</label>
                            <input  id="Phone_Number"  type="number" class="form-control   w-100" name="Phone_Number">
                            
                            <label class="mt-4 text-white" for="Email" >Email</label>
                            <input  id="Email"  type="text" class="form-control   w-100" name="Email">
                            
                            <label class="mt-4 text-white" for="SSS_ID" >SSS_ID</label>
                            <input  id="SSS_ID"  type="number" class="form-control   w-100" name="SSS_ID">
                            
                            <label class="mt-4 text-white" for="PAG_IBIG_ID" >PAG_IBIG_ID</label>
                            <input  id="PAG_IBIG_ID"  type="number" class="form-control   w-100" name="PAG_IBIG_ID">
                            
                            <label class="mt-4 text-white" for="PHILHEATH_ID" >PHILHEATH_ID</label>
                            <input  id="PHILHEATH_ID"  type="number" class="form-control   w-100" name="PHILHEATH_ID">
                            
                            <label class="mt-4 text-white" for="TIN_ID" >TIN_ID</label>
                            <input  id="TIN_ID"  type="number" class="form-control   w-100" name="TIN_ID">
                            
                            <label class="mt-4 text-white" for="HireDate" >HireDate</label>
                            <input  id="HireDate"  type="date" class="form-control   w-100" name="HireDate">
                            
                            <label class="mt-4 text-white" for="Birthdate" >Birthdate</label>
                            <input  id="Birthdate"  type="date" class="form-control   w-100" name="Birthdate">
                            
                            <label class="mt-4 text-white" for="Sex" >Sex</label>
                            <input  id="Sex"  type="text" class="form-control   w-100" name="Sex">
                            
                            <label class="mt-4 text-white" for="Marital_status" >Marital_status</label>
                            <input  id="Marital_status"  type="text" class="form-control   w-100" name="Marital_status">
                            
                            <label class="mt-4 text-white" for="Emergency_contact_name" >Emergency_contact_name</label>
                            <input  id="Emergency_contact_name"  type="text" class="form-control   w-100" name="Emergency_contact_name">
                            
                            <label class="mt-4 text-white" for="Emergency_contact_relationship" >Emergency_contact_relationship</label>
                            <input  id="Emergency_contact_relationship	"  type="text" class="form-control   w-100" name="Emergency_contact_relationship">
                            
                            <label class="mt-4 text-white" for="Emergency_contact_number" >Emergency_contact_number</label>
                            <input  id="Emergency_contact_number"  type="number" class="form-control   w-100" name="Emergency_contact_number">
                            
                            <label class="mt-4 text-white" for="Dependent_name" >Dependent_name</label>
                            <input  id="Dependent_name"  type="text" class="form-control   w-100" name="Dependent_name">
                            
                            <label class="mt-4 text-white" for="Dependent_relationship" >Dependent_relationship</label>
                            <input  id="Dependent_relationship"  type="text" class="form-control   w-100" name="Dependent_relationship">
                            
                            <center><input type="submit"  class="btn btn-success mt-4 mb-3" name="submits" style="width: 300px;"></center>
                        </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>