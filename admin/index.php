<?php
/**
 * Admin Dashboard
 */
$page_title = 'Dashboard';
require_once __DIR__ . '/../includes/admin_header.php';

// Stats
$total_packages = $pdo->query("SELECT COUNT(*) FROM packages")->fetchColumn();
$total_leads = $pdo->query("SELECT COUNT(*) FROM leads")->fetchColumn();
$leads_today = $pdo->query("SELECT COUNT(*) FROM leads WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$active_promos = $pdo->query("SELECT COUNT(*) FROM promos WHERE is_active = 1 AND (start_date IS NULL OR start_date <= CURDATE()) AND (end_date IS NULL OR end_date >= CURDATE())")->fetchColumn();
$total_customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$leads_new = $pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'NEW'")->fetchColumn();

// Recent leads
$recent_leads = $pdo->query("SELECT * FROM leads ORDER BY created_at DESC LIMIT 10")->fetchAll();

// Monthly stats
$monthly_leads = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count FROM leads GROUP BY month ORDER BY month DESC LIMIT 6")->fetchAll();
?>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-ocean-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-ocean-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064" />
                </svg>
            </div>
        </div>
        <p class="text-2xl font-display font-bold text-gray-900">
            <?= $total_packages ?>
        </p>
        <p class="text-xs text-gray-500 mt-1">Total Paket</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
        </div>
        <p class="text-2xl font-display font-bold text-gray-900">
            <?= $total_leads ?>
        </p>
        <p class="text-xs text-gray-500 mt-1">Total Leads</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
        <p class="text-2xl font-display font-bold text-gray-900">
            <?= $leads_today ?>
        </p>
        <p class="text-xs text-gray-500 mt-1">Leads Hari Ini</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </div>
        </div>
        <p class="text-2xl font-display font-bold text-gray-900">
            <?= $leads_new ?>
        </p>
        <p class="text-xs text-gray-500 mt-1">Leads Baru</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
        </div>
        <p class="text-2xl font-display font-bold text-gray-900">
            <?= $total_customers ?>
        </p>
        <p class="text-xs text-gray-500 mt-1">Pelanggan</p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                </svg>
            </div>
        </div>
        <p class="text-2xl font-display font-bold text-gray-900">
            <?= $active_promos ?>
        </p>
        <p class="text-xs text-gray-500 mt-1">Promo Aktif</p>
    </div>
</div>

<!-- Recent Leads Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <h2 class="font-display font-semibold text-gray-900">Leads Terbaru</h2>
        <a href="<?= ADMIN_URL ?>/leads.php" class="text-sm text-primary-600 hover:text-primary-700 font-medium">Lihat
            Semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Nama</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Paket</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">No WA</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Status</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Tanggal</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($recent_leads)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada leads</td>
                    </tr>
                <?php else:
                    foreach ($recent_leads as $lead): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-3 font-medium text-gray-900">
                                <?= sanitize($lead['nama'] ?: '-') ?>
                            </td>
                            <td class="px-6 py-3 text-gray-600">
                                <?= sanitize(truncate($lead['package_title'], 30)) ?>
                            </td>
                            <td class="px-6 py-3">
                                <?php if ($lead['no_wa']): ?>
                                    <a href="https://wa.me/<?= sanitize($lead['no_wa']) ?>" target="_blank"
                                        class="text-green-600 hover:text-green-700">
                                        <?= sanitize($lead['no_wa']) ?>
                                    </a>
                                <?php else: ?>-
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-3">
                                <?php
                                $status_colors = [
                                    'NEW' => 'bg-blue-100 text-blue-700',
                                    'CONTACTED' => 'bg-yellow-100 text-yellow-700',
                                    'BOOKED' => 'bg-green-100 text-green-700',
                                    'DONE' => 'bg-gray-100 text-gray-700',
                                    'CANCELED' => 'bg-red-100 text-red-700',
                                ];
                                $color = $status_colors[$lead['status']] ?? 'bg-gray-100 text-gray-700';
                                ?>
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold <?= $color ?>">
                                    <?= $lead['status'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-3 text-gray-500">
                                <?= date('d/m/Y H:i', strtotime($lead['created_at'])) ?>
                            </td>
                            <td class="px-6 py-3">
                                <a href="<?= ADMIN_URL ?>/lead_detail.php?id=<?= $lead['id'] ?>"
                                    class="text-primary-600 hover:text-primary-700 font-medium">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>