<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
        <div class="col mt-5">
            <input type="search" class="form-control" placeholder="search">
        </div>
        <div class="col h-100 mt-5" >
            <div id="carouselExample" style="height: 250px;" class="carousel slide">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                    <img src="imagess/image 1.png" class="d-block w-100" style="height: 280px;" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src="imagess/image.png" class="d-block w-100" style="height: 280px;" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src=" imagess/image-3.png" class="d-block w-100" style="height: 280px;" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src="imagess/image-2.png" class="d-block w-100" style="height: 280px;" alt="...">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <div class="col mb-5"> <!-- Added mb-5 for extra bottom space -->
            <div class="row mt-5 mb-3">
                <h2 class="text-sm-center text-white fw-bold" style="font-family: arial;">Popular rooms</h2>
            </div>
            <div class="row ms-3 ps-3">
                    <div class="card bg-primary me-3" style="width: 16rem;">
                        <img class="card-img-top" style="height: 10rem; object-fit: cover;" src="imagess/image 1.png" alt="Card image cap">
                        <div class="card-body text-white">
                            <h5 class="card-title">Individual Study Pad</h5>
                            <p class="card-text">max capacity 1 person <br> Room Rate: Php 30.00</p>
                        </div>
                    </div>
                    <div class="card bg-warning me-3 shadow" style="width: 16rem;">
                        <img class="card-img-top" style="height: 10rem; object-fit: cover;" src="imagess/image.png" alt="Card image cap">
                        <div class="card-body ">
                            <h5 class="card-title">Group Study Room</h5>
                            <p class="card-text">max capacity 8 person <br> Room Rate: Php 50.00</p>
                        </div>
                    </div>
                    <div class="card bg-primary me-3 shadow" style="width: 16rem;">
                        <img class="card-img-top" style="height: 10rem; object-fit: cover;" src="imagess/image-3.png" alt="Card image cap">
                        <div class="card-body text-white">
                            <h5 class="card-title">Conference Room</h5>
                            <p class="card-text">max capacity 25 person <br> Room Rate: Php 100.00</p>
                        </div>
                    </div>
                    <div class="card bg-warning me-3 shadow" style="width: 16rem;">
                        <img class="card-img-top" style="height: 10rem; object-fit: cover;" src="imagess/image-2.png" alt="Card image cap">
                        <div class="card-body ">
                            <h5 class="card-title">Computer Lab</h5>
                            <p class="card-text">max capacity 1 person <br> Room Rate: Php 30.00</p>
                        </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>