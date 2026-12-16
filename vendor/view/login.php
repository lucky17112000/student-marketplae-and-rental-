<?php
require_once "../controller/LoginController.php";
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Vendor Login | Student Marketplace and Rental</title>

    <link rel="stylesheet" href="../vendor-style.css" />
</head>

<body>

    <!-- Header -->
    <header class="site-header">
        <h1 class="site-title">Student Marketplace and Rental</h1>
        <p class="site-tagline">Your Campus, Your Marketplace</p>
        <hr class="header-divider" />
    </header>

    <!-- Login Section -->
    <main>

        <h2>Vendor Login</h2>

        <p>
            Welcome Back! Login To Manage Your Products and Rental Services.
        </p>

        <form action="" method="POST">

            <!-- Account Information -->
            <fieldset>

                <legend>Account Information</legend>

                <span class="card-tooltip" title="Enter your login credentials">?</span>

                <!-- Email -->
                <p>
                    <label for="email">Email Address:</label><br />

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter Your Registered Email"
                        required />

                    <span id="emailError" class="error-message"></span>
                </p>

                <!-- Password -->
                <p>
                    <label for="password">Password:</label><br />

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter Your Password"
                        required />

                    <span id="passwordError" class="error-message"></span>
                </p>

            </fieldset>

            <br />

            <!-- Login Button -->
            <button type="submit" name="login">
                Login
            </button>

            <button type="reset">
                Clear Form
            </button>

        </form>

    </main>

    <!-- Footer -->
    <footer>

        <hr />

        <p>
            Don't have a vendor account?
            <a href="vendor-registration.php">Register Here</a>
        </p>

        <p>&copy; 2026 Student Marketplace and Rental</p>

    </footer>

</body>

</html>