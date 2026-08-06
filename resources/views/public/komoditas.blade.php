@extends('layouts.master')

@section('title', 'Komoditas Ekspor - Jatim Melesat')

@push('styles')
<!-- 🟢 GOOGLE FONTS -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<!-- Flag Icons CSS untuk Bendera Negara -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.0.0/css/flag-icons.min.css"/>

<style>
    /* =========================================================
       🔴 DESAIN ELEGAN & PROFESIONAL
       ========================================================= */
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

    /* Delay Animasi Hero */
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.25s; }
    .delay-3 { animation-delay: 0.4s; }
    .delay-4 { animation-delay: 0.55s; }
    .delay-tag-1 { animation-delay: 0.7s; }
    .delay-tag-2 { animation-delay: 0.85s; }
    .delay-tag-3 { animation-delay: 1.0s; }

    /* === ANIMASI BACKGROUND AMBIENT === */
    @keyframes breathingLight {
        0%, 100% { opacity: 0.35; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.18); }
    }

    /* === ANIMASI TEKS GRADIENT SHIMMER === */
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
       🟢 HERO SECTION (NAVY DARK TECH & CENTER ALIGNED)
       ========================================================= */
    .hero-section {
        position: relative;
        background: 
            radial-gradient(circle at 80% 20%, rgba(56, 189, 248, 0.18) 0%, transparent 40%),
            radial-gradient(circle at 20% 80%, rgba(251, 191, 36, 0.12) 0%, transparent 40%),
            linear-gradient(135deg, #090e1a 0%, #0f172a 50%, #1e293b 100%);
        padding: 95px 0 120px;
        overflow: hidden;
        border-bottom-left-radius: 42px;
        border-bottom-right-radius: 42px;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 15px 35px -10px rgba(15, 23, 42, 0.4);
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: -20%; left: 25%; width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.2) 0%, transparent 70%);
        pointer-events: none;
        animation: breathingLight 8s ease-in-out infinite;
    }

    .hero-section::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0; height: 3px;
        background: linear-gradient(90deg, transparent 0%, rgba(251, 191, 36, 0.6) 50%, transparent 100%);
    }

    .hero-main {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        max-width: 760px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
        padding: 0 20px;
        margin-top: 10px;
    }

    /* BADGE SUB-TITLE */
    .badge-new {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 700;
        color: #fbbf24;
        background: rgba(251, 191, 36, 0.08);
        border: 1px solid rgba(251, 191, 36, 0.4);
        padding: 6px 20px;
        border-radius: 50px;
        margin-bottom: 10px;
        letter-spacing: 1px;
        text-transform: uppercase;
        box-shadow: 0 4px 15px rgba(251, 191, 36, 0.1);
    }

    /* JUDUL UTAMA H1 */
    .hero-main h1 {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -1px;
        margin: 0 0 6px 0;
    }

    @media (max-width: 768px) {
        .hero-main h1 { font-size: 2.3rem; }
        .hero-section { padding: 80px 20px 110px; border-bottom-left-radius: 24px; border-bottom-right-radius: 24px; }
    }

    /* PARAGRAF DESKRIPSI */
    .hero-main p {
        font-size: 1.05rem;
        color: #cbd5e1;
        line-height: 1.5;
        margin-top: 0;
        margin-bottom: 24px;
        font-weight: 400;
        max-width: 640px;
    }

    /* SEARCH BOX DI HERO */
    .search-box {
        display: flex;
        align-items: center;
        overflow: hidden;
        border-radius: 18px;
        background: white;
        height: 56px;
        width: 100%;
        max-width: 580px;
        margin-bottom: 24px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, .25);
    }

    .search-box i {
        margin-left: 20px;
        color: #64748B;
        font-size: 18px;
    }

    .search-box input {
        flex: 1;
        border: none;
        outline: none;
        padding: 0 16px;
        font-size: 15px;
        color: #0f172a;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .search-btn {
        height: 100%;
        border: none;
        cursor: pointer;
        background: #FDBA21;
        color: #0f172a;
        font-weight: 700;
        padding: 0 28px;
        transition: .3s;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .search-btn:hover {
        background: #f59e0b;
    }

    .tags-container {
        display: flex;
        align-items: center;
        justify-content: center;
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

    /* === STATS GRID === */
    .wrapper {
        margin-top: -70px;
        position: relative;
        z-index: 10;
        padding-bottom: 60px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
        transition: opacity 0.3s ease, margin 0.3s ease;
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

    /* === FILTER BAR & SORTING === */
    .top-filter {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
        gap: 16px;
        flex-wrap: wrap;
    }

    .category-list {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .category-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: #ffffff;
        border-radius: 999px;
        border: 1px solid #e2e8f0;
        font-weight: 600;
        font-size: 13.5px;
        color: #64748b;
        cursor: pointer;
        transition: all .3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .category-btn:hover, .category-btn.active {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
    }

    .sort-select {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
        outline: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 13.5px;
        color: #64748b;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: border-color .3s ease;
    }

    .sort-select:focus {
        border-color: #0284c7;
    }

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

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 24px;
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

    /* === COMMODITY GRID === */
    .commodity-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
        gap: 24px;
    }

    .commodity-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.06);
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease, border-color 0.4s ease;
        position: relative;
    }

    .commodity-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 30px -10px rgba(15, 23, 42, 0.12);
        border-color: #fbbf24;
    }

    .commodity-img-box {
        position: relative;
        height: 190px;
        width: 100%;
        overflow: hidden;
        background-color: #0f172a;
    }

    .commodity-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .commodity-card:hover .commodity-img-box img {
        transform: scale(1.08);
    }

    .badge-category {
        position: absolute;
        top: 12px;
        left: 12px;
        background: linear-gradient(90deg, #0284c7 0%, #38bdf8 100%);
        color: #ffffff;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.3);
        text-transform: uppercase;
        z-index: 2;
    }

    .favorite {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 36px;
        height: 36px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(4px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 6;
        cursor: pointer;
        transition: all .3s ease;
        color: #64748b;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .favorite:hover, .favorite.active {
        background: #ef4444;
        color: #ffffff;
        transform: scale(1.1);
    }

    .commodity-info {
        padding: 20px 18px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .commodity-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 14px 0;
        line-height: 1.4;
    }

    .destination-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #64748b;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .commodity-destination {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 20px;
    }

    .country-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        color: #334155;
        border: 1px solid #e2e8f0;
    }

    .btn-card {
        margin-top: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        padding: 10px 16px;
        border-radius: 10px;
        background: #f8fafc;
        color: #0284c7;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .btn-card:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    .btn-icon {
        transition: transform 0.3s ease;
    }

    .btn-card:hover .btn-icon {
        transform: translateX(4px);
    }
