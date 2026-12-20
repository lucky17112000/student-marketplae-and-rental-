<?php
require_once __DIR__ . '/../controller/AuthController.php';
requireStudentLogin();
require_once __DIR__ . '/../model/StudentProfileModel.php';

$student = getStudentProfile($conn, $_SESSION['user_id']);
$stats = getStudentDashboardStats($conn, $_SESSION['user_id']);
$pageTitle = "Student Dashboard - UniHub";
require_once __DIR__ . '/header.php';
?>

<?php if (!$student['is_profile_complete']): ?>
    <div class="alert alert-warn">
        Welcome to UniHub! Please <a href="student-profile.php"><strong>complete your profile</strong></a> first to start buying, selling, or renting smoothly.
    </div>
<?php endif; ?>

<div class="grid">
    <div class="stat-box">
        <span>My Posted Listings</span>
        <strong><?= (int)$stats['my_listings'] ?></strong>
    </div>
    <div class="stat-box">
        <span>Sent Buy/Rent Requests</span>
        <strong><?= (int)$stats['sent_requests'] ?></strong>
    </div>
    <div class="stat-box">
        <span>Received Requests</span>
        <strong><?= (int)$stats['received_requests'] ?></strong>
    </div>
    <div class="stat-box">
        <span>My Rating</span>
        <strong><?= htmlspecialchars($stats['avg_rating']) ?></strong>
    </div>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <p style="margin-bottom:14px;">Choose what you want to do on UniHub today:</p>
    <a href="browse-listings.php" class="btn">Browse / Search Items</a>
    <a href="post-listing.php" class="btn btn-success">Post Sell / Rent Out Listing</a>
    <a href="my-listings.php" class="btn btn-secondary">Manage My Listings</a>
    <a href="my-requests.php" class="btn">View Requests</a>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
