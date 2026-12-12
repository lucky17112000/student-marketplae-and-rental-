<?php
// require_once __DIR__ . "/../model/connection.php";
// require_once __DIR__ . "/../model/create.php";
// $db = new mydb();
// $conn = $db->openConn();

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["fullName"] ?? " ");
    $email = trim($_POST["email"] ?? " ");
    $phone = trim($_POST["phone"] ?? " ");
    $studentId = trim($_POST["studentId"] ?? " ");
    $businessName = trim($_POST["businessName"] ?? "");
    $vendorType = trim($_POST["vendorType"] ?? " ");
    $productCategory = trim($_POST["productCategory"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    $terms = isset($_POST["terms"]);

    if (empty($fullName)) {
        $errors["fullName"] = "Full name is required.";
    } elseif (!preg_match("/^[A-Za-z ]{5,}$/", $fullName)) {
        $errors["fullName"] = "Name must contain at least 5 letters.";
    }

    //!SECTION email validation
    if (empty($email)) {
        $errors["email"] = "Email is required.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }

    //!SECTION phone number validation
    if (empty($phone)) {
        $errors["phone"] = "Phone number is required.";
    } elseif (!preg_match("/^01[3-9]\d{8}$/", $phone)) {
        $errors["phone"] = "Enter a valid Bangladeshi phone number.";
    }

    //!SECTION student id alidation
    // Student ID Validation (Optional)
    if (!empty($studentId) && !preg_match("/^\d{2}-\d{5}-\d$/", $studentId)) {
        $errors["studentId"] = "Student ID must be in format 22-12345-1.";
    }

    //!SECTION buisness name validation
    if (empty($businessName)) {
        $errors["businessName"] = "Business name is required.";
    }

    //!SECTION vendor type validation
    $allowedVendorTypes = ["product-seller", "rental-provider", "both"];
    if (empty($vendorType)) {
        $errors["vendorType"] = "Please select a vendor type.";
    } else if (!in_array($vendorType, $allowedVendorTypes)) {
        $errors["vendorType"] = "Invalid vendor type selected.";
    }

    //!SECTION product category validation

    $allowedCategories = [
        "electronics",
        "books-notes",
        "clothing",
        "furniture",
        "vehicles",
        "accessories",
        "others"
    ];

    if (empty($productCategory)) {
        $errors["productCategory"] = "Please select a product category.";
    } elseif (!in_array($productCategory, $allowedCategories)) {
        $errors["productCategory"] = "Invalid product category selected.";
    }

    //!SECTION Adress validation

    if (empty($address)) {
        $errors["address"] = "Address is required.";
    } elseif (strlen($address) < 10) {
        $errors["address"] = "Address must contain at least 10 characters.";
    }

    //!SECTION description validation
    // Description Validation (Optional)
    if (!empty($description) && strlen($description) < 20) {
        $errors["description"] = "Description must contain at least 20 characters.";
    }
    //!SECTION password validation

    if (empty($password)) {
        $errors["password"] = "Password is required.";
    } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!*?&#])[A-Za-z\d@$!*?&#]{8,}$/", $password)) {
        $errors["password"] = "Password must contain uppercase, lowercase, number, special character and at least 8 characters.";
    }
    //!SECTION Confirm pasword validation
    // Confirm Password Validation
    if (empty($confirmPassword)) {
        $errors["confirmPassword"] = "Please confirm your password.";
    } elseif (strcmp($password, $confirmPassword) !== 0) {
        $errors["confirmPassword"] = "Passwords do not match.";
    }

    //!SECTION terms condition validation
    // Terms & Conditions Validation
    if (!$terms) {
        $errors["terms"] = "You must accept the Terms and Conditions.";
    }

    //!SECTION File Upload Validation
    if (!isset($_FILES['myfile']) || $_FILES["myfile"]["error"] == UPLOAD_ERR_NO_FILE) {
        $errors["file"] = "Please upload a profile photo.";
    } else if ($_FILES["myfile"]["error"] != UPLOAD_ERR_OK) {
        $errors["file"] = "File upload failed.";
    } else {
        $fileType = mime_content_type($_FILES["myfile"]["tmp_name"]);
        if ($fileType != "image/jpeg" && $fileType != "image/png") {
            $errors["file"] = "Only JPG, JPEG and PNG files are allowed.";
        }
        if ($_FILES["myfile"]["size"] > 10 * 1024 * 1024) {
            $errors["file"] = "File size must not exceed 10 MB.";
        }
    }

    // Check All Validation Results
    if (empty($errors)) {
        $uploadDir = __DIR__ . "/../uploads/";
        $filename = time() . "_" . basename($_FILES["myfile"]["name"]);
        $destination = $uploadDir . $filename;
        if (move_uploaded_file($_FILES["myfile"]["tmp_name"], $destination)) {
            // $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            // $result = createUser(
            //     $conn,
            //     "users",
            //     $fullName,
            //     $email,
            //     $hashedPassword,
            //     $phone,
            //     $studentId,
            //     $filename,
            //     $businessName,
            //     $vendorType,
            //     $productCategory,
            //     $address,
            //     $description
            // );
            // if ($result) {
            //     $success = true;
            //     header("Location: ../view/registration-success.php");
            //     exit;
            // } else {
            //     unlink($destination);
            //     $errors["database"] = "Registration failed. Email may already exist.";
            // }
            //!SECTION temporary code 
            $success = true;
            header("Location: ../view/registration-success.php");
            exit;
        } else {
            $errors["file"] = "Unable to upload the file.";
        }
    }
}

// chrome://settings/content/javascript
