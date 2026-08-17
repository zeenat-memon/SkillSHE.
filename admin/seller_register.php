<?php
include("../config/db.php");
// include("../includes/navbar.php");



if(isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $shop = $_POST['shop_name'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO sellers (name, email, phone, shop_name, password) 
            VALUES ('$name', '$email', '$phone', '$shop', '$pass')";
    
    
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Seller registered!'); window.location='sellers.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seller Register</title>
    <style>
        body {
    font-family: Arial; 
    background: #1e1e2f; 
    color: #fff; 
    display: flex; 
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    flex-direction: column; /* یہ لازمی ہے */
}

form {
    background: #2a2a40; 
    padding: 30px; 
    border-radius: 10px; 
    width: 300px;
}

input {
    width: 100%; 
    padding: 10px; 
    margin: 8px 0; 
    border: none; 
    border-radius: 5px;
}

button {
    width: 40%; 
    padding: 10px; 
    background: #4CAF50; 
    color: #fff; 
    border: none; 
    border-radius: 5px;
    margin-top: 10px;
}

button:hover {
    background: #45a049;
}

.home-link {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #ccc;
    text-decoration: none;
    font-size: 14px;
}

.home-link:hover {
    color: #fff;
    text-decoration: underline;
}
    </style>

</head>
<body>
    <form method="POST">
        <h2>Seller Registration</h2>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <input type="text" name="shop_name" placeholder="Shop Name" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>
</form>
<!-- <a href="/skillshe" class="home-link"> Back to Home</a>  -->
 <a href="../admin/dashboard.php" class="home-link">⬅ Back to Dashboard</a>
 <!-- <button  onclick="window.history.back()" class="back-btn">
  ⬅ Back
</button>
 -->
</body>
</html>

