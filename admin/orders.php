<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include("../config/db.php");

// Admin check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header('Location: ../auth/login.php');
    exit;
}

/* =====================
   STATUS UPDATE
===================== */
if (isset($_GET['update_status']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $status = $_GET['update_status'];
    $allowed = ['pending', 'in_progress', 'completed', 'cancelled'];

    if (in_array($status, $allowed)) {
        mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$id");
    }
    header("Location: orders.php");
    exit();
}

/* =====================
   FETCH ORDERS
===================== */
$query = "
SELECT o.*, s.title, u1.full_name AS buyer, u2.full_name AS seller
FROM orders o
LEFT JOIN services s ON o.service_id = s.id
LEFT JOIN users u1 ON o.buyer_id = u1.id
LEFT JOIN users u2 ON o.seller_id = u2.id
ORDER BY o.id DESC
";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Orders - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
    color:#38bdf8;
    margin-bottom:25px;
    text-align:center;
}

/* Table */
table{
    background:#1e293b; 
    border-radius:12px;
    border:1px solid #334155;
}
th{
    background:#334155; 
    color:#38bdf8;
    border:1px solid #334155;
}
td, th{
    padding:12px; 
    text-align:center;
    border:1px solid #334155;
}
tr:hover{
    background:#243447;
}

/* Status colors */
.status-pending{color:#fbbf24;}
.status-in_progress{color:#60a5fa;}
.status-completed{color:#4ade80;}
.status-cancelled{color:#f87171;}

.btn-sm{margin:2px;font-size:11px;}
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
    <a href="orders.php" class="active">🛒 Orders</a>
    <a href="reviews.php">⭐ Reviews</a>
    <!-- <a href="sellers.php">👤 Sellers</a> -->
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h2 class="mb-0 text-dark">📦 Manage Orders</h2>
    </div>
</div>

<div class="card shadow">

<div class="card-header bg-dark text-white">
    All Orders
</div>

<div class="card-body p-0">

<table class="table table-hover table-striped mb-0">
<tr>
    <th>ID</th>
    <th>Service</th>
    <th>Buyer</th>
    <th>Seller</th>
    <th>Status</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['title']; ?></td>
    <td><?= $row['buyer']; ?></td>
    <td><?= $row['seller']; ?></td>  <td>

<?php
if($row['status']=="pending"){
    echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($row['status']=="accepted"){
    echo "<span class='badge bg-primary'>Accepted</span>";
}
elseif($row['status']=="in_progress"){
    echo "<span class='badge bg-info'>In Progress</span>";
}
elseif($row['status']=="delivered"){
    echo "<span class='badge bg-success'>Delivered</span>";
}
elseif($row['status']=="completed"){
    echo "<span class='badge bg-success'>Completed</span>";
}
else{
    echo "<span class='badge bg-danger'>Cancelled</span>";
}
?>

</td>
    <td><?= date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
    <td>
        <a href="orders.php?id=<?= $row['id']; ?>&update_status=pending" class="btn btn-sm btn-warning">Pending</a>
        <a href="orders.php?id=<?= $row['id']; ?>&update_status=in_progress" class="btn btn-sm btn-info">In Progress</a>
        <a href="orders.php?id=<?= $row['id']; ?>&update_status=completed" class="btn btn-sm btn-success">Completed</a>
        <a href="orders.php?id=<?= $row['id']; ?>&update_status=cancelled" class="btn btn-sm btn-danger">Cancel</a>
        <a href="admin_chat.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary">💬 Chat</a>
    </td>
</tr>
<?php } ?>
</table>

</div>
</div>

</div> <!-- main-content close -->
</body>
</html>