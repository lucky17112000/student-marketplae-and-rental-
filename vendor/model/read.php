
<?php

//!SECTION Read Products
function readProducts($conn, $table, $vendor_id)
{
    $sql = "SELECT * FROM $table
            WHERE vendor_id = '$vendor_id'
            ORDER BY product_id DESC";

    return $conn->query($sql);
}
