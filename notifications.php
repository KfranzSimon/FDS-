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
                            <a href="" class="active-link text-black text-decoration-none">Notification</a>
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
                        <p class="HEADworkspace" style=" ">Notifications.</p>
                </div>
                <div class="row ms-3 justify-content-around">
                    <div class="col col-6 shadow rounded bg-warning" style="">
                        <div class="row d-flex justify-content-center">
                            <p class="fs-4 text-center text-black fst-italic">ANNOUNCEMENTS</p>
                            <div class="row border w-75 border-black"></div>
                        </div>
                        <div class="row">
                            <div class="col ms-5">
                                <table>
                                    <tr style="border: 1px solid black; border-left: none; border-top: none; border-right: none;" style="border: 1px solid black; border-left: none; border-top: none; border-right: none;">
                                        <td>
                                            <p class=" text-black fs-5" style="">Announcement 1 <br> <span class="fs-6">Body for what Announcement 1 all about...</span></p>
                                        </td>
                                        <td>
                                            <a class="text-black" href=""><i class="bi bi-pencil fs-2  ms-5"></i></a>
                                        </td>
                                        <td>
                                            <a class="text-black" href=""><i class="bi bi-trash3-fill fs-2 ms-2"></i></a>
                                        </td>
                                    </tr>
                                    <tr style="border: 1px solid black; border-left: none; border-top: none; border-right: none;">
                                        <td>
                                            <p class=" text-black fs-5" style="">Announcement 1 <br> <span class="fs-6">Body for what Announcement 1 all about...</span></p>
                                        </td>
                                        <td>
                                            <a class="text-black" href=""><i class="bi bi-pencil fs-2  ms-5"></i></a>
                                        </td>
                                        <td>
                                            <a class="text-black" href=""><i class="bi bi-trash3-fill fs-2 ms-2"></i></a>
                                        </td>
                                    </tr>
                                    <tr style="border: 1px solid black; border-left: none; border-top: none; border-right: none;">
                                        <td>
                                            <p class=" text-black fs-5" style="">Announcement 1 <br> <span class="fs-6">Body for what Announcement 1 all about...</span></p>
                                        </td>
                                        <td>
                                            <a class="text-black" href=""><i class="bi bi-pencil fs-2  ms-5"></i></a>
                                        </td>
                                        <td>
                                            <a class="text-black" href=""><i class="bi bi-trash3-fill fs-2 ms-2"></i></a>
                                        </td>
                                    </tr>
                                    <tr style="border: 1px solid black; border-left: none; border-top: none; border-right: none;">
                                        <td>
                                            <p class=" text-black fs-5" style="">Announcement 1 <br> <span class="fs-6">Body for what Announcement 1 all about...</span></p>
                                        </td>
                                        <td>
                                            <a class="text-black" href=""><i class="bi bi-pencil fs-2  ms-5"></i></a>
                                        </td>
                                        <td>
                                            <a class="text-black" href=""><i class="bi bi-trash3-fill fs-2 ms-2"></i></a>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col ms-3 rounded bg-warning shadow" style="">
                        <div class="row d-flex justify-content-center">
                            <p class="fs-4 text-center text-black fst-italic">REMINDERS</p>
                            <div class="row border w-75 border-black"></div>
                        </div>
                        <div class="col d-flex justify-content-center ">
                            <table>
                                <tr style="border: 1px solid black; border-left: none; border-top: none; border-right: none;" style="border: 1px solid black; border-left: none; border-top: none; border-right: none;">
                                    <td>
                                        <p class=" text-black fs-5" style="">Reservation ID #001 <br> <span class="fs-6">Booked by Customer Name on Dec 02, 2024</span></p>
                                    </td>
                                    <td>
                                         <a class="btn text-black bg-light shadow rounded-pill mx-3 px-3" href="">Remind</i></a>
                                    </td>
                                </tr>
                                <tr style="border: 1px solid black; border-left: none; border-top: none; border-right: none;">
                                    <td>
                                        <p class=" text-black fs-5" style="">Reservation ID #001 <br> <span class="fs-6">Booked by Customer Name on Dec 02, 2024</span></p>
                                    </td>
                                    <td>
                                         <a class="btn text-black bg-light shadow rounded-pill mx-3 px-3" href="">Remind</i></a>
                                    </td>
                                </tr>
                                <tr style="border: 1px solid black; border-left: none; border-top: none; border-right: none;">
                                    <td>
                                        <p class=" text-black fs-5" style="">Reservation ID #001 <br> <span class="fs-6">Booked by Customer Name on Dec 02, 2024</span></p>
                                    </td>
                                    <td>
                                        <a class="btn text-black bg-light shadow rounded-pill mx-3 px-3" href="">Remind</i></a>
                                    </td>
                                </tr>
                                <tr style="border: 1px solid black; border-left: none; border-top: none; border-right: none;">
                                    <td>
                                      <p class=" text-black fs-5" style="">Reservation ID #001 <br> <span class="fs-6">Booked by Customer Name on Dec 02, 2024</span></p>
                                   </td>
                                    <td>
                                       <a class="btn text-black bg-light shadow rounded-pill mx-3 px-3" href="">Remind</i></a>
                                   </td>
                               </tr>
                            </table>
                        </div>
                    </div>
                </div>
                    <div class="row  mt-3 justify-content-around mb-5">
                        <div class="card card-body shadow col-12" style="">
                            <table class="table table-striped" style="">
                                <tr>
                                    <th>
                                        <h1>Notification</h1>
                                    </th>
                                    <th>
                                        <h1>Target</h1>
                                    </th>
                                    <th>
                                        <h1>Channel</h1>
                                    </th>
                                    <th>
                                        <a class="text-black" href=""><i class="bi bi-pencil fs-3  ms-5"></i></a>
                                        <a class="text-black" href=""><i class="bi bi-trash3-fill fs-3 ms-2"></i></a>
                                    </th>
                                </tr>
                                <tr>
                                    <td>
                                        <p>Booking Reminder</p>
                                    </td>
                                    <td>
                                        <p>Specific Customer</p>
                                    </td>
                                    <td>
                                        <p>SMS, Email</p>
                                    </td>
                                    <td>
                                        <a class="text-black" href=""><i class="bi bi-pencil fs-3  ms-5"></i></a>
                                        <a class="text-black" href=""><i class="bi bi-trash3-fill fs-3 ms-2"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p>Event Announce</p>
                                    </td>
                                    <td>
                                        <p>All Customer</p>
                                    </td>
                                    <td>
                                        <p>Email</p>
                                    </td>
                                    <td>
                                        <a class="text-black" href=""><i class="bi bi-pencil fs-3  ms-5"></i></a>
                                        <a class="text-black" href=""><i class="bi bi-trash3-fill fs-3 ms-2"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p>Maintenance Art</p>
                                    </td>
                                    <td>
                                        <p>All Users</p>
                                    </td>
                                    <td>
                                        <p>Email, Socials</p>
                                    </td>
                                    <td>
                                        <a class="text-black" href=""><i class="bi bi-pencil fs-3  ms-5"></i></a>
                                        <a class="text-black" href=""><i class="bi bi-trash3-fill fs-3 ms-2"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p>Inspection Com...</p>
                                    </td>
                                    <td>
                                        <p>All Employee</p>
                                    </td>
                                    <td>
                                        <p>Email</p>
                                    </td>
                                    <td>
                                        <a class="text-black" href=""><i class="bi bi-pencil fs-3  ms-5"></i></a>
                                        <a class="text-black" href=""><i class="bi bi-trash3-fill fs-3 ms-2"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p>Supply Update</p>
                                    </td>
                                    <td>
                                        <p>Specific Employee</p>
                                    </td>
                                    <td>
                                        <p>SMS, Email</p>
                                    </td>
                                    <td>
                                        <a class="text-black" href=""><i class="bi bi-pencil fs-3  ms-5"></i></a>
                                        <a class="text-black" href=""><i class="bi bi-trash3-fill fs-3 ms-2"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><a class="btn text-white shadow rounded-pill mx-3 px-5" href="" style="background-image: linear-gradient(to right,black,blue);">ADD</a></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>