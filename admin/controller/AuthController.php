<?php
session_start();
require_once __DIR__ . "/../model/connection.php";
require_once __DIR__ . "/../model/profile.php";
if (!isset($_SESSION["admin_id"])) {
    header("Location: ../view/login.php");
    exit;
}
$mydb = new mydb();
$conn = $mydb->openConn();
$admin = readUser($conn,(int)$_SESSION["admin_id"]);
if (!$admin || $admin["role"] !== "admin" || $admin["status"] !== "active") {
    unset($_SESSION["admin_id"]);
    header("Location: ../view/login.php");
    exit;
}

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
function field($name)
{
    return isset($_POST[$name]) && is_string($_POST[$name])
        ? trim($_POST[$name]) : "";
}
function finish($page, $message)
{
    $_SESSION["admin_message"] = $message;
    header("Location: ../view/".$page.".php");
    exit;
}
function checkPost()
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST" ||
        !isset($_POST["form_token"],$_SESSION["admin_form_token"]) ||
        $_POST["form_token"] !== $_SESSION["admin_form_token"]) {
        http_response_code(403);
        exit("Invalid request.");
    }
}
if (!isset($_SESSION["admin_form_token"])) {
    $_SESSION["admin_form_token"] = bin2hex(random_bytes(16));
}
function token()
{
    echo '<input type="hidden" name="form_token" value="'.h($_SESSION["admin_form_token"]).'">';
}
