<?php
session_start();
include("../config/db.php");

// Admin Check
// if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    // header("Location: ../auth/login.php");
    // exit();
// }

// Add Category
if (isset($_POST['add'])) {

    $name = mysqli_real_escape_string($conn, trim($_POST['category']));

    if (!empty($name)) {

        $check = mysqli_query($conn, "SELECT id FROM categories WHERE name='$name'");

        if (mysqli_num_rows($check) == 0) {

            mysqli_query($conn, "INSERT INTO categories(name) VALUES('$name')");
        }
    }

    header("Location: categories.php");
    exit();
}

// Delete Category
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    mysqli_query($conn, "DELETE FROM categories WHERE id=$id");

    header("Location: categories.php");
    exit();
}

// Fetch Categories
$result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
?>

<style>
body{
    background:#0f172a;
    font-family:Arial, sans-serif;
    color:white;
    margin:0;
    padding:0;
}

.container{
    max-width:900px;
    margin:40px auto;
    padding:20px;
}

h1{
    text-align:center;
    color:#38bdf8;
    margin-bottom:25px;
}

form{
    background:#1e293b;
    padding:20px;
    border-radius:12px;
    margin-bottom:25px;
}

select{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:none;
    border-radius:8px;
    background:#334155;
    color:white;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#2563eb;
    color:white;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#1d4ed8;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#1e293b;
    border-radius:12px;
    overflow:hidden;
}

th{
    background:#334155;
    color:#38bdf8;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid #334155;
}

tr:hover{
    background:#243447;
}

.delete-btn{
    color:#ef4444;
    text-decoration:none;
    font-weight:bold;
}

.delete-btn:hover{
    color:#f87171;
}
</style>

<div class="container">

    <h1>Manage Categories</h1>

    <form method="POST">

        <select name="category" required>
            <option value="">Select Category</option>
            <option value="web-development">Web Development</option>
            <option value="graphic-design">Graphic Design</option>
            <option value="she drive coach">She Drive Coach</option>
            <option value="minimart">Minimart</option>
            <option value="academy">Academy</option>
            <option value="lazeez">Lazeez</option>
            <option value="beauty zone">Beauty Zone</option>
            <option value="patient care">Patient Care</option>
        </select>

        <button type="submit" name="add">
            Add Category
        </button>

    </form>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Action</th>
        </tr>

        <?php if(mysqli_num_rows($result) > 0): ?>

            <?php while($cat = mysqli_fetch_assoc($result)): ?>

                <tr>

                    <td><?= $cat['id']; ?></td>

                    <td><?= htmlspecialchars($cat['name']); ?></td>

                    <td>
                        <a class="delete-btn"
                           href="categories.php?delete=<?= $cat['id']; ?>"
                           onclick="return confirm('Delete this category?')">
                           Delete
                        </a>
                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="3" style="text-align:center;">
                    No Categories Found
                </td>
            </tr>

        <?php endif; ?>

    </table>

</div>

<?php include("../includes/footer.php"); ?>