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
            <h1 class="text-white fw-bold" style="font-size: 90px;">Policies.</h1>
        </div>
        <div class="row">
    <div class="row mt-5">
        </div>
        <div class="row">
            <h1 class="fw-bold text-white">
                USER DATA & PRIVACY
            </h1>
            <p class=" text-white">
            The system collects personal and reservation data solely for service improvement and operational purposes. User data will not be shared with third parties without explicit consent unless
            required by law. Advanced encryption protocols are employed to ensure the security of all user information.
            </p>
        </div>
        <div class="row text-white">
            <h1 class="fw-bold text-white">
                USER ACCOUNT POLICIES
            </h1>
            <p>
            Users must provide accurate and complete information during registration. Account security is the user's responsibility, including keeping login credentials confidential; account sharing is strictly 
            prohibited. The system reserves the right to deactivate accounts in cases of prolonged inactivity or misuse.
            </p>
        </div>
        <div class="row text-white">
            <h1 class="fw-bold text-white">
                CANCELLATION & MODIFICATION
            </h1>
            <p>
            Reservations can only be canceled or modified at least 3 hours before the scheduled time. Refunds for eligible cancellations will be processed according to the payment method used. Users who fail to show up without 
            canceling in advance may face penalties, including temporary suspension of booking privileges.
            </p>
        </div>
        <div class="row text-white">
            <h1 class="fw-bold text-white">
                POLICY VIOLATIONS
            </h1>
            <p>
            Violations of these policies may lead to penalties, including account suspension or permanent deactivation. Disputes 
            regarding penalties or charges will be addressed by the customer support team.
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