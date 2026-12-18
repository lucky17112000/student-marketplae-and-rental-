<?php

//!SECTION Create User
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
    $sql = "INSERT INTO $table
    (
        name, email, password, phone, student_id, filename,
        business_name, vendor_type, product_category,
        business_address, business_description
    )
    VALUES
    (
        '$name', '$email', '$password', '$phone', '$student_id', '$filename',
        '$business_name', '$vendor_type', '$product_category',
        '$business_address', '$business_description'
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

DROP TABLE IF EXISTS users;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,

    -- User Information
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    student_id VARCHAR(20),

    -- Profile Information
    filename VARCHAR(255) NOT NULL,

    -- Business Information
    business_name VARCHAR(150),
    vendor_type VARCHAR(30),
    product_category VARCHAR(50),
    business_address TEXT,
    business_description TEXT,

    -- Registration Date
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



*/