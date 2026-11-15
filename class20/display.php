<?php 

include "db.php";

$sql="select * from training";
$result = mysqli_query($conn,$sql);


while($row=mysqli_fetch_assoc($result)){
    echo $row['id']."<br>";
    echo $row['name']."<br>";
    echo $row['price']."<br>";
};

?>