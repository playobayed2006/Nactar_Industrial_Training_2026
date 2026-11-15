<?php 

include "db.php";

$sql = "update training set name = 'python advanced course (updated)' where id=2;";

mysqli_query($conn, $sql);

?>