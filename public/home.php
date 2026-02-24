<?php
/**
 * Public - Home Page
 */
$page_title = 'Home';
$page_desc = 'Sadewa Tour - Jasa tour dan travel Bali terpercaya. Paket wisata Bali terbaik dengan harga terjangkau dan pelayanan premium.';

require_once __DIR__ . '/../includes/header.php';

// Featured packages
$featured = $pdo->query("SELECT p.*, (SELECT image_path FROM package_images WHERE package_id = p.id ORDER BY sort_order LIMIT 1) as thumbnail FROM packages p WHERE p.is_active = 1 AND p.is_featured = 1 ORDER BY p.created_at DESC LIMIT 6")->fetchAll();
$wa_number = $settings['whatsapp_number'] ?? '';
?>

<!-- Hero Section -->
<section
    class="relative overflow-hidden bg-gradient-to-br from-ocean-900 via-ocean-800 to-gray-900 min-h-[85vh] flex items-center">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-20 left-10 w-72 h-72 bg-primary-500 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-ocean-400 rounded-full blur-[120px]"></div>
        <div
            class="absolute top-1/2 left-1/2 w-64 h-64 bg-bali-gold rounded-full blur-[80px] -translate-x-1/2 -translate-y-1/2">
        </div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
        <div class="text-center max-w-4xl mx-auto">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-sm text-white/80 mb-6 border border-white/10">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                Your Trusted Bali Tour Partner
            </div>
            <h1 class="font-display font-extrabold text-4xl sm:text-5xl lg:text-7xl text-white leading-tight mb-6">
                Jelajahi Keindahan
                <span
                    class="bg-gradient-to-r from-primary-400 via-bali-gold to-primary-400 bg-clip-text text-transparent">
                    Pulau Bali</span>
            </h1>
            <p class="text-lg sm:text-xl text-gray-300 max-w-2xl mx-auto mb-10 leading-relaxed">
                Nikmati pengalaman wisata tak terlupakan bersama Sadewa Tour. Kami menyediakan paket tour terbaik dengan
                driver ramah dan harga terjangkau.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="<?= BASE_URL ?>/paket-tour"
                    class="px-8 py-4 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-2xl font-semibold shadow-xl shadow-primary-500/30 hover:shadow-2xl hover:-translate-y-1 transition-all flex items-center gap-2 text-lg">
                    Lihat Paket Tour
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
                <a href="https://wa.me/<?= $wa_number ?>" target="_blank"
                    class="px-8 py-4 bg-white/10 backdrop-blur-sm border border-white/20 text-white rounded-2xl font-semibold hover:bg-white/20 hover:-translate-y-1 transition-all flex items-center gap-2 text-lg">
                    <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                        <path
                            d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.75.75 0 00.913.912l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z" />
                    </svg>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
    <!-- Wave -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" class="w-full">
            <path
                d="M0 60L60 52C120 44 240 28 360 32C480 36 600 60 720 68C840 76 960 68 1080 56C1200 44 1320 28 1380 20L1440 12V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0V60Z"
                fill="#F9FAFB" />
        </svg>
    </div>
</section>

