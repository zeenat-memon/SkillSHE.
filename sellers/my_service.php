<?php

include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller')
{
    header("Location: ../auth/login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

$query = "SELECT * FROM services WHERE seller_id = $seller_id ORDER BY id DESC";
$result = mysqli_query($conn, $query);

?>

<section class="my-services">

    <div class="container">

        <h1>My Services</h1>

        <div class="services-grid">

            <?php if(mysqli_num_rows($result) > 0): ?>

                <?php while($service = mysqli_fetch_assoc($result)): ?>

                    <div class="service-card">

                        <img src="../uploads/services/<?php echo $service['image']; ?>" alt="Service">

                        <h3><?php echo $service['title']; ?></h3>

                        <p><?php echo substr($service['description'], 0, 100); ?>...</p>

                        <h4>Rs. <?php echo $service['price']; ?></h4>

                        <div class="actions">

                            <a href="edit-service.php?id=<?php echo $service['id']; ?>" class="btn">
                                Edit
                            </a>

                            <a href="delete-service.php?id=<?php echo $service['id']; ?>" class="btn btn-danger"
                               onclick="return confirm('Are you sure?');">
                                Delete
                            </a>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p>No services found.</p>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php include("../includes/footer.php"); ?>