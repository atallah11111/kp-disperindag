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
    
    <!-- 🟢 SUNTIKAN CSS GLASSMORPHISM, POSITIONING & TEMA DARK/LIGHT -->
    <style>
        /* 🔴 VARIABEL TEMA WARNA ELEGAN (Bukan Putih/Hitam Basic) */
        :root {
            --bg-main: #f1f5f9; /* Slate 100 - Abu-abu kebiruan sangat muda */
            --bg-card: #f8fafc; /* Slate 50 - Ice white, bukan putih polos (#ffffff) */
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        [data-theme="dark"] {
            --bg-main: #0f172a; /* Slate 900 - Deep Navy, bukan hitam pekat */
            --bg-card: #1e293b;
            --text-main: #f8fafc;
            --text-muted: #cbd5e1;
            --border-color: #334155;
        }

        /* Penerapan variabel ke body dan elemen utama */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            background-color: var(--bg-main) !important;
            color: var(--text-main);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        header {
            background: rgba(15, 23, 42, 0.75) !important; 
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between; /* Memastikan ruang terbagi rapi */
            width: 100%;
        }

        nav {
            display: flex;
            align-items: center;
        }

        /* 🔴 DESAIN TOMBOL THEME (DI UJUNG KANAN) */
        .theme-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fbbf24;
            cursor: pointer;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            margin-left: 24px; /* Jarak dengan menu terakhir (Tentang Kami) */
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .theme-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.1);
        }

        /* Transisi tema untuk kartu di layout halaman lain */
        .section-block-card, .stat-card, .agenda-modal-content {
            background-color: var(--bg-card) !important;
            color: var(--text-main);
            border-color: var(--border-color) !important;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* 1. Memaksa background footer full 100% ke samping */
footer {
    position: relative !important;
    bottom: auto !important; 
    margin-top: auto; 
    
    width: 100% !important; /* Wajib agar background membentang penuh */
    max-width: 100% !important;
    
    background: rgba(15, 23, 42, 0.95) !important;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    z-index: 10;
    padding: 30px 0 !important; /* Memberi ruang atas dan bawah */
}

/* 2. Mengatur isi konten footer agar ikut menyebar ke ujung layar */
.footer-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
    
    width: 100%;
    max-width: 100% !important; /* Menghapus batasan lebar di tengah */
    padding: 0 40px; /* Jarak aman (margin dalam) dari tepi layar kiri & kanan */
    box-sizing: border-box; /* Memastikan padding tidak membuat elemen tumpah keluar layar */
    
    flex-wrap: wrap; /* Menjaga agar aman jika dibuka di layar kecil/HP */
    gap: 20px;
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
                <img src="{{ asset('/images/logo-melesat-putih-final.png') }}" alt="Jatim Melesat" class="logo-img" />
            </div>
            
            <nav>
                <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('komoditas.index') }}" class="{{ Request::is('komoditas*') ? 'active' : '' }}">Komoditas Ekspor</a>
                <a href="{{ route('public.atase') }}" class="{{ Request::is('atase') ? 'active' : '' }}">Pejabat Atase dan ITPC</a>

                <a href="{{ route('hscode.index') }}" class="{{ Request::is('cek-hs-code*') ? 'active' : '' }}">Cek HS Code</a>
                
                {{-- LAYANAN DROPDOWN (hidden, tinggal unhide kalo mau dipake) --}}
                {{-- <div class="nav-dropdown">
                    <a href="#">Layanan</a>
                    <div class="dropdown-menu">
                        <a href="#"><span class="drop-icon">🎧</span> Konsultasi Ekspor</a>
                        <a href="#"><span class="drop-icon">📋</span> Cek HS Code</a>
                        <a href="#"><span class="drop-icon">🎖️</span> Urus COA Online</a>
                        <a href="#"><span class="drop-icon">🔑</span> Perizinan Ekspor</a>
                        <a href="#"><span class="drop-icon">🚢</span> Logistik & Freight</a>
                        <a href="#"><span class="drop-icon">❓</span> Bantuan Panduan</a>
                    </div>
                </div> --}}
                
                <a href="{{ route('public.about') }}" class="{{ Request::is('tentang-kami') ? 'active' : '' }}">Tentang Kami</a>

                <!-- 🔴 TOMBOL DARK/LIGHT MODE DI PALING KANAN
                <button id="themeToggle" class="theme-btn" title="Ubah Tema">
                    <i class="fas fa-moon"></i>
                </button> -->
            </nav>
        </div>
    </header>

   <!-- ===== MAIN CONTENT LAYER ===== -->
    <main style="flex: 1; padding-bottom: 40px;">
        @yield('content')
    </main>

    <!-- ===== FOOTER (MENGKUTI SCROLL) ===== -->
    <footer>
        <div class="footer-box">
            <!-- Info Kiri -->
            <div class="footer-info">
                <img src="{{ asset('/images/logo-melesat.svg') }}" alt="Jatim Melesat" style="height:45px;" />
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
    
    <!-- 🔴 JAVASCRIPT UNTUK TOGGLE DARK/LIGHT MODE -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const themeBtn = document.getElementById('themeToggle');
            const htmlElement = document.documentElement; // Menargetkan tag <html>

            if (themeBtn) {
                // Cek apakah user sebelumnya sudah memilih tema (disimpan di localStorage)
                const savedTheme = localStorage.getItem('theme');
                if (savedTheme === 'dark') {
                    htmlElement.setAttribute('data-theme', 'dark');
                    themeBtn.innerHTML = '<i class="fas fa-sun"></i>';
                    themeBtn.style.color = '#f8fafc';
                }

                // Event saat tombol diklik
                themeBtn.addEventListener('click', function() {
                    const currentTheme = htmlElement.getAttribute('data-theme');
                    
                    if (currentTheme === 'dark') {
                        // Ubah ke Light Mode
                        htmlElement.removeAttribute('data-theme');
                        themeBtn.innerHTML = '<i class="fas fa-moon"></i>';
                        themeBtn.style.color = '#fbbf24'; 
                        localStorage.setItem('theme', 'light'); // Simpan pilihan
                    } else {
                        // Ubah ke Dark Mode
                        htmlElement.setAttribute('data-theme', 'dark');
                        themeBtn.innerHTML = '<i class="fas fa-sun"></i>';
                        themeBtn.style.color = '#f8fafc'; 
                        localStorage.setItem('theme', 'dark'); // Simpan pilihan
                    }
                });
            }
        });
    </script>

    <!-- Pintu masuk stack scripts dinamis dari child blade -->
    @stack('scripts')
</body>
</html>