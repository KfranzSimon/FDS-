<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .bg-holder {
            position: absolute;
            width: 100%;
            min-height: 100%;
            top: 0;
            left: 0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .logo {
            position: absolute;
            width: 50px;
            height: 50px;
        }
        .button-class {
            background-image: linear-gradient(to right, black, blue);
        }
        .warning {
            color: red;
        }
        h1.logwith {
            background-image: linear-gradient(to right, #141a51, #14347c);
            -webkit-background-clip: text;
            color: transparent;
        }
    </style>
  </head>
  <body>
    <?php include 'connection.php';

    $emailErr = $passErr = "";
    if (isset($_POST["Email"]) && isset($_POST["Pass"])) {

        function test_input($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        $emails = test_input($_POST["Email"]);
        $passwords = test_input($_POST["Pass"]);

        if (empty($_POST["Email"])) {
            $emailErr = "Email is required";
        } elseif (empty($_POST["Pass"])) {
            $passErr = "Password is required";
        } else {
            $sql = "SELECT * FROM customer WHERE Email='$emails' AND password='$passwords'";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
            if (mysqli_num_rows($result) == 1) {
                session_start();
                $_SESSION["FNAME"] = $row["First_Name"];
                $_SESSION["custID"] = $row["PK_Customer_ID"];
                header('location: cust_hello.php');
                exit;
            } else {
                $emailErr = "Email or password is incorrect";
            }
        }
    }
    ?>

    <div class="row vh-100 g-0">
        <div class="col-lg-6 position-relative d-none d-lg-block bg-dark gx-0">
            <div class="bg-holder text-white" style="background-image: url('imagess/BlueBG.png');">
                <div class="d-flex justify-content-center mt-5 pt-3">
                    <img class="float-center" src="imagess/unologo.png" alt="" style="width: 450px; height: 300px;">
                </div>
                <div class="row text-center mb-5">
                    <h3 class="text-center fw-bold" style="font-size: 80px;">Welcome to</h3>
                    <h1 class="text-center fw-bold" style="font-size: 100px;">UNO.PLUS!</h1>
                    <p class="fs-5">Log in as:</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a class="btn btn-primary" style="background-image: linear-gradient(to right, #141a51, #14347c);" href="admin_log.php">Admin</a>
                        <a class="btn btn-secondary" style="background-image: linear-gradient(to right, #141a51, #14347c);" href="cust_log.php">Registration Page</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="row align-items-center justify-content-center h-100 g-0 px-4 px-sm-0">
                <div class="col col-sm-6 col-lg-6 col-xl-6">
                    <a href="login.php" class="d-flex justify-content-center mb-4">
                        <img src="imagess/UNO_PLS .png" alt="" width="300">
                    </a>

                    <div class="row">
                        <h1 class="fs-3 fw-bold text-center logwith">Log in User</h1>
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label for="Email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="Email" name="Email">
                                <small class="text-danger"> <?php echo $emailErr; ?> </small>
                            </div>
                            <div class="mb-3">
                                <label for="Pass" class="form-label">Password</label>
                                <input type="password" class="form-control" id="Pass" name="Pass">
                                <small class="text-danger"> <?php echo $passErr; ?> </small>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Log in</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="footer text-center pt-5 mt-4">
                    <p class="text-muted">2024 ALL Rights Reserved<br><a href="" class="text-muted">Privacy</a> and <a href="" class="text-muted">Terms</a></p>
                </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
