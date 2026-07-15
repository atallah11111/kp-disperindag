@extends('layouts.master')

@section('title', 'Komoditas Ekspor - Jatim Melesat')

@push('styles')
    <style>
        /* === ANIMASI MUNCUL === */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-up {
            animation: fadeUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            opacity: 0;
        }

        /* Delay untuk masing-masing card */
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
        .delay-400 { animation-delay: 400ms; }

        /* === HEADER PAGE STYLES === */
        .page-header {
            position: relative;
            padding: 140px 20px 80px;
            text-align: center;
            background: #0f172a;
            overflow: hidden;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }

        /* Efek cahaya berpendar (Orb Glow) di belakang judul */
        .page-header::before {
            content: '';
            position: absolute;
            top: -40%;
            left: 50%;
            transform: translateX(-50%);
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(251, 191, 36, 0.08) 0%, rgba(15, 23, 42, 0) 70%);
            z-index: 0;
            pointer-events: none;
        }

        .page-header-content {
            position: relative;
            z-index: 1;
        }

        .page-title {
            font-size: 3rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 16px;
            letter-spacing: -1px;
        }

        .page-subtitle {
            color: #94a3b8;
            font-size: 1.05rem;
            max-width: 550px;
            margin: 0 auto;
            line-height: 1.7;
        }

        .text-gradient {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* === COMMODITY GRID & CARDS === */
        .commodity-section {
            padding: 80px 20px 120px; 
            max-width: 1200px;
            margin: 0 auto;
        }

        .commodity-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 32px; /* Jarak antar card dilebarkan agar lega */
        }

        .commodity-card {
            background: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            display: flex;
            flex-direction: column;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Garis tipis emas di atas card */
        .commodity-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(251, 191, 36, 0.5), transparent);
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 10;
        }

        .commodity-card:hover {
            transform: translateY(-10px);
            border-color: rgba(251, 191, 36, 0.2);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.7), 0 0 30px rgba(251, 191, 36, 0.05);
            background: #233044;
        }

        .commodity-card:hover::before {
            opacity: 1;
        }

        .commodity-img-box {
            position: relative;
            height: 240px;
            width: 100%;
            overflow: hidden;
        }

        /* Gambar memudar menyatu dengan background (Gradient Mask) */
        .commodity-img-box::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 60%;
            background: linear-gradient(to top, #1e293b, transparent);
            transition: background 0.4s ease;
        }

        .commodity-card:hover .commodity-img-box::after {
            background: linear-gradient(to top, #233044, transparent);
        }

        .commodity-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .commodity-card:hover .commodity-img-box img {
            transform: scale(1.08); 
        }

        /* Badge Kategori Elegan */
        .badge-category {
            position: absolute;
            top: 16px;
            left: 16px;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: #ffffff;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            z-index: 2;
            text-transform: uppercase;
        }

        /* Info Card ditarik ke atas agar menyatu dengan gradien gambar */
        .commodity-info {
            padding: 0 24px 24px;
            display: flex;
            flex-direction: column;
            flex: 1;
            position: relative;
            z-index: 5;
            margin-top: -30px; 
        }

        .commodity-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #f8fafc;
            margin-bottom: 16px;
            line-height: 1.4;
            letter-spacing: -0.3px;
        }

        /* Bagian Negara Tujuan */
        .destination-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .commodity-destination {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 30px;
        }

        .country-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.03);
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }

        .commodity-card:hover .country-tag {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        /* Tombol Modern (Ghost Button) */
        .btn-card {
            margin-top: auto; 
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            padding: 14px 20px;
            border-radius: 12px;
            background: transparent;
            color: #fbbf24;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: none;
            border: 1px solid rgba(251, 191, 36, 0.3);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-card:hover {
            background: #fbbf24;
            color: #0f172a;
            border-color: #fbbf24;
        }

        /* Animasi panah pada tombol */
        .btn-icon {
            transition: transform 0.4s ease;
        }

        .btn-card:hover .btn-icon {
            transform: translateX(6px);
        }
    </style>
@endpush

@section('content')
    <!-- ===== HEADER HALAMAN ===== -->
    <div class="page-header">
        <div class="page-header-content animate-fade-up delay-100">
            <h1 class="page-title">Komoditas <span class="text-gradient">Unggulan</span></h1>
            <p class="page-subtitle">Jelajahi berbagai produk unggulan ekspor dari Provinsi Jawa Timur yang telah menembus pasar global dengan kualitas premium.</p>
        </div>
    </div>

    <!-- ===== GRID KOMODITAS ===== -->
    <div class="commodity-section">
        <div class="commodity-grid">
            
            <!-- CARD 1 -->
            <div class="commodity-card animate-fade-up delay-100">
                <div class="commodity-img-box">
                    <span class="badge-category">Pertanian</span>
                    <!-- Ganti src dengan gambar aslimu -->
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
                        <svg class="btn-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <!-- CARD 2 -->
            <div class="commodity-card animate-fade-up delay-200">
                <div class="commodity-img-box">
                    <span class="badge-category">Kelautan</span>
                    <img src="https://images.unsplash.com/photo-1615141982883-c7ad0e69fd62?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Udang Vaname Beku">
                </div>
                <div class="commodity-info">
                    <h3 class="commodity-title">Udang Vaname (Frozen Shrimp)</h3>
                    
                    <div class="destination-label">Tujuan Ekspor Utama</div>
                    <div class="commodity-destination">
                        <span class="country-tag"><span class="fi fi-cn"></span> China</span>
                        <span class="country-tag"><span class="fi fi-kr"></span> Korea</span>
                        <span class="country-tag"><span class="fi fi-vn"></span> Vietnam</span>
                    </div>
                    
                    <a href="{{ route('komoditas.detail', ['id' => 2]) }}" class="btn-card">
                        <span>Lihat Detail</span>
                        <svg class="btn-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="commodity-card animate-fade-up delay-300">
                <div class="commodity-img-box">
                    <span class="badge-category">Kerajinan</span>
                   <img src="https://images.unsplash.com/photo-1592078615290-033ee584e267?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Kerajinan Kayu Jati">
                </div>
                <div class="commodity-info">
                    <h3 class="commodity-title">Furnitur & Kerajinan Kayu Jati</h3>
                    
                    <div class="destination-label">Tujuan Ekspor Utama</div>
                    <div class="commodity-destination">
                        <span class="country-tag"><span class="fi fi-nl"></span> Belanda</span>
                        <span class="country-tag"><span class="fi fi-ae"></span> UEA</span>
                        <span class="country-tag"><span class="fi fi-au"></span> Australia</span>
                    </div>
                    
                    <a href="{{ route('komoditas.detail', ['id' => 3]) }}" class="btn-card">
                        <span>Lihat Detail</span>
                        <svg class="btn-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <!-- CARD 4 -->
            <div class="commodity-card animate-fade-up delay-400">
                <div class="commodity-img-box">
                    <span class="badge-category">Pangan</span>
                    <img src="https://images.unsplash.com/photo-1582284540020-8acbe03f4924?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Sarang Burung Walet">
                </div>
                <div class="commodity-info">
                    <h3 class="commodity-title">Sarang Burung Walet Premium</h3>
                    
                    <div class="destination-label">Tujuan Ekspor Utama</div>
                    <div class="commodity-destination">
                        <span class="country-tag"><span class="fi fi-hk"></span> Hong Kong</span>
                        <span class="country-tag"><span class="fi fi-sg"></span> Singapura</span>
                        <span class="country-tag"><span class="fi fi-my"></span> Malaysia</span>
                    </div>
                    
                    <a href="{{ route('komoditas.detail', ['id' => 4]) }}" class="btn-card">
                        <span>Lihat Detail</span>
                        <svg class="btn-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection