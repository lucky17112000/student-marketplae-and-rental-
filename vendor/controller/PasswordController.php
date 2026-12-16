<?php
include_once "../model/connection.php";
include_once "../model/password.php";

session_start();
$message = "";
if (!isset($_SESSION["email"])) {
    header("Location: ../view/login.php");
    exit;
}

if (isset($_POST["changePassword"])) {
    if (empty($_POST["currentPassword"])) {
        $message = "Current password is required.";
    } else if (empty($_POST["newPassword"])) {
        $message = "New password is required.";
    } else if (empty($_POST["confirmPassword"])) {
        $message = "Please confirm your new password.";
    } else if ($_POST["newPassword"] !== $_POST["confirmPassword"]) {
        $message = "New passwords do not match.";
    } else {
        $mydb = new mydb();
        $conobj = $mydb->openConn();
        $currentPassword = getCurrentPassword(
            $conobj,
            "users",
            $_SESSION["email"]
        );

        if (
            $currentPassword !== false &&
            password_verify($_POST["currentPassword"], $currentPassword)
        ) {
            $newPassword = password_hash(
                $_POST["newPassword"],
                PASSWORD_DEFAULT
            );

            $result = updatepassword(
                $conobj,
                "users",
                $_SESSION["email"],
                $newPassword
            );

            if ($result === true) {
                $message = "Password updated successfully!";
            } else {
                $message = "Password update failed.";
            }
        } else {
            $message = "Current password is incorrect.";
        }
        $mydb->closeConn($conobj);
    }
}
