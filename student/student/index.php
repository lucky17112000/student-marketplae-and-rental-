<?php
session_start();

if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
    header("Location: view/student-dashboard.php");
    exit();
}

header("Location: view/login.php");
exit();
?>
