<?php
require_once __DIR__ . '/AuthController.php';
requireStudentLogin();
require_once __DIR__ . '/../model/StudentProfileModel.php';

$userId = $_SESSION['user_id'];
$student = getStudentProfile($conn, $userId);
$reviews = getStudentReviews($conn, $userId);
$errors = [];
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName   = trim($_POST["full_name"] ?? "");
    $phone      = trim($_POST["phone"] ?? "");
    $university = trim($_POST["university"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $address    = trim($_POST["address"] ?? "");
    $photoName  = $student['profile_photo'];

    if (empty($fullName) || !preg_match("/^[a-zA-Z.\-\s]+$/", $fullName)) {
        $errors["full_name"] = "Valid full name is required.";
    }
    if (!ctype_digit($phone) || !str_starts_with($phone, "01") || strlen($phone) !== 11) {
        $errors["phone"] = "Phone must be 11 digits starting with 01.";
    }
    if (empty($university) || strlen($university) < 3) {
        $errors["university"] = "University name is required.";
    }
    if (empty($department) || strlen($department) < 2) {
        $errors["department"] = "Department is required (e.g., CSE, EEE, BBA).";
    }
    if (empty($address) || strlen($address) < 5) {
        $errors["address"] = "Present address / campus hall is required.";
    }

  
    if (isset($_FILES["profile_photo"]) && $_FILES["profile_photo"]["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES["profile_photo"]["error"] !== UPLOAD_ERR_OK) {
            $errors["profile_photo"] = "Error uploading file.";
        } else {
            $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
            $fileName = $_FILES["profile_photo"]["name"];
            $fileSize = $_FILES["profile_photo"]["size"];
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExt)) {
                $errors["profile_photo"] = "Only JPG, JPEG, PNG, or WEBP images are allowed.";
            } elseif ($fileSize > 2 * 1024 * 1024) {
                $errors["profile_photo"] = "Image size must be less than 2MB.";
            } else {
                $newFileName = "profile_" . $userId . "_" . time() . "." . $ext;
                $targetPath = __DIR__ . "/../uploads/" . $newFileName;
                if (move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $targetPath)) {
                    $photoName = $newFileName;
                } else {
                    $errors["profile_photo"] = "Failed to save uploaded image.";
                }
            }
        }
    }

    if (empty($errors)) {
        if (updateStudentProfile($conn, $userId, $fullName, $phone, $university, $department, $address, $photoName)) {
            $_SESSION['full_name'] = $fullName;
            $student = getStudentProfile($conn, $userId);
            $msg = "Profile updated and completed successfully!";
        } else {
            $errors["general"] = "Could not update profile. Please try again.";
        }
    }
}
?>
