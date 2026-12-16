<?php
function getUserProfile($conn, $table, $email)
{
    $sql = "SELECT * FROM $table
            WHERE email = '$email'";

    $result = $conn->query($sql);
    if ($result->num_rows > 0) return $result->fetch_assoc();
    else return false;
}
