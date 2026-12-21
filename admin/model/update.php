<?php

// Block and Unblock
function changeStatus($conn, $id, $status)
{
    $id = (int) $id;

    if (!in_array($status, ["active", "blocked"], true)) {
        return false;
    }

    $sql = "UPDATE common_table
            SET status = '$status'
            WHERE user_id = $id
            AND role IN (
                'member',
                'student',
                'vendor',
                'moderator'
            )";

    return $conn->query($sql);
}


// Change Role
function changeUserRole($conn, $id, $role)
{
    $id = (int) $id;

    if (!in_array($role, ["member", "student", "vendor", "moderator"], true)) {
        return false;
    }

    $sql = "UPDATE common_table
            SET role = '$role'
            WHERE user_id = $id
            AND role IN (
                'member',
                'student',
                'vendor',
                'moderator'
            )";

    if ($conn->query($sql)) {
        return $conn->affected_rows;
    }

    return false;
}
