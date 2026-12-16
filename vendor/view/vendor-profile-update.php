<?php
include "../controller/VendorProfileUpdateController.php";
/** @var array|false $user */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vendor Profile Update | Student Marketplace and Rental</title>

    <link rel="stylesheet" href="../vendor-style.css">
</head>

<body>

    <!-- Header -->
    <header class="site-header">
        <h1 class="site-title">Student Marketplace and Rental</h1>
        <p class="site-tagline">Your Campus, Your Marketplace</p>
        <hr class="header-divider">
    </header>

    <main>

        <h2>Update Vendor Profile</h2>

        <p>Update Your Personal and Business Information.</p>

        <form action="" method="POST" enctype="multipart/form-data">

            <!-- Personal Information -->
            <fieldset>

                <legend>Personal Information</legend>

                <p>
                    <label for="full-name">Full Name:</label><br>

                    <input
                        type="text"
                        id="full-name"
                        name="fullName"
                        placeholder="Enter Your Full Name"
                        value="<?php echo $user['name']; ?>">
                </p>

                <p>
                    <label for="email">Email Address:</label><br>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter Your Email"
                        value="<?php echo $user['email']; ?>">
                </p>

                <p>
                    <label for="phone">Phone Number:</label><br>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="Enter Your Phone Number"
                        value="<?php echo $user['phone']; ?>">
                </p>

                <p>
                    <label for="profile-photo">Profile Photo:</label><br>

                    <input
                        type="file"
                        id="profile-photo"
                        name="myfile"
                        accept=".jpg,.jpeg,.png">
                </p>

            </fieldset>

            <!-- Business Information -->
            <fieldset>

                <legend>Business Information</legend>

                <p>
                    <label for="business-name">Business Name:</label><br>

                    <input
                        type="text"
                        id="business-name"
                        name="businessName"
                        placeholder="Enter Your Business Name"
                        value="<?php echo $user['business_name']; ?>">
                </p>

                <p>
                    <label for="vendor-type">Vendor Type:</label><br>

                    <select id="vendor-type" name="vendorType">

                        <option value="">-- Select Vendor Type --</option>
                        <option value="product-seller">Product Seller</option>
                        <option value="rental-provider">Rental Provider</option>
                        <option value="both">Seller and Rental Provider</option>

                    </select>
                </p>

                <p>
                    <label for="product-category">Product Category:</label><br>

                    <select id="product-category" name="productCategory">

                        <option value="">-- Select Category --</option>
                        <option value="electronics">Electronics</option>
                        <option value="books-notes">Books and Notes</option>
                        <option value="clothing">Clothing</option>
                        <option value="furniture">Furniture</option>
                        <option value="vehicles">Vehicles</option>
                        <option value="accessories">Accessories</option>
                        <option value="others">Others</option>

                    </select>
                </p>

                <p>
                    <label for="address">Business Address:</label><br>

                    <textarea
                        id="address"
                        name="address"
                        rows="4"
                        placeholder="Enter Your Business Address"><?php echo $user['business_address']; ?></textarea>
                </p>

                <p>
                    <label for="description">Business Description:</label><br>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Describe Your Business"><?php echo $user['business_description']; ?></textarea>
                </p>

            </fieldset>

            <br>

            <button type="submit" name="updateProfile">
                Update Profile
            </button>

            <button type="reset">
                Clear Form
            </button>

        </form>

        <p>
            <a href="vendor-dashboard.php">Back to Dashboard</a>
        </p>

    </main>

    <!-- Footer -->
    <footer>
        <hr>
        <p>&copy; 2026 Student Marketplace and Rental</p>
    </footer>

</body>

</html>