<?php
// /header
if (!defined("MODERATOR_VIEW")) {
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($title); ?> | UniHub</title>
    <link rel="stylesheet" href="style.css">
    <script src="reg.js" defer></script>
</head>
<body>
<?php if ($moderator) { ?>
    <div class="layout">
        <aside class="sidebar">
            <h2>UniHub</h2>
            <p>Moderator panel</p>
            <nav>
                <?php
                $links = [
                    "dashboard" => "Dashboard",
                    "profile" => "My Profile",
                    "password" => "Change Password",
                    "users" => "Verify Users",
                    "listings" => "Review Listings",
                    "reports" => "Reports",
                    "history" => "Moderation Logs"
                ];
                foreach ($links as $link => $label) {
                ?>
                    <a class="<?php echo $page === $link ? 'active' : ''; ?>"
                        href="index.php?page=<?php echo h($link); ?>">
                        <?php echo h($label); ?>
                    </a>
                <?php } ?>
            </nav>
            <form method="post" action="index.php?page=dashboard" class="logout">
                <?php token(); ?>
                <input type="hidden" name="action" value="logout">
                <button type="submit">Logout</button>
            </form>
        </aside>
        <main class="content">
            <header class="topbar">
                <h1><?php echo h($title); ?></h1>
                <div>
                    <strong><?php echo h($moderator["name"]); ?></strong>
                    <small>Moderator</small>
                </div>
            </header>
<?php } else { ?>
    <main class="container">
        <h1 class="brand">UniHub</h1>
        <p class="tagline">Student Marketplace and Rental</p>
        <h2><?php echo h($title); ?></h2>
<?php } ?>
<?php if ($message !== "") { ?>
    <p class="message" role="status"><?php echo h($message); ?></p>
<?php } ?>
