<?php
/**
 * API - Delete Package Image
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers.php';

header('Content-Type: application/json');

if (!is_admin_logged_in()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$image_id = (int) ($data['image_id'] ?? 0);

if (!$image_id) {
    echo json_encode(['error' => 'Invalid image ID']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM package_images WHERE id = ?");
$stmt->execute([$image_id]);
$img = $stmt->fetch();

if ($img) {
    $file = __DIR__ . '/../' . $img['image_path'];
    if (file_exists($file))
        unlink($file);
    $pdo->prepare("DELETE FROM package_images WHERE id = ?")->execute([$image_id]);
    audit_log($pdo, 'DELETE_IMAGE', "Deleted image ID: $image_id from package: {$img['package_id']}");
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'Image not found']);
}
