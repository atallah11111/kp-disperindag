<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin - Jatim Melesat')</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #334155; display: flex; height: 100vh; overflow: hidden; }
        
        /* === SIDEBAR === */
        .sidebar { width: 260px; background-color: #0f172a; color: #fff; display: flex; flex-direction: column; height: 100%; flex-shrink: 0; box-shadow: 4px 0 10px rgba(0,0,0,0.05); z-index: 10;}
        .sidebar-brand { padding: 24px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid #1e293b; }
        .sidebar-brand img { height: 35px; }
        .sidebar-brand span { font-weight: 700; font-size: 16px; letter-spacing: 0.5px; color: #38bdf8; }
        .sidebar-menu { flex: 1; padding: 20px 0; overflow-y: auto; list-style: none; margin:0; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 12px 24px; color: #94a3b8; text-decoration: none; font-weight: 500; font-size: 14px; transition: all 0.3s ease; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { color: #fff; background-color: #1e293b; border-left: 4px solid #38bdf8; padding-left: 20px; }
        .sidebar-footer { padding: 20px; border-top: 1px solid #1e293b; }
        .btn-logout { display: flex; align-items: center; gap: 10px; color: #ef4444; text-decoration: none; font-size: 14px; font-weight: 600; background: none; border: none; width: 100%; cursor: pointer; transition: 0.3s; }
        .btn-logout:hover { color: #f87171; }

        /* === MAIN CONTENT === */
        .main-container { flex: 1; display: flex; flex-direction: column; height: 100%; overflow: hidden; }
        
        /* Top Navbar */
        .top-navbar { height: 75px; background-color: #ffffff; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; padding: 0 30px; flex-shrink: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
        .navbar-title { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0; }
        .user-profile { display: flex; align-items: center; gap: 15px; }
        .user-info { text-align: right; font-size: 14px; }
        .user-info .name { font-weight: 700; color: #1e293b; }
        .user-info .role { font-size: 12px; color: #64748b; }
        .avatar { width: 42px; height: 42px; background: linear-gradient(135deg, #38bdf8, #0284c7); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px; box-shadow: 0 4px 6px rgba(56, 189, 248, 0.3); }

        /* Content Area & Global Modern UI */
        .content-body { flex: 1; padding: 30px; overflow-y: auto; }
        
        /* Custom Modern Card */
        .card { border: none; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 24px; }
        .card-header { background-color: #fff; border-bottom: 1px solid #f1f5f9; padding: 20px 24px; border-radius: 16px 16px 0 0 !important; font-weight: 700; color: #1e293b; font-size: 16px; }
        .card-body { padding: 24px; }
        
        /* Custom Form & Table */
        .form-control, .form-select { border-radius: 10px; padding: 10px 15px; border: 1px solid #cbd5e1; font-size: 14px; transition: 0.3s; }
        .form-control:focus, .form-select:focus { box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); border-color: #38bdf8; }
        .btn { padding: 10px 20px; border-radius: 10px; font-weight: 600; font-size: 14px; transition: 0.3s; }
        .btn-primary { background-color: #0284c7; border: none; box-shadow: 0 4px 6px rgba(2, 132, 199, 0.2); }
        .btn-primary:hover { background-color: #0369a1; transform: translateY(-1px); }
        
        .table { margin-bottom: 0; }
        .table th { background-color: #f8fafc; color: #475569; font-weight: 600; text-transform: uppercase; font-size: 12px; padding: 15px; border-bottom: 2px solid #e2e8f0; }
        .table td { padding: 15px; vertical-align: middle; color: #334155; font-size: 14px; border-bottom: 1px solid #f1f5f9; }
        .table tbody tr:hover { background-color: #f8fafc; }
    </style>
    @stack('styles')
</head>
<body>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('images/jatimprov.png') }}" alt="Logo">
            <span>JATIM MELESAT</span>
        </div>
        <ul class="sidebar-menu">
            <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <a href="{{ url('/admin/dashboard') }}"><i class="fas fa-th-large"></i> Dashboard Overview</a>
            </li>
            <li class="{{ request()->is('admin/agenda*') ? 'active' : '' }}">
                <a href="{{ route('admin.agenda') }}"><i class="fas fa-calendar-alt"></i> Agenda Kegiatan</a>
            </li>
            <!-- <li class="{{ request()->is('admin/negara*') ? 'active' : '' }}">
                <a href="{{ route('admin.negara.index') }}"><i class="fas fa-globe-asia"></i> Kelola Negara</a>
            </li> -->
            <li class="{{ request()->is('admin/product*') ? 'active' : '' }}">
                <a href="{{ route('admin.product.index') }}"><i class="fas fa-box-open"></i> Kelola Produk</a>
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

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-container">
        <!-- Navbar -->
        <header class="top-navbar">
            <h1 class="navbar-title">@yield('page_title', 'Sistem Backend')</h1>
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

        <!-- Content Body -->
        <main class="content-body">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>