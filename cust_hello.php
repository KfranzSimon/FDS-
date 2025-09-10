<?php 
session_start();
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
    .card:hover{
        transform: scale(1.10);
        transition: 1.3s;
    }
    .hello{
        font-weight: bold;
        background-image: linear-gradient(to right, #e8c00e, #f5e395);
        font-size: 100px; 
        -webkit-background-clip: text;
        color: transparent;
    }
    .hey{
        font-weight: bold;
        background-image: linear-gradient(to right, #e8c00e, #f5e395);
        font-size: 50px; 
        -webkit-background-clip: text;
        color: transparent;
    }
    .announce{
        font-weight: bold;
        background-image: linear-gradient(to right, #041269, #061fbd);
        font-size: 50px; 
        -webkit-background-clip: text;
        color: transparent;
    }
    a.btn:hover{
        transform: scale(1.05);
        transition: 1.3s;
    }
    button.btn:hover{
        transform: scale(1.05);
        transition: 1.3s;
    }
    .check{
        font-weight: bold;
        background-image: linear-gradient(to right, #e8c00e, #f5e395);
        font-size: 30px; 
        -webkit-background-clip: text;
        color: transparent;
    }
    .announce1{
        font-weight: bold;
        background-image: linear-gradient(to right, #041269, #061fbd);
        font-size: 30px; 
        -webkit-background-clip: text;
        color: transparent;
    }
  </style>
  <body style="background-image: url('imagess/BlueBG.png');">
    <?php include 'includes/navbar.php'?>
    <div class="container container-fluid w-100 mt-5">
        <div class="row">
            <div class="col col-8">
                <div class="row">
                    <p class="hello">Hello, 
                        <?php if(isset($_SESSION["FNAME"]) && isset($_SESSION["custID"])){
                        $fullname = $_SESSION["FNAME"];
                        $custID = $_SESSION["custID"];
                        echo $fullname;
                        }else{
                            echo "UNO!";
                        }?>
                    </p>
                </div>
                <div class="row">
                    <div class="col">
                        <img style="background-color: white; border-radius: 200px; width: 12rem; height: 12rem;" class="ms-4" src="imagess/unologo.png" alt="">
                    </div>
                    <div class="col col-8">
                        <div class="row mb-3 d-flex flex-row">
                            <div class="col ms-0 ps-0 col-5">
                                <label for="Fname" class="text-white">First Name</label>
                                <input type="search" id="Fname" style="width:230px;" class="form-control ">
                            </div>
                            <div class="col">
                                <label for="Lname" class="text-white">Last Name</label>
                                <input type="search"  id="Lname" style="width:200px;" class="form-control  ">
                            </div>
                        </div>
                        <div class="row">
                            <label for="E-mail" class="text-white">Email Address</label>
                            <input type="search" id="E-mail"  class="form-control w-75">
                        </div>
                        <div class="row">
                            <label for="Contact" class="text-white mt-3">Contact No.</label>
                            <input type="search"  id="Contact"  class="form-control mt-3 w-50">
                        </div>
                    </div>
                </div>
                <div class="row mt-5">
                    <p class="text-white">Bio/Description</p>
                    <div class="row bg-light rounded p-2">
                        <p>I was a girl in the village doing alright Then I became a princess overnight now I gotta figure out how to do it right
                            so much to learn and see ip in the castle with my new family in a school that's just for royalty a whole enchanted world is waiting for me. I'm so excited to be (Sofia the First), I'm finding out what being royal's all about (Sofia the First). Making my way, 
                            it's an adventure every day (Sofia). It's gonna be my time (Sofia). To show them all that I'm Sofia the First</p>
                    </div>
                </div>
                <div class="row text-center">
                    <p class="hey">Share your thoughts!</p>
                </div>
                    <div class="row mb-5">
                    <div class="row mt-3">
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" enctype="multipart/form-data">
                            <div class="row bg-light rounded p-2 " >
                                <div class="row d-flex flex-row">
                                    <di class="col co-4">
                                        <input class="form-control shadow  pt-2" type="number" placeholder="Feedback Type">
                                        <p>
                                            1 for possitive <br>
                                            2 Negative <br>
                                            3 Neutral <br>
                                            4 Positive <br>
                                            5 Very Positive
                                        </p>
                                    </di>
                                    <di class="col">
                                        <input class="form-control shadow  pt-2" type="text" placeholder="Room no.">
                                    </di>
                                    <di class="col">
                                        <p class="fs-5 pt-2">Rating <span class="ms-2"><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i></span></p> 
                                    </di>
                                </div>
                                <div class="row" style="height:15rem;">
                                        <textarea class="rounded shadow" rows="4" cols="50" name="" id="" placeholder="Write your feedback...."></textarea>
                                </div>
                            </div>
                        
                        <div class="row d-flex justify-content-end mt-3" style="height: 3rem; ">
                                    <input type="submit" data-bs-toggle="modal" data-bs-target="#feedback" style="background-image: linear-gradient(to right, #e8c00e, #f5e395);" class="btn p-1 w-25 bg-primary text-black fw-bold fs-5 text-center" >
                        </div>
                        </form>
                        <div class="row bg-light shadow rounded mt-3">
                            <div class="row">
                                <div class="col">
                                    <h1 class="fw-bold announce" style="">Announcements!</h1>
                                </div>
                                <div class="col text-end fs-1">
                                    <a href="" class="text-black"><i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                            <p class="text-muted">12/01/2024: <span class="fw-bold">Holiday Season Awaits UNO.PLS!</span> This Christmas season, we're bringing you 
                                unbeatable deals to make your study sessions productive and budget-friendly! <span class="fw-bold">Holiday Sale from</span> Dec. 01-Dec. 31, 2024. Enjoy a...
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <p class="check">Check your reservations</p>
                <div class="row bg-light rounded p-2">
                    <div class="col">
                        <h1 class="announce1">Upcoming</h1>
                        <div class="col ">
                            <div class="col bg-light bg-gradient shadow rounded p-2">
                                <p class="text-muted"><span class="fw-bold">Reservation ID: 1111 Room 2A</span> (group Study Room)<br> Check in Dar, 06.2004 <br> No of people: 05</p>
                            </div>
                            <div class="col mt-2 d-flex justify-content-end">
                                <a href="check_reservation.php?ID=<?php echo $_SESSION["custID"]?>" style="background-image: linear-gradient(to right, #e8c00e, #f5e395); width: 12rem;" class="btn me-3 shadow">Check Reservations</a>
                            </div>
                        </div>
                    </div>
                    <div class="row ms-1 mt-5 border-top">
                        <div class="row">
                            <h1 class="announce1 mt-4">Past Reservations</h1>
                        </div>
                        <div class="row d-flex flex-column justify-content-center mb-3">
                            <div class="bg-light shadow rounded mt-3 p-3">
                                <p class="text-muted"><span class="fw-bold">Reservation ID: 1099 Room 1B</span> (Individual Study Public) <br>
                                    Checked in Nov. 29, 2024 <br> 
                                    No. of people: 01  <br>
                                    Total Fee: Php 85.00
                                </p>
                            </div>
                            <div class="bg-light shadow rounded mt-3 p-3">
                                <p class="text-muted"><span class="fw-bold">Reservation ID: 1099 Room 1B</span> (Individual Study Public) <br>
                                    Checked in Nov. 29, 2024 <br> 
                                    No. of people: 01  <br>
                                    Total Fee: Php 85.00
                                </p>
                            </div>
                            <div class="bg-light shadow rounded mt-3 p-3">
                                <p class="text-muted"><span class="fw-bold">Reservation ID: 1099 Room 1B</span> (Individual Study Public) <br>
                                    Checked in Nov. 29, 2024 <br> 
                                    No. of people: 01  <br>
                                    Total Fee: Php 85.00
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-5 d-flex justify-content-center">
                    <a type="button" href="cust_add_reservation.php?ID=<?php echo $_SESSION["custID"]?>" style="background-image: linear-gradient(to right, #e8c00e, #f5e395);" class="btn text-black fw-bold fs-3 p-4 rounded shadow w-75">New Reservation</a>
                </div>
            </div>
        </div>
    </div>     
    <div class="card-footer w-100 text-body-secondary bg-primary shadow">
            <div class="row bg-light">
                <div class="col col-lg-11 d-flex justify-content-center">
                    <p class="mt-2"><a href="" class="text-decoration-none">Got questions?</a> Contact us at <a href=""  class="text-decoration-none">uno.pls@gmail.com </a>or <a href=""  class="text-decoration-none">+63 997 728 9952.</a></p>
                </div>
                <div class="col d-flex justify-cotent-end">
                    <img src="imagess/UnoLogoLeft.png" style="widt: 50px; height: 50px" alt="">
                </div>
            </div>
    </div>
        <!--modal 1-->
        <div style="" class="modal fade" id="feedback" tabindex="-1" role="dialog" aria-labelledby="feedbackModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content bg-warning" style="background-image: url('imagess/white_bgc.png');">
                    <div class="modal-header text-center border-0">
                        <h5 class="modal-title announce1" id="exampleModalLabel">Thanks for Your Feedback!</h5>
                    </div>
                    <div class="modal-body ">
                        <div class="row">
                            <p>
                            You're always our <span class="fw-bold">#1 priority at UNO.PLS!</span> Your feedback helps us stay on top, and we'll keep striving to be the <span class="fw-bold">first choice</span> for your study and work sessions.
                            </p>
                        </div>
                        <div class="row">
                        <p>
                        Got more feedback? We're all ears! Reach out anytime, and we'll make sure to put you first. Thanks again for making <span class="fw-bold">UNO.PLS</span> the best study spot in town!
                        </p>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!--modal 2-->
    <div class="modal fade" id="reserved" tabindex="-1" role="dialog" aria-labelledby="feedbackModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content bg-warning" style="background-image: url('imagess/white_bgc.png');">
                    <div class="modal-header text-center border-0">
                        <h5 class="modal-title announce1" id="exampleModalLabel">Reservation Confirmed!</h5>
                    </div>
                    <div class="modal-body ">
                        <div class="row">
                            <p>
                            Thank you for booking with UNO.PLS! Your reservation has been successfully confirmed. Here are the details:
                            </p>
                            <p><span class="fw-bold">Date:</span> [Date]</p>
                            <p><span class="fw-bold">Time:</span> [Start Time] to [End Time]</p>
                            <p><span class="fw-bold">Room/Space:</span> [Room Name or Number]</p>
                            <p><span class="fw-bold">Guests (if applicable):</span> [Number of Guests]</p>
                        </div>
                        <div class="row">
                        <p>
                        We can't wait to host you! Make sure to arrive at your scheduled time to settle in. If you have any questions or need to modify your reservation, feel free to contact us at <a class="text-decoration-none" href="">uno.pls@gmail.com.</a>
                        </p>
                </div>
            </div>
        </div>
    </div>  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>