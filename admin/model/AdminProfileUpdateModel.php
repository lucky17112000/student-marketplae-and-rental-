<?php

// /profile update
function updateProfile($conn, $id, $name, $phone, $filename)
{
    $stmt = $conn->prepare("UPDATE users SET name=?,phone=?,filename=? WHERE user_id=? AND role='admin'");
    $stmt->bind_param("sssi", $name, $phone, $filename, $id);
    return $stmt->execute();
}
