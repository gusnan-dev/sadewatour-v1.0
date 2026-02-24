<?php
/**
 * Admin - Audit Log
 */
$page_title = 'Audit Log';
require_once __DIR__ . '/../includes/admin_header.php';

$page_num = max(1, (int) ($_GET['p'] ?? 1));
$per_page = 30;
$offset = ($page_num - 1) * $per_page;

$total = $pdo->query("SELECT COUNT(*) FROM audit_logs")->fetchColumn();
$total_pages = max(1, ceil($total / $per_page));

$stmt = $pdo->prepare("SELECT al.*, a.username FROM audit_logs al LEFT JOIN admins a ON al.admin_id = a.id ORDER BY al.created_at DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $per_page, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll();
?>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Waktu</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Admin</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Aksi</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada log</td>
                    </tr>
                <?php else:
                    foreach ($logs as $log): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 text-gray-500 text-xs whitespace-nowrap">
                                <?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?>
                            </td>
                            <td class="px-6 py-3 font-medium">
                                <?= sanitize($log['username'] ?? 'System') ?>
                            </td>
                            <td class="px-6 py-3"><span
                                    class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                    <?= sanitize($log['action']) ?>
                                </span></td>
                            <td class="px-6 py-3 text-gray-600 max-w-md truncate">
                                <?= sanitize($log['detail']) ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($total_pages > 1): ?>
        <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-center gap-1">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="<?= ADMIN_URL ?>/audit_log.php?p=<?= $i ?>"
                    class="px-3 py-1.5 rounded-lg text-sm <?= $i == $page_num ? 'bg-primary-500 text-white' : 'hover:bg-gray-100 text-gray-600' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>