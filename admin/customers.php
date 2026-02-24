<?php
/**
 * Admin - Customer Management
 */
$page_title = 'Pelanggan';
require_once __DIR__ . '/../includes/admin_header.php';

$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

$where = [];
$params = [];
if ($status_filter) {
    $where[] = "c.status = ?";
    $params[] = $status_filter;
}
if ($search) {
    $where[] = "(c.nama LIKE ? OR c.no_wa LIKE ?)";
    $params = array_merge($params, ["%$search%", "%$search%"]);
}
$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare("SELECT c.*, (SELECT COUNT(*) FROM leads WHERE customer_id = c.id) as total_orders FROM customers c $where_sql ORDER BY c.created_at DESC");
$stmt->execute($params);
$customers = $stmt->fetchAll();

$cust_statuses = ['NEW', 'RETURNING', 'VIP', 'BLACKLIST'];
$cust_colors = [
    'NEW' => 'bg-blue-100 text-blue-700',
    'RETURNING' => 'bg-green-100 text-green-700',
    'VIP' => 'bg-yellow-100 text-yellow-700',
    'BLACKLIST' => 'bg-red-100 text-red-700',
];
?>

<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
    <div class="flex flex-wrap gap-2">
        <a href="<?= ADMIN_URL ?>/customers.php"
            class="px-3 py-1.5 rounded-lg text-xs font-medium <?= !$status_filter ? 'bg-gray-900 text-white' : 'bg-white text-gray-600 hover:bg-gray-100' ?>">Semua</a>
        <?php foreach ($cust_statuses as $s): ?>
            <a href="<?= ADMIN_URL ?>/customers.php?status=<?= $s ?>"
                class="px-3 py-1.5 rounded-lg text-xs font-medium <?= $status_filter === $s ? 'bg-gray-900 text-white' : 'bg-white text-gray-600 hover:bg-gray-100' ?>">
                <?= $s ?>
            </a>
        <?php endforeach; ?>
    </div>
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="<?= sanitize($search) ?>" placeholder="Cari nama/WA..."
            class="px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none w-48">
        <button class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl text-sm">Cari</button>
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Nama</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">No WA</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Status</th>
                    <th class="px-6 py-3 text-center font-medium text-gray-500">Total Orders</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Terdaftar</th>
                    <th class="px-6 py-3 text-right font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($customers)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada pelanggan</td>
                    </tr>
                <?php else:
                    foreach ($customers as $cust): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 font-medium text-gray-900">
                                <?= sanitize($cust['nama']) ?>
                            </td>
                            <td class="px-6 py-3">
                                <?php if ($cust['no_wa']): ?>
                                    <a href="https://wa.me/<?= sanitize($cust['no_wa']) ?>" target="_blank"
                                        class="text-green-600 hover:underline">
                                        <?= sanitize($cust['no_wa']) ?>
                                    </a>
                                <?php else: ?>-
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-3"><span
                                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold <?= $cust_colors[$cust['status']] ?>">
                                    <?= $cust['status'] ?>
                                </span></td>
                            <td class="px-6 py-3 text-center">
                                <?= $cust['total_orders'] ?>
                            </td>
                            <td class="px-6 py-3 text-gray-400 text-xs">
                                <?= date('d/m/Y', strtotime($cust['created_at'])) ?>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <a href="<?= ADMIN_URL ?>/customer_form.php?id=<?= $cust['id'] ?>"
                                    class="text-primary-600 hover:text-primary-700 font-medium text-xs">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>