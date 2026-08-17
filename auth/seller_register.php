<?php include("../config/db.php"); ?>

<h2>Seller Register</h2>

<form method="POST">

    <input type="text" name="name" placeholder="Full Name" required><br><br>

    <input type="email" name="email" placeholder="Email" required><br><br>

    <input type="text" name="phone" placeholder="Phone"><br><br>

    <input type="text" name="shop_name" placeholder="Shop Name" required><br><br>

    <input type="password" name="password" placeholder="Password" required><br><br>

    <select name="role">
        <option value="buyer">Buyer</option>
        <option value="seller">Seller</option>
    </select><br><br>

    <button type="submit" name="submit">Register</button>

</form>

<?php

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $shop_name = $_POST['shop_name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (name, email, phone, shop_name, password, role)
            VALUES ('$name', '$email', '$phone', '$shop_name', '$password', '$role')";

    if(mysqli_query($conn, $sql)){
        echo "Registration Successful!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>