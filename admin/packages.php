<?php
/**
 * Admin - Paket Tour CRUD
 */
$page_title = 'Paket Tour';
require_once __DIR__ . '/../includes/admin_header.php';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    // Delete images from disk
    $imgs = $pdo->prepare("SELECT image_path FROM package_images WHERE package_id = ?");
    $imgs->execute([$id]);
    while ($img = $imgs->fetch()) {
        $file = __DIR__ . '/../' . $img['image_path'];
        if (file_exists($file))
            unlink($file);
    }
    $stmt = $pdo->prepare("DELETE FROM packages WHERE id = ?");
    $stmt->execute([$id]);
    audit_log($pdo, 'DELETE_PACKAGE', "Deleted package ID: $id");
    flash('success', 'Paket berhasil dihapus.');
    redirect(ADMIN_URL . '/packages.php');
}

// Toggle featured/active
if (isset($_GET['toggle']) && isset($_GET['field']) && is_numeric($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];
    $field = $_GET['field'] === 'featured' ? 'is_featured' : 'is_active';
    $pdo->prepare("UPDATE packages SET $field = NOT $field WHERE id = ?")->execute([$id]);
    audit_log($pdo, 'UPDATE_PACKAGE', "Toggled $field for package ID: $id");
    flash('success', 'Status paket berhasil diubah.');
    redirect(ADMIN_URL . '/packages.php');
}

// Fetch packages
$search = $_GET['search'] ?? '';
$where = '';
$params = [];
if ($search) {
    $where = "WHERE p.title LIKE ? OR c.name LIKE ?";
    $params = ["%$search%", "%$search%"];
}

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name, (SELECT image_path FROM package_images WHERE package_id = p.id ORDER BY sort_order LIMIT 1) as thumbnail FROM packages p LEFT JOIN categories c ON p.category_id = c.id $where ORDER BY p.created_at DESC");
$stmt->execute($params);
$packages = $stmt->fetchAll();
?>

<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
    <form method="GET" class="flex gap-2 w-full sm:w-auto">
        <input type="text" name="search" value="<?= sanitize($search) ?>" placeholder="Cari paket..."
            class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none w-full sm:w-64">
        <button
            class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 rounded-xl text-sm font-medium transition-colors">Cari</button>
    </form>
    <a href="<?= ADMIN_URL ?>/package_form.php"
        class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-primary-500/25 hover:shadow-xl transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Paket
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Paket</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Kategori</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Harga</th>
                    <th class="px-6 py-3 text-center font-medium text-gray-500">Featured</th>
                    <th class="px-6 py-3 text-center font-medium text-gray-500">Aktif</th>
                    <th class="px-6 py-3 text-right font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($packages)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada paket tour</td>
                    </tr>
                <?php else:
                    foreach ($packages as $pkg): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-3">
                                <div class="flex items-center gap-3">
                                    <?php if ($pkg['thumbnail']): ?>
                                        <img src="<?= BASE_URL ?>/<?= sanitize($pkg['thumbnail']) ?>"
                                            class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                                    <?php else: ?>
                                        <div
                                            class="w-12 h-12 rounded-lg bg-gray-200 flex items-center justify-center flex-shrink-0">
                                            <span class="text-gray-400 text-xs">No img</span></div>
                                    <?php endif; ?>
                                    <div>
                                        <p class="font-medium text-gray-900">
                                            <?= sanitize(truncate($pkg['title'], 40)) ?>
                                        </p>
                                        <p class="text-xs text-gray-400">
                                            <?= sanitize($pkg['location'] ?? '') ?> ·
                                            <?= sanitize($pkg['duration'] ?? '') ?>
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-gray-600">
                                <?= sanitize($pkg['category_name'] ?? '-') ?>
                            </td>
                            <td class="px-6 py-3">
                                <?php if ($pkg['discount_price']): ?>
                                    <span class="line-through text-gray-400 text-xs">
                                        <?= format_rupiah($pkg['price']) ?>
                                    </span><br>
                                    <span class="text-green-600 font-semibold">
                                        <?= format_rupiah($pkg['discount_price']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="font-semibold">
                                        <?= format_rupiah($pkg['price']) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <a href="<?= ADMIN_URL ?>/packages.php?toggle=<?= $pkg['id'] ?>&field=featured"
                                    class="inline-flex">
                                    <?php if ($pkg['is_featured']): ?>
                                        <span
                                            class="w-8 h-8 rounded-lg bg-yellow-100 text-yellow-600 flex items-center justify-center">★</span>
                                    <?php else: ?>
                                        <span
                                            class="w-8 h-8 rounded-lg bg-gray-100 text-gray-400 flex items-center justify-center">☆</span>
                                    <?php endif; ?>
                                </a>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <a href="<?= ADMIN_URL ?>/packages.php?toggle=<?= $pkg['id'] ?>&field=active"
                                    class="inline-flex">
                                    <?php if ($pkg['is_active']): ?>
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                                    <?php else: ?>
                                        <span
                                            class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Nonaktif</span>
                                    <?php endif; ?>
                                </a>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="<?= BASE_URL ?>/paket/<?= $pkg['slug'] ?>" target="_blank"
                                        class="p-2 hover:bg-gray-100 rounded-lg transition-colors" title="Preview">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    <a href="<?= ADMIN_URL ?>/package_form.php?id=<?= $pkg['id'] ?>"
                                        class="p-2 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <a href="<?= ADMIN_URL ?>/packages.php?delete=<?= $pkg['id'] ?>"
                                        onclick="return confirmDelete('Hapus paket ini?')"
                                        class="p-2 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>