<!-- Keunggulan -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-primary-600 font-semibold text-sm uppercase tracking-wider mb-2">Kenapa Pilih Kami</p>
            <h2 class="font-display font-bold text-3xl lg:text-4xl text-gray-900">Pengalaman Wisata <span
                    class="text-ocean-600">Terbaik</span></h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            $features = [
                ['🚗', 'Driver Berpengalaman', 'Driver ramah, professional, dan menguasai seluruh destinasi wisata Bali.', 'from-ocean-500 to-ocean-600'],
                ['💰', 'Harga Terjangkau', 'Harga transparan tanpa biaya tersembunyi. Best price guaranteed!', 'from-green-500 to-green-600'],
                ['📋', 'Paket Lengkap', 'Include tiket masuk, makan siang, dan transportasi AC nyaman.', 'from-primary-500 to-primary-600'],
                ['⭐', 'Terpercaya', 'Sudah dipercaya ratusan wisatawan domestik & mancanegara.', 'from-yellow-500 to-yellow-600'],
            ];
            foreach ($features as $f):
                ?>
                <div
                    class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all group">
                    <div
                        class="w-14 h-14 bg-gradient-to-br <?= $f[3] ?> rounded-2xl flex items-center justify-center text-2xl mb-4 shadow-lg group-hover:scale-110 transition-transform">
                        <?= $f[0] ?>
                    </div>
                    <h3 class="font-display font-semibold text-gray-900 mb-2">
                        <?= $f[1] ?>
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        <?= $f[2] ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Packages -->
<?php if ($featured): ?>
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-10">
                <div>
                    <p class="text-primary-600 font-semibold text-sm uppercase tracking-wider mb-2">Paket Populer</p>
                    <h2 class="font-display font-bold text-3xl lg:text-4xl text-gray-900">Paket Tour <span
                            class="text-ocean-600">Terfavorit</span></h2>
                </div>
                <a href="<?= BASE_URL ?>/paket-tour"
                    class="hidden sm:inline-flex items-center gap-1 text-primary-600 hover:text-primary-700 font-semibold text-sm">
                    Lihat Semua
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($featured as $pkg): ?>
                    <a href="<?= BASE_URL ?>/paket/<?= $pkg['slug'] ?>"
                        class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
                        <div class="relative overflow-hidden">
                            <?php if ($pkg['thumbnail']): ?>
                                <img src="<?= BASE_URL ?>/<?= sanitize($pkg['thumbnail']) ?>" alt="<?= sanitize($pkg['title']) ?>"
                                    class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500">
                            <?php else: ?>
                                <div
                                    class="w-full h-56 bg-gradient-to-br from-ocean-200 to-primary-200 flex items-center justify-center">
                                    <span class="text-5xl">🏝️</span>
                                </div>
                            <?php endif; ?>
                            <?php if ($pkg['discount_price']): ?>
                                <div
                                    class="absolute top-4 left-4 px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full shadow-lg">
                                    PROMO</div>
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
                                        </span>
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
            <div class="text-center mt-8 sm:hidden">
                <a href="<?= BASE_URL ?>/paket-tour"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-primary-500 text-white rounded-xl font-semibold text-sm shadow-lg">Lihat
                    Semua Paket</a>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Testimoni -->
<section class="py-20 bg-gradient-to-br from-ocean-50 to-primary-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-primary-600 font-semibold text-sm uppercase tracking-wider mb-2">Testimoni</p>
            <h2 class="font-display font-bold text-3xl lg:text-4xl text-gray-900">Apa Kata <span
                    class="text-ocean-600">Mereka</span></h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php
            $testimonials = [
                ['Andi P.', 'Jakarta', 'Tour Ubud sangat memuaskan! Driver ramah, mobil bersih, dan semua tempat wisata yang dikunjungi keren banget. Pasti balik lagi pakai Sadewa Tour! ⭐⭐⭐⭐⭐', '🧑'],
                ['Sarah M.', 'Surabaya', 'Nusa Penida trip was amazing! Worth every penny. Pemandangannya luar biasa dan guide-nya very helpful. Highly recommended! ⭐⭐⭐⭐⭐', '👩'],
                ['Budi W.', 'Bandung', 'Rafting di Sungai Ayung seru banget! Anak-anak happy, pengalaman tak terlupakan. Terima kasih Sadewa Tour! ⭐⭐⭐⭐⭐', '👨'],
            ];
            foreach ($testimonials as $t):
                ?>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-ocean-400 to-primary-400 rounded-full flex items-center justify-center text-xl">
                            <?= $t[3] ?>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">
                                <?= $t[0] ?>
                            </p>
                            <p class="text-xs text-gray-400">
                                <?= $t[1] ?>
                            </p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">"
                        <?= $t[2] ?>"
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
            class="relative bg-gradient-to-br from-ocean-600 via-ocean-700 to-ocean-900 rounded-3xl p-10 lg:p-16 text-center overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 right-0 w-64 h-64 bg-primary-400 rounded-full blur-[80px]"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-bali-gold rounded-full blur-[60px]"></div>
            </div>
            <div class="relative">
                <h2 class="font-display font-bold text-3xl lg:text-4xl text-white mb-4">Siap untuk Petualangan Bali?
                </h2>
                <p class="text-ocean-200 text-lg mb-8 max-w-xl mx-auto">Hubungi kami sekarang untuk booking paket tour
                    impianmu. Konsultasi gratis!</p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="https://wa.me/<?= $wa_number ?>" target="_blank"
                        class="px-8 py-4 bg-green-500 hover:bg-green-600 text-white rounded-2xl font-semibold shadow-xl shadow-green-500/30 hover:-translate-y-1 transition-all flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                            <path
                                d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.75.75 0 00.913.912l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z" />
                        </svg>
                        Chat WhatsApp
                    </a>
                    <a href="<?= BASE_URL ?>/paket-tour"
                        class="px-8 py-4 bg-white/10 border border-white/20 text-white rounded-2xl font-semibold hover:bg-white/20 transition-all">
                        Lihat Paket Tour
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>