<?php
require_once __DIR__."/AuthController.php";
checkPost();
unset($_SESSION["admin_id"],$_SESSION["admin_form_token"],$_SESSION["admin_message"]);
header("Location: ../view/login.php");
exit;
