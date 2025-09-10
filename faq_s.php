<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  
</head>
  <style>
    .card:hover{
        transform: scale(1.10);
        transition: 1.3s;
    }
  </style>
  <body style="background-image: url('imagess/BlueBG.png');">
    <?php include 'includes/navbar.php'?>
    <div class="container container-fluid w-100 mt-5">
        <div class="row text-center">
            <h1 class="text-white me-2 fw-bold" style="font-size: 90px;">FAQs.</h1>
        </div>
        <div class="row">
    <div class="row mt-5">
        </div>
        <div class="col text-white me-2" style="width: 50rem;">
            <h1 class="fw-bold">
                Can I cancel a reservation if I change my mind?
            </h1>
            <p>
            Yes, you can cancel a reservation. Just make sure you do it 
            at least 3 hours before your booking time. You can handle it in the "My Reservations" section online.
            </p>
        </div>
        <div class="col text-white me-2" style="width: 50rem;">
            <h1 class="fw-bold">
            What happens if I don't show up for my reservation?
            </h1>
            <p>
            If you don't show up and didn't cancel ahead of time, you might get a penalty, like losing booking 
            privileges for a while. It's best to cancel if you can't make it
            </p>
        </div>
        <div class="col text-white me-2" style="width: 50rem;">
            <h1 class="fw-bold">
            Do I need an account to use the system?
            </h1>
            <p>
            For online reservations, yes, you'll need to register. But if you're walking in, 
            you don't need an account-just check availability and book on the spot.
            </p>
        </div>
        <div class="col  text-white me-2" style="width: 50rem;">
            <h1 class="fw-bold">
            How do I pay for a reservation
            </h1>
            <p>
            You can pay online when booking or in person if you're walking in. 
            The system accepts multiple payment options, so it's pretty flexible.
            </p>
        </div>
        <div class="col text-white me-2" style="width: 50rem;">
            <h1 class="fw-bold">
            What types of rooms can I reserve?
            </h1>
            <p>
            There are options like study pods for individuals, group study rooms, conference rooms, and computer labs. 
            You can even filter by the type of room or amenities you need.
            </p>
        </div>
        </div>
    </div>
    <div class="card-footer mt-5 w-100 text-body-secondary bg-primary shadow">
            <div class="row bg-light">
                <div class="col col-lg-11 d-flex justify-content-center">
                    <p class="mt-2"><a href="" class="text-decoration-none">Got questions?</a> Contact us at <a href=""  class="text-decoration-none">uno.pls@gmail.com </a>or <a href=""  class="text-decoration-none">+63 997 728 9952.</a></p>
                </div>
                <div class="col d-flex justify-cotent-end">
                    <img src="imagess/UnoLogoLeft.png" style="widt: 50px; height: 50px" alt="">
                </div>
            </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>