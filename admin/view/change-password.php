<?php
require_once __DIR__."/../controller/AuthController.php";

$title = 'Change Password';
$subtitle = 'Update your account password.';
require "header.php";
?>
<section class="panel">
    <h2>Change password</h2>
    <form
        action="../controller/PasswordController.php"
        method="POST"
        onsubmit="return validatePassword()">
        <?php token(); ?>
        <input
            type="hidden"
            name="action"
            value="password">
        <label>
            Current password
            <input
                name="old_password"
                type="password"
                required>
        </label>
        <label>
            New password
            <input
                id="new-password"
                name="password"
                type="password"
                minlength="12"
                maxlength="72"
                required>
        </label>
        <label>
            Confirm password
            <input
                id="confirm-password"
                name="confirm_password"
                type="password"
                required>
        </label>
        <p class="error" id="password-error"></p>
        <button>Change password</button>
    </form>
</section>
<?php require "footer.php"; ?>
