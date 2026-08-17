    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<?php

include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

// 🔐 Security check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer'){
    // header("Location: ../auth/login.php");
    // exit();
}

$buyer_id = (int) $_SESSION['user_id'];


// 📦 Total Orders
$orderQuery = "SELECT COUNT(*) AS total FROM orders WHERE buyer_id = $buyer_id";
$orderResult = mysqli_query($conn, $orderQuery);

if(!$orderResult){
    die("Orders Query Error: " . mysqli_error($conn));
}

$orderData = mysqli_fetch_assoc($orderResult);


// ❤️ Wishlist Items
$wishQuery = "SELECT COUNT(*) AS total FROM wishlist WHERE user_id = $buyer_id";
$wishResult = mysqli_query($conn, $wishQuery);

if(!$wishResult){
    die("Wishlist Query Error: " . mysqli_error($conn));
}

$wishData = mysqli_fetch_assoc($wishResult);


// 🧾 Recent Orders (optional list)
$query = "
    SELECT o.*, s.title 
    FROM orders o
    JOIN services s ON o.service_id = s.id
    WHERE o.buyer_id = $buyer_id
    ORDER BY o.id DESC
";

$result = mysqli_query($conn, $query);

if(!$result){
    die("Orders List Error: " . mysqli_error($conn));
}

?>

<!-- DASHBOARD UI -->
<section class="dashboard">
    <div class="container">

        <h1>Buyer Dashboard</h1>

        <div class="dashboard-cards">

            <div class="card">
                <h3>Total Orders</h3>
                <p><?php echo $orderData['total'] ?? 0; ?></p>
            </div>

            <div class="card">
                <h3>Wishlist Items</h3>
                <p><?php echo $wishData['total'] ?? 0; ?></p>
            </div>

        </div>

    </div>
</section>

<?php include("../includes/footer.php"); ?>