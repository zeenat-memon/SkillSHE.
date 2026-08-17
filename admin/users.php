<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->

<?php
session_start();
include("../config/db.php");

// Login check add kar lo admin ke liye
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header('Location: ../auth/login.php');
    exit;
}

/* =========================
   DELETE USER
========================= */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($_SESSION['user_id'] == $id) {
        die("You cannot delete your own account.");
    }
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: users.php");
    exit();
}

/* =========================
   BLOCK / UNBLOCK USER
========================= */
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $get = mysqli_query($conn, "SELECT status FROM users WHERE id=$id");
    $row = mysqli_fetch_assoc($get);
    $newStatus = ($row['status'] == 'active') ? 'blocked' : 'active';
    mysqli_query($conn, "UPDATE users SET status='$newStatus' WHERE id=$id");
    header("Location: users.php");
    exit();
}

/* =========================
   ROLE CHANGE
========================= */
if (isset($_GET['role']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $role = $_GET['role'];
    mysqli_query($conn, "UPDATE users SET role='$role' WHERE id=$id");
    header("Location: users.php");
    exit();
}

/* =========================
   SEARCH USERS
========================= */
$search = $_GET['search'] ?? '';
if ($search != '') {
    $query = "SELECT * FROM users 
              WHERE full_name LIKE '%$search%' 
              OR email LIKE '%$search%' 
              ORDER BY id DESC";
} else {
    $query = "SELECT * FROM users ORDER BY id DESC";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f4f6f9;
    font-family:'Poppins',sans-serif;
    color:white;
    margin:0;
    padding:0;
}

/* SIDEBAR CSS ADD KIYA */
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
    color:#ffd78a; 
    margin-bottom:40px; 
    font-weight:700;
    text-align:center;
}
.sidebar a{
    display:block; 
    color:#fff; 
    padding:12px 15px; 
    margin:8px 0; 
    border-radius:10px; 
    text-decoration:none; 
    transition:0.3s;
}

.sidebar a:hover,
.sidebar a.active{
    background:#1f2937;
    border-left:4px solid #3b82f6;
}    

/* MAIN CONTENT - sidebar ke liye margin diya */
.main-content{
    margin-left:270px; 
    padding:30px;
}

/* Container */
.container{
    max-width:1100px;
    margin:0 auto;
    padding:20px;
}

/* Heading */
h2{
    text-align:center;
    color:#38bdf8;
    margin-bottom:20px;
}

/* Search box */
input[type="text"]{
    width:100%;
    padding:12px;
    margin-bottom:20px;
    border:none;
    border-radius:8px;
    background:#ffff6;
    color:white;
    outline:none;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
    background:#1e293b;
    border-radius:12px;
    overflow:hidden;
}

/* Header */
table th{
    background:#334155;
    color:#38bdf8;
    padding:14px;
    text-align:left;
}

/* Rows */
table td{
    padding:12px;
    border-bottom:1px solid #334155;
}

/* Hover */
table tr:hover{
    background:#243447;
}

/* Badges */
.badge{
    padding:5px 10px;
    border-radius:6px;
    font-size:12px;
}

/* Active */
.bg-success{
    background:#16a34a;
    color:white;
    
}

/* Blocked */
.bg-danger{
    background:#ef4444;
    color:white;
}

/* Info (role) */
.bg-info{
    background:#3b82f6;
    color:white;
}

/* Buttons */
.btn{
    padding:6px 10px;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
    margin:2px;
    display:inline-block;
margin-right:5px; 
}

/* Delete */
.btn-danger{
    background:#ef4444;
    color:white;
}
.btn-danger:hover{
    background:#dc2626;
}

/* Warning */
.btn-warning{
    background:#f59e0b;
    color:black;
}
.btn-warning:hover{
    background:#d97706;
}

/* Secondary */
.btn-secondary{
    background:#64748b;
    color:white;
}
.btn-secondary:hover{
    background:#475569;
}

/* Empty row */
.text-center{
    text-align:center;
    padding:20px;
    color:#94a3b8;
}

/* Footer */
footer{
    margin-top:40px;
    text-align:center;
    font-size:14px;
    color:#94a3b8;
    padding:20px;
    border-top:1px solid #334155;
}
</style>
</head>
<body>

<!-- SIDEBAR YAHAN LAGA DIYA -->
<div class="sidebar">
    <h3>SkillHer Admin</h3>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="../index.php">🏡 Home</a>
        <!-- <a href="../index.php"><i class="fa fa-home"></i> Home</a> -->
    <a href="users.php" class="active">👥 Users</a>
    <a href="services.php">💼 Services</a>
    <a href="orders.php">🛒 Orders</a>
    <a href="reviews.php">⭐ Reviews</a>
    <!-- <a href="sellers.php">👤 Sellers</a> -->
    <a href="../auth/logout.php">🚪 Logout</a>

</div>

<!-- MAIN CONTENT WRAPPER -->
<div class="main-content">
         <div class="card shadow-sm p-4 mb-4">
    <h2 class="mb-0">👥 Manage Users</h2>
</div>


        <!-- SEARCH -->
         <div class="card shadow-sm p-3 mb-4">
<form method="GET" class="row g-2">

<div class="col-md-10">
<input
type="text"
name="search"
class="form-control"
placeholder="Search users...">
</div>

<div class="col-md-2">
<button class="btn btn-primary w-100">
Search
</button>
</div>

</form>
</div>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($user = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $user['id']; ?></td>
                        <td><?= $user['full_name']; ?></td>
                        <td><?= $user['email']; ?></td>
                        <td>
                            <span class="badge bg-info">
                                <?= $user['role']; ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?= ($user['status'] == 'active') ? 'bg-success' : 'bg-danger'; ?>">
                                <?= $user['status'] ?? 'active'; ?>
                            </span>
                        </td>
                        <td>
                            <!-- DELETE -->
                            <a href="users.php?delete=<?= $user['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this user?');">
                                Delete
                            </a>
                            <!-- BLOCK / UNBLOCK -->
                            <a href="users.php?toggle=<?= $user['id']; ?>"
                               class="btn btn-warning btn-sm">
                                Block/Unblock
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No users found</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <!-- <?php include("../includes/footer.php"); ?> -->
</div>

</body>
</html>