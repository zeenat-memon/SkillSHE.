
<link rel="stylesheet" href="../css/wishlist.css">
<?php

session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer'){
    // header("Location: auth/login.php");
    // exit();
}
if(!isset($_GET['service_id'])){
    die("Service ID Missing");
}

$service_id = intval($_GET['service_id']);
$user_id = $_SESSION['user_id'];
$service_id = intval($_GET['service_id']);

// check already exists
$check = mysqli_query($conn, "SELECT * FROM wishlist
WHERE user_id=$user_id AND service_id=$service_id");

if(mysqli_num_rows($check) == 0){

    mysqli_query($conn, "INSERT INTO wishlist (user_id, service_id)
    VALUES ($user_id, $service_id)");
}
// echo "<h2>My Wishlist</h2>";

// $query = "SELECT s.*
//           FROM wishlist w
//           JOIN services s ON w.service_id = s.id
//           WHERE w.user_id = $user_id";

// $result = mysqli_query($conn, $query);

// while($row = mysqli_fetch_assoc($result)){
//     echo "<p>";
//     echo $row['title'] . " - Rs. " . $row['price'];
//     echo "</p>";
// }
echo "<h2>My Wishlist</h2>";

$query = "SELECT s.*
          FROM wishlist w
          JOIN services s ON w.service_id = s.id
          WHERE w.user_id = $user_id";

$result = mysqli_query($conn, $query);

echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>Title</th>
        <th>Price</th>
        <th>Category</th>
      </tr>";

while($row = mysqli_fetch_assoc($result)){

    echo "<tr>";
    echo "<td>".$row['title']."</td>";
    echo "<td>Rs. ".$row['price']."</td>";
    echo "<td>".$row['category']."</td>";
    echo "</tr>";
}

echo "</table>";

// header("Location: buyer/dashboard.php");
// exit();
?>