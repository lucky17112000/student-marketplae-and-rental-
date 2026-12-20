<?php
require_once __DIR__ . '/AuthController.php';
requireStudentLogin();
require_once __DIR__ . '/../model/ListingModel.php';
require_once __DIR__ . '/../model/RequestModel.php';
require_once __DIR__ . '/../model/ReviewReportModel.php';
require_once __DIR__ . '/../model/StudentProfileModel.php';

$userId = (int)$_SESSION['user_id'];
$listingId = isset($_GET['id']) && ctype_digit($_GET['id']) ? (int)$_GET['id'] : 0;
$listing = $listingId > 0 ? getListingById($conn, $listingId) : null;

$msg = "";
$err = "";
$sellerReviews = $listing ? getStudentReviews($conn, (int)$listing['user_id']) : [];

if ($listing && $_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST['action'] ?? '';

    
    if ($action === 'send_request') {
        if ((int)$listing['user_id'] === $userId) {
            $err = "You cannot send a request to your own listing.";
        } elseif (hasActiveRequest($conn, $listingId, $userId)) {
            $err = "You already have an active request for this item.";
        } else {
            $reqType = $listing['listing_type'] === 'rent' ? 'rent' : 'buy';
            $startDate = null;
            $duration = null;

            if ($reqType === 'rent') {
                $startDate = trim($_POST['start_date'] ?? '');
                $duration  = (int)($_POST['duration_days'] ?? 0);
                if (empty($startDate)) {
                    $err = "Please select a rental start date.";
                } elseif ($duration < 1 || $duration > 365) {
                    $err = "Rental duration must be between 1 and 365 days.";
                }
            }

            if (empty($err)) {
                if (createTransactionRequest($conn, $listingId, $userId, (int)$listing['user_id'], $reqType, $startDate, $duration)) {
                    $msg = ucfirst($reqType) . " request sent successfully! Track it in My Requests.";
                } else {
                    $err = "Failed to send request.";
                }
            }
        }
    }

    
    if ($action === 'report') {
        $targetType = $_POST['target_type'] ?? 'listing';
        $reason = trim($_POST['reason'] ?? '');
        $targetId = ($targetType === 'user') ? (int)$listing['user_id'] : $listingId;

        if (!in_array($targetType, ['listing', 'user'])) {
            $err = "Invalid report target.";
        } elseif (strlen($reason) < 8) {
            $err = "Please provide a clear reason (at least 8 characters).";
        } else {
            if (createReport($conn, $userId, $targetType, $targetId, $reason)) {
                $msg = "Report submitted to Moderator for review. Thank you!";
            } else {
                $err = "Could not submit report.";
            }
        }
    }
}
?>
