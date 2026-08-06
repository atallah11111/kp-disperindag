document.addEventListener('DOMContentLoaded', function () {

    // ===== DATA ATASE & ITPC (dari DB via window.ataseOffices) =====
    const offices = window.ataseOffices || [];

    // ===== COUNTERS (baca data-target dari Blade, animasi dihitung JS) =====
    function animateCounter(el, target) {
        let current = 0;
        const increment = Math.ceil(target / 40);
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            el.textContent = Math.floor(current);
        }, 20);
    }

    const statEls = {
        atase: document.getElementById('statAtase'),
        itpc: document.getElementById('statItpc'),
        negara: document.getElementById('statNegara'),
    };

    const obs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(statEls.atase, Number(statEls.atase.dataset.target) || 0);
                animateCounter(statEls.itpc, Number(statEls.itpc.dataset.target) || 0);
                animateCounter(statEls.negara, Number(statEls.negara.dataset.target) || 0);
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });
    const statsGrid = document.querySelector('.stats-grid');
    if (statsGrid) obs.observe(statsGrid);

    // ===== MAP =====
    const map = L.map('atase-map', {
        scrollWheelZoom: false,
        zoomControl: false,
    }).setView([20, 60], 2);

    setTimeout(() => map.invalidateSize(), 900);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap',
        opacity: 0.85,
    }).addTo(map);

    L.control.zoom({ position: 'bottomright' }).addTo(map);

    // Icons
    const ataseIcon = L.divIcon({
        html: `<div style="
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 14px;
            box-shadow: 0 4px 14px rgba(124,58,237,0.5);
            border: 2px solid rgba(255,255,255,0.9);
        "><i class="fas fa-building" style="font-size:14px;"></i></div>`,
        iconSize: [36, 36],
        iconAnchor: [18, 18],
        popupAnchor: [0, -20],
        className: '',
    });

    const itpcIcon = L.divIcon({
        html: `<div style="
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 14px;
            box-shadow: 0 4px 14px rgba(217,119,6,0.5);
            border: 2px solid rgba(255,255,255,0.9);
        "><i class="fas fa-chart-line" style="font-size:14px;"></i></div>`,
        iconSize: [36, 36],
        iconAnchor: [18, 18],
        popupAnchor: [0, -20],
        className: '',
    });

    // Surabaya home marker
    const homeIcon = L.divIcon({
        html: `<div style="
            width: 48px; height: 48px;
            background: radial-gradient(circle, #fbbf24 0%, #f59e0b 100%);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #0a1628; font-size: 20px;
            box-shadow: 0 0 0 0 rgba(251,191,36,0.6);
            animation: pulseMarker 2s ease-in-out infinite;
            border: 3px solid rgba(255,255,255,0.9);
        "><i class="fas fa-home"></i></div>
        <style>
            @keyframes pulseMarker {
                0% { box-shadow: 0 0 0 0 rgba(251,191,36,0.6); }
                70% { box-shadow: 0 0 0 24px rgba(251,191,36,0); }
                100% { box-shadow: 0 0 0 0 rgba(251,191,36,0); }
            }
        </style>`,
        iconSize: [48, 48],
        iconAnchor: [24, 24],
        popupAnchor: [0, -24],
        className: '',
    });

    L.marker([-7.2575, 112.7521], { icon: homeIcon })
        .addTo(map)
        .bindPopup(`
            <div style="text-align:center;min-width:150px;">
                <strong style="color:#0a1628;font-size:14px;">Surabaya</strong><br>
                <span style="font-size:11px;color:#6b7280;">Pusat Disperindag Jatim</span>
            </div>
        `);

    function buildPopup(o) {
        const typeLabel = o.jenis === 'atase' ? 'Atase Perdagangan' : 'ITPC';
        const badgeColor = o.jenis === 'atase' ? '#8b5cf6' : '#f59e0b';
        const flagClass = o.country_code ? ` fi fi-${String(o.country_code).toLowerCase()}` : '';

        let contactRows = '';
        if (o.alamat) contactRows += `<div><i class="fas fa-map-pin" style="width:16px;"></i> ${o.alamat}</div>`;
        if (o.telepon) contactRows += `<div><i class="fas fa-phone" style="width:16px;"></i> ${o.telepon}</div>`;
        if (o.fax) contactRows += `<div><i class="fas fa-fax" style="width:16px;"></i> ${o.fax}</div>`;
        if (o.email) contactRows += `<div><i class="fas fa-envelope" style="width:16px;"></i> ${o.email}</div>`;
        if (o.website) contactRows += `<div><i class="fas fa-globe" style="width:16px;"></i> <a href="${o.website}" target="_blank" rel="noopener">${o.website}</a></div>`;

        return `
            <div style="min-width:220px;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                    <span class="${flagClass.trim()}" style="font-size:24px;border-radius:3px;"></span>
                    <div>
                        <strong style="color:#0a1628;font-size:14px;">${o.nama}</strong><br>
                        <span style="font-size:11px;color:#6b7280;">${o.negara}</span>
                    </div>
                </div>
                <div style="margin:8px 0 4px;">
                    <span style="background:${badgeColor};color:#fff;padding:2px 10px;border-radius:999px;font-size:10px;font-weight:600;">${typeLabel}</span>
                </div>
                <div style="font-size:11px;color:#475569;margin-top:6px;display:flex;flex-direction:column;gap:4px;">
                    ${contactRows || '<span style="color:#94a3b8;">Kontak belum tersedia</span>'}
                </div>
            </div>
        `;
    }

    offices.forEach(function (o) {
        const icon = o.jenis === 'atase' ? ataseIcon : itpcIcon;

        // Swap koordinat: data sumber tersimpan lat/long terbalik
        L.marker([parseFloat(o.longitude), parseFloat(o.latitude)], { icon })
            .addTo(map)
            .bindPopup(buildPopup(o));
    });

});
