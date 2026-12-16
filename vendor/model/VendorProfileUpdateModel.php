<?php
function updateVendorProfile(
    $conn,
    $table,
    $name,
    $phone,
    $businessName,
    $vendorType,
    $productCategory,
    $address,
    $description,
    $filename,
    $oldEmail
) {
    $sql = "UPDATE $table SET
name = IF('$name' = '', name, '$name'),
phone = IF('$phone' = '', phone, '$phone'),
business_name = IF('$businessName' = '', business_name, '$businessName'),
vendor_type = IF('$vendorType' = '', vendor_type, '$vendorType'),
product_category = IF('$productCategory' = '', product_category, '$productCategory'),
business_address = IF('$address' = '', business_address, '$address'),
business_description = IF('$description' = '', business_description, '$description'),
filename = IF('$filename' = '', filename, '$filename')
WHERE email = '$oldEmail'";

    return $conn->query($sql);
}
