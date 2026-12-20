<?php
require_once __DIR__ . '/../controller/ListingDetailsController.php';
$pageTitle = ($listing ? $listing['title'] : "Listing Not Found") . " - UniHub";
require_once __DIR__ . '/header.php';
?>

<div style="margin-bottom:14px;">
    <a href="browse-listings.php" class="btn btn-secondary">&larr; Back to Browse</a>
</div>

<?php if ($msg): ?>
    <div class="alert alert-ok"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<?php if ($err): ?>
    <div class="alert alert-err"><?= htmlspecialchars($err) ?></div>
<?php endif; ?>

<?php if (!$listing): ?>
    <div class="card"><p>Listing not found.</p></div>
<?php else: ?>
    <div class="card">
        <div style="display:flex; gap:24px; flex-wrap:wrap;">
            <div style="flex:1; min-width:260px;">
                <?php if (!empty($listing['photo'])): ?>
                    <img src="../uploads/<?= htmlspecialchars($listing['photo']) ?>" alt="<?= htmlspecialchars($listing['title']) ?>" style="width:100%; max-height:320px; object-fit:cover; border-radius:8px;">
                <?php else: ?>
                    <div style="height:220px; background:#e2e8f0; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#64748b;">No Photo Available</div>
                <?php endif; ?>
            </div>

            <div style="flex:1.3; min-width:280px;">
                <span class="badge <?= $listing['listing_type'] === 'rent' ? 'badge-rent' : 'badge-sell' ?>">
                    <?= $listing['listing_type'] === 'rent' ? 'Rent Out' : 'For Sale' ?>
                </span>
                <span class="badge"><?= htmlspecialchars($listing['category']) ?></span>

                <h2 style="margin-top:10px;"><?= htmlspecialchars($listing['title']) ?></h2>

                <div class="price-tag" style="font-size:20px; margin:10px 0;">
                    <?php if ($listing['listing_type'] === 'rent'): ?>
                        Rent Fee: <?= number_format((float)$listing['price'], 2) ?> Tk<br>
                        <small style="color:#475569;">+ Refundable Deposit: <?= number_format((float)$listing['refundable_amount'], 2) ?> Tk (Total Pay at Meet: <?= number_format((float)$listing['price'] + (float)$listing['refundable_amount'], 2) ?> Tk)</small>
                    <?php else: ?>
                        Price: <?= number_format((float)$listing['price'], 2) ?> Tk
                    <?php endif; ?>
                </div>

                <p style="margin-bottom:14px;"><?= nl2br(htmlspecialchars($listing['description'])) ?></p>

                <div style="background:#f8fafc; padding:12px; border-radius:8px; margin-bottom:16px; font-size:14px;">
                    <strong>Seller / Owner:</strong> <?= htmlspecialchars($listing['seller_name']) ?><br>
                    <strong>University:</strong> <?= htmlspecialchars($listing['university'] ?? 'N/A') ?>
                    <?= !empty($listing['department']) ? ' (' . htmlspecialchars($listing['department']) . ')' : '' ?><br>
                    <strong>Availability:</strong> <?= ucfirst(htmlspecialchars($listing['availability'])) ?>
                </div>

                <?php if ((int)$listing['user_id'] === $userId): ?>
                    <a href="post-listing.php?edit_id=<?= (int)$listing['id'] ?>" class="btn">Edit Your Listing</a>
                <?php elseif ($listing['availability'] !== 'available'): ?>
                    <div class="alert alert-warn">This item is currently unavailable.</div>
                <?php else: ?>
                    <form action="" method="post">
                        <input type="hidden" name="action" value="send_request">
                        <?php if ($listing['listing_type'] === 'rent'): ?>
                            <div class="form-group">
                                <label for="start_date">Rental Start Date *</label>
                                <input type="date" id="start_date" name="start_date" min="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="duration_days">Duration (Days) *</label>
                                <input type="number" id="duration_days" name="duration_days" min="1" max="365" value="7" required>
                            </div>
                            <button type="submit" class="btn btn-success">Send Rent Request</button>
                        <?php else: ?>
                            <button type="submit" class="btn btn-success">Send Buy Request</button>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <h3>Seller Reviews (<?= count($sellerReviews) ?>)</h3>
        <?php if (empty($sellerReviews)): ?>
            <p>No reviews for this seller yet.</p>
        <?php else: ?>
            <?php foreach ($sellerReviews as $rev): ?>
                <div style="border-bottom:1px solid #e5e7eb; padding:8px 0;">
                    <strong><?= htmlspecialchars($rev['reviewer_name']) ?></strong>
                    <span class="badge"><?= (int)$rev['rating'] ?>/5</span>
                    <p><?= htmlspecialchars($rev['comment']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php if ((int)$listing['user_id'] !== $userId): ?>
    <div class="card">
        <h3>Report Listing or User</h3>
        <form action="" method="post">
            <input type="hidden" name="action" value="report">
            <div class="form-group">
                <label for="target_type">What are you reporting?</label>
                <select id="target_type" name="target_type">
                    <option value="listing">Report this Listing (Fake / Inappropriate)</option>
                    <option value="user">Report this User / Seller</option>
                </select>
            </div>
            <div class="form-group">
                <label for="reason">Reason *</label>
                <textarea id="reason" name="reason" rows="2" placeholder="Describe the issue clearly..." required></textarea>
            </div>
            <button type="submit" class="btn btn-danger">Submit Report</button>
        </form>
    </div>
    <?php endif; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
