@extends('layouts.master')

@section('title', 'Detail Komoditas - ' . $data['title'])

@push('styles')
<!-- 🟢 GOOGLE FONTS -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<!-- Flag Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.0.0/css/flag-icons.min.css"/>

<style>
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f8fafc;
        color: #0f172a;
        overflow-x: hidden;
    }

    /* === DETAIL WRAPPER === */
    .detail-wrapper {
        margin-top: 160px; /* Mengubah dari -80px menjadi positif agar ada jarak dari navbar */
        position: relative;
        z-index: 10;
        padding-bottom: 80px;
    }

    .detail-card {
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.1);
        overflow: hidden;
        border: 1px solid #e2e8f0;
        display: grid;
        grid-template-columns: 1fr 1.2fr;
    }

    @media (max-width: 992px) {
        .detail-card {
            grid-template-columns: 1fr;
        }
    }

    /* === BAGIAN GAMBAR & OVERLAY === */
    .detail-image-box {
        position: relative;
        height: 100%;
        min-height: 400px;
        background: #0f172a;
    }

    .detail-image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Container untuk Tombol Back dan Badge Kategori */
    .image-top-actions {
        position: absolute;
        top: 40px; /* DITAMBAH DARI 24px MENJADI 40px AGAR LEBIH KE BAWAH */
        left: 32px; /* Disesuaikan sedikit agar seimbang */
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 20;
    }

    /* Style Baru untuk Tombol Back di Atas Gambar */
    .btn-back-img {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(4px);
        color: #0f172a;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }

    .btn-back-img:hover {
        background: #ffffff;
        color: #0284c7;
        transform: translateX(-4px);
    }

    .badge-category {
        background: linear-gradient(90deg, #0284c7 0%, #38bdf8 100%);
        color: #ffffff;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.4);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* === BAGIAN KONTEN / INFO === */
    .detail-info {
        padding: 40px;
    }

    .detail-title {
        font-size: 2.2rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 16px;
        line-height: 1.2;
        letter-spacing: -0.5px;
    }

    .detail-desc {
        font-size: 1rem;
        color: #475569;
        line-height: 1.7;
        margin-bottom: 30px;
    }

    /* === STATS / SPECS === */
    .specs-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
        padding: 24px;
        background: #f8fafc;
        border-radius: 16px;
        border: 1px solid #f1f5f9;
    }

    .spec-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .spec-label {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .spec-value {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
    }

    /* === NEGARA TUJUAN === */
    .destinations h4 {
        font-size: 14px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
    }

    .dest-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 30px;
    }

    .country-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #334155;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    }

    /* === SYARAT & DOKUMEN EKSPOR === */
    .requirements-section {
        margin-bottom: 40px;
    }

    .requirements-section h4 {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .req-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .req-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 14px;
        color: #475569;
        line-height: 1.5;
        background: #f8fafc;
        padding: 14px 18px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .req-icon {
        color: #10b981; 
        flex-shrink: 0;
        margin-top: 2px;
    }

    /* === BUTTON ACTION === */
    .action-btn {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #fff;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px -5px rgba(2, 132, 199, 0.4);
    }

    .action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 25px -5px rgba(2, 132, 199, 0.5);
    }
</style>
@endpush

@section('content')
    <!-- === DETAIL KONTEN === -->
    <div class="container detail-wrapper">
        <div class="detail-card">
            
            <!-- Gambar Kiri -->
            <div class="detail-image-box">
                <!-- Grouping Tombol Back & Kategori (Posisi sudah diturunkan) -->
                <div class="image-top-actions">
                    <a href="{{ route('komoditas.index') }}" class="btn-back-img">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 12H5M12 19l-7-7 7-7"/>
                        </svg>
                        Kembali
                    </a>
                    <span class="badge-category">{{ $data['category'] }}</span>
                </div>

                <img src="{{ $data['image'] }}" alt="{{ $data['title'] }}">
            </div>

            <!-- Informasi Kanan -->
            <div class="detail-info">
                <h1 class="detail-title">{{ $data['title'] }}</h1>
                <p class="detail-desc">{{ $data['description'] }}</p>

                <!-- Box Spesifikasi -->
                <div class="specs-grid">
                    <div class="spec-item">
                        <span class="spec-label">HS Code</span>
                        <span class="spec-value">{{ $data['hs_code'] }}</span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Estimasi Ekspor</span>
                        <span class="spec-value">{{ $data['volume'] }}</span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Ketersediaan</span>
                        <span class="spec-value" style="color: #16a34a;">Tersedia (Ready Stock)</span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Sertifikasi</span>
                        <span class="spec-value">ISO, Halal, Phytosanitary</span>
                    </div>
                </div>

                <!-- Negara Tujuan -->
                <div class="destinations">
                    <h4>Telah Diekspor Ke:</h4>
                    <div class="dest-tags">
                        @foreach($data['destinations'] as $dest)
                            <span class="country-tag">
                                <span class="fi fi-{{ $dest['code'] }}"></span> {{ $dest['country'] }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <!-- Syarat & Dokumen Ekspor -->
                <div class="requirements-section">
                    <h4>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                            <polyline points="10 9 9 9 8 9"/>
                        </svg>
                        Syarat & Dokumen Ekspor
                    </h4>
                    <ul class="req-list">
                        @foreach($data['requirements'] as $req)
                            <li class="req-item">
                                <svg class="req-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                                <span>{{ $req }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Call to Action -->
                <a href="#" class="action-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                    </svg>
                    Hubungi Eksportir
                </a>
            </div>

        </div>
    </div>
@endsection