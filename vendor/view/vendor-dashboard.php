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
    <title>Vendor Dashboard</title>
    <link rel="stylesheet" href="../vendor-style.css">
</head>

<body>

    <header class="site-header">
        <h1 class="site-title">Student Marketplace and Rental</h1>
        <p class="site-tagline">Vendor Dashboard</p>
        <hr class="header-divider">
    </header>

    <main>
        <h2>Welcome to Vendor Dashboard!</h2>

        <p>
            Logged in Email:
            <?php echo htmlspecialchars($_SESSION["email"]); ?>
        </p>


        <a href="../controller/LogoutController.php">
            <button type="button">Logout</button>
        </a>
        <a href="vendor-profile.php">
            <button type="button">View Profile</button>
        </a>
    </main>

</body>

</html>