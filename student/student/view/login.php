<?php
require_once __DIR__ . '/../controller/LoginController.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - UniHub</title>
    <link rel="stylesheet" href="registrationst.css">
    <style>.err{color:red;font-size:12px;display:block;}</style>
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
        <h2>Student Login</h2>
        <p>Login to access your UniHub account</p>
        <?php if (!empty($errors["general"])): ?>
            <p class="err"><?= $errors["general"] ?></p>
        <?php endif; ?>

        <form action="" method="post" novalidate>
            <table align="center" cellpadding="10" border="1">
                <tr>
                    <td><label for="email">University Email:</label></td>
                    <td>
                        <input type="email" id="email" name="email" value="<?= $savedEmail ?>" placeholder="name@university.edu" required>
                        <span class="err"><?= $errors["email"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="password">Password:</label></td>
                    <td>
                        <input type="password" id="password" name="password" placeholder="Enter password" required>
                        <span class="err"><?= $errors["password"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <label>
                            <input type="checkbox" name="remember" <?= !empty($_COOKIE['remember_student_email']) ? 'checked' : '' ?>>
                            Remember my email (7 days)
                        </label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <button type="submit">Login</button>
                    </td>
                </tr>
            </table>
        </form>

        <p>Don't have an account? <a href="registrationst.php">Register here</a></p>
    </main>

    <hr>
    <footer align="center"><p>&copy; 2026 UniHub. All Rights Reserved.</p></footer>
</body>
</html>
