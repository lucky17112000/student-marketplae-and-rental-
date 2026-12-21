<?php
session_start();

if (!isset($_SESSION["admin_login_token"])) {
    $_SESSION["admin_login_token"] = bin2hex(random_bytes(16));
}
if (isset($_SESSION["admin_id"])) {
    header("Location: admin-dashboard.php");
    exit;
}
$error = $_SESSION["login_error"] ?? "";
unset($_SESSION["login_error"]);
$success = $_SESSION["registration_success"] ?? "";
$email = $_SESSION["registered_email"] ?? ($_COOKIE["admin_email"] ?? "");
unset($_SESSION["registration_success"],$_SESSION["registered_email"]);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>UniHub | Admin Login</title>
        <link rel="stylesheet" href="../admin-style.css">
    </head>
    <body class="login-body">
        <header class="login-header">
            <h1>UniHub</h1>
            <p>Student Marketplace &amp; Rental Platform</p>
        </header>
        <main class="login-card">
            <p class="eyebrow">ADMIN PANEL</p>
            <h2>Sign in to your account</h2>
            <p class="muted">Manage your UniHub community.</p>
            <?php if ($success !== "") { ?>
                <p class="message"><?php echo htmlspecialchars($success); ?></p>
            <?php } ?>
            <?php if ($error !== "") { ?>
                <p class="error login-error"><?php echo htmlspecialchars($error); ?></p>
            <?php } ?>
            <form
                action="../controller/LoginController.php"
                method="POST"
                onsubmit="return validateLogin()">
                <input type="hidden" name="login_token"
                    value="<?php echo htmlspecialchars($_SESSION["admin_login_token"], ENT_QUOTES); ?>">
                <label for="email">Email</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="<?php echo htmlspecialchars($email, ENT_QUOTES); ?>"
                    required>
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required>
                <label class="check">
                    <input
                        type="checkbox"
                        name="remember"
                        <?php if (!empty($_COOKIE["admin_email"])) echo "checked"; ?>>
                    Remember Email
                </label>
                <p id="login-error" class="error"></p>
                <button class="primary full" type="submit">Login</button>
            </form>
            <p class="muted login-register">
                New admin?
                <a href="admin-registration.php">Register as Admin</a>
            </p>
        </main>
        <script src="../admin-validation.js">
        </script>
    </body>
</html>
