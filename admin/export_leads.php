<?php
/**
 * Admin - Export Leads CSV
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$status = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

$where = [];
$params = [];
if ($status) {
    $where[] = "status = ?";
    $params[] = $status;
}
if ($search) {
    $where[] = "(nama LIKE ? OR package_title LIKE ? OR no_wa LIKE ?)";
    $params = array_merge($params, ["%$search%", "%$search%", "%$search%"]);
}
$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare("SELECT * FROM leads $where_sql ORDER BY created_at DESC");
$stmt->execute($params);
$leads = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=leads_' . date('Y-m-d_His') . '.csv');

$output = fopen('php://output', 'w');
// BOM for Excel
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

fputcsv($output, ['ID', 'Nama', 'No WA', 'Paket', 'Tanggal Tour', 'Jumlah Orang', 'Lokasi Jemput', 'Catatan', 'Status', 'Admin Notes', 'Created At']);

foreach ($leads as $lead) {
    fputcsv($output, [
        $lead['id'],
        $lead['nama'],
        $lead['no_wa'],
        $lead['package_title'],
        $lead['tanggal'],
        $lead['jumlah_orang'],
        $lead['lokasi_jemput'],
        $lead['catatan'],
        $lead['status'],
        $lead['admin_notes'],
        $lead['created_at']
    ]);
}
fclose($output);
exit;
