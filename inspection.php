<?php
include 'connection.php';
$query = 'SELECT * FROM inspection';
$result = mysqli_query($conn, $query)
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
  <style>
    .HEADworkspace{
        font-weight: bold;
        background-image: linear-gradient(to right, black, blue);
        font-size: 100px; 
        -webkit-background-clip: text;
        color: transparent;
    }
    a.btn:hover {
        transform: scale(1.1);
        transition: transform 0.5s ease;
    }

    a.btn {
        transition: transform 0.5s ease;
    }
  </style>
  <body>
    <?php include 'includes/navbar2.php'?>
    <div class="container-fluid">
    <div class="row">
            <div class="col-auto col-md-2 vh-100">
                <div class="position-sticky p-3" style="top: 0;">
                    <ul class="nav flex-column mt-5">
                        <li class="nav-item fs-5">
                            <i class="bi bi-menu-button-wide"></i>
                            <a href="admin_dash.php" class="active-link text-black text-decoration-none">Dashboard</a>
                        </li>
                        <li class="nav-item mt-4 fs-5">
                            <i class="bi bi-person-workspace"></i>
                            <a href="workspace.php" class="active-link text-black text-decoration-none">Workspace</a>
                        </li>
                        <li class="nav-item mt-4 fs-5">
                            <i class="bi bi-building-check"></i>
                            <a href="reservations.php" class="active-link text-black text-decoration-none">Reservation</a>
                        </li>
                        <li class="nav-item mt-4 fs-5">
                            <i class="bi bi-pencil-square"></i>
                            <a href="employees.php" class="active-link text-black text-decoration-none">Employees</a>
                        </li>
                        <li class="nav-item mt-4 fs-5">
                            <i class="bi bi-chat-left"></i>
                            <a href="customer_service.php" class="active-link text-black text-decoration-none">Services</a>
                        </li>
                        <li class="nav-item mt-4 fs-5">
                            <i class="bi bi-flag"></i>
                            <a href="notifications.php" class="active-link text-black text-decoration-none">Notification</a>
                        </li>
                        <li class="nav-item mt-4 fs-5">
                            <i class="bi bi-question-circle"></i>
                            <a href="" class="active-link text-black text-decoration-none">Support</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col" style="background-image: url('imagess/white_bgc.png');">
                <div class="row ms-3 mt-3 pt-5">
                        <p class="HEADworkspace" style=" ">Inspections.</p>
                        <p class="fs-3">viewing all Maintenance atttributes</p>
                </div>
                    <div class="row  mt-3 justify-content-around mb-5 w-100">
                        <div class="card card-body shadow col-6" style="">
                            <div class="row d-flex justify-content-end">
                                <a class="btn text-white shadow w-25 rounded-pill mx-3 px-5 mb-3" href="inspection_add.php" style="background-image: linear-gradient(to right,black,blue);">ADD</a>
                            </div>
                            <table class="table table-striped" style="">
                                <tr>
                                    <th>
                                        <p>Inspection ID</p>
                                    </th>
                                    <th>
                                        <p>Maintenance</p>
                                    </th>
                                    <th>
                                        <p>Reg. Unit</p>
                                    </th>
                                    <th>
                                        <p>Type</p>
                                    </th>
                                    <th>
                                        <p>Schedule</p>
                                    </th>
                                    <th>
                                        <p>Inspection Status</p>
                                    </th>
                                    <th>
                                        <p>Compliance Status</p>
                                    </th>
                                    <th class="border-start border-bottom-0 border-black">
                                    </th>
                                </tr>
                                <?php while ($row = mysqli_fetch_assoc($result)) {?>
                                <tr>
                                    <td><?php echo $row["PK_Inspection_ID"]?></td>
                                    <td><?php echo $row["FK_Maintenance_ID"]?></td>
                                    <td><?php echo $row["FK_Regulation_Unit_ID"]?></td>
                                    <td><?php echo $row["Inspection_Type"]?></td>
                                    <td><?php echo $row["Inspection_Date"]?></td>
                                    <td><?php echo $row["Inspection_Status"]?></td>
                                    <td><?php echo $row["Compliance_Status"]?></td>
                                    <td class="border-start border-bottom-0 border-black">
                                        <a class="" style="color: #082b63;" href="update_inspection.php?ID=<?php echo $row["PK_Inspection_ID"]?>"><i class="bi bi-pencil fs-5  ms-5"></i></a>
                                        <a class=""  style="color: #082b63;" href="delete_inspection.php?ID=<?php echo $row["PK_Inspection_ID"]?>"><i class="bi bi-trash3-fill fs-5 ms-2"></i></a>
                                    </td>
                                </tr>
                                <?php }?>
                            </table>
                        </div>
                    </div>
                    <div class="row d-flex justify-content-center mb-3">
                        <a class="btn text-white shadow w-25 rounded mx-3 px-5" href="maintenance.php" style="background-image: linear-gradient(to right,black,blue);">View Maintenance</a>
                    </div>
                </div>
            </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>