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
  </style>
  <body>
    <?php include 'includes/navbar2.php'?>
    <div class="container-fluid">
    <div class="row">
            <div class="col-auto col-md-2 vh-100 shadow">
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
                            <a href="" class="active-link text-black text-decoration-none">Reservation</a>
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
                            <a href="feedback.php" class="active-link text-black text-decoration-none">Support</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col" style="background-image: url('imagess/white_bgc.png');">
                <div class="row ms-3 mt-3 pt-5">
                        <p class="HEADworkspace" style=" ">Reservations.</p>
                </div>
                <div class="row ms-3 justify-content-around">
                    <div class="col col-7 shadow rounded" style="background-image: url('imagess/BlueBG.png');">
                        <div class="row d-flex justify-content-center">
                            <p class="fs-4 text-center text-white">Total Reservations</p>
                            <div class="row border w-75 border-white"></div>
                        </div>
                        <div class="row">
                            <div class="col ms-5">
                                <p class="fw-bold text-white" style="font-size: 100px;">05</p>
                                <p class="ms-4 text-white">daily</p>
                            </div>
                            <div class="col">
                                <p class="fw-bold text-white" style="font-size: 100px;">10</p>
                                <p class="ms-4 text-white">weekly</p>
                            </div>
                            <div class="col">
                                <p class="fw-bold text-white" style="font-size: 100px;">20</p>
                                <p class="ms-4 text-white">monthly</p>
                            </div>
                        </div>
                    </div>
                    <div class="col ms-3 rounded" style="background-image: url('imagess/BlueBG.png');">
                        <div class="row d-flex justify-content-center">
                            <p class="fs-4 text-center text-white">Most Booked Workspace</p>
                            <div class="row border w-75 border-white"></div>
                        </div>
                        <div class="col">
                            <p class="fw-bold text-white text-center" style="font-size: 55px;">Individual Study Pub</p>
                        </div>
                    </div>
                </div>
                <div class="row mt-3 justify-content-around">
                    <div class="col bg-warning rounded shadow">
                        <div class="row">
                            <p class="text-black fs-4 text-center" style=";">Peak Days</p>
                        </div>
                        <div class="row d-flex">
                            <div class="col ms-3 border-top border-black ">
                                <h1 class="fw-bold text-white" style="font-size: 80px;">00</h1>
                                <p class="fs-6">Mon</p>
                            </div>
                            <div class="col border-top border-black ">
                                <h1 class="fw-bold text-white" style="font-size: 80px;">00</h1>
                                <p class="fs-6">Tue</p>
                            </div>
                            <div class="col border-top border-black ">
                                <h1 class="fw-bold text-white" style="font-size: 80px;">00</h1>
                                <p class="fs-6">Wed</p>
                            </div>
                            <div class="col border-top border-black ">
                                <h1 class="fw-bold text-white" style="font-size: 80px;">00</h1>
                                <p class="fs-6">Thu</p>
                            </div>
                            <div class="col border-top border-black ">
                                <h1 class="fw-bold text-white" style="font-size: 80px;">00</h1>
                                <p class="fs-6">Fri</p>
                            </div>
                            <div class="col border-top border-black ">
                                <h1 class="fw-bold text-white" style="font-size: 80px;">00</h1>
                                <p class="fs-6">Sat</p>
                            </div>
                            <div class="col border-top border-black ">
                                <h1 class="fw-bold text-white" style="font-size: 80px;">00</h1>
                                <p class="fs-6">Sun</p>
                            </div>
                        </div>
                    </div>
                    <div class="row  mt-3 justify-content-around">
                        <div class="col shadow rounded-pill col-5" style="background-image:linear-gradient(to right, #164ea2, black);">
                            <a class="text-decoration-none text-white fw-bold" href="reservations_tbl.php">
                                <div class="row text-center">
                                    <p class="mx-4 my-2">All Reservation</p>
                                </div>
                            </a>
                        </div>
                        <div class="col shadow bg-warning rounded-pill col-5" style="background-image:linear-gradient(to right, #164ea2, black);">
                            <a class="text-decoration-none text-white fw-bold" href="customer_service.php">
                                <div class="row text-center">
                                    <p class="mx-4 my-2">Customer Service</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="row  mt-3 justify-content-around">
                        <div class="col shadow rounded-pill col-5" style="background-image:linear-gradient(to right, #164ea2, black);">
                            <a class="text-decoration-none text-white fw-bold" href="rooms.php">
                                <div class="row text-center">
                                    <p class="mx-4 my-2">Room Availability</p>
                                </div>
                            </a>
                        </div>
                        <div class="col shadow rounded-pill col-5" style="background-image:linear-gradient(to right, #164ea2, black);">
                            <a class="text-decoration-none text-white fw-bold" href="accounts.php" >
                                <div class="row text-center">
                                    <p class="mx-4 my-2">Customer Accounts</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>