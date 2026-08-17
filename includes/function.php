<?php

function cleanInput($data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}


// Redirect Function
function redirect($location)
{
    header("Location: $location");
    exit();
}


// Check Login
function isLoggedIn()
{
    if (isset($_SESSION['user_id'])) {
        return true;
    }

    return false;
}


// Upload Image Function
function uploadImage($file, $folder)
{
    $fileName = time() . "_" . basename($file["name"]);

    $targetPath = "../uploads/" . $folder . "/" . $fileName;

    $imageFileType = strtolower(pathinfo($targetPath, PATHINFO_EXTENSION));

    $allowedTypes = ["jpg", "jpeg", "png", "gif"];

    if (in_array($imageFileType, $allowedTypes)) {

        if (move_uploaded_file($file["tmp_name"], $targetPath)) {
            return $fileName;
        }
    }

    return false;
}


// Get User Role
function getUserRole()
{
    if (isset($_SESSION['user_role'])) {
        return $_SESSION['user_role'];
    }

    return null;
}

?>