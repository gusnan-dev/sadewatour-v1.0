<?php
/**
 * Public - Package Detail
 */
$slug = $_GET['slug'] ?? '';
if (!$slug)
    redirect(BASE_URL . '/paket-tour');

$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM packages p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ? AND p.is_active = 1");
$stmt->execute([$slug]);
$pkg = $stmt->fetch();

if (!$pkg)
    redirect(BASE_URL . '/paket-tour');

$page_title = $pkg['title'];
$page_desc = $pkg['short_desc'];

// Get images
$imgs = $pdo->prepare("SELECT * FROM package_images WHERE package_id = ? ORDER BY sort_order");
$imgs->execute([$pkg['id']]);
$images = $imgs->fetchAll();

// Related packages
$related = $pdo->prepare("SELECT p.*, (SELECT image_path FROM package_images WHERE package_id = p.id ORDER BY sort_order LIMIT 1) as thumbnail FROM packages p WHERE p.is_active = 1 AND p.id != ? AND p.category_id = ? LIMIT 3");
$related->execute([$pkg['id'], $pkg['category_id']]);
$related_pkgs = $related->fetchAll();

require_once __DIR__ . '/../includes/header.php';
$wa_number = $settings['whatsapp_number'] ?? '';
$display_price = $pkg['discount_price'] ?: $pkg['price'];
?>

<!-- Breadcrumb -->
<div class="bg-gray-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex items-center gap-2 text-sm text-gray-500">
            <a href="<?= BASE_URL ?>/" class="hover:text-primary-600">Home</a>
            <span>›</span>
            <a href="<?= BASE_URL ?>/paket-tour" class="hover:text-primary-600">Paket Tour</a>
            <span>›</span>
            <span class="text-gray-900 font-medium truncate">
                <?= sanitize($pkg['title']) ?>
            </span>
        </nav>
    </div>
</div>

