<?php

include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller')
{
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

if(isset($_POST['upload']))
{
    $title = cleanInput($_POST['title']);
    $description = cleanInput($_POST['description']);
    $price = cleanInput($_POST['price']);

    $seller_id = $_SESSION['user_id'];

    $image = $_FILES['image'];

    $imageName = uploadImage($image, "services");

    if($imageName != false)
    {
        $query = "INSERT INTO services (seller_id, title, description, price, image)
                  VALUES ('$seller_id', '$title', '$description', '$price', '$imageName')";

        if(mysqli_query($conn, $query))
        {
            $message = "Service uploaded successfully!";
        }
        else
        {
            $message = "Database error while uploading service!";
        }
    }
    else
    {
        $message = "Invalid image file!";
    }
}

?>

<section class="upload-service">

    <div class="container">

        <h1>Upload Service</h1>

        <?php if($message != ""): ?>
            <div class="alert">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="auth-form">

            <input type="text"
                   name="title"
                   placeholder="Service Title"
                   required>

            <textarea name="description"
                      placeholder="Service Description"
                      rows="5"
                      required></textarea>

            <input type="number"
                   name="price"
                   placeholder="Price"
                   required>

            <input type="file"
                   name="image"
                   required>

            <button type="submit"
                    name="upload"
                    class="btn btn-primary">

                Upload Service

            </button>

        </form>

    </div>

</section>

<?php include("../includes/footer.php"); ?>