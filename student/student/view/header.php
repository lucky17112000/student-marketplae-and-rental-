<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'UniHub Student') ?></title>
    <link rel="stylesheet" href="../student-style.css">
</head>
<body>
    <header class="topbar">
        <h1>UniHub — Student Panel</h1>
        <div class="user-info">
            <?= htmlspecialchars($_SESSION['full_name'] ?? '') ?>
            (ID: <?= htmlspecialchars($_SESSION['student_id'] ?? '') ?>)
        </div>
    </header>

    <nav class="navbar">
        <a href="student-dashboard.php" class="<?= $currentPage === 'student-dashboard.php' ? 'active' : '' ?>">Dashboard</a>
        <a href="student-profile.php" class="<?= $currentPage === 'student-profile.php' ? 'active' : '' ?>">Profile</a>
        <a href="browse-listings.php" class="<?= $currentPage === 'browse-listings.php' ? 'active' : '' ?>">Browse / Search</a>
        <a href="post-listing.php" class="<?= $currentPage === 'post-listing.php' ? 'active' : '' ?>">Post Listing</a>
        <a href="my-listings.php" class="<?= $currentPage === 'my-listings.php' ? 'active' : '' ?>">My Listings</a>
        <a href="my-requests.php" class="<?= $currentPage === 'my-requests.php' ? 'active' : '' ?>">Requests</a>
        <a href="../controller/LogoutController.php" class="logout-btn">Logout</a>
    </nav>

    <main class="container">
