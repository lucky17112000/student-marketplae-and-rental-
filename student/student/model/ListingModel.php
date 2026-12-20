<?php
require_once __DIR__ . '/connection.php';

function createListing($conn, $userId, $title, $category, $type, $price, $refundable, $desc, $photo) {
    $sql = "INSERT INTO listings (user_id, title, category, listing_type, price, refundable_amount, description, photo, availability, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'available', 'published')";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isssddss", $userId, $title, $category, $type, $price, $refundable, $desc, $photo);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function getListingsByUser($conn, $userId) {
    $sql = "SELECT * FROM listings WHERE user_id = ? ORDER BY created_at DESC";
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

function getListingById($conn, $listingId) {
    $sql = "SELECT l.*, u.full_name AS seller_name, u.university, u.department, u.phone AS seller_phone
            FROM listings l
            JOIN users u ON l.user_id = u.id
            WHERE l.id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $listingId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
    return $row;
}

function updateListing($conn, $listingId, $userId, $title, $category, $type, $price, $refundable, $desc, $photo, $availability) {
    $sql = "UPDATE listings
            SET title = ?, category = ?, listing_type = ?, price = ?, refundable_amount = ?, description = ?, photo = ?, availability = ?
            WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssddsssii", $title, $category, $type, $price, $refundable, $desc, $photo, $availability, $listingId, $userId);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function deleteListing($conn, $listingId, $userId) {
    $sql = "DELETE FROM listings WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $listingId, $userId);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function searchPublishedListings($conn, $keyword = '', $type = '', $category = '') {
    $sql = "SELECT l.*, u.full_name AS seller_name, u.university
            FROM listings l
            JOIN users u ON l.user_id = u.id
            WHERE l.status = 'published' AND l.availability = 'available'";
    $types = "";
    $params = [];

    if ($keyword !== '') {
        $sql .= " AND (l.title LIKE ? OR l.description LIKE ?)";
        $like = "%" . $keyword . "%";
        $types .= "ss";
        $params[] = $like;
        $params[] = $like;
    }
    if ($type === 'sell' || $type === 'rent') {
        $sql .= " AND l.listing_type = ?";
        $types .= "s";
        $params[] = $type;
    }
    if ($category !== '') {
        $sql .= " AND l.category = ?";
        $types .= "s";
        $params[] = $category;
    }

    $sql .= " ORDER BY l.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    if ($types !== "") {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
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
