<?php
class mydb
{
    function openConn()
    {
        $conn = new mysqli("localhost", "root", "", "campus-marketplace");
        $conn->set_charset("utf8mb4");
        return $conn;
    }
    function closeConn($conn)
    {
        $conn->close();
    }
}
