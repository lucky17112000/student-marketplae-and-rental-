<?php

require_once __DIR__ . "/AuthController.php";
require_once __DIR__ . "/../model/password.php";
require_once __DIR__ . "/../model/AdminRegistration.php";

checkPost();

$id = (int) $admin["user_id"];

// /password
if (field("action") === "password") {
    $old = is_string($_POST["old_password"] ?? null) ? $_POST["old_password"] : "";
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $confirm = is_string($_POST["confirm_password"] ?? null) ? $_POST["confirm_password"] : "";

    if (!password_verify($old, $admin["password"])) {
        finish("change-password", "Current password is incorrect.");
    }

    $validator = new AdminRegistration();
    $errors = $validator->validate([
        "fullName" => $admin["name"],
        "username" => $admin["username"] ?? "",
        "email" => $admin["email"],
        "phone" => $admin["phone"],
        "password" => $password,
        "confirmPassword" => $confirm,
        "terms" => "on"
    ]);

    if (isset($errors["password"])) {
        finish("change-password", $errors["password"]);
    }

    if (isset($errors["confirmPassword"])) {
        finish("change-password", $errors["confirmPassword"]);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    updatePassword($conn, $id, $hash);

    finish("change-password", "Password changed.");
}

finish("change-password", "Invalid action.");
