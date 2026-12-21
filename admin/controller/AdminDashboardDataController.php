<?php

require_once __DIR__ . "/AuthController.php";
require_once __DIR__ . "/../model/read.php";

$stats = [

    "Students" => countRows(
        $conn,
        "SELECT COUNT(*) FROM common_table
         WHERE role IN ('member', 'student')"
    ),

    "Vendors" => countRows(
        $conn,
        "SELECT COUNT(*) FROM common_table
         WHERE role = 'vendor'"
    ),

    "Moderators" => countRows(
        $conn,
        "SELECT COUNT(*) FROM common_table
         WHERE role = 'moderator'"
    ),

    "Blocked Users" => "N/A"

];