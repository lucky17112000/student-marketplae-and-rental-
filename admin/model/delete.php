<?php

// Delete User
function deleteUser($conn, $id)
{
    $id = (int) $id;

    $conn->begin_transaction();

    try {

        // Check User
        $sql = "SELECT user_id
                FROM common_table
                WHERE user_id = $id
                AND role IN (
                    'member',
                    'student',
                    'vendor',
                    'moderator'
                )
                FOR UPDATE";

        $result = $conn->query($sql);

        if ($result->num_rows == 0) {

            $conn->rollback();

            return false;
        }


        // Delete Moderator Profile
        $sql = "DELETE FROM moderator_profiles
                WHERE user_id = $id";

        $conn->query($sql);


        // Delete Student or Vendor Profile
        $sql = "DELETE FROM users
                WHERE common_user_id = $id";

        $conn->query($sql);


        // Delete Common Account
        $sql = "DELETE FROM common_table
                WHERE user_id = $id";

        $conn->query($sql);


        $deleted = $conn->affected_rows;

        $conn->commit();

        return $deleted;

    }

    catch (mysqli_sql_exception $e) {

        $conn->rollback();

        throw $e;
    }
}