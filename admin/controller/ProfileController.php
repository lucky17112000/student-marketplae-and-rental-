<?php

require_once __DIR__ . "/AuthController.php";
require_once __DIR__ . "/../model/AdminProfileUpdateModel.php";

checkPost();

$id = (int) $admin["user_id"];

if (field("action") !== "profile") {
    finish("admin-profile-update", "Invalid action.");
}

$name = field("name");
$phone = field("phone");

if (!preg_match("/^[A-Za-z ]{2,100}$/", $name) ||
    !preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    finish("admin-profile-update", "Invalid name or phone.");
}

// /photo
$filename = $admin["filename"];

if (isset($_FILES["photo"]) &&
    $_FILES["photo"]["error"] !== UPLOAD_ERR_NO_FILE) {

    $file = $_FILES["photo"];

    if ($file["error"] !== UPLOAD_ERR_OK ||
        $file["size"] > 2 * 1024 * 1024) {
        finish("admin-profile-update", "Upload a photo under 2 MB.");
    }

    $type = mime_content_type($file["tmp_name"]);

    if (!in_array($type, ["image/jpeg", "image/png"], true)) {
        finish("admin-profile-update", "Only JPEG and PNG allowed.");
    }

    $extension = $type === "image/jpeg" ? ".jpg" : ".png";
    $filename = uniqid("admin_") . $extension;
    $path = __DIR__ . "/../uploads/" . $filename;

    if (!move_uploaded_file($file["tmp_name"], $path)) {
        finish("admin-profile-update", "Upload failed.");
    }
}

updateProfile($conn, $id, $name, $phone, $filename);
finish("admin-profile-update", "Profile updated.");
