@extends('layouts.master')

@section('title', 'Jatim Melesat - Ekosistem Ekspor')

@push('styles')
    <!-- 🟢 CSS LEAFLET -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- 🟢 KUSTOMISASI CSS UNTUK MAP & HERO ELEGAN -->
    <style>
        /* === MAP STYLES === */
        #world-map {
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
        }
        
        .leaflet-popup-content-wrapper {
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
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
        
        .leaflet-right .leaflet-control { margin-right: 16px; }
        .leaflet-bottom .leaflet-control { margin-bottom: 16px; }

        /* === HERO SECTION STYLES === */
        .hero-container {
            position: relative;
            z-index: 10;
            padding-top: 30px; 
        }

        .modern-hero {
            max-width: 600px; /* Dipersempit sedikit agar teks lebih proporsional */
        }

        /* Badge Atas */
        .modern-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 4px 14px;
            border-radius: 50px;
            color: #f8fafc;
            font-size: 12px; /* Diperkecil */
            font-weight: 500;
            margin-bottom: 20px;
        }

        /* Typography */
        .hero-title {
            font-size: 2.75rem; /* Diperkecil dari 3.5rem agar lebih elegan */
            font-weight: 700; /* Sedikit diperhalus dari 800 */
            color: #ffffff;
            line-height: 1.2;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .text-gradient {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 0.95rem; /* Diperkecil agar lebih rapi */
            color: #cbd5e1; 
            line-height: 1.5;
            margin-bottom: 28px;
            font-weight: 400;
        }

        /* Tags */
        .modern-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 36px;
        }

        .tag-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 6px 12px; /* Padding disesuaikan */
            border-radius: 6px;
            color: #e2e8f0;
            font-size: 12px; /* Diperkecil */
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .tag-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        /* Buttons */
        .modern-btn-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-modern {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 24px; /* Ukuran tombol disesuaikan */
            border-radius: 50px; 
            font-size: 14px; /* Huruf tombol diperkecil */
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary-glow {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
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
        .hero-top-text {
            font-size: 15px;
            font-weight: 300;
            color: #cbd5e1; 
            letter-spacing: 0.5px;
        }
    </style>
@endpush

@section('content')
    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section">
        <div class="hero-bg-glow"></div>
        <div class="particles">
            <div class="particle"></div><div class="particle"></div><div class="particle"></div>
            
        </div>
        
        <div class="hero-gif-container">
            <img src="{{ asset('images/kapal.gif') }}" alt="Kapal Animasi" />
        </div>
        
        <div class="hero-overlay"></div>
        
       <div class="container hero-container">
            <div class="modern-hero">
                
                <!-- Teks Platform Resmi (Tanpa Badge) -->
                <p class="hero-top-text">Platform Resmi</p>
                
                <!-- Judul Utama -->
                <h1 class="hero-title">
                    JATIM <span class="text-gradient">MELESAT</span>
                </h1>
                
                <!-- Deskripsi -->
                <p class="hero-subtitle">
                    Membangun Ekosistem Ekspor Jawa Timur — terintegrasi, inovatif, dan berdaya saing global.
                </p>
                
                <!-- Tags Modern -->
                <div class="tags modern-tags">
                    <span class="tag-item">
                        <span class="tag-icon">🌏</span> Terintegrasi
                    </span>
                    <span class="tag-item">
                        <span class="tag-icon">⚡</span> Inovatif
                    </span>
                    <span class="tag-item">
                        <span class="tag-icon">🏆</span> Berdaya Saing
                    </span>
                </div>
                
                <!-- Action Buttons -->
                <div class="btn-group modern-btn-group">
                    <a href="#" class="btn-modern btn-primary-glow">
                        Mulai Ekspor 
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="#" class="btn-modern btn-glass">
                        🔍 Cari Pasar
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== WRAPPER KONTEN UTAMA ===== -->
    <div class="container wrapper" style="padding-bottom: 50px; position: relative; z-index: 10; margin-top: -30px;">
        
        <!-- STATS / RINGKASAN DATA -->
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
                        <select id="indikatorFilter" class="year-filter">
                            <option value="ekspor" selected>Ekspor</option>
                            <option value="impor">Impor</option>
                            <option value="neraca">Neraca</option>
                        </select>
                        <select id="yearFilter" class="year-filter">
                            <option value="2022">2022</option>
                            <option value="2023">2023</option>
                            <option value="2024">2024</option>
                            <option value="2025">2025</option>
                            <option value="2026" selected>2026</option>
                        </select>
                    </div>
                </div>
                <div class="chart-wrapper" style="position: relative; height: 250px; width: 100%;">
                    <canvas id="monthlyChart"></canvas>
                </div>
                <p class="chart-source">Sumber: jatim.bps.go.id</p>
            </div>

            <div class="section-block-card agenda-card">
                <div class="section-header">
                    <h2>🗓️ Agenda Kegiatan</h2>
                    <a href="#" class="link">Lihat Semua ➜</a>
                </div>
                <div class="agenda-list">
                    <div class="agenda-item">
                        <div class="agenda-date">10 Jul</div>
                        <div>
                            <strong>Forum Ekspor Jawa Timur</strong>
                            <p>Diskusi pasar potensial dan kerja sama dagang.</p>
                        </div>
                    </div>
                    <div class="agenda-item">
                        <div class="agenda-date">18 Jul</div>
                        <div>
                            <strong>Workshop HS Code</strong>
                            <p>Pembekalan teknis untuk eksportir baru.</p>
                        </div>
                    </div>
                    <div class="agenda-item">
                        <div class="agenda-date">25 Jul</div>
                        <div>
                            <strong>Rapat B2B Internasional</strong>
                            <p>Pertemuan bisnis dengan mitra dari Asia Timur.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- INTERAKTIF MAP -->
        <div class="fade-up" style="margin-bottom:48px; margin-top:30px;">
            <div class="section-block-card" style="padding:16px;">
                <div class="section-header" style="margin-bottom: 16px;">
                    <h2>📍 Peta Pasar Potensial</h2>
                    <a href="#" class="link">Lihat Semua ➜</a>
                </div>
                
                <!-- 🔴 CONTAINER MAP -->
                <div id="world-map" style="margin-bottom: 24px; height: 400px; border-radius: 10px; z-index: 1; overflow: hidden;"></div>
                
                <div class="country-inner-box">
                    <div class="country-item">
                        <span class="fi fi-jp flag"></span>
                        <h3>Jepang</h3>
                        <div class="badge-potensial">Potensial Tinggi</div>
                        <div class="currency">USD 2,34 Miliar</div>
                        <div class="growth-badge">▲ 12,3%</div>
                    </div>
                    <div class="country-item">
                        <span class="fi fi-us flag"></span>
                        <h3>Amerika Serikat</h3>
                        <div class="badge-potensial">Potensial Tinggi</div>
                        <div class="currency">USD 1,68 Miliar</div>
                        <div class="growth-badge">▲ 8,7%</div>
                    </div>
                    <div class="country-item">
                        <span class="fi fi-ae flag"></span>
                        <h3>Uni Emirat Arab</h3>
                        <div class="badge-potensial">Potensial Tinggi</div>
                        <div class="currency">USD 1,27 Miliar</div>
                        <div class="growth-badge">▲ 15,2%</div>
                    </div>
                </div>
                <p class="chart-source">Sumber: situ.kemendag.go.id</p>
            </div>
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
                    
                    let display = current;
                    if (id === 'counter1') display = current.toLocaleString('id-ID'); 
                    
                    obj.innerHTML = prefix + display + suffix;
                    
                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    } else {
                        obj.innerHTML = prefix + (id === 'counter1' ? end.toLocaleString('id-ID') : end) + suffix;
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
            }, { threshold: 0.1 });

            document.querySelectorAll('.fade-up').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                observer.observe(el);
            });


            // ==========================================
            // 1. INISIALISASI CHART.JS (DUMMY DATA — belum terhubung BPS)
            // ==========================================
            const monthLabelsFull = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

            // Dummy dataset: [indikator][tahun] -> array nilai bulanan (Juta USD)
            // 2026 cuma tersedia sampai Mei (sesuai data BPS terbaru)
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
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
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
                    zoomControl: false,        // Matikan zoom bawaan
                    scrollWheelZoom: false     // Matikan zoom dari scroll mouse/touchpad
                }).setView([20.0, 10.0], 2);
                
                // Tambahkan zoom control di kanan bawah
                L.control.zoom({
                    position: 'bottomright'
                }).addTo(map);

                // 🔴 MENGGANTI TILE LAYER MENJADI CARTO POSITRON (Minimalis & Elegan)
                L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                    attribution: '&copy; <a href="https://carto.com/attributions">CARTO</a>',
                    subdomains: 'abcd',
                    maxZoom: 20
                }).addTo(map);

                // Marker negara
                L.marker([36.2048, 138.2529]).addTo(map).bindPopup('<b>Jepang</b><br>Nilai Ekspor: USD 2,34 Miliar');
                L.marker([37.0902, -95.7129]).addTo(map).bindPopup('<b>Amerika Serikat</b><br>Nilai Ekspor: USD 1,68 Miliar');
                L.marker([23.4241, 53.8478]).addTo(map).bindPopup('<b>Uni Emirat Arab</b><br>Nilai Ekspor: USD 1,27 Miliar');
            }
        });
    </script>
    
    <!-- Script cadangan dari public/js Anda -->
    <script src="{{ asset('js/script.js') }}"></script>
@endpush