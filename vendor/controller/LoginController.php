<?php

include "../model/connection.php";
include "../model/login.php";

session_start();
if (isset($_POST["login"])) {
    if (empty($_POST["email"])) {
        echo "Email cannot be empty";
    } elseif (empty($_POST["password"])) {
        echo "Password cannot be empty";
    } else {
        $mydb = new mydb();
        $conoobj = $mydb->openConn();
        $result = checkLogin($conoobj, "users", $_POST["email"], $_POST["password"]);
        if ($result === true) {
            $_SESSION["email"] = $_POST["email"];
            header("Location: ../view/vendor-dashboard.php");
            exit;
        } else {
            echo "User does not exist";
        }
        $mydb->closeConn($conoobj);
    }
}
