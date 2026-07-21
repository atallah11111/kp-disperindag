<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin - Jatim Melesat')</title>
    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; color: #333; display: flex; height: 100vh; overflow: hidden; }
        
        /* === SIDEBAR (KIRI) === */
        .sidebar { width: 260px; background-color: #1e293b; color: #fff; display: flex; flex-direction: column; transition: 0.3s; height: 100%; flex-shrink: 0; }
        .sidebar-brand { padding: 24px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid #334155; }
        .sidebar-brand img { height: 35px; }
        .sidebar-brand span { font-weight: 700; font-size: 16px; letter-spacing: 0.5px; color: #38bdf8; }
        .sidebar-menu { flex: 1; padding: 20px 0; overflow-y: auto; list-style: none; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 12px 24px; color: #94a3b8; text-decoration: none; font-weight: 500; font-size: 14px; transition: 0.2s; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { color: #fff; background-color: #334155; border-left: 4px solid #38bdf8; padding-left: 20px; }
        .sidebar-footer { padding: 20px; border-top: 1px solid #334155; }
        .btn-logout { display: flex; align-items: center; gap: 10px; color: #ef4444; text-decoration: none; font-size: 14px; font-weight: 600; background: none; border: none; width: 100%; cursor: pointer; }

        /* === MAIN CONTENT (KANAN) === */
        .main-container { flex: 1; display: flex; flex-direction: column; height: 100%; overflow: hidden; }
        
        /* Top Navbar */
        .top-navbar { height: 70px; background-color: #fff; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; padding: 0 30px; flex-shrink: 0; }
        .navbar-title { font-size: 18px; font-weight: 700; color: #0f172a; }
        .user-profile { display: flex; align-items: center; gap: 12px; }
        
        /* 🔴 Typo CSS pada .user-info sudah diperbaiki */
        .user-info { text-align: right; font-size: 14px; }
        .user-info .name { font-weight: 600; color: #1e293b; }
        .user-info .role { font-size: 12px; color: #64748b; }
        .avatar { width: 40px; height: 40px; background-color: #38bdf8; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; }

        /* Content Area */
        .content-body { flex: 1; padding: 30px; overflow-y: auto; }
    </style>
    @stack('styles')
</head>
<body>

    <!-- ===== SIDEBAR KIRI ===== -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('images/jatimprov.png') }}" alt="Logo">
            <span>JATIM MELESAT</span>
        </div>
        <ul class="sidebar-menu">
            <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <a href="{{ url('/admin/dashboard') }}"><i class="fas fa-th-large"></i> Dashboard Overview</a>
            </li>
            
            <!-- 🔴 MENU AGENDA SUDAH DISESUAIKAN -->
            <li class="{{ request()->is('admin/agenda*') ? 'active' : '' }}">
                <a href="{{ route('admin.agenda') }}"><i class="fas fa-briefcase"></i> Agenda</a>
            </li>
            
            <li>
                <a href="#"><i class="fas fa-concierge-bell"></i> Layanan Ekspor</a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <!-- ===== MAIN CONTAINER KANAN ===== -->
    <div class="main-container">
        <!-- Top Header Navbar -->
        <header class="top-navbar">
            <div class="navbar-title">@yield('page_title', 'Sistem Backend')</div>
            <div class="user-profile">
                <div class="user-info">
                    <div class="name">{{ auth()->user()->name ?? 'Administrator' }}</div>
                    <div class="role">Super Admin</div>
                </div>
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Dynamic Content Body -->
        <main class="content-body">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>