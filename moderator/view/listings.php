<?php
// /listings
if (!defined("MODERATOR_VIEW")) { exit; }
$title = "Review Listings";
require __DIR__ . "/header.php";
?>

<section class="panel">
    <input type="search" id="search" placeholder="Search listings" aria-label="Search listings">
    <div class="table-wrap">
        <table id="records">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Owner</th>
                    <th>Price (Tk)</th>
                    <th>Review</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listings as $row) { ?>
                    <tr>
                        <td>
                            <strong><?php echo h($row["product_name"]); ?></strong>
                            <p class="description"><?php echo h($row["description"]); ?></p>
                        </td>
                        <td><?php echo h($row["owner"]); ?></td>
                        <td><?php echo h($row["price"]); ?></td>
                        <td><span class="badge"><?php echo h($row["review_status"]); ?></span></td>
                        <td>
                            <form method="post" action="index.php?page=listings" class="inline">
                                <?php token(); ?>
                                <input type="hidden" name="action" value="review">
                                <input type="hidden" name="id" value="<?php echo h($row["product_id"]); ?>">
                                <select name="status" aria-label="Review status">
                                    <?php foreach (["pending", "approved", "rejected"] as $status) { ?>
                                        <option value="<?php echo h($status); ?>"
                                            <?php if ($status === $row["review_status"]) { echo "selected"; } ?>>
                                            <?php echo h(ucfirst($status)); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <button type="submit">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
                <?php if (empty($listings)) { ?>
                    <tr><td colspan="5">No listings found.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . "/footer.php"; ?>
