@extends('layouts.master')

@section('title', 'Atase & ITPC - Jatim Melesat')

@push('styles')
<!-- 🟢 GOOGLE FONTS & LEAFLET -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    /* 🔴 DESAIN ELEGAN & PROFESIONAL */
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f8fafc;
        color: #0f172a;
        overflow-x: hidden;
    }

    /* === ANIMASI ON LOAD (HERO CINEMATIC REVEAL) === */
    @keyframes heroCinematic {
        0% { opacity: 0; transform: translateY(35px) scale(0.96); filter: blur(10px); }
        100% { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
    }

    @keyframes tagPop {
        0% { opacity: 0; transform: translateY(20px) scale(0.8); }
        60% { opacity: 1; transform: translateY(-3px) scale(1.05); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }

    .hero-animate {
        opacity: 0;
        animation: heroCinematic 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .tag-animate {
        opacity: 0;
        animation: tagPop 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }

    /* Pengaturan Jarak Waktu (Delay) Munculnya Elemen */
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.25s; }
    .delay-3 { animation-delay: 0.4s; }
    .delay-4 { animation-delay: 0.55s; }
    .delay-tag-1 { animation-delay: 0.7s; }
    .delay-tag-2 { animation-delay: 0.85s; }
    .delay-tag-3 { animation-delay: 1.0s; }

    /* === ANIMASI TETAP BACKGROUND (AMBIENT SAJA) === */
    @keyframes breathingLight {
        0%, 100% { opacity: 0.35; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.18); }
    }

    /* === ANIMASI TEKS GRADIENT KIRI KE KANAN === */
    @keyframes gradientShimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
    }

    .text-gradient-hero {
        background: linear-gradient(90deg, #ffffff 0%, #38bdf8 33%, #fbbf24 66%, #ffffff 100%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: gradientShimmer 5s linear infinite;
        display: inline-block;
    }

    .text-gradient-section {
        background: linear-gradient(90deg, #0f172a 0%, #0284c7 33%, #d97706 66%, #0f172a 100%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: gradientShimmer 5s linear infinite;
        display: inline-block;
    }

    /* === ANIMASI ON SCROLL === */
    .scroll-animate {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .scroll-animate.show {
        opacity: 1;
        transform: translateY(0);
    }

    /* =========================================================
       🟢 HERO SECTION BARU (NAVY DARK TECH & CENTER ALIGNED)
       ========================================================= */
    .hero-section {
        position: relative;
        /* Kombinasi gradien murni agar langsung muncul berkelas tanpa butuh file .jpg */
        background: 
            radial-gradient(circle at 80% 20%, rgba(56, 189, 248, 0.18) 0%, transparent 40%),
            radial-gradient(circle at 20% 80%, rgba(251, 191, 36, 0.12) 0%, transparent 40%),
            linear-gradient(135deg, #090e1a 0%, #0f172a 50%, #1e293b 100%);
        padding: 95px 0 135px;
        overflow: hidden;
        border-bottom-left-radius: 42px;
        border-bottom-right-radius: 42px;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 15px 35px -10px rgba(15, 23, 42, 0.4);
    }

    /* Cahaya Ambient Bernapas di Latar Belakang Hero */
    .hero-section::before {
        content: '';
        position: absolute;
        top: -20%; left: 25%; width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.2) 0%, transparent 70%);
        pointer-events: none;
        animation: breathingLight 8s ease-in-out infinite;
    }

    /* Garis Aksen Emas Halus di Bawah Lengkungan Hero */
    .hero-section::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0; height: 3px;
        background: linear-gradient(90deg, transparent 0%, rgba(251, 191, 36, 0.6) 50%, transparent 100%);
    }

    .hero-main {
        display: flex;
        flex-direction: column;
        align-items: center; /* Rata Tengah */
        text-align: center;  /* Rata Tengah */
        max-width: 760px;
        margin: 0 auto;      /* Rata Tengah */
        position: relative;
        margin-top: 10px;    /* Sedikit diatur agar lebih presisi */
        z-index: 2;
        padding: 0 5px;
    }

    /* Badge "Diplomasi Dagang" (Border Gold, Tanpa Ikon) - JARAK DIRAPATKAN */
    .badge-new {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 700;
        color: #fbbf24;
        background: rgba(251, 191, 36, 0.08);
        border: 1px solid rgba(251, 191, 36, 0.4);
        padding: 6px 20px;
        border-radius: 50px;
        margin-bottom: 10px; /* Dikecilkan dari 20px menjadi 10px agar lebih dekat dengan H1 */
        letter-spacing: 1px;
        text-transform: uppercase;
        box-shadow: 0 4px 15px rgba(251, 191, 36, 0.1);
    }

    /* JUDUL UTAMA H1 - JARAK DIRAPATKAN */
    .hero-main h1 {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -1px;
        margin: 0 0 6px 0; /* Dikecilkan dari 10px/15px menjadi 6px */
    }

    @media (max-width: 768px) {
        .hero-main h1 { font-size: 2.3rem; }
        .hero-section { padding: 80px 20px 110px; border-bottom-left-radius: 24px; border-bottom-right-radius: 24px; }
    }

    /* DESKRIPSI PARAGRAF - JARAK DIRAPATKAN DENGAN H1 */
    .hero-main p {
        font-size: 1.05rem;
        color: #cbd5e1;
        line-height: 1.5;
        margin-top: 0;       /* Pastikan margin-top 0 */
        margin-bottom: 30px;
        font-weight: 400;
        max-width: 640px;
    }

    .tags-container {
        display: flex;
        align-items: center;
        justify-content: center; /* Rata Tengah */
        gap: 24px; 
        flex-wrap: wrap;
    }

    .tag-item {
        font-size: 14px;
        font-weight: 500;
        color: #e2e8f0;
        transition: color 0.3s ease, transform 0.3s ease;
        display: inline-block;
    }
    
    .tag-item:hover {
        color: #38bdf8;
        transform: translateY(-2px);
    }

    /* === STATS GRID (OVERLAP MEWAH DI ATAS HERO) === */
    .wrapper {
        margin-top: -70px; /* Menimpa background Hero secara elegan */
        position: relative;
        z-index: 10;
        padding-bottom: 60px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.1), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease, border-color 0.4s ease;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.15);
        border-color: #cbd5e1;
    }

    .stat-card .icon-shape {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }
    
    .stat-card:hover .icon-shape {
        transform: scale(1.1) rotate(5deg);
    }

    .icon-shape.bg-purple { background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%); color: #ffffff; }
    .icon-shape.bg-orange { background: linear-gradient(135deg, #ea580c 0%, #f59e0b 100%); color: #ffffff; }
    .icon-shape.bg-green { background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%); color: #ffffff; }

    .stat-info .title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 4px;
    }

    .stat-info .value {
        font-size: 2rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }

    .stat-info .trend {
        font-size: 0.8rem;
        font-weight: 700;
        margin-top: 10px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 50px;
        transition: all 0.3s ease;
    }

    .trend-purple { background: rgba(168, 85, 247, 0.1); color: #9333ea; }
    .trend-orange { background: rgba(245, 158, 11, 0.1); color: #ea580c; }
    .trend-green { background: rgba(34, 197, 94, 0.1); color: #16a34a; }

    /* === SECTION CARDS GENERAL === */
    .section-block-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.04);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        position: relative;
        overflow: hidden;
    }
    
    .section-block-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px -5px rgba(15, 23, 42, 0.08);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 20px;
        position: relative;
        z-index: 5;
    }

    .section-header h2 {
        font-size: 1.3rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        letter-spacing: -0.3px;
    }

    #atase-map {
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        overflow: hidden;
        position: relative;
        z-index: 5;
    }

    /* ==================================================
       DESAIN KARTU NEGARA: PRESISI 4 KOLOM, MENONJOL, BADGE GRADIENT
       ================================================== */
    .atase-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px; 
        padding-top: 10px;
        padding-bottom: 15px; 
        position: relative;
        z-index: 5;
    }

    @media (max-width: 1200px) { .atase-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 900px) { .atase-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 600px) { .atase-grid { grid-template-columns: 1fr; } }

    /* KARTU POLOS PUTIH YANG MENONJOL */
    .atase-grid > div {
        background: #ffffff !important; 
        border: 1px solid #e2e8f0 !important; 
        border-radius: 14px !important;
        box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08), 0 4px 6px -2px rgba(15, 23, 42, 0.04) !important;
        padding: 18px 16px;
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease, border-color 0.4s ease !important;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        height: 100% !important;
        position: relative;
        overflow: hidden;
    }

    .atase-grid > div:hover {
        transform: translateY(-6px) !important;
        box-shadow: 0 20px 30px -10px rgba(15, 23, 42, 0.12), 0 10px 15px -5px rgba(15, 23, 42, 0.08) !important;
        border-color: #fbbf24 !important; /* Border kuning keemasan saat di-hover */
    }

    .office-flag-wrap {
        width: 42px;
        height: 30px;
        flex-shrink: 0;
        margin-top: 2px; 
        border-radius: 4px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        box-shadow: 0 2px 4px rgba(0,0,0,0.08);
    }

    .office-flag-wrap img { width: 100%; height: 100%; object-fit: cover; }

    .office-content { display: flex; flex-direction: column; flex: 1; min-width: 0; }

    .office-title-box { min-height: 42px; margin-bottom: 2px; }

    .office-title {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.4;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .office-location { font-size: 11.5px; font-weight: 600; color: #64748b; margin: 0 0 10px 0; }

    /* BADGE GRADIENT */
    .office-badge {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 12px; 
        letter-spacing: 0.3px;
        align-self: flex-start;
        margin-bottom: 14px;
        color: #ffffff; 
        border: none;
    }

    .badge-atase { 
        background: linear-gradient(90deg, #7c3aed 0%, #a855f7 100%); 
        box-shadow: 0 2px 8px rgba(124, 58, 237, 0.25);
    } 
    .badge-itpc { 
        background: linear-gradient(90deg, #ea580c 0%, #f59e0b 100%); 
        box-shadow: 0 2px 8px rgba(234, 88, 12, 0.25);
    }  

    .office-contact-list { display: flex; flex-direction: column; gap: 6px; margin-top: auto; }

    .contact-row {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 11.5px;
        color: #475569;
        font-weight: 600;
        line-height: 1.4;
    }

    .contact-row svg {
        width: 14px;
        height: 14px;
        color: #94a3b8;
        flex-shrink: 0;
        margin-top: 1px;
        transition: color 0.2s;
    }

    .contact-text { word-break: break-all; overflow-wrap: anywhere; }
    .atase-grid > div:hover .contact-row svg { color: #0ea5e9; }
</style>
@endpush

@section('content')
    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-main">
                <!-- Badge "Diplomasi Dagang" Tanpa Ikon -->
                <div class="badge-new hero-animate delay-1">
                    Diplomasi Dagang
                </div>
                
                <!-- Judul Rata Tengah & Animasi Teks Shimmering -->
                <div class="hero-animate delay-2">
                    <h1 class="text-gradient-hero">ATASE PERDAGANGAN & ITPC</h1>
                </div>
                
                <!-- Deskripsi Rata Tengah (Rapat dengan H1) -->
                <p class="hero-animate delay-3">
                    Jaringan perwakilan perdagangan Jawa Timur di berbagai negara — siap membantu eksportir menembus pasar global.
                </p>
                
                <!-- Tags Rata Tengah, Tanpa Ikon -->
                <div class="tags-container">
                    <div class="tag-item tag-animate delay-tag-1">Atase Perdagangan</div>
                    <div class="tag-item tag-animate delay-tag-2">ITPC</div>
                    <div class="tag-item tag-animate delay-tag-3">Koneksi Global</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== WRAPPER KONTEN UTAMA ===== -->
    <div class="container wrapper">

        <!-- STATS (Scroll Animate Active) -->
        <div class="stats-grid scroll-animate">
            <div class="stat-card">
                <div class="icon-shape bg-purple">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18"/>
                        <path d="M5 21V7l7-4 7 4v14"/>
                        <path d="M9 10a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v11H9Z"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <div class="title">Atase Perdagangan</div>
                    <div class="value" id="statAtase" data-target="{{ $stats['atase'] }}">0</div>
                    <div class="trend trend-purple">
                        <span style="font-size: 10px; margin-top: -1px;">▲</span>
                        Tersebar di berbagai negara
                    </div>
                </div>
            </div>

            <div class="stat-card" style="transition-delay: 0.1s;">
                <div class="icon-shape bg-orange">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="16" height="20" x="4" y="2" rx="2" ry="2"/>
                        <path d="M9 22v-4h6v4"/>
                        <path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/>
                        <path d="M12 10h.01"/><path d="M12 14h.01"/>
                        <path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <div class="title">Kantor ITPC</div>
                    <div class="value" id="statItpc" data-target="{{ $stats['itpc'] }}">0</div>
                    <div class="trend trend-orange">
                        <span style="font-size: 10px; margin-top: -1px;">▲</span>
                        Mitra dagang strategis
                    </div>
                </div>
            </div>

            <div class="stat-card" style="transition-delay: 0.2s;">
                <div class="icon-shape bg-green">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/>
                        <path d="M2 12h20"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <div class="title">Negara Tujuan</div>
                    <div class="value" id="statNegara" data-target="{{ $stats['negara'] }}">0</div>
                    <div class="trend trend-green">
                        <span style="font-size: 10px; margin-top: -1px;">▲</span>
                        Dari berbagai benua
                    </div>
                </div>
            </div>
        </div>

        <!-- MAP SECTION -->
        <div class="scroll-animate" style="margin-bottom:48px;">
            <div class="section-block-card" style="padding:24px;">
                <div class="section-header">
                    <h2>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span class="text-gradient-section">Peta Persebaran Atase & ITPC</span>
                    </h2>
                    <div style="display:flex;gap:16px;align-items:center;">
                        <span class="map-legend-dot" style="display:inline-flex;align-items:center;gap:8px;font-size:13px;color:#334155;">
                            <span style="width:10px;height:10px;border-radius:50%;background:linear-gradient(135deg,#7c3aed,#a855f7);display:inline-block;"></span> Atase
                        </span>
                        <span class="map-legend-dot" style="display:inline-flex;align-items:center;gap:8px;font-size:13px;color:#334155;">
                            <span style="width:10px;height:10px;border-radius:50%;background:linear-gradient(135deg,#ea580c,#f59e0b);display:inline-block;"></span> ITPC
                        </span>
                    </div>
                </div>
                <div id="atase-map" style="min-height:520px;"></div>
            </div>
        </div>

        <!-- LIST KANTOR -->
        <div class="scroll-animate" style="margin-bottom:48px;">
            <div class="section-block-card">
                <div class="section-header">
                    <h2>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/></svg>
                        <span class="text-gradient-section">Daftar Kantor Perwakilan</span>
                    </h2>
                    <span style="font-size:13px;color:#64748b;font-weight:600;">Atase Perdagangan & ITPC</span>
                </div>
                <div class="atase-grid">
                    @foreach ($offices as $o)
                        <div>
                            <div class="office-flag-wrap">
                                <i class="fas {{ $o->jenis === 'atase' ? 'fa-building' : 'fa-chart-line' }}"
                                   style="color: {{ $o->jenis === 'atase' ? '#7c3aed' : '#ea580c' }}; font-size: 20px; padding: 5px;"></i>
                            </div>
                            <div class="office-content">
                                <div class="office-title-box">
                                    <h4 class="office-title">{{ $o->nama }}</h4>
                                </div>
                                <p class="office-location">
                                    @if ($o->jenis === 'atase')
                                        {{ $o->kota }}, {{ $o->negara }}
                                    @else
                                        {{ $o->kota }}
                                    @endif
                                </p>
                                <span class="office-badge {{ $o->jenis === 'atase' ? 'badge-atase' : 'badge-itpc' }}">
                                    {{ $o->jenis === 'atase' ? 'Atase' : 'ITPC' }}
                                </span>
                                <div class="office-contact-list">
                                    @if ($o->telepon)
                                        <div class="contact-row">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                            </svg>
                                            <span class="contact-text">{{ $o->telepon }}</span>
                                        </div>
                                    @endif
                                    @if ($o->email)
                                        <div class="contact-row">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                                <polyline points="22,6 12,13 2,6"/>
                                            </svg>
                                            <span class="contact-text">{{ $o->email }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <!-- SCRIPT INTERSECTION OBSERVER UNTUK ANIMASI SCROLL -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.15 
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                        observer.unobserve(entry.target); 
                    }
                });
            }, observerOptions);

            const animatedElements = document.querySelectorAll('.scroll-animate');
            animatedElements.forEach(el => observer.observe(el));
        });
    </script>
    
    <script>
        window.ataseOffices = @json($offices);
    </script>
    <script src="{{ asset('js/atase.js') }}"></script>
@endpush