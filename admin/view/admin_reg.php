<?php
if (!defined("ADMIN_REGISTRATION_VIEW")) {
    header("Location: admin-registration.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Registration | UniHub</title>

    <link rel="stylesheet" href="admin_reg.css">

    <script src="admin_reg.js" defer></script>

</head>

<body>

    <header class="site-header">

        <h1>Student Marketplace and Rental</h1>

        <p>Your Campus, Your Marketplace</p>

    </header>


    <nav class="navbar">

        <a href="login.php">Login</a>

        <a href="admin-registration.php" class="active">Admin Registration</a>

    </nav>


    <main class="main-content">

        <h2>Admin Registration</h2>

        <p class="intro-text">
            Create your UniHub Admin account with an authorized registration code.
        </p>


        <form class="registration-form"
              action="admin-registration.php"
              method="post"
              novalidate>
            <?php token(); ?>
            <p class="error" role="alert"><?php echo h($errors["database"] ?? ""); ?></p>


            <!-- Personal Information -->

            <fieldset>

                <legend>Personal Information</legend>


                <p>

                    <label for="fullName">Full Name:</label>

                    <input type="text"
                           class="input-field"
                           id="fullName"
                           name="fullName"
                           placeholder="Enter your full name"
                           value="<?php echo htmlspecialchars($formData['fullName'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                    <span class="error">
                        <?php
                        echo htmlspecialchars(
                            $errors['fullName'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                    </span>

                </p>


                <p>

                    <label for="username">Username:</label>

                    <input type="text"
                           class="input-field"
                           id="username"
                           name="username"
                           placeholder="Example: adm_rahim123"
                           value="<?php echo htmlspecialchars($formData['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                    <span class="error">
                        <?php
                        echo htmlspecialchars(
                            $errors['username'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                    </span>

                </p>


                <p>

                    <label for="email">Email Address:</label>

                    <input type="email"
                           class="input-field"
                           id="email"
                           name="email"
                           placeholder="Enter your email"
                           value="<?php echo htmlspecialchars($formData['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                    <span class="error">
                        <?php
                        echo htmlspecialchars(
                            $errors['email'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                    </span>

                </p>


                <p>

                    <label for="phone">Phone Number:</label>

                    <input type="tel"
                           class="input-field"
                           id="phone"
                           name="phone"
                           placeholder="Enter your phone number"
                           value="<?php echo htmlspecialchars($formData['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                    <span class="error">
                        <?php
                        echo htmlspecialchars(
                            $errors['phone'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                    </span>

                </p>

            </fieldset>



            <!-- Account Security -->

            <fieldset>

                <legend>Account Security</legend>
                <p>
                    <label for="registrationCode">Admin Registration Code:</label>
                    <input type="password" class="input-field" id="registrationCode" name="registrationCode" placeholder="Enter the registration code" required>
                    <span class="error"><?php echo h($errors["registrationCode"] ?? ""); ?></span>
                </p>


                <p>

                    <label for="password">Password:</label>

                    <input type="password"
                           class="input-field"
                           id="password"
                           name="password"
                           placeholder="Minimum 12 characters" autocomplete="new-password">

                    <span class="error">
                        <?php
                        echo htmlspecialchars(
                            $errors['password'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                    </span>

                </p>


                <p>

                    <label for="confirmPassword">Confirm Password:</label>

                    <input type="password"
                           class="input-field"
                           id="confirmPassword"
                           name="confirmPassword"
                           placeholder="Repeat password" autocomplete="new-password">

                    <span class="error">
                        <?php
                        echo htmlspecialchars(
                            $errors['confirmPassword'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                    </span>

                </p>

            </fieldset>



            <!-- Terms and Conditions -->

            <fieldset>

                <legend>Terms and Conditions</legend>


                <p class="terms-row">

                    <input type="checkbox"
                           id="terms"
                           name="terms"
                           <?php
                           if (
                               isset($formData['terms']) &&
                               $formData['terms'] === 'on'
                           ) {
                               echo "checked";
                           }
                           ?>>

                    <label for="terms">

                        I agree to the Terms and Conditions
                        and confirm that the information
                        provided is correct.

                    </label>

                </p>


                <span class="error">
                    <?php
                    echo htmlspecialchars(
                        $errors['terms'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>
                </span>

            </fieldset>



            <!-- Form Buttons -->

            <div class="form-buttons">

                <button type="submit" class="submit-button">

                    Register as Admin

                </button>


                <button type="reset"
                        class="reset-button"
                        id="clearForm">

                    Clear Form

                </button>

            </div>



            <!-- Success Message -->

            <p id="validationMessage">

                <?php
                echo htmlspecialchars(
                    $successMessage,
                    ENT_QUOTES,
                    'UTF-8'
                );
                ?>

            </p>


        </form>

    </main>



    <footer class="site-footer">

        <p>

            Already have an account?

            <a href="login.php">
                Login Here
            </a>

        </p>


        <p>
            &copy; 2026 Student Marketplace and Rental
        </p>

    </footer>

</body>

</html>
