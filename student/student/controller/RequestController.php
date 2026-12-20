<?php
require_once __DIR__ . '/AuthController.php';
requireStudentLogin();
require_once __DIR__ . '/../model/RequestModel.php';
require_once __DIR__ . '/../model/ReviewReportModel.php';

$userId = (int)$_SESSION['user_id'];
$msg = "";
$err = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST['action'] ?? '';
    $reqId  = (int)($_POST['request_id'] ?? 0);
    $req    = $reqId > 0 ? getRequestById($conn, $reqId) : null;

    if (!$req || ((int)$req['buyer_id'] !== $userId && (int)$req['seller_id'] !== $userId)) {
        $err = "Unauthorized or invalid request.";
    } else {
        $isSeller = ((int)$req['seller_id'] === $userId);
        $isBuyer  = ((int)$req['buyer_id'] === $userId);

       
        if ($action === 'accept' && $isSeller && $req['status'] === 'pending') {
            updateRequestStatus($conn, $reqId, 'accepted');
            $msg = "Request accepted! Now set Meeting Place & Time.";
        } elseif ($action === 'reject' && $isSeller && $req['status'] === 'pending') {
            updateRequestStatus($conn, $reqId, 'rejected');
            $msg = "Request rejected.";
        }

    
        elseif ($action === 'set_meeting' && $req['status'] === 'accepted') {
            $place   = trim($_POST['meeting_place'] ?? '');
            $time    = trim($_POST['meeting_time'] ?? '');
            $payment = $_POST['payment_method'] ?? '';
            $validPay = ['Cash', 'bKash', 'Nagad', 'Other'];

            if (strlen($place) < 3) {
                $err = "Meeting place must be at least 3 characters.";
            } elseif (empty($time)) {
                $err = "Please choose meeting date & time.";
            } elseif (!in_array($payment, $validPay)) {
                $err = "Select a valid payment method.";
            } else {
                $mysqlTime = str_replace('T', ' ', $time);
                updateMeetingDetails($conn, $reqId, $place, $mysqlTime, $payment);
                $msg = "Meeting place, time & payment method saved!";
            }
        }

     
        elseif ($action === 'confirm_buy' && $req['request_type'] === 'buy' && $req['status'] === 'accepted') {
            if (empty($req['meeting_place']) || empty($req['payment_method'])) {
                $err = "Set meeting place, time, and payment method before confirming handover.";
            } else {
                $done = confirmBuyTransaction($conn, $reqId, $isBuyer);
                $msg = $done
                    ? "Both confirmed! Buy/Sell Transaction Completed. You can now give a rating & review."
                    : "Your confirmation is saved. Waiting for the other party to confirm.";
            }
        }

       
        elseif ($action === 'start_rental' && $req['request_type'] === 'rent' && $isSeller && $req['status'] === 'accepted') {
            if (empty($req['meeting_place']) || empty($req['payment_method'])) {
                $err = "Set meeting place, time, and payment method before handover.";
            } else {
                updateRequestStatus($conn, $reqId, 'active');
                $msg = "Item handed over! Rental is now ACTIVE.";
            }
        }

    
        elseif ($action === 'mark_returned' && $req['request_type'] === 'rent' && $isBuyer && $req['status'] === 'active') {
            updateRequestStatus($conn, $reqId, 'returned');
            $msg = "Marked as returned. Waiting for owner to check condition and refund refundable amount.";
        }

        
        elseif ($action === 'complete_rental' && $req['request_type'] === 'rent' && $isSeller && $req['status'] === 'returned') {
            updateRequestStatus($conn, $reqId, 'completed');
            $msg = "Return verified & refundable amount returned! Rental Completed. You can now submit a review.";
        }

        
        elseif ($action === 'submit_review' && $req['status'] === 'completed') {
            $rating  = (int)($_POST['rating'] ?? 0);
            $comment = trim($_POST['comment'] ?? '');
            $reviewedUserId = $isBuyer ? (int)$req['seller_id'] : (int)$req['buyer_id'];

            if (hasReviewed($conn, $reqId, $userId)) {
                $err = "You have already reviewed this transaction.";
            } elseif ($rating < 1 || $rating > 5) {
                $err = "Rating must be between 1 and 5.";
            } elseif (strlen($comment) < 3) {
                $err = "Please write a short review comment.";
            } else {
                if (createReview($conn, $reqId, $userId, $reviewedUserId, $rating, $comment)) {
                    $msg = "Thank you! Your rating & review has been published on their profile.";
                } else {
                    $err = "Could not save review.";
                }
            }
        }
    }
}

$receivedRequests = getReceivedRequests($conn, $userId);
$sentRequests     = getSentRequests($conn, $userId);
?>
