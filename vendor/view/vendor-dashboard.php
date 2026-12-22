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

    <title>Vendor Dashboard - Student Marketplace</title>

    <link rel="stylesheet" href="../vendor-style.css">
</head>

<body class="vendor-dashboard-body">

    <div class="vendor-dashboard-container">

        <!-- Sidebar -->
        <aside class="vendor-sidebar">

            <div class="sidebar-brand">
                <h2>Student Marketplace</h2>
                <p>Vendor Panel</p>
            </div>

            <nav class="sidebar-navigation">

                <a href="vendor-dashboard.php" class="sidebar-link active">
                    <span>▣</span>
                    Dashboard
                </a>

                <a href="add-product.php" class="sidebar-link">
                    <span>＋</span>
                    Add Product
                </a>

                <a href="my-products.php" class="sidebar-link">
                    <span>▤</span>
                    My Products
                </a>

                <a href="vendor-profile.php" class="sidebar-link">
                    <span>◉</span>
                    View Profile
                </a>

                <a href="change-password.php" class="sidebar-link">
    <span>🔒</span>
    Change Password
</a>

            </nav>

            <div class="sidebar-bottom">

                <a href="../controller/LogoutController.php"
                    class="sidebar-link logout-link">
                    <span>↪</span>
                    Logout
                </a>

            </div>

        </aside>


        <!-- Main Dashboard -->
        <main class="vendor-dashboard-main">

            <!-- Top Header -->
            <header class="dashboard-topbar">

                <div>
                    <h1>Vendor Dashboard</h1>
                    <p>Manage your marketplace activities.</p>
                </div>

                <div class="dashboard-user">

                    <span class="dashboard-user-icon">V</span>

                    <div>
                        <strong>Vendor</strong>
                        <p>
                            <?php echo htmlspecialchars($_SESSION["email"]); ?>
                        </p>
                    </div>

                </div>

            </header>


            <!-- Welcome Section -->
            <section class="dashboard-welcome">

                <h2>Welcome to Vendor Dashboard!</h2>

                <p>
                    Manage your products, update your listings
                    and control your vendor profile from here.
                </p>

            </section>


            <!-- Getting Started Section -->
            <section class="vendor-guide-section">

                <h2>Getting Started</h2>

                <p class="vendor-section-description">
                    Follow these simple steps to manage your marketplace business.
                </p>

                <div class="vendor-guide-cards">

                    <!-- Step 1 -->
                    <div class="vendor-guide-card">

                        <div class="vendor-guide-icon guide-add-icon">
                            ＋
                        </div>

                        <span class="vendor-step">STEP 01</span>

                        <h3>Add Your Products</h3>

                        <p>
                            Create product listings by providing
                            product names, descriptions, prices
                            and relevant details.
                        </p>

                    </div>


                    <!-- Step 2 -->
                    <div class="vendor-guide-card">

                        <div class="vendor-guide-icon guide-image-icon">
                            ▧
                        </div>

                        <span class="vendor-step">STEP 02</span>

                        <h3>Upload Product Images</h3>

                        <p>
                            Use clear and relevant images to help
                            students understand your products.
                        </p>

                    </div>


                    <!-- Step 3 -->
                    <div class="vendor-guide-card">

                        <div class="vendor-guide-icon guide-manage-icon">
                            ✓
                        </div>

                        <span class="vendor-step">STEP 03</span>

                        <h3>Manage Your Listings</h3>

                        <p>
                            Review your products and keep their
                            availability and information updated.
                        </p>

                    </div>

                </div>

            </section>


            <!-- Product Listing Tips -->
            <section class="vendor-tips-section">

                <h2>Product Listing Tips</h2>

                <div class="vendor-tips-grid">

                    <div class="vendor-tip-card">

                        <div class="vendor-tip-icon">📸</div>

                        <div>
                            <h3>Use Clear Images</h3>

                            <p>
                                Upload clear and appropriate product
                                images to make your listings attractive.
                            </p>
                        </div>

                    </div>


                    <div class="vendor-tip-card">

                        <div class="vendor-tip-icon">📝</div>

                        <div>
                            <h3>Write Accurate Descriptions</h3>

                            <p>
                                Include important product details
                                so students can understand what you offer.
                            </p>
                        </div>

                    </div>


                    <div class="vendor-tip-card">

                        <div class="vendor-tip-icon">💰</div>

                        <div>
                            <h3>Set Reasonable Prices</h3>

                            <p>
                                Provide clear and reasonable prices
                                for your products and rental items.
                            </p>
                        </div>

                    </div>


                    <div class="vendor-tip-card">

                        <div class="vendor-tip-icon">🔄</div>

                        <div>
                            <h3>Update Availability</h3>

                            <p>
                                Keep product availability information
                                accurate and up to date.
                            </p>
                        </div>

                    </div>

                </div>

            </section>


            <!-- Marketplace Guidelines -->
            <section class="vendor-guidelines-section">

                <div class="guidelines-content">

                    <div class="guidelines-icon">
                        ✓
                    </div>

                    <div>

                        <h2>Marketplace Guidelines</h2>

                        <p>
                            Build trust with other students by providing
                            accurate product information, maintaining
                            professional listings and following
                            responsible marketplace practices.
                        </p>

                    </div>

                </div>

            </section>


            <!-- Quick Information -->
            <section class="dashboard-information">

                <h2>Quick Information</h2>

                <div class="dashboard-info-box">

                    <p>
                        <strong>Logged in Email:</strong>
                        <?php echo htmlspecialchars($_SESSION["email"]); ?>
                    </p>

                    <p>
                        <strong>Account Type:</strong>
                        Vendor
                    </p>

                    <p>
                        <strong>Platform:</strong>
                        Student Marketplace and Rental
                    </p>

                </div>

            </section>

        </main>

    </div>

</body>

</html>