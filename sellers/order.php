<?php
session_start();
include("../config/db.php");
include("../includes/header.php");

$seller_id = (int) $_SESSION['user_id'];

$query = "
SELECT o.*, s.title
FROM orders o
JOIN services s ON o.service_id = s.id
WHERE s.seller_id = $seller_id
ORDER BY o.id DESC
";

$result = mysqli_query($conn, $query);
?>

<h2>Received Orders</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Service</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
<?php
if($row['status'] == 'pending'){
?>
<a href="update_order.php?id=<?php echo $row['id']; ?>&status=accepted">Accept</a>
<a href="update_order.php?id=<?php echo $row['id']; ?>&status=rejected">Reject</a>

<?php
}
elseif($row['status'] == 'accepted'){
?>
<a href="update_order.php?id=<?php echo $row['id']; ?>&status=in_progress">Start Work</a>

<?php
}
elseif($row['status'] == 'in_progress'){
?>
<a href="update_order.php?id=<?php echo $row['id']; ?>&status=delivered">Deliver Work</a>

<?php
}
elseif($row['status'] == 'delivered'){
    echo "<span style='color:orange;'>Waiting for Buyer Approval</span>";
}
elseif($row['status'] == 'completed'){
    echo "<span style='color:green;'>Completed ✅</span>";
}
elseif($row['status'] == 'rejected'){
    echo "<span style='color:red;'>Rejected ❌</span>";
}
?>

    </td>
</tr>

<?php } ?>

</table>

<div class="container mt-3">
    <button class="btn btn-dark" onclick="history.back()">
        ← Back
    </button>
</div>