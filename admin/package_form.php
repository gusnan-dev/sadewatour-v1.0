<?php
/**
 * Admin - Package Form (Create / Edit)
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../includes/auth.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$is_edit = $id > 0;
$page_title = $is_edit ? 'Edit Paket Tour' : 'Tambah Paket Tour';

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Fetch existing package data
$pkg = [
    'title' => '',
    'slug' => '',
    'category_id' => '',
    'location' => '',
    'duration' => '',
    'price' => '',
    'discount_price' => '',
    'short_desc' => '',
    'long_desc' => '',
    'itinerary' => '',
    'include_items' => '',
    'exclude_items' => '',
    'meeting_point' => '',
    'is_featured' => 0,
    'is_active' => 1
];
$images = [];

if ($is_edit) {
    $stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
    $stmt->execute([$id]);
    $pkg = $stmt->fetch();
    if (!$pkg) {
        flash('error', 'Paket tidak ditemukan.');
        redirect(ADMIN_URL . '/packages.php');
    }

    $img_stmt = $pdo->prepare("SELECT * FROM package_images WHERE package_id = ? ORDER BY sort_order");
    $img_stmt->execute([$id]);
    $images = $img_stmt->fetchAll();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Token keamanan tidak valid. Silakan coba lagi.');
        redirect(ADMIN_URL . '/package_form.php' . ($is_edit ? "?id=$id" : ''));
    }

    $data = [
        'title' => trim($_POST['title'] ?? ''),
        'slug' => generate_slug(trim($_POST['title'] ?? '')),
        'category_id' => (int) ($_POST['category_id'] ?? 0) ?: null,
        'location' => trim($_POST['location'] ?? ''),
        'duration' => trim($_POST['duration'] ?? ''),
        'price' => (int) ($_POST['price'] ?? 0),
        'discount_price' => ($_POST['discount_price'] ?? '') !== '' ? (int) $_POST['discount_price'] : null,
        'short_desc' => trim($_POST['short_desc'] ?? ''),
        'long_desc' => trim($_POST['long_desc'] ?? ''),
        'itinerary' => trim($_POST['itinerary'] ?? ''),
        'include_items' => trim($_POST['include_items'] ?? ''),
        'exclude_items' => trim($_POST['exclude_items'] ?? ''),
        'meeting_point' => trim($_POST['meeting_point'] ?? ''),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
    ];

    if (empty($data['title'])) {
        flash('error', 'Nama paket wajib diisi.');
        redirect(ADMIN_URL . '/package_form.php' . ($is_edit ? "?id=$id" : ''));
    }

    // Check slug uniqueness
    $slug_check = $pdo->prepare("SELECT id FROM packages WHERE slug = ? AND id != ?");
    $slug_check->execute([$data['slug'], $id]);
    if ($slug_check->fetch()) {
        $data['slug'] .= '-' . time();
    }

    if ($is_edit) {
        $stmt = $pdo->prepare("UPDATE packages SET title=?, slug=?, category_id=?, location=?, duration=?, price=?, discount_price=?, short_desc=?, long_desc=?, itinerary=?, include_items=?, exclude_items=?, meeting_point=?, is_featured=?, is_active=? WHERE id=?");
        $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['category_id'],
            $data['location'],
            $data['duration'],
            $data['price'],
            $data['discount_price'],
            $data['short_desc'],
            $data['long_desc'],
            $data['itinerary'],
            $data['include_items'],
            $data['exclude_items'],
            $data['meeting_point'],
            $data['is_featured'],
            $data['is_active'],
            $id
        ]);
        audit_log($pdo, 'UPDATE_PACKAGE', "Updated package: {$data['title']} (ID: $id)");
    } else {
        $stmt = $pdo->prepare("INSERT INTO packages (title, slug, category_id, location, duration, price, discount_price, short_desc, long_desc, itinerary, include_items, exclude_items, meeting_point, is_featured, is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['category_id'],
            $data['location'],
            $data['duration'],
            $data['price'],
            $data['discount_price'],
            $data['short_desc'],
            $data['long_desc'],
            $data['itinerary'],
            $data['include_items'],
            $data['exclude_items'],
            $data['meeting_point'],
            $data['is_featured'],
            $data['is_active']
        ]);
        $id = (int) $pdo->lastInsertId();
        audit_log($pdo, 'CREATE_PACKAGE', "Created package: {$data['title']} (ID: $id)");
    }

    // Handle image uploads
    if (!empty($_FILES['images']['name'][0])) {
        $sort = count($images);
        foreach ($_FILES['images']['name'] as $key => $name) {
            if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                $file = [
                    'name' => $_FILES['images']['name'][$key],
                    'tmp_name' => $_FILES['images']['tmp_name'][$key],
                    'error' => $_FILES['images']['error'][$key],
                    'size' => $_FILES['images']['size'][$key],
                ];
                $result = upload_image($file, 'packages');
                if (isset($result['path'])) {
                    $pdo->prepare("INSERT INTO package_images (package_id, image_path, sort_order) VALUES (?, ?, ?)")
                        ->execute([$id, $result['path'], $sort++]);
                }
            }
        }
    }

    flash('success', $is_edit ? 'Paket berhasil diupdate.' : 'Paket berhasil ditambahkan.');
    redirect(ADMIN_URL . '/packages.php');
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="max-w-4xl">
    <a href="<?= ADMIN_URL ?>/packages.php"
        class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali ke Daftar Paket
    </a>

    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <?php csrf_field(); ?>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
            <h3 class="font-display font-semibold text-gray-900 border-b border-gray-100 pb-3">Informasi Dasar</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Paket *</label>
                    <input type="text" name="title" value="<?= sanitize($pkg['title']) ?>" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category_id"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $pkg['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                <?= sanitize($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
                    <input type="text" name="location" value="<?= sanitize($pkg['location']) ?>"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"
                        placeholder="Ubud, Kintamani">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Durasi</label>
                    <input type="text" name="duration" value="<?= sanitize($pkg['duration']) ?>"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"
                        placeholder="10-12 Jam">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meeting Point</label>
                    <input type="text" name="meeting_point" value="<?= sanitize($pkg['meeting_point']) ?>"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
            <h3 class="font-display font-semibold text-gray-900 border-b border-gray-100 pb-3">Harga</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Normal (Rp) *</label>
                    <input type="number" name="price" value="<?= $pkg['price'] ?>" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Diskon (Rp) <span
                            class="text-gray-400">opsional</span></label>
                    <input type="number" name="discount_price" value="<?= $pkg['discount_price'] ?>"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
            <h3 class="font-display font-semibold text-gray-900 border-b border-gray-100 pb-3">Deskripsi</h3>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                <textarea name="short_desc" rows="2"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"><?= sanitize($pkg['short_desc']) ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap</label>
                <textarea name="long_desc" rows="5"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"><?= sanitize($pkg['long_desc']) ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Itinerary <span class="text-gray-400">(satu
                        baris per jadwal)</span></label>
                <textarea name="itinerary" rows="6"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-mono focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"><?= sanitize($pkg['itinerary']) ?></textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Include <span
                            class="text-gray-400">(satu per baris)</span></label>
                    <textarea name="include_items" rows="5"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"><?= sanitize($pkg['include_items']) ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Exclude <span
                            class="text-gray-400">(satu per baris)</span></label>
                    <textarea name="exclude_items" rows="5"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"><?= sanitize($pkg['exclude_items']) ?></textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
            <h3 class="font-display font-semibold text-gray-900 border-b border-gray-100 pb-3">Gambar</h3>
            <?php if ($images): ?>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" id="image-list">
                    <?php foreach ($images as $img): ?>
                        <div class="relative group" id="img-<?= $img['id'] ?>">
                            <img src="<?= BASE_URL ?>/<?= sanitize($img['image_path']) ?>"
                                class="w-full h-28 object-cover rounded-xl">
                            <button type="button" onclick="deleteImage(<?= $img['id'] ?>)"
                                class="absolute top-2 right-2 w-7 h-7 bg-red-500 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity text-xs">✕</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Gambar Baru</label>
                <input type="file" name="images[]" multiple accept="image/*"
                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                <p class="text-xs text-gray-400 mt-1">Max 5MB per file. Format: JPG, PNG, WebP</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-display font-semibold text-gray-900 border-b border-gray-100 pb-3 mb-4">Status</h3>
            <div class="flex flex-wrap gap-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" <?= $pkg['is_active'] ? 'checked' : '' ?>
                    class="w-4 h-4 text-primary-600 rounded focus:ring-primary-500">
                    <span class="text-sm text-gray-700">Aktif (tampil di website)</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" <?= $pkg['is_featured'] ? 'checked' : '' ?>
                    class="w-4 h-4 text-yellow-600 rounded focus:ring-yellow-500">
                    <span class="text-sm text-gray-700">Featured (tampil di home)</span>
                </label>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="px-6 py-3 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl font-semibold text-sm shadow-lg shadow-primary-500/25 hover:shadow-xl transition-all">
                <?= $is_edit ? 'Update Paket' : 'Simpan Paket' ?>
            </button>
            <a href="<?= ADMIN_URL ?>/packages.php"
                class="px-6 py-3 bg-gray-100 hover:bg-gray-200 rounded-xl text-sm font-medium transition-colors">Batal</a>
        </div>
    </form>
</div>

<script>
    function deleteImage(imgId) {
        if (!confirm('Hapus gambar ini?')) return;
        fetch('<?= BASE_URL ?>/api/delete_image.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ image_id: imgId })
        })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('img-' + imgId).remove();
                } else {
                    alert(data.error || 'Gagal menghapus gambar');
                }
            });
    }
</script>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>