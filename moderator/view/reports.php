<?php
// /reports
if (!defined("MODERATOR_VIEW")) { exit; }
$title = "Reports and Complaints";
require __DIR__ . "/header.php";
?>

<?php if (empty($reports)) { ?>
    <section class="panel">No reports found.</section>
<?php } ?>

<?php foreach ($reports as $row) { ?>
    <section class="panel">
        <div class="report-heading">
            <h2><?php echo h($row["subject"]); ?></h2>
            <span class="badge"><?php echo h($row["status"]); ?></span>
        </div>
        <p><?php echo h($row["description"]); ?></p>
        <p class="description">
            Reporter: <?php echo h($row["reporter"] ?? "Unknown"); ?> |
            Reported user: <?php echo h($row["reported"] ?? "Unknown"); ?>
        </p>
        <form method="post" action="index.php?page=reports">
            <?php token(); ?>
            <input type="hidden" name="action" value="resolve">
            <input type="hidden" name="id" value="<?php echo h($row["report_id"]); ?>">

            <label>Status
                <select name="status">
                    <?php foreach (["pending", "resolved", "escalated"] as $status) { ?>
                        <option value="<?php echo h($status); ?>"
                            <?php if ($status === $row["status"]) { echo "selected"; } ?>>
                            <?php echo h(ucfirst($status)); ?>
                        </option>
                    <?php } ?>
                </select>
            </label>
            <label>Resolution
                <textarea name="resolution" maxlength="1000" rows="3"><?php echo h($row["resolution"] ?? ""); ?></textarea>
            </label>
            <button type="submit">Update Report</button>
        </form>
    </section>
<?php } ?>

<?php require __DIR__ . "/footer.php"; ?>
