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
    .service{
        font-weight: bold;
        background-image: linear-gradient(to right, black, blue);
        font-size: 100px; 
        -webkit-background-clip: text;
        color: transparent;
    }
    button:hover{
        transform: scale(1.08);
        transition: 1.3s;
    }
  </style>
  <body>
    <?php include 'includes/navbar.php'?>
    <div class="container container-fluid w-100 mt-5">
        <div class="col mb-5"> <!-- Added mb-5 for extra bottom space -->
            <div class="row mt-5 mb-3 text-center text-tertiary ">
                <p class="fw-bold service" style="font-size: 100px;">Room Types</p>
                <p class="fs-4">Book a reservation for a room that best suits your needs!</p>
            </div>
            <div class="row ms-5 ps-3">
                    <div class="card bg-primary me-5" style="width: 16rem;">
                        <img class="card-img-top" style="height: 10rem; object-fit: cover;" src="https://images.pexels.com/photos/265004/pexels-photo-265004.jpeg?cs=srgb&dl=pexels-pixabay-265004.jpg&fm=jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-title">Individual Study Pad</h5>
                            <p class="card-text">max capacity 1 person <br> Room Rate: Php 30.00</p>
                            <div class="row">
                                <p><span class="fw-bold">Description:</span> A private soundproofed space designed for focused indivicual work, perfect for studying, reading and tracking task without disctractions</p>
                                <button type="button" class="btn text-white fw-bold" style="background-image: linear-gradient(to right, black, blue) ;" data-bs-toggle="modal" data-bs-target="#individual">Check</button>
                            </div>
                        </div>
                    </div>
                        <div class="card bg-warning me-5 shadow" style="width: 16rem;">
                            <img class="card-img-top" style="height: 10rem; object-fit: cover;" src="https://media.istockphoto.com/id/1254646139/photo/comfortable-workplace-with-potted-plants-wall-organizer-pictures-and-computer.jpg?b=1&s=612x612&w=0&k=20&c=EDTSwF2zyPG9BPdU423Vs2sJpFp2FrwbNJRJY5Wcs6g=" alt="Card image cap">
                            <div class="card-body">
                                <h5 class="card-title">Group Study Room</h5>
                                <p class="card-text">max capacity 8 person <br> Room Rate: Php 50.00</p>
                                <div class="row">
                                    <p><span class="fw-bold">Description:</span> a collaborative environment equipped with ample seating, whiteboards and av tools, ideal for small group discussions project work, or study sessions.</p>
                                    <button type="button" class="btn text-white fw-bold" style="background-image: linear-gradient(to right, black, blue) ;" data-bs-toggle="modal" data-bs-target="#group">Check</button>
                                </div>
                            </div>
                        </div>
                    <div class="card bg-primary me-5 shadow" style="width: 16rem;">
                        <img class="card-img-top" style="height: 10rem; object-fit: cover;" src="https://cms.interiorcompany.com/wp-content/uploads/2024/02/install-a-book-wall-or-shelf-study-table-decoration-ideas.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-title">Conference Room</h5>
                            <p class="card-text">max capacity 25 person <br> Room Rate: Php 100.00</p>
                            <div class="row">
                                <p><span class="fw-bold">Description:</span></p>
                                <button type="button" class="btn text-white fw-bold" style="background-image: linear-gradient(to right, black, blue) ;" data-bs-toggle="modal" data-bs-target="#conference">Check</button>
                            </div>
                        </div>
                    </div>
                    <div class="card bg-warning me-5 shadow" style="width: 16rem;">
                        <img class="card-img-top" style="height: 10rem; object-fit: cover;" src="https://thumbs.dreamstime.com/b/3d-render-study-room-modern-room-16439084.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-title">Computer Lab</h5>
                            <p class="card-text">max capacity 1 person <br> Room Rate: Php 30.00</p>
                            <div class="row">
                                <p><span class="fw-bold">Description:</span> A tech-equipped workspace featuring high performance computers, fast internet and essential software for coding, research , or design projects</p>
                                <button type="button" class="btn text-white fw-bold" style="background-image: linear-gradient(to right, black, blue) ;" data-bs-toggle="modal" data-bs-target="#Computer">Check</button>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
                                <!--modal 1-->
                                <div class="modal fade " id="individual" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" >
                                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                        <div class="modal-content" style="background-image: url('imagess/BlueBG.png');">
                                            <div class="modal-header">
                                                <div class="col col-5">
                                                    <img style="width: 22rem; height: 10rem; border-radius: 5px;" src="https://images.pexels.com/photos/265004/pexels-photo-265004.jpeg?cs=srgb&dl=pexels-pixabay-265004.jpg&fm=jpg" alt="">
                                                </div>
                                                <div class="col text-white">
                                                    <h5 class="modal-title fw-bold fs-1" id="exampleModalLongTitle">Individual Study Pod</h5>
                                                    <p>A private soundproofed space designed for focused individual work, perfect for studying, reading, or tracking task without distractions</p>
                                                </div>
                                                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="">
                                                    <div class="row mb-3">
                                                        <input style="width: 18rem" class="form-control me-3" type="text" placeholder="First Name">
                                                        <input style="width: 18rem" class="form-control me-3" type="text" placeholder="Last Name">
                                                        <input style="width: 28rem"  class="form-control " type="text" placeholder="Email">
                                                    </div>
                                                    <div class="row d-flex text-white">
                                                        <input style="width: 18rem" class="form-control me-4" type="text" placeholder="Contact No.">
                                                        No. of people<input style="width: 5rem;" class="form-control me-3" type="number" placeholder="">
                                                        Check in Date/time<input style="width: 8rem;" class="form-control me-3" type="text" placeholder="">
                                                        Check out Date/time<input style="width: 8rem;" class="form-control" type="text" placeholder="">
                                                    </div>
                                                    <div class="row">
                                                        <div class="col col-3 mt-3">
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1A <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p> 
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1B <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1C <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1D <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1E <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                        </div>
                                                        <div class="col mt-3">
                                                            <div class="row">
                                                                <div class="col">
                                                                    <div class="card" style="height: 21rem;">
                                                                        <img src="https://cdn.prod.website-files.com/64db80a5e88c6b1723ff7649/65272d5e5928b9332593fef3_Payment%20methods%20blog%203.jpg" alt="" class="card-img-top">
                                                                        <div class="card-body">
                                                                            <p class="fs-5">Card Payment</p>
                                                                            <p>Convenient load and use funds for quick, hassle free transactions</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="card" style="height: 21rem;">
                                                                        <img src="https://cdn.prod.website-files.com/64db80a5e88c6b1723ff7649/65272d5e5928b9332593fef3_Payment%20methods%20blog%203.jpg" alt="" class="card-img-top">
                                                                        <div class="card-body">
                                                                            <p class="fs-5">Online Payment</p>
                                                                            <p>Securely pay online using your preferred digital methods.</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="card" style="height: 21rem;">
                                                                        <img src="https://cdn.prod.website-files.com/64db80a5e88c6b1723ff7649/65272d5e5928b9332593fef3_Payment%20methods%20blog%203.jpg" alt="" class="card-img-top">
                                                                        <div class="card-body">
                                                                            <p class="fs-5">Cash Payment</p>
                                                                            <p>Convenient load and use funds for quick, hassle free transactions</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row d-flex justify-content-center mt-3">
                                                                <button class="btn rounded w-25 text-black shadow" style="background-image: linear-gradient(to right, gold, white);">confirm reservation</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary w-25 shadow" data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--modal 2-->
                                <div class="modal fade " id="group" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                        <div class="modal-content" style="background-image: url('imagess/BlueBG.png');">
                                            <div class="modal-header">
                                                <div class="col col-5">
                                                    <img style="width: 22rem; height: 10rem; border-radius: 5px;" src="https://media.istockphoto.com/id/1254646139/photo/comfortable-workplace-with-potted-plants-wall-organizer-pictures-and-computer.jpg?b=1&s=612x612&w=0&k=20&c=EDTSwF2zyPG9BPdU423Vs2sJpFp2FrwbNJRJY5Wcs6g=" alt="">
                                                </div>
                                                <div class="col  text-white">
                                                    <h5 class="modal-title fw-bold fs-1" id="exampleModalLongTitle">Grouped Study Room</h5>
                                                    <p>A collaborative environment equipped with ample seating, whiteboards, and AV tools, ideal for small group discussions, project work, or study sessions</p>
                                                </div>
                                                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="">
                                                    <div class="row mb-3">
                                                        <input style="width: 18rem" class="form-control me-3" type="text" placeholder="First Name">
                                                        <input style="width: 18rem" class="form-control me-3" type="text" placeholder="Last Name">
                                                        <input style="width: 28rem"  class="form-control " type="text" placeholder="Email">
                                                    </div>
                                                    <div class="row d-flex text-white">
                                                        <input style="width: 18rem" class="form-control me-4" type="text" placeholder="Contact No.">
                                                        No. of people<input style="width: 5rem;" class="form-control me-3" type="number" placeholder="">
                                                        Check in Date/time<input style="width: 8rem;" class="form-control me-3" type="text" placeholder="">
                                                        Check out Date/time<input style="width: 8rem;" class="form-control" type="text" placeholder="">
                                                    </div>
                                                    <div class="row">
                                                        <div class="col col-3 mt-3">
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1A <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p> 
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1B <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1C <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1D <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1E <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                        </div>
                                                        <div class="col mt-3">
                                                            <div class="row">
                                                                <div class="col">
                                                                    <div class="card" style="height: 21rem;">
                                                                        <img src="https://cdn.prod.website-files.com/64db80a5e88c6b1723ff7649/65272d5e5928b9332593fef3_Payment%20methods%20blog%203.jpg" alt="" class="card-img-top">
                                                                        <div class="card-body">
                                                                            <p class="fs-5">Card Payment</p>
                                                                            <p>Convenient load and use funds for quick, hassle free transactions</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="card" style="height: 21rem;">
                                                                        <img src="https://cdn.prod.website-files.com/64db80a5e88c6b1723ff7649/65272d5e5928b9332593fef3_Payment%20methods%20blog%203.jpg" alt="" class="card-img-top">
                                                                        <div class="card-body">
                                                                            <p class="fs-5">Online Payment</p>
                                                                            <p>Securely pay online using your preferred digital methods.</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="card" style="height: 21rem;">
                                                                        <img src="https://cdn.prod.website-files.com/64db80a5e88c6b1723ff7649/65272d5e5928b9332593fef3_Payment%20methods%20blog%203.jpg" alt="" class="card-img-top">
                                                                        <div class="card-body">
                                                                            <p class="fs-5">Cash Payment</p>
                                                                            <p>Convenient load and use funds for quick, hassle free transactions</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row d-flex justify-content-center mt-3">
                                                                <button class="btn rounded w-25 text-black shadow" style="background-image: linear-gradient(to right, gold, white);">confirm reservation</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary w-25 shadow" data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--modal 3-->
                                <div class="modal fade " id="conference" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                        <div class="modal-content" style="background-image: url('imagess/BlueBG.png');">
                                            <div class="modal-header">
                                                <div class="col col-5">
                                                    <img style="width: 22rem; height: 10rem; border-radius: 5px;" src="https://cms.interiorcompany.com/wp-content/uploads/2024/02/install-a-book-wall-or-shelf-study-table-decoration-ideas.jpg" alt="">
                                                </div>
                                                <div class="col  text-white">
                                                    <h5 class="modal-title fw-bold fs-1" id="exampleModalLongTitle">Conference Room</h5>
                                                    <p>A professional setting with advanced conferencing technology, suitable for meetings, presentations, workshops, or formal gatherings.</p>
                                                </div>
                                                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="">
                                                    <div class="row mb-3">
                                                        <input style="width: 18rem" class="form-control me-3" type="text" placeholder="First Name">
                                                        <input style="width: 18rem" class="form-control me-3" type="text" placeholder="Last Name">
                                                        <input style="width: 28rem"  class="form-control " type="text" placeholder="Email">
                                                    </div>
                                                    <div class="row d-flex text-white">
                                                        <input style="width: 18rem" class="form-control me-4" type="text" placeholder="Contact No.">
                                                        No. of people<input style="width: 5rem;" class="form-control me-3" type="number" placeholder="">
                                                        Check in Date/time<input style="width: 8rem;" class="form-control me-3" type="text" placeholder="">
                                                        Check out Date/time<input style="width: 8rem;" class="form-control" type="text" placeholder="">
                                                    </div>
                                                    <div class="row">
                                                        <div class="col col-3 mt-3">
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1A <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p> 
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1B <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1C <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1D <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1E <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                        </div>
                                                        <div class="col mt-3">
                                                            <div class="row">
                                                                <div class="col">
                                                                    <div class="card" style="height: 21rem;">
                                                                        <img src="https://cdn.prod.website-files.com/64db80a5e88c6b1723ff7649/65272d5e5928b9332593fef3_Payment%20methods%20blog%203.jpg" alt="" class="card-img-top">
                                                                        <div class="card-body">
                                                                            <p class="fs-5">Card Payment</p>
                                                                            <p>Convenient load and use funds for quick, hassle free transactions</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="card" style="height: 21rem;">
                                                                        <img src="https://cdn.prod.website-files.com/64db80a5e88c6b1723ff7649/65272d5e5928b9332593fef3_Payment%20methods%20blog%203.jpg" alt="" class="card-img-top">
                                                                        <div class="card-body">
                                                                            <p class="fs-5">Online Payment</p>
                                                                            <p>Securely pay online using your preferred digital methods.</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="card" style="height: 21rem;">
                                                                        <img src="https://cdn.prod.website-files.com/64db80a5e88c6b1723ff7649/65272d5e5928b9332593fef3_Payment%20methods%20blog%203.jpg" alt="" class="card-img-top">
                                                                        <div class="card-body">
                                                                            <p class="fs-5">Cash Payment</p>
                                                                            <p>Convenient load and use funds for quick, hassle free transactions</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row d-flex justify-content-center mt-3">
                                                                <button class="btn rounded w-25 text-black shadow" style="background-image: linear-gradient(to right, gold, white);">confirm reservation</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary w-25 shadow" data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--modal 4-->
                                <div class="modal fade " id="Computer" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                        <div class="modal-content" style="background-image: url('imagess/BlueBG.png');">
                                            <div class="modal-header">
                                                <div class="col col-5">
                                                    <img style="width: 22rem; height: 10rem; border-radius: 5px;" src="https://thumbs.dreamstime.com/b/3d-render-study-room-modern-room-16439084.jpg" alt="">
                                                </div>
                                                <div class="col text-white">
                                                    <h5 class="modal-title fw-bold fs-1" id="exampleModalLongTitle">Computer Lab</h5>
                                                    <p>A tech-equipped workspace featuring high-performance computers, fast internet, and essential software for coding, research, or design projects.</p>
                                                </div>
                                                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="">
                                                    <div class="row mb-3">
                                                        <input style="width: 18rem" class="form-control me-3" type="text" placeholder="First Name">
                                                        <input style="width: 18rem" class="form-control me-3" type="text" placeholder="Last Name">
                                                        <input style="width: 28rem"  class="form-control " type="text" placeholder="Email">
                                                    </div>
                                                    <div class="row d-flex text-white">
                                                        <input style="width: 18rem" class="form-control me-4" type="text" placeholder="Contact No.">
                                                        No. of people<input style="width: 5rem;" class="form-control me-3" type="number" placeholder="">
                                                        Check in Date/time<input style="width: 8rem;" class="form-control me-3" type="text" placeholder="">
                                                        Check out Date/time<input style="width: 8rem;" class="form-control" type="text" placeholder="">
                                                    </div>
                                                    <div class="row">
                                                        <div class="col col-3 mt-3">
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1A <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p> 
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1B <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1C <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1D <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                            <p class="fs-5"><span class="bg-warning rounded p-1 px-5" style="width: 5rem;">Room 1E <span style="font-size: 15px;">avalable</span></span> <input type="checkbox"></p>
                                                        </div>
                                                        <div class="col mt-3">
                                                            <div class="row">
                                                                <div class="col">
                                                                    <div class="card" style="height: 21rem;">
                                                                        <img src="https://cdn.prod.website-files.com/64db80a5e88c6b1723ff7649/65272d5e5928b9332593fef3_Payment%20methods%20blog%203.jpg" alt="" class="card-img-top">
                                                                        <div class="card-body">
                                                                            <p class="fs-5">Card Payment</p>
                                                                            <p>Convenient load and use funds for quick, hassle free transactions</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="card" style="height: 21rem;">
                                                                        <img src="https://cdn.prod.website-files.com/64db80a5e88c6b1723ff7649/65272d5e5928b9332593fef3_Payment%20methods%20blog%203.jpg" alt="" class="card-img-top">
                                                                        <div class="card-body">
                                                                            <p class="fs-5">Online Payment</p>
                                                                            <p>Securely pay online using your preferred digital methods.</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col">
                                                                    <div class="card" style="height: 21rem;">
                                                                        <img src="https://cdn.prod.website-files.com/64db80a5e88c6b1723ff7649/65272d5e5928b9332593fef3_Payment%20methods%20blog%203.jpg" alt="" class="card-img-top">
                                                                        <div class="card-body">
                                                                            <p class="fs-5">Cash Payment</p>
                                                                            <p>Convenient load and use funds for quick, hassle free transactions</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row d-flex justify-content-center mt-3">
                                                                <button class="btn rounded w-25 text-black shadow" style="background-image: linear-gradient(to right, gold, white);">confirm reservation</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary w-25 shadow" data-bs-dismiss="modal">Cancel</button>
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