<?php
// /dashboard
if (!defined("MODERATOR_VIEW")) { exit; }
$title = "Dashboard";
require __DIR__ . "/header.php";

$pendingUsers = 0;
foreach ($users as $row) {
    if ($row["verification_status"] === "pending" && $row["status"] === "active") {
        $pendingUsers++;
    }
}

$pendingListings = 0;
foreach ($listings as $row) {
    if ($row["review_status"] === "pending") {
        $pendingListings++;
    }
}

$pendingReports = 0;
foreach ($reports as $row) {
    if ($row["status"] === "pending") {
        $pendingReports++;
    }
}
?>

<section class="welcome">
    <h2>Welcome, <?php echo h($moderator["name"]); ?>!</h2>
    <p>Review accounts, listings and community reports.</p>
</section>

<div class="stats">
    <a class="stat" href="index.php?page=users">
        <span>Pending Verifications</span>
        <strong><?php echo $pendingUsers; ?></strong>
    </a>
    <a class="stat" href="index.php?page=listings">
        <span>Pending Listings</span>
        <strong><?php echo $pendingListings; ?></strong>
    </a>
    <a class="stat" href="index.php?page=reports">
        <span>Pending Reports</span>
        <strong><?php echo $pendingReports; ?></strong>
    </a>
    <a class="stat" href="index.php?page=history">
        <span>My Activities</span>
        <strong><?php echo count($logs); ?></strong>
    </a>
</div>

<section class="panel">
    <h2>Recent Activity</h2>
    <?php foreach (array_slice($logs, 0, 5) as $row) { ?>
        <div class="log">
            <strong><?php echo h($row["action"]); ?></strong>
            <small><?php echo h($row["created_at"]); ?></small>
        </div>
    <?php } ?>
    <?php if (empty($logs)) { ?>
        <p>No activities yet.</p>
    <?php } ?>
    <a href="index.php?page=history">View all activity</a>
</section>

<?php require __DIR__ . "/footer.php"; ?>
