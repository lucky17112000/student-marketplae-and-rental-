<?php

session_start();
require_once __DIR__ . "/../model/connection.php";
require_once __DIR__ . "/../model/registration-config.php";

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

if (!isset($_SESSION["registration_token"])) {
    $_SESSION["registration_token"] = bin2hex(random_bytes(16));
}

function token()
{
    echo '<input type="hidden" name="form_token" value="' . h($_SESSION["registration_token"]) . '">';
}

$mydb = new mydb();
$conn = $mydb->openConn();
require_once __DIR__ . "/../model/AdminRegistration.php";
require_once __DIR__ . "/../model/create.php";

class AdminRegistrationController
{
    private $model;

    public function __construct()
    {
        $this->model = new AdminRegistration();
    }

    public function index($conn, $adminRegistrationCode)
    {
        $errors = [];
        $successMessage = $_SESSION["admin_registration_success"] ?? "";
        unset($_SESSION["admin_registration_success"]);
        $formData = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if (!isset($_POST["form_token"]) ||
                $_POST["form_token"] !== $_SESSION["registration_token"]) {
                http_response_code(403);
                exit("Invalid form request. Reload the registration page.");
            }
            foreach (["fullName", "username", "email", "phone", "password", "confirmPassword", "terms"] as $key) {
                $formData[$key] = isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : "";
            }
            $errors = $this->model->validate($formData);
            $code = isset($_POST["registrationCode"]) && is_string($_POST["registrationCode"])
                ? trim($_POST["registrationCode"]) : "";
            if (!hash_equals($adminRegistrationCode, $code)) {
                $errors["registrationCode"] = "Enter a valid Admin registration code.";
            }

            if (empty($errors)) {
                try {
                    if (createAdmin($conn, $formData)) {
                        unset($_SESSION["admin_id"], $_SESSION["admin_form_token"], $_SESSION["registration_token"]);
                        $_SESSION["registration_success"] = "Registration successful! Log in using your registered email and password.";
                        $_SESSION["registered_email"] = trim($formData["email"]);
                        header("Location: ../view/login.php");
                        exit;
                    }
                    $errors["database"] = "Registration failed. Please try again.";
                } catch (mysqli_sql_exception $e) {
                    if ($e->getCode() === 1062) {
                        $errors["database"] = "This email or username is already registered.";
                    } else {
                        $errors["database"] = "Registration failed. Check that the registration SQL update has been imported.";
                    }
                }
            }
        }

        require __DIR__ . "/../view/admin_reg.php";
    }
}
