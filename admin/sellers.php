<?php
session_start();
include("../config/db.php");

// Admin check
// if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
//     header("Location: ../auth/login.php");
//     exit();
// }

$result = mysqli_query($conn, "SELECT * FROM sellers");

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Sellers List - Admin</title>
<style>
body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
    color:#333; 
    margin:0;
    padding:0;

}

/* SIDEBAR CSS */
.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#111827;
    padding:30px 20px;
}

.sidebar h3{
    color:#fff;
    margin-bottom:40px;
    text-align:center;
    font-weight:bold;
}

.sidebar a{
    display:block;
    color:#d1d5db;
    text-decoration:none;
    padding:12px 15px;
    margin:6px 0;
    border-radius:8px;
    transition:.3s;
}

.sidebar a:hover,
.sidebar a.active{
    background:#1f2937;
    color:#fff;
}

/* MAIN CONTENT */
.main-content{
    margin-left:270px; 
    padding:30px;
}

h2{
    text-align:center;
    color:#38bdf8;
    margin-bottom:25px;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:25px;
    background:#1e293b;
    border-radius:12px;
    overflow:hidden;
    border:1px solid #334155;
}

 table{
    background:#fff;
    border:1px solid #ddd;
    border-radius:12px;
    overflow:hidden;
}

table th{
    background:#212529;
    color:#fff;
}

table td{
    background:#fff;
    color:#333;
}

table tr:hover{
    background:#f8f9fa;
}


.back-btn{
    margin-top:20px;
    background:#64748b;
    color:white;
    padding:8px 16px;
    border-radius:6px;
    border:none;
    cursor:pointer;
}
.back-btn:hover{
    background:#475569;
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>SkillHer Admin</h3>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="../index.php">🏡 Home</a>
    <a href="users.php">👥 Users</a>
    <a href="services.php">💼 Services</a>
    <a href="orders.php">🛒 Orders</a>
    <a href="reviews.php">⭐ Reviews</a>
    <a href="sellers.php" class="active">👤 Sellers</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

<h2>👤 Sellers List</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Shop Name</th>
        <th>Created At</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['shop_name']; ?></td>
        <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
    </tr>
    <?php } ?>
</table>

<!-- <button onclick="window.history.back()" class="back-btn">
  ⬅ Back
</button> -->

</div> <!-- main-content close -->
</body>
</html>