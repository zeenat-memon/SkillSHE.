<?php
include("../config/db.php");
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller'){
    header("Location: ../auth/login.php");
    exit();
}

$order_id = (int)$_GET['id'];
$status = $_GET['status'];

$allowed = ['accepted','rejected','in_progress','delivered'];

if(!in_array($status,$allowed)){
    die("Invalid Status");
}

$sql = "
UPDATE orders o
JOIN services s ON o.service_id=s.id
SET o.status='$status'
WHERE o.id=$order_id
AND s.seller_id=".$_SESSION['user_id'];

if(mysqli_query($conn,$sql)){
    header("Location: order.php");
    exit();
}else{
    die(mysqli_error($conn));
}
?>