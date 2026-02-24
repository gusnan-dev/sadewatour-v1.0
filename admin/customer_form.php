<?php
/**
 * Admin - Customer Form (Edit)
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);
if (!$id)
    redirect(ADMIN_URL . '/customers.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Token tidak valid.');
        redirect(ADMIN_URL . '/customer_form.php?id=' . $id);
    }

    $nama = trim($_POST['nama'] ?? '');
    $no_wa = trim($_POST['no_wa'] ?? '');
    $catatan = trim($_POST['catatan'] ?? '');
    $status = $_POST['status'] ?? 'NEW';

    $pdo->prepare("UPDATE customers SET nama=?, no_wa=?, catatan=?, status=? WHERE id=?")->execute([$nama, $no_wa, $catatan, $status, $id]);
    audit_log($pdo, 'UPDATE_CUSTOMER', "Updated customer #$id: $nama");
    flash('success', 'Pelanggan berhasil diupdate.');
    redirect(ADMIN_URL . '/customers.php');
}

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$id]);
$cust = $stmt->fetch();
if (!$cust) {
    flash('error', 'Pelanggan tidak ditemukan.');
    redirect(ADMIN_URL . '/customers.php');
}

// Get related leads
$leads = $pdo->prepare("SELECT * FROM leads WHERE customer_id = ? ORDER BY created_at DESC");
$leads->execute([$id]);
$cust_leads = $leads->fetchAll();

$page_title = 'Edit Pelanggan';
require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="max-w-3xl">
    <a href="<?= ADMIN_URL ?>/customers.php"
        class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali
    </a>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <form method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
            <?php csrf_field(); ?>
            <h3 class="font-display font-semibold text-gray-900 border-b border-gray-100 pb-3">Data Pelanggan</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" name="nama" value="<?= sanitize($cust['nama']) ?>" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No WhatsApp</label>
                <input type="text" name="no_wa" value="<?= sanitize($cust['no_wa']) ?>"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    <?php foreach (['NEW', 'RETURNING', 'VIP', 'BLACKLIST'] as $s): ?>
                        <option value="<?= $s ?>" <?= $cust['status'] === $s ? 'selected' : '' ?>>
                            <?= $s ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                <textarea name="catatan" rows="3"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none"><?= sanitize($cust['catatan']) ?></textarea>
            </div>
            <button type="submit"
                class="px-5 py-2.5 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl font-semibold text-sm shadow-lg shadow-primary-500/25 hover:shadow-xl transition-all">Update</button>
        </form>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-display font-semibold text-gray-900 border-b border-gray-100 pb-3 mb-4">Riwayat Pesanan (
                <?= count($cust_leads) ?>)
            </h3>
            <?php if (empty($cust_leads)): ?>
                <p class="text-sm text-gray-400">Belum ada pesanan</p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($cust_leads as $cl): ?>
                        <a href="<?= ADMIN_URL ?>/lead_detail.php?id=<?= $cl['id'] ?>"
                            class="block p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                            <p class="font-medium text-sm text-gray-900">
                                <?= sanitize($cl['package_title']) ?>
                            </p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-xs text-gray-400">
                                    <?= date('d/m/Y', strtotime($cl['created_at'])) ?>
                                </span>
                                <span
                                    class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold <?= ['NEW' => 'bg-blue-100 text-blue-700', 'CONTACTED' => 'bg-yellow-100 text-yellow-700', 'BOOKED' => 'bg-green-100 text-green-700', 'DONE' => 'bg-gray-100 text-gray-700', 'CANCELED' => 'bg-red-100 text-red-700'][$cl['status']] ?>">
                                    <?= $cl['status'] ?>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>