
<?php

//!SECTION Delete Product
function deleteProduct($conn, $table, $product_id, $vendor_id)
{
    $sql = "DELETE FROM $table
            WHERE product_id = '$product_id'
            AND vendor_id = '$vendor_id'";

    return $conn->query($sql);
}
