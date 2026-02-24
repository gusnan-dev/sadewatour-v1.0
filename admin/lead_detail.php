<?php
/**
 * Admin - Lead Detail
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    redirect(ADMIN_URL . '/leads.php');
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Token tidak valid.');
        redirect(ADMIN_URL . '/lead_detail.php?id=' . $id);
    }

    $status = $_POST['status'] ?? 'NEW';
    $admin_notes = trim($_POST['admin_notes'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $no_wa = trim($_POST['no_wa'] ?? '');

    $pdo->prepare("UPDATE leads SET status=?, admin_notes=?, nama=?, no_wa=? WHERE id=?")
        ->execute([$status, $admin_notes, $nama, $no_wa, $id]);

    // Link to customer if WA provided
    if ($no_wa) {
        $cust = $pdo->prepare("SELECT id FROM customers WHERE no_wa = ?");
        $cust->execute([$no_wa]);
        $customer = $cust->fetch();
        if (!$customer && $nama) {
            $pdo->prepare("INSERT INTO customers (nama, no_wa) VALUES (?, ?)")->execute([$nama, $no_wa]);
            $customer_id = (int) $pdo->lastInsertId();
        } else {
            $customer_id = $customer ? $customer['id'] : null;
        }
        if ($customer_id) {
            $pdo->prepare("UPDATE leads SET customer_id = ? WHERE id = ?")->execute([$customer_id, $id]);
        }
    }

    audit_log($pdo, 'UPDATE_LEAD', "Updated lead #$id -> $status");
    flash('success', 'Lead berhasil diupdate.');
    redirect(ADMIN_URL . '/lead_detail.php?id=' . $id);
}

$stmt = $pdo->prepare("SELECT l.*, c.nama as customer_nama FROM leads l LEFT JOIN customers c ON l.customer_id = c.id WHERE l.id = ?");
$stmt->execute([$id]);
$lead = $stmt->fetch();
if (!$lead) {
    flash('error', 'Lead tidak ditemukan.');
    redirect(ADMIN_URL . '/leads.php');
}

$page_title = 'Detail Lead #' . $id;
require_once __DIR__ . '/../includes/admin_header.php';

$statuses = ['NEW', 'CONTACTED', 'BOOKED', 'DONE', 'CANCELED'];
?>

<div class="max-w-3xl">
    <a href="<?= ADMIN_URL ?>/leads.php"
        class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali
    </a>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-display font-semibold text-gray-900 mb-4">Info Lead</h3>
            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-gray-500">Paket</dt>
                    <dd class="font-medium">
                        <?= sanitize($lead['package_title']) ?>
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-500">Tanggal Tour</dt>
                    <dd>
                        <?= sanitize($lead['tanggal'] ?: '-') ?>
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-500">Jumlah Orang</dt>
                    <dd>
                        <?= sanitize($lead['jumlah_orang'] ?: '-') ?>
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-500">Lokasi Jemput</dt>
                    <dd>
                        <?= sanitize($lead['lokasi_jemput'] ?: '-') ?>
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-500">Catatan</dt>
                    <dd>
                        <?= sanitize($lead['catatan'] ?: '-') ?>
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-500">Source</dt>
                    <dd class="text-xs text-gray-400">
                        <?= sanitize($lead['source_page'] ?: '-') ?>
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-500">Dibuat</dt>
                    <dd>
                        <?= date('d M Y H:i', strtotime($lead['created_at'])) ?>
                    </dd>
                </div>
            </dl>
        </div>

        <form method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
            <?php csrf_field(); ?>
            <h3 class="font-display font-semibold text-gray-900 mb-2">Update Lead</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input type="text" name="nama" value="<?= sanitize($lead['nama']) ?>"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No WhatsApp</label>
                <input type="text" name="no_wa" value="<?= sanitize($lead['no_wa']) ?>"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?= $s ?>" <?= $lead['status'] === $s ? 'selected' : '' ?>>
                            <?= $s ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Admin</label>
                <textarea name="admin_notes" rows="3"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none"><?= sanitize($lead['admin_notes']) ?></textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="px-5 py-2.5 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl font-semibold text-sm shadow-lg shadow-primary-500/25 hover:shadow-xl transition-all">Update</button>
                <?php if ($lead['no_wa']): ?>
                    <a href="https://wa.me/<?= sanitize($lead['no_wa']) ?>" target="_blank"
                        class="px-5 py-2.5 bg-green-500 text-white rounded-xl font-semibold text-sm shadow-lg hover:shadow-xl transition-all">Chat
                        WA</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>