<?php

 
function createAdmin($conn, $data)
{
    $name = trim($data["fullName"]);
    $username = trim($data["username"]);
    $email = trim($data["email"]);
    $phone = trim($data["phone"]);
    $password = password_hash($data["password"], PASSWORD_DEFAULT);
 
    // Step 1: Insert into common_table
    $sql = "INSERT INTO common_table (email, password, role)
            VALUES ('$email', '$password', 'admin')";
 
    if (!$conn->query($sql)) {
        return false;
    }
 
    // Step 2: Get common user ID
    $user_id = $conn->insert_id;
 
    // Step 3: Insert into admin table
    $sql = "INSERT INTO admin
            (common_user_id, name, username, email, phone, password, filename, role, status)
 
            VALUES
            ('$user_id', '$name', '$username', '$email', '$phone',
            '$password', '', 'admin', 'active')";
 
    return $conn->query($sql);
}
