
<?php
session_start();
include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");
function cleanInput($data)
{
    return htmlspecialchars(trim($data));
}
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller')
{
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

$user_id = $_SESSION['user_id'];

// Fetch user data
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Update profile

if(isset($_POST['update']))
{

    $name = cleanInput($_POST['name']);
    $email = cleanInput($_POST['email']);

    $update = "UPDATE users SET name='$name', email='$email' WHERE id=$user_id";

    if(mysqli_query($conn, $update))
    {
        // if($stmt->execute())
{
    $_SESSION['user_name'] = $name;
    header("Location: profile.php?updated=1");
    exit();
}
        $_SESSION['user_name'] = $name;
        $message = "Profile updated successfully!";
    }
    else
    {
        // $message = "Failed to update profile!";
        $message = "Failed to update profile! " . mysqli_error($conn);
    }
}

?>

<section class="profile">

    <div class="container">

        <h1>Seller Profile</h1>

        <?php if($message != ""): ?>
            <div class="alert">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="auth-form">

                   <input type="text"
       name="name"
       value="<?php echo $user['name'] ?? ''; ?>"
       required>

<input type="email"
       name="email"
       value="<?php echo $user['email'] ?? ''; ?>"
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