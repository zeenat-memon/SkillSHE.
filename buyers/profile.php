<?php

include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer')
{
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

$buyer_id = $_SESSION['user_id'];

// Fetch user data
$query = "SELECT * FROM users WHERE id = $buyer_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Update profile
if(isset($_POST['update']))
{
    $name = cleanInput($_POST['name']);
    $email = cleanInput($_POST['email']);

    $update = "UPDATE users SET name='$name', email='$email' WHERE id=$buyer_id";

    if(mysqli_query($conn, $update))
    {
        $_SESSION['user_name'] = $name;
        $message = "Profile updated successfully!";
    }
    else
    {
        $message = "Failed to update profile!";
    }
}

?>

<section class="profile">

    <div class="container">

        <h1>Buyer Profile</h1>

        <?php if($message != ""): ?>
            <div class="alert">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="auth-form">

            <input type="text"
                   name="name"
                   value="<?php echo $user['name']; ?>"
                   required>

            <input type="email"
                   name="email"
                   value="<?php echo $user['email']; ?>"
                   required>

            <button type="submit"
                    name="update"
                    class="btn btn-primary">

                Update Profile

            </button>

        </form>

    </div>

</section>

<?php include("../includes/footer.php"); ?>