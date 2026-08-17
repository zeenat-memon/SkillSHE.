<?php
session_start();
include("../config/db.php");
include("../includes/header.php");
// include("../includes/navbar.php");

// 🔐 Security check - user_role ko role kar do
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer'){
    header("Location: ../auth/login.php");
    exit();
}

$buyer_id = (int) $_SESSION['user_id'];

// 📦 Total Orders
$orderQuery = "SELECT COUNT(*) AS total FROM orders WHERE buyer_id = $buyer_id";
$orderResult = mysqli_query($conn, $orderQuery);
$orderData = mysqli_fetch_assoc($orderResult);
$totalOrders = $orderData['total'] ?? 0;

// ❤️ Wishlist
$wishQuery = "SELECT COUNT(*) AS total FROM wishlist WHERE user_id = $buyer_id";
$wishResult = mysqli_query($conn, $wishQuery);
$wishData = mysqli_fetch_assoc($wishResult);
$totalWish = $wishData['total'] ?? 0;

// 🧾 Recent Orders
$query = "SELECT o.*, s.title, s.image, s.price
          FROM orders o
          JOIN services s ON o.service_id = s.id
          WHERE o.buyer_id = $buyer_id
          ORDER BY o.id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buyer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-4">
<style>
    body{
    background:#f5f7fb;
    font-family:Poppins,sans-serif;
}

.stat-card{
    border:none;
    border-radius:18px;
    padding:25px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.stat-card h4{
    color:#666;
}

.stat-card h2{
    color:#6A1B9A;
    font-size:40px;
    font-weight:bold;
}
.table{
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.table th{
    background:#6A1B9A;
    color:#fff;
    border:none;
}

.table td{
    vertical-align:middle;
}
.top-actions{
    display:flex;
    gap:12px;
}

.browse-btn{
    background:#6A1B9A;
    color:#fff;
    text-decoration:none;
    padding:12px 24px;
    border-radius:12px;
    font-weight:600;
    transition:.3s;
}

.browse-btn:hover{
    background:#4A148C;
    color:#fff;
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(106,27,154,.3);
}

.logout-btn{
    background:#e53935;
    color:#fff;
    text-decoration:none;
    padding:12px 24px;
    border-radius:12px;
    font-weight:600;
    transition:.3s;
}

.logout-btn:hover{
    background:#c62828;
    color:#fff;
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(229,57,53,.3);
}
.top-bar{
    background:#fff;
    border-radius:18px;
    padding:18px 30px;
    margin-bottom:35px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.welcome-box h4{
    margin:0;
    font-size:28px;
    font-weight:700;
    color:#333;
}

.welcome-box span{
    color:#6A1B9A;
}

.welcome-box small{
    color:#777;
    font-size:14px;
}

.chat-btn{
    background:#6A1B9A;
    color:#fff;
    border-radius:25px;
    padding:8px 18px;
    font-weight:600;
}

.chat-btn:hover{
    background:#4A148C;
    color:#fff;
}
.orders-btn{
    background:#0d6efd;
    color:#fff;
    text-decoration:none;
    padding:12px 24px;
    border-radius:12px;
    font-weight:600;
    transition:.3s;
}

.orders-btn:hover{
    background:#0b5ed7;
    color:#fff;
}
</style>
    <h2 class="mb-4">👤 Buyer Dashboard</h2> 
    <div class="top-bar">

    <div class="welcome-box">
        <h4>👋 Welcome,
            <span><?php echo $_SESSION['user_name']; ?></span>
        </h4>
        <small>Manage your orders and discover new services</small>
    </div>

    <div class="top-actions">

        <a href="buyer_services.php" class="browse-btn">
            <i class="fa fa-search"></i> Browse Services
        </a>

        <a href="my_orders.php" class="browse-btn">
        📦 My Orders
    </a>

        <a href="../auth/logout.php" class="logout-btn">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>

    </div>

</div>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'order_success'){ ?>
        <div class="alert alert-success alert-dismissible fade show">
            ✅ Order placed successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <div class="row">
        <div class="col-md-6">
            <div class="card stat-card text-center">
                <h4>Total Orders</h4>
                <h2><?php echo $totalOrders; ?></h2>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card stat-card text-center">
                <h4>Wishlist Items</h4>
                <h2><?php echo $totalWish; ?></h2>
            </div>
        </div>
    </div>

    <div class="card mt-4 p-3 shadow">
        <h4 class="mb-3">📋 My Orders</h4>
<table class="table table-hover align-middle mt-3">            <tr>
                <th>ID</th>
                <th>Service</th>
                <th>Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if(mysqli_num_rows($result) > 0){ ?>
                <?php while($row = mysqli_fetch_assoc($result)){ ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>
                        <img src="../uploads/<?php echo $row['image']; ?>" width="50">
                        <?php echo $row['title']; ?>
                    </td>
                    <td>Rs. <?php echo $row['price']; ?></td>
                    <td>
                    
                    <?php
$status = $row['status'];

if($status=="pending"){
    $class="bg-warning";
}
elseif($status=="accepted"){
    $class="bg-primary";
}
elseif($status=="in_progress"){
    $class="bg-info";
}
elseif($status=="completed"){
    $class="bg-success";
}
else{
    $class="bg-danger";
}
?>
<span class="badge <?php echo $class; ?>">
    <?php echo ucfirst($status); ?>
</span>
</td>
                    <td>
                        
            <!-- <a href="../sellers/chat_buyer.php?id=<?php echo $row['id']; ?>" 
            class="btn btn-sm btn-gold" 
           style="background: linear-gradient(90deg, #c2185b 0%, #ffd78a 100%); border: none; color: #2d1b26; font-weight: 700; border-radius: 10px; padding: 5px 12px;">
           💬 Chat
        </a> -->
        <a href="../chat.php?id=<?php echo $row['id']; ?>" class="btn btn-sm" style="background:linear-gradient(90deg, #c2185b 0%, #ffd78a 100%); color:#2d1b26; font-weight:700; border-radius:20px; padding:5px 12px;">💬 Chat</a>
    </td>
</tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="5" class="text-center">No orders found</td> <!-- 4 ki jagah 5 kiya -->
                </tr> 
            <?php } ?>
        </table>

    </div>
</div>
</div>
</body>
</html>