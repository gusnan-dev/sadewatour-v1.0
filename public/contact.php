<?php
/**
 * Public - Contact Page
 */
$page_title = 'Kontak';
$page_desc = 'Hubungi Sadewa Tour untuk booking paket wisata Bali atau konsultasi gratis. WhatsApp, Email, Instagram.';

require_once __DIR__ . '/../includes/header.php';
$wa_number = $settings['whatsapp_number'] ?? '';
?>

<section class="bg-gradient-to-br from-ocean-600 to-ocean-800 py-16 lg:py-20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary-400 rounded-full blur-[80px]"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-display font-bold text-3xl lg:text-5xl text-white mb-4">Hubungi Kami</h1>
        <p class="text-ocean-200 text-lg max-w-2xl mx-auto">Kami siap membantu merencanakan liburan Bali impianmu</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <!-- Contact Info -->
            <div class="space-y-6">
                <div>
                    <h2 class="font-display font-bold text-2xl text-gray-900 mb-6">Informasi Kontak</h2>
                    <p class="text-gray-500 mb-8">Jangan ragu untuk menghubungi kami! Kami dengan senang hati akan
                        membantu Anda merencanakan perjalanan wisata ke Bali.</p>
                </div>

                <!-- Contact Cards -->
                <a href="https://wa.me/<?= $wa_number ?>" target="_blank"
                    class="flex items-center gap-4 p-5 bg-green-50 rounded-2xl border border-green-100 hover:shadow-md transition-all group">
                    <div
                        class="w-14 h-14 bg-green-500 rounded-2xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform shadow-lg shadow-green-500/25">
                        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                            <path
                                d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.75.75 0 00.913.912l4.458-1.495A11.952 11.952 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">WhatsApp</p>
                        <p class="text-green-600 font-medium">+
                            <?= sanitize($wa_number) ?>
                        </p>
                        <p class="text-xs text-gray-400">Respon cepat · Online 08:00 - 22:00 WITA</p>
                    </div>
                </a>

                <div class="flex items-center gap-4 p-5 bg-blue-50 rounded-2xl border border-blue-100">
                    <div
                        class="w-14 h-14 bg-blue-500 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-blue-500/25">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Email</p>
                        <p class="text-blue-600 font-medium">
                            <?= sanitize($settings['email'] ?? '') ?>
                        </p>
                    </div>
                </div>

                <a href="https://instagram.com/<?= str_replace('@', '', $settings['instagram'] ?? '') ?>"
                    target="_blank"
                    class="flex items-center gap-4 p-5 bg-purple-50 rounded-2xl border border-purple-100 hover:shadow-md transition-all group">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Instagram</p>
                        <p class="text-purple-600 font-medium">
                            <?= sanitize($settings['instagram'] ?? '') ?>
                        </p>
                    </div>
                </a>

                <div class="flex items-center gap-4 p-5 bg-orange-50 rounded-2xl border border-orange-100">
                    <div
                        class="w-14 h-14 bg-primary-500 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-primary-500/25">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Alamat</p>
                        <p class="text-gray-600 text-sm">
                            <?= sanitize($settings['address'] ?? '') ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126179.18026699072!2d115.11250367399297!3d-8.670458299999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd2409b0e5e80e3%3A0x3028af506a02d42b!2sKuta%2C%20Badung%20Regency%2C%20Bali!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid"
                        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        class="rounded-t-2xl"></iframe>
                    <div class="p-5 text-center">
                        <p class="text-sm text-gray-500">📍 Lokasi kami di Kuta, Badung, Bali</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>