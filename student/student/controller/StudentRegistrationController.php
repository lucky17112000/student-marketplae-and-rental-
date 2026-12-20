<?php
require_once __DIR__ . '/../model/StudentAuth.php';

$errors = [];
$msg = "";
$val = fn($k) => htmlspecialchars($_POST[$k] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["fullName"] ?? "");
    $sid   = trim($_POST["studentId"] ?? "");
    $uni   = trim($_POST["university"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $pass  = $_POST["password"] ?? "";
    $cpass = $_POST["confirmPassword"] ?? "";

    if (empty($name) || !preg_match("/^[a-zA-Z\s]+$/", $name))
        $errors["fullName"] = "Valid full name is required (letters only).";

    if (empty($sid) || !preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]{1}$/", $sid))
        $errors["studentId"] = "Format must be XX-XXXXX-X (e.g., 22-49722-3).";

    if (empty($uni) || strlen($uni) < 3)
        $errors["university"] = "University name must be at least 3 characters.";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_contains($email, ".edu"))
        $errors["email"] = "Valid university (.edu) email is required.";

    if (!ctype_digit($phone) || !str_starts_with($phone, "01") || strlen($phone) !== 11)
        $errors["phone"] = "Phone must be 11 digits starting with 01.";

    if (strlen($pass) < 8)
        $errors["password"] = "Password must be at least 8 characters.";

    if (strcmp($pass, $cpass) !== 0)
        $errors["confirmPassword"] = "Passwords do not match.";

    if (empty($errors)) {
        $existing = findDuplicateStudent($conn, $email, $sid);
        if ($existing) {
            if ($existing['email'] === $email) {
                $errors["email"] = "This email is already registered.";
            }
            if ($existing['student_id'] === $sid) {
                $errors["studentId"] = "This Student ID is already registered.";
            }
        } else {
            $hashedPass = password_hash($pass, PASSWORD_DEFAULT);
            if (registerStudent($conn, $name, $sid, $uni, $email, $phone, $hashedPass)) {
                $msg = "Student registration successful! You can now login.";
                $_POST = [];
            } else {
                $errors["general"] = "Something went wrong. Please try again.";
            }
        }
    }
}
?>
