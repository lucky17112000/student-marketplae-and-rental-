<?php
require_once __DIR__."/../controller/AuthController.php";

$title = 'My Profile';
$subtitle = 'View your account information.';
require "header.php";
?>
<section class="panel">
    <h2>Profile information</h2>
    <?php if($admin["filename"] && is_file(__DIR__."/../uploads/".basename($admin["filename"]))) { ?>
        <img class="profile-photo" src="../uploads/<?php echo h(basename($admin["filename"])); ?>" alt="Admin photo">
    <?php } ?>
    <p>Username: <?php echo h($admin["username"] ?? "Not set"); ?></p>
    <p>Role: <?php echo h($admin["role"]); ?></p>
    <p>Email: <?php echo h($admin["email"]); ?></p>
    <p>Name: <?php echo h($admin["name"]); ?></p>
    <p>Phone: <?php echo h($admin["phone"]); ?></p>
    <p>Status: <?php echo h($admin["status"]); ?></p>
    <p><a href="admin-profile-update.php">Edit profile</a></p>
    <p><a href="change-password.php">Change password</a></p>
</section>
<?php require "footer.php"; ?>
