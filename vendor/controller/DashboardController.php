
<?php

include "../model/connection.php";
include "../model/profile.php";


session_start();

// Check login session
if (!isset($_SESSION["email"])) {
    header("Location: ../view/login.php");
    exit;
}

// Database connection
$mydb = new mydb();
$conobj = $mydb->openConn();

// Get logged-in vendor information
$user = getUserProfile($conobj, "users", $_SESSION["email"]);

if (!$user) {
    $mydb->closeConn($conobj);
    header("Location: ../view/login.php");
    exit;
}

// Get vendor ID
$vendor_id = $user["user_id"];

// Get vendor product statistics




// Close database connection
$mydb->closeConn($conobj);

?>
