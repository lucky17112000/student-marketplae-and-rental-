
<?php

include "../model/connection.php";
include "../model/create.php";
include "../model/profile.php";

session_start();

if (!isset($_SESSION["email"])) {
    header("Location: ../view/login.php");
    exit;
}

$mydb = new mydb();
$conobj = $mydb->openConn();

// Get logged-in vendor information
$user = getUserProfile($conobj, "users", $_SESSION["email"]);

if (!$user) {
    $mydb->closeConn($conobj);
    header("Location: ../view/login.php");
    exit;
}

$vendor_id = $user["user_id"];

$errors = [];
$success = false;

// Check form submission
if (isset($_POST["create_product"])) {

    // Get form data
    $product_name = trim($_POST["product_name"]);
    $description = trim($_POST["description"]);
    $price = trim($_POST["price"]);
    $category = $_POST["category"];
    $status = $_POST["status"];

    // Product Name Validation
    if (empty($product_name)) {
        $errors["product_name"] = "Product name is required.";
    } elseif (strlen($product_name) < 3) {
        $errors["product_name"] = "Product name must contain at least 3 characters.";
    }

    // Description Validation
    if (empty($description)) {
        $errors["description"] = "Product description is required.";
    } elseif (strlen($description) < 10) {
        $errors["description"] = "Description must contain at least 10 characters.";
    }

    // Price Validation
    if (empty($price)) {
        $errors["price"] = "Product price is required.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $errors["price"] = "Enter a valid product price.";
    }

    // Category Validation
    $allowedCategories = [
        "electronics",
        "books-notes",
        "clothing",
        "furniture",
        "vehicles",
        "accessories",
        "others"
    ];

    if (!in_array($category, $allowedCategories, true)) {
        $errors["category"] = "Please select a valid category.";
    }

    // Status Validation
    $allowedStatus = ["available", "unavailable"];

    if (!in_array($status, $allowedStatus, true)) {
        $errors["status"] = "Please select a valid status.";
    }

    // Image Validation
    if (
        !isset($_FILES["product_image"]) ||
        $_FILES["product_image"]["error"] !== 0
    ) {
        $errors["file"] = "Product image is required.";
    } else {

        $fileName = $_FILES["product_image"]["name"];
        $fileSize = $_FILES["product_image"]["size"];
        $tmpName = $_FILES["product_image"]["tmp_name"];

        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ["jpg", "jpeg", "png"];

        if (!in_array($fileExtension, $allowedExtensions, true)) {
            $errors["file"] = "Only JPG, JPEG and PNG images are allowed.";
        } elseif ($fileSize > 10 * 1024 * 1024) {
            $errors["file"] = "Image size must not exceed 10 MB.";
        }
    }

    // Upload Image and Create Product
    if (empty($errors)) {

        $uploadDir = __DIR__ . "/../uploads/";

        $filename = time() . "_" . basename($_FILES["product_image"]["name"]);

        $destination = $uploadDir . $filename;

        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $destination)) {

            $result = createProduct(
                $conobj,
                $vendor_id,
                $product_name,
                $description,
                $price,
                $category,
                $filename,
                $status
            );

            if ($result) {

                $success = true;

                header("Location: ../view/my-products.php");
                exit;
            } else {

                unlink($destination);

                $errors["database"] = "Product creation failed.";
            }

            exit;
        } else {

            $errors["file"] = "Unable to upload the product image.";
        }
    }
}

$mydb->closeConn($conobj);

?>
