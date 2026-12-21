<?php
require_once __DIR__."/../controller/AuthController.php";

$title = 'Update Profile';
$subtitle = 'Edit your account details.';
require "header.php";
?>
<section class="panel">
    <h2>Update profile</h2>
    <form
        action="../controller/ProfileController.php"
        method="POST"
        enctype="multipart/form-data">
        <?php token(); ?>
        <input
            type="hidden"
            name="action"
            value="profile">
        <label>
            Name
            <input
                name="name"
                value="<?php echo h($admin["name"]); ?>"
                required>
        </label>
        <label>
            Phone
            <input
                name="phone"
                value="<?php echo h($admin["phone"]); ?>"
                required>
        </label>
        <label>
            Profile photo (optional)
            <input
                type="file"
                name="photo"
                accept="image/jpeg,image/png">
        </label>
        <button>Save profile</button>
    </form>
</section>
<?php require "footer.php"; ?>
