<?php
include "../controller/ReadProductController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Products | Campus Marketplace</title>

    <link rel="stylesheet" href="../vendor-style.css">
</head>

<body>

    <!-- Header -->
    <header class="site-header">

        <h1 class="site-title">Campus Marketplace</h1>

        <p class="site-tagline">
            Manage Your Products
        </p>

        <div class="header-divider"></div>

    </header>

    <!-- Main Content -->
    <main class="my-products-page">

        <div class="products-heading">

            <div>
                <h2>My Products</h2>

                <p class="product-subtitle">
                    View and manage your listed products.
                </p>
            </div>

            <a href="add-product.php" class="add-product-link">
                + Add New Product
            </a>

        </div>

        <!-- Product List -->
        <section class="products-list">

            <?php if ($products && $products->num_rows > 0) { ?>

                <?php while ($row = $products->fetch_assoc()) { ?>

                    <!-- Product Card -->
                    <div class="product-card">

                        <!-- Product Image -->
                        <div class="product-image">

                            <img
                                src="../uploads/<?php echo htmlspecialchars($row["product_image"]); ?>"
                                alt="<?php echo htmlspecialchars($row["product_name"]); ?>">

                        </div>

                        <!-- Product Information -->
                        <div class="product-details">

                            <h3>
                                <?php echo htmlspecialchars($row["product_name"]); ?>
                            </h3>

                            <p class="product-description">
                                <?php echo htmlspecialchars($row["description"]); ?>
                            </p>

                            <p class="product-price">
                                Price: ৳<?php echo htmlspecialchars($row["price"]); ?>
                            </p>

                            <p class="product-category">
                                Category: <?php echo htmlspecialchars($row["category"]); ?>
                            </p>

                            <span class="product-status">
                                <?php echo htmlspecialchars($row["status"]); ?>
                            </span>

                            <!-- Product Actions -->
                            <div class="product-actions">

                                <a
                                    href="edit-product.php"
                                    class="edit-product-btn">
                                    Edit
                                </a>

                                <form action="../controller/DeleteProductController.php"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this product?');">

                                    <input type="hidden"
                                        name="product_id"
                                        value="<?php echo $row['product_id']; ?>">

                                    <button type="submit" class="delete-product-btn">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p class="empty-products">
                    You have not added any products yet.
                </p>

            <?php } ?>

        </section>

    </main>

    <!-- Footer -->
    <footer>

        <hr>

        <p>Campus Marketplace & Rental</p>

        <p>Buy, Sell and Rent within your Campus.</p>

        <p>&copy; 2026 Campus Marketplace. All rights reserved.</p>

    </footer>

</body>

</html>

<?php
$mydb->closeConn($conobj);
?>