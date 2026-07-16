<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Jatim Melesat - Disperindag')</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet" />
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Flag Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icons@6.x/css/flag-icons.min.css" />
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    
    <!-- Custom CSS (Diarahkan ke folder public/css Anda) -->
    <link rel="stylesheet" href="{{ asset('/css/style.css') }}" />
    
    <!-- 🟢 SUNTIKAN CSS GLASSMORPHISM BLUR (LEBIH HALUS) -->
    <style>
        header {
            /* Warna latar belakang digelapkan sedikit agar teks tetap kontras */
            background: rgba(15, 23, 42, 0.75) !important; 
            /* Efek Blur diturunkan menjadi 4px agar tembus pandangnya lebih natural */
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            /* Garis tipis transparan di bawah header */
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        footer {
            /* Warna latar belakang */
            background: rgba(15, 23, 42, 0.75) !important;
            /* Efek Blur diturunkan */
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            /* Garis tipis transparan di atas footer */
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>

    @stack('styles')
    
</head>
<body>

    <!-- ===== HEADER (FIXED) ===== -->
    <header>
        <div class="header-inner">
            <div class="logo-box">
                <img src="{{ asset('/images/jatimprov.png') }}" alt="Pemprov Jatim" class="logo-img" />
                <img src="{{ asset('/images/logo-melesat.svg') }}" alt="Jatim Melesat" class="logo-img" />
            </div>
            <nav>
                <!-- Beranda -->
                <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">Beranda</a>
                
                <a href="{{ route('komoditas.index') }}" class="{{ Request::is('komoditas*') ? 'active' : '' }}">Komoditas Ekspor</a>
                
                <!-- Link ke Halaman Atase -->
                <a href="{{ route('public.atase') }}" class="{{ Request::is('atase') ? 'active' : '' }}">Pejabat Atase dan ITPC</a>
                
                <div class="nav-dropdown">
                    <a href="#">Layanan</a>
                    <div class="dropdown-menu">
                        <a href="#"><span class="drop-icon">🎧</span> Konsultasi Ekspor</a>
                        <a href="#"><span class="drop-icon">📋</span> Cek HS Code</a>
                        <a href="#"><span class="drop-icon">🎖️</span> Urus COA Online</a>
                        <a href="#"><span class="drop-icon">🔑</span> Perizinan Ekspor</a>
                        <a href="#"><span class="drop-icon">🚢</span> Logistik & Freight</a>
                        <a href="#"><span class="drop-icon">❓</span> Bantuan Panduan</a>
                    </div>
                </div>
                
                <a href="#">Tentang Kami</a>
            </nav>
        </div>
    </header>

   <!-- ===== MAIN CONTENT LAYER ===== -->
    <main style="flex: 1; padding-bottom: 80px;">
        @yield('content')
    </main>

    <!-- ===== FOOTER (STAY / SELALU MUNCUL) ===== -->
   <footer>
        <div class="footer-box">
            
            <!-- Info Kiri -->
            <div class="footer-info">
                <img src="{{ asset('/images/logo-melesat1.svg') }}" alt="Jatim Melesat" style="height:45px;" />
                <div style="line-height: 1.4; font-size: 0.85rem;">
                    <p style="margin: 0; color: #f8fafc; font-weight: 600;">Dinas Perindustrian dan Perdagangan</p>
                    <p style="margin: 0; color: #94a3b8;">Provinsi Jawa Timur</p>
                </div>
            </div>

            <!-- Tautan Tengah -->
            <div class="footer-links">
                <a href="#">Tentang Kami</a>
                <a href="#">Kebijakan Privasi</a>
                <a href="#">FAQ</a>
                <a href="#">Kontak</a>
            </div>

            <!-- Sosial Kanan -->
            <div class="footer-right" style="text-align: right;">
                <div class="socials">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <div class="copy">&copy; {{ date('Y') }} JATIM MELESAT. All rights reserved.</div>
            </div>

        </div>
    </footer>

    <!-- ===== GLOBAL SCRIPTS ===== -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Pintu masuk stack scripts dinamis dari child blade -->
    @stack('scripts')
</body>
</html>