</style>
@endpush

@section('content')
    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-main">
                <div class="badge-new hero-animate delay-1">
                    Produk Ekspor Jatim
                </div>
                
                <div class="hero-animate delay-2">
                    <h1 class="text-gradient-hero">KOMODITAS UNGGULAN</h1>
                </div>
                
                <p class="hero-animate delay-3">
                    Jelajahi berbagai produk unggulan ekspor dari Provinsi Jawa Timur yang telah menembus pasar global dengan kualitas premium.
                </p>

                <!-- Search Form -->
                <form action="{{ route('komoditas.index') }}" method="GET" id="searchForm" class="search-box hero-animate delay-4">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" name="search" autocomplete="off" value="{{ request('search') }}" placeholder="Cari komoditas, produk, atau negara tujuan...">
                    <button type="submit" class="search-btn">Cari</button>
                </form>
                
                <div class="tags-container">
                    <div class="tag-item tag-animate delay-tag-1">Pertanian & Perkebunan</div>
                    <div class="tag-item tag-animate delay-tag-2">Kelautan & Perikanan</div>
                    <div class="tag-item tag-animate delay-tag-3">Industri & Kerajinan</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== WRAPPER KONTEN UTAMA ===== -->
    <div class="container wrapper">

        <!-- STATS GRID -->
        <div class="stats-grid scroll-animate" id="statsGrid">
            <div class="stat-card">
                <div class="icon-shape bg-purple">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                        <path d="m3.3 7 8.7 5 8.7-5"/>
                        <path d="M12 22V12"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <div class="title">Total Komoditas</div>
                    <div class="value">87</div>
                    <div class="trend trend-purple">
                        <span style="font-size: 10px; margin-top: -1px;">▲</span>
                        Produk Unggulan
                    </div>
                </div>
            </div>

            <div class="stat-card" style="transition-delay: 0.1s;">
                <div class="icon-shape bg-orange">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/>
                        <path d="M2 12h20"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <div class="title">Negara Tujuan</div>
                    <div class="value">45</div>
                    <div class="trend trend-orange">
                        <span style="font-size: 10px; margin-top: -1px;">▲</span>
                        Jangkauan Global
                    </div>
                </div>
            </div>

            <div class="stat-card" style="transition-delay: 0.2s;">
                <div class="icon-shape bg-green">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                        <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                        <path d="M4 22h16"/>
                        <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                        <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                        <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                    </svg>
                </div>
                <div class="stat-info">
                    <div class="title">Komoditas Terlaris</div>
                    <div class="value" style="font-size: 1.4rem; margin-top: 4px;">Kopi Arabika</div>
                    <div class="trend trend-green">
                        <span style="font-size: 10px; margin-top: -1px;">▲</span>
                        Nilai Ekspor Tertinggi
                    </div>
                </div>
            </div>
        </div>

        <!-- LIST KOMODITAS WITH FILTER & SORT -->
        <div class="scroll-animate" style="margin-bottom:48px;">
            <div class="section-block-card">
                <div class="section-header">
                    <h2>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
                            <line x1="8" y1="21" x2="16" y2="21"/>
                            <line x1="12" y1="17" x2="12" y2="21"/>
                        </svg>
                        <span class="text-gradient-section">Daftar Komoditas Ekspor Utama</span>
                    </h2>
                    <span style="font-size:13px;color:#64748b;font-weight:600;">Jawa Timur</span>
                </div>

                <!-- FILTER BAR & SORTING -->
                <div class="top-filter">
                    <div class="category-list">
                        <button class="category-btn active" data-category="all">
                            <i class="fas fa-th-large"></i> Semua
                        </button>
                        <button class="category-btn" data-category="Pertanian">
                            <i class="fas fa-seedling"></i> Pertanian
                        </button>
                        <button class="category-btn" data-category="Kelautan">
                            <i class="fas fa-fish"></i> Kelautan
                        </button>
                        <button class="category-btn" data-category="Kerajinan">
                            <i class="fas fa-chair"></i> Kerajinan
                        </button>
                        <button class="category-btn" data-category="Pangan">
                            <i class="fas fa-utensils"></i> Pangan
                        </button>
                    </div>

                    <select class="sort-select" id="sortSelect">
                        <option value="default">Urutkan</option>
                        <option value="az">A - Z</option>
                        <option value="za">Z - A</option>
                    </select>
                </div>

                <!-- GRID KOMODITAS -->
                <div class="commodity-grid" id="commodityGrid">
                    
                    <!-- CARD 1 -->
                    <div class="commodity-card" data-category="Pertanian" data-title="Kopi Arabika Ijen">
                        <div class="commodity-img-box">
                            <span class="badge-category">Pertanian</span>
                            <div class="favorite">
                                <i class="far fa-heart"></i>
                            </div>
                            <img src="https://images.unsplash.com/photo-1559525839-b184a4d698c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Kopi Arabika Ijen">
                        </div>
                        <div class="commodity-info">
                            <h3 class="commodity-title">Kopi Arabika Ijen</h3>
                            <div class="destination-label">Tujuan Ekspor Utama</div>
                            <div class="commodity-destination">
                                <span class="country-tag"><span class="fi fi-jp"></span> Jepang</span>
                                <span class="country-tag"><span class="fi fi-us"></span> Amerika</span>
                                <span class="country-tag"><span class="fi fi-de"></span> Jerman</span>
                            </div>
                            <a href="{{ route('komoditas.detail', ['id' => 1]) }}" class="btn-card">
                                <span>Lihat Detail</span>
                                <svg class="btn-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- CARD 2 -->
                    <div class="commodity-card" data-category="Kelautan" data-title="Udang Vaname Frozen">
                        <div class="commodity-img-box">
                            <span class="badge-category">Kelautan</span>
                            <div class="favorite">
                                <i class="far fa-heart"></i>
                            </div>
                            <img src="https://images.unsplash.com/photo-1615141982883-c7ad0e69fd62?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Udang Vaname Beku">
                        </div>
                        <div class="commodity-info">
                            <h3 class="commodity-title">Udang Vaname Frozen</h3>
                            <div class="destination-label">Tujuan Ekspor Utama</div>
                            <div class="commodity-destination">
                                <span class="country-tag"><span class="fi fi-cn"></span> China</span>
                                <span class="country-tag"><span class="fi fi-kr"></span> Korea</span>
                                <span class="country-tag"><span class="fi fi-vn"></span> Vietnam</span>
                            </div>
                            <a href="{{ route('komoditas.detail', ['id' => 2]) }}" class="btn-card">
                                <span>Lihat Detail</span>
                                <svg class="btn-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- CARD 3 -->
                    <div class="commodity-card" data-category="Kerajinan" data-title="Furnitur Kayu Jati">
                        <div class="commodity-img-box">
                            <span class="badge-category">Kerajinan</span>
                            <div class="favorite">
                                <i class="far fa-heart"></i>
                            </div>
                            <img src="https://images.unsplash.com/photo-1592078615290-033ee584e267?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Kerajinan Kayu Jati">
                        </div>
                        <div class="commodity-info">
                            <h3 class="commodity-title">Furnitur Kayu Jati</h3>
                            <div class="destination-label">Tujuan Ekspor Utama</div>
                            <div class="commodity-destination">
                                <span class="country-tag"><span class="fi fi-nl"></span> Belanda</span>
                                <span class="country-tag"><span class="fi fi-ae"></span> UEA</span>
                                <span class="country-tag"><span class="fi fi-au"></span> Australia</span>
                            </div>
                            <a href="{{ route('komoditas.detail', ['id' => 3]) }}" class="btn-card">
                                <span>Lihat Detail</span>
                                <svg class="btn-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- CARD 4 -->
                    <div class="commodity-card" data-category="Pangan" data-title="Sarang Burung Walet">
                        <div class="commodity-img-box">
                            <span class="badge-category">Pangan</span>
                            <div class="favorite">
                                <i class="far fa-heart"></i>
                            </div>
                            <img src="https://images.unsplash.com/photo-1582284540020-8acbe03f4924?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Sarang Burung Walet">
                        </div>
                        <div class="commodity-info">
                            <h3 class="commodity-title">Sarang Burung Walet</h3>
                            <div class="destination-label">Tujuan Ekspor Utama</div>
                            <div class="commodity-destination">
                                <span class="country-tag"><span class="fi fi-hk"></span> Hong Kong</span>
                                <span class="country-tag"><span class="fi fi-sg"></span> Singapura</span>
                                <span class="country-tag"><span class="fi fi-my"></span> Malaysia</span>
                            </div>
                            <a href="{{ route('komoditas.detail', ['id' => 4]) }}" class="btn-card">
                                <span>Lihat Detail</span>
                                <svg class="btn-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <!-- SCRIPT INTERSECTION OBSERVER & FILTER INTERAKTIF -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ==========================================
            // 1. ANIMASI ON SCROLL
            // ==========================================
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

            // ==========================================
            // 2. TOGGLE FAVORITE
            // ==========================================
            const favoriteBtns = document.querySelectorAll('.favorite');
            favoriteBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    this.classList.toggle('active');
                    const icon = this.querySelector('i');
                    if (this.classList.contains('active')) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                    }
                });
            });

            // ==========================================
            // 3. FITUR PENCARIAN & FILTER KATEGORI (Real-time)
            // ==========================================
            const searchInput = document.getElementById('searchInput');
            const searchForm = document.getElementById('searchForm');
            const statsGrid = document.getElementById('statsGrid');
            const categoryBtns = document.querySelectorAll('.category-btn');
            const cards = document.querySelectorAll('.commodity-card');
            
            let currentCategory = 'all';

            // Mencegah form melakukan submit ulang halaman
            searchForm.addEventListener('submit', function (e) {
                e.preventDefault();
                applyFilters();
            });

            // Deteksi pengetikan (live search)
            searchInput.addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();

                // 1. Sembunyikan/Tampilkan stats-grid berdasarkan input
                if (query.length > 0) {
                    statsGrid.style.display = 'none';
                    statsGrid.style.marginTop = '0px'; 
                } else {
                    statsGrid.style.display = 'grid'; 
                }

                // 2. Cek kecocokan teks pencarian (query) dengan nama kategori jika minimal 3 huruf
                let matchedCategory = 'all'; // Default ke 'all' (Semua)
                
                if (query.length >= 3) {
                    categoryBtns.forEach(btn => {
                        const catName = btn.getAttribute('data-category').toLowerCase();
                        // Jika input user adalah bagian dari nama kategori (misal "kel" ada di "kelautan")
                        if (catName !== 'all' && catName.includes(query)) {
                            matchedCategory = btn.getAttribute('data-category');
                        }
                    });
                }

                // 3. Update styling tombol kategori (Nge-bold yang aktif)
                categoryBtns.forEach(b => b.classList.remove('active'));
                const targetBtn = document.querySelector(`.category-btn[data-category="${matchedCategory}"]`);
                if (targetBtn) {
                    targetBtn.classList.add('active');
                }
                
                // 4. Update state kategori yang aktif saat ini
                currentCategory = matchedCategory;

                // 5. Jalankan filter untuk menyembunyikan/menampilkan card
                applyFilters();
            });

            // Filter Kategori saat tombol (button) diklik manual
            categoryBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    categoryBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    currentCategory = this.getAttribute('data-category');
                    
                    // Kosongkan kotak pencarian jika tombol diklik manual
                    searchInput.value = '';
                    statsGrid.style.display = 'grid';
                    
                    applyFilters();
                });
            });

            // Fungsi utama untuk memfilter card berdasarkan Kategori DAN Pencarian
            function applyFilters() {
                const query = searchInput.value.toLowerCase().trim();

                cards.forEach(card => {
                    const cardCategory = card.getAttribute('data-category');
                    // Mengambil teks dari seluruh isi card agar bisa mencari berdasarkan nama, negara tujuan, dll
                    const textContent = card.innerText.toLowerCase(); 

                    const matchesCategory = (currentCategory === 'all' || cardCategory === currentCategory);
                    const matchesSearch = (query === '' || textContent.includes(query));

                    // Tampilkan hanya jika cocok dengan kategori terpilih dan kata kunci pencarian
                    if (matchesCategory && matchesSearch) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }

            // Jalankan filter saat halaman pertama kali dimuat (jika ada input tersisa)
            if (searchInput.value.trim().length >= 3) {
                statsGrid.style.display = 'none';
                
                let matched = 'all';
                categoryBtns.forEach(btn => {
                    const cat = btn.getAttribute('data-category').toLowerCase();
                    if (cat !== 'all' && cat.includes(searchInput.value.toLowerCase().trim())) {
                        matched = btn.getAttribute('data-category');
                    }
                });
                categoryBtns.forEach(b => b.classList.remove('active'));
                document.querySelector(`.category-btn[data-category="${matched}"]`).classList.add('active');
                currentCategory = matched;

                applyFilters();
            }
            
            // ==========================================
            // 4. SORTING A-Z / Z-A
            // ==========================================
            const sortSelect = document.getElementById('sortSelect');
            const grid = document.getElementById('commodityGrid');

            sortSelect.addEventListener('change', function () {
                const val = this.value;
                const cardsArray = Array.from(cards);

                if (val === 'az') {
                    cardsArray.sort((a, b) => a.getAttribute('data-title').localeCompare(b.getAttribute('data-title')));
                } else if (val === 'za') {
                    cardsArray.sort((a, b) => b.getAttribute('data-title').localeCompare(a.getAttribute('data-title')));
                }

                cardsArray.forEach(card => grid.appendChild(card));
            });
        });
    </script>
@endpush