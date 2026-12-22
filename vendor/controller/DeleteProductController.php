
<?php

include "../model/connection.php";
include "../model/delete.php";
include "../model/profile.php";

session_start();

// Check login session
if (!isset($_SESSION["email"])) {
    header("Location: ../view/login.php");
    exit;
}

// Check product ID
if (isset($_POST["product_id"])) {

    $product_id = $_POST["product_id"];

    // Validate product ID
    if (!filter_var($product_id, FILTER_VALIDATE_INT) || $product_id <= 0) {
        header("Location: ../view/my-products.php?deleted=failed");
        exit;
    }

    // Database connection
    $mydb = new mydb();
    $conobj = $mydb->openConn();

    // Get logged-in vendor information
    $user = getUserProfile($conobj, "users", $_SESSION["email"]);

    if (!$user) {
        $mydb->closeConn($conobj);
        header("Location: ../view/login.php");
        exit;
    }

    // Get vendor ID
    $vendor_id = $user["user_id"];

    // Delete product
    $result = deleteProduct(
        $conobj,
        "products",
        $product_id,
        $vendor_id
    );

    // Check deletion result before closing connection
    $deleted = $result && $conobj->affected_rows > 0;

    $mydb->closeConn($conobj);

    // Redirect based on result
    if ($deleted) {
        header("Location: ../view/my-products.php?deleted=success");
        exit;
    } else {
        header("Location: ../view/my-products.php?deleted=failed");
        exit;
    }
} else {
    header("Location: ../view/my-products.php");
    exit;
}

?>
