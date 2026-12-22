<?php
// /connection
class mydb
{
    public function openConn()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $conn = new mysqli("localhost", "root", "", "campus-marketplace");
        $conn->set_charset("utf8mb4");
        return $conn;
    }

    // /close
    public function closeConn($conn)
    {
        if ($conn instanceof mysqli) $conn->close();
    }
}
