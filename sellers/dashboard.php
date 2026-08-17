<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller'){
    header('Location: ../auth/login.php');
    exit;
}

$seller_id = $_SESSION['user_id'];

// Stats nikal lo
$total_services = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM services WHERE seller_id=$seller_id"))['c'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders o JOIN services s ON o.service_id=s.id WHERE s.seller_id=$seller_id"))['c'];
$total_earnings = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(price) AS total
FROM orders
WHERE seller_id=$seller_id
"))['total'] ?? 0;
// Services
$services = mysqli_query($conn, "SELECT * FROM services WHERE seller_id=$seller_id ORDER BY id DESC");

// Orders
$orders = mysqli_query($conn, "SELECT o.*, u.full_name AS buyer_name, s.title FROM orders o JOIN services s ON o.service_id=s.id JOIN users u ON o.buyer_id=u.id WHERE s.seller_id=$seller_id ORDER BY o.id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html>
<head>
<title>Seller Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>

body{
background:#f5f7fb;
font-family:'Poppins',sans-serif;
}

.main-content{
margin-left:260px;
padding:40px;
}

.sidebar{
    position: fixed;
    top: 0;
    left: 0;
    width: 250px;
    height: 100vh;
    background: #fff;
    border-right: 1px solid #ddd;
    padding: 25px;
}

.sidebar h3{
    margin-bottom:30px;
    color:#6A1B9A;
}

.sidebar a{
    display:block;
    padding:12px 15px;
    margin-bottom:10px;
    text-decoration:none;
    color:#444;
    border-radius:10px;
    transition:.3s;
}

.sidebar a:hover,
.sidebar a.active{
    background:#6A1B9A;
    color:#fff;
}
.main-content{
    margin-left:270px;
    padding:35px;
}

.main-content h2{
    font-weight:700;
    margin-bottom:30px;
}

.stat-card{
background:#fff;
border-radius:18px;
padding:25px;
box-shadow:0 5px 20px rgba(0,0,0,.08);
transition:.3s;
border:none;
}

.stat-card:hover{
transform:translateY(-6px);
}

.stat-icon{
width:55px;
height:55px;
border-radius:15px;
display:flex;
justify-content:center;
align-items:center;
background:#eef3ff;
color:#0d6efd;
font-size:22px;
margin-bottom:15px;
}

.stat-card h2{
font-weight:bold;
color:#222;
}

.stat-card h6{
color:#777;
}

.table{
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.table th{
    background:#6A1B9A;
    color:#fff;
    border:none;
}

.table td{
    vertical-align:middle;
}

.btn-gold{
    background:#6A1B9A;
    color:#fff;
    border:none;
}

.btn-gold:hover{
    background:#4A148C;
    color:#fff;
}

.btn-outline-light{
    border:1px solid #0d6efd;
    color:#0d6efd;
}

.btn-outline-light:hover{
    background:#0d6efd;
    color:#fff;
}

.btn-outline-danger:hover{
    color:#fff;
}

.badge{
    padding:8px 12px;
    border-radius:20px;
}

.dashboard-header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}

.dashboard-header h2{
font-weight:700;
margin:0;
}

.dashboard-header p{
color:#777;
margin-top:5px;
}

.quick-box{
display:flex;
flex-direction:column;
align-items:center;
justify-content:center;
height:140px;
background:#fff;
border-radius:15px;
text-decoration:none;
color:#333;
box-shadow:0 5px 15px rgba(0,0,0,.08);
transition:.3s;
}

.quick-box:hover{
background:#0d6efd;
color:#fff;
transform:translateY(-5px);
}

.quick-box i{
font-size:32px;
margin-bottom:15px;
}
.welcome-box h3{
    font-size:28px;
    font-weight:700;
    color:#333;
}

.welcome-box span{
    color:#c2185b;
}

.welcome-box p{
    color:#777;
    margin-top:5px;
}
</style> 
</head>
<body>


<!-- Sidebar -->
<div class="sidebar">
    <h3><i class="fa fa-rocket"></i> SkillShe</h3>
    <a href="dashboard.php" class="active"><i class="fa fa-home"></i> Dashboard</a>
    <a href="add_service.php"><i class="fa fa-plus-circle"></i> Add Service</a>
    <!-- <a href="my_service.php"><i class="fa fa-briefcase"></i> My Services</a> -->
    <a href="order.php"><i class="fa fa-shopping-cart"></i> Orders</a>
    <a href="../auth/logout.php"><i class="fa fa-sign-out"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="dashboard-header">

    <div class="welcome-box">
    <h3>
        👋 Welcome,
        <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
    </h3>

    <p>Manage your services and orders.</p>
</div>
    <a href="add_service.php" class="btn btn-primary">
        + Add New Service
    </a>
</div>
    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa fa-briefcase"></i></div>
                <h6 style="color:#aaa;">Total Services</h6>
                <h2 class="fw-bold"><?php echo $total_services; ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa fa-shopping-cart"></i></div>
                <h6 style="color:#aaa;">Total Orders</h6>
                <h2 class="fw-bold"><?php echo $total_orders; ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa fa-wallet"></i></div>
                <h6 style="color:#aaa;">Total Earnings</h6>
                <h2 class="fw-bold">Rs. <?php echo number_format($total_earnings); ?></h2>
            </div>
        </div>


</div>
    <!-- My Services -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>My Services</h4>
            <!-- <a href="add_service.php" class="btn btn-gold"><i class="fa fa-plus"></i> Add New Service</a> -->
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($s = mysqli_fetch_assoc($services)): ?>
                <tr>
                    <td><?php echo $s['title']; ?></td>
                    <td>Rs. <?php echo number_format($s['price']); ?></td>
                    <td>
                        <a href="edit_service.php?id=<?php echo $s['id']; ?>" class="btn btn-sm btn-outline-light">Edit</a>
<a href="delete_service.php?id=<?php echo $s['id']; ?>"
   class="btn btn-sm btn-outline-danger"
   onclick="return confirm('Are you sure you want to delete this service?');">
   Delete
</a>                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- My Orders -->
    <div>
        <h4 class="mb-3">Recent Orders</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Service</th>
                    <th>Buyer</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($o = mysqli_fetch_assoc($orders)): ?>
                <tr>
                    <td>#<?php echo $o['id']; ?></td>
                    <td><?php echo $o['title']; ?></td>
                    <td><?php echo $o['buyer_name']; ?></td>
                    <td><span class="badge bg-success"><?php echo $o['status']; ?></span></td>
<td>

<a href="../chat.php?id=<?php echo $o['id']; ?>" class="btn btn-sm btn-primary">
    Chat
</a>

<?php
if($o['status']=="pending"){
?>
<a href="update_order.php?id=<?php echo $o['id']; ?>&status=accepted" class="btn btn-sm btn-success">
    Accept
</a>

<a href="update_order.php?id=<?php echo $o['id']; ?>&status=rejected" class="btn btn-sm btn-danger">
    Reject
</a>

<?php
}
elseif($o['status']=="accepted"){
?>

<a href="update_order.php?id=<?php echo $o['id']; ?>&status=in_progress" class="btn btn-sm btn-warning">
    Start Work
</a>

<?php
}
elseif($o['status']=="in_progress"){
?>

<a href="update_order.php?id=<?php echo $o['id']; ?>&status=delivered" class="btn btn-sm btn-info">
    Deliver
</a>

<?php
}
elseif($o['status']=="delivered"){
    echo "<span class='text-warning'>Waiting Buyer</span>";
}
elseif($o['status']=="completed"){
    echo "<span class='text-success'>Completed ✔</span>";
}
elseif($o['status']=="rejected"){
    echo "<span class='text-danger'>Rejected ✖</span>";
}
?>

</td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>