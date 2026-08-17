<?php

include("../config/db.php");
    session_start();


if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller')
{
    header("Location: ../auth/login.php");
    exit();
}

if(!isset($_GET['id']))
{
    // header("Location: my-services.php");
    // exit();
    header("Location: ../sellers/dashboard.php");
}

$id = intval($_GET['id']);
$seller_id = $_SESSION['user_id'];

// Check ownership
$check = "SELECT * FROM services WHERE id=$id AND seller_id=$seller_id";
$result = mysqli_query($conn, $check);

if(mysqli_num_rows($result) == 0)
{
    // header("Location: my-services.php");
    // exit();
    header("Location: ../sellers/dashboard.php");}

// Delete service

$query = "DELETE FROM services WHERE id=$id AND seller_id=$seller_id";

if(mysqli_query($conn, $query))
{
//     header("Location: my-services.php?msg=deleted");
//     exit();
header("Location: ../sellers/dashboard.php?msg=deleted");
exit();
}
else
{
    // header("Location: my-services.php?msg=error");
    // exit();
    header("Location: ../sellers/dashboard.php?msg=error");}

?>