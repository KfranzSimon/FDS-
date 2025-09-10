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
    .card:hover {
        transform: scale(1.03);
    }
    .card{
        transition: all 2s;
    }
    .text{
        font-weight: bold;
        background-image: linear-gradient(to right, black, blue);
        font-size: 100px; 
        margin-left: 60px;
        -webkit-background-clip: text;
        color: transparent;
    }
</style>
  <body>
    <?php include 'includes/navbar2.php'?>
    <div class="container-fluid">
        <div class="row bg-white">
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
                            <a href="Reservations.php" class="active-link text-black text-decoration-none">Reservation</a>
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
                            <a href="notifications.php" class="active-link text-black text-decoration-none">Notifications</a>
                        </li>
                        <li class="nav-item mt-4 fs-5">
                            <i class="bi bi-question-circle"></i>
                            <a href="feedback.php" class="active-link text-black text-decoration-none">Support</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col" style="background-image: url('imagess/white_bgc.png');">
                <div class="row w-100 mt-5" style="">
                    <p class="text" style=">">Hello, Admin</p>
                </div>  
                <div class="row w-100 h-25 mt-3">
                    <div class="col rounded w-100 d-flex justify-content-center">
                        <div class="row border-bottom border-black rounded w-75 fs-3 bg-warning text-white shadow d-flex" style="text-align: center;">
                            <div class="row">
                                <p >Total Employee</p>
                            </div>
                            <p><span class="text-start p-4" style="margin-left: 20px; font-size: 130px;"><i class="bi bi-book" style=""></i></span><span style="font-size: 130px;">30</span></p>
                        </div>
                    </div>
                    <div class="col w-100 d-flex ">
                        <div class="rounded fs-4  text-white shadow" style="text-align: center; width: 550px; background-image: url('imagess/BlueBG.png');">
                            <p>Total Reservations</p>
                            <div class="row">
                                <div class="col">
                                    <p class=""  style="font-size: 100px;">05</p> 
                                </div>
                                <div class="col" style="font-size: 100px;">
                                    <p class="">10</p>
                                </div>
                                <div class="col" style="font-size: 100px;">
                                    <p class="">20</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <p class="fs-5">daily</p> 
                                </div>
                                <div class="col">
                                    <p class="fs-5">weekly</p>
                                </div>
                                <div class="col">
                                    <p class="fs-5">monthly</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row w-100 mt-5">
                    <div class="col mt-4 rounded w-100  h-25 d-flex justify-content-center">
                        <div class="card w-75 fs-4 bg-warning shadow" style="text-align: center;">
                            <a href="employees.php" class="text-decoration-none text-white align-self-center"><p>View Employee</p></a>
                        </div>
                    </div>
                    <div class="col mt-4 w-100 h-25 d-flex">
                        <div class="card fs-4 shadow" style="text-align: center; width: 550px; background-image: url('imagess/BlueBG.png');">
                            <a href="reservations_tbl.php" class="text-decoration-none text-white align-self-center"><p>View Reservations</p></a>
                        </div>
                    </div>
                </div>
                <div class="row w-100 mt-5" style="height: ;">
                    <div class="col rounded w-100  h-100 d-flex justify-content-end" style="">
                        <div class="col rounded fs-4 bg-light text-white shadow-lg" style=" width: 460px;">
                            <p style="color: #164ea2 ; text-align: center;">Recent Customers</p>
                            <ul class="nav flex-column p-5">
                                        <li class="nav-item text-black "><i class="bi bi-person-circle fs-1 mx-2"></i>Mark Vince Limpahan</li>
                                        <li class="nav-item text-black "><i class="bi bi-person-circle fs-1 mx-2"></i>Karl Franzen Simon</li>
                                        <li class="nav-item text-black "><i class="bi bi-person-circle fs-1 mx-2"></i>Rox Locsin</li>
                                        <li class="nav-item text-black "><i class="bi bi-person-circle fs-1 mx-2"></i>Neil Jhon Sajol</li>
                                        <li class="nav-item text-black "><i class="bi bi-person-circle fs-1 mx-2"></i>Art Chiong</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col  w-100 mx-4 d-flex">
                        <div class="row rounded fs-4 bg-warning text-white shadow-lg">
                                <div class="col border border-top-0 border-start-0 border-bottom-0 border-black border">
                                    <p class="text-black fs-1 text-center font-weight-bold">Individual Study Hub</p>
                                    <ul class="nav flex-column text-center text-black">
                                        <li class="nav-item fs-3">Room 1A</li>
                                        <li class="nav-item fs-3">Room 1B</li>
                                        <li class="nav-item fs-3">Room 1C</li>
                                        <li class="nav-item fs-3">Room 1D</li>
                                    </ul>
                                </div>
                                <div class="col ">
                                    <p class="text-black fs-1 text-center font-weight-bold">Group Study Room</p>
                                    <ul class="nav flex-column text-center text-black">
                                        <li class="nav-item fs-3">Room 1A</li>
                                        <li class="nav-item fs-3">Room 1B</li>
                                        <li class="nav-item fs-3">Room 1C</li>
                                        <li class="nav-item fs-3">Room 1D</li>
                                    </ul>
                                </div>
                        </div>
                    </div>
                </div>
                <div class="row w-100 mt-3">
                    <div class="col rounded mb-5  h-25 w-100 d-flex justify-content-center">
                        <div class="card h-50 w-75 fs-4 bg-warning shadow-lg" style="text-align: center; margin-left: 40px; color: white; background-image: url('imagess/BlueBG.png');">
                            <a href="employees.php" class="text-decoration-none text-white"><p class="mt-1" >Total Employee</p></a>
                        </div>
                    </div>
                    <div class="col mb-5  h-50 w-100 d-flex ">
                        <div class="card fs-4 text-center bg-warning w-75 h-50 shadow-lg">
                            <a class="text-decoration-none text-white" href="rooms.php"><p class="mt-1">Check Room Availability</p></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>