<?php
/**
 * Admin - Promo Form (Create / Edit)
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$is_edit = $id > 0;
$page_title = $is_edit ? 'Edit Promo' : 'Tambah Promo';

$promo = ['judul' => '', 'deskripsi' => '', 'gambar' => '', 'cta_text' => '', 'cta_link' => '', 'is_active' => 1, 'start_date' => '', 'end_date' => ''];

if ($is_edit) {
    $stmt = $pdo->prepare("SELECT * FROM promos WHERE id = ?");
    $stmt->execute([$id]);
    $promo = $stmt->fetch();
    if (!$promo) {
        flash('error', 'Promo tidak ditemukan.');
        redirect(ADMIN_URL . '/promos.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Token tidak valid.');
        redirect(ADMIN_URL . '/promo_form.php' . ($is_edit ? "?id=$id" : ''));
    }

    $data = [
        'judul' => trim($_POST['judul'] ?? ''),
        'deskripsi' => trim($_POST['deskripsi'] ?? ''),
        'cta_text' => trim($_POST['cta_text'] ?? ''),
        'cta_link' => trim($_POST['cta_link'] ?? ''),
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
        'start_date' => $_POST['start_date'] ?: null,
        'end_date' => $_POST['end_date'] ?: null,
    ];

    $gambar_path = $promo['gambar'];
    if (!empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $result = upload_image($_FILES['gambar'], 'promos');
        if (isset($result['path'])) {
            // Delete old image
            if ($gambar_path) {
                $old = __DIR__ . '/../' . $gambar_path;
                if (file_exists($old))
                    unlink($old);
            }
            $gambar_path = $result['path'];
        }
    }

    if ($is_edit) {
        $stmt = $pdo->prepare("UPDATE promos SET judul=?, deskripsi=?, gambar=?, cta_text=?, cta_link=?, is_active=?, start_date=?, end_date=? WHERE id=?");
        $stmt->execute([$data['judul'], $data['deskripsi'], $gambar_path, $data['cta_text'], $data['cta_link'], $data['is_active'], $data['start_date'], $data['end_date'], $id]);
        audit_log($pdo, 'UPDATE_PROMO', "Updated promo: {$data['judul']} (ID: $id)");
    } else {
        $stmt = $pdo->prepare("INSERT INTO promos (judul, deskripsi, gambar, cta_text, cta_link, is_active, start_date, end_date) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([$data['judul'], $data['deskripsi'], $gambar_path, $data['cta_text'], $data['cta_link'], $data['is_active'], $data['start_date'], $data['end_date']]);
        audit_log($pdo, 'CREATE_PROMO', "Created promo: {$data['judul']}");
    }

    flash('success', $is_edit ? 'Promo diupdate.' : 'Promo ditambahkan.');
    redirect(ADMIN_URL . '/promos.php');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="max-w-2xl">
    <a href="<?= ADMIN_URL ?>/promos.php"
        class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali
    </a>

    <form method="POST" enctype="multipart/form-data"
        class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
        <?php csrf_field(); ?>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Promo *</label>
            <input type="text" name="judul" value="<?= sanitize($promo['judul']) ?>" required
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"><?= sanitize($promo['deskripsi']) ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
            <?php if ($promo['gambar']): ?>
                <img src="<?= BASE_URL ?>/<?= sanitize($promo['gambar']) ?>" class="w-40 h-24 object-cover rounded-xl mb-2">
            <?php endif; ?>
            <input type="file" name="gambar" accept="image/*"
                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Teks Tombol CTA</label>
                <input type="text" name="cta_text" value="<?= sanitize($promo['cta_text']) ?>"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"
                    placeholder="Lihat Promo">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Link CTA</label>
                <input type="text" name="cta_link" value="<?= sanitize($promo['cta_link']) ?>"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"
                    placeholder="/paket-tour">
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="<?= $promo['start_date'] ?>"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Berakhir</label>
                <input type="date" name="end_date" value="<?= $promo['end_date'] ?>"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
            </div>
        </div>
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" <?= $promo['is_active'] ? 'checked' : '' ?> class="w-4 h-4
            text-primary-600 rounded focus:ring-primary-500">
            <span class="text-sm text-gray-700">Promo Aktif</span>
        </label>
        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                class="px-6 py-3 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl font-semibold text-sm shadow-lg shadow-primary-500/25 hover:shadow-xl transition-all">
                <?= $is_edit ? 'Update' : 'Simpan' ?>
            </button>
            <a href="<?= ADMIN_URL ?>/promos.php"
                class="px-6 py-3 bg-gray-100 hover:bg-gray-200 rounded-xl text-sm font-medium transition-colors">Batal</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>