<section class="py-8 lg:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
            <!-- Left: Images + Details -->
            <div class="lg:col-span-3 space-y-8">
                <!-- Gallery -->
                <div>
                    <?php if ($images): ?>
                        <div class="relative rounded-2xl overflow-hidden mb-3" id="main-gallery">
                            <img id="main-image" src="<?= BASE_URL ?>/<?= sanitize($images[0]['image_path']) ?>"
                                alt="<?= sanitize($pkg['title']) ?>" class="w-full h-72 sm:h-96 object-cover">
                            <?php if ($pkg['discount_price']): ?>
                                <div
                                    class="absolute top-4 left-4 px-4 py-2 bg-red-500 text-white text-sm font-bold rounded-xl shadow-lg">
                                    HEMAT
                                    <?= format_rupiah($pkg['price'] - $pkg['discount_price']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if (count($images) > 1): ?>
                            <div class="flex gap-2 overflow-x-auto pb-2">
                                <?php foreach ($images as $i => $img): ?>
                                    <img src="<?= BASE_URL ?>/<?= sanitize($img['image_path']) ?>"
                                        onclick="document.getElementById('main-image').src=this.src"
                                        class="w-20 h-20 rounded-xl object-cover cursor-pointer border-2 <?= $i === 0 ? 'border-primary-500' : 'border-transparent' ?> hover:border-primary-400 transition-colors flex-shrink-0 gallery-thumb">
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div
                            class="w-full h-72 sm:h-96 bg-gradient-to-br from-ocean-200 to-primary-200 rounded-2xl flex items-center justify-center">
                            <span class="text-7xl">🏝️</span></div>
                    <?php endif; ?>
                </div>

                <!-- Description -->
                <div>
                    <h2 class="font-display font-bold text-2xl text-gray-900 mb-4">Tentang Paket Ini</h2>
                    <div class="prose prose-sm text-gray-600 leading-relaxed">
                        <?= nl2br(sanitize($pkg['long_desc'])) ?>
                    </div>
                </div>

                <!-- Itinerary -->
                <?php if ($pkg['itinerary']): ?>
                    <div>
                        <h2 class="font-display font-bold text-2xl text-gray-900 mb-4">📋 Itinerary</h2>
                        <div class="space-y-3">
                            <?php foreach (explode("\n", $pkg['itinerary']) as $line):
                                $line = trim($line);
                                if (!$line)
                                    continue;
                                ?>
                                <div class="flex items-start gap-3 bg-white p-4 rounded-xl border border-gray-100">
                                    <div class="w-3 h-3 bg-primary-500 rounded-full mt-1 flex-shrink-0"></div>
                                    <p class="text-sm text-gray-700">
                                        <?= sanitize($line) ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Include / Exclude -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php if ($pkg['include_items']): ?>
                        <div class="bg-green-50 rounded-2xl p-6">
                            <h3 class="font-display font-semibold text-green-800 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Include
                            </h3>
                            <ul class="space-y-2">
                                <?php foreach (explode("\n", $pkg['include_items']) as $item):
                                    $item = trim($item);
                                    if (!$item)
                                        continue;
                                    ?>
                                    <li class="flex items-start gap-2 text-sm text-green-700">
                                        <span class="text-green-500 mt-0.5">✓</span>
                                        <?= sanitize($item) ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <?php if ($pkg['exclude_items']): ?>
                        <div class="bg-red-50 rounded-2xl p-6">
                            <h3 class="font-display font-semibold text-red-800 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Exclude
                            </h3>
                            <ul class="space-y-2">
                                <?php foreach (explode("\n", $pkg['exclude_items']) as $item):
                                    $item = trim($item);
                                    if (!$item)
                                        continue;
                                    ?>
                                    <li class="flex items-start gap-2 text-sm text-red-700">
                                        <span class="text-red-400 mt-0.5">✗</span>
                                        <?= sanitize($item) ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right: Price Card Sticky -->
            <div class="lg:col-span-2">
                <div class="sticky top-24">
                    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 space-y-5">
                        <!-- Price -->
                        <div>
                            <?php if ($pkg['discount_price']): ?>
                                <span class="text-sm text-gray-400 line-through">
                                    <?= format_rupiah($pkg['price']) ?>
                                </span>
                                <div class="flex items-baseline gap-2">
                                    <span class="font-display font-bold text-3xl text-primary-600">
                                        <?= format_rupiah($pkg['discount_price']) ?>
                                    </span>
                                    <span class="text-gray-400 text-sm">/orang</span>
                                </div>
                            <?php else: ?>
                                <div class="flex items-baseline gap-2">
                                    <span class="font-display font-bold text-3xl text-primary-600">
                                        <?= format_rupiah($pkg['price']) ?>
                                    </span>
                                    <span class="text-gray-400 text-sm">/orang</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Info -->
                        <div class="space-y-3 text-sm">
                            <?php if ($pkg['duration']): ?>
                                <div class="flex items-center gap-3 text-gray-600">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Durasi: <strong>
                                            <?= sanitize($pkg['duration']) ?>
                                        </strong></span>
                                </div>
                            <?php endif; ?>
                            <?php if ($pkg['location']): ?>
                                <div class="flex items-center gap-3 text-gray-600">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    </svg>
                                    <span>Lokasi: <strong>
                                            <?= sanitize($pkg['location']) ?>
                                        </strong></span>
                                </div>
                            <?php endif; ?>
                            <?php if ($pkg['meeting_point']): ?>
                                <div class="flex items-center gap-3 text-gray-600">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>Jemput: <strong>
                                            <?= sanitize($pkg['meeting_point']) ?>
                                        </strong></span>
                                </div>
                            <?php endif; ?>
                            <?php if ($pkg['category_name']): ?>
                                <div class="flex items-center gap-3 text-gray-600">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    <span>Kategori: <strong>
                                            <?= sanitize($pkg['category_name']) ?>
                                        </strong></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- CTA -->
                        <button onclick="openWhatsappModal()"
                            class="w-full py-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-2xl font-semibold text-lg shadow-xl shadow-green-500/25 hover:shadow-2xl hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2"
                            id="btn-pesan">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                                <path
                                    d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.75.75 0 00.913.912l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z" />
                            </svg>
                            Pesan via WhatsApp
                        </button>
                        <p class="text-center text-xs text-gray-400">Gratis konsultasi · Respon cepat</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Packages -->
        <?php if ($related_pkgs): ?>
            <div class="mt-16">
                <h2 class="font-display font-bold text-2xl text-gray-900 mb-6">Paket Serupa</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php foreach ($related_pkgs as $rp): ?>
                        <a href="<?= BASE_URL ?>/paket/<?= $rp['slug'] ?>"
                            class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all">
                            <?php if ($rp['thumbnail']): ?>
                                <img src="<?= BASE_URL ?>/<?= sanitize($rp['thumbnail']) ?>"
                                    class="w-full h-44 object-cover group-hover:scale-105 transition-transform">
                            <?php else: ?>
                                <div
                                    class="w-full h-44 bg-gradient-to-br from-ocean-200 to-primary-200 flex items-center justify-center">
                                    <span class="text-4xl">🏝️</span></div>
                            <?php endif; ?>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 group-hover:text-primary-600 transition-colors mb-1">
                                    <?= sanitize($rp['title']) ?>
                                </h3>
                                <p class="font-display font-bold text-primary-600">
                                    <?= format_rupiah($rp['discount_price'] ?: $rp['price']) ?>
                                </p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- WhatsApp Modal -->
<div id="wa-modal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto animate-popup">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-display font-bold text-xl text-gray-900">Pesan Paket Tour</h3>
                <button onclick="closeWhatsappModal()" class="p-2 hover:bg-gray-100 rounded-xl transition-colors">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <p class="text-sm text-gray-500 mb-5">Isi form berikut (opsional) lalu klik tombol untuk langsung terhubung
                via WhatsApp.</p>

            <div class="bg-primary-50 rounded-xl p-3 mb-5 flex items-center gap-3">
                <span class="text-xl">🏝️</span>
                <div>
                    <p class="font-semibold text-sm text-gray-900">
                        <?= sanitize($pkg['title']) ?>
                    </p>
                    <p class="text-primary-600 font-bold text-sm">
                        <?= format_rupiah($display_price) ?>/orang
                    </p>
                </div>
            </div>

            <form id="wa-form" class="space-y-4">
                <input type="hidden" name="package_title" value="<?= sanitize($pkg['title']) ?>">
                <input type="hidden" name="source_page" value="<?= sanitize($_SERVER['REQUEST_URI']) ?>">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Anda</label>
                    <input type="text" name="nama" placeholder="John Doe"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Tour</label>
                        <input type="date" name="tanggal"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Orang</label>
                        <input type="number" name="jumlah_orang" min="1" placeholder="2"
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No WhatsApp Anda</label>
                    <input type="text" name="no_wa" placeholder="08123456789"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Jemput</label>
                    <input type="text" name="lokasi_jemput" placeholder="Hotel di Kuta / Seminyak / dll"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                    <textarea name="catatan" rows="2" placeholder="Permintaan khusus, pertanyaan, dll"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none"></textarea>
                </div>

                <button type="submit"
                    class="w-full py-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-2xl font-semibold shadow-xl shadow-green-500/25 hover:shadow-2xl transition-all flex items-center justify-center gap-2"
                    id="wa-submit-btn">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                        <path
                            d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.75.75 0 00.913.912l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z" />
                    </svg>
                    Pesan via WhatsApp
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // Gallery thumbs
    document.querySelectorAll('.gallery-thumb').forEach(thumb => {
        thumb.addEventListener('click', function () {
            document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.replace('border-primary-500', 'border-transparent'));
            this.classList.replace('border-transparent', 'border-primary-500');
        });
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>