<?php
function getCurrentPassword($conn, $table, $email)
{
    $sql = "SELECT password FROM $table WHERE email = '$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row["password"];
    } else {
        return false;
    }
}

function updatepassword($conn, $table, $email, $newPassword)
{
    $sql = "UPDATE $table SET password ='$newPassword' WHERE email ='$email'";
    return $conn->query($sql);
}
