<?php
session_start();
include('../config/db.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// TOTALS
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$totalServices = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM services"))['total'];
$totalOrders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'];
$totalReviews = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reviews"))['total'];
$totalBuyers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM buyers"))['total'];
$totalSellers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM sellers"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f1f3f6;
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    height: 100vh;
    background: linear-gradient(180deg, #111827, #1f2937);
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 25px;
    box-shadow: 3px 0 10px rgba(0,0,0,0.2);
}

.sidebar h2 {
    color: #fff;
    text-align: center;
    font-size: 22px;
    margin-bottom: 30px;
    font-weight: bold;
}

.sidebar a {
    display: block;
    color: #cbd5e1;
    padding: 12px 20px;
    text-decoration: none;
    transition: 0.3s;
    border-left: 3px solid transparent;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.08);
    border-left: 3px solid #3b82f6;
    color: #fff;
    padding-left: 25px;
}

/* MAIN */
.main-content {
    margin-left: 250px;
    padding: 25px;
}

/* TOPBAR */
.topbar {
    background: #fff;
    padding: 15px 20px;
    border-radius: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    margin-bottom: 25px;
}

.topbar h3 {
    margin: 0;
    font-weight: 600;
    color: #111827;
}

.topbar h5 {
    margin: 0;
    color: #6b7280;
}

/* CARDS */
.card-box {
    background: #fff;
    padding: 22px;
    border-radius: 14px;
    position: relative;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.card-box:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.card-box h2 {
    font-size: 30px;
    margin: 0;
    color: #111827;
}

.card-box p {
    margin: 5px 0 0;
    color: #6b7280;
}

.card-box i {
    position: absolute;
    right: 20px;
    top: 20px;
    font-size: 34px;
    opacity: 0.15;
}

/* COLORS (modern gradient feel) */
.bg1 { border-left: 5px solid #090cb8; }
.bg2 { border-left: 5px solid #077c55; }
.bg3 { border-left: 5px solid #f59e0b; }
.bg4 { border-left: 5px solid #ef4444; }

/* TABLE */
table {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
}

table th {
    background: #111827;
    color: #fff;
    padding: 12px;
    font-size: 14px;
}

table td {
    padding: 12px;
    color: #374151;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .main-content {
        margin-left: 0;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>SkillHer Admin</h2>

    <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
    <a href="../index.php"><i class="fa fa-home"></i> Home</a>
    <a href="users.php"><i class="fa fa-users"></i> Users</a>
    <a href="services.php"><i class="fa fa-briefcase"></i> Services</a>
    <!-- <a href="categories.php"><i class="fa fa-list"></i> Categories</a> -->
    <a href="orders.php"><i class="fa fa-shopping-cart"></i> Orders</a>
    <a href="reviews.php"><i class="fa fa-star"></i> Reviews</a>
    <!-- <a href="buyers.php"><i class="fa fa-users"></i> Buyers</a> -->
    <!-- <a href="seller_register.php"><i class="fa fa-users"></i> Sellers</a> -->
    <a href="../auth/logout.php"><i class="fa fa-sign-out"></i> Logout</a>
</div>

<!-- MAIN -->
<div class="main-content">

<!-- TOPBAR -->
<div class="topbar">
    <h3>Welcome Admin</h3>
    <h5><?php echo $_SESSION['user_name'] ?? 'Admin'; ?></h5>
</div>

<!-- CARDS -->
<div class="row">

    <div class="col-md-3 mb-4">
        <div class="card-box bg1">
            <h2><?php echo $totalUsers; ?></h2>
            <p>Total Users</p>
            <i class="fa fa-users"></i>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card-box bg2">
            <h2><?php echo $totalServices; ?></h2>
            <p>Total Services</p>
            <i class="fa fa-briefcase"></i>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card-box bg3">
            <h2><?php echo $totalOrders; ?></h2>
            <p>Total Orders</p>
            <i class="fa fa-shopping-cart"></i>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card-box bg4">
            <h2><?php echo $totalReviews; ?></h2>
            <p>Total Reviews</p>
            <i class="fa fa-star"></i>
        </div>
    </div>

    <!-- <div class="col-md-3 mb-4">
        <div class="card-box bg1">
            <h2><?php echo $totalBuyers; ?></h2>
            <p>Total Buyers</p>
            <i class="fa fa-users"></i>
        </div>
    </div> -->

    <!-- <div class="col-md-3 mb-4">
        <div class="card-box bg2">
            <h2><?php echo $totalSellers; ?></h2>
            <p>Total Sellers</p>
            <i class="fa fa-users"></i>
        </div>
    </div> -->

</div>

<!-- RECENT USERS -->
<div class="card mt-4">
    <div class="card-header bg-dark text-white">
        Recent Users
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>

            <?php
            $users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC LIMIT 5");
            while($row = mysqli_fetch_assoc($users)){
            ?>

            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['role']; ?></td>
            </tr>

            <?php } ?>

        </table>

    </div>
</div>

<!-- Latest Services -->
<!-- <div class="card mt-4">
    <div class="card-header bg-primary text-white">
        Latest Services
    </div>
    <div class="card-body">
        Coming soon...
    </div> -->
</div>

</div>

</body>
</html>