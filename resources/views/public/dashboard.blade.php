@extends('layouts.master')

@section('title', 'Jatim Melesat - Ekosistem Ekspor')

@push('styles')
<!-- 🟢 GOOGLE FONTS & LEAFLET -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- 🟢 KUSTOMISASI CSS UNTUK MAP, DASHBOARD, VIDEO HERO, MODAL, & STATS -->
<style>
    /* 🔴 EFEK SCROLL HALUS & FONT UTAMA */
    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f8fafc;
        overflow-x: hidden;
    }

    /* === HERO VIDEO BACKGROUND STYLES === */
    .hero-section {
        position: relative;
        min-height: 100vh; 
        display: flex;
        align-items: center;
    }

    .hero-video-wrap {
        position: fixed; 
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        overflow: hidden;
        z-index: -2; 
    }

    .hero-video-wrap video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .hero-overlay-dark {
        position: fixed; 
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.96) 0%, rgba(30, 41, 59, 0.88) 50%, rgba(15, 23, 42, 0.75) 100%);
        z-index: -1; 
    }

    /* === HERO SECTION CONTENT STYLES === */
    .hero-container {
        position: relative;
        z-index: 10;
        padding-bottom: 100px;
        display: flex;
        justify-content: flex-start;
        width: 100%;
    }

    .modern-hero {
        max-width: 680px;
        text-align: left;
    }

    .hero-top-text {
        font-size: 14px;
        font-weight: 600;
        color: #38bdf8;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: inline-block;
        padding: 6px 14px;
        background: rgba(56, 189, 248, 0.1);
        border-radius: 50px;
        border: 1px solid rgba(56, 189, 248, 0.2);
    }

    .hero-title {
        font-size: 3.8rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.1;
        margin-bottom: 20px;
        letter-spacing: -1.5px;
    }

    .text-gradient {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 50%, #f97316 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-subtitle {
        font-size: 1.1rem;
        color: #94a3b8;
        line-height: 1.7;
        margin-bottom: 36px;
        font-weight: 400;
        max-width: 580px;
    }

    /* === TAGS ELEGAN === */
    .modern-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 40px;
        justify-content: flex-start;
    }

    .tag-item {
        display: inline-flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        padding: 8px 20px;
        border-radius: 50px;
        color: #f8fafc;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        transition: all 0.3s ease;
    }

    .tag-item:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    /* === BUTTONS === */
    .modern-btn-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        justify-content: flex-start;
    }

    .btn-modern {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 14px 32px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-primary-glow {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: #0f172a;
        font-weight: 700;
        box-shadow: 0 10px 25px -5px rgba(245, 158, 11, 0.4);
        border: 1px solid transparent;
    }

    .btn-primary-glow:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px -5px rgba(245, 158, 11, 0.6);
        color: #0f172a;
    }

    /* === STATS GRID (GLASSMORPHISM & 3D ICONS) === */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
        position: relative;
        z-index: 20;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.8);
        border-radius: 28px;
        padding: 32px 28px;
        box-shadow: 
            0 20px 40px -15px rgba(15, 23, 42, 0.08),
            inset 0 0 0 1px rgba(255, 255, 255, 0.5);
        display: flex;
        flex-direction: row; 
        align-items: center; 
        gap: 20px; 
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(59,130,246,0.08) 0%, transparent 60%);
        opacity: 0;
        transition: opacity 0.5s ease;
        z-index: 0;
        pointer-events: none;
    }

    .stat-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 
            0 30px 60px -15px rgba(15, 23, 42, 0.15),
            0 10px 20px -10px rgba(59, 130, 246, 0.2);
        border-color: rgba(59, 130, 246, 0.3);
    }

    .stat-card:hover::before {
        opacity: 1;
    }

    .stat-card .icon-shape {
        width: 48px; /* 🟢 Ukuran kotak ikon diperkecil lagi */
        height: 48px; /* 🟢 Ukuran kotak ikon diperkecil lagi */
        border-radius: 12px; /* 🟢 Radius disesuaikan dengan ukuran yang lebih kecil */
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
        box-shadow: 
            inset 2px 2px 4px rgba(255, 255, 255, 0.6), 
            inset -2px -2px 4px rgba(0, 0, 0, 0.1),
            0 10px 20px rgba(0, 0, 0, 0.15);
        transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes floatIcon {
        0% { transform: translateY(0) scale(1.1) rotate(5deg); }
        50% { transform: translateY(-6px) scale(1.1) rotate(2deg); }
        100% { transform: translateY(0) scale(1.1) rotate(5deg); }
    }

    .stat-card:hover .icon-shape {
        animation: floatIcon 2.5s ease-in-out infinite;
    }

    .icon-shape.bg-green-3d {
        background: linear-gradient(135deg, #34d399 0%, #059669 100%);
        color: #ffffff;
    }
    .icon-shape.bg-purple-3d {
        background: linear-gradient(135deg, #a78bfa 0%, #7c3aed 100%);
        color: #ffffff;
    }
    .icon-shape.bg-blue-3d {
        background: linear-gradient(135deg, #60a5fa 0%, #2563eb 100%);
        color: #ffffff;
    }

    .stat-card .stat-info {
        display: flex;
        flex-direction: column;
        justify-content: center;
        z-index: 1;
    }

    .stat-card .title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 6px;
    }

    .stat-card .value {
        font-size: 2.4rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
        letter-spacing: -1.5px;
        background: linear-gradient(90deg, #0f172a, #334155);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .stat-card .trend {
        font-size: 0.9rem;
        font-weight: 700;
        margin-top: 8px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 4px 10px;
        border-radius: 50px;
        background: rgba(248, 250, 252, 0.8);
    }

    .stat-card .trend-up {
        color: #10b981;
        background: rgba(16, 185, 129, 0.1);
    }

    .stat-card .trend span {
        color: #64748b;
        font-weight: 500;
        font-size: 0.8rem;
    }

    /* === SECTION BLOCK CARD STYLING === */
    .section-block-card {
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 24px;
        box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.07);
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        padding: 32px;
        position: relative;
        overflow: hidden;
    }

    .section-block-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #8b5cf6, #10b981, #f59e0b);
        opacity: 0.8;
    }

    .section-block-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 60px -15px rgba(15, 23, 42, 0.12);
        border-color: rgba(139, 92, 246, 0.3);
    }

    /* === ANIMASI TEKS JUDUL GRAFIK === */
    @keyframes titleShimmer {
        0% { background-position: -200% center; }
        100% { background-position: 200% center; }
    }

    @keyframes pulseGlow {
        0%, 100% { opacity: 0.3; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(1.03); }
    }

    .animated-chart-title {
        font-size: 1.35rem;
        font-weight: 800;
        background: linear-gradient(90deg, #0f172a 0%, #8b5cf6 50%, #0f172a 100%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: titleShimmer 4s linear infinite;
        letter-spacing: -0.5px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .live-indicator {
        display: inline-block;
        width: 8px;
        height: 8px;
        background-color: #10b981;
        border-radius: 50%;
        box-shadow: 0 0 0 rgba(16, 185, 129, 0.4);
        animation: pulseGlow 2s infinite;
        vertical-align: middle;
        margin-left: 6px;
    }

    /* === ANIMATED MAP TITLE & STYLING === */
    @keyframes mapTitleGlow {
        0%, 100% { text-shadow: 0 0 10px rgba(14, 165, 233, 0.2); }
        50% { text-shadow: 0 0 20px rgba(14, 165, 233, 0.6); }
    }

    .map-header-title {
        font-size: 1.4rem;
        font-weight: 800;
        background: linear-gradient(135deg, #0f172a 0%, #0284c7 50%, #0d9488 100%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: titleShimmer 4s linear infinite, mapTitleGlow 3s ease-in-out infinite;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        letter-spacing: -0.5px;
    }

    #world-map {
        border: 1px solid #cbd5e1;
        box-shadow: 0 15px 35px -5px rgba(15, 23, 42, 0.08), inset 0 2px 4px 0 rgba(0, 0, 0, 0.03);
        border-radius: 16px;
    }

    @keyframes radarPulse {
        0% { transform: scale(0.5); opacity: 1; }
        70% { transform: scale(2.2); opacity: 0; }
        100% { transform: scale(2.2); opacity: 0; }
    }

    .map-radar-marker {
        position: relative;
        width: 20px;
        height: 20px;
    }

    .map-radar-marker::after {
        content: '';
        position: absolute;
        top: -6px;
        left: -6px;
        width: 32px;
        height: 32px;
        background: rgba(14, 165, 233, 0.5);
        border-radius: 50%;
        animation: radarPulse 2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
    }

    .map-radar-dot {
        position: absolute;
        top: 3px;
        left: 3px;
        width: 14px;
        height: 14px;
        background: #0284c7;
        border: 2px solid #ffffff;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(2, 132, 199, 0.5);
        transition: transform 0.3s ease;
    }

    .map-radar-marker:hover .map-radar-dot {
        transform: scale(1.3);
        background: #10b981;
    }

    .leaflet-popup-content-wrapper {
        border-radius: 14px;
        box-shadow: 0 15px 30px rgba(15, 23, 42, 0.15);
        padding: 4px;
    }

    .leaflet-popup-content {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px;
        line-height: 1.6;
        color: #1e293b;
        margin: 12px 16px;
    }

    .leaflet-popup-content b {
        color: #0f172a;
        font-size: 14px;
        display: block;
        margin-bottom: 4px;
    }

    /* === REDESIGN AGENDA KEGIATAN === */
    .agenda-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 24px;
        border: 1px solid #e2e8f0;
    }

    .agenda-header-title {
        font-size: 1.35rem;
        font-weight: 800;
        background: linear-gradient(135deg, #0f172a 0%, #0284c7 50%, #10b981 100%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: titleShimmer 5s linear infinite;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        letter-spacing: -0.5px;
    }

    .agenda-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
        max-height: 420px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .agenda-item {
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 16px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 16px;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
    }

    .agenda-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 5px;
        background: linear-gradient(to bottom, #0ea5e9, #10b981);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .agenda-item:hover {
        background: #ffffff;
        border-color: #38bdf8;
        transform: translateY(-5px) scale(1.015);
        box-shadow: 0 15px 30px -8px rgba(14, 165, 233, 0.18);
    }

    .agenda-item:hover::before {
        opacity: 1;
    }

    .agenda-date-box {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #0284c7;
        border: 1px solid #bfdbfe;
        border-radius: 14px;
        padding: 10px 12px;
        text-align: center;
        min-width: 60px;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(14, 165, 233, 0.08);
        flex-shrink: 0;
        transition: transform 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-self: center;
    }

    .agenda-item:hover .agenda-date-box {
        transform: scale(1.05);
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff;
        border-color: transparent;
    }

    .agenda-content-box {
        display: flex;
        flex-direction: column;
        justify-content: center;
        width: 100%;
    }

    .agenda-content-box h4 {
        font-size: 0.8rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 4px 0;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.2s ease;
    }

    .agenda-item:hover .agenda-content-box h4 {
        color: #0284c7;
    }

    .agenda-hint {
        font-size: 0.68rem;
        color: #0ea5e9;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    /* === POP-UP TOAST REMINDER STYLES === */
    .reminder-toast {
        position: fixed;
        bottom: 40px;
        right: 40px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(226, 232, 240, 0.5);
        width: 380px;
        z-index: 999999;
        transform: translateX(120%) translateY(20px) scale(0.9);
        opacity: 0;
        transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        overflow: hidden;
    }

    .reminder-toast::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #f59e0b, #f97316, #ef4444);
        border-radius: 20px 20px 0 0;
    }

    .reminder-toast.show {
        transform: translateX(0) translateY(0) scale(1);
        opacity: 1;
    }

    .toast-header {
        display: flex;
        align-items: center;
        padding: 16px 20px;
        background: linear-gradient(to right, rgba(254, 243, 199, 0.5), transparent);
        border-bottom: 1px solid rgba(226, 232, 240, 0.6);
    }

    @keyframes ringBell {
        0% { transform: rotate(0); }
        15% { transform: rotate(15deg); }
        30% { transform: rotate(-15deg); }
        45% { transform: rotate(10deg); }
        60% { transform: rotate(-10deg); }
        75% { transform: rotate(5deg); }
        85% { transform: rotate(-5deg); }
        100% { transform: rotate(0); }
    }

    .toast-icon { 
        margin-right: 12px; 
        font-size: 1.5rem; 
        display: inline-block;
        animation: ringBell 2.5s ease-in-out infinite;
        transform-origin: top center;
        filter: drop-shadow(0 2px 4px rgba(245, 158, 11, 0.4));
    }

    .toast-header strong { 
        color: #0f172a; 
        flex-grow: 1; 
        font-size: 1.05rem; 
        font-weight: 800;
        letter-spacing: -0.3px;
    }

    .toast-header button {
        background: rgba(226, 232, 240, 0.5); 
        border: none; 
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem; 
        cursor: pointer; 
        color: #64748b; 
        transition: all 0.3s ease;
    }

    .toast-header button:hover { 
        background: #fee2e2;
        color: #ef4444; 
        transform: rotate(90deg);
    }

    .toast-body {
        padding: 20px;
        font-size: 0.9rem;
        color: #334155;
        line-height: 1.6;
    }

    .toast-body b { 
        color: #8b5cf6; 
        font-weight: 700;
    }

    .toast-body #reminderAgendaDate {
        display: inline-block;
        background: #f1f5f9;
        color: #ef4444;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 0.85rem;
        margin-left: 4px;
        border: 1px solid #e2e8f0;
    }

    /* === MODAL POSTER AGENDA STYLES === */
    .agenda-modal {
        display: none;
        position: fixed;
        z-index: 99999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(8px);
        opacity: 0;
        transition: opacity 0.3s ease;
        align-items: center;
        justify-content: center;
    }

    .agenda-modal.show {
        opacity: 1;
    }

    .agenda-modal-content {
        background: #ffffff;
        border-radius: 20px;
        padding: 28px;
        width: 90%;
        max-width: 450px;
        position: relative;
        transform: scale(0.8) translateY(20px);
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    .agenda-modal.show .agenda-modal-content {
        transform: scale(1) translateY(0);
    }

    .close-modal-btn {
        position: absolute;
        top: 16px;
        right: 20px;
        color: #94a3b8;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        line-height: 1;
        transition: color 0.2s;
    }

    .close-modal-btn:hover {
        color: #ef4444;
    }

    .modal-poster-img {
        width: 100%;
        height: auto;
        border-radius: 12px;
        margin-bottom: 20px;
        box-shadow: 0 8px 16px -4px rgba(0, 0, 0, 0.1);
    }

    .modal-agenda-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        line-height: 1.3;
    }

    .modal-agenda-date {
        display: inline-block;
        background: #eff6ff;
        color: #2563eb;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .modal-agenda-desc {
        font-size: 0.95rem;
        color: #475569;
        line-height: 1.6;
    }

    /* === DROPDOWN (SELECT) KUSTOM === */
    .chart-controls {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .custom-select-wrapper {
        position: relative;
        display: inline-block;
    }

    .chart-controls .year-filter {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-color: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 10px 40px 10px 16px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        outline: none;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }

    .custom-select-wrapper::after {
        content: "▼";
        font-size: 9px;
        color: #64748b;
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        transition: transform 0.2s ease;
    }

    .chart-controls .year-filter:hover {
        background-color: #ffffff;
        border-color: #3b82f6;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
    }

    .custom-select-wrapper:hover::after {
        color: #3b82f6;
    }

    .chart-controls .year-filter:focus {
        border-color: #3b82f6;
        background-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    /* === 5 KARTU NEGARA POTENSIAL === */
    .country-inner-box {
        display: grid;
        grid-template-columns: repeat(5, 1fr); 
        gap: 16px; 
        width: 100%;
    }

    .country-item {
        width: 100%;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        align-items: center; 
        text-align: center;
        padding: 22px 14px;
        border-radius: 18px;
        background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e2e8f0;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px -3px rgba(0, 0, 0, 0.03);
    }

    .country-item::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #8b5cf6, #10b981);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .country-item:hover {
        transform: translateY(-8px) scale(1.03);
        background: #ffffff;
        border-color: #a78bfa;
        box-shadow: 0 20px 35px -10px rgba(139, 92, 246, 0.15);
    }

    .country-item:hover::after {
        opacity: 1;
    }

    .country-item .flag {
        font-size: 2.2rem;
        margin-bottom: 6px;
        filter: drop-shadow(0 4px 6px rgba(0,0,0,0.12));
        transition: transform 0.3s ease;
    }

    .country-item:hover .flag {
        transform: scale(1.1) rotate(3deg);
    }

    .country-item h3 {
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
        margin: 6px 0 8px 0;
        letter-spacing: -0.3px;
        background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .country-item .badge-potensial {
        font-size: 9.5px;
        font-weight: 800;
        text-transform: uppercase;
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #166534;
        padding: 4px 10px;
        border-radius: 50px;
        margin-bottom: 10px;
        letter-spacing: 0.8px;
        box-shadow: 0 2px 5px rgba(22, 101, 52, 0.08);
    }

    .country-item .currency {
        font-size: 0.9rem;
        font-weight: 700;
        color: #7c3aed;
        margin-bottom: 6px;
        letter-spacing: -0.2px;
    }

    .country-item .growth-badge {
        font-size: 11px;
        font-weight: 800;
        color: #059669;
        background: rgba(16, 185, 129, 0.1);
        padding: 2px 8px;
        border-radius: 6px;
    }
</style>
@endpush

@section('content')
<!-- ===== HERO SECTION ===== -->
<section class="hero-section">
    <div class="hero-video-wrap">
        <video autoplay muted loop playsinline poster="{{ asset('images/poster-kapal.jpg') }}">
            <source src="{{ asset('images/vidio.mp4') }}" type="video/mp4">
        </video>
    </div>

    <div class="hero-overlay-dark"></div>

    <div class="container hero-container">
        <div class="modern-hero">
            <span class="hero-top-text">✨ Portal Ekspor Terpadu Jawa Timur</span>
            <h1 class="hero-title">JATIM <span class="text-gradient">MELESAT</span></h1>
            <p class="hero-subtitle">
                Akselerasi produk lokal menembus pasar internasional. Kami menghadirkan ekosistem ekspor digital yang terintegrasi, aman, dan berdaya saing global.
            </p>
            <div class="tags modern-tags">
                <span class="tag-item">🌍 Jangkauan Global</span>
                <span class="tag-item">⚡ Solusi Digital</span>
                <span class="tag-item">🤝 Kolaborasi B2B</span>
            </div>
            <div class="btn-group modern-btn-group">
                <a href="#map-section" class="btn-modern btn-primary-glow">
                    Jelajahi Peluang Pasar ➜
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===== WRAPPER KONTEN UTAMA ===== -->
<div class="container wrapper" style="padding-bottom: 50px; position: relative; z-index: 10; margin-top: -40px;">

    <!-- STATS -->
    <div class="stats-grid fade-up">
        <div class="stat-card">
            <div class="icon-shape bg-green-3d">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 3v6"></path><path d="M21 3h-6"></path><path d="M10 14L21 3"></path><path d="M14 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h9"></path>
                </svg>
            </div>
            <div class="stat-info">
                <div class="title">Data Ekspor 2026</div>
                <div class="value" id="counter1">0</div>
                <div class="trend trend-up">▲ 11,4% <span>Data per-Mei 2026</span></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="icon-shape bg-purple-3d">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h6"></path><path d="M3 21v-6"></path><path d="M14 10L3 21"></path><path d="M10 3h9a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-9"></path>
                </svg>
            </div>
            <div class="stat-info">
                <div class="title">Data Impor 2026</div>
                <div class="value" id="counter2">0</div>
                <div class="trend trend-up">▲ 5,6% <span>Data per-Mei 2026</span></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="icon-shape bg-blue-3d">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v18"></path><path d="M3 7h18"></path><path d="M4.5 7l2 10h11l2-10"></path>
                </svg>
            </div>
            <div class="stat-info">
                <div class="title">Neraca Ekonomi 2026</div>
                <div class="value" id="counter3">0</div>
                <div class="trend trend-up">▲ 9,1% <span>Data per-Mei 2026</span></div>
            </div>
        </div>
    </div>

    <!-- DOUBLE GRID: GRAFIK + AGENDA -->
    <div class="double-grid fade-up" style="margin-top: 30px;">
        <div class="section-block-card">
            <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
                <h2 style="margin: 0;">
                    <span class="animated-chart-title">
                        📊 <span id="chartTitle">Nilai Ekspor</span>
                        <span class="live-indicator" title="Live Data Active"></span>
                    </span>
                </h2>
                <div class="chart-controls">
                    <div class="custom-select-wrapper">
                        <select id="indikatorFilter" class="year-filter">
                            <option value="ekspor" selected>Ekspor</option>
                            <option value="impor">Impor</option>
                            <option value="neraca">Neraca</option>
                        </select>
                    </div>
                    
                    <div class="custom-select-wrapper">
                        <select id="yearFilter" class="year-filter">
                            <option value="2022">2022</option>
                            <option value="2023">2023</option>
                            <option value="2024">2024</option>
                            <option value="2025">2025</option>
                            <option value="2026" selected>2026</option>
                        </select>
                    </div>
                </div>
            </div>
            <!-- Area Grafik -->
            <div class="chart-wrapper" style="position: relative; height: 340px; width: 100%;">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <div class="section-block-card agenda-card">
            <div class="section-header" style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                <h2>
                    <span class="agenda-header-title">
                        🗓️ Agenda Kegiatan
                    </span>
                </h2>
                <span class="link" style="color: #0ea5e9; font-size: 13px; font-weight: 700; background: #eff6ff; padding: 4px 10px; border-radius: 8px;">Terbaru</span>
            </div>
            <div class="agenda-list">
                @forelse($limitedAgendas as $agenda)
                @php
                    $shortDate = $agenda->tanggal;
                    $monthName = '';
                    try {
                        $d = \Carbon\Carbon::parse($agenda->tanggal);
                        $shortDate = $d->format('d');
                        $monthName = $d->translatedFormat('M');
                    } catch(\Exception $e) {}
                @endphp
                <div class="agenda-item"
                    data-title="{{ $agenda->judul }}"
                    data-date="{{ $agenda->tanggal }}"
                    data-raw-date="{{ $agenda->tanggal }}" 
                    data-desc="{{ $agenda->deskripsi }} (Bidang: {{ $agenda->bidang }})"
                    data-poster="https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=500&auto=format&fit=crop">
                    <!-- Bubble tanggal diposisikan persis di tengah secara vertikal -->
                    <div class="agenda-date-box">
                        <span style="font-size: 1.1rem; display: block; line-height: 1;">{{ $shortDate }}</span>
                        <span style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85;">{{ $monthName }}</span>
                    </div>
                    <!-- Thumbnail hanya menampilkan Judul dengan ukuran font dikecilkan pas agar tidak kepotong -->
                    <div class="agenda-content-box">
                        <h4>{{ $agenda->judul }}</h4>
                        <span class="agenda-hint">🔍 Klik untuk lihat detail</span>
                    </div>
                </div>
                @empty
                <div style="text-align: center; color: #64748b; padding: 30px; font-size: 13px;">
                    Belum ada agenda kegiatan saat ini.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- INTERAKTIF MAP -->
    <div id="map-section" class="fade-up" style="margin-bottom:48px; margin-top:30px; scroll-margin-top: 100px;">
        <div class="section-block-card" style="padding:28px;">
            <div class="section-header" style="margin-bottom: 20px;">
                <h2>
                    <span class="map-header-title">
                        📍 Peta Pasar Potensial Global
                    </span>
                </h2>
                <a href="#" class="link">Lihat Semua ➜</a>
            </div>

            <div id="world-map" style="margin-bottom: 24px; height: 420px; border-radius: 16px; z-index: 1; overflow: hidden;"></div>

            <!-- DAFTAR 5 NEGARA -->
            <div class="country-inner-box">
                <div class="country-item">
                    <span class="fi fi-cn flag"></span>
                    <h3>Tiongkok</h3>
                    <div class="badge-potensial">Potensial Tinggi</div>
                    <div class="currency">USD 3,12 Miliar</div>
                    <div class="growth-badge">▲ 14,5%</div>
                </div>
                <div class="country-item">
                    <span class="fi fi-jp flag"></span>
                    <h3>Jepang</h3>
                    <div class="badge-potensial">Potensial Tinggi</div>
                    <div class="currency">USD 2,34 Miliar</div>
                    <div class="growth-badge">▲ 12,3%</div>
                </div>
                <div class="country-item">
                    <span class="fi fi-us flag"></span>
                    <h3>Amerika Serikat</h3>
                    <div class="badge-potensial">Potensial Tinggi</div>
                    <div class="currency">USD 1,68 Miliar</div>
                    <div class="growth-badge">▲ 8,7%</div>
                </div>
                <div class="country-item">
                    <span class="fi fi-sg flag"></span>
                    <h3>Singapura</h3>
                    <div class="badge-potensial">Potensial Tinggi</div>
                    <div class="currency">USD 1,45 Miliar</div>
                    <div class="growth-badge">▲ 9,2%</div>
                </div>
                <div class="country-item">
                    <span class="fi fi-ae flag"></span>
                    <h3>Uni Emirat Arab</h3>
                    <div class="badge-potensial">Potensial Tinggi</div>
                    <div class="currency">USD 1,27 Miliar</div>
                    <div class="growth-badge">▲ 15,2%</div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- TOAST REMINDER POPUP -->
<div id="reminderToast" class="reminder-toast">
    <div class="toast-header">
        <span class="toast-icon">🔔</span>
        <strong>Pengingat Agenda</strong>
        <button id="closeToastBtn">&times;</button>
    </div>
    <div class="toast-body">
        <p>Jangan lewatkan! <b id="reminderAgendaTitle"></b> akan dilaksanakan pada <span id="reminderAgendaDate"></span>.</p>
    </div>
</div>

<!-- MODAL HTML -->
<div id="agendaModal" class="agenda-modal">
    <div class="agenda-modal-content">
        <span class="close-modal-btn" id="closeModalBtn">&times;</span>
        <img id="modalPosterImg" src="" alt="Poster Agenda" class="modal-poster-img" />
        <h3 id="modalAgendaTitle" class="modal-agenda-title">Judul Agenda</h3>
        <div id="modalAgendaDate" class="modal-agenda-date">Tanggal</div>
        <p id="modalAgendaDesc" class="modal-agenda-desc">Deskripsi lengkap agenda akan tampil di sini.</p>
    </div>
</div>
@endsection

@push('scripts')
<!-- LIBRARY SCRIPT UNTUK CHART & MAP -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- SCRIPT UTAMA -->
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ==========================================
        // 0. ANIMASI MUNCUL & COUNTER ANGKA
        // ==========================================
        function animateValue(id, start, end, duration, prefix = '', suffix = '') {
            const obj = document.getElementById(id);
            if (!obj) return;
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                let current = Math.floor(progress * (end - start) + start);

                obj.innerHTML = prefix + current.toLocaleString('id-ID') + suffix;

                if (progress < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    obj.innerHTML = prefix + end.toLocaleString('id-ID') + suffix;
                }
            };
            window.requestAnimationFrame(step);
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.transition = "all 0.8s cubic-bezier(0.16, 1, 0.3, 1)";
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';

                    if (entry.target.classList.contains('stats-grid')) {
                        animateValue("counter1", 0, 1240, 2000, "$ ", " Juta");
                        animateValue("counter2", 0, 980, 2000, "$ ", " Juta");
                        animateValue("counter3", 0, 260, 2000, "$ ", " Juta");
                    }
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });

        document.querySelectorAll('.fade-up').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            observer.observe(el);
        });

        // ==========================================
        // 1. INISIALISASI CHART.JS (WARNA DIPERBARUI)
        // ==========================================
        const monthLabelsFull = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

        const dummyData = {
            ekspor: {
                2022: { total: [140, 150, 165, 158, 172, 180, 190, 175, 200, 210, 205, 220], migas: [20, 22, 25, 23, 26, 28, 30, 27, 32, 35, 33, 36], nonMigas: [120, 128, 140, 135, 146, 152, 160, 148, 168, 175, 172, 184] },
                2023: { total: [155, 162, 178, 170, 185, 195, 205, 190, 215, 225, 220, 235], migas: [22, 23, 26, 25, 27, 29, 31, 28, 33, 34, 33, 35], nonMigas: [133, 139, 152, 145, 158, 166, 174, 162, 182, 191, 187, 200] },
                2024: { total: [150, 180, 210, 190, 240, 220, 280, 310, 290, 330, 350, 400], migas: [21, 25, 30, 27, 34, 31, 40, 44, 41, 47, 50, 58], nonMigas: [129, 155, 180, 163, 206, 189, 240, 266, 249, 283, 300, 342] },
                2025: { total: [160, 190, 225, 205, 255, 235, 300, 330, 310, 350, 375, 420], migas: [23, 27, 32, 29, 36, 33, 43, 47, 44, 50, 53, 60], nonMigas: [137, 163, 193, 176, 219, 202, 257, 283, 266, 300, 322, 360] },
                2026: { total: [175, 205, 240, 220, 270], migas: [25, 29, 34, 31, 38], nonMigas: [150, 176, 206, 189, 232] }
            },
            impor: {
                2022: { total: [110, 118, 130, 125, 140, 135, 150, 145, 160, 155, 165, 170], migas: [30, 32, 35, 34, 38, 36, 41, 39, 43, 42, 45, 46], nonMigas: [80, 86, 95, 91, 102, 99, 109, 106, 117, 113, 120, 124] },
                2023: { total: [120, 128, 140, 132, 148, 142, 158, 150, 168, 162, 172, 178], migas: [33, 35, 38, 36, 40, 39, 43, 41, 46, 44, 47, 48], nonMigas: [87, 93, 102, 96, 108, 103, 115, 109, 122, 118, 125, 130] },
                2024: { total: [125, 135, 148, 140, 158, 150, 168, 160, 178, 170, 182, 190], migas: [34, 37, 40, 38, 43, 41, 46, 44, 49, 46, 50, 52], nonMigas: [91, 98, 108, 102, 115, 109, 122, 116, 129, 124, 132, 138] },
                2025: { total: [130, 142, 155, 146, 165, 158, 175, 168, 185, 178, 190, 198], migas: [35, 39, 42, 40, 45, 43, 48, 46, 51, 49, 52, 54], nonMigas: [95, 103, 113, 106, 120, 115, 127, 122, 134, 129, 138, 144] },
                2026: { total: [138, 150, 162, 153, 172], migas: [38, 41, 44, 42, 47], nonMigas: [100, 109, 118, 111, 125] }
            },
            neraca: {
                2022: { total: [30, 32, 35, 33, 32, 45, 40, 30, 40, 55, 40, 50], migas: [-10, -10, -10, -11, -12, -8, -11, -12, -11, -7, -12, -10], nonMigas: [40, 42, 45, 44, 44, 53, 51, 42, 51, 62, 52, 60] },
                2023: { total: [35, 34, 38, 38, 37, 53, 47, 40, 47, 63, 48, 57], migas: [-11, -12, -12, -11, -13, -10, -12, -13, -13, -10, -14, -13], nonMigas: [46, 46, 50, 49, 50, 63, 59, 53, 60, 73, 62, 70] },
                2024: { total: [25, 45, 62, 50, 82, 70, 112, 150, 112, 160, 168, 210], migas: [-13, -12, -10, -11, -9, -10, -6, -5, -8, 1, 0, 6], nonMigas: [38, 57, 72, 61, 91, 80, 118, 155, 120, 159, 168, 204] },
                2025: { total: [30, 48, 70, 59, 90, 77, 125, 162, 125, 172, 185, 222], migas: [-12, -12, -10, -11, -9, -10, -5, -4, -7, 1, 1, 6], nonMigas: [42, 60, 80, 70, 99, 87, 130, 166, 132, 171, 184, 216] },
                2026: { total: [37, 55, 78, 67, 98], migas: [-13, -12, -10, -11, -9], nonMigas: [50, 67, 88, 78, 107] }
            }
        };

        const indikatorLabel = {
            ekspor: 'Nilai Ekspor',
            impor: 'Nilai Impor',
            neraca: 'Neraca Perdagangan'
        };

        const ctx = document.getElementById('monthlyChart');
        const indikatorSelect = document.getElementById('indikatorFilter');
        const yearSelect = document.getElementById('yearFilter');
        const chartTitleEl = document.getElementById('chartTitle');
        let monthlyChart = null;

        function renderChart() {
            if (!ctx || typeof Chart === 'undefined') return;
            const indikator = indikatorSelect ? indikatorSelect.value : 'ekspor';
            const tahun = yearSelect ? yearSelect.value : '2026';

            const dataObj = (dummyData[indikator] && dummyData[indikator][tahun]) || {
                total: [], migas: [], nonMigas: []
            };
            const labels = monthLabelsFull.slice(0, dataObj.total.length);

            if (chartTitleEl) chartTitleEl.textContent = indikatorLabel[indikator] || 'Nilai Ekspor';

            const canvasCtx = ctx.getContext('2d');
            
            // 🔴 Gradien Ungu Violet Modern untuk Total (Akan sangat kontras dengan Hijau dan Oranye)
            const gradientTotal = canvasCtx.createLinearGradient(0, 0, 0, 340);
            gradientTotal.addColorStop(0, 'rgba(139, 92, 246, 0.25)');
            gradientTotal.addColorStop(1, 'rgba(139, 92, 246, 0.0)');

            const datasetsConfig = [{
                    label: (indikatorLabel[indikator] || '') + ' Total',
                    data: dataObj.total,
                    borderColor: '#8b5cf6', // Ungu Violet Elegan
                    backgroundColor: gradientTotal,
                    borderWidth: 3.5,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#8b5cf6',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Non-Migas',
                    data: dataObj.nonMigas,
                    borderColor: '#10b981', // Hijau Zamrud (Kontras dengan Ungu)
                    backgroundColor: 'transparent',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#10b981',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: false,
                    tension: 0.4
                },
                {
                    label: 'Migas',
                    data: dataObj.migas,
                    borderColor: '#f59e0b', // Oranye Emas
                    backgroundColor: 'transparent',
                    borderWidth: 2.5,
                    borderDash: [6, 6],
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#f59e0b',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: false,
                    tension: 0.4
                }
            ];

            if (monthlyChart) {
                monthlyChart.data.labels = labels;
                monthlyChart.data.datasets = datasetsConfig;
                monthlyChart.update({ duration: 900, easing: 'easeInOutQuart' });
                return;
            }

            monthlyChart = new Chart(ctx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: datasetsConfig
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 1400,
                        easing: 'easeInOutQuart'
                    },
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                boxWidth: 16,
                                boxHeight: 16,
                                font: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    size: 12,
                                    weight: 700
                                },
                                usePointStyle: true,
                                padding: 24,
                                color: '#1e293b'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.95)',
                            titleFont: {
                                family: "'Plus Jakarta Sans', sans-serif",
                                size: 14,
                                weight: 700
                            },
                            bodyFont: {
                                family: "'Plus Jakarta Sans', sans-serif",
                                size: 12
                            },
                            padding: 14,
                            cornerRadius: 10,
                            usePointStyle: true,
                            boxPadding: 6
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            grid: {
                                color: 'rgba(226, 232, 240, 0.6)',
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    size: 11,
                                    weight: 500
                                },
                                color: '#64748b',
                                padding: 8
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    family: "'Plus Jakarta Sans', sans-serif",
                                    size: 11,
                                    weight: 500
                                },
                                color: '#64748b',
                                padding: 8
                            }
                        }
                    }
                }
            });
        }

        renderChart();
        if (indikatorSelect) indikatorSelect.addEventListener('change', renderChart);
        if (yearSelect) yearSelect.addEventListener('change', renderChart);

        // ==========================================
        // 2. INISIALISASI LEAFLET.JS (PETA)
        // ==========================================
        const mapContainer = document.getElementById('world-map');
        if (mapContainer && typeof L !== 'undefined') {
            const map = L.map('world-map', {
                zoomControl: false,
                scrollWheelZoom: false
            }).setView([25.0, 15.0], 2);

            L.control.zoom({
                position: 'bottomright'
            }).addTo(map);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://carto.com/attributions">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 19
            }).addTo(map);

            const createRadarIcon = () => {
                return L.divIcon({
                    className: 'custom-radar-icon',
                    html: '<div class="map-radar-marker"><div class="map-radar-dot"></div></div>',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                });
            };

            const marketData = [
                { coords: [35.8617, 104.1954], name: 'Tiongkok', value: 'USD 3,12 Miliar' },
                { coords: [36.2048, 138.2529], name: 'Jepang', value: 'USD 2,34 Miliar' },
                { coords: [37.0902, -95.7129], name: 'Amerika Serikat', value: 'USD 1,68 Miliar' },
                { coords: [1.3521, 103.8198], name: 'Singapura', value: 'USD 1,45 Miliar' },
                { coords: [23.4241, 53.8478], name: 'Uni Emirat Arab', value: 'USD 1,27 Miliar' }
            ];

            marketData.forEach(item => {
                L.marker(item.coords, { icon: createRadarIcon() })
                  .addTo(map)
                  .bindPopup(`<b>${item.name}</b>Nilai Ekspor: ${item.value}`);
            });
        }

        // ==========================================
        // 3. LOGIKA POPUP MODAL & REMINDER TOAST
        // ==========================================
        const agendaItems = document.querySelectorAll('.agenda-item');
        const modal = document.getElementById('agendaModal');
        const closeBtn = document.getElementById('closeModalBtn');
        const toast = document.getElementById('reminderToast');
        const closeToastBtn = document.getElementById('closeToastBtn');
        const reminderTitle = document.getElementById('reminderAgendaTitle');
        const reminderDate = document.getElementById('reminderAgendaDate');

        const modalImg = document.getElementById('modalPosterImg');
        const modalTitle = document.getElementById('modalAgendaTitle');
        const modalDate = document.getElementById('modalAgendaDate');
        const modalDesc = document.getElementById('modalAgendaDesc');

        let closestAgenda = null;
        let minDiff = Infinity;
        const now = new Date();
        now.setHours(0,0,0,0);

        agendaItems.forEach(item => {
            item.addEventListener('click', function() {
                modalTitle.textContent = this.getAttribute('data-title');
                modalDate.textContent = this.getAttribute('data-date');
                modalDesc.textContent = this.getAttribute('data-desc');
                modalImg.src = this.getAttribute('data-poster');

                modal.style.display = 'flex';
                setTimeout(() => {
                    modal.classList.add('show');
                }, 10);
            });

            const rawDateStr = item.getAttribute('data-raw-date');
            if (rawDateStr) {
                const agendaDate = new Date(rawDateStr);
                agendaDate.setHours(0,0,0,0);
                const diffTime = agendaDate - now;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                if (diffDays >= 0 && diffDays <= 7) {
                    if (diffDays < minDiff) {
                        minDiff = diffDays;
                        const dateBoxText = item.querySelector('.agenda-date-box').innerText.replace(/\n/g, ' ');
                        closestAgenda = {
                            title: item.getAttribute('data-title'),
                            dateFormatted: dateBoxText
                        };
                    }
                }
            }
        });

        if (closestAgenda) {
            reminderTitle.textContent = closestAgenda.title;
            reminderDate.textContent = closestAgenda.dateFormatted;
            setTimeout(() => {
                toast.classList.add('show');
            }, 2000);
        }

        if (closeToastBtn) {
            closeToastBtn.addEventListener('click', () => {
                toast.classList.remove('show');
            });
        }

        function closeModal() {
            modal.classList.remove('show');
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
        }

        if (closeBtn) closeBtn.addEventListener('click', closeModal);

        window.addEventListener('click', function(event) {
            if (event.target == modal) {
                closeModal();
            }
        });
    });
</script>

<!-- Script cadangan dari public/js -->
<script src="{{ asset('js/script.js') }}"></script>
@endpush