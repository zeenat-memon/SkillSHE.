<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../config/db.php");

// Login check
if(!isset($_SESSION['user_id'])) {
    die("Pehle login karo <a href='login.php'>Login</a>");
}

// Order ID check
if(!isset($_GET['id'])) {
    die("Order ID nahi mili");
}

$order_id = intval($_GET['id']);
$buyer_id = $_SESSION['user_id']; // buyer ka id session se

// 1. Message send karne ka code
if(isset($_POST['send_msg'])) {
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    if(!empty($msg)) {
        $sql = "INSERT INTO order_messages(order_id, sender_type, sender_id, message) 
                VALUES($order_id, 'buyer', $buyer_id, '$msg')";
        mysqli_query($conn, $sql);
        header("Location: chat_order.php?id=$order_id");
        exit();
    }
}

// 2. Messages fetch karne ka code
$msgs = mysqli_query($conn, "SELECT * FROM order_messages WHERE order_id=$order_id ORDER BY created_at ASC");

// 3. Order info
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT o.*, s.title FROM orders o 
LEFT JOIN services s ON o.service_id=s.id WHERE o.id=$order_id AND o.buyer_id=$buyer_id"));

if(!$order) {
    die("Ye order aapka nahi hai");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Order Chat</title>
</head>
<body>
<h2>Order #<?= $order_id ?> - <?= $order['title'] ?> Chat</h2>
<a href="my_orders.php">⬅ Back to Orders</a>
<hr>

<div style="border:1px solid #ccc; padding:10px; height:300px; overflow-y:scroll; margin-bottom:10px; background:#f9f9f9;">
<?php 
if(mysqli_num_rows($msgs) == 0) {
    echo "<p style='color:gray;'>Abhi tak koi message nahi</p>";
}
while($m = mysqli_fetch_assoc($msgs)) { 
    $bg = ($m['sender_type']=='buyer') ? '#d1f2eb' : '#f8d7da';
    $name = ($m['sender_type']=='buyer') ? 'Aap' : 'Admin';
    $align = ($m['sender_type']=='buyer') ? 'right' : 'left';
?>
    <div style="text-align:<?= $align ?>; margin:8px 0;">
        <div style="display:inline-block; background:<?= $bg ?>; padding:8px 12px; border-radius:10px; max-width:70%;">
            <b><?= $name ?>:</b> <?= htmlspecialchars($m['message']) ?><br>
            <small style="font-size:11px; color:#555;"><?= $m['created_at'] ?></small>
        </div>
    </div>
<?php } ?>
</div>

<form method="POST">
    <input type="text" name="message" placeholder="Message likho..." style="width:70%; padding:8px;" required>
    <button type="submit" name="send_msg" style="padding:8px 15px;">Send</button>
</form>
</body>
</html>