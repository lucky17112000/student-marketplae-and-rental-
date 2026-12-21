<?php
require_once __DIR__ . "/../controller/AdminRegistrationController.php";
define("ADMIN_REGISTRATION_VIEW", true);
$controller = new AdminRegistrationController();
$controller->index($conn, $adminRegistrationCode);
