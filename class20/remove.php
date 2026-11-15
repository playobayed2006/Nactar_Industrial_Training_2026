<?php 

    include "db.php";

    $sql = "delete from training where id=5;";

    mysqli_query($conn, $sql);

?>