<?php
require_once __DIR__ . '/../controller/ListingController.php';
$pageTitle = "My Listings - UniHub";
require_once __DIR__ . '/header.php';
?>

<?php if ($msg): ?>
    <div class="alert alert-ok"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
        <h2>Manage My Listings</h2>
        <a href="post-listing.php" class="btn btn-success">+ Post New Listing</a>
    </div>

    <?php if (empty($myListings)): ?>
        <p>You haven't posted any items yet. Click <strong>Post New Listing</strong> to sell or rent out an item.</p>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Price / Fee</th>
                        <th>Availability</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($myListings as $item): ?>
                        <tr>
                            <td>
                                <?php if (!empty($item['photo'])): ?>
                                    <img src="../uploads/<?= htmlspecialchars($item['photo']) ?>" class="thumb-img" alt="Item">
                                <?php else: ?>
                                    <span>No Photo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($item['title']) ?></strong><br>
                                <small style="color:#64748b;"><?= htmlspecialchars($item['category']) ?></small>
                            </td>
                            <td>
                                <span class="badge <?= $item['listing_type'] === 'rent' ? 'badge-rent' : 'badge-sell' ?>">
                                    <?= $item['listing_type'] === 'rent' ? 'Rent Out' : 'Sell' ?>
                                </span>
                            </td>
                            <td>
                                <?= number_format((float)$item['price'], 2) ?> Tk
                                <?php if ($item['listing_type'] === 'rent'): ?>
                                    <br><small>+ <?= number_format((float)$item['refundable_amount'], 2) ?> Tk refundable</small>
                                <?php endif; ?>
                            </td>
                            <td><?= ucfirst(htmlspecialchars($item['availability'])) ?></td>
                            <td>
                                <a href="post-listing.php?edit_id=<?= (int)$item['id'] ?>" class="btn" style="padding:5px 10px; font-size:12px;">Edit</a>
                                <form action="" method="post" style="display:inline;" onsubmit="return confirm('Delete this listing?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="listing_id" value="<?= (int)$item['id'] ?>">
                                    <button type="submit" class="btn btn-danger" style="padding:5px 10px; font-size:12px;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
