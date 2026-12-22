<?php

//!SECTION Create User
// function createUser(
//     $conn,
//     $table,
//     $name,
//     $email,
//     $password,
//     $phone,
//     $student_id,
//     $filename,
//     $business_name,
//     $vendor_type,
//     $product_category,
//     $business_address,
//     $business_description
// ) {
//     $sql = "INSERT INTO $table
//     (
//         name, email, password, phone, student_id, filename,
//         business_name, vendor_type, product_category,
//         business_address, business_description
//     )
//     VALUES
//     (
//         '$name', '$email', '$password', '$phone', '$student_id', '$filename',
//         '$business_name', '$vendor_type', '$product_category',
//         '$business_address', '$business_description'
//     )";

//     return $conn->query($sql);
// }


function createUser(
    $conn,
    $table,
    $name,
    $email,
    $password,
    $phone,
    $student_id,
    $filename,
    $business_name,
    $vendor_type,
    $product_category,
    $business_address,
    $business_description
) {

    // Step 1: Insert into common_table
    $sql = "INSERT INTO common_table (email, password, role)
            VALUES ('$email', '$password', 'vendor')";

    if (!$conn->query($sql)) {
        return false;
    }

    // Step 2: Get generated common user_id
    $user_id = $conn->insert_id;

    // Step 3: Insert into vendor users table
    $sql = "INSERT INTO $table
    (
        common_user_id, name, email, password, phone, student_id,
        filename, business_name, vendor_type, product_category,
        business_address, business_description
    )
    VALUES
    (
        '$user_id', '$name', '$email', '$password', '$phone',
        '$student_id', '$filename', '$business_name', '$vendor_type',
        '$product_category', '$business_address', '$business_description'
    )";

    return $conn->query($sql);
}

/*


CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    vendor_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    product_image VARCHAR(255) NOT NULL,
    status VARCHAR(20) DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (vendor_id)
    REFERENCES users(user_id)
);


*/
function createProduct($conn, $vendor_id, $product_name, $description, $price, $category, $product_image, $status)
{
    $sql = "INSERT INTO products
    (
        vendor_id,
        product_name,
        description,
        price,
        category,
        product_image,
        status
    )
    VALUES
    (
        '$vendor_id',
        '$product_name',
        '$description',
        '$price',
        '$category',
        '$product_image',
        '$status'
    )";

    return $conn->query($sql);
}



/*

CREATE TABLE common_table (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



*/