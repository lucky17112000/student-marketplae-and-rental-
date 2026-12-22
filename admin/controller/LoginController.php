<?php

session_start();

require_once __DIR__ . "/../model/connection.php";
require_once __DIR__ . "/../model/login.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_SESSION["admin_login_token"]) ||
        $_SESSION["admin_login_token"] !== ($_POST["login_token"] ?? null)) {
        http_response_code(403);
        exit("Invalid login request.");
    }

    $email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
        $_SESSION["login_error"] = "Enter a valid email and password.";
    } else {
        $mydb = new mydb();
        $conn = $mydb->openConn();
        $admin = readAdmin($conn, $email);

        if ($admin && $admin["status"] === "active" &&
            password_verify($password, $admin["password"])) {

            $adminId = (int) $admin["user_id"];

            session_regenerate_id(true);
            $_SESSION["admin_id"] = $adminId;
            unset($_SESSION["admin_login_token"], $_SESSION["admin_form_token"]);

            if (isset($_POST["remember"])) {
                setcookie("admin_email", $email, time() + 86400 * 7, "/", "", false, true);
            } else {
                setcookie("admin_email", "", time() - 3600, "/", "", false, true);
            }

            $mydb->closeConn($conn);
            header("Location: ../view/admin-dashboard.php");
            exit;
        }

        $mydb->closeConn($conn);
        $_SESSION["login_error"] = "Invalid admin credentials.";
    }
}

header("Location: ../view/login.php");
exit;
