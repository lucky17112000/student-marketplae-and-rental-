
<?php

include_once "../model/connection.php";
include_once "../model/profile.php";
include_once "../model/VendorProfileUpdateModel.php";

session_start();

if (!isset($_SESSION["email"])) {
    header("Location: ../view/login.php");
    exit;
}

$mydb = new mydb();
$conobj = $mydb->openConn();

$oldEmail = $_SESSION["email"];

$user = getUserProfile($conobj, "users", $oldEmail);

$message = "";

if (isset($_POST["updateProfile"])) {

    $name = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $businessName = trim($_POST["businessName"] ?? "");
    $vendorType = trim($_POST["vendorType"] ?? "");
    $productCategory = trim($_POST["productCategory"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $description = trim($_POST["description"] ?? "");

    $filename = "";

    // Profile Photo Upload
    if (isset($_FILES["myfile"]) && $_FILES["myfile"]["error"] != UPLOAD_ERR_NO_FILE) {

        if ($_FILES["myfile"]["error"] != UPLOAD_ERR_OK) {
            $message = "File upload failed.";
        } else {

            $fileType = mime_content_type($_FILES["myfile"]["tmp_name"]);

            if ($fileType != "image/jpeg" && $fileType != "image/png") {
                $message = "Only JPG, JPEG and PNG files are allowed.";
            } elseif ($_FILES["myfile"]["size"] > 10 * 1024 * 1024) {
                $message = "File size must not exceed 10 MB.";
            } else {

                $uploadDir = __DIR__ . "/../uploads/";

                $filename = time() . "_" . basename($_FILES["myfile"]["name"]);

                $destination = $uploadDir . $filename;

                if (!move_uploaded_file($_FILES["myfile"]["tmp_name"], $destination)) {
                    $message = "Unable to upload the file.";
                }
            }
        }
    }

    if ($message == "") {

        $result = updateVendorProfile(
            $conobj,
            "users",
            $name,
            $phone,
            $businessName,
            $vendorType,
            $productCategory,
            $address,
            $description,
            $filename,
            $oldEmail
        );

        if ($result === true) {

            $message = "Profile updated successfully!";

            $user = getUserProfile($conobj, "users", $oldEmail);
        } else {
            $message = "Profile update failed!";
        }
    }
}

$mydb->closeConn($conobj);

?>
