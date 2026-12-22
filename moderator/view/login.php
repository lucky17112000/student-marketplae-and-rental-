<?php
// /login
if (!defined("MODERATOR_VIEW")) { exit; }
$title = "Moderator Login";
require __DIR__ . "/header.php";
?>

<form method="post" action="index.php?page=login">
    <?php token(); ?>
    <input type="hidden" name="action" value="login">

    <label for="email">Email Address</label>
    <input type="email" id="email" name="email"
        value="<?php echo h($_COOKIE["moderator_email"] ?? ""); ?>" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <label class="check">
        <input type="checkbox" name="remember"
            <?php if (!empty($_COOKIE["moderator_email"])) { echo "checked"; } ?>>
        Remember Email
    </label>

    <button type="submit" class="full">Login</button>
</form>

<p class="links">New moderator? <a href="index.php?page=registration">Register Here</a></p>

<?php require __DIR__ . "/footer.php"; ?>
