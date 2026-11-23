<?php 

    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "cvdata";

    $conn = new mysqli($host,$username,$password,$database);



?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  </head>
  <body class="bg-warning">


    <section style="margin-top:50px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-5">


                <?php 

                    if (isset($_POST['signup'])){
                        $uname = $_POST["uname"];
                        $uphone = $_POST["uphone"];
                        $uemail = $_POST["uemail"];
                        $uusername = $_POST["uusername"];
                        $upassword = $_POST["upassword"];

                        $ustatus = "active";
                        $uslug = uniqid();

                            
                        $entering_Query = "insert into cv_user(u_name,u_phone,u_email,u_username,u_password,u_status,u_slug) values('$uname','$uphone','$uemail','$uusername','$upassword','$ustatus','$uslug');";

                        $submit = $conn->query($entering_Query);

                        if($submit){
                            echo '<h1> Successfully Signed </h1>';
                        } else {
                            echo '<h1> Unsuccessful </h1>';
                        }
                    }



                    
                ?>

                    <div class="card">
                        <div class="card-body">
                            <form action="" method="post">
                                <h1>Sign Up Form</h1>

                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="uname" placeholder="Your Name?">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="number" class="form-control" name="uphone" placeholder="Your Phone?">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="uemail" placeholder="Your Email?">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" name="uusername" placeholder="Your Username?">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" class="form-control" name="upassword" placeholder="Your Password?">
                                </div>

                                <div class="col-auto">
                                    <button type="submit" class="btn btn-primary mb-3" name="signup">Signup</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
  </body>
</html>