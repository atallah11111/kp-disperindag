<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Atase & ITPC - Jatim Melesat')</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet" />
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Flag Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icons@6.x/css/flag-icons.min.css" />
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    @stack('styles')
</head>
<body>

    <!-- ===== HEADER (FIXED) ===== -->
    <header>
        <div class="header-inner">
            <div class="logo-box">
                <img src="{{ asset('images/jatimprov.png') }}" alt="Pemprov Jatim" class="logo-img" />
                <img src="{{ asset('images/logo-melesat.svg') }}" alt="Jatim Melesat" class="logo-img" />
            </div>
            <nav>
                <a href="#">Beranda</a>
                <a href="#">Pasar Internasional</a>
                <a href="#" class="active">Pejabat Atase dan ITPC</a>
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
                <a href="#">Bantuan</a>
            </nav>
        </div>
    </header>

    <!-- ===== MAIN CONTENT ===== -->
    <main>
        @yield('content')
    </main>

    <!-- ===== FOOTER ===== -->
    <footer>
        <div class="footer-box">
            <div class="footer-info">
                <img src="{{ asset('images/logo-melesat1.svg') }}" alt="Jatim Melesat" style="height:80px;" />
                <div>
                    <p><strong>Dinas Perindustrian dan Perdagangan</strong></p>
                    <p>Provinsi Jawa Timur</p>
                </div>
            </div>
            <div class="footer-links">
                <a href="#">Tentang Kami</a>
                <a href="#">Kebijakan Privasi</a>
                <a href="#">FAQ</a>
                <a href="#">Kontak</a>
            </div>
            <div class="footer-right">
                <div class="socials">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-x-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <div class="copy">&copy; {{ date('Y') }} JATIM MELESAT. All rights reserved.</div>
            </div>
        </div>
    </footer>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @stack('scripts')
</body>
</html>