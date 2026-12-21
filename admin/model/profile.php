<?php

// Profile
function readUser($conn, $id)
{
    $id = (int) $id;

    $sql = "SELECT
                common_table.*,
                admin.admin_id,
                admin.name,
                admin.username,
                admin.phone,
                admin.filename,
                admin.status

            FROM common_table

            INNER JOIN admin

            ON common_table.user_id = admin.common_user_id

            WHERE common_table.user_id = $id

            AND common_table.role = 'admin'";

    $result = $conn->query($sql);

    return $result->fetch_assoc();
}
