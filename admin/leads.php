<?php
/**
 * Admin - Leads / Pesanan
 */
$page_title = 'Leads / Pesanan';
require_once __DIR__ . '/../includes/admin_header.php';

// Handle status update via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    if (verify_csrf()) {
        $lead_id = (int) $_POST['lead_id'];
        $new_status = $_POST['new_status'];
        $valid = ['NEW', 'CONTACTED', 'BOOKED', 'DONE', 'CANCELED'];
        if (in_array($new_status, $valid)) {
            $pdo->prepare("UPDATE leads SET status = ? WHERE id = ?")->execute([$new_status, $lead_id]);
            audit_log($pdo, 'UPDATE_LEAD_STATUS', "Lead #$lead_id -> $new_status");
            flash('success', 'Status lead diupdate.');
        }
    }
    redirect(ADMIN_URL . '/leads.php?' . http_build_query(array_filter(['status' => $_GET['status'] ?? '', 'search' => $_GET['search'] ?? ''])));
}

// Filters
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';
$page_num = max(1, (int) ($_GET['p'] ?? 1));
$per_page = 20;
$offset = ($page_num - 1) * $per_page;

$where = [];
$params = [];
if ($status_filter) {
    $where[] = "l.status = ?";
    $params[] = $status_filter;
}
if ($search) {
    $where[] = "(l.nama LIKE ? OR l.package_title LIKE ? OR l.no_wa LIKE ?)";
    $params = array_merge($params, ["%$search%", "%$search%", "%$search%"]);
}

$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare("SELECT COUNT(*) FROM leads l $where_sql");
$count->execute($params);
$total = $count->fetchColumn();
$total_pages = max(1, ceil($total / $per_page));

$stmt = $pdo->prepare("SELECT l.* FROM leads l $where_sql ORDER BY l.created_at DESC LIMIT $per_page OFFSET $offset");
$stmt->execute($params);
$leads = $stmt->fetchAll();

$statuses = ['NEW', 'CONTACTED', 'BOOKED', 'DONE', 'CANCELED'];
$status_colors = [
    'NEW' => 'bg-blue-100 text-blue-700',
    'CONTACTED' => 'bg-yellow-100 text-yellow-700',
    'BOOKED' => 'bg-green-100 text-green-700',
    'DONE' => 'bg-gray-100 text-gray-700',
    'CANCELED' => 'bg-red-100 text-red-700',
];
?>

<!-- Filters -->
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 mb-6">
    <div class="flex flex-wrap gap-2">
        <a href="<?= ADMIN_URL ?>/leads.php"
            class="px-4 py-2 rounded-xl text-sm font-medium <?= !$status_filter ? 'bg-gray-900 text-white' : 'bg-white text-gray-600 hover:bg-gray-100' ?> transition-colors">Semua
            (
            <?= $total ?>)
        </a>
        <?php foreach ($statuses as $s):
            $cnt = $pdo->prepare("SELECT COUNT(*) FROM leads WHERE status = ?");
            $cnt->execute([$s]);
            ?>
            <a href="<?= ADMIN_URL ?>/leads.php?status=<?= $s ?>"
                class="px-4 py-2 rounded-xl text-sm font-medium <?= $status_filter === $s ? 'bg-gray-900 text-white' : 'bg-white text-gray-600 hover:bg-gray-100' ?> transition-colors">
                <?= $s ?> (
                <?= $cnt->fetchColumn() ?>)
            </a>
        <?php endforeach; ?>
    </div>
    <div class="flex gap-2 w-full lg:w-auto">
        <form method="GET" class="flex gap-2 w-full lg:w-auto">
            <input type="hidden" name="status" value="<?= sanitize($status_filter) ?>">
            <input type="text" name="search" value="<?= sanitize($search) ?>" placeholder="Cari nama, paket, WA..."
                class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none w-full lg:w-56">
            <button
                class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 rounded-xl text-sm font-medium transition-colors">Cari</button>
        </form>
        <a href="<?= ADMIN_URL ?>/export_leads.php?status=<?= urlencode($status_filter) ?>&search=<?= urlencode($search) ?>"
            class="inline-flex items-center gap-1 px-4 py-2.5 bg-green-50 text-green-700 hover:bg-green-100 rounded-xl text-sm font-medium transition-colors whitespace-nowrap">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            CSV
        </a>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">#</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Nama</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Paket</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">No WA</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Tanggal Tour</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Dibuat</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($leads)): ?>
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-400">Tidak ada data</td>
                    </tr>
                <?php else:
                    foreach ($leads as $lead): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-gray-400">
                                <?= $lead['id'] ?>
                            </td>
                            <td class="px-4 py-3 font-medium text-gray-900">
                                <?= sanitize($lead['nama'] ?: '-') ?>
                            </td>
                            <td class="px-4 py-3 text-gray-600 max-w-[200px] truncate">
                                <?= sanitize($lead['package_title']) ?>
                            </td>
                            <td class="px-4 py-3">
                                <?php if ($lead['no_wa']): ?>
                                    <a href="https://wa.me/<?= sanitize($lead['no_wa']) ?>" target="_blank"
                                        class="text-green-600 hover:underline">
                                        <?= sanitize($lead['no_wa']) ?>
                                    </a>
                                <?php else: ?>-
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                <?= sanitize($lead['tanggal'] ?: '-') ?>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" class="inline">
                                    <?php csrf_field(); ?>
                                    <input type="hidden" name="lead_id" value="<?= $lead['id'] ?>">
                                    <input type="hidden" name="update_status" value="1">
                                    <select name="new_status" onchange="this.form.submit()"
                                        class="text-xs font-semibold px-2 py-1 rounded-full border-0 cursor-pointer <?= $status_colors[$lead['status']] ?>">
                                        <?php foreach ($statuses as $s): ?>
                                            <option value="<?= $s ?>" <?= $lead['status'] === $s ? 'selected' : '' ?>>
                                                <?= $s ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-gray-400 text-xs">
                                <?= date('d/m/Y H:i', strtotime($lead['created_at'])) ?>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="<?= ADMIN_URL ?>/lead_detail.php?id=<?= $lead['id'] ?>"
                                    class="text-primary-600 hover:text-primary-700 font-medium text-xs">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($total_pages > 1): ?>
        <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-center gap-1">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="<?= ADMIN_URL ?>/leads.php?p=<?= $i ?>&status=<?= urlencode($status_filter) ?>&search=<?= urlencode($search) ?>"
                    class="px-3 py-1.5 rounded-lg text-sm <?= $i == $page_num ? 'bg-primary-500 text-white' : 'hover:bg-gray-100 text-gray-600' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>