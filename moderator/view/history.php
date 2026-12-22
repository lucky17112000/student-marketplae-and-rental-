<?php
// /history
if (!defined("MODERATOR_VIEW")) { exit; }
$title = "Moderation Logs";
require __DIR__ . "/header.php";
?>

<section class="panel">
    <input type="search" id="search" placeholder="Search activity" aria-label="Search history">
    <div class="table-wrap">
        <table id="records">
            <thead>
                <tr>
                    <th>Action</th>
                    <th>Details</th>
                    <th>Date and Time</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $row) { ?>
                    <tr>
                        <td><?php echo h($row["action"]); ?></td>
                        <td><?php echo h($row["details"]); ?></td>
                        <td><?php echo h($row["created_at"]); ?></td>
                    </tr>
                <?php } ?>
                <?php if (empty($logs)) { ?>
                    <tr><td colspan="3">No activity found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . "/footer.php"; ?>
