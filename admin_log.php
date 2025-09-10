<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <style>
        .bg-holder{
        position: absolute;
        width: 100%;
        min-height: 100%;
        top: 0;
        left: 0;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;

    }
    .logo{
        position: absolute;
        width: 50px; 
        height: 50px;
    }
    .button-class{
        background-image: linear-gradient(to right, black, blue);
    }
    .warning{
        color: red;
    }
  </style>
  <body>
    <?php include 'connection.php';

    $emailErr = $passErr = "";
    if(isset($_POST["Email"]) && isset($_POST["Pass"])){

        function test_input($data) { //function
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }
        $emails = test_input($_POST["Email"]);
        $passwords = test_input($_POST["Pass"]);
        
        if(empty($_POST["Email"])){
            $emailErr = "Email is required";
        }elseif(empty($_POST["Pass"])){
            $passErr = "password is required";
        }else{
            $sql = "SELECT * FROM admin_tbl WHERE Email='$emails' AND password='$passwords'";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
            if(mysqli_num_rows($result) == 1){
                header('location: admin_dash.php');
                exit;
            }else{
                $emailErr = "Email or password is incorrect";
            }
        }

    }
    ?>
    <div class="row vh-100 g-0">  
            <div class="col-lg-6 position-relative d-none d-lg-block bg-dark gx-0" >
                <div class="bg-holder text-white" style="background-image: url('imagess/BlueBG.png');" >
                    <div class="d-flex justify-content-center mt-5 pt-3">
                        <img class=" float-center" src="imagess/unologo.png" alt="" style="width: 450px; height: 300px;">
                    </div>
                    <div class="row">
                        <h3 class="text-center">Welcome to</h3>
                        <h1 class="text-center" style="font-size: 70px;">UNO PLUS!</h1>
                        <p class="text-center">Log in as <a class="text-primary text-decoration-none" href="cust_log.php">User</a></p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="row align-items-center justify-content-center h-100 g-0 px-4 px-sm-0">
                    <div class="col col-sm-6 col-lg-6 col-xl-6">
                        <a href="login.php" class="d-flex justify-content-center mb-4">
                            <img src="imagess/UNO_PLS .png" alt="" width="300">
                        </a>
                        <div class="text-center mb-5">
                            <h3 class="fw-bold">Admin Portal</h3>
                        </div>
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
                            <div class="form-group" >
                                <label for="exampleInputEmail1">Admin ID <span class="warning">*<?php echo $emailErr ?></span> </label>
                                <input type="email" name="Email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Password <span class="warning">*<?php echo $passErr ?></span> </label>
                                <input type="password" name="Pass" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="row mt-3 pt-2">
                                <button type="submit" class="btn w-50 button-class text-white fw-bold rounded-pill" style="margin-left: 75px;">Log-In</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>