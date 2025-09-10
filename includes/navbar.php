<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary shadow">
  <div class="container-fluid">
    <a class="navbar-bran" href="#"><img src="imagess/Unopls.png" style="widt: 50px; height: 50px" alt=""></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse s" id="navbarSupportedContent">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="cust_dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="cust_hello.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="cust_services.php">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="policy.php">Policies/procedure</a>
        </li>
        <li class="nav-item">
          <a href="faq's.php" class="nav-link active">FAQ</a>
        </li>
      </ul>
      <form class="d-flex" role="signin">
        <a href="" data-bs-toggle="modal" data-bs-target="#logout" class="text-decoration-none fs-4 me-3">Logout</a>
        <a class="fs-4 me-3" type="button" data-bs-toggle="modal" data-bs-target="#notif"><i class="bi bi-bell "></i></a>
        <a href="" class="text-decoration-none fs-4 me-3">sign in</a>
      </form>
      <div style="margin-left: 30%;" class="modal fade" id="notif" tabindex="-1" role="dialog" aria-labelledby="feedbackModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="background-image: linear-gradient(130deg, #ffbb00, #c49208)">
                    <div class="modal-header text-center border-0">
                        <h5 class="modal-title announce1" id="exampleModalLabel">Notifications</h5>
                    </div>
                    <div class="modal-body pe-5">
                        <div class="row rounded bg-light">
                            <p>
                            You're always our <span class="fw-bold">#1 priority at UNO.PLS!</span> Your feedback helps us stay on top, and we'll keep striving to be the <span class="fw-bold">first choice</span> for your study and work sessions.
                            </p>
                    </div>
                    <div class="modal-footer">
                      <a href="" class="text-decoration-none btn btn-secondary shadow w-25" type="button" data-bs-dismiss="modal">back</a>
                    </div>
              </div>
      </div>
    </div>
  </div>
</nav>

<div class="modal fade" id="logout" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body">
        LOG-OUT?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <a type="button" href="cust_log.php" class="btn btn-danger">Log-Out</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>