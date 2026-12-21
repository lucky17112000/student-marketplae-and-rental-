<?php

require_once __DIR__ . "/AuthController.php";
require_once __DIR__ . "/../model/read.php";

$role = $_GET["role"] ?? "all";

$sql = "SELECT
            user_id,
            email,
            role,
            'N/A' AS name,
            'N/A' AS status

        FROM common_table";

$queries = [

    "all" => "$sql WHERE role IN
              ('member', 'student', 'vendor', 'moderator')",

    "member" => "$sql WHERE role IN
                 ('member', 'student')",

    "vendor" => "$sql WHERE role = 'vendor'",

    "moderator" => "$sql WHERE role = 'moderator'"

];

if (!is_string($role) || !isset($queries[$role])) {
    $role = "all";
}

$rows = readRows($conn, $queries[$role]);
