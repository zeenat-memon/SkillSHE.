 
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<style>
.custom-navbar{

background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(15px);

    -webkit-backdrop-filter: blur(15px);

    border-bottom: 1px solid rgba(255,255,255,0.15);

padding:8px 0;

box-shadow:0 8px 30px rgba(0,0,0,.15);

}
/* Default (Home page) */
.custom-navbar .nav-link{
    color:#fff !important;
}

/* Sirf buyer_services page ke liye */
<?php if($currentPage == "buyer_services.php"){ ?>
.custom-navbar .nav-link{
    color:#333 !important;
}

.custom-navbar .nav-link:hover{
    color:#ff4f81 !important;
}

.custom-navbar .nav-link.active{
    color:#ff4f81 !important;
}


<?php } ?>

.navbar{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-bottom: 1px solid rgba(255,255,255,0.15);
}



.custom-navbar .navbar-brand img:hover{

transform:scale(1.05);

}
.nav-link{

color:#fff !important;

font-weight:600;

margin:0 8px;

position:relative;

transition:.3s;

}

.nav-link:hover{

color:#ffd3e3 !important;

}

.nav-link::after{

content:"";

position:absolute;

left:0; 

bottom:-6px;

width:0;

height:3px;

background:#ff9ecb;

transition:.3s;

border-radius:10px;

}
.btn-signup{
    background:#ff4f81 !important;
    color:#fff !important;
    border:none !important;
    border-radius:30px !important;
    padding:10px 24px !important;
    font-weight:600;
    text-decoration:none;
}

.btn-signup:hover{
    background:#e91e63 !important;
    color:#fff !important;
}

.btn-login{
    background:transparent !important;
    color:#fff !important;
    border:2px solid #fff !important;
    border-radius:30px !important;
    padding:10px 24px !important;
    font-weight:600;
    text-decoration:none;
}

.btn-login:hover{
    background:#fff !important;
    color:#6A1B9A !important;
}
.btn-signup{
    background:#ff4f81;
    color:#fff;
    border-radius:30px;
    padding:10px 22px;
    font-weight:600;
}

.btn-signup:hover{
    background:#e91e63;
}

.btn-login{
    background:transparent;
    color:#fff;
    border:2px solid #573434;
    border-radius:30px;
    padding:10px 22px;
    font-weight:600;
}

.btn-login:hover{
    background:#fff;
    color:#6A1B9A;
}
.nav-link:hover::after{

width:100%;

}

.btn-success:hover{

background:#14945a;

transform:translateY(-3px);

}
.nav-link.active{

color:#ffb6d5 !important;

}
.navbar-brand{

margin-right:30px;

}

.custom-navbar .nav-link{
    font-weight:600;
    margin:0 8px;
    transition:.3s;
}
.custom-navbar .nav-link:hover{
    color:#ff4f81 !important;
}

.custom-navbar .nav-link.active{ 
    color:#ff4f81 !important;
}
<?php
$lightPages = [
    "buyer_services.php",
    "service_detail.php",
    "about.php",
    "contact.php",
    "search.php",
];

if(in_array($currentPage, $lightPages)){
?>
.btn-login{
    background:transparent !important;
    color:#ff4f81 !important;
    border:2px solid #660823 !important;
}

.btn-login:hover{
    background:#ff4f81 !important;
    color:#fff !important;
}

.btn-signup{
    background:#ff4f81 !important;
    color:#fff !important;
}

<?php } ?>
</style>
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
       <div class="container">

        
        <a class="navbar-brand" href="/skillshe/index.php">
    <img src="/skillshe/assets/logo.png" alt="SkillsHe Logo" height="150">
</a>



        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
 
            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/skillshe/index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item"> 
                    <a class="nav-link" href="/skillshe/buyers/buyer_services.php">
                        Browse Services
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/skillshe/about.php">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/skillshe/contact.php">
                        Contact
                    </a>
                </li>

                                <!-- <li class="nav-item">
                    <a class="nav-link" href="/skillshe/auth/login.php">
                        Login
                    </a>
                </li>

                                <li class="nav-item">
                    <a class="nav-link" href="/skillshe/auth/signup.php">
                        Sign Up
                    </a>
                </li> -->

            </ul>
            <div class="d-flex gap-2 align-items-center">

<?php

$currentPage = basename($_SERVER['PHP_SELF']);

$hideButtons = [
    "buyer_dashboard.php",
    "dashboard.php",
    "chat.php",
    "add_service.php"
];

if(isset($_SESSION['user_id'])){

    $userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "User";
    $role = isset($_SESSION['role']) ? $_SESSION['role'] : "";

    if($role == "buyer"){
        ?>

        <span class="text-white fw-semibold me-2">
            👋 Welcome, <?php echo htmlspecialchars($userName); ?>
        </span>

        <a href="/skillshe/buyers/buyer_dashboard.php" class="btn btn-success">
            Buyer Dashboard
        </a>

        <?php

    }elseif($role == "seller"){
        ?>

        <span class="text-white fw-semibold me-2">
            👋 Welcome, <?php echo htmlspecialchars($userName); ?>
        </span>

        <a href="/skillshe/sellers/dashboard.php" class="btn btn-success">
            Seller Dashboard
        </a>
 
        <?php

    }elseif($role == "admin"){
        ?>

        <span class="text-white fw-semibold me-2">
            👋 Welcome, <?php echo htmlspecialchars($userName); ?>
        </span>

        <a href="/skillshe/admin/dashboard.php" class="btn btn-success">
            Admin Dashboard
        </a>

        <?php
    }
?>

    <a href="/skillshe/auth/logout.php" class="btn btn-danger">
        Logout
    </a>

<?php
}
else{

    if(!in_array($currentPage,$hideButtons)){
?>
  
        <a href="/skillshe/auth/signup.php" class="btn btn-signup">
            Sign Up
        </a> 

        <a href="/skillshe/auth/login.php" class="btn btn-login">
            Login
        </a>
        

<?php
    }
}
?>

</div>


            </div>

        </div>

    </div>
</nav>