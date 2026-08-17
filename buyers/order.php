<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer'){
    header("Location: ../auth/login.php");
    exit();
}

$buyer_id = (int)$_SESSION['user_id'];
$service_id = (int)$_GET['service_id'];

$sql = "INSERT INTO orders (buyer_id, service_id, status)
        VALUES ($buyer_id, $service_id, 'pending')";

if(mysqli_query($conn, $sql)){
    header("Location: buyer_dashboard.php?msg=order_success");
    exit();
}else{
    die(mysqli_error($conn));
}
?>