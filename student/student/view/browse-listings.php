<?php
require_once __DIR__ . '/../controller/AuthController.php';
requireStudentLogin();
$pageTitle = "Browse & Search Listings - UniHub";
require_once __DIR__ . '/header.php';
?>

<div class="card">
    <h2>Browse &amp; Search Campus Listings</h2>
    <div class="filter-bar">
        <input type="text" id="searchInput" placeholder="Search items (e.g., Calculator, Book, Cycle)..." oninput="loadListings()">
        <select id="typeFilter" onchange="loadListings()">
            <option value="">All Types (Sell &amp; Rent)</option>
            <option value="sell">Buy (Sell Items)</option>
            <option value="rent">Rent Items</option>
        </select>
        <select id="catFilter" onchange="loadListings()">
            <option value="">All Categories</option>
            <option value="Books & Notes">Books &amp; Notes</option>
            <option value="Electronics">Electronics</option>
            <option value="Room / Seat">Room / Seat</option>
            <option value="Furniture">Furniture</option>
            <option value="Cycle / Transport">Cycle / Transport</option>
            <option value="Services">Services</option>
            <option value="Other">Other</option>
        </select>
    </div>
    <div id="listingContainer" class="listing-grid">
        <p>Loading listings...</p>
    </div>
</div>

<script>
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}

async function loadListings() {
    const q = encodeURIComponent(document.getElementById('searchInput').value.trim());
    const type = encodeURIComponent(document.getElementById('typeFilter').value);
    const cat = encodeURIComponent(document.getElementById('catFilter').value);
    const container = document.getElementById('listingContainer');

    try {
        const res = await fetch(`../controller/BrowseDataController.php?q=${q}&type=${type}&category=${cat}`);
        const data = await res.json();

        if (!data.listings || data.listings.length === 0) {
            container.innerHTML = '<p>No matching listings found.</p>';
            return;
        }

        container.innerHTML = data.listings.map(item => {
            const imgSrc = item.photo ? `../uploads/${escapeHtml(item.photo)}` : 'https://via.placeholder.com/300x170?text=UniHub+Item';
            const isRent = item.listing_type === 'rent';
            const badgeClass = isRent ? 'badge-rent' : 'badge-sell';
            const badgeText = isRent ? 'Rent Out' : 'For Sale';
            const priceLine = isRent
                ? `${Number(item.price).toFixed(0)} Tk Rent + ${Number(item.refundable_amount).toFixed(0)} Tk Refundable`
                : `${Number(item.price).toFixed(0)} Tk`;

            return `
                <div class="listing-card">
                    <img src="${imgSrc}" alt="${escapeHtml(item.title)}">
                    <div class="listing-body">
                        <div>
                            <span class="badge ${badgeClass}">${badgeText}</span>
                            <span class="badge">${escapeHtml(item.category)}</span>
                            <h3 style="margin-top:8px;">${escapeHtml(item.title)}</h3>
                            <div class="listing-meta">By ${escapeHtml(item.seller_name)} (${escapeHtml(item.university || 'Campus')})</div>
                            <div class="price-tag">${priceLine}</div>
                        </div>
                        <a href="listing-details.php?id=${item.id}" class="btn" style="text-align:center;">View Details</a>
                    </div>
                </div>
            `;
        }).join('');
    } catch (err) {
        container.innerHTML = '<p class="err">Failed to load listings via AJAX.</p>';
    }
}

document.addEventListener('DOMContentLoaded', loadListings);
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
