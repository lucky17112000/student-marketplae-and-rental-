<?php
include "../model/connection.php";
include "../model/profile.php";

session_start();
if (!isset($_SESSION["email"])) {
    header("Location: ../view/login.php");
    exit;
}
$mydb = new mydb();
$conobj = $mydb->openConn();
$user = getUserProfile($conobj, "users", $_SESSION["email"]);
$mydb->closeConn($conobj);
