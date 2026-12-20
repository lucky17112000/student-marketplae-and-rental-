<?php
require_once __DIR__ . '/AuthController.php';
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

require_once __DIR__ . '/../model/ListingModel.php';

header('Content-Type: application/json; charset=utf-8');

$keyword  = trim($_GET['q'] ?? '');
$type     = trim($_GET['type'] ?? '');
$category = trim($_GET['category'] ?? '');

$listings = searchPublishedListings($conn, $keyword, $type, $category);
echo json_encode([
    'current_user_id' => (int)$_SESSION['user_id'],
    'listings' => $listings
]);
?>
