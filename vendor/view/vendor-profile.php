<?php
require_once "../controller/ProfileController.php";

/** @var array|false $user */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Profile</title>
    <link rel="stylesheet" href="../vendor-style.css">
</head>

<body>

    <header class="site-header">
        <h1 class="site-title">Student Marketplace and Rental</h1>
        <p class="site-tagline">Your Campus, Your Marketplace</p>
        <hr class="header-divider">
    </header>

    <main>

        <h2>Vendor Profile</h2>

        <?php if ($user !== false) { ?>

            <fieldset>
                <legend>Personal Information</legend>

                <p>
                    <strong>Profile Photo:</strong><br>

                    <img
                        src="../uploads/<?php echo htmlspecialchars($user['filename']); ?>"
                        alt="Vendor Profile Photo"
                        width="150"
                        height="150">
                </p>

                <p><strong>Name:</strong>
                    <?php echo htmlspecialchars($user['name']); ?>
                </p>

                <p><strong>Email:</strong>
                    <?php echo htmlspecialchars($user['email']); ?>
                </p>

                <p><strong>Phone:</strong>
                    <?php echo htmlspecialchars($user['phone']); ?>
                </p>

                <p><strong>Student ID:</strong>
                    <?php echo htmlspecialchars($user['student_id']); ?>
                </p>

            </fieldset>

            <fieldset>
                <legend>Business Information</legend>

                <p><strong>Business Name:</strong>
                    <?php echo htmlspecialchars($user['business_name']); ?>
                </p>

                <p><strong>Vendor Type:</strong>
                    <?php echo htmlspecialchars($user['vendor_type']); ?>
                </p>

                <p><strong>Product Category:</strong>
                    <?php echo htmlspecialchars($user['product_category']); ?>
                </p>

                <p><strong>Business Address:</strong>
                    <?php echo htmlspecialchars($user['business_address']); ?>
                </p>

                <p><strong>Description:</strong>
                    <?php echo htmlspecialchars($user['business_description']); ?>
                </p>

            </fieldset>

        <?php } else { ?>

            <p>User profile not found.</p>

        <?php } ?>

        <br>

        <a href="vendor-dashboard.php">Back to Dashboard</a>

    </main>

</body>

</html>