<?php
session_start();
include("../config/db.php");

// Sirf buyer login ho
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer'){
    header("Location: ../auth/login.php");
    exit();
}

$buyer_id = (int)$_SESSION['user_id'];
$order_id = (int)$_GET['id'];
$status = $_GET['status'];

// Sirf completed allow hai
if($status != "completed"){
    die("Invalid Status");
}

// Check karo order isi buyer ka hai
$check = mysqli_query($conn,
"SELECT * FROM orders
 WHERE id=$order_id
 AND buyer_id=$buyer_id
 AND status='delivered'");

if(mysqli_num_rows($check)==0){
    die("Order not found!");
}

// Status update
mysqli_query($conn,
"UPDATE orders
 SET status='completed'
 WHERE id=$order_id");

header("Location: my_orders.php");
exit();
?>
  