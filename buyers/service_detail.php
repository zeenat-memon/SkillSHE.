<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<?php
session_start();
include("../config/db.php");
// include("../includes/header.php");
include("../includes/navbar.php");

if(!isset($_GET['id'])) {
    header("Location: buyer_services.php");
    exit();
}

$service_id = (int) $_GET['id'];

// Seller NULL hai to LEFT JOIN karo taake service phir bhi dikhe
$sql = "SELECT s.*, u.full_name, u.email FROM services s 
        LEFT JOIN users u ON s.seller_id = u.id 
        WHERE s.id = $service_id";

$res = mysqli_query($conn, $sql);

if(!$res || mysqli_num_rows($res) == 0) {
    die("Service not found!");
}

$service = mysqli_fetch_assoc($res);
?>
<style>
.custom-navbar{
    background:#ffffff !important;
}

.custom-navbar .nav-link{
    color:#333 !important;
}

.custom-navbar .nav-link:hover{
    color:#ff4f81 !important;
}

.custom-navbar .nav-link.active{
    color:#ff4f81 !important;
}
</style>
<section class="container" style="margin-top:30px;">
<div style="display:flex; gap:30px; flex-wrap:wrap;">
    
    <div style="flex:1; min-width:300px;">
        <img src="../uploads/<?php echo $service['image']; ?>" 
             style="width:100%; border-radius:10px;">
    </div>

    <div style="flex:2; min-width:300px;">
        <h1><?php echo $service['title']; ?></h1>
        <p style="color:#666;">Category: <?php echo $service['category']; ?></p>
        <h2 style="color:#28a745;">Rs <?php echo $service['price']; ?></h2>
        <h3>Description</h3>
        <p><?php echo nl2br($service['description']); ?></p>
        <hr>
        <h4>Seller: <?php echo $service['full_name'] ? $service['full_name'] : 'Not Assigned'; ?></h4>

<?php if(!empty($service['phone'])): ?>
<!-- <h5>Contact: 
    <a href="tel:<?php echo $service['phone']; ?>" class="btn btn-outline-success btn-sm">
        📞 <?php echo $service['phone']; ?>
    </a>
</h5> -->
<?php endif; ?>
        <!-- <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'buyer'): ?> -->
            
            <a href="place_order.php?service_id=<?php echo $service['id']; ?>" 
               style="background:#28a745; color:#fff; padding:12px 30px; text-decoration:none; border-radius:5px; display:inline-block; margin-top:15px;">
               Order Now
            </a>
        <?php else: ?>
             echo "Order karne ke liye <a href='../auth/signup.php'>Signup</a> karo ya <a href='../auth/login.php'>Login</a> karo";
        <?php endif; ?>
        
        <!-- <?php if(!empty($service['voice_file'])): ?>
<audio controls>
  <source src="../uploads/voices/<?php echo $service['voice_file']; ?>" type="audio/webm">
</audio>
<?php endif; ?> -->
    </div>
</div>
</section>

<?php include("../includes/footer.php"); ?>