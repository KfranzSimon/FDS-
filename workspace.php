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
    .card:hover{
        transform: scale(1.10);
    }
    .card{
        transition: all 1s;
    }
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
            <div class="col " style="background-image: url('imagess/white_bgc.png');">
                <div class="row ms-3 mt-3 pt-5">
                        <p class="HEADworkspace" style=" ">Workspaces.</p>
                </div>
                <div class="row ms-3">
                    <div class="card bg-primary me-3" style="width: 15rem;">
                        <img class="card-img-top" style="height: 10rem; object-fit: cover;" src="https://images.pexels.com/photos/265004/pexels-photo-265004.jpeg?cs=srgb&dl=pexels-pixabay-265004.jpg&fm=jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-title">Individual Study Pad</h5>
                            <p class="card-text">max capacity 1 person <br> Room Rate: Php 30.00</p>
                        </div>
                    </div>
                    <div class="card bg-warning me-3 shadow" style="width: 15rem;">
                        <img class="card-img-top" style="height: 10rem; object-fit: cover;" src="https://media.istockphoto.com/id/1254646139/photo/comfortable-workplace-with-potted-plants-wall-organizer-pictures-and-computer.jpg?b=1&s=612x612&w=0&k=20&c=EDTSwF2zyPG9BPdU423Vs2sJpFp2FrwbNJRJY5Wcs6g=" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-title">Group Study Room</h5>
                            <p class="card-text">max capacity 8 person <br> Room Rate: Php 50.00</p>
                        </div>
                    </div>
                    <div class="card bg-primary me-3 shadow" style="width: 15rem;">
                        <img class="card-img-top" style="height: 10rem; object-fit: cover;" src="https://cms.interiorcompany.com/wp-content/uploads/2024/02/install-a-book-wall-or-shelf-study-table-decoration-ideas.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-title">Conference Room</h5>
                            <p class="card-text">max capacity 25 person <br> Room Rate: Php 100.00</p>
                        </div>
                    </div>
                    <div class="card bg-warning me-3 shadow" style="width: 15rem;">
                        <img class="card-img-top" style="height: 10rem; object-fit: cover;" src="https://thumbs.dreamstime.com/b/3d-render-study-room-modern-room-16439084.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-title">Computer Lab</h5>
                            <p class="card-text">max capacity 1 person <br> Room Rate: Php 30.00</p>
                        </div>
                    </div>
                </div>
                <div class="row  mt-3 justify-content-around">
                    <div class="col shadow rounded-pill col-4" style="background-color: #164ea2;">
                        <a class="text-decoration-none text-white" href="rooms.php">
                            <div class="row text-center ">
                                <p class="fw-bold mt-2">View/Edit Room Informations</p>
                            </div>
                        </a>
                    </div>
                    <div class="col shadow bg-warning rounded-pill col-4">
                        <a class="text-decoration-none text-white" href="resources.php">
                            <div class="row text-center">
                                <p class="fw-bold mt-2">view/edit Room Resources</p>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="row mt-3 justify-content-around">
                    <div class="col col-5 bg-warning rounded shadow">
                        <div class="row">
                            <h2 style="color: #264ea2;">Maintenance</h2>
                        </div>
                        <div class="row d-flex">
                            <div class="col ms-3">
                                <h1 class="fw-bold" style="font-size: 100px;">01</h1>
                                <p class="fs-6">uresolve</p>
                            </div>
                            <div class="col border border-black border-top-0 border-bottom-0">
                                <h1 class="fw-bold" style="font-size: 100px;">00</h1>
                                <p class="fs-6">in-progress</p>
                            </div>
                            <div class="col">
                                <h1 class="fw-bold" style="font-size: 100px;">01</h1>
                                <p class="fs-6">under inspection</p>
                            </div>
                        </div>
                    </div>
                    <div class="col col-5  rounded shadow" style="background-color: #164ea2;">
                        <h2 class="text-warning">Events & Marketing</h2>
                        <div class="row d-flex justify-content-center">
                            <div class="col border-end border-black ms-4">
                                <h1 class="fw-bold" style="font-size: 100px;">01</h1>
                                <p class="fs-6">upcoming</p>
                            </div>
                            <div class="col">
                                <h1 class="fw-bold" style="font-size: 100px;">00</h1>
                                <p class="fs-6">In Progress</p>
                            </div>
                        </div>
                    </div>
                    <div class="row  mt-3 justify-content-around mb-3">
                    <div class="col shadow rounded-pill col-4" style="background-color: #164ea2;">
                        <a class="text-decoration-none text-white" href="maintenance.php">
                            <div class="row text-center">
                                <p class="fw-bold mt-2">view/edit maintenance</p>
                            </div>
                        </a>
                    </div>
                    <div class="col shadow bg-warning rounded-pill col-4">
                        <a class="text-decoration-none text-white" href="events_mrkt.php">
                            <div class="row text-center">
                                <p class="fw-bold mt-2">view/edit events</p>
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