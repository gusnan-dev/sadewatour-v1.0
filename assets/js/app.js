/**
 * SADEWA TOUR - Main JavaScript
 */

// WhatsApp Modal
function openWhatsappModal() {
    const modal = document.getElementById('wa-modal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}

function closeWhatsappModal() {
    const modal = document.getElementById('wa-modal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }
}

// Handle WA form submission
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('wa-form');
    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('wa-submit-btn');
            const origText = btn.innerHTML;
            btn.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Memproses...';
            btn.disabled = true;

            const formData = new FormData(form);
            const data = {};
            formData.forEach((v, k) => data[k] = v);

            try {
                const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
                const response = await fetch(baseUrl + '/api/submit_lead.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (result.success && result.wa_url) {
                    window.open(result.wa_url, '_blank');
                    closeWhatsappModal();
                    form.reset();
                } else {
                    alert(result.error || 'Terjadi kesalahan');
                }
            } catch (err) {
                // Fallback: direct WA link
                const pkg = data.package_title || '';
                let msg = `Halo Admin Sadewa Tour, saya ingin pesan paket ${pkg}.`;
                if (data.tanggal) msg += `\nTanggal: ${data.tanggal}`;
                if (data.jumlah_orang) msg += `\nJumlah orang: ${data.jumlah_orang}`;
                if (data.lokasi_jemput) msg += `\nLokasi jemput: ${data.lokasi_jemput}`;
                if (data.nama) msg += `\nNama: ${data.nama}`;
                if (data.catatan) msg += `\nCatatan: ${data.catatan}`;
                const waNum = document.getElementById('wa-float')?.dataset?.number || '';
                window.open(`https://wa.me/${waNum}?text=${encodeURIComponent(msg)}`, '_blank');
                closeWhatsappModal();
            }

            btn.innerHTML = origText;
            btn.disabled = false;
        });
    }

    // Close modal on backdrop click
    const modal = document.getElementById('wa-modal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeWhatsappModal();
        });
    }

    // Close modal on Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeWhatsappModal();
    });

    // Promo popup
    const promoPopup = document.getElementById('promo-popup');
    if (promoPopup) {
        const promoId = promoPopup.dataset.promoId;
        const lastSeen = localStorage.getItem('promo_seen_' + promoId);
        const now = Date.now();
        // Show if never seen or seen more than 24 hours ago
        if (!lastSeen || (now - parseInt(lastSeen)) > 86400000) {
            setTimeout(() => {
                promoPopup.classList.remove('hidden');
                promoPopup.classList.add('flex');
            }, 2000);
        }
    }
});

function closePromoPopup() {
    const promoPopup = document.getElementById('promo-popup');
    if (promoPopup) {
        const promoId = promoPopup.dataset.promoId;
        localStorage.setItem('promo_seen_' + promoId, Date.now());
        promoPopup.classList.add('hidden');
        promoPopup.classList.remove('flex');
    }
}

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const nav = document.getElementById('main-nav');
    if (nav) {
        if (window.scrollY > 50) {
            nav.classList.add('shadow-lg', 'bg-white/95');
            nav.classList.remove('bg-white/80');
        } else {
            nav.classList.remove('shadow-lg', 'bg-white/95');
            nav.classList.add('bg-white/80');
        }
    }
});
