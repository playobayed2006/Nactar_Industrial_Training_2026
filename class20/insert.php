<?php 
    //connected other file to here.
    include "db.php";

    //assign the mysql query to php variable
    $sql="insert into training(name,price) values
    ('inserted from php test', 25)";

    // $alter = "alter table student add column department varchar(50) default 'cst';";

    mysqli_query($conn,$sql);

?>