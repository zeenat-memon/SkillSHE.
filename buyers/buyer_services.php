<?php

session_start();
include("../config/db.php");
// include("../includes/header.php");
include("../includes/navbar.php");
?>
<style>

body{
    background:#f5f7fb;
}

.service-card{
    border-radius:15px;
    overflow:hidden;
    transition:.3s;
}

.service-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 30px rgba(0,0,0,.15);
}

.service-img{
    height:220px;
    width:100%;
    object-fit:cover;
}

.card-title{
    font-weight:600;
}


</style>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <section class="container py-5">

<h2 class="text-center fw-bold mb-5">
    Browse Services
</h2>

<div class="row">

<?php
$sql = "SELECT s.*, u.full_name
        FROM services s
        JOIN users u ON s.seller_id=u.id
        ORDER BY s.id DESC";

$res = mysqli_query($conn,$sql);

if(mysqli_num_rows($res)>0){

while($row=mysqli_fetch_assoc($res)){
?>

<div class="col-lg-4 col-md-6 mb-4">

    <div class="card h-100 shadow-sm border-0 service-card">

        <img src="../uploads/<?php echo $row['image']; ?>"
             class="card-img-top service-img">

        <div class="card-body">

            <span class="badge bg-primary mb-2">
                <?php echo $row['category']; ?>
            </span>

            <h5 class="fw-bold">
                <?php echo $row['title']; ?>
            </h5>

            <p class="text-muted mb-2">
                By <strong><?php echo $row['full_name']; ?></strong>
            </p>

            <h4 class="text-success">
                Rs <?php echo $row['price']; ?>
            </h4>

        </div>

        <div class="card-footer bg-white border-0">

            <a href="service_detail.php?id=<?php echo $row['id']; ?>"
               class="btn btn-primary w-100">
               View Details
            </a>

        </div>

    </div>

</div>

<?php
}
}else{
echo "<h4 class='text-center'>No Services Available.</h4>";
}
?>

</div>

</section>


<?php include("../includes/footer.php"); ?>