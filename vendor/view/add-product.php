<?php
session_start();

if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product | Campus Marketplace</title>

    <link rel="stylesheet" href="../vendor-style.css">
</head>

<body>

    <!-- Header -->
    <header class="site-header">

        <h1 class="site-title">Campus Marketplace</h1>

        <p class="site-tagline">
            Add your product to the marketplace
        </p>

        <div class="header-divider"></div>

    </header>

    <!-- Main Content -->
    <main class="product-page">

        <a href="vendor-profile.php" class="product-back-link">
            &larr; Back to Profile
        </a>

        <h2>Add New Product</h2>

        <p class="product-subtitle">
            Fill in the information below to list your product.
        </p>

        <form
            action="../controller/ProductController.php"
            method="POST"
            enctype="multipart/form-data">

            <fieldset>

                <legend>Product Information</legend>

                <!-- Product Name -->
                <p class="product-form-group">

                    <label for="product_name">
                        Product Name <span class="product-required">*</span>
                    </label>

                    <input
                        type="text"
                        id="product_name"
                        name="product_name"
                        placeholder="Enter product name"
                        required>

                </p>

                <!-- Description -->
                <p class="product-form-group">

                    <label for="description">
                        Product Description <span class="product-required">*</span>
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Describe your product..."
                        required></textarea>

                </p>

                <!-- Price -->
                <p class="product-form-group">

                    <label for="price">
                        Price (BDT) <span class="product-required">*</span>
                    </label>

                    <input
                        type="number"
                        id="price"
                        name="price"
                        placeholder="Enter product price"
                        min="0.01"
                        step="0.01"
                        required>

                </p>

                <!-- Category -->
                <p class="product-form-group">

                    <label for="category">
                        Product Category <span class="product-required">*</span>
                    </label>

                    <select id="category" name="category" required>

                        <option value="">Select Category</option>
                        <option value="electronics">Electronics</option>
                        <option value="books-notes">Books & Notes</option>
                        <option value="clothing">Clothing</option>
                        <option value="furniture">Furniture</option>
                        <option value="vehicles">Vehicles</option>
                        <option value="accessories">Accessories</option>
                        <option value="others">Others</option>

                    </select>

                </p>

                <!-- Product Image -->
                <p class="product-form-group">

                    <label for="product_image">
                        Product Image <span class="product-required">*</span>
                    </label>

                    <input
                        type="file"
                        id="product_image"
                        name="product_image"
                        accept="image/jpeg,image/png"
                        required>

                    <small class="product-help-text">
                        Allowed formats: JPG, JPEG, PNG. Maximum size: 10 MB.
                    </small>

                </p>

                <!-- Availability Status -->
                <p class="product-form-group">

                    <label for="status">
                        Product Availability <span class="product-required">*</span>
                    </label>

                    <select id="status" name="status" required>

                        <option value="available">Available</option>
                        <option value="unavailable">Unavailable</option>

                    </select>

                </p>

                <!-- Submit Button -->
                <p>

                    <button
                        type="submit"
                        name="create_product"
                        class="product-submit-btn">
                        Create Product
                    </button>

                </p>

            </fieldset>

        </form>

    </main>

    <!-- Footer -->
    <footer>

        <hr>

        <p>Campus Marketplace & Rental</p>

        <p>
            Buy, Sell and Rent within your Campus.
        </p>

        <p>&copy; 2026 Campus Marketplace. All rights reserved.</p>

    </footer>

</body>

</html>