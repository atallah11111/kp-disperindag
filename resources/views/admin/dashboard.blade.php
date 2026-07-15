@extends('layouts.admin')

@section('title', 'Dashboard Utama - Admin')
@section('page_title', 'Dashboard Overview')

@push('styles') {{-- ◄■ Pembukanya menggunakan @push --}}
<style>
    .welcome-card { background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 25px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
    .welcome-card h2 { font-size: 24px; font-weight: 700; margin-bottom: 5px; }
    
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; }
    .stat-card { background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .stat-info .value { font-size: 26px; font-weight: 800; color: #1e293b; line-height: 1.2; }
    .stat-info .label { font-size: 14px; color: #64748b; font-weight: 500; margin-top: 4px; }
    .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .icon-blue { background-color: #eff6ff; color: #3b82f6; }x
    .icon-green { background-color: #f0fdf4; color: #22c55e; }
    .icon-orange { background-color: #fff7ed; color: #f97316; }
</style>
@endpush {{-- ◄■ UBAH BARIS 22 INI JADI @endpush (Sebelumnya @endsection) --}}

@section('content') {{-- ◄■ Nah kalau yang ini baru pasangannya @endsection di paling bawah nanti --}}

@section('content')
<div class="welcome-card">
    <h2>Selamat Datang Kembali, {{ auth()->user()->name ?? 'Admin' }}!</h2>
    <p>Sistem managemen portal backend Atase & ITPC Dinas Perindustrian dan Perdagangan Provinsi Jawa Timur.</p>
</div>

<!-- Grid Ringkasan Informasi -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <div class="value">32</div>
            <div class="label">Total Pejabat Atase</div>
        </div>
        <div class="stat-icon icon-blue"><i class="fas fa-briefcase"></i></div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <div class="value">6</div>
            <div class="label">Layanan Aktif</div>
        </div>
        <div class="stat-icon icon-green"><i class="fas fa-concierge-bell"></i></div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <div class="value">{{ \App\Models\User::count() }}</div>
            <div class="label">Pengguna Admin</div>
        </div>
        <div class="stat-icon icon-orange"><i class="fas fa-users-cog"></i></div>
    </div>
</div>
@endsection