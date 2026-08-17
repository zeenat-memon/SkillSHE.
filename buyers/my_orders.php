    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<?php
session_start();
include("../config/db.php");
include("../includes/header.php");
// include("../includes/navbar.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    // header("Location: ../auth/login.php");
    // exit();
}

$buyer_id = $_SESSION['user_id'];

// Buyer ke saare orders nikal lo + service ka naam bhi 
// $sql = "SELECT o.*, s.title, s.image FROM orders o 
//         JOIN services s ON o.service_id = s.id 
//         WHERE o.buyer_id = $buyer_id 
//         ORDER BY o.id DESC";

$status = "";

if(isset($_GET['status'])){
    $status = mysqli_real_escape_string($conn, $_GET['status']);
}

$sql = "SELECT o.*, s.title, s.image, s.price
        FROM orders o
        JOIN services s ON o.service_id = s.id
        WHERE o.buyer_id = $buyer_id";

if($status != ""){
    $sql .= " AND o.status='$status'";
}

$sql .= " ORDER BY o.id DESC";

$res = mysqli_query($conn,$sql);
?>

<section class="container" style="margin-top:30px;">
<h2>My Orders</h2>

<div style="margin:20px 0;">


<a href="my_orders.php?status=pending" class="btn btn-warning btn-sm">
Pending
</a>

<a href="my_orders.php?status=in_progress" class="btn btn-info btn-sm">
In Progress
</a>


<a href="my_orders.php?status=completed" class="btn btn-secondary btn-sm">
Completed
</a>


</div>

<?php if(mysqli_num_rows($res) == 0): ?>
    <p>Aap ne abhi tak koi order nahi kiya. <a href="buyer_services.php">Services dekho</a></p>
<?php else: ?>
    <table style="width:100%; border-collapse:collapse; margin-top:20px;">
        <tr style="background:#28a745; color:#fff;">
            <th style="padding:10px; border:1px solid #ddd;">Image</th>
            <th style="padding:10px; border:1px solid #ddd;">Service</th>
            <th style="padding:10px; border:1px solid #ddd;">Price</th>
            <th style="padding:10px; border:1px solid #ddd;">Status</th>
            <th style="padding:10px; border:1px solid #ddd;">Chat</th> 
</tr>
         
        
        <?php while($order = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td style="padding:10px; border:1px solid #ddd;">
                <img src="../uploads/<?php echo $order['image']; ?>" width="60">
            </td>
            <td style="padding:10px; border:1px solid #ddd;"><?php echo $order['title']; ?></td>
            <td style="padding:10px; border:1px solid #ddd;">Rs <?php echo $order['price']; ?></td>

<td style="padding:10px; border:1px solid #ddd;">

<?php
if($order['status']=="pending"){ 
    echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($order['status']=="accepted"){
    echo "<span class='badge bg-primary'>Accepted</span>";
}
elseif($order['status']=="in_progress"){
    echo "<span class='badge bg-info'>In Progress</span>";
}
elseif($order['status']=="delivered"){
?>

<span class="badge bg-success">Delivered</span>

<br><br>

<a href="buyer_update_order.php?id=<?php echo $order['id']; ?>&status=completed"
   class="btn btn-success btn-sm">
   Accept Delivery
</a>

<a href="../chat.php?id=<?php echo $order['id']; ?>"
   class="btn btn-danger btn-sm">
   Need Revision
</a>

<?php
}
elseif($order['status']=="completed"){
    echo "<span class='badge bg-success'>Completed ✔</span>";
}
elseif($order['status']=="rejected"){
    echo "<span class='badge bg-danger'>Rejected ✖</span>";
}
?>
</td>

<td style="padding:10px; border:1px solid #ddd; text-align:center;">
        <a href="../chat.php?id=<?php echo $order['id']; ?>" 
           style="background:#007bff; color:#fff; padding:6px 12px; border-radius:5px; text-decoration:none;">
           💬 Chat
        </a>
</td>
        </tr>
        <?php endwhile; ?>
    </table>
                <a href="../auth/logout.php"><i class="fa fa-sign-out"></i> Logout</a>

<?php endif; ?>
</section>

<?php include("../includes/footer.php"); ?>