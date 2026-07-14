document.addEventListener('DOMContentLoaded', function () {

    // ===== FADE-UP OBSERVER =====
    const fadeEls = document.querySelectorAll('.fade-up');
    const fadeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                fadeObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    fadeEls.forEach(el => fadeObserver.observe(el));

    // ===== DATA ATASE & ITPC =====
    const offices = [
        // ATASE PERDAGANGAN
        { id: 1, type: 'atase', lat: 35.6762, lng: 139.6503, name: 'Atase Perdagangan Tokyo', city: 'Tokyo', country: 'Jepang', countryCode: 'jp', address: 'KBRI Tokyo, Jepang', phone: '+81-3-1234-5678', email: 'atase.tokyo@jatimmelesat.go.id' },
        { id: 2, type: 'atase', lat: 40.7128, lng: -74.0060, name: 'Atase Perdagangan New York', city: 'New York', country: 'Amerika Serikat', countryCode: 'us', address: 'KJRI New York, AS', phone: '+1-212-123-4567', email: 'atase.nyc@jatimmelesat.go.id' },
        { id: 3, type: 'atase', lat: 51.5074, lng: -0.1278, name: 'Atase Perdagangan London', city: 'London', country: 'Inggris', countryCode: 'gb', address: 'KBRI London, Inggris', phone: '+44-20-1234-5678', email: 'atase.london@jatimmelesat.go.id' },
        { id: 4, type: 'atase', lat: 48.8566, lng: 2.3522, name: 'Atase Perdagangan Paris', city: 'Paris', country: 'Prancis', countryCode: 'fr', address: 'KBRI Paris, Prancis', phone: '+33-1-1234-5678', email: 'atase.paris@jatimmelesat.go.id' },
        { id: 5, type: 'atase', lat: 35.7219, lng: 51.3347, name: 'Atase Perdagangan Teheran', city: 'Teheran', country: 'Iran', countryCode: 'ir', address: 'KBRI Teheran, Iran', phone: '+98-21-1234-5678', email: 'atase.teheran@jatimmelesat.go.id' },
        { id: 6, type: 'atase', lat: -33.8688, lng: 151.2093, name: 'Atase Perdagangan Sydney', city: 'Sydney', country: 'Australia', countryCode: 'au', address: 'KJRI Sydney, Australia', phone: '+61-2-1234-5678', email: 'atase.sydney@jatimmelesat.go.id' },
        { id: 7, type: 'atase', lat: 30.0444, lng: 31.2357, name: 'Atase Perdagangan Kairo', city: 'Kairo', country: 'Mesir', countryCode: 'eg', address: 'KBRI Kairo, Mesir', phone: '+20-2-1234-5678', email: 'atase.kairo@jatimmelesat.go.id' },
        { id: 8, type: 'atase', lat: -23.5505, lng: -46.6333, name: 'Atase Perdagangan São Paulo', city: 'São Paulo', country: 'Brasil', countryCode: 'br', address: 'KBRI Brasília / KJRI São Paulo', phone: '+55-11-1234-5678', email: 'atase.sp@jatimmelesat.go.id' },
        { id: 9, type: 'atase', lat: 25.2048, lng: 55.2708, name: 'Atase Perdagangan Dubai', city: 'Dubai', country: 'Uni Emirat Arab', countryCode: 'ae', address: 'KJRI Dubai, UEA', phone: '+971-4-123-4567', email: 'atase.dubai@jatimmelesat.go.id' },
        { id: 10, type: 'atase', lat: 19.0760, lng: 72.8777, name: 'Atase Perdagangan Mumbai', city: 'Mumbai', country: 'India', countryCode: 'in', address: 'KJRI Mumbai, India', phone: '+91-22-1234-5678', email: 'atase.mumbai@jatimmelesat.go.id' },
        { id: 11, type: 'atase', lat: 39.9042, lng: 116.4074, name: 'Atase Perdagangan Beijing', city: 'Beijing', country: 'China', countryCode: 'cn', address: 'KBRI Beijing, China', phone: '+86-10-1234-5678', email: 'atase.beijing@jatimmelesat.go.id' },
        { id: 12, type: 'atase', lat: 1.3521, lng: 103.8198, name: 'Atase Perdagangan Singapura', city: 'Singapura', country: 'Singapura', countryCode: 'sg', address: 'KBRI Singapura', phone: '+65-1234-5678', email: 'atase.singapore@jatimmelesat.go.id' },

        // ITPC (Indonesia Trade Promotion Center)
        { id: 13, type: 'itpc', lat: 31.2304, lng: 121.4737, name: 'ITPC Shanghai', city: 'Shanghai', country: 'China', countryCode: 'cn', address: 'ITPC Shanghai, China', phone: '+86-21-1234-5678', email: 'itpc.shanghai@jatimmelesat.go.id' },
        { id: 14, type: 'itpc', lat: 14.5995, lng: 120.9842, name: 'ITPC Manila', city: 'Manila', country: 'Filipina', countryCode: 'ph', address: 'ITPC Manila, Filipina', phone: '+63-2-1234-5678', email: 'itpc.manila@jatimmelesat.go.id' },
        { id: 15, type: 'itpc', lat: 13.7563, lng: 100.5018, name: 'ITPC Bangkok', city: 'Bangkok', country: 'Thailand', countryCode: 'th', address: 'ITPC Bangkok, Thailand', phone: '+66-2-123-4567', email: 'itpc.bangkok@jatimmelesat.go.id' },
        { id: 16, type: 'itpc', lat: -25.7461, lng: 28.1881, name: 'ITPC Johannesburg', city: 'Johannesburg', country: 'Afrika Selatan', countryCode: 'za', address: 'ITPC Johannesburg, Afrika Selatan', phone: '+27-11-123-4567', email: 'itpc.johannesburg@jatimmelesat.go.id' },
        { id: 17, type: 'itpc', lat: 30.3753, lng: 69.3451, name: 'ITPC Karachi', city: 'Karachi', country: 'Pakistan', countryCode: 'pk', address: 'ITPC Karachi, Pakistan', phone: '+92-21-1234-5678', email: 'itpc.karachi@jatimmelesat.go.id' },
        { id: 18, type: 'itpc', lat: 41.0082, lng: 28.9784, name: 'ITPC Istanbul', city: 'Istanbul', country: 'Turki', countryCode: 'tr', address: 'ITPC Istanbul, Turki', phone: '+90-212-123-4567', email: 'itpc.istanbul@jatimmelesat.go.id' },
        { id: 19, type: 'itpc', lat: -6.2088, lng: 106.8456, name: 'ITPC Jakarta', city: 'Jakarta', country: 'Indonesia', countryCode: 'id', address: 'ITPC Jakarta, Indonesia', phone: '+62-21-1234-5678', email: 'itpc.jakarta@jatimmelesat.go.id' },
        { id: 20, type: 'itpc', lat: 52.5200, lng: 13.4050, name: 'ITPC Berlin', city: 'Berlin', country: 'Jerman', countryCode: 'de', address: 'ITPC Berlin, Jerman', phone: '+49-30-1234-5678', email: 'itpc.berlin@jatimmelesat.go.id' },
    ];

    // ===== COUNTERS =====
    const ataseCount = offices.filter(o => o.type === 'atase').length;
    const itpcCount = offices.filter(o => o.type === 'itpc').length;
    const negaraSet = new Set(offices.map(o => o.country));
    const negaraCount = negaraSet.size;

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

    const obs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(document.getElementById('statAtase'), ataseCount);
                animateCounter(document.getElementById('statItpc'), itpcCount);
                animateCounter(document.getElementById('statNegara'), negaraCount);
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

    // Invalidate map size after fade-in completes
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
                <strong style="color:#0a1628;font-size:14px;">📍 Surabaya</strong><br>
                <span style="font-size:11px;color:#6b7280;">Pusat Disperindag Jatim</span>
            </div>
        `);

    offices.forEach(function (o) {
        const icon = o.type === 'atase' ? ataseIcon : itpcIcon;
        const typeLabel = o.type === 'atase' ? 'Atase Perdagangan' : 'ITPC';
        const badgeColor = o.type === 'atase' ? '#8b5cf6' : '#f59e0b';

        L.marker([o.lat, o.lng], { icon })
            .addTo(map)
            .bindPopup(`
                <div style="min-width:200px;">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                        <span class="fi fi-${o.countryCode}" style="font-size:24px;border-radius:3px;"></span>
                        <div>
                            <strong style="color:#0a1628;font-size:14px;">${o.name}</strong><br>
                            <span style="font-size:11px;color:#6b7280;">${o.city}, ${o.country}</span>
                        </div>
                    </div>
                    <div style="margin:8px 0 4px;">
                        <span style="background:${badgeColor};color:#fff;padding:2px 10px;border-radius:999px;font-size:10px;font-weight:600;">${typeLabel}</span>
                    </div>
                    <div style="font-size:11px;color:#475569;margin-top:6px;">
                        <div><i class="fas fa-map-pin" style="width:16px;"></i> ${o.address}</div>
                        <div><i class="fas fa-phone" style="width:16px;"></i> ${o.phone}</div>
                        <div><i class="fas fa-envelope" style="width:16px;"></i> ${o.email}</div>
                    </div>
                </div>
            `);
    });

    // ===== RENDER LIST =====
    const listContainer = document.getElementById('ataseList');

    offices.forEach(function (o) {
        const typeLabel = o.type === 'atase' ? 'Atase Perdagangan' : 'ITPC';
        const badgeClass = o.type === 'atase' ? 'badge-atase' : 'badge-itpc';

        const item = document.createElement('div');
        item.className = 'atase-card';
        item.innerHTML = `
            <span class="fi fi-${o.countryCode} atase-flag"></span>
            <div class="atase-card-body">
                <h4>${o.name}</h4>
                <p class="atase-location">${o.city}, ${o.country}</p>
                <div class="atase-meta">
                    <span class="${badgeClass}">${typeLabel}</span>
                </div>
                <div class="atase-contact">
                    <span><i class="fas fa-phone"></i> ${o.phone}</span>
                    <span><i class="fas fa-envelope"></i> ${o.email}</span>
                </div>
            </div>
        `;
        listContainer.appendChild(item);
    });

});
