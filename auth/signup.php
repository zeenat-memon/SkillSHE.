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
/* Sirf Full Name input ke liye */
.auth-form input[name="name"] {
    width: 100%;
    padding: 14px 15px;
    margin-bottom: 18px;
    border: 1.5px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
    outline: none;
    transition: 0.3s;
    box-sizing: border-box;
    background: #fff;
}

.auth-form input[name="name"]:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 0 3px rgba(74,144,226,0.1);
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
.auth-form select{
    width:100%;
    padding:14px 15px;
    margin-bottom:18px;
    border:1.5px solid #ddd;
    border-radius:8px;
    font-size:15px;
    outline:none;
    background:#fff;
}

.auth-form select:focus{
    border-color:#4a90e2;
    box-shadow:0 0 0 3px rgba(74,144,226,.1);
}

.alert.success{
    background:#d4edda;
    color:#155724;
    border-left:3px solid #28a745;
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
    margin-bottom:18px;
}

.password-box input{
    width:100%;
    padding-right:45px;
}

.password-box i{
    position:absolute;
    right:15px;
    top:50%;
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
$showForm = true;

if(isset($_POST['signup']))
{
    $name = cleanInput($_POST['name']);
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];
    $role = cleanInput($_POST['role']);

    $check = "SELECT * FROM users WHERE email = '$email'";
    $checkResult = mysqli_query($conn, $check);

    if(mysqli_num_rows($checkResult) > 0)
    {
        $message = "Email already exists!";
    }
    else
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users(full_name, email, password, role)
          VALUES('$name', '$email', '$hashedPassword', '$role')";

        {
            if(mysqli_query($conn, $query))
{
    $message = "Account created successfully!";
     $showForm = false;;;
}
else
{
    $message = mysqli_error($conn);
}
            // $message = "Error creating account!";
        }
    }
}

?>


<section class="auth-section">

    <div class="container">

    <h1>Create Account ✨</h1>

<p style="text-align:center;color:#666;margin-bottom:20px;">
Join SkillShe and start your journey today.
</p>

        <!-- <?php if($message != ""): ?>
            <div class="alert">
                <?php echo $message; ?>
            </div>
        <?php endif; ?> -->
        <?php if($message != ""): ?>
    <div class="alert <?php echo ($message == 'Account created successfully!') ? 'success' : ''; ?>">
        <?php echo $message; ?>
    </div>
    
    <?php if($message == 'Account created successfully!'): ?>
        <!-- 2 second baad login page pe bhej de ga -->
        <meta http-equiv="refresh" content="2;url=login.php">
    <?php endif; ?>
    
<?php endif; ?> 
<?php if($showForm): ?>
        <form method="POST" class="auth-form">

            <input type="text"
                   name="name"
                   placeholder="Full Name"
                   required>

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
            
            <select name="role" required>

                <option value="">Select Role</option>
                <option value="buyer">Buyer</option>
                <option value="seller">Seller</option>
                <!-- <option value="admin">Admin</option> -->

            </select>

            <button type="submit"
                    name="signup"
                    class="btn btn-primary">

                Signup

            </button>

            <button onclick="history.back()" class="btn btn-secondary">
    ⬅ Back
</button>

<div style="text-align:center; margin-top:15px;">
    <p>Already have an account?</p>
    <a href="login.php" class="btn btn-success">
        Login
    </a>
</div>

        </form>
        <?php endif; ?>

    </div>

</section>

<?php include("../includes/footer.php"); ?>

<script>
const togglePassword = document.getElementById("togglePassword");
const password = document.getElementById("password");

togglePassword.addEventListener("click", function () {

    if(password.type === "password"){
        password.type = "text";
        this.classList.remove("bi-eye-slash");
        this.classList.add("bi-eye");
    }else{
        password.type = "password";
        this.classList.remove("bi-eye");
        this.classList.add("bi-eye-slash");
    }

});
</script>