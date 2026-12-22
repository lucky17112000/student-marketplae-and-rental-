<?php
// /profile
if (!defined("MODERATOR_VIEW")) { exit; }
$title = "My Profile";
require __DIR__ . "/header.php";
?>

<section class="panel narrow">
    <h2>Account Information</h2>
    <p>Username: <?php echo h($moderator["username"] ?? "Not set"); ?></p>
    <p>Email: <?php echo h($moderator["email"]); ?></p>
    <p>Role: <?php echo h($moderator["role"]); ?></p>
    <p>Status: <?php echo h($moderator["status"]); ?></p>

    <form method="post" action="index.php?page=profile">
        <?php token(); ?>
        <input type="hidden" name="action" value="profile">

        <label for="fullname">Full Name</label>
        <input type="text" id="fullname" name="fullname" maxlength="100"
            value="<?php echo h($moderator["name"]); ?>" required>

        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" maxlength="11"
            value="<?php echo h($moderator["phone"]); ?>" required>

        <label for="department">Department</label>
        <input type="text" id="department" name="department" maxlength="80"
            value="<?php echo h($moderator["department"] ?? ""); ?>">

        <label for="student_id">Student ID</label>
        <input type="text" id="student_id" name="student_id" maxlength="15"
            value="<?php echo h($moderator["student_id"] ?? ""); ?>" required>

        <button type="submit">Save Profile</button>
    </form>
</section>

<?php require __DIR__ . "/footer.php"; ?>
