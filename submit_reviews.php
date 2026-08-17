<?php

session_start();

include("config/db.php");

if(!isset($_SESSION['user_id'])){

    die("Please login first");

}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $service_id = intval($_POST['service_id']);

    $rating = intval($_POST['rating']);

    $comment = trim($_POST['comment']);

    $user_id = $_SESSION['user_id'];

    // INSERT REVIEW

    $query = "INSERT INTO reviews(service_id, user_id, rating, comment)
              VALUES('$service_id', '$user_id', '$rating', '$comment')";

    if(mysqli_query($conn, $query)){

        header("Location: service_detail.php?id=".$service_id);

        exit();

    }else{

        echo "Error: " . mysqli_error($conn);

    }

}
?>