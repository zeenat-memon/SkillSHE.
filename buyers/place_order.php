
<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer'){
    header("Location: ../auth/login.php?redirect=buyers/place_order.php&service_id=".$_GET['service_id']);
    exit();
}

$buyer_id = $_SESSION['user_id'];
$service_id = $_GET['service_id'];

// Service detail nikal lo
$res = mysqli_query($conn, "SELECT * FROM services WHERE id='$service_id'");
$service = mysqli_fetch_assoc($res);

if(!$service){
    die("Service not found");
}

if(isset($_POST['confirm_order'])){

    $seller_id = $service['seller_id'];
    $price = $service['price'];

    $sql = "INSERT INTO orders
    (buyer_id, seller_id, service_id, price, total_price, status)
    VALUES
    ('$buyer_id', '$seller_id', '$service_id', '$price', '$price', 'pending')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
        alert('Order placed successfully!');
        window.location='my_orders.php';
        </script>";
    }else{
        echo mysqli_error($conn);
    }
}
// $buyer_id = $_SESSION['user_id'];
// $service_id = $_GET['service_id'];

// if(isset($_POST['confirm_order'])){

//     $seller_id = $service['seller_id'];
//     $price = $service['price'];

//     $sql = "INSERT INTO orders
//     (buyer_id, seller_id, service_id, price, total_price, status)
//     VALUES
//     ('$buyer_id', '$seller_id', '$service_id', '$price', '$price', 'pending')";

//     if(mysqli_query($conn, $sql)){
//         echo "<script>
//         alert('Order placed successfully!');
//         window.location='my_orders.php';
//         </script>";
//     }else{
//         echo mysqli_error($conn);
//     }
// }


// service detail nikal lo
$res = mysqli_query($conn, "SELECT * FROM services WHERE id='$service_id'");
$service = mysqli_fetch_assoc($res);
?>
<style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #f4f7fb;
  font-family: "Segoe UI", sans-serif;
}

.order-card {
  width: 350px;
  background: #fff;
  padding: 30px;
  border-radius: 18px;
  text-align: center;
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.success-icon {
  width: 70px;
  height: 70px;
  margin: 0 auto 20px;
  background: #22c55e;
  color: #fff;
  border-radius: 50%;
  font-size: 35px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.order-card h2 {
  color: #22c55e;
  margin-bottom: 20px;
}

.order-info {
  background: #f8fafc;
  padding: 15px;
  border-radius: 10px;
  margin-bottom: 20px;
}

.order-info p {
  margin: 10px 0;
  color: #444;
}

button {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 10px;
  background: #22c55e;
  color: white;
  font-size: 16px;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #16a34a;
}
</style>

<form method="POST">
<h2>Confirm Order: <?php echo $service['title']; ?></h2>
<p>Price: Rs <?php echo $service['price']; ?></p>
<button name="confirm_order" class="btn btn-success">Confirm Order</button>
</form>