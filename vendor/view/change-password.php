<?php
require_once "../controller/PasswordController.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Change Password | Vendor</title>

    <link rel="stylesheet" href="../vendor-style.css">
</head>

<body>

    <header class="site-header">
        <h1 class="site-title">Student Marketplace and Rental</h1>
        <p class="site-tagline">Your Campus, Your Marketplace</p>
        <hr class="header-divider">
    </header>

    <main>

        <h2>Change Password</h2>

        <p>Update Your Vendor Account Password.</p>

        <form action="" method="POST">

            <fieldset>

                <legend>Account Security</legend>

                <p>
                    <label for="current-password">
                        Current Password:
                    </label><br>

                    <input
                        type="password"
                        id="current-password"
                        name="currentPassword"
                        placeholder="Enter Current Password"
                        required>
                </p>

                <p>
                    <label for="new-password">
                        New Password:
                    </label><br>

                    <input
                        type="password"
                        id="new-password"
                        name="newPassword"
                        placeholder="Enter New Password"
                        required>
                </p>

                <p>
                    <label for="confirm-password">
                        Confirm New Password:
                    </label><br>

                    <input
                        type="password"
                        id="confirm-password"
                        name="confirmPassword"
                        placeholder="Confirm New Password"
                        required>
                </p>

            </fieldset>

            <br>

            <button type="submit" name="changePassword">
                Update Password
            </button>

            <button type="reset">
                Clear Form
            </button>

        </form>
        <?php
        if (!empty($message)) {
            echo htmlspecialchars($message);
        }
        ?>

        <p>
            <a href="vendor-dashboard.php">
                Back to Dashboard
            </a>
        </p>

    </main>

</body>

</html>