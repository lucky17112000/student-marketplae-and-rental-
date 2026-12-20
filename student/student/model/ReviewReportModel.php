<?php
require_once __DIR__ . '/connection.php';

function hasReviewed($conn, $requestId, $reviewerId) {
    $sql = "SELECT id FROM reviews WHERE request_id = ? AND reviewer_id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $requestId, $reviewerId);
    mysqli_stmt_execute($stmt);
    $exists = mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
    mysqli_stmt_close($stmt);
    return $exists;
}

function createReview($conn, $requestId, $reviewerId, $reviewedUserId, $rating, $comment) {
    $sql = "INSERT INTO reviews (request_id, reviewer_id, reviewed_user_id, rating, comment)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iiiis", $requestId, $reviewerId, $reviewedUserId, $rating, $comment);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function createReport($conn, $reporterId, $targetType, $targetId, $reason) {
    $sql = "INSERT INTO reports (reporter_id, target_type, target_id, reason, status)
            VALUES (?, ?, ?, ?, 'pending')";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isis", $reporterId, $targetType, $targetId, $reason);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
?>
