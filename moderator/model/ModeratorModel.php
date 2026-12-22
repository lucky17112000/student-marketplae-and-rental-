<?php

// /read
function getUser($conn, $id)
{
    $sql = "SELECT u.user_id, u.email, u.password, u.role, p.name, p.username, p.phone, p.status, p.department, p.student_id
            FROM `campus-marketplace`.common_table u
            LEFT JOIN moderator_profiles p ON u.user_id = p.user_id
            WHERE u.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// /register
function registerModerator($conn, $name, $username, $email, $phone, $department, $studentId, $password)
{
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $conn->begin_transaction();

    try {
        $sql = "INSERT INTO `campus-marketplace`.common_table (email, password, role)
                VALUES (?, ?, 'moderator')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $email, $hash);
        $stmt->execute();

        $id = $conn->insert_id;
        $sql = "INSERT INTO moderator_profiles (user_id, name, username, phone, department, student_id, status)
                VALUES (?, ?, ?, ?, ?, ?, 'active')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssss", $id, $name, $username, $phone, $department, $studentId);
        $stmt->execute();

        $conn->commit();
        return $id;
    } catch (Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}

// /login
function findModerator($conn, $email)
{
    $sql = "SELECT c.user_id, c.email, c.password, c.role, p.status FROM `campus-marketplace`.common_table c JOIN moderator_profiles p ON p.user_id = c.user_id WHERE c.email = ? AND c.role = 'moderator'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// /profile
function updateProfile($conn, $id, $name, $phone, $department, $studentId)
{
    $conn->begin_transaction();

    try {
        $sql = "UPDATE moderator_profiles SET name = ?, phone = ?, department = ?, student_id = ?
                WHERE user_id = ? AND status = 'active'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $name, $phone, $department, $studentId, $id);
        $stmt->execute();

        $conn->commit();
    } catch (Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}

// /password
function updatePassword($conn, $id, $password)
{
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE `campus-marketplace`.common_table SET password = ?
            WHERE user_id = ? AND role = 'moderator'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $hash, $id);
    $stmt->execute();
}

// /users
function getUsers($conn)
{
    $sql = "SELECT c.user_id, COALESCE(vp.name, c.email) AS name, c.email, c.role, 'active' AS status,
                   COALESCE(v.verification_status, 'pending') AS verification_status
            FROM `campus-marketplace`.common_table c
            LEFT JOIN `campus-marketplace`.users vp ON vp.common_user_id = c.user_id
            LEFT JOIN user_verifications v ON c.user_id = v.user_id
            WHERE c.role IN ('member', 'vendor')
            ORDER BY c.user_id DESC";
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// /verify
function verifyUser($conn, $target, $id, $status)
{
    $sql = "INSERT INTO user_verifications (user_id, moderator_id, verification_status)
            SELECT user_id, ?, ? FROM `campus-marketplace`.common_table
            WHERE user_id = ? AND role IN ('member', 'vendor')
            ON DUPLICATE KEY UPDATE moderator_id = VALUES(moderator_id),
            verification_status = VALUES(verification_status)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isi", $id, $status, $target);
    $stmt->execute();
    return $stmt->affected_rows;
}

// /listings
function getListings($conn)
{
    $sql = "SELECT p.product_id, p.product_name, p.description, p.price,
                   u.name AS owner,
                   COALESCE(r.review_status, 'pending') AS review_status
            FROM `campus-marketplace`.products p
            JOIN `campus-marketplace`.users u ON u.common_user_id = p.vendor_id
            LEFT JOIN product_reviews r ON p.product_id = r.product_id
            ORDER BY p.product_id DESC";
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// /review
function reviewListing($conn, $target, $id, $status)
{
    $sql = "INSERT INTO product_reviews (product_id, moderator_id, review_status)
            SELECT product_id, ?, ? FROM `campus-marketplace`.products WHERE product_id = ?
            ON DUPLICATE KEY UPDATE moderator_id = VALUES(moderator_id),
            review_status = VALUES(review_status)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isi", $id, $status, $target);
    $stmt->execute();
    return $stmt->affected_rows;
}

// /reports
function getReports($conn)
{
    $sql = "SELECT r.*, a.email AS reporter, b.email AS reported
            FROM reports r
            LEFT JOIN `campus-marketplace`.common_table a ON r.reporter_id = a.user_id
            LEFT JOIN `campus-marketplace`.common_table b ON r.reported_user_id = b.user_id
            ORDER BY r.report_id DESC";
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// /resolve
function resolveReport($conn, $target, $status, $resolution)
{
    $sql = "UPDATE reports SET status = ?, resolution = ? WHERE report_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $status, $resolution, $target);
    $stmt->execute();
    return $stmt->affected_rows;
}

// /log
function addLog($conn, $id, $action, $details = "")
{
    $sql = "INSERT INTO moderation_logs (moderator_id, action, details)
            VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $id, $action, $details);
    $stmt->execute();
}

// /history
function getLogs($conn, $id)
{
    $sql = "SELECT * FROM moderation_logs WHERE moderator_id = ?
            ORDER BY log_id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
