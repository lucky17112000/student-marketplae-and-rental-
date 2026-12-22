<?php

// Change Password
function updatePassword($conn, $id, $password)
{
    $id = (int) $id;

    $password = $conn->real_escape_string($password);

    $sql = "UPDATE common_table

            INNER JOIN admin

            ON common_table.user_id = admin.common_user_id

            SET
                common_table.password = '$password',
                admin.password = '$password'

            WHERE common_table.user_id = $id

            AND common_table.role = 'admin'";

    return $conn->query($sql);
}