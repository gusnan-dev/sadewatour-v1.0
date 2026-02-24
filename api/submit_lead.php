<?php
/**
 * API - Submit Lead (from WhatsApp modal form)
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}

$package_title = trim($data['package_title'] ?? '');
$nama = trim($data['nama'] ?? '');
$tanggal = trim($data['tanggal'] ?? '');
$jumlah_orang = trim($data['jumlah_orang'] ?? '');
$no_wa = trim($data['no_wa'] ?? '');
$lokasi_jemput = trim($data['lokasi_jemput'] ?? '');
$catatan = trim($data['catatan'] ?? '');
$source_page = trim($data['source_page'] ?? '');

if (empty($package_title)) {
    echo json_encode(['error' => 'Nama paket wajib diisi']);
    exit;
}

// Save lead
$stmt = $pdo->prepare("INSERT INTO leads (package_title, tanggal, jumlah_orang, nama, no_wa, lokasi_jemput, catatan, source_page) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$package_title, $tanggal, $jumlah_orang, $nama, $no_wa, $lokasi_jemput, $catatan, $source_page]);
$lead_id = (int) $pdo->lastInsertId();

// Auto-create customer if WA provided
if ($no_wa) {
    $cust = $pdo->prepare("SELECT id FROM customers WHERE no_wa = ?");
    $cust->execute([$no_wa]);
    $existing = $cust->fetch();
    if ($existing) {
        $customer_id = $existing['id'];
    } else {
        $pdo->prepare("INSERT INTO customers (nama, no_wa) VALUES (?, ?)")->execute([$nama ?: 'Unknown', $no_wa]);
        $customer_id = (int) $pdo->lastInsertId();
    }
    $pdo->prepare("UPDATE leads SET customer_id = ? WHERE id = ?")->execute([$customer_id, $lead_id]);
}

// Build WhatsApp message
$wa_number = get_setting($pdo, 'whatsapp_number', '6285137781891');
$message = "Halo Admin Sadewa Tour, saya ingin pesan paket *{$package_title}*.";
if ($tanggal)
    $message .= "\nTanggal: {$tanggal}";
if ($jumlah_orang)
    $message .= "\nJumlah orang: {$jumlah_orang}";
if ($lokasi_jemput)
    $message .= "\nLokasi jemput: {$lokasi_jemput}";
if ($nama)
    $message .= "\nNama: {$nama}";
if ($catatan)
    $message .= "\nCatatan: {$catatan}";

$wa_url = "https://wa.me/{$wa_number}?text=" . urlencode($message);

echo json_encode([
    'success' => true,
    'lead_id' => $lead_id,
    'wa_url' => $wa_url
]);
