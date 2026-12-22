<?php

require_once __DIR__ . "/AuthController.php";
require_once __DIR__ . "/../model/delete.php";

checkPost();

$id = (int) ($_POST["id"] ?? 0);

$action = field("action");

$page = "manage-users";


// Delete User
if ($action === "delete") {

    try {

        if (deleteUser($conn, $id) > 0) {

            finish($page, "User deleted successfully.");
        }

        finish($page, "User was not deleted.");

    }

    catch (mysqli_sql_exception $e) {

        finish($page, "Unable to delete user.");
    }
}

finish($page, "Invalid action.");