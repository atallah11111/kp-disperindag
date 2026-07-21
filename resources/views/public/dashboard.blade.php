@extends('layouts.master')

@section('title', 'Jatim Melesat - Ekosistem Ekspor')

@push('styles')
<!-- 🟢 CSS LEAFLET -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- 🟢 KUSTOMISASI CSS UNTUK MAP, DASHBOARD, VIDEO HERO, & MODAL -->
<style>
    /* 🔴 EFEK SCROLL HALUS */
    html {
        scroll-behavior: smooth;
    }

    /* === HERO VIDEO BACKGROUND STYLES === */
    .hero-section {
        position: relative;
        min-height: 100vh; 
        display: flex;
        align-items: center;
    }

    /* 🔴 UBAH KE FIXED AGAR VIDEO DIAM SAAT DI-SCROLL */
    .hero-video-wrap {
        position: fixed; 
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        overflow: hidden;
        z-index: -2; 
    }

    .hero-video-wrap video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* 🔴 UBAH KE FIXED AGAR OVERLAY GELAP JUGA DIAM */
    .hero-overlay-dark {
        position: fixed; 
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: linear-gradient(to right, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0.6) 50%, rgba(15, 23, 42, 0.2) 100%);
        z-index: -1; 
    }

    /* === MAP STYLES === */
    #world-map {
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
    }

    .leaflet-popup-content-wrapper {
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .leaflet-popup-content {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        line-height: 1.5;
        color: #1e293b;
    }

    .leaflet-popup-content b {
        color: #0f172a;
        font-size: 14px;
    }

    .leaflet-right .leaflet-control {
        margin-right: 16px;
    }

    .leaflet-bottom .leaflet-control {
        margin-bottom: 16px;
    }

    /* === HERO SECTION CONTENT STYLES === */
    .hero-container {
        position: relative;
        z-index: 10;
        padding-bottom: 100px;
        display: flex;
        justify-content: flex-start;
        width: 100%;
    }

    .modern-hero {
        max-width: 650px;
        text-align: left;
    }

    .hero-top-text {
        font-size: 15px;
        font-weight: 500;
        color: #94a3b8;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.1;
        margin-bottom: 16px;
        letter-spacing: -1px;
    }

    .text-gradient {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-subtitle {
        font-size: 1.05rem;
        color: #cbd5e1;
        line-height: 1.6;
        margin-bottom: 32px;
        font-weight: 400;
        max-width: 550px;
    }

    /* === TAGS ELEGAN (MINIMALIS & PREMIUM) === */
    .modern-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 40px;
        justify-content: flex-start;
    }

    .tag-item {
        display: inline-flex;
        align-items: center;
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        padding: 8px 20px;
        border-radius: 50px;
        color: #f8fafc;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        transition: all 0.3s ease;
    }

    .tag-item:hover {
        background: rgba(255, 255, 255, 0.15);
        border-color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    /* === BUTTONS === */
    .modern-btn-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        justify-content: flex-start;
    }

    .btn-modern {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 28px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-primary-glow {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: #ffffff;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.25);
        border: 1px solid transparent;
    }

    .btn-primary-glow:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        color: #ffffff;
    }

    .btn-glass {
        background: rgba(255, 255, 255, 0.05);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
    }

    .btn-glass:hover {
        background: rgba(255, 255, 255, 0.15);
        border-color: #ffffff;
        transform: translateY(-2px);
        color: #ffffff;
    }

    /* === MODAL POSTER AGENDA STYLES === */
    .agenda-item {
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .agenda-item:hover {
        background: #f1f5f9;
        transform: translateX(5px);
    }

    .agenda-modal {
        display: none;
        position: fixed;
        z-index: 99999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(6px);
        opacity: 0;
        transition: opacity 0.3s ease;
        align-items: center;
        justify-content: center;
    }

    .agenda-modal.show {
        opacity: 1;
    }

    .agenda-modal-content {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        width: 90%;
        max-width: 450px;
        position: relative;
        transform: scale(0.8);
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    .agenda-modal.show .agenda-modal-content {
        transform: scale(1);
    }

    .close-modal-btn {
        position: absolute;
        top: 16px;
        right: 20px;
        color: #94a3b8;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        line-height: 1;
        transition: color 0.2s;
    }

    .close-modal-btn:hover {
        color: #ef4444;
    }

    .modal-poster-img {
        width: 100%;
        height: auto;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .modal-agenda-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        line-height: 1.3;
    }

    .modal-agenda-date {
        display: inline-block;
        background: #eff6ff;
        color: #2563eb;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .modal-agenda-desc {
        font-size: 0.95rem;
        color: #475569;
        line-height: 1.6;
    }

    /* === DROPDOWN (SELECT) KUSTOM === */
    .chart-controls {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .custom-select-wrapper {
        position: relative;
        display: inline-block;
    }

    .chart-controls .year-filter {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-color: #f8f9fa;
        color: #2b2b2b;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 10px 38px 10px 14px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        outline: none;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .custom-select-wrapper::after {
        content: "▼";
        font-size: 10px;
        color: #6b7280;
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        transition: transform 0.2s ease;
    }

    .chart-controls .year-filter:hover {
        background-color: #ffffff;
        border-color: #9ca3af;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .custom-select-wrapper:hover::after {
        color: #374151;
    }

    .chart-controls .year-filter:focus {
        border-color: #3b82f6;
        background-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
   /* 🔴 MEMBUAT 5 KARTU SEJAJAR PENUH KANAN KIRI (1 BARIS) */
.country-inner-box {
    display: grid;
    grid-template-columns: repeat(5, 1fr); 
    gap: 16px; 
    width: 100%;
}

.country-item {
    width: 100%;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    align-items: center; 
    text-align: center;
}
</style>
@endpush

@section('content')
<!-- ===== HERO SECTION ===== -->
<section class="hero-section">
    <div class="hero-video-wrap">
        <video autoplay muted loop playsinline poster="{{ asset('images/poster-kapal.jpg') }}">
            <source src="{{ asset('images/vidio.mp4') }}" type="video/mp4">
        </video>
    </div>

    <div class="hero-overlay-dark"></div>

    <div class="container hero-container">
        <div class="modern-hero">
            <p class="hero-top-text">Portal Ekspor Terpadu Jawa Timur</p>
            <h1 class="hero-title">JATIM <span class="text-gradient">MELESAT</span></h1>
            <p class="hero-subtitle">
                Akselerasi produk lokal menembus pasar internasional. Kami menghadirkan ekosistem ekspor digital yang terintegrasi, aman, dan berdaya saing global.
            </p>
            <div class="tags modern-tags">
                <span class="tag-item">Jangkauan Global</span>
                <span class="tag-item">Solusi Digital</span>
                <span class="tag-item">Kolaborasi B2B</span>
            </div>
            <div class="btn-group modern-btn-group">
                <a href="#map-section" class="btn-modern btn-primary-glow">
                    Jelajahi Peluang Pasar
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===== WRAPPER KONTEN UTAMA ===== -->
<div class="container wrapper" style="padding-bottom: 50px; position: relative; z-index: 10; margin-top: -40px;">

    <!-- STATS -->
    <div class="stats-grid fade-up">
        <div class="stat-card">
            <div class="icon-shape bg-green">📤</div>
            <div class="stat-info">
                <div class="title">Data Ekspor 2026</div>
                <div class="value" id="counter1">0</div>
                <div class="trend trend-up">▲ 11,4% <span>Data per-Mei 2026</span></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="icon-shape bg-purple">📥</div>
            <div class="stat-info">
                <div class="title">Data Impor 2026</div>
                <div class="value" id="counter2">0</div>
                <div class="trend trend-up">▲ 5,6% <span>Data per-Mei 2026</span></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="icon-shape bg-blue">⚖️</div>
            <div class="stat-info">
                <div class="title">Data Neraca Ekonomi 2026</div>
                <div class="value" id="counter3">0</div>
                <div class="trend trend-up">▲ 9,1% <span>Data per-Mei 2026</span></div>
            </div>
        </div>
    </div>

    <!-- DOUBLE GRID: GRAFIK + AGENDA -->
    <div class="double-grid fade-up" style="margin-top: 30px;">
        <div class="section-block-card">
            <div class="section-header">
                <h2>📊 <span id="chartTitle">Nilai Ekspor</span></h2>
                <div class="chart-controls">
                    <div class="custom-select-wrapper">
                        <select id="indikatorFilter" class="year-filter">
                            <option value="ekspor" selected>Ekspor</option>
                            <option value="impor">Impor</option>
                            <option value="neraca">Neraca</option>
                        </select>
                    </div>
                    
                    <div class="custom-select-wrapper">
                        <select id="yearFilter" class="year-filter">
                            <option value="2022">2022</option>
                            <option value="2023">2023</option>
                            <option value="2024">2024</option>
                            <option value="2025">2025</option>
                            <option value="2026" selected>2026</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="chart-wrapper" style="position: relative; height: 250px; width: 100%;">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <div class="section-block-card agenda-card">
            <div class="section-header">
                <h2>🗓️ Agenda Kegiatan</h2>
                <span class="link" style="color: #64748b; font-size: 13px;">Terbaru</span>
            </div>
            <div class="agenda-list">
                <!-- 🔴 PEMBARUAN: Mengambil data dari Object Model ($agenda->kolom) -->
                @forelse($limitedAgendas as $agenda)
                @php
                    $shortDate = $agenda->tanggal;
                    try {
                        $d = \Carbon\Carbon::parse($agenda->tanggal);
                        $shortDate = $d->translatedFormat('d M');
                    } catch(\Exception $e) {}
                @endphp
                <div class="agenda-item"
                    data-title="{{ $agenda->judul }}"
                    data-date="{{ $agenda->tanggal }}"
                    data-desc="{{ $agenda->deskripsi }} (Bidang: {{ $agenda->bidang }})"
                    data-poster="https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=500&auto=format&fit=crop">
                    <div class="agenda-date">{{ $shortDate }}</div>
                    <div>
                        <strong>{{ $agenda->judul }}</strong>
                        <p>{{ strlen($agenda->deskripsi) > 50 ? substr($agenda->deskripsi, 0, 50) . '...' : $agenda->deskripsi }}</p>
                    </div>
                </div>
                @empty
                <div style="text-align: center; color: #64748b; padding: 20px; font-size: 13px;">
                    Belum ada agenda kegiatan saat ini.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 🔴 INTERAKTIF MAP -->
    <div id="map-section" class="fade-up" style="margin-bottom:48px; margin-top:30px; scroll-margin-top: 100px;">
        <div class="section-block-card" style="padding:16px;">
            <div class="section-header" style="margin-bottom: 16px;">
                <h2>📍 Peta Pasar Potensial</h2>
                <a href="#" class="link">Lihat Semua ➜</a>
            </div>

            <div id="world-map" style="margin-bottom: 24px; height: 400px; border-radius: 10px; z-index: 1; overflow: hidden;"></div>

            <!-- 🔴 DAFTAR 5 NEGARA -->
            <div class="country-inner-box">
                <!-- Negara 1 -->
                <div class="country-item">
                    <span class="fi fi-cn flag"></span>
                    <h3>Tiongkok</h3>
                    <div class="badge-potensial">Potensial Tinggi</div>
                    <div class="currency">USD 3,12 Miliar</div>
                    <div class="growth-badge">▲ 14,5%</div>
                </div>
                <!-- Negara 2 -->
                <div class="country-item">
                    <span class="fi fi-jp flag"></span>
                    <h3>Jepang</h3>
                    <div class="badge-potensial">Potensial Tinggi</div>
                    <div class="currency">USD 2,34 Miliar</div>
                    <div class="growth-badge">▲ 12,3%</div>
                </div>
                <!-- Negara 3 -->
                <div class="country-item">
                    <span class="fi fi-us flag"></span>
                    <h3>Amerika Serikat</h3>
                    <div class="badge-potensial">Potensial Tinggi</div>
                    <div class="currency">USD 1,68 Miliar</div>
                    <div class="growth-badge">▲ 8,7%</div>
                </div>
                <!-- Negara 4 -->
                <div class="country-item">
                    <span class="fi fi-sg flag"></span>
                    <h3>Singapura</h3>
                    <div class="badge-potensial">Potensial Tinggi</div>
                    <div class="currency">USD 1,45 Miliar</div>
                    <div class="growth-badge">▲ 9,2%</div>
                </div>
                <!-- Negara 5 -->
                <div class="country-item">
                    <span class="fi fi-ae flag"></span>
                    <h3>Uni Emirat Arab</h3>
                    <div class="badge-potensial">Potensial Tinggi</div>
                    <div class="currency">USD 1,27 Miliar</div>
                    <div class="growth-badge">▲ 15,2%</div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- 🔴 MODAL HTML -->
<div id="agendaModal" class="agenda-modal">
    <div class="agenda-modal-content">
        <span class="close-modal-btn" id="closeModalBtn">&times;</span>
        <img id="modalPosterImg" src="" alt="Poster Agenda" class="modal-poster-img" />
        <h3 id="modalAgendaTitle" class="modal-agenda-title">Judul Agenda</h3>
        <div id="modalAgendaDate" class="modal-agenda-date">Tanggal</div>
        <p id="modalAgendaDesc" class="modal-agenda-desc">Deskripsi lengkap agenda akan tampil di sini.</p>
    </div>
</div>
@endsection

@push('scripts')
<!-- 🟢 LIBRARY SCRIPT UNTUK CHART & MAP -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- 🟢 SCRIPT UTAMA -->
<script>

    document.addEventListener('DOMContentLoaded', function() {

        // ==========================================
        // 0. ANIMASI MUNCUL & COUNTER ANGKA
        // ==========================================
        function animateValue(id, start, end, duration, prefix = '', suffix = '') {
            const obj = document.getElementById(id);
            if (!obj) return;
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                let current = Math.floor(progress * (end - start) + start);

                obj.innerHTML = prefix + current.toLocaleString('id-ID') + suffix;

                if (progress < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    obj.innerHTML = prefix + end.toLocaleString('id-ID') + suffix;
                }
            };
            window.requestAnimationFrame(step);
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.transition = "all 0.8s ease-out";
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';

                    if (entry.target.classList.contains('stats-grid')) {
                        animateValue("counter1", 0, 1240, 2000, "$ ", " Jt");
                        animateValue("counter2", 0, 980, 2000, "$ ", " Jt");
                        animateValue("counter3", 0, 260, 2000, "$ ", " Jt");
                    }
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });

        document.querySelectorAll('.fade-up').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            observer.observe(el);
        });

        // ==========================================
        // 1. INISIALISASI CHART.JS (2 DROPDOWN: indikator + tahun)
        // ==========================================
        const monthLabelsFull = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

        const dummyData = {
            ekspor: {
                2022: [140,150,165,158,172,180,190,175,200,210,205,220],
                2023: [155,162,178,170,185,195,205,190,215,225,220,235],
                2024: [150,180,210,190,240,220,280,310,290,330,350,400],
                2025: [160,190,225,205,255,235,300,330,310,350,375,420],
                2026: [175,205,240,220,270]
            },
            impor: {
                2022: [110,118,130,125,140,135,150,145,160,155,165,170],
                2023: [120,128,140,132,148,142,158,150,168,162,172,178],
                2024: [125,135,148,140,158,150,168,160,178,170,182,190],
                2025: [130,142,155,146,165,158,175,168,185,178,190,198],
                2026: [138,150,162,153,172]
            },
            neraca: {
                2022: [30,32,35,33,32,45,40,30,40,55,40,50],
                2023: [35,34,38,38,37,53,47,40,47,63,48,57],
                2024: [25,45,62,50,82,70,112,150,112,160,168,210],
                2025: [30,48,70,59,90,77,125,162,125,172,185,222],
                2026: [37,55,78,67,98]
            }
        };
        const indikatorLabel = { ekspor: 'Nilai Ekspor', impor: 'Nilai Impor', neraca: 'Neraca Perdagangan' };
        const indikatorColor = {
            ekspor: { border: '#ffb703', bg: 'rgba(255, 183, 3, 0.2)' },
            impor:  { border: '#3b82f6', bg: 'rgba(59, 130, 246, 0.15)' },
            neraca: { border: '#10b981', bg: 'rgba(16, 185, 129, 0.15)' }
        };

        const ctx = document.getElementById('monthlyChart');
        const indikatorSelect = document.getElementById('indikatorFilter');
        const yearSelect = document.getElementById('yearFilter');
        const chartTitleEl = document.getElementById('chartTitle');
        let monthlyChart = null;

        function renderChart() {
            if (!ctx || typeof Chart === 'undefined') return;
            const indikator = indikatorSelect ? indikatorSelect.value : 'ekspor';
            const tahun = yearSelect ? yearSelect.value : '2026';
            const values = (dummyData[indikator] && dummyData[indikator][tahun]) || [];
            const labels = monthLabelsFull.slice(0, values.length);
            const color = indikatorColor[indikator];

            if (chartTitleEl) chartTitleEl.textContent = indikatorLabel[indikator] || 'Nilai Ekspor';

            if (monthlyChart) {
                monthlyChart.data.labels = labels;
                monthlyChart.data.datasets[0].label = (indikatorLabel[indikator] || '') + ' (Juta USD)';
                monthlyChart.data.datasets[0].data = values;
                monthlyChart.data.datasets[0].borderColor = color.border;
                monthlyChart.data.datasets[0].backgroundColor = color.bg;
                monthlyChart.data.datasets[0].pointBackgroundColor = '#0f172a';
                monthlyChart.update();
                return;
            }

            monthlyChart = new Chart(ctx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: (indikatorLabel[indikator] || '') + ' (Juta USD)',
                        data: values,
                        borderColor: color.border,
                        backgroundColor: color.bg,
                        borderWidth: 3,
                        pointBackgroundColor: '#0f172a',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        renderChart();
        if (indikatorSelect) indikatorSelect.addEventListener('change', renderChart);
        if (yearSelect) yearSelect.addEventListener('change', renderChart);

        // ==========================================
        // 2. INISIALISASI LEAFLET.JS (PETA ELEGAN)
        // ==========================================
        const mapContainer = document.getElementById('world-map');
        if (mapContainer && typeof L !== 'undefined') {
            const map = L.map('world-map', {
                zoomControl: false,
                scrollWheelZoom: false
            }).setView([20.0, 10.0], 2);

            L.control.zoom({
                position: 'bottomright'
            }).addTo(map);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://carto.com/attributions">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 20
            }).addTo(map);

            // 🔴 TAMBAHAN 5 MARKER NEGARA
            L.marker([35.8617, 104.1954]).addTo(map).bindPopup('<b>Tiongkok</b><br>Nilai Ekspor: USD 3,12 Miliar');
            L.marker([36.2048, 138.2529]).addTo(map).bindPopup('<b>Jepang</b><br>Nilai Ekspor: USD 2,34 Miliar');
            L.marker([37.0902, -95.7129]).addTo(map).bindPopup('<b>Amerika Serikat</b><br>Nilai Ekspor: USD 1,68 Miliar');
            L.marker([1.3521, 103.8198]).addTo(map).bindPopup('<b>Singapura</b><br>Nilai Ekspor: USD 1,45 Miliar');
            L.marker([23.4241, 53.8478]).addTo(map).bindPopup('<b>Uni Emirat Arab</b><br>Nilai Ekspor: USD 1,27 Miliar');
        }

        // ==========================================
        // 3. LOGIKA POPUP MODAL POSTER AGENDA
        // ==========================================
        const agendaItems = document.querySelectorAll('.agenda-item');
        const modal = document.getElementById('agendaModal');
        const closeBtn = document.getElementById('closeModalBtn');

        const modalImg = document.getElementById('modalPosterImg');
        const modalTitle = document.getElementById('modalAgendaTitle');
        const modalDate = document.getElementById('modalAgendaDate');
        const modalDesc = document.getElementById('modalAgendaDesc');

        agendaItems.forEach(item => {
            item.addEventListener('click', function() {
                const title = this.getAttribute('data-title');
                const date = this.getAttribute('data-date');
                const desc = this.getAttribute('data-desc');
                const poster = this.getAttribute('data-poster');

                modalTitle.textContent = title;
                modalDate.textContent = date;
                modalDesc.textContent = desc;
                modalImg.src = poster;

                modal.style.display = 'flex';
                setTimeout(() => {
                    modal.classList.add('show');
                }, 10);
            });
        });

        function closeModal() {
            modal.classList.remove('show');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }

        if (closeBtn) closeBtn.addEventListener('click', closeModal);

        window.addEventListener('click', function(event) {
            if (event.target == modal) {
                closeModal();
            }
        });
    });
</script>

<!-- Script cadangan dari public/js Anda -->
<script src="{{ asset('js/script.js') }}"></script>
@endpush