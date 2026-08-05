@extends('layouts.master')



@section('title', 'Komoditas Ekspor - Jatim Melesat')



@push('styles')

<style>

    /* =========================

       ANIMATION & BASE

    ========================= */

    body {

        background: #f6f8fc;

    }



    @keyframes fadeUp {

        from { opacity: 0; transform: translateY(30px); }

        to { opacity: 1; transform: translateY(0); }

    }



    @keyframes floating {

        0% { transform: translateY(0px); }

        50% { transform: translateY(-10px); }

        100% { transform: translateY(0px); }

    }



    .animate-fade-up {

        animation: fadeUp .8s ease forwards;

        opacity: 0;

    }



    .delay-1 { animation-delay: .1s; }

    .delay-2 { animation-delay: .2s; }

    .delay-3 { animation-delay: .3s; }

    .delay-4 { animation-delay: .4s; }

    .delay-5 { animation-delay: .5s; }



    /* =========================

       HERO SECTION

    ========================= */

    .hero-export {

        position: relative;

        overflow: hidden;

        padding-top: 140px;

        padding-bottom: 50px;

        background: linear-gradient(rgba(5, 16, 39, .78), rgba(5, 16, 39, .82)), url('/images/world-export.jpg');

        background-size: cover;

        background-position: center;

    }



    .hero-export::before {

        content: "";

        position: absolute;

        inset: 0;

        background: radial-gradient(circle at left, rgba(255, 191, 36, .12), transparent 55%);

    }



    .hero-export::after {

        content: "";

        position: absolute;

        width: 650px;

        height: 650px;

        left: -200px;

        top: -250px;

        border-radius: 50%;

        background: radial-gradient(circle, rgba(255, 190, 11, .22), transparent 70%);

    }



    .hero-container {

        max-width: 1300px;

        margin: auto;

        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 60px;

        align-items: center;

        padding: 0 30px;

        position: relative;

        z-index: 2;

    }



    .hero-title {

        font-size: 66px;

        line-height: 1.05;

        color: white;

        font-weight: 800;

    }



    .hero-title span {

        color: #FDBA21;

    }



    .hero-desc {

        color: #d9e3ef;

        margin-top: 25px;

        font-size: 18px;

        line-height: 1.8;

        max-width: 520px;

    }



    /* HERO ILLUSTRATION */

    .hero-illustration {

        position: relative;

        width: 100%;

        height: 480px;

    }



    .world-map {

        position: absolute;

        inset: 0;

        background: url('/images/world-map.png') center/contain no-repeat;

        opacity: .25;

    }



    .ship {

        position: absolute;

        right: 40px;

        bottom: 0;

        width: 380px;

        height: 240px;

        background: url('/images/ship.png') center/contain no-repeat;

        animation: floating 5s infinite ease-in-out;

    }



    .port {

        position: absolute;

        right: 0;

        bottom: 0;

        width: 500px;

        height: 320px;

        background: url('/images/port.png') center/contain no-repeat;

    }



    /* =========================

       SEARCH

    ========================= */

    .search-box {

        margin-top: 40px;

        display: flex;

        align-items: center;

        overflow: hidden;

        border-radius: 18px;

        background: white;

        height: 60px;

        max-width: 560px;

        box-shadow: 0 15px 35px rgba(0, 0, 0, .18);

    }



    .search-box i {

        margin-left: 22px;

        color: #64748B;

    }



    .search-box input {

        flex: 1;

        border: none;

        outline: none;

        padding: 0 18px;

        font-size: 15px;

    }



    .search-btn {

        width: auto;

        height: 60px;

        border: none;

        cursor: pointer;

        background: #FDBA21;

        color: white;

        font-weight: 600;

        padding: 0 28px;

        transition: .3s;

    }



    .search-btn:hover {

        background: #f59e0b;

    }



    /* =========================

       STATISTIC CARD

    ========================= */

    .stats {

        max-width: 1300px;

        margin: auto;

        display: grid;

        grid-template-columns: repeat(3, 1fr); /* Diubah menjadi 3 kolom */

        gap: 20px;

        margin-top: -35px;

        position: relative;

        z-index: 10;

        padding: 0 30px;

    }



    .stat-card {

        background: rgba(255, 255, 255, .95);

        backdrop-filter: blur(18px);

        border-radius: 20px;

        padding: 22px;

        display: flex;

        align-items: center;

        gap: 18px;

        box-shadow: 0 20px 40px rgba(17, 24, 39, .08);

        transition: .35s;

    }



    .stat-card:hover {

        transform: translateY(-8px);

    }



    .icon-box {

        width: 58px;

        height: 58px;

        border-radius: 18px;

        display: flex;

        align-items: center;

        justify-content: center;

        color: white;

        font-size: 22px;

    }



    .blue { background: linear-gradient(135deg, #4f7cff, #2f61ff); }

    .orange { background: linear-gradient(135deg, #FDBA21, #f59e0b); }

    .cyan { background: linear-gradient(135deg, #48c6ef, #0078ff); }



    .stat-card h2 {

        font-size: 32px;

        margin-top: 4px;

        color: #0f172a;

    }



    .stat-card small { color: #64748b; font-weight: 600; }

    .stat-card p {

        color: #0f172a;

        font-weight: 700;

        font-size: 13px;

    }



    /* =========================

       COMMODITY SECTION & FILTER

    ========================= */

    .commodity-section {

        max-width: 1300px;

        margin: auto;

        padding: 55px 30px 80px;

    }



    .top-filter {

        display: flex;

        justify-content: space-between;

        align-items: center;

        margin-bottom: 35px;

        gap: 20px;

        flex-wrap: wrap;

    }



    .category-list {

        display: flex;

        align-items: center;

        gap: 12px;

        flex-wrap: wrap;

    }



    .category-btn {

        display: flex;

        align-items: center;

        gap: 8px;

        padding: 12px 24px;

        background: white;

        border-radius: 999px;

        border: 1px solid #E5E7EB;

        font-weight: 600;

        color: #64748B;

        cursor: pointer;

        transition: .3s;

    }



    .category-btn:hover, .category-btn.active {

        background: #1E3A8A;

        color: white;

    }



    .sort-box {

        display: flex;

        align-items: center;

        gap: 12px;

    }



    .sort-select {

        background: white;

        border: 1px solid #E5E7EB;

        border-radius: 12px;

        padding: 12px 18px;

        outline: none;

        cursor: pointer;

        font-weight: 600;

        color: #64748B;

    }



    /* =========================

       GRID & CARD (DARK THEME)

    ========================= */

    .commodity-grid {

        display: grid;

        grid-template-columns: repeat(3, 1fr);

        gap: 28px;

    }



    .commodity-card {

        background: #1e293b;

        border-radius: 24px;

        overflow: hidden;

        box-shadow: 0 15px 40px rgba(15, 23, 42, .25);

        transition: .35s;

        display: flex;

        flex-direction: column;

        height: 100%;

        border: 1px solid rgba(255, 255, 255, .06);

    }



    .commodity-card:hover {

        transform: translateY(-10px);

        border-color: rgba(251, 191, 36, .25);

        box-shadow: 0 25px 55px rgba(0, 0, 0, .4);

    }



    .commodity-img-box {

        position: relative;

        height: 240px;

        overflow: hidden;

    }



    .commodity-img-box img {

        width: 100%;

        height: 100%;

        object-fit: cover;

        transition: .45s;

    }



    .commodity-card:hover img {

        transform: scale(1.08);

    }



    .commodity-img-box::after {

        content: "";

        position: absolute;

        inset: 0;

        background: linear-gradient(transparent, rgba(0, 0, 0, .65));

    }



    .badge-category {

        position: absolute;

        left: 18px;

        top: 18px;

        z-index: 5;

        padding: 8px 16px;

        border-radius: 999px;

        color: white;

        background: rgba(30, 58, 138, 0.65);

        backdrop-filter: blur(6px);

        font-size: 12px;

        font-weight: 700;

        letter-spacing: .3px;

        text-transform: uppercase;

    }



    .favorite {

        position: absolute;

        top: 18px;

        right: 18px;

        width: 44px;

        height: 44px;

        background: white;

        border-radius: 50%;

        display: flex;

        align-items: center;

        justify-content: center;

        z-index: 6;

        cursor: pointer;

        transition: .3s;

        box-shadow: 0 8px 20px rgba(0, 0, 0, .15);

    }



    .favorite:hover {

        background: #EF4444;

        color: white;

        transform: scale(1.1);

    }



    .commodity-info {

        padding: 24px;

        display: flex;

        flex-direction: column;

        flex: 1;

    }



    .commodity-title {

        font-size: 24px;

        font-weight: 700;

        color: #F8FAFC;

        margin-bottom: 10px;

    }



    .commodity-desc {

        color: #94A3B8;

        line-height: 1.8;

        margin-bottom: 18px;

        font-size: 14px;

    }



    .destination-label {

        font-size: 12px;

        color: #64748B;

        text-transform: uppercase;

        letter-spacing: 1px;

        margin-bottom: 10px;

        font-weight: 700;

    }



    .commodity-destination {

        display: flex;

        flex-wrap: wrap;

        gap: 10px;

        margin-bottom: 25px;

    }



    .country-tag {

        display: inline-flex; /* Ditambahkan agar icon dan text sejajar */

        align-items: center;

        gap: 6px;

        background: rgba(255, 255, 255, .04);

        border: 1px solid rgba(255, 255, 255, .08);

        border-radius: 999px;

        padding: 8px 14px;

        font-size: 13px;

        color: #CBD5E1;

    }



    .btn-card {

        display: flex;

        justify-content: center;

        align-items: center;

        gap: 10px;

        background: transparent;

        color: #FDBA21;

        text-decoration: none;

        padding: 14px;

        border-radius: 14px;

        font-weight: 600;

        text-transform: uppercase;

        letter-spacing: .3px;

        border: 1px solid rgba(253, 186, 33, .35);

        transition: .3s;

        margin-top: auto;

    }



    .btn-card:hover {

        background: #FDBA21;

        color: #0f172a;

        border-color: #FDBA21;

    }



    /* =========================

       MEDIA QUERIES

    ========================= */

    @media (max-width: 1100px) {

        .hero-container {

            grid-template-columns: 1fr;

            text-align: center;

        }

        .hero-desc { margin: 25px auto auto; }

        .search-box { margin: 40px auto auto; }

        .stats {

            grid-template-columns: repeat(3, 1fr); /* Tetap 3 kolom untuk tablet (bisa disesuaikan ke 1/2 jika sempit) */

        }

        .commodity-grid {

            grid-template-columns: repeat(2, 1fr);

        }

    }



    @media (max-width: 768px) {

        .hero-title { font-size: 42px; }

        .stats, .commodity-grid {

            grid-template-columns: 1fr;

        }

        .top-filter {

            flex-direction: column;

            align-items: flex-start;

        }

    }

</style>

@endpush



@section('content')

<!-- =========================

    HERO SECTION

========================= -->

<section class="hero-export">

    <div class="hero-container">

       

        <!-- LEFT CONTENT -->

        <div class="animate-fade-up delay-1">

            <h1 class="hero-title">

                Komoditas<br>

                <span>Unggulan</span>

            </h1>

            <p class="hero-desc">

                Jelajahi berbagai produk unggulan ekspor dari Provinsi Jawa Timur

                yang telah menembus pasar global dengan kualitas premium.

            </p>



            <!-- SEARCH FORM -->

            <form action="{{ route('komoditas.index') }}" method="GET" class="search-box">

                <i class="fas fa-search"></i>

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari komoditas, produk, atau negara tujuan...">

                <button type="submit" class="search-btn">Cari</button>

            </form>

        </div>



        <!-- RIGHT CONTENT (ILLUSTRATION) -->

        <div class="animate-fade-up delay-2">

            <div class="hero-illustration">

                <div class="world-map"></div>

                <div class="network-line"></div>

                <div class="ship"></div>

                <div class="port"></div>

            </div>

        </div>

       

    </div>

</section>



<!-- =========================

    STATISTIC CARDS (3 Kolom)

========================= -->

<div class="stats animate-fade-up delay-3">

    <!-- Stat 1 -->

    <div class="stat-card">

        <div class="icon-box blue">

            <i class="fas fa-chart-bar"></i>

        </div>

        <div>

            <small>Total Komoditas</small>

            <h2>87</h2>

            <p>Produk Unggulan</p>

        </div>

    </div>

    <!-- Stat 2 -->

    <div class="stat-card">

        <div class="icon-box orange">

            <i class="fas fa-globe"></i>

        </div>

        <div>

            <small>Negara Tujuan</small>

            <h2>45</h2>

            <p>Negara</p>

        </div>

    </div>

    <!-- Stat 3 (Berubah dari Komoditas Terlaris yang tadinya ke-4) -->

    <div class="stat-card">

        <div class="icon-box cyan">

            <i class="fas fa-award"></i>

        </div>

        <div>

            <small>Komoditas Terlaris</small>

            <h2 style="font-size: 22px; margin-top: 8px;">Kopi Arabika</h2>

            <p>Nilai Ekspor Tertinggi</p>

        </div>

    </div>

</div>



<!-- =========================

    COMMODITY SECTION

========================= -->

<section class="commodity-section">

   

    <!-- FILTER BAR -->

    <div class="top-filter animate-fade-up delay-4">

        <div class="category-list">

            <button class="category-btn active">

                <i class="fas fa-th-large"></i> Semua Komoditas

            </button>

            <button class="category-btn">

                <i class="fas fa-seedling"></i> Pertanian

            </button>

            <button class="category-btn">

                <i class="fas fa-fish"></i> Perikanan

            </button>

            <button class="category-btn">

                <i class="fas fa-industry"></i> Industri

            </button>

            <button class="category-btn">

                <i class="fas fa-chair"></i> Kerajinan

            </button>

            <button class="category-btn">

                <i class="fas fa-gem"></i> Mineral

            </button>

        </div>



        <div class="sort-box">

            <select class="sort-select">

                <option>Urutkan</option>

                <option>Terbaru</option>

                <option>A-Z</option>

                <option>Z-A</option>

                <option>Nilai Ekspor</option>

            </select>

        </div>

    </div>



    <!-- GRID KOMODITAS -->

    <div class="commodity-grid">

       

        <!-- CARD 1 -->

        <div class="commodity-card animate-fade-up delay-1">

            <div class="commodity-img-box">

                <span class="badge-category">Pertanian</span>

                <div class="favorite">

                    <i class="far fa-heart"></i>

                </div>

                <img src="https://images.unsplash.com/photo-1559525839-b184a4d698c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Kopi Arabika Ijen">

            </div>

            <div class="commodity-info">

                <h3 class="commodity-title">Kopi Arabika Ijen</h3>

                <p class="commodity-desc">

                    Kopi arabika premium dari lereng Gunung Ijen dengan cita rasa khas dan kualitas ekspor terbaik.

                </p>

               

                <div class="destination-label">Tujuan Ekspor Utama</div>

                <div class="commodity-destination">

                    <span class="country-tag"><span class="fi fi-jp"></span> Jepang</span>

                    <span class="country-tag"><span class="fi fi-us"></span> Amerika</span>

                    <span class="country-tag"><span class="fi fi-de"></span> Jerman</span>

                </div>

               

                <a href="{{ route('komoditas.detail', ['id' => 1]) }}" class="btn-card">

                    <span>Lihat Detail</span>

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

        </div>



        <!-- CARD 2 -->

        <div class="commodity-card animate-fade-up delay-2">

            <div class="commodity-img-box">

                <span class="badge-category">Perikanan</span>

                <div class="favorite">

                    <i class="far fa-heart"></i>

                </div>

                <img src="https://images.unsplash.com/photo-1615141982883-c7ad0e69fd62?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Udang Vaname Beku">

            </div>

            <div class="commodity-info">

                <h3 class="commodity-title">Udang Vaname</h3>

                <p class="commodity-desc">

                    Udang vaname berkualitas tinggi dengan proses pembekuan modern untuk menjaga kesegaran produk.

                </p>

               

                <div class="destination-label">Tujuan Ekspor Utama</div>

                <div class="commodity-destination">

                    <span class="country-tag"><span class="fi fi-cn"></span> China</span>

                    <span class="country-tag"><span class="fi fi-kr"></span> Korea</span>

                    <span class="country-tag"><span class="fi fi-vn"></span> Vietnam</span>

                </div>

               

                <a href="{{ route('komoditas.detail', ['id' => 2]) }}" class="btn-card">

                    <span>Lihat Detail</span>

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

        </div>



        <!-- CARD 3 -->

        <div class="commodity-card animate-fade-up delay-3">

            <div class="commodity-img-box">

                <span class="badge-category">Kerajinan</span>

                <div class="favorite">

                    <i class="far fa-heart"></i>

                </div>

                <img src="https://images.unsplash.com/photo-1592078615290-033ee584e267?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Kerajinan Kayu Jati">

            </div>

            <div class="commodity-info">

                <h3 class="commodity-title">Furnitur Kayu Jati</h3>

                <p class="commodity-desc">

                    Produk furnitur dan kerajinan kayu jati berkualitas tinggi dengan desain elegan serta daya tahan terbaik.

                </p>

               

                <div class="destination-label">Tujuan Ekspor Utama</div>

                <div class="commodity-destination">

                    <span class="country-tag"><span class="fi fi-nl"></span> Belanda</span>

                    <span class="country-tag"><span class="fi fi-ae"></span> UEA</span>

                    <span class="country-tag"><span class="fi fi-au"></span> Australia</span>

                </div>

               

                <a href="{{ route('komoditas.detail', ['id' => 3]) }}" class="btn-card">

                    <span>Lihat Detail</span>

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

        </div>



        <!-- CARD 4 -->

        <div class="commodity-card animate-fade-up delay-4">

            <div class="commodity-img-box">

                <span class="badge-category">Pangan</span>

                <div class="favorite">

                    <i class="far fa-heart"></i>

                </div>

                <img src="https://images.unsplash.com/photo-1582284540020-8acbe03f4924?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Sarang Burung Walet">

            </div>

            <div class="commodity-info">

                <h3 class="commodity-title">Sarang Burung Walet</h3>

                <p class="commodity-desc">

                    Sarang burung walet premium dengan kualitas ekspor terbaik dan standar internasional.

                </p>

               

                <div class="destination-label">Tujuan Ekspor Utama</div>

                <div class="commodity-destination">

                    <span class="country-tag"><span class="fi fi-hk"></span> Hong Kong</span>

                    <span class="country-tag"><span class="fi fi-sg"></span> Singapura</span>

                    <span class="country-tag"><span class="fi fi-my"></span> Malaysia</span>

                </div>

               

                <a href="{{ route('komoditas.detail', ['id' => 4]) }}" class="btn-card">

                    <span>Lihat Detail</span>

                    <i class="fas fa-arrow-right"></i>

                </a>

            </div>

        </div>



    </div>

</section>

@endsection 

