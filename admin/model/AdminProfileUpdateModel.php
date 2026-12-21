<?php

// Profile Update
function updateProfile(
    $conn,
    $id,
    $name,
    $phone,
    $filename
) {
    $id = (int) $id;

    $name = $conn->real_escape_string($name);
    $phone = $conn->real_escape_string($phone);
    $filename = $conn->real_escape_string($filename);

    $sql = "UPDATE admin

            SET
                name = '$name',
                phone = '$phone',
                filename = '$filename'

            WHERE common_user_id = $id";

    return $conn->query($sql);
}
