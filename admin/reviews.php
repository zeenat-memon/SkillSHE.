<?php
session_start();
include("../config/db.php");

// Admin check - comment hata ke on kar diya
// if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    // header("Location: ../auth/login.php");
    // exit();
// }

// Delete review
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $delete = "DELETE FROM reviews WHERE id=$id";
    mysqli_query($conn, $delete);
    header("Location: reviews.php");
    exit();
}

// Fetch reviews with user + service info
$query = "SELECT r.*, u.full_name AS user_name, s.title AS service_title
          FROM reviews r
          JOIN users u ON r.user_id = u.id
          JOIN services s ON r.service_id = s.id
          ORDER BY r.id DESC";

$result = mysqli_query($conn, $query);

if(!$result){
    die(mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Reviews - Admin</title>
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

/* Container */
.container{
    max-width:1100px;
    margin:0 auto;
}

/* Heading */
/* h1, h2{
    text-align:center;
    color:#38bdf8;
    margin-bottom:20px;
} */
h1{
    color:#38bdf8;
}
h1{
    color:#38bdf8;
    text-align:center;
    margin-bottom:25px;
    font-weight:bold;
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

/* Rating stars look */
.rating{
    color:#fbbf24;
    font-weight:bold;
}

/* Comment box style */
.comment{
    color:#000;
    font-style:italic;
}

/* Action delete link */
.btn-delete{
    background:#ef4444;
    color:white;
    padding:7px 14px;
    border-radius:6px;
    text-decoration:none;
    font-size:13px;
    display:inline-block;
}

.btn-delete:hover{
    background:#dc2626;
    color:white;
}
/* No data message */
.no-data{
    text-align:center;
    padding:30px;
    background:#1e293b;
    margin-top:20px;
    border-radius:12px;
    color:#94a3b8;
    font-size:16px;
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
    <a href="reviews.php" class="active">⭐ Reviews</a>
    <!-- <a href="sellers.php">👤 Sellers</a> -->
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

<section class="admin-reviews">
    <div class="container">
        <h1>⭐ Manage Reviews</h1>

        <table border="1" width="100%" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Service</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Action</th>
            </tr>

            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($review = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $review['id']; ?></td>
                        <td><?php echo $review['user_name']; ?></td>
                        <td><?php echo $review['service_title']; ?></td>
                        <td><span class="rating"><?php echo $review['rating']; ?>/5 ⭐</span></td>
                        <td><span class="comment"><?php echo $review['comment']; ?></span></td>
                        <td>
                            <a href="reviews.php?delete=<?php echo $review['id']; ?>"
                               onclick="return confirm('Delete this review?');"
                               class="btn-delete">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="no-data">No reviews found</td>
                </tr>
            <?php endif; ?>
        </table>

    </div>
</section>

</div> <!-- main-content close -->

<!-- <?php include("../includes/footer.php"); ?> -->
</body>
</html>