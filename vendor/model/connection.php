<?php
class mydb
{
    function openConn()
    {
        return new mysqli("localhost", "root", "", "campus-marketplace");
    }

    //!SECTION database close connection
    function closeConn($conn)
    {
        $conn->close();
    }
}
