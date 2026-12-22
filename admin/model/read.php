<?php
function readRows($conn, $sql)
{
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}
function countRows($conn, $sql)
{
    return $conn->query($sql)->fetch_row()[0];
}
