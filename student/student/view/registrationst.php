<?php
require_once __DIR__ . '/../controller/StudentRegistrationController.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - UniHub</title>
    <link rel="stylesheet" href="registrationst.css">
    <style>.err{color:red;font-size:12px;display:block;} .ok{color:green;font-weight:bold;}</style>
</head>
<body>
    <header align="center">
        <h1>UniHub</h1>
        <h3>Student Marketplace, Rental &amp; Service Platform</h3>
    </header>
    <hr>
    <nav align="center">
        <a href="login.php">Login</a> &nbsp;&nbsp;
        <a href="registrationst.php">Student Registration</a>
    </nav>
    <hr>

    <main align="center">
        <h2>Student Registration</h2>
        <p>Create your student account</p>
        <?php if ($msg): ?>
            <p class="ok"><?= $msg ?> <a href="login.php">Go to Login</a></p>
        <?php endif; ?>
        <?php if (!empty($errors["general"])): ?>
            <p class="err"><?= $errors["general"] ?></p>
        <?php endif; ?>

        <form action="" method="post" novalidate>
            <table align="center" cellpadding="10" border="1">
                <tr>
                    <td><label for="fullName">Full Name:</label></td>
                    <td>
                        <input type="text" id="fullName" name="fullName" value="<?= $val('fullName') ?>" placeholder="Enter full name" required>
                        <span class="err"><?= $errors["fullName"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="studentId">Student ID:</label></td>
                    <td>
                        <input type="text" id="studentId" name="studentId" value="<?= $val('studentId') ?>" placeholder="22-49725-3" maxlength="10" required>
                        <span class="err"><?= $errors["studentId"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="university">University Name:</label></td>
                    <td>
                        <input type="text" id="university" name="university" value="<?= $val('university') ?>" placeholder="University name" required>
                        <span class="err"><?= $errors["university"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="email">University Email:</label></td>
                    <td>
                        <input type="email" id="email" name="email" value="<?= $val('email') ?>" placeholder="name@university.edu" required>
                        <span class="err"><?= $errors["email"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="phone">Phone Number:</label></td>
                    <td>
                        <input type="tel" id="phone" name="phone" value="<?= $val('phone') ?>" placeholder="01XXXXXXXXX" required>
                        <span class="err"><?= $errors["phone"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="password">Password:</label></td>
                    <td>
                        <input type="password" id="password" name="password" placeholder="Enter password" minlength="8" required>
                        <span class="err"><?= $errors["password"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="confirmPassword">Confirm Password:</label></td>
                    <td>
                        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm password" minlength="8" required>
                        <span class="err"><?= $errors["confirmPassword"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <button type="submit">Create Account</button> &nbsp;
                        <button type="reset">Clear</button>
                    </td>
                </tr>
            </table>
        </form>

        <p>Already have an account? <a href="login.php">Login</a></p>
    </main>

    <hr>
    <footer align="center"><p>&copy; 2026 UniHub. All Rights Reserved.</p></footer>
</body>
</html>
