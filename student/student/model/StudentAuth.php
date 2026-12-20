<?php
require_once __DIR__ . '/connection.php';

function findDuplicateStudent($conn, $email, $studentId) {
    $sql = "SELECT email, student_id FROM users WHERE email = ? OR student_id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $email, $studentId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row;
}

function registerStudent($conn, $name, $sid, $uni, $email, $phone, $hashedPassword) {
    $role = 'student';
    $sql = "INSERT INTO users (full_name, student_id, university, email, phone, password, role)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssss", $name, $sid, $uni, $email, $phone, $hashedPassword, $role);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function getStudentByEmail($conn, $email) {
    $sql = "SELECT * FROM users WHERE email = ? AND role = 'student' LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $user;
}
?>
