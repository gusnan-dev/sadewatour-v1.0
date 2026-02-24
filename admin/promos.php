<?php
/**
 * Admin - Promo CRUD
 */
$page_title = 'Promo';
require_once __DIR__ . '/../includes/admin_header.php';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $img = $pdo->prepare("SELECT gambar FROM promos WHERE id = ?");
    $img->execute([$id]);
    $row = $img->fetch();
    if ($row && $row['gambar']) {
        $file = __DIR__ . '/../' . $row['gambar'];
        if (file_exists($file))
            unlink($file);
    }
    $pdo->prepare("DELETE FROM promos WHERE id = ?")->execute([$id]);
    audit_log($pdo, 'DELETE_PROMO', "Deleted promo ID: $id");
    flash('success', 'Promo berhasil dihapus.');
    redirect(ADMIN_URL . '/promos.php');
}

// Toggle active
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];
    $pdo->prepare("UPDATE promos SET is_active = NOT is_active WHERE id = ?")->execute([$id]);
    audit_log($pdo, 'UPDATE_PROMO', "Toggled active for promo ID: $id");
    flash('success', 'Status promo diubah.');
    redirect(ADMIN_URL . '/promos.php');
}

$promos = $pdo->query("SELECT * FROM promos ORDER BY created_at DESC")->fetchAll();
?>

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">
        <?= count($promos) ?> promo
    </p>
    <a href="<?= ADMIN_URL ?>/promo_form.php"
        class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-primary-500/25 hover:shadow-xl transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Promo
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    <?php if (empty($promos)): ?>
        <div class="col-span-full text-center py-12 text-gray-400">Belum ada promo</div>
    <?php else:
        foreach ($promos as $promo): ?>
            <div
                class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                <?php if ($promo['gambar']): ?>
                    <img src="<?= BASE_URL ?>/<?= sanitize($promo['gambar']) ?>" class="w-full h-40 object-cover">
                <?php else: ?>
                    <div class="w-full h-40 bg-gradient-to-br from-primary-100 to-ocean-100 flex items-center justify-center"><span
                            class="text-4xl">🎉</span></div>
                <?php endif; ?>
                <div class="p-5">
                    <div class="flex items-start justify-between mb-2">
                        <h3 class="font-semibold text-gray-900">
                            <?= sanitize($promo['judul']) ?>
                        </h3>
                        <?php if ($promo['is_active']): ?>
                            <span
                                class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                        <?php else: ?>
                            <span
                                class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">Nonaktif</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-sm text-gray-500 mb-3">
                        <?= sanitize(truncate($promo['deskripsi'], 80)) ?>
                    </p>
                    <p class="text-xs text-gray-400 mb-4">
                        <?= $promo['start_date'] ? date('d/m/Y', strtotime($promo['start_date'])) : '-' ?>
                        s/d
                        <?= $promo['end_date'] ? date('d/m/Y', strtotime($promo['end_date'])) : '-' ?>
                    </p>
                    <div class="flex items-center gap-2">
                        <a href="<?= ADMIN_URL ?>/promo_form.php?id=<?= $promo['id'] ?>"
                            class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-medium hover:bg-blue-100 transition-colors">Edit</a>
                        <a href="<?= ADMIN_URL ?>/promos.php?toggle=<?= $promo['id'] ?>"
                            class="px-3 py-1.5 bg-yellow-50 text-yellow-600 rounded-lg text-xs font-medium hover:bg-yellow-100 transition-colors">
                            <?= $promo['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                        </a>
                        <a href="<?= ADMIN_URL ?>/promos.php?delete=<?= $promo['id'] ?>"
                            onclick="return confirmDelete('Hapus promo ini?')"
                            class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-medium hover:bg-red-100 transition-colors">Hapus</a>
                    </div>
                </div>
            </div>
        <?php endforeach; endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>