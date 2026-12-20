<?php
require_once __DIR__ . '/../controller/ProfileController.php';
$pageTitle = "Complete Profile - UniHub";
require_once __DIR__ . '/header.php';
?>

<?php if (!$student['is_profile_complete']): ?>
    <div class="alert alert-warn">
        Your profile is incomplete. Please fill in your Department and Address to complete your profile.
    </div>
<?php endif; ?>

<?php if ($msg): ?>
    <div class="alert alert-ok"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<?php if (!empty($errors["general"])): ?>
    <div class="alert alert-err"><?= htmlspecialchars($errors["general"]) ?></div>
<?php endif; ?>

<div class="card">
    <h2>Complete / Update Student Profile</h2>
    <?php if (!empty($student['profile_photo'])): ?>
        <img src="../uploads/<?= htmlspecialchars($student['profile_photo']) ?>" alt="Profile Photo" class="profile-avatar">
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data" novalidate>
        <div class="form-group">
            <label>Student ID (Read-only)</label>
            <input type="text" value="<?= htmlspecialchars($student['student_id']) ?>" disabled>
        </div>

        <div class="form-group">
            <label>University Email (Read-only)</label>
            <input type="email" value="<?= htmlspecialchars($student['email']) ?>" disabled>
        </div>

        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($_POST['full_name'] ?? $student['full_name']) ?>" required>
            <span class="err"><?= $errors["full_name"] ?? "" ?></span>
        </div>

        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? $student['phone']) ?>" required>
            <span class="err"><?= $errors["phone"] ?? "" ?></span>
        </div>

        <div class="form-group">
            <label for="university">University Name</label>
            <input type="text" id="university" name="university" value="<?= htmlspecialchars($_POST['university'] ?? $student['university']) ?>" required>
            <span class="err"><?= $errors["university"] ?? "" ?></span>
        </div>

        <div class="form-group">
            <label for="department">Department *</label>
            <input type="text" id="department" name="department" value="<?= htmlspecialchars($_POST['department'] ?? ($student['department'] ?? '')) ?>" placeholder="e.g., CSE, EEE, BBA" required>
            <span class="err"><?= $errors["department"] ?? "" ?></span>
        </div>

        <div class="form-group">
            <label for="address">Present Address / Campus Area *</label>
            <textarea id="address" name="address" rows="2" placeholder="e.g., Bashundhara R/A, Block C" required><?= htmlspecialchars($_POST['address'] ?? ($student['address'] ?? '')) ?></textarea>
            <span class="err"><?= $errors["address"] ?? "" ?></span>
        </div>

        <div class="form-group">
            <label for="profile_photo">Profile Photo (JPG/PNG/WEBP, max 2MB)</label>
            <input type="file" id="profile_photo" name="profile_photo" accept=".jpg,.jpeg,.png,.webp">
            <span class="err"><?= $errors["profile_photo"] ?? "" ?></span>
        </div>

        <button type="submit" class="btn">Save Profile</button>
    </form>
</div>

<div class="card">
    <h3>Ratings &amp; Reviews Received</h3>
    <?php if (empty($reviews)): ?>
        <p>No reviews yet. Complete a Buy/Sell or Rent transaction to receive ratings.</p>
    <?php else: ?>
        <?php foreach ($reviews as $rev): ?>
            <div style="border-bottom:1px solid #e5e7eb; padding:10px 0;">
                <strong><?= htmlspecialchars($rev['reviewer_name']) ?></strong>
                <span class="badge">Rating: <?= (int)$rev['rating'] ?>/5</span>
                <p style="margin-top:4px;"><?= htmlspecialchars($rev['comment']) ?></p>
                <small style="color:#6b7280;"><?= htmlspecialchars($rev['created_at']) ?></small>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
