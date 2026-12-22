<?php

if (!defined("MODERATOR_ENTRY")) {
    exit;
}

// /session
$isSecure = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
session_set_cookie_params([
    "httponly" => true,
    "secure" => $isSecure,
    "samesite" => "Lax"
]);
session_start();

require_once __DIR__ . "/../model/connection.php";
require_once __DIR__ . "/../model/ModeratorModel.php";
require_once __DIR__ . "/../model/config.php";

$db = new mydb();
$conn = $db->openConn();

// /helpers
function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function field($name)
{
    return is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : "";
}

function secret($name)
{
    return is_string($_POST[$name] ?? null) ? $_POST[$name] : "";
}

function go($page, $message = "")
{
    if ($message !== "") {
        $_SESSION["moderator_message"] = $message;
    }

    header("Location: index.php?page=" . $page);
    exit;
}

if (!isset($_SESSION["moderator_token"])) {
    $_SESSION["moderator_token"] = bin2hex(random_bytes(16));
}

function token()
{
    echo '<input type="hidden" name="token" value="' .
        h($_SESSION["moderator_token"]) . '">';
}

function validPassword($password)
{
    return strlen($password) >= 8 &&
        strlen($password) <= 72 &&
        preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[@$!*?&#])[A-Za-z\\d@$!*?&#]{8,72}$/", $password);
}

function validProfile($name, $phone, $department, $studentId)
{
    return preg_match("/^[A-Za-z ]{2,100}$/", $name) &&
        preg_match("/^01[3-9][0-9]{8}$/", $phone) &&
        strlen($department) <= 80 &&
        ($department === "" || preg_match("/^[A-Za-z &.\-]+$/", $department)) &&
        preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]$/", $studentId);
}

// /auth
$moderator = null;

if (isset($_SESSION["moderator_id"])) {
    $moderator = getUser($conn, (int) $_SESSION["moderator_id"]);

    if (!$moderator || $moderator["role"] !== "moderator" ||
        $moderator["status"] !== "active") {
        unset($_SESSION["moderator_id"]);
        $moderator = null;
    }
}

$page = $_GET["page"] ?? ($moderator ? "dashboard" : "registration");
$pages = ["registration", "login", "dashboard", "profile", "password",
          "users", "listings", "reports", "history"];

if (!is_string($page) || !in_array($page, $pages, true)) {
    go($moderator ? "dashboard" : "login");
}

if (!$moderator && !in_array($page, ["registration", "login"], true)) {
    go("login");
}

if ($moderator && in_array($page, ["registration", "login"], true)) {
    go("dashboard");
}

