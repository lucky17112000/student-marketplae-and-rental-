<?php
session_start();
if (isset($_SESSION["admin_id"])) {
    header("Location: view/admin-dashboard.php");
} else {
    header("Location: view/admin-registration.php");
}
exit;
