<?php 

    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "class20";


    $conn = mysqli_connect($host,$username,$password,$database);

    if (!$conn) {
        die("Failed".mysqli_connect_error());
    }

?>