<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../model/StudentAuth.php';

if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'student') {
    header("Location: student-dashboard.php");
    exit();
}

$errors = [];
$savedEmail = htmlspecialchars($_COOKIE['remember_student_email'] ?? '');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $pass  = $_POST["password"] ?? "";
    $remember = isset($_POST["remember"]);

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email.";
    }
    if (empty($pass)) {
        $errors["password"] = "Password is required.";
    }

    if (empty($errors)) {
        $user = getStudentByEmail($conn, $email);
        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['role']       = $user['role'];
            $_SESSION['full_name']  = $user['full_name'];
            $_SESSION['student_id'] = $user['student_id'];

            if ($remember) {
                setcookie('remember_student_email', $email, time() + (86400 * 7), '/');
            } else {
                setcookie('remember_student_email', '', time() - 3600, '/');
            }

            header("Location: student-dashboard.php");
            exit();
        } else {
            $errors["general"] = "Invalid email or password.";
        }
    }
    $savedEmail = htmlspecialchars($email);
}
?>
