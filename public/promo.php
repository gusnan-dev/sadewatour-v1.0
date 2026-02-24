<?php
/**
 * Public - Promo Page
 */
$page_title = 'Promo';
$page_desc = 'Promo dan diskon paket wisata Bali dari Sadewa Tour. Jangan lewatkan penawaran terbaik!';

require_once __DIR__ . '/../includes/header.php';

$promos = $pdo->query("SELECT * FROM promos WHERE is_active = 1 AND (start_date IS NULL OR start_date <= CURDATE()) AND (end_date IS NULL OR end_date >= CURDATE()) ORDER BY created_at DESC")->fetchAll();

// Featured discounted packages
$discounted = $pdo->query("SELECT p.*, (SELECT image_path FROM package_images WHERE package_id = p.id ORDER BY sort_order LIMIT 1) as thumbnail FROM packages p WHERE p.is_active = 1 AND p.discount_price IS NOT NULL AND p.discount_price > 0 ORDER BY (p.price - p.discount_price) DESC LIMIT 6")->fetchAll();
?>

<section
    class="bg-gradient-to-br from-primary-500 via-primary-600 to-ocean-600 py-16 lg:py-20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full blur-[80px]"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-5xl mb-4 block">🎉</span>
        <h1 class="font-display font-bold text-3xl lg:text-5xl text-white mb-4">Promo & Penawaran</h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto">Jangan lewatkan promo spesial dari Sadewa Tour!</p>
    </div>
</section>

<!-- Active Promos -->
<?php if ($promos): ?>
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php foreach ($promos as $promo): ?>
                    <div
                        class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow">
                        <?php if ($promo['gambar']): ?>
                            <img src="<?= BASE_URL ?>/<?= sanitize($promo['gambar']) ?>" class="w-full h-48 object-cover">
                        <?php else: ?>
                            <div
                                class="w-full h-48 bg-gradient-to-br from-primary-100 to-ocean-100 flex items-center justify-center">
                                <span class="text-5xl">🎁</span></div>
                        <?php endif; ?>
                        <div class="p-6">
                            <h3 class="font-display font-bold text-xl text-gray-900 mb-2">
                                <?= sanitize($promo['judul']) ?>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4">
                                <?= sanitize($promo['deskripsi']) ?>
                            </p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-400">
                                    Berlaku:
                                    <?= $promo['start_date'] ? date('d M', strtotime($promo['start_date'])) : '' ?>
                                    -
                                    <?= $promo['end_date'] ? date('d M Y', strtotime($promo['end_date'])) : 'Selamanya' ?>
                                </span>
                                <?php if ($promo['cta_text'] && $promo['cta_link']): ?>
                                    <a href="<?= sanitize($promo['cta_link']) ?>"
                                        class="px-4 py-2 bg-primary-500 text-white rounded-xl text-sm font-semibold hover:bg-primary-600 transition-colors">
                                        <?= sanitize($promo['cta_text']) ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Discounted Packages -->
<?php if ($discounted): ?>
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-display font-bold text-2xl text-gray-900 mb-6 text-center">🔥 Paket Diskon</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($discounted as $pkg): ?>
                    <a href="<?= BASE_URL ?>/paket/<?= $pkg['slug'] ?>"
                        class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all">
                        <div class="relative">
                            <?php if ($pkg['thumbnail']): ?>
                                <img src="<?= BASE_URL ?>/<?= sanitize($pkg['thumbnail']) ?>"
                                    class="w-full h-48 object-cover group-hover:scale-105 transition-transform">
                            <?php else: ?>
                                <div
                                    class="w-full h-48 bg-gradient-to-br from-ocean-200 to-primary-200 flex items-center justify-center">
                                    <span class="text-4xl">🏝️</span></div>
                            <?php endif; ?>
                            <div class="absolute top-3 left-3 px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full">-
                                <?= round((1 - $pkg['discount_price'] / $pkg['price']) * 100) ?>%
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 group-hover:text-primary-600 mb-1">
                                <?= sanitize($pkg['title']) ?>
                            </h3>
                            <div>
                                <span class="text-xs text-gray-400 line-through">
                                    <?= format_rupiah($pkg['price']) ?>
                                </span>
                                <span class="font-display font-bold text-primary-600 ml-1">
                                    <?= format_rupiah($pkg['discount_price']) ?>
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (empty($promos) && empty($discounted)): ?>
    <section class="py-20 text-center">
        <div class="max-w-7xl mx-auto px-4">
            <span class="text-5xl mb-4 block">📭</span>
            <h3 class="font-display font-semibold text-xl text-gray-900 mb-2">Belum Ada Promo</h3>
            <p class="text-gray-500 mb-4">Nantikan promo menarik dari kami!</p>
            <a href="<?= BASE_URL ?>/paket-tour" class="text-primary-600 font-medium hover:underline">Lihat Paket Tour →</a>
        </div>
    </section>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>