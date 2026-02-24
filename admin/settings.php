<?php
/**
 * Admin - Settings
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Token tidak valid.');
        redirect(ADMIN_URL . '/settings.php');
    }

    $keys = ['whatsapp_number', 'email', 'address', 'instagram', 'company_name', 'company_tagline'];
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            update_setting($pdo, $key, trim($_POST[$key]));
        }
    }
    audit_log($pdo, 'UPDATE_SETTINGS', 'Updated site settings');
    flash('success', 'Pengaturan berhasil disimpan.');
    redirect(ADMIN_URL . '/settings.php');
}

$settings = get_all_settings($pdo);
$page_title = 'Pengaturan';
require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="max-w-2xl">
    <form method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
        <?php csrf_field(); ?>
        <h3 class="font-display font-semibold text-gray-900 border-b border-gray-100 pb-3">Informasi Perusahaan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Perusahaan</label>
                <input type="text" name="company_name" value="<?= sanitize($settings['company_name'] ?? '') ?>"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tagline</label>
                <input type="text" name="company_tagline" value="<?= sanitize($settings['company_tagline'] ?? '') ?>"
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
            </div>
        </div>

        <h3 class="font-display font-semibold text-gray-900 border-b border-gray-100 pb-3 pt-3">Kontak</h3>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp <span
                    class="text-gray-400">(format: 6281xxx)</span></label>
            <input type="text" name="whatsapp_number" value="<?= sanitize($settings['whatsapp_number'] ?? '') ?>"
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none"
                placeholder="6281234567890">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="<?= sanitize($settings['email'] ?? '') ?>"
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
            <textarea name="address" rows="2"
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none"><?= sanitize($settings['address'] ?? '') ?></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Instagram</label>
            <input type="text" name="instagram" value="<?= sanitize($settings['instagram'] ?? '') ?>"
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 outline-none"
                placeholder="@sadewatour">
        </div>
        <button type="submit"
            class="px-6 py-3 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl font-semibold text-sm shadow-lg shadow-primary-500/25 hover:shadow-xl transition-all">Simpan
            Pengaturan</button>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>