<?php

function checkLogin($conn, $table, $email, $password)
{
    $sql = "SELECT password FROM $table
            WHERE email = '$email'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row["password"])) {
            return true;
        }
    }

    return false;
}
