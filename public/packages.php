<?php
/**
 * Public - Paket Tour Listing
 */
$page_title = 'Paket Tour';
$page_desc = 'Pilihan paket wisata Bali terbaik dari Sadewa Tour. Tour harian, paket adventure, dan wisata Nusa Penida.';

require_once __DIR__ . '/../includes/header.php';

$category_filter = $_GET['cat'] ?? '';
$search = $_GET['q'] ?? '';

// Get categories
$categories = $pdo->query("SELECT c.*, COUNT(p.id) as pkg_count FROM categories c LEFT JOIN packages p ON c.id = p.category_id AND p.is_active = 1 GROUP BY c.id ORDER BY c.name")->fetchAll();

// Build query
$where = ['p.is_active = 1'];
$params = [];
if ($category_filter) {
    $where[] = 'c.slug = ?';
    $params[] = $category_filter;
}
if ($search) {
    $where[] = '(p.title LIKE ? OR p.location LIKE ? OR p.short_desc LIKE ?)';
    $params = array_merge($params, ["%$search%", "%$search%", "%$search%"]);
}
$where_sql = implode(' AND ', $where);

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug, (SELECT image_path FROM package_images WHERE package_id = p.id ORDER BY sort_order LIMIT 1) as thumbnail FROM packages p LEFT JOIN categories c ON p.category_id = c.id WHERE $where_sql ORDER BY p.is_featured DESC, p.created_at DESC");
$stmt->execute($params);
$packages = $stmt->fetchAll();
?>

<!-- Page Header -->
<section class="bg-gradient-to-br from-ocean-600 to-ocean-800 py-16 lg:py-20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary-400 rounded-full blur-[80px]"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-display font-bold text-3xl lg:text-5xl text-white mb-4">Paket Tour Bali</h1>
        <p class="text-ocean-200 text-lg max-w-2xl mx-auto">Temukan paket tour terbaik untuk liburan impianmu di Bali
        </p>
    </div>
</section>

<!-- Search & Filter -->
<section class="py-8 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
            <!-- Categories -->
            <div class="flex flex-wrap gap-2">
                <a href="<?= BASE_URL ?>/paket-tour"
                    class="px-4 py-2 rounded-xl text-sm font-medium <?= !$category_filter ? 'bg-ocean-600 text-white shadow-lg shadow-ocean-500/25' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' ?> transition-all">
                    Semua
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= BASE_URL ?>/paket-tour?cat=<?= $cat['slug'] ?>"
                        class="px-4 py-2 rounded-xl text-sm font-medium <?= $category_filter === $cat['slug'] ? 'bg-ocean-600 text-white shadow-lg shadow-ocean-500/25' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' ?> transition-all">
                        <?= sanitize($cat['name']) ?> (
                        <?= $cat['pkg_count'] ?>)
                    </a>
                <?php endforeach; ?>
            </div>
            <!-- Search -->
            <form method="GET" action="<?= BASE_URL ?>/paket-tour" class="flex gap-2 w-full lg:w-auto">
                <?php if ($category_filter): ?><input type="hidden" name="cat"
                        value="<?= sanitize($category_filter) ?>">
                <?php endif; ?>
                <input type="text" name="q" value="<?= sanitize($search) ?>" placeholder="Cari paket tour..."
                    class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none w-full lg:w-64">
                <button
                    class="px-4 py-2.5 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl text-sm font-medium transition-colors">Cari</button>
            </form>
        </div>
    </div>
</section>

<!-- Package Grid -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (empty($packages)): ?>
            <div class="text-center py-20">
                <span class="text-5xl mb-4 block">🏝️</span>
                <h3 class="font-display font-semibold text-xl text-gray-900 mb-2">Tidak ada paket ditemukan</h3>
                <p class="text-gray-500 mb-4">Coba ubah filter atau kata kunci pencarian</p>
                <a href="<?= BASE_URL ?>/paket-tour" class="text-primary-600 font-medium hover:underline">Lihat semua paket
                    →</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($packages as $pkg): ?>
                    <a href="<?= BASE_URL ?>/paket/<?= $pkg['slug'] ?>"
                        class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
                        <div class="relative overflow-hidden">
                            <?php if ($pkg['thumbnail']): ?>
                                <img src="<?= BASE_URL ?>/<?= sanitize($pkg['thumbnail']) ?>" alt="<?= sanitize($pkg['title']) ?>"
                                    class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500">
                            <?php else: ?>
                                <div
                                    class="w-full h-56 bg-gradient-to-br from-ocean-200 to-primary-200 flex items-center justify-center">
                                    <span class="text-5xl">🏝️</span></div>
                            <?php endif; ?>
                            <?php if ($pkg['discount_price']): ?>
                                <div
                                    class="absolute top-4 left-4 px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full shadow-lg">
                                    -
                                    <?= round((1 - $pkg['discount_price'] / $pkg['price']) * 100) ?>%
                                </div>
                            <?php endif; ?>
                            <?php if ($pkg['category_name']): ?>
                                <div
                                    class="absolute top-4 right-4 px-3 py-1 bg-white/90 backdrop-blur-sm text-xs font-semibold text-gray-700 rounded-full">
                                    <?= sanitize($pkg['category_name']) ?>
                                </div>
                            <?php endif; ?>
                            <div
                                class="absolute bottom-4 left-4 flex items-center gap-1.5 px-3 py-1.5 bg-black/50 backdrop-blur-sm rounded-full">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="text-white text-xs font-medium">
                                    <?= sanitize($pkg['duration']) ?>
                                </span>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center gap-1.5 text-xs text-gray-400 mb-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                </svg>
                                <?= sanitize($pkg['location']) ?>
                            </div>
                            <h3
                                class="font-display font-semibold text-gray-900 group-hover:text-primary-600 transition-colors mb-2">
                                <?= sanitize($pkg['title']) ?>
                            </h3>
                            <p class="text-sm text-gray-500 mb-4 line-clamp-2">
                                <?= sanitize(truncate($pkg['short_desc'], 100)) ?>
                            </p>
                            <div class="flex items-center justify-between">
                                <div>
                                    <?php if ($pkg['discount_price']): ?>
                                        <span class="text-xs text-gray-400 line-through">
                                            <?= format_rupiah($pkg['price']) ?>
                                        </span><br>
                                        <span class="font-display font-bold text-lg text-primary-600">
                                            <?= format_rupiah($pkg['discount_price']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="font-display font-bold text-lg text-primary-600">
                                            <?= format_rupiah($pkg['price']) ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="text-xs text-gray-400">/orang</span>
                                </div>
                                <span
                                    class="p-2 bg-primary-50 rounded-xl text-primary-600 group-hover:bg-primary-500 group-hover:text-white transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>