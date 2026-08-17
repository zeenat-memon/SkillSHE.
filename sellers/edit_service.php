<style>
/* Edit Service Form Styling */
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: #f5f7fa;
    margin: 0;
    padding: 0;
}

/* Top Navbar */
nav {
    background: #fff;
    padding: 12px 40px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
nav a {
    text-decoration: none;
    color: #333;
    margin: 0 12px;
    font-weight: 500;
}
nav a:hover {
    color: #e91e63;
}

/* Main Form Container */
form {
    max-width: 600px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    color: #e91e63;
    margin-bottom: 25px;
}

/* Input Fields */
form input[type="text"],
form input[type="number"],
form textarea {
    width: 100%;
    padding: 12px;
    margin: 10px 0 20px 0;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
    box-sizing: border-box;
}
form textarea {
    resize: vertical;
    min-height: 120px;
}

/* Labels */
form label {
    font-weight: 600;
    color: #444;
    display: block;
    margin-top: 10px;
}

/* Current Image */
form img {
    border-radius: 8px;
    margin: 10px 0;
    border: 2px solid #eee;
}

/* File Upload */
form input[type="file"] {
    margin: 10px 0 20px 0;
}

/* Price Styling */
form input[type="number"] {
    font-weight: bold;
    font-size: 18px;
    color: #e91e63;
}

/* Update Button */
form button[type="submit"],
form input[type="submit"] {
    width: 100%;
    padding: 14px;
    background: #e91e63;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}
form button[type="submit"]:hover {
    background: #c2185b;
    transform: translateY(-2px);
}

/* Footer */
footer {
    text-align: center;
    padding: 20px;
    margin-top: 50px;
    background: #333;
    color: #fff;
    font-size: 14px;
}
footer a {
    color: #ff80ab;
    text-decoration: none;
}
</style>
<?php
include("../config/db.php");
include("../includes/header.php");
// include("../includes/navbar.php");
include("../includes/function.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller')
{
    header("Location: ../auth/login.php");
    exit();
}

if(!isset($_GET['id']))
{
    header("Location: my-services.php");
    exit();
}

$id = intval($_GET['id']);
$seller_id = $_SESSION['user_id'];

// Fetch service
$query = "SELECT * FROM services WHERE id = $id AND seller_id = $seller_id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0)
{
    echo "<h2>Service not found</h2>";
    include("../includes/footer.php");
    exit();
}

$service = mysqli_fetch_assoc($result);

$message = "";

// Update service
if(isset($_POST['update']))
{
    $title = cleanInput($_POST['title']);
    $description = cleanInput($_POST['description']);
    $price = cleanInput($_POST['price']);

    // If new image uploaded
    if(!empty($_FILES['image']['name']))
    {
        $imageName = uploadImage($_FILES['image'], "services");

        if($imageName)
        {
            $update = "UPDATE services 
                       SET title='$title', description='$description', price='$price', image='$imageName'
                       WHERE id=$id AND seller_id=$seller_id";
        }
    }
    else
    {
        $update = "UPDATE services 
                   SET title='$title', description='$description', price='$price'
                   WHERE id=$id AND seller_id=$seller_id";
    }

    if(mysqli_query($conn, $update))
    {
        $message = "Service updated successfully!";
    }
    else
    {
        $message = "Update failed!";
    }
}

?>

<section class="edit-service">

    <div class="container">

        <h1>Edit Service</h1>

        <?php if($message != ""): ?>
            <div class="alert">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="auth-form">

            <input type="text"
                   name="title"
                   value="<?php echo $service['title']; ?>"
                   required>

            <textarea name="description"
                      rows="5"
                      required><?php echo $service['description']; ?></textarea>

            <input type="number"
                   name="price"
                   value="<?php echo $service['price']; ?>"
                   required>

            <p>Current Image:</p>
            <img src="../uploads/<?php echo $service['image']; ?>" width="120">

            <input type="file" name="image">

            <button type="submit"
                    name="update"
                    class="btn btn-primary">

                Update Service

            </button>

        </form>

    </div>

</section>

<?php include("../includes/footer.php"); ?>