<?php
require_once __DIR__ . '/connection.php';

function getStudentProfile($conn, $userId) {
    $sql = "SELECT * FROM users WHERE id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
    return $user;
}

function updateStudentProfile($conn, $userId, $fullName, $phone, $university, $department, $address, $photoName) {
    $sql = "UPDATE users
            SET full_name = ?, phone = ?, university = ?, department = ?, address = ?, profile_photo = ?, is_profile_complete = 1
            WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssi", $fullName, $phone, $university, $department, $address, $photoName, $userId);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function getStudentDashboardStats($conn, $userId) {
    $stats = ['my_listings' => 0, 'sent_requests' => 0, 'received_requests' => 0, 'avg_rating' => 'N/A'];

    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS c FROM listings WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $stats['my_listings'] = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['c'] ?? 0;
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS c FROM requests WHERE buyer_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $stats['sent_requests'] = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['c'] ?? 0;
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS c FROM requests WHERE seller_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $stats['received_requests'] = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['c'] ?? 0;
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($conn, "SELECT ROUND(AVG(rating), 1) AS avg_r FROM reviews WHERE reviewed_user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $avg = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['avg_r'];
    $stats['avg_rating'] = $avg ? $avg . " / 5" : "No ratings yet";
    mysqli_stmt_close($stmt);

    return $stats;
}

function getStudentReviews($conn, $userId) {
    $sql = "SELECT r.rating, r.comment, r.created_at, u.full_name AS reviewer_name
            FROM reviews r
            JOIN users u ON r.reviewer_id = u.id
            WHERE r.reviewed_user_id = ?
            ORDER BY r.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $rows = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $rows[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $rows;
}
?>
