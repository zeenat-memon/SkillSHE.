<?php
session_start();
include("../config/db.php");

// 🔐 Sirf admin access
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){ 
    header('Location: auth/login.php'); 
    exit; 
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Order details nikalo
$query = "SELECT o.*,
       o.seller_id,
       s.title AS service_title,
       b.full_name AS buyer_name,
       se.full_name AS seller_name
FROM orders o
LEFT JOIN services s ON o.service_id = s.id
LEFT JOIN users b ON o.buyer_id = b.id
LEFT JOIN users se ON o.seller_id = se.id
WHERE o.id = $order_id";
$result = mysqli_query($conn, $query);

if(!$result){
    die("Query Error: " . mysqli_error($conn));
}

$order = mysqli_fetch_assoc($result);

// Chat fetch
$chat_query = "SELECT * FROM order_messages WHERE order_id=$order_id ORDER BY created_at ASC";
$chats = mysqli_query($conn, $chat_query);
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin - Chat View Order #<?php echo $order_id; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f6fb;font-family:'Poppins',sans-serif;}
.chat-wrapper{max-width:950px;margin:40px auto;background:#fff;border-radius:18px;padding:30px; box-shadow:0 10px 25px rgba(0,0,0,.08);}
.chat-box{height:500px;overflow-y:auto; padding:20px; background:#f8f9fc;border:1px solid #dee2e6;border-radius:15px;display:flex;flex-direction:column;gap:15px;}
.bubble{padding:12px 16px; border-radius:18px; max-width:70%; word-wrap:break-word; font-size:15px;}
.bubble.buyer{background:#0d6efd;color:#fff;align-self:flex-start;border-radius:18px 18px 18px 5px;}
.bubble.seller{background:#198754;color:#fff;align-self:flex-end;border-radius:18px 18px 5px 18px;}
.bubble{
    padding:12px 18px;
    max-width:70%;
    border-radius:18px;
    box-shadow:0 4px 10px rgba(0,0,0,.08);
}
.time{
    font-size:11px;
    color:#e9ecef;
    display:block;
    margin-top:6px;
}
.admin-badge{
    background:#ffc107;
    color:#000;
    padding:3px 8px;
    border-radius:5px;
    font-size:10px;
    font-weight:bold;
}
</style>
</head>
<body>
<div class="chat-wrapper">
    <!-- <h4>💬 Admin View - Order #<?php echo $order_id; ?></h4>
    <p style="color:#ffd78a;">
        Service: <?php echo $order['service_title']; ?><br>
        Buyer: <?php echo $order['buyer_name']; ?> | Seller: <?php echo $order['seller_name']; ?>
    </p> -->
    <h3 class="text-primary fw-bold mb-3">
    💬 Admin Chat Viewer
</h3>

<div class="alert alert-info">
    <!-- <strong>
<?php echo $sender_name; ?>

<?php if($isSellerMsg){ ?>
    <span class="badge bg-success ms-2">Seller</span>
<?php } else { ?>
    <span class="badge bg-primary ms-2">Buyer</span>
<?php } ?>

<span class="admin-badge">VIEW ONLY</span>
</strong> -->
    Service:
    
     <?php echo $order['service_title'] ?? 'N/A'; ?>

    Buyer:
    <?php echo $order['buyer_name'] ?? 'N/A'; ?>

    &nbsp; | &nbsp;

    Seller:
<?php echo $order['seller_name'] ?? 'N/A'; ?>        
</div>
    <a href="orders.php" class="btn btn-dark mb-3">
    ← Back to Orders
</a>
    <div class="chat-box" id="chatBox">
        <?php while($row = mysqli_fetch_assoc($chats)): 
            $isSellerMsg = ($row['sender_type'] == 'seller');
            // $sender_name = $isSellerMsg ? $order['seller_name'] : $order['buyer_name'];  
            $sender_name = $isSellerMsg
    ? ($order['seller_name'] ?? 'Seller')
    : ($order['buyer_name'] ?? 'Buyer');
        ?>
            <div class="bubble <?php echo $isSellerMsg ? 'seller' : 'buyer'; ?>">
                <strong><?php echo $sender_name; ?> <?php if($isSellerMsg){ ?>
        <span class="badge bg-success ms-2">Seller</span>
    <?php } else { ?>
        <span class="badge bg-primary ms-2">Buyer</span>
    <?php } ?></strong> <span class="admin-badge">VIEW ONLY</span><br>
                <?php echo htmlspecialchars($row['message']); ?>
                <span class="time"><?php echo date('d M, h:i A', strtotime($row['created_at'])); ?></span>
            </div>
        <?php endwhile; ?>
    </div>
    <p style="color:#aaa; text-align:center; margin-top:10px;"></p>
</div>
<script>
document.getElementById('chatBox').scrollTop = document.getElementById('chatBox').scrollHeight;
</script>
</body>
</html>