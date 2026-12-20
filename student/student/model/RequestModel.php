<?php
require_once __DIR__ . '/connection.php';

function createTransactionRequest($conn,$listingId, $buyerId,$sellerId, $type,$startDate, $durationDays) {$sql = "INSERT INTO requests (listing_id, buyer_id, seller_id, request_type, start_date, duration_days, status)
            VALUES (?, ?, ?, ?, ?, ?, 'pending')";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt, "iiissi", $listingId,$buyerId, $sellerId,$type, $startDate,$durationDays);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function hasActiveRequest($conn,$listingId, $buyerId) {$sql = "SELECT id FROM requests
            WHERE listing_id = ? AND buyer_id = ? AND status IN ('pending', 'accepted', 'active', 'returned')
            LIMIT 1";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt, "ii", $listingId,$buyerId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $exists = mysqli_num_rows($res) > 0;
    mysqli_stmt_close($stmt);
    return $exists;
}

function getRequestById($conn, $requestId) {$sql = "SELECT r.*, l.title AS listing_title, l.price, l.refundable_amount
            FROM requests r
            JOIN listings l ON r.listing_id = l.id
            WHERE r.id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt, "i", $requestId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $row;
}

function getSentRequests($conn, $buyerId) {$sql = "SELECT r.*, l.title AS listing_title, l.price, l.refundable_amount, l.photo,
                   u.full_name AS other_name, u.phone AS other_phone
            FROM requests r
            JOIN listings l ON r.listing_id = l.id
            JOIN users u ON r.seller_id = u.id
            WHERE r.buyer_id = ?
            ORDER BY r.created_at DESC";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt, "i", $buyerId);
    mysqli_stmt_execute($stmt);$res = mysqli_stmt_get_result($stmt);$rows = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $rows[] =$row;
    }
    mysqli_stmt_close($stmt);
    return $rows;
}

function getReceivedRequests($conn, $sellerId) {$sql = "SELECT r.*, l.title AS listing_title, l.price, l.refundable_amount, l.photo,
                   u.full_name AS other_name, u.phone AS other_phone
            FROM requests r
            JOIN listings l ON r.listing_id = l.id
            JOIN users u ON r.buyer_id = u.id
            WHERE r.seller_id = ?
            ORDER BY r.created_at DESC";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt, "i", $sellerId);
    mysqli_stmt_execute($stmt);$res = mysqli_stmt_get_result($stmt);$rows = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $rows[] =$row;
    }
    mysqli_stmt_close($stmt);
    return $rows;
}

function updateRequestStatus($conn,$requestId, $status) {$sql = "UPDATE requests SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt, "si", $status,$requestId);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function updateMeetingDetails($conn,$requestId, $place,$time, $paymentMethod) {$sql = "UPDATE requests SET meeting_place = ?, meeting_time = ?, payment_method = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt, "sssi", $place,$time, $paymentMethod,$requestId);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function confirmBuyTransaction($conn, $requestId,$isBuyer) {
    $col =$isBuyer ? "buyer_confirmed" : "seller_confirmed";
    $sql = "UPDATE requests SET $col = 1 WHERE id = ?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt, "i", $requestId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    
    $req = getRequestById($conn,$requestId);
    if ($req && (int)$req['buyer_confirmed'] === 1 && (int)$req['seller_confirmed'] === 1) {
        updateRequestStatus($conn,$requestId, 'completed');
        $stmt2 = mysqli_prepare($conn, "UPDATE listings SET availability = 'unavailable', status = 'completed' WHERE id = ?");
        mysqli_stmt_bind_param($stmt2, "i", $req['listing_id']);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);
        return true;
    }
    return false;
}
?>
