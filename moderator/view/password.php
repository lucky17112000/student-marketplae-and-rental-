<?php
// /password
if (!defined("MODERATOR_VIEW")) { exit; }
$title = "Change Password";
require __DIR__ . "/header.php";
?>

<section class="panel narrow">
    <form id="passwordForm" method="post" action="index.php?page=password">
        <?php token(); ?>
        <input type="hidden" name="action" value="password">

        <label for="old_password">Current Password</label>
        <input type="password" id="old_password" name="old_password" required>

        <label for="password">New Password</label>
        <input type="password" id="password" name="password"
            minlength="8" maxlength="72" required>

        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <p class="error" id="formMessage"></p>
        <button type="submit">Change Password</button>
    </form>
</section>

<?php require __DIR__ . "/footer.php"; ?>
