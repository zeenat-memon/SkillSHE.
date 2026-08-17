<?php

include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'seller')
{
    header("Location: ../auth/login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

// Fetch messages for seller
$query = "SELECT * FROM messages 
          WHERE receiver_id = $seller_id 
          ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<section class="messages">

    <div class="container">

        <h1>Messages</h1>

        <table border="1" width="100%" cellpadding="10">

            <tr>
                <th>ID</th>
                <th>Sender ID</th>
                <th>Message</th>
                <th>Date</th>
            </tr>

            <?php if(mysqli_num_rows($result) > 0): ?>

                <?php while($msg = mysqli_fetch_assoc($result)): ?>

                    <tr>

                        <td><?php echo $msg['id']; ?></td>

                        <td><?php echo $msg['sender_id']; ?></td>

                        <td><?php echo $msg['message']; ?></td>

                        <td><?php echo $msg['created_at']; ?></td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4">No messages found</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</section>

<?php include("../includes/footer.php"); ?>