$message = $_SESSION["moderator_message"] ?? "";
unset($_SESSION["moderator_message"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!hash_equals($_SESSION["moderator_token"], field("token"))) {
        http_response_code(403);
        exit("Invalid request. Reload the page.");
    }

    $action = field("action");

    // /registration
    if ($action === "register" && !$moderator && $page === "registration") {
        $name = field("fullname");
        $username = field("username");
        $email = field("email");
        $phone = field("phone");
        $department = field("department");
        $studentId = field("student_id");
        $password = secret("password");
        $confirm = secret("confirm_password");

        if (!validProfile($name, $phone, $department, $studentId) ||
            !preg_match("/^[A-Za-z0-9_]{4,20}$/", $username) ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 100 ||
            !preg_match("/@student\.aiub\.edu$/i", $email) ||
            !validPassword($password) || $password !== $confirm ||
            field("terms") !== "on") {
            $message = "Check your registration information.";
        } elseif (!hash_equals($moderatorRegistrationCode, field("registration_code"))) {
            $message = "Invalid moderator registration code.";
        } else {
            try {
                $id = registerModerator($conn, $name, $username, $email,
                    $phone, $department, $studentId, $password);
                addLog($conn, $id, "Registration");
                go("login", "Registration successful. Please login.");
            } catch (mysqli_sql_exception $e) {
                $message = $e->getCode() === 1062
                    ? "Email or username already exists."
                    : "Registration failed. Check the database setup.";
            }
        }
    }

    // /login
    elseif ($action === "login" && !$moderator && $page === "login") {
        $email = field("email");
        $password = secret("password");
        $account = findModerator($conn, $email);

        if ($account && $account["status"] === "active" &&
            password_verify($password, $account["password"])) {
            session_regenerate_id(true);
            $_SESSION["moderator_id"] = (int) $account["user_id"];

            if (isset($_POST["remember"])) {
                setcookie("moderator_email", $email, [
                    "expires" => time() + 86400 * 7,
                    "path" => "/",
                    "secure" => $isSecure,
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);
            } else {
                setcookie("moderator_email", "", [
                    "expires" => time() - 3600,
                    "path" => "/",
                    "secure" => $isSecure,
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);
            }

            addLog($conn, (int) $account["user_id"], "Login");
            go("dashboard");
        }

        $message = "Invalid credentials or inactive moderator account.";
    }

    elseif ($moderator) {
        $id = (int) $moderator["user_id"];
        $target = (int) field("id");

        // /logout
        if ($action === "logout") {
            addLog($conn, $id, "Logout");
            unset($_SESSION["moderator_id"], $_SESSION["moderator_token"]);
            go("login");
        }

        // /profile
        if ($action === "profile" && $page === "profile") {
            $name = field("fullname");
            $phone = field("phone");
            $department = field("department");
            $studentId = field("student_id");

            if (!validProfile($name, $phone, $department, $studentId)) {
                go("profile", "Check your profile information.");
            }

            updateProfile($conn, $id, $name, $phone, $department, $studentId);
            addLog($conn, $id, "Profile updated");
            go("profile", "Profile updated.");
        }

        // /password
        if ($action === "password" && $page === "password") {
            $old = secret("old_password");
            $new = secret("password");

            if (!password_verify($old, $moderator["password"]) ||
                !validPassword($new) || $new !== secret("confirm_password")) {
                go("password", "Check your current and new password.");
            }

            updatePassword($conn, $id, $new);
            addLog($conn, $id, "Password changed");
            go("password", "Password changed.");
        }

        // /verify
        if ($action === "verify" && $page === "users") {
            $status = field("status");

            if (!in_array($status, ["verified", "rejected", "pending"], true)) {
                go("users", "Invalid status.");
            }

            if (verifyUser($conn, $target, $id, $status) > 0) {
                addLog($conn, $id, "User verification", "User #" . $target . ": " . $status);
                go("users", "Verification saved.");
            }

            go("users", "No change. User may be inactive or missing.");
        }

        // /listings
        if ($action === "review" && $page === "listings") {
            $status = field("status");

            if (!in_array($status, ["approved", "rejected", "pending"], true)) {
                go("listings", "Invalid review status.");
            }

            if (reviewListing($conn, $target, $id, $status) > 0) {
                addLog($conn, $id, "Listing review", "Product #" . $target . ": " . $status);
                go("listings", "Review saved.");
            }

            go("listings", "No change or listing not found.");
        }

        // /reports
        if ($action === "resolve" && $page === "reports") {
            $status = field("status");
            $resolution = field("resolution");

            if (!in_array($status, ["pending", "resolved", "escalated"], true) ||
                strlen($resolution) > 1000 ||
                ($status !== "pending" && $resolution === "")) {
                go("reports", "Enter a valid status and resolution.");
            }

            if (resolveReport($conn, $target, $status, $resolution) > 0) {
                addLog($conn, $id, "Report updated", "Report #" . $target . ": " . $status);
                go("reports", "Report updated.");
            }

            go("reports", "No change or report not found.");
        }

        go($page, "Invalid action.");
    }
}

// /view
if ($moderator) {
    if ($page === "dashboard" || $page === "users") {
        $users = getUsers($conn);
    }

    if ($page === "dashboard" || $page === "listings") {
        $listings = getListings($conn);
    }

    if ($page === "dashboard" || $page === "reports") {
        $reports = getReports($conn);
    }

    if ($page === "dashboard" || $page === "history") {
        $logs = getLogs($conn, (int) $moderator["user_id"]);
    }
}

define("MODERATOR_VIEW", true);
require __DIR__ . "/../view/" . $page . ".php";
