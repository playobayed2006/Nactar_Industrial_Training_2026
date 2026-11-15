<?php

    include "db.php";
    $name = $_POST['name'];
    $price = $_POST['price'];

    $sql = "INSERT INTO training (name, price) VALUES ('$name', '$price')";

    if (mysqli_query($conn, $sql)) {
        echo "Saved successfully! <a href='form.php'>Go back</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

?>