<?php 
    session_start();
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
    <title>login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  </head>
  <body class="bg-warning">


    <section style="margin-top:50px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-5">


                <?php 

                    if (isset($_POST['login'])){

                        $username = $_POST["username"];
                        $password = $_POST["password"];


                        $usql = "select * from cv_user where u_username = '$username' and u_password = '$password';";

                        $uresult = $conn->query($usql);
                        $ucount = $uresult->num_rows;

                        if($ucount == 1) {

                            $urows = $uresult->fetch_assoc();

                            $_SESSION['uname'] = $urows['u_name'];
                            $_SESSION['uslug'] = $urows['u_slug'];
                            $_SESSION['login'] = true;
                            
                            // echo $_SESSION['uname'];
                            header('location:admin/index.php');

                        } else{
                            echo 'not login';
                        }

                        // print_r($uresult);
                    
                    }



                    
                ?>

                    <div class="card">
                        <div class="card-body">
                            <form action="" method="post">
                                <h1>Login Form</h1>

                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" name="username" placeholder="Your Username?">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" class="form-control" name="password" placeholder="Your Password?">
                                </div>

                                <div class="col-auto">
                                    <button type="submit" class="btn btn-primary mb-3" name="login">Login</button>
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