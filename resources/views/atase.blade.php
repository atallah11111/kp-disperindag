@extends('layouts.master')

@section('title', 'Atase & ITPC - Jatim Melesat')

@section('content')
    <!-- ===== HERO ===== -->
    <section class="hero-section" style="min-height:360px;padding:80px 0 50px;">
        <div class="hero-bg-glow"></div>
        <div class="particles">
            <div class="particle"></div><div class="particle"></div><div class="particle"></div>
            <div class="particle"></div><div class="particle"></div>
        </div>
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-main" style="max-width:700px;">
                <div class="badge-new">🌍 Diplomasi Dagang</div>
                <h1>ATASE PERDAGANGAN <span>& ITPC</span></h1>
                <p>Jaringan perwakilan perdagangan Jawa Timur di berbagai negara — siap membantu eksportir menembus pasar global.</p>
                <div class="tags">
                    <span>🏛️ Atase Perdagangan</span> • <span>📈 ITPC</span> • <span>🤝 Koneksi Global</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== WRAPPER ===== -->
    <div class="container wrapper">

        <!-- STATS -->
        <div class="stats-grid fade-up">
            <div class="stat-card">
                <div class="icon-shape bg-purple">🏛️</div>
                <div class="stat-info">
                    <div class="title">Atase Perdagangan</div>
                    <div class="value" id="statAtase">0</div>
                    <div class="trend trend-up">▲ Tersebar di berbagai negara</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon-shape bg-blue">📈</div>
                <div class="stat-info">
                    <div class="title">Kantor ITPC</div>
                    <div class="value" id="statItpc">0</div>
                    <div class="trend trend-up">▲ Mitra dagang strategis</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="icon-shape bg-green">🌏</div>
                <div class="stat-info">
                    <div class="title">Negara Tujuan</div>
                    <div class="value" id="statNegara">0</div>
                    <div class="trend trend-up">▲ Dari berbagai benua</div>
                </div>
            </div>
        </div>

        <!-- MAP SECTION -->
        <div class="fade-up" style="margin-bottom:48px;">
            <div class="section-block-card" style="padding:16px;">
                <div class="section-header" style="margin-bottom:16px;">
                    <h2>🗺️ Peta Persebaran Atase & ITPC</h2>
                    <div style="display:flex;gap:12px;align-items:center;">
                        <span class="map-legend-dot" style="display:inline-flex;align-items:center;gap:6px;font-size:12px;color:#475569;">
                            <span style="width:12px;height:12px;border-radius:50%;background:linear-gradient(135deg,#8b5cf6,#7c3aed);display:inline-block;"></span> Atase
                        </span>
                        <span class="map-legend-dot" style="display:inline-flex;align-items:center;gap:6px;font-size:12px;color:#475569;">
                            <span style="width:12px;height:12px;border-radius:50%;background:linear-gradient(135deg,#f59e0b,#d97706);display:inline-block;"></span> ITPC
                        </span>
                    </div>
                </div>
                <div id="atase-map" style="min-height:520px;"></div>
            </div>
        </div>

        <!-- LIST KANTOR -->
        <div class="fade-up" style="margin-bottom:48px;">
            <div class="section-block-card">
                <div class="section-header">
                    <h2>🏢 Daftar Kantor Perwakilan</h2>
                    <span style="font-size:12px;color:#6b7280;font-weight:500;">Atase Perdagangan & ITPC</span>
                </div>
                <div class="atase-grid" id="ataseList"></div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/atase.js') }}"></script>
@endpush