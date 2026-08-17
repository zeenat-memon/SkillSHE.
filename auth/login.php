<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    /* Login Card CSS - Error free */
.auth-section {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f7fa;
    padding: 20px;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

.auth-section .container {
    width: 100%;
    max-width: 400px;
    background: #fff;
    padding: 35px 30px;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    border: 1px solid #e0e0e0;
}

.auth-section h1 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 28px;
    color: #333;
    font-weight: 600;
}

.auth-section .alert {
    background: #ffe0e0;
    color: #d32f2f;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-size: 14px;
    text-align: center;
    border-left: 3px solid #d32f2f;
}

.auth-form input[type="email"],
.auth-form input[type="password"] {
    width: 100%;
    padding: 14px 15px;
    margin-bottom: 18px;
    border: 1.5px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
    outline: none;
    transition: 0.3s;
    box-sizing: border-box;
}

.auth-form input:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 0 3px rgba(74,144,226,0.1);
}

.btn {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}

.btn-primary {
    background: #4a90e2;
    color: #fff;
}

.btn-primary:hover {
    background: #357abd;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #e0e0e0;
    color: #555;
}

.btn-secondary:hover {
    background: #d0d0d0;
}

.btn-success {
    background: #28a745;
    color: #fff;
    display: inline-block;
    text-decoration: none;
    width: auto;
    padding: 12px 25px;
}

.btn-success:hover {
    background: #218838;
}

.auth-section p {
    color: #666;
    font-size: 14px;
    margin-bottom: 10px;
}

/* Mobile responsive */
@media (max-width: 480px) {
    .auth-section .container {
        padding: 25px 20px;
    }
    .auth-section h1 {
        font-size: 24px;
    }
}
.password-box{
    position:relative;
     margin-bottom: 18px;

}

.password-box{
    position: relative;
    margin-bottom: 18px;
}

.password-box input{
    width:100%;
    padding-right:45px;
}

.password-box i{
    position:absolute;
    right:15px;
    top:45%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#666;
    font-size:20px;
}

</style>
<?php
session_start();
include("../config/db.php");
include("../includes/function.php");
// include("../includes/navbar.php");

$message = "";

if(isset($_POST['login']))
{
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password']))
        {
    
        
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['full_name'];
$_SESSION['name'] = $user['full_name'];
$_SESSION['role'] = $user['role'];
            

// === YE WALA BLOCK ADD KARO ===
    // if(isset($_GET['redirect']) && isset($_GET['service_id'])){
    //     $redirect = $_GET['redirect'];
    //     $service_id = $_GET['service_id'];
    //     header("Location: ".$redirect."?service_id=".$service_id);
    //     exit();
    // }

            // redirect based on role
            if($user['role'] == 'admin')
{
    header("Location: ../admin/dashboard.php");
    exit();
}
elseif($user['role'] == 'seller')
{
    header("Location: ../sellers/dashboard.php");
    exit();
}
elseif($user['role'] == 'buyer')
{
    header("Location: ../buyers/buyer_dashboard.php");
    exit();
}
else
{
    header("Location: ../index.php");
    exit();
}
            
        }
        else
        {
            $message = "Invalid password!";
        }
    }
    else
    {
        $message = "User not found!";
    }
}

?>


<section class="auth-section">

    <div class="container">

        <h1>Login</h1>

        <?php if($message != ""): ?>
            <div class="alert">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="auth-form">

            <input type="email"
                   name="email"
                   placeholder="Email Address"
                   required>

            
<div class="password-box">
    <input type="password"
           id="password"
           name="password"
           placeholder="Password"
           required>

    <i class="bi bi-eye-slash" id="togglePassword"></i>
</div>
            <button type="submit"
                    name="login"
                    class="btn btn-primary">

                Login

            </button>
<button onclick="history.back()" class="btn btn-secondary">
    ⬅ Back
</button>
        </form>

        <div style="text-align:center; margin-top:15px;">
    <p>Don't have an account?</p>
    <a href="signup.php" class="btn btn-success">
        Signup
    </a>
</div>

    </div>

</section>

<?php include("../includes/footer.php"); ?>
<script>
const togglePassword = document.getElementById("togglePassword");
const password = document.getElementById("password");

togglePassword.addEventListener("click", function () {

    if (password.type === "password") {
        password.type = "text";
        this.classList.remove("bi-eye-slash");
        this.classList.add("bi-eye");
    } else {
        password.type = "password";
        this.classList.remove("bi-eye");
        this.classList.add("bi-eye-slash");
    }

});
</script>