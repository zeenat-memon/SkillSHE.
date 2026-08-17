<?php
session_start();
include("../config/db.php");

// Admin check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header('Location: ../auth/login.php');
    exit;
}

// 1. DELETE KA CODE - sab se upar
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Pehle image delete karo folder se
    $imgQuery = "SELECT image FROM services WHERE id = $id";
    $imgResult = mysqli_query($conn, $imgQuery);
    $imgRow = mysqli_fetch_assoc($imgResult);
    if($imgRow && $imgRow['image'] != "" && file_exists("../uploads/".$imgRow['image'])) {
        unlink("../uploads/".$imgRow['image']);
    }
    
    // Ab database se delete karo
    $query = "DELETE FROM services WHERE id = $id";
    mysqli_query($conn, $query);
    
    // Wapis isi page pe bhej do
    header("Location: services.php");
    exit();
}

// 2. Services fetch karne wala code - sirf 1 baar
$query = "SELECT s.*, u.full_name AS seller_name
          FROM services s
          JOIN users u ON s.seller_id = u.id
          ORDER BY s.id DESC";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
<title>All Services - Admin</title>
<style>
body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
    color:white;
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
    padding:28px;
}

h2{
    text-align:center;
    color:#38bdf8;
    margin-bottom:20px;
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

/* Buttons */
.btn-danger{
    background:#ef4444;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
    border:none;
    display:inline-block;
}
.btn-danger:hover{
    background:#dc2626;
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
    <a href="services.php" class="active">💼 Services</a>
    <a href="orders.php">🛒 Orders</a>
    <a href="reviews.php">⭐ Reviews</a>
    <!-- <a href="sellers.php">👤 Sellers</a>   -->
    <a href="../auth/logout.php">🚪 Logout</a>

</div>

<!-- MAIN CONTENT -->
<div class="main-content">

<div class="card shadow-sm p-4 mb-4">
    <h2 class="mb-0">💼 All Services</h2>
</div>



<table border="1" width="100%" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Seller</th>
        <th>Price</th>
        <th>Image</th>
        <th>Category</th>
        <th>Action</th>
    </tr>

    <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['seller_name']; ?></td>
                 <td>Rs. <?php echo $row['price']; ?></td>
                <td style="text-align:center;">
                    <?php 
                    $img_path = "../uploads/".$row['image'];
                    if(!empty($row['image']) && file_exists($img_path)): ?>
                        <img src="<?php echo $img_path; ?>" 
                             width="80" 
                             style="border-radius:8px;object-fit:cover;height:80px;">
                    <?php else: ?>
                        <span style="color:#94a3b8;font-size:12px;">No Image</span>
                    <?php endif; ?>
                </td>
                <td><?php echo $row['category']; ?></td>
                <td>
                    <a href="services.php?delete=<?php echo $row['id']; ?>"
                       onclick="return confirm('Delete this service?');"
                       class="btn-danger">
                       Delete
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="7" style="text-align:center;padding:20px;color:#94a3b8;">No services found</td>
        </tr>
    <?php endif; ?>
</table>

</div> <!-- main-content close -->
</body>
</html>