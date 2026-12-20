<?php
require_once __DIR__ . '/../controller/RequestController.php';
$pageTitle = "My Requests & Transactions - UniHub";
require_once __DIR__ . '/header.php';

function renderRequestCard($conn, $req, $roleType, $userId) {
    $isSeller = ($roleType === 'seller');
    $isRent   = ($req['request_type'] === 'rent');
    $status   = $req['status'];
    $alreadyReviewed = ($status === 'completed') ? hasReviewed($conn, (int)$req['id'], $userId) : false;
    ?>
    <div class="card" style="border-left: 5px solid <?= $status === 'completed' ? '#15803d' : ($status === 'rejected' ? '#dc2626' : '#006666') ?>;">
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px;">
            <h3><?= htmlspecialchars($req['listing_title']) ?></h3>
            <div>
                <span class="badge <?= $isRent ? 'badge-rent' : 'badge-sell' ?>"><?= strtoupper($req['request_type']) ?></span>
                <span class="badge">Status: <?= strtoupper(htmlspecialchars($status)) ?></span>
            </div>
        </div>

        <p style="font-size:14px; color:#475569; margin:6px 0 12px;">
            <strong><?= $isSeller ? 'Buyer / Renter:' : 'Seller / Owner:' ?></strong>
            <?= htmlspecialchars($req['other_name']) ?> (Phone: <?= htmlspecialchars($req['other_phone']) ?>)<br>
            <?php if ($isRent): ?>
                <strong>Rent Fee:</strong> <?= number_format((float)$req['price'], 2) ?> Tk |
                <strong>Refundable:</strong> <?= number_format((float)$req['refundable_amount'], 2) ?> Tk |
                <strong>Start Date:</strong> <?= htmlspecialchars($req['start_date']) ?> (<?= (int)$req['duration_days'] ?> days)
            <?php else: ?>
                <strong>Price:</strong> <?= number_format((float)$req['price'], 2) ?> Tk
            <?php endif; ?>
        </p>

        <?php if (!empty($req['meeting_place'])): ?>
            <div style="background:#f8fafc; padding:10px; border-radius:6px; margin-bottom:12px; font-size:14px;">
                <strong>Meeting Place:</strong> <?= htmlspecialchars($req['meeting_place']) ?> |
                <strong>Time:</strong> <?= htmlspecialchars($req['meeting_time']) ?> |
                <strong>Payment:</strong> <?= htmlspecialchars($req['payment_method']) ?>
            </div>
        <?php endif; ?>

        
        <?php if ($status === 'pending'): ?>
            <?php if ($isSeller): ?>
                <form action="" method="post" style="display:inline;">
                    <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                    <input type="hidden" name="action" value="accept">
                    <button type="submit" class="btn btn-success">Accept Request</button>
                </form>
                <form action="" method="post" style="display:inline;">
                    <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                    <input type="hidden" name="action" value="reject">
                    <button type="submit" class="btn btn-danger">Reject</button>
                </form>
            <?php else: ?>
                <p style="color:#64748b; font-size:14px;">Waiting for seller/owner to accept your request...</p>
            <?php endif; ?>
        <?php endif; ?>

        
        <?php if ($status === 'accepted'): ?>
            <form action="" method="post" style="background:#f1f5f9; padding:12px; border-radius:8px; margin-bottom:12px;">
                <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                <input type="hidden" name="action" value="set_meeting">
                <strong style="display:block; margin-bottom:8px;">Set / Update Face-to-Face Meeting &amp; Payment</strong>
                <div class="filter-bar" style="margin-bottom:10px;">
                    <input type="text" name="meeting_place" value="<?= htmlspecialchars($req['meeting_place'] ?? '') ?>" placeholder="Meeting Place (e.g., AIUB Annex 2)" required>
                    <input type="datetime-local" name="meeting_time" value="<?= !empty($req['meeting_time']) ? date('Y-m-d\TH:i', strtotime($req['meeting_time'])) : '' ?>" required>
                    <select name="payment_method" required>
                        <option value="">-- Payment Method --</option>
                        <?php foreach (['Cash', 'bKash', 'Nagad', 'Other'] as $pm): ?>
                            <option value="<?= $pm ?>" <?= ($req['payment_method'] ?? '') === $pm ? 'selected' : '' ?>><?= $pm ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn">Save Meeting Details</button>
            </form>

            <?php if (!$isRent): ?>
                <?php $myConfirmed = $isSeller ? (int)$req['seller_confirmed'] : (int)$req['buyer_confirmed']; ?>
                <?php if ($myConfirmed): ?>
                    <p style="color:#15803d; font-weight:600;">You confirmed payment &amp; handover. Waiting for the other party to confirm.</p>
                <?php else: ?>
                    <form action="" method="post">
                        <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                        <input type="hidden" name="action" value="confirm_buy">
                        <button type="submit" class="btn btn-success">Confirm Payment &amp; Item Handover</button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <?php if ($isSeller): ?>
                    <form action="" method="post">
                        <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                        <input type="hidden" name="action" value="start_rental">
                        <button type="submit" class="btn btn-success">Confirm Payment Received &amp; Handover Item (Start Rental)</button>
                    </form>
                <?php else: ?>
                    <p style="color:#64748b; font-size:14px;">Meet face-to-face and pay total amount (Rent + Refundable). Owner will mark Rental Active after handover.</p>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>

        
        <?php if ($status === 'active' && $isRent): ?>
            <?php if (!$isSeller): ?>
                <form action="" method="post">
                    <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                    <input type="hidden" name="action" value="mark_returned">
                    <button type="submit" class="btn btn-success">Mark Item Returned to Owner</button>
                </form>
            <?php else: ?>
                <p style="color:#0369a1; font-weight:600;">Rental is currently ACTIVE. Waiting for renter to return the item.</p>
            <?php endif; ?>
        <?php endif; ?>

       
        <?php if ($status === 'returned' && $isRent): ?>
            <?php if ($isSeller): ?>
                <form action="" method="post">
                    <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                    <input type="hidden" name="action" value="complete_rental">
                    <button type="submit" class="btn btn-success">Confirm Item Condition &amp; Refund Deposit (Complete Rental)</button>
                </form>
            <?php else: ?>
                <p style="color:#92400e; font-weight:600;">You marked the item returned. Waiting for owner to confirm &amp; refund <?= number_format((float)$req['refundable_amount'], 2) ?> Tk.</p>
            <?php endif; ?>
        <?php endif; ?>

       
        <?php if ($status === 'completed'): ?>
            <?php if ($alreadyReviewed): ?>
                <p style="color:#15803d; font-weight:600;">Transaction completed &amp; your review has been submitted.</p>
            <?php else: ?>
                <form action="" method="post" style="background:#f0fdf4; padding:12px; border-radius:8px; margin-top:8px;">
                    <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                    <input type="hidden" name="action" value="submit_review">
                    <strong style="display:block; margin-bottom:8px;">Rate &amp; Review <?= htmlspecialchars($req['other_name']) ?></strong>
                    <div class="filter-bar" style="margin-bottom:8px;">
                        <select name="rating" required>
                            <option value="5">5 - Excellent</option>
                            <option value="4">4 - Good</option>
                            <option value="3">3 - Average</option>
                            <option value="2">2 - Poor</option>
                            <option value="1">1 - Very Bad</option>
                        </select>
                        <input type="text" name="comment" placeholder="Write your experience..." required>
                    </div>
                    <button type="submit" class="btn btn-success">Submit Review</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php
}
?>

<?php if ($msg): ?>
    <div class="alert alert-ok"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
<?php if ($err): ?>
    <div class="alert alert-err"><?= htmlspecialchars($err) ?></div>
<?php endif; ?>

<h2 style="color:#004d4d; margin-bottom:12px;">Received Requests (As Seller / Owner)</h2>
<?php if (empty($receivedRequests)): ?>
    <div class="card"><p>No incoming requests on your listings yet.</p></div>
<?php else: ?>
    <?php foreach ($receivedRequests as $r) renderRequestCard($conn, $r, 'seller', $userId); ?>
<?php endif; ?>

<h2 style="color:#004d4d; margin:24px 0 12px;">Sent Requests (As Buyer / Renter)</h2>
<?php if (empty($sentRequests)): ?>
    <div class="card"><p>You haven't sent any buy or rent requests yet. <a href="browse-listings.php">Browse listings</a>.</p></div>
<?php else: ?>
    <?php foreach ($sentRequests as $r) renderRequestCard($conn, $r, 'buyer', $userId); ?>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
