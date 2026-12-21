<?php
$links = [
    "admin-dashboard" => "Dashboard",
    "manage-users" => "Manage Users",
    "admin-registration" => "Register Admin",
    "admin-profile" => "View Profile",
    "admin-profile-update" => "Update Profile",
    "change-password" => "Change Password"
];
$current = basename($_SERVER["PHP_SELF"],".php");
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title><?php echo h($title); ?> | UniHub</title>
        <link rel="stylesheet" href="../admin-style.css">
    </head>
    <body>
        <div class="layout">
            <aside class="sidebar">
                <div class="brand">
                    <h2>UniHub</h2>
                    <p>Marketplace · Admin</p>
                </div>
                <nav>
                    <?php foreach($links as $path => $label) { ?>
                        <a class="<?php echo $current === $path?"active":""; ?>" href="<?php echo $path; ?>.php"><?php echo h($label); ?></a>
                    <?php } ?>
                </nav>
                <form
                    action="../controller/LogoutController.php"
                    method="POST"
                    class="logout">
                    <?php token(); ?>
                    <button type="submit">Logout ↗</button>
                </form>
            </aside>
            <main class="content">
                <header class="topbar">
                    <div>
                        <h1><?php echo h($title); ?></h1>
                        <p><?php echo h($subtitle); ?></p>
                    </div>
                    <div class="identity">
                        <span class="avatar"><?php echo h(strtoupper(substr($admin["name"],0, 1))); ?></span>
                        <div>
                            <strong><?php echo h($admin["name"]); ?></strong>
                            <small>Administrator</small>
                        </div>
                    </div>
                </header>
                <?php if(isset($_SESSION["admin_message"])) { ?>
                    <p class="message"><?php
echo h($_SESSION["admin_message"]);
unset($_SESSION["admin_message"]);
?></p>
                <?php } ?>
