<?php
$errors = [];
$msg = "";
$val = fn($k) => htmlspecialchars($_POST[$k] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["fullName"] ?? "");
    $sid   = trim($_POST["studentId"] ?? "");
    $uni   = trim($_POST["university"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $pass  = $_POST["password"] ?? "";
    $cpass = $_POST["confirmPassword"] ?? "";

    if (empty($name) || !preg_match("/^[a-zA-Z\s]+$/", $name))
        $errors["fullName"] = "Valid full name is required (letters only).";

    if (empty($sid) || !preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]{1}$/", $sid))
        $errors["studentId"] = "Format must be XX-XXXXX-X (e.g., 22-49722-3).";

    if (empty($uni) || strlen($uni) < 3)
        $errors["university"] = "University name must be at least 3 characters.";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_contains($email, ".edu"))
        $errors["email"] = "Valid university (.edu) email is required.";

    if (!ctype_digit($phone) || !str_starts_with($phone, "01") || strlen($phone) !== 11)
        $errors["phone"] = "Phone must be 11 digits starting with 01.";

    if (strlen($pass) < 8)
        $errors["password"] = "Password must be at least 8 characters.";

    if (strcmp($pass, $cpass) !== 0)
        $errors["confirmPassword"] = "Passwords do not match.";

    if (empty($errors)) {
        $msg = "Student registration successful!";
        $_POST = [];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - TradeNest</title>
    <link rel="stylesheet" href="registrationst.css">
    <style>.err{color:red;font-size:12px;display:block;} .ok{color:green;font-weight:bold;}</style>
</head>
<body>
    <header align="center">
        <h1>TradeNest</h1>
        <h3>Campus Marketplace &amp; Rental System</h3>
    </header>
    <hr>
    <nav align="center">
        <a href="/common/Home page/home.html">Home</a> &nbsp;&nbsp;
        <a href="login.php">Login</a> &nbsp;&nbsp;
        <a href="/common/Home page/public-registation.html">Back to Registration</a>
    </nav>
    <hr>

    <main align="center">
        <h2>Student Registration</h2>
        <p>Create your student account</p>
        <?php if ($msg) echo "<p class='ok'>$msg</p>"; ?>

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
                        <input type="text" id="studentId" name="studentId" value="<?= $val('studentId') ?>" placeholder="20-47722-3" maxlength="10" required>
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
                        <input type="email" id="email" name="email" value="<?= $val('email') ?>" placeholder="Enter email" required>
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
        <p><a href="/common/Home page/public-registation.html">Back to Registration</a></p>
    </main>

    <hr>
    <footer align="center"><p>&copy; 2026 TradeNest. All Rights Reserved.</p></footer>
</body>
</html>
