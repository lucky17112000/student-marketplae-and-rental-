<?php
require_once __DIR__ . '/../controller/ListingController.php';
$isEdit = !empty($editListing);
$pageTitle = ($isEdit ? "Edit Listing" : "Post New Listing") . " - UniHub";
require_once __DIR__ . '/header.php';

$selType = $_POST['listing_type'] ?? ($editListing['listing_type'] ?? 'sell');
$selCat  = $_POST['category'] ?? ($editListing['category'] ?? '');
$selAvail = $_POST['availability'] ?? ($editListing['availability'] ?? 'available');
$categories = ['Books & Notes', 'Electronics', 'Room / Seat', 'Furniture', 'Cycle / Transport', 'Services', 'Other'];
?>

<?php if ($msg): ?>
    <div class="alert alert-ok"><?= htmlspecialchars($msg) ?> <a href="my-listings.php"><strong>View My Listings</strong></a></div>
<?php endif; ?>
<?php if (!empty($errors['general'])): ?>
    <div class="alert alert-err"><?= htmlspecialchars($errors['general']) ?></div>
<?php endif; ?>

<div class="card">
    <h2><?= $isEdit ? "Edit Listing" : "Post New Listing (Sell / Rent Out)" ?></h2>

    <form action="" method="post" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="listing_id" value="<?= $isEdit ? (int)$editListing['id'] : 0 ?>">

        <div class="form-group">
            <label for="title">Item Title *</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($_POST['title'] ?? ($editListing['title'] ?? '')) ?>" placeholder="e.g., Casio Scientific Calculator / CSE Textbook" required>
            <span class="err"><?= $errors['title'] ?? '' ?></span>
        </div>

        <div class="form-group">
            <label for="category">Category *</label>
            <select id="category" name="category" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat ?>" <?= $selCat === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                <?php endforeach; ?>
            </select>
            <span class="err"><?= $errors['category'] ?? '' ?></span>
        </div>

        <div class="form-group">
            <label for="listing_type">Listing Type *</label>
            <select id="listing_type" name="listing_type" onchange="toggleRentFields()" required>
                <option value="sell" <?= $selType === 'sell' ? 'selected' : '' ?>>Sell</option>
                <option value="rent" <?= $selType === 'rent' ? 'selected' : '' ?>>Rent Out</option>
            </select>
            <span class="err"><?= $errors['listing_type'] ?? '' ?></span>
        </div>

        <div class="form-group">
            <label for="price" id="priceLabel"><?= $selType === 'rent' ? 'Rent Fee (Tk) *' : 'Selling Price (Tk) *' ?></label>
            <input type="number" step="0.01" id="price" name="price" value="<?= htmlspecialchars($_POST['price'] ?? ($editListing['price'] ?? '')) ?>" placeholder="e.g., 500" required>
            <span class="err"><?= $errors['price'] ?? '' ?></span>
        </div>

        <div class="form-group" id="refundableBox" style="display: <?= $selType === 'rent' ? 'block' : 'none' ?>;">
            <label for="refundable_amount">Refundable Security Amount (Tk) *</label>
            <input type="number" step="0.01" id="refundable_amount" name="refundable_amount" value="<?= htmlspecialchars($_POST['refundable_amount'] ?? ($editListing['refundable_amount'] ?? '0')) ?>" placeholder="e.g., 300">
            <span class="err"><?= $errors['refundable_amount'] ?? '' ?></span>
        </div>

        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" rows="4" placeholder="Condition, usage details, campus handover info..." required><?= htmlspecialchars($_POST['description'] ?? ($editListing['description'] ?? '')) ?></textarea>
            <span class="err"><?= $errors['description'] ?? '' ?></span>
        </div>

        <?php if ($isEdit): ?>
        <div class="form-group">
            <label for="availability">Availability</label>
            <select id="availability" name="availability">
                <option value="available" <?= $selAvail === 'available' ? 'selected' : '' ?>>Available</option>
                <option value="unavailable" <?= $selAvail === 'unavailable' ? 'selected' : '' ?>>Unavailable</option>
            </select>
        </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="photo">Item Photo (JPG/PNG/WEBP, max 3MB)</label>
            <?php if ($isEdit && !empty($editListing['photo'])): ?>
                <div style="margin-bottom:8px;">
                    <img src="../uploads/<?= htmlspecialchars($editListing['photo']) ?>" class="thumb-img" alt="Current Photo">
                </div>
            <?php endif; ?>
            <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp">
            <span class="err"><?= $errors['photo'] ?? '' ?></span>
        </div>

        <button type="submit" class="btn btn-success"><?= $isEdit ? "Update Listing" : "Publish Listing" ?></button>
        <a href="my-listings.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script>
function toggleRentFields() {
    const type = document.getElementById('listing_type').value;
    document.getElementById('refundableBox').style.display = (type === 'rent') ? 'block' : 'none';
    document.getElementById('priceLabel').textContent = (type === 'rent') ? 'Rent Fee (Tk) *' : 'Selling Price (Tk) *';
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
