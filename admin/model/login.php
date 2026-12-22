<?php
 
// Login
 
function readAdmin($conn, $email)

{

    $sql = "SELECT common_table.*, admin.admin_id, admin.status

            FROM common_table

            INNER JOIN admin

            ON common_table.user_id = admin.common_user_id

            WHERE common_table.email = ?

            AND common_table.role = 'admin'";
 
    $stmt = $conn->prepare($sql);
 
    $stmt->bind_param("s", $email);
 
    $stmt->execute();
 
    return $stmt->get_result()->fetch_assoc();

}
 
?>
 