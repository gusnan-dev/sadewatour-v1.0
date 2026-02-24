<?php
/**
 * Public - About Page
 */
$page_title = 'Tentang Kami';
$page_desc = 'Tentang Sadewa Tour - Jasa tour dan travel Bali terpercaya sejak bertahun-tahun melayani wisatawan domestik dan mancanegara.';

require_once __DIR__ . '/../includes/header.php';
$wa_number = $settings['whatsapp_number'] ?? '';
?>

<section class="bg-gradient-to-br from-ocean-600 to-ocean-800 py-16 lg:py-20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary-400 rounded-full blur-[80px]"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-display font-bold text-3xl lg:text-5xl text-white mb-4">Tentang Kami</h1>
        <p class="text-ocean-200 text-lg max-w-2xl mx-auto">Mengenal lebih dekat Sadewa Tour, partner wisata Bali
            terpercaya Anda</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <p class="text-primary-600 font-semibold text-sm uppercase tracking-wider mb-2">Story Kami</p>
                <h2 class="font-display font-bold text-3xl text-gray-900 mb-6">SADEWA TOUR</h2>
                <div class="space-y-4 text-gray-600 leading-relaxed">
                    <p><strong>Sadewa Tour</strong> adalah penyedia jasa wisata profesional di Bali yang berkomitmen
                        memberikan pengalaman perjalanan terbaik bagi setiap wisatawan. Berlokasi di Badung, Bali, kami
                        telah melayani ratusan wisatawan domestik maupun mancanegara.</p>
                    <p>Kami percaya bahwa setiap perjalanan harus menjadi kenangan indah. Oleh karena itu, kami
                        menyediakan paket tour yang dirancang khusus dengan mengutamakan kenyamanan, keamanan, dan
                        kepuasan pelanggan.</p>
                    <p>Dengan tim driver dan guide berpengalaman yang menguasai setiap sudut Bali, kami siap menjadi
                        partner wisata terpercaya Anda.</p>
                </div>
            </div>
            <div class="bg-gradient-to-br from-ocean-100 to-primary-100 rounded-3xl p-10 text-center">
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <p class="font-display font-bold text-3xl text-ocean-600">500+</p>
                        <p class="text-sm text-gray-500 mt-1">Wisatawan</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <p class="font-display font-bold text-3xl text-primary-600">50+</p>
                        <p class="text-sm text-gray-500 mt-1">Paket Tour</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <p class="font-display font-bold text-3xl text-green-600">5⭐</p>
                        <p class="text-sm text-gray-500 mt-1">Rating</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <p class="font-display font-bold text-3xl text-bali-gold">10+</p>
                        <p class="text-sm text-gray-500 mt-1">Tahun</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-display font-bold text-3xl text-gray-900">Nilai-Nilai <span
                    class="text-ocean-600">Kami</span></h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-gray-100">
                <div class="w-16 h-16 bg-ocean-100 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
                    🤝</div>
                <h3 class="font-display font-semibold text-gray-900 mb-2">Terpercaya</h3>
                <p class="text-sm text-gray-500">Transparansi harga, tidak ada biaya tersembunyi, dan komitmen terhadap
                    janji kepada pelanggan.</p>
            </div>
            <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-gray-100">
                <div
                    class="w-16 h-16 bg-primary-100 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
                    💎</div>
                <h3 class="font-display font-semibold text-gray-900 mb-2">Berkualitas</h3>
                <p class="text-sm text-gray-500">Armada terawat, driver profesional, dan pelayanan premium untuk setiap
                    perjalanan.</p>
            </div>
            <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-gray-100">
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
                    💚</div>
                <h3 class="font-display font-semibold text-gray-900 mb-2">Peduli Lingkungan</h3>
                <p class="text-sm text-gray-500">Mendukung wisata berkelanjutan dan menjaga kelestarian budaya serta
                    alam Bali.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display font-bold text-3xl text-gray-900 mb-4">Hubungi Kami Sekarang</h2>
        <p class="text-gray-500 mb-8">Konsultasi gratis untuk merencanakan liburan Bali impianmu.</p>
        <a href="https://wa.me/<?= $wa_number ?>" target="_blank"
            class="inline-flex items-center gap-2 px-8 py-4 bg-green-500 text-white rounded-2xl font-semibold shadow-xl shadow-green-500/25 hover:-translate-y-1 transition-all">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path
                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                <path
                    d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.75.75 0 00.913.912l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z" />
            </svg>
            Chat WhatsApp
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>