@extends('layouts.master')

@section('title', 'Cek HS Code - Jatim Melesat')

@push('styles')
<!-- 🟢 GOOGLE FONTS -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

    .hero-animate {
        opacity: 0;
        animation: heroCinematic 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.25s; }
    .delay-3 { animation-delay: 0.4s; }
    .delay-4 { animation-delay: 0.55s; }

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
        padding: 95px 0 135px;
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

    /* HERO CENTER VERTIKAL (HANYA SAAT BELUM SEARCH)
       main jadi flex column (scoped halaman ini saja), hero flex:1 mengisi
       sisa tinggi main — tanpa hardcode ukuran navbar/viewport. */
    main {
        display: flex;
        flex-direction: column;
    }

    .hero-centered {
        flex: 1;
        padding: 64px 20px;
    }

    /* Fallback seamless: saat initial state, area main yang tersisa (kalau ada
       gap kecil di bawah hero) ikut navy — class .hero-centered hanya ada di
       halaman ini & hanya saat search kosong, jadi tidak mempengaruhi yang lain */
    main:has(.hero-centered) {
        background: #0f172a;
    }

    @media (max-width: 768px) {
        .hero-centered { padding: 48px 20px; }
    }

    .hero-centered .hero-main {
        margin-top: 0;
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
        max-width: 620px;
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

    /* === WRAPPER & SECTION CARD === */
    .wrapper {
        margin-top: -70px;
        position: relative;
        z-index: 10;
        padding-bottom: 60px;
    }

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

    /* === KOSONG / AJAKAN SEARCH === */
    .hs-empty-state {
        padding: 56px 24px;
        text-align: center;
        color: #64748b;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        background: #f8fafc;
    }

    .hs-empty-state .hs-empty-icon {
        font-size: 34px;
        color: #94a3b8;
        margin-bottom: 14px;
    }

    .hs-empty-state p {
        margin: 0 0 6px 0;
        font-size: 15px;
        font-weight: 700;
        color: #334155;
    }

    .hs-empty-state span {
        font-size: 13.5px;
        color: #64748b;
    }

    /* === TABEL HASIL === */
    .hs-table-wrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
    }

    .hs-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 760px;
    }

    .hs-table thead th {
        background: #f1f5f9;
        color: #334155;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        text-align: left;
        padding: 12px 16px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .hs-table tbody td {
        padding: 12px 16px;
        font-size: 13.5px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: top;
        line-height: 1.5;
    }

    .hs-table tbody tr.hs-row:not(.no-hover):hover {
        background: #f8fafc;
    }

    .hs-table tbody tr.hs-row:last-of-type td {
        border-bottom: none;
    }

    .hs-code-cell {
        font-weight: 800;
        color: #0284c7;
        font-family: monospace;
        font-size: 13px;
        white-space: nowrap;
    }

    .hs-desc-null {
        color: #94a3b8;
        font-style: italic;
        font-size: 12.5px;
    }

    /* === TOMBOL DETAIL === */
    .hs-detail-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 9px;
        background: #f8fafc;
        color: #0284c7;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.3s ease;
    }

    .hs-detail-btn:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }

    .hs-detail-btn .hs-chevron {
        transition: transform 0.3s ease;
    }

    .hs-detail-btn.expanded .hs-chevron {
        transform: rotate(180deg);
    }

    /* === ROW EXPAND DETAIL === */
    .hs-detail-row td {
        padding: 0 !important;
        background: #f8fafc;
    }

    .hs-detail-content {
        display: none;
        padding: 24px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .hs-detail-content.open {
        display: block;
    }

    .hs-detail-inner {
        max-width: 980px;
        margin: 0 auto;
    }

    .hs-loading, .hs-error {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 600;
        color: #64748b;
        padding: 14px 0;
    }

    .hs-error {
        color: #dc2626;
    }

    .hs-spinner {
        width: 16px;
        height: 16px;
        border: 2px solid #cbd5e1;
        border-top-color: #0284c7;
        border-radius: 50%;
        animation: hsSpin 0.7s linear infinite;
        flex-shrink: 0;
    }

    @keyframes hsSpin {
        to { transform: rotate(360deg); }
    }

    /* === DETAIL INFO BOX === */
    .hs-meta-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 18px;
        margin-bottom: 16px;
    }

    .hs-meta-box .hs-meta-label {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #64748b;
        margin-bottom: 4px;
    }

    .hs-meta-box .hs-meta-value {
        font-size: 13.5px;
        font-weight: 600;
        color: #1e293b;
        line-height: 1.5;
    }

    .hs-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 16px;
    }

    .hs-crumb {
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 12px;
        max-width: 420px;
    }

    .hs-crumb b {
        color: #0284c7;
        font-family: monospace;
        font-size: 12px;
    }

    .hs-crumb-arrow {
        color: #94a3b8;
        font-size: 12px;
    }

    .hs-raw-box {
        background: #0f172a;
        border-radius: 12px;
        padding: 16px 18px;
        margin-bottom: 12px;
    }

    .hs-raw-box .hs-raw-label {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #94a3b8;
        margin-bottom: 8px;
    }

    .hs-raw-box pre {
        margin: 0;
        font-size: 13px;
        line-height: 1.6;
        color: #e2e8f0;
        font-family: 'Plus Jakarta Sans', sans-serif;
        white-space: pre-wrap;
        word-break: break-word;
    }

    /* === PAGINATION === */
    .hs-pagination-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 24px;
    }

    .hs-pagination-info {
        font-size: 12.5px;
        font-weight: 600;
        color: #64748b;
    }

    .hs-pagination {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .hs-page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .hs-page-link:hover {
        border-color: #0284c7;
        color: #0284c7;
    }

    .hs-page-link.active {
        background: #0284c7;
        border-color: #0284c7;
        color: #ffffff;
        cursor: default;
    }

    .hs-page-link.disabled {
        opacity: 0.4;
        pointer-events: none;
    }

    .hs-perpage-form {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .hs-perpage-label {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        letter-spacing: 0.3px;
    }

    .hs-perpage-select {
        appearance: none;
        -webkit-appearance: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 9px 30px 9px 12px;
        outline: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
        color: #334155;
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        transition: border-color .3s ease, background-color .3s ease;
    }

    .hs-perpage-select:hover {
        border-color: #94a3b8;
        background-color: #ffffff;
    }
</style>
@endpush

@section('content')
    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section {{ $search === '' ? 'hero-centered' : '' }}">
        <div class="container">
            <div class="hero-main">
                <div class="badge-new hero-animate delay-1">
                    Layanan Tarif Bea Masuk
                </div>

                <div class="hero-animate delay-2">
                    <h1 class="text-gradient-hero">CEK HS CODE</h1>
                </div>

                <p class="hero-animate delay-3">
                    Temukan kode HS Code (BTKI) dan uraian barang dari Buku Tarif Kepabeanan Indonesia secara cepat dan mudah.
                </p>

                <!-- Search Form -->
                <form action="{{ route('hscode.index') }}" method="GET" class="search-box hero-animate delay-4">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" autocomplete="off" value="{{ $search }}" placeholder="Cari kode HS (contoh: 1602) atau uraian barang (contoh: alas kaki)...">
                    <button type="submit" class="search-btn">Cari</button>
                </form>
            </div>
        </div>
    </section>

    <!-- ===== WRAPPER KONTEN UTAMA ===== -->
    <div class="container wrapper">

        @if ($search !== '')
            <div class="scroll-animate" style="margin-bottom:48px;">
                <div class="section-block-card">
                    <div class="section-header">
                        <h2>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            <span class="text-gradient-section">Hasil Pencarian "{{ $search }}"</span>
                        </h2>
                        @if ($results->total() > 0)
                            <span style="font-size:13px;color:#64748b;font-weight:600;">{{ $results->total() }} hasil ditemukan</span>
                        @endif
                    </div>

                    @if ($results->total() === 0)
                        <div class="hs-empty-state">
                            <div class="hs-empty-icon">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <p>Tidak ditemukan hasil untuk kata kunci "{{ $search }}"</p>
                            <span>Coba gunakan kata kunci lain atau periksa ejaan kode HS Anda.</span>
                        </div>
                    @else
                        @php
                            $pager = $results->appends(['search' => $search, 'per_page' => $perPage]);
                        @endphp

                        <div class="hs-table-wrap">
                            <table class="hs-table">
                                <thead>
                                    <tr>
                                        <th style="width:130px;">HS Code</th>
                                        <th>Uraian Barang (Bahasa Indonesia)</th>
                                        <th>Uraian Barang (English)</th>
                                        <th style="width:110px;text-align:right;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($results as $row)
                                        <tr class="hs-row" id="hs-row-{{ $row->id }}">
                                            <td class="hs-code-cell">{{ $row->hs_code }}</td>
                                            <td>{{ $row->uraian_barang }}</td>
                                            <td>
                                                @if ($row->description_of_goods)
                                                    {{ $row->description_of_goods }}
                                                @else
                                                    <span class="hs-desc-null">Tidak tersedia</span>
                                                @endif
                                            </td>
                                            <td style="text-align:right;">
                                                <button type="button" class="hs-detail-btn" data-id="{{ $row->id }}">
                                                    <span>Detail</span>
                                                    <svg class="hs-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr class="hs-detail-row" id="hs-detail-row-{{ $row->id }}">
                                            <td colspan="4">
                                                <div class="hs-detail-content" id="hs-detail-content-{{ $row->id }}">
                                                    <div class="hs-detail-inner"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- PAGINATION -->
                        @if ($results->lastPage() > 1 || $results->total() > 0)
                            <div class="hs-pagination-bar">
                                <div class="hs-pagination-info">
                                    Menampilkan {{ $results->firstItem() }} - {{ $results->lastItem() }} dari {{ $results->total() }} hasil
                                </div>
                                <div class="hs-pagination">
                                    @if ($results->onFirstPage())
                                        <span class="hs-page-link disabled">&#171;</span>
                                    @else
                                        <a class="hs-page-link" href="{{ $pager->url(1) }}">&#171;</a>
                                    @endif

                                    @if ($results->currentPage() > 1)
                                        <a class="hs-page-link" href="{{ $pager->url($results->currentPage() - 1) }}">&#8249;</a>
                                    @else
                                        <span class="hs-page-link disabled">&#8249;</span>
                                    @endif

                                    @php
                                        $current = $results->currentPage();
                                        $last = $results->lastPage();
                                        $start = max(1, $current - 2);
                                        $end = min($last, $current + 2);
                                    @endphp

                                    @for ($page = $start; $page <= $end; $page++)
                                        @if ($page === $current)
                                            <span class="hs-page-link active">{{ $page }}</span>
                                        @else
                                            <a class="hs-page-link" href="{{ $pager->url($page) }}">{{ $page }}</a>
                                        @endif
                                    @endfor

                                    @if ($results->currentPage() < $last)
                                        <a class="hs-page-link" href="{{ $pager->url($results->currentPage() + 1) }}">&#8250;</a>
                                    @else
                                        <span class="hs-page-link disabled">&#8250;</span>
                                    @endif

                                    @if ($results->currentPage() === $last)
                                        <span class="hs-page-link disabled">&#187;</span>
                                    @else
                                        <a class="hs-page-link" href="{{ $pager->url($last) }}">&#187;</a>
                                    @endif
                                </div>

                                <form action="{{ route('hscode.index') }}" method="GET" class="hs-perpage-form">
                                    <input type="hidden" name="search" value="{{ $search }}">
                                    <span class="hs-perpage-label">Tampilkan</span>
                                    <select name="per_page" class="hs-perpage-select" onchange="this.form.submit()">
                                        @foreach ([10, 20, 50, 100] as $option)
                                            <option value="{{ $option }}" {{ $perPage === $option ? 'selected' : '' }}>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        @endif

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ==========================================
            // 1. ANIMASI ON SCROLL
            // ==========================================
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.scroll-animate').forEach(el => observer.observe(el));

            // ==========================================
            // 2. EXPAND DETAIL HS CODE (FETCH JSON)
            // ==========================================
            const detailUrlTemplate = "{{ route('hscode.detail', ['id' => '__ID__']) }}";

            function el(tag, text) {
                const node = document.createElement(tag);
                if (text !== undefined && text !== null) {
                    node.textContent = String(text);
                }
                return node;
            }

            function renderDetail(data) {
                const box = document.createElement('div');

                const metaBox = document.createElement('div');
                metaBox.className = 'hs-meta-box';

                const rowCode = el('div', data.row.hs_code);
                rowCode.style.cssText = 'font-size:15px;font-weight:800;color:#0284c7;font-family:monospace;margin-bottom:6px;';
                metaBox.appendChild(rowCode);

                if (data.source && data.source.section) {
                    const sectionLabel = el('div', 'Section / Bab');
                    sectionLabel.className = 'hs-meta-label';
                    metaBox.appendChild(sectionLabel);

                    const sectionValue = el('div', data.source.section);
                    sectionValue.className = 'hs-meta-value';
                    metaBox.appendChild(sectionValue);

                    if (data.source.chapter_title) {
                        const chapterValue = el('div', 'Bab ' + data.source.chapter_number + ' - ' + data.source.chapter_title);
                        chapterValue.style.cssText = 'font-size:12.5px;font-weight:600;color:#64748b;margin-top:6px;';
                        metaBox.appendChild(chapterValue);
                    }
                }

                box.appendChild(metaBox);

                // Breadcrumb heading
                const crumbBox = document.createElement('div');
                crumbBox.className = 'hs-breadcrumb';

                const crumbLabel = el('span', 'Posisi dalam struktur BTKI:');
                crumbLabel.style.cssText = 'font-size:10.5px;font-weight:800;text-transform:uppercase;letter-spacing:0.8px;color:#64748b;margin-right:2px;';
                crumbBox.appendChild(crumbLabel);

                if (!data.breadcrumb || data.breadcrumb.length === 0) {
                    const noCrumb = el('span', 'Baris ini adalah heading utama bab tersebut.');
                    noCrumb.style.cssText = 'font-size:12.5px;color:#94a3b8;font-weight:600;';
                    crumbBox.appendChild(noCrumb);
                } else {
                    data.breadcrumb.forEach((crumb, index) => {
                        if (index > 0) {
                            const arrow = el('span', '›');
                            arrow.className = 'hs-crumb-arrow';
                            crumbBox.appendChild(arrow);
                        }
                        const crumbEl = document.createElement('span');
                        crumbEl.className = 'hs-crumb';
                        const codeBold = document.createElement('b');
                        codeBold.textContent = crumb.hs_code + '  ';
                        crumbEl.appendChild(codeBold);
                        crumbEl.appendChild(document.createTextNode(crumb.uraian_barang || ''));
                        crumbBox.appendChild(crumbEl);
                    });
                }

                box.appendChild(crumbBox);

                // Raw uraian
                if (data.row.uraian_barang_raw) {
                    const rawId = document.createElement('div');
                    rawId.className = 'hs-raw-box';
                    const labelId = el('div', 'Uraian Barang (Bahasa Indonesia) - Asli');
                    labelId.className = 'hs-raw-label';
                    rawId.appendChild(labelId);
                    const preId = document.createElement('pre');
                    preId.textContent = data.row.uraian_barang_raw;
                    rawId.appendChild(preId);
                    box.appendChild(rawId);
                }

                if (data.row.description_of_goods_raw) {
                    const rawEn = document.createElement('div');
                    rawEn.className = 'hs-raw-box';
                    const labelEn = el('div', 'Description of Goods (English) - Asli');
                    labelEn.className = 'hs-raw-label';
                    rawEn.appendChild(labelEn);
                    const preEn = document.createElement('pre');
                    preEn.textContent = data.row.description_of_goods_raw;
                    rawEn.appendChild(preEn);
                    box.appendChild(rawEn);
                }

                return box;
            }

            document.querySelectorAll('.hs-detail-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const content = document.getElementById('hs-detail-content-' + id);
                    const inner = content.querySelector('.hs-detail-inner');

                    if (content.classList.contains('open')) {
                        content.classList.remove('open');
                        this.classList.remove('expanded');
                        return;
                    }

                    if (inner.dataset.loaded === '1') {
                        content.classList.add('open');
                        this.classList.add('expanded');
                        return;
                    }

                    content.classList.add('open');
                    this.classList.add('expanded');

                    inner.innerHTML = '';
                    const loading = document.createElement('div');
                    loading.className = 'hs-loading';
                    const spinner = document.createElement('span');
                    spinner.className = 'hs-spinner';
                    loading.appendChild(spinner);
                    loading.appendChild(document.createTextNode('Memuat detail HS Code...'));
                    inner.appendChild(loading);

                    fetch(detailUrlTemplate.replace('__ID__', id))
                        .then(function(response) {
                            if (!response.ok) {
                                throw new Error('HTTP ' + response.status);
                            }
                            return response.json();
                        })
                        .then(function(data) {
                            inner.innerHTML = '';
                            inner.appendChild(renderDetail(data));
                            inner.dataset.loaded = '1';
                        })
                        .catch(function() {
                            inner.innerHTML = '';
                            const error = document.createElement('div');
                            error.className = 'hs-error';
                            const icon = document.createElement('i');
                            icon.className = 'fas fa-exclamation-triangle';
                            error.appendChild(icon);
                            error.appendChild(document.createTextNode('Gagal memuat detail. Periksa koneksi Anda dan coba lagi.'));
                            inner.appendChild(error);
                        });
                });
            });
        });
    </script>
@endpush
