<?php
require_once __DIR__ . '/AuthController.php';
requireStudentLogin();
require_once __DIR__ . '/../model/ListingModel.php';

$userId = $_SESSION['user_id'];
$errors = [];
$msg = "";
$editListing = null;

// ma ck sh
if (isset($_GET['edit_id']) && ctype_digit($_GET['edit_id'])) {
    $found = getListingById($conn, (int)$_GET['edit_id']);
    if ($found && (int)$found['user_id'] === (int)$userId) {
        $editListing = $found;
    }
}

// (POST)
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['action'] ?? '') === 'delete') {
    $deleteId = (int)($_POST['listing_id'] ?? 0);
    if ($deleteId > 0 && deleteListing($conn, $deleteId, $userId)) {
        $msg = "Listing deleted successfully.";
    } else {
        $errors['general'] = "Could not delete listing.";
    }
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST['action'] ?? '') === 'save') {
    $listingId    = (int)($_POST['listing_id'] ?? 0);
    $title        = trim($_POST['title'] ?? '');
    $category     = trim($_POST['category'] ?? '');
    $type         = $_POST['listing_type'] ?? '';
    $price        = trim($_POST['price'] ?? '');
    $refundable   = trim($_POST['refundable_amount'] ?? '0');
    $description  = trim($_POST['description'] ?? '');
    $availability = $_POST['availability'] ?? 'available';

    if (strlen($title) < 3) {
        $errors['title'] = "Item title must be at least 3 characters.";
    }
    $validCats = ['Books & Notes', 'Electronics', 'Room / Seat', 'Furniture', 'Cycle / Transport', 'Services', 'Other'];
    if (!in_array($category, $validCats)) {
        $errors['category'] = "Please select a valid category.";
    }
    if (!in_array($type, ['sell', 'rent'])) {
        $errors['listing_type'] = "Please choose Sell or Rent Out.";
    }
    if (!is_numeric($price) || (float)$price <= 0) {
        $errors['price'] = "Enter a valid positive amount (Tk).";
    }
    if ($type === 'rent') {
        if ($refundable === '' || !is_numeric($refundable) || (float)$refundable < 0) {
            $errors['refundable_amount'] = "Enter a valid refundable amount (0 or more).";
        }
    } else {
        $refundable = 0;
    }
    if (strlen($description) < 10) {
        $errors['description'] = "Description must be at least 10 characters.";
    }

    
    $photoName = $editListing['photo'] ?? null;
    if ($listingId > 0 && !$editListing) {
        $existing = getListingById($conn, $listingId);
        if ($existing && (int)$existing['user_id'] === (int)$userId) {
            $photoName = $existing['photo'];
            $editListing = $existing;
        }
    }

    
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            $errors['photo'] = "Failed to upload photo.";
        } else {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $errors['photo'] = "Only JPG, JPEG, PNG, or WEBP images are allowed.";
            } elseif ($_FILES['photo']['size'] > 3 * 1024 * 1024) {
                $errors['photo'] = "Photo must be under 3MB.";
            } else {
                $newName = "item_" . $userId . "_" . time() . "." . $ext;
                if (move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . "/../uploads/" . $newName)) {
                    $photoName = $newName;
                } else {
                    $errors['photo'] = "Could not save photo to uploads folder.";
                }
            }
        }
    }

    if (empty($errors)) {
        if ($listingId > 0) {
            if (updateListing($conn, $listingId, $userId, $title, $category, $type, (float)$price, (float)$refundable, $description, $photoName, $availability)) {
                $msg = "Listing updated successfully!";
                $editListing = getListingById($conn, $listingId);
            } else {
                $errors['general'] = "Failed to update listing.";
            }
        } else {
            if (createListing($conn, $userId, $title, $category, $type, (float)$price, (float)$refundable, $description, $photoName)) {
                $msg = "New listing published successfully!";
                $_POST = [];
            } else {
                $errors['general'] = "Failed to publish listing.";
            }
        }
    }
}

$myListings = getListingsByUser($conn, $userId);
?>
