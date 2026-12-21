<?php

require_once __DIR__ . "/../controller/AdminDashboardDataController.php";

$title = "Dashboard";
$subtitle = "Manage UniHub user accounts.";
require "header.php";
?>

<section class="welcome">
    <h2>Welcome, <?php echo h($admin["name"]); ?>!</h2>
    <p>Manage student, vendor and moderator accounts.</p>
</section>

<div class="stats">
    <?php foreach ($stats as $label => $number) { ?>
        <article class="stat">
            <p><?php echo h($label); ?></p>
            <strong><?php echo h($number); ?></strong>
        </article>
    <?php } ?>
</div>

<section class="panel">
    <h2>Quick Actions</h2>

    <div class="quick-actions">
        <a href="manage-users.php">Manage Users</a>
        <a href="admin-profile.php">View Profile</a>
        <a href="admin-profile-update.php">Update Profile</a>
        <a href="change-password.php">Change Password</a>
    </div>
</section>

<?php require "footer.php"; ?>
