@extends('layouts.master')

@section('title', 'Jatim Melesat - Ekosistem Ekspor')

@push('styles')
<!-- 🟢 GOOGLE FONTS & LEAFLET -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- CSRF TOKEN UNTUK AJAX -->
<meta name="csrf-token" content="{{ csrf_token() }}">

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
        font-size: 15px;
        font-weight: 400;
        color: #ffffff;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 16px;
        display: inline-block;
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
        color: #cbd5e1;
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
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        padding: 8px 24px;
        border-radius: 50px;
        color: #f8fafc;
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        transition: all 0.4s ease;
    }

    .tag-item:hover {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    /* === BUTTONS ELEGAN === */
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
        letter-spacing: 0.5px;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-primary-glow {
        background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%);
        color: #ffffff;
        font-weight: 600;
        box-shadow: 0 8px 25px -5px rgba(234, 88, 12, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-primary-glow:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px -5px rgba(234, 88, 12, 0.6);
        color: #ffffff;
    }

    /* === STATS GRID === */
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
        width: 48px; 
        height: 48px; 
        border-radius: 12px; 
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
    
    .stat-card .trend-down {
        color: #ef4444;
        background: rgba(239, 68, 68, 0.1);
    }

    .stat-card .trend-neutral {
        color: #64748b;
        background: rgba(100, 116, 139, 0.1);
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

    /* === ANIMATED MAP TITLE & STYLING === */
    @keyframes mapTitleGlow {
        0%, 100% { text-shadow: 0 0 4px rgba(14, 165, 233, 0.15); }
        50% { text-shadow: 0 0 10px rgba(14, 165, 233, 0.35); }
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
        bottom: 110px; 
        right: 40px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25), 0 0 0 1px rgba(226, 232, 240, 0.5);
        width: 380px;
        z-index: 999998;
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

    /* === MODAL POSTER AGENDA STYLES (DIPERBARUI) === */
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
        width: 90%;
        max-width: 450px;
        max-height: 85vh; /* Cegah bablas ke bawah layar */
        position: relative;
        transform: scale(0.8) translateY(20px);
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        display: flex;
        flex-direction: column;
        overflow: hidden; /* Potong sudut gambar mengikuti border-radius */
    }

    .agenda-modal.show .agenda-modal-content {
        transform: scale(1) translateY(0);
    }

    /* Tombol Close Modern & Melayang */
    .close-modal-btn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: rgba(15, 23, 42, 0.5);
        color: #ffffff;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: bold;
        cursor: pointer;
        line-height: 1;
        transition: all 0.2s;
        z-index: 10;
        backdrop-filter: blur(4px);
    }

    .close-modal-btn:hover {
        background: #ef4444;
        transform: scale(1.1);
    }

    .modal-poster-img {
        width: 100%;
        height: 220px; /* Tinggi gambar dibuat statis agar rapi */
        object-fit: cover;
        flex-shrink: 0;
    }

    /* Area Teks yang Bisa di-Scroll */
    .modal-scroll-area {
        padding: 24px 28px;
        overflow-y: auto;
    }

    /* Modifikasi Scrollbar agar lebih tipis */
    .modal-scroll-area::-webkit-scrollbar {
        width: 6px;
    }
    .modal-scroll-area::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    .modal-agenda-title {
        font-size: 1.15rem; /* Disesuaikan agar judul panjang tidak penuh */
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        line-height: 1.4;
    }

    .modal-agenda-date {
        display: inline-block;
        background: #eff6ff;
        color: #2563eb;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .modal-agenda-desc {
        font-size: 0.95rem;
        color: #475569;
        line-height: 1.6;
        text-align: justify;
    }

    /* === DROPDOWN KUSTOM === */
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

    .country-item .jumlah-produk {
        font-size: 0.9rem;
        font-weight: 700;
        color: #7c3aed;
        margin-bottom: 6px;
        letter-spacing: -0.2px;
    }

    /* =========================================================
       🤖 FLOATING CHATBOT BUTTON (DYNAMIC PILL AESTHETIC)
       ========================================================= */
    .modern-chatbot-btn {
        position: fixed; 
        bottom: 30px; 
        right: 30px; 
        display: flex; 
        align-items: center; 
        justify-content: flex-start;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 50px; 
        width: 64px; 
        height: 64px;
        padding: 0 16px;
        box-shadow: 0 15px 35px -5px rgba(15, 23, 42, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.1);
        cursor: pointer; 
        z-index: 999999;
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        overflow: hidden;
        animation: floatIdle 3s ease-in-out infinite;
    }

    .modern-chatbot-btn.hide {
        transform: scale(0);
        opacity: 0;
        pointer-events: none;
    }

    @keyframes floatIdle {
        0% { transform: translateY(0); box-shadow: 0 15px 35px -5px rgba(15, 23, 42, 0.3); }
        50% { transform: translateY(-6px); box-shadow: 0 20px 40px -5px rgba(245, 158, 11, 0.3); }
        100% { transform: translateY(0); box-shadow: 0 15px 35px -5px rgba(15, 23, 42, 0.3); }
    }

    /* Efek memanjang saat di-hover */
    .modern-chatbot-btn:hover {
        animation-play-state: paused;
        width: 295px; 
        background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%); 
        box-shadow: 0 20px 40px rgba(234, 88, 12, 0.4);
    }

    .modern-chatbot-btn svg {
        min-width: 32px;
        min-height: 32px;
        color: #fbbf24; 
        transition: all 0.4s ease;
    }

    .modern-chatbot-btn:hover svg {
        color: #ffffff; 
        transform: rotate(-10deg) scale(1.1);
    }

    .chatbot-hover-text {
        color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 700;
        font-size: 13px;
        white-space: nowrap;
        opacity: 0;
        transform: translateX(15px);
        transition: all 0.3s ease;
        margin-left: 12px;
    }

    .modern-chatbot-btn:hover .chatbot-hover-text {
        opacity: 1;
        transform: translateX(0);
    }

    .modern-chatbot-btn:active {
        animation: none;
        transform: scale(0.95);
    }

    /* =========================================================
       💬 JENDELA CHAT ELEGAN (PREMIUM REDESIGN)
       ========================================================= */
    .chat-window {
        position: fixed; bottom: 30px; right: 30px; 
        width: 350px; height: 500px; 
        background: #ffffff; border-radius: 24px; 
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.3), 0 0 0 1px rgba(226, 232, 240, 0.5);
        display: flex; flex-direction: column; z-index: 999999;
        transform: scale(0.9) translateY(20px); opacity: 0; visibility: hidden;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); overflow: hidden;
    }
    .chat-window.show { transform: scale(1) translateY(0); opacity: 1; visibility: visible; }
    
    .chat-header {
        background: #0f172a; 
        padding: 18px 20px; color: white; display: flex; justify-content: space-between; align-items: center;
        border-bottom: 4px solid #ea580c; 
        border-radius: 24px 24px 0 0;
    }
    .chat-header-info { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 14.5px; letter-spacing: 0.3px; }
    .chat-header-info svg { color: #f59e0b; }
    
    .chat-close-btn { 
        background: rgba(255,255,255,0.1); border: none; color: white; width: 28px; height: 28px; 
        border-radius: 50%; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center;
        transition: background 0.2s;
    }
    .chat-close-btn:hover { background: rgba(239, 68, 68, 0.9); }
    
    .chat-body { 
        flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 14px; 
        background: #f8fafc;
    }
    .chat-message { 
        max-width: 85%; padding: 12px 16px; font-size: 12.5px; line-height: 1.5; 
        word-wrap: break-word; 
    }
    .message-ai { 
        background: #ffffff; border: 1px solid #e2e8f0; align-self: flex-start; 
        color: #1e293b; border-radius: 16px 16px 16px 4px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .message-human { 
        background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%); color: white; 
        align-self: flex-end; border-radius: 16px 16px 4px 16px;
        box-shadow: 0 4px 12px rgba(234, 88, 12, 0.2);
    }

    /* =========================================================
       🛠️ CSS TAMBAHAN UNTUK RENDER MARKDOWN/HTML CHATBOT
       ========================================================= */
    .chat-message p { margin: 0 0 8px 0; }
    .chat-message p:last-child { margin-bottom: 0; }
    .chat-message strong, .chat-message b { color: #ea580c; font-weight: 800; }
    .chat-message ul, .chat-message ol { margin: 8px 0; padding-left: 20px; }
    .chat-message li { margin-bottom: 4px; }
    .chat-message a { color: #3b82f6; text-decoration: underline; font-weight: 600; }
    .message-human p, .message-human strong, .message-human b { color: #ffffff; }

    /* ANIMASI TYPING DOTS (MENUNGGU RESPON AI) */
    .typing-dots {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 4px 0;
    }
    .typing-dots span {
        width: 6px;
        height: 6px;
        background-color: #94a3b8;
        border-radius: 50%;
        animation: typingBlink 1.4s infinite ease-in-out both;
    }
    .typing-dots span:nth-child(1) { animation-delay: 0s; }
    .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
    .typing-dots span:nth-child(3) { animation-delay: 0.4s; }

    @keyframes typingBlink {
        0%, 80%, 100% { opacity: 0.3; transform: scale(0.8); }
        40% { opacity: 1; transform: scale(1.2); }
    }
    
    /* TEMPLATE PERTANYAAN (SUGGESTIONS) */
    .chat-suggestions {
        display: flex; flex-wrap: nowrap; gap: 8px; padding: 12px 16px; 
        background: #ffffff; overflow-x: auto; border-top: 1px solid #f1f5f9;
    }
    .chat-suggestions::-webkit-scrollbar { display: none; }
    .suggestion-btn {
        background: #fff7ed; color: #ea580c; border: 1px solid #fed7aa;
        padding: 6px 14px; border-radius: 50px; font-size: 11px; font-weight: 600; 
        cursor: pointer; transition: all 0.2s; white-space: nowrap; flex-shrink: 0;
    }
    .suggestion-btn:hover { background: #ffedd5; color: #c2410c; border-color: #fdba74; }

    .chat-input-area { 
        display: flex; padding: 12px 16px; background: white; 
        gap: 10px; align-items: center; padding-bottom: 16px;
    }
    .chat-input-area input { 
        flex: 1; background: #f1f5f9; border: 1px solid transparent; border-radius: 50px; 
        padding: 10px 16px; font-size: 12.5px; outline: none; transition: all 0.2s; font-family: inherit; color: #0f172a;
    }
    .chat-input-area input:focus { background: #ffffff; border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1); }
    .chat-input-area input::placeholder { color: #94a3b8; }
    
    .chat-input-area button { 
        background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%); border: none; color: white; width: 38px; height: 38px; 
        border-radius: 50%; display: flex; justify-content: center; align-items: center; 
        cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); flex-shrink:0;
    }
    .chat-input-area button:hover { transform: scale(1.05) rotate(-10deg); box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3); }
</style>
@endpush

@section('content')
<!-- ===== HERO SECTION ===== -->
<section class="hero-section">
   <div class="hero-video-wrap">
    <!-- Gambar utama sebagai pengganti elemen video -->
    <img id="heroWebpPlayer" 
         src="{{ asset('images/vidio_000/vidio_000.webp') }}" 
         alt="Hero Video WebP" 
         style="width: 100%; height: 100%; object-fit: cover;">
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const totalFrames = 246; // dari 000 hingga 245
        let currentFrame = 0;
        const fps = 24; // Kecepatan pemutaran standar video
        const baseUrl = "{{ asset('images/vidio_000/vidio_') }}";
        const imgElement = document.getElementById('heroWebpPlayer');

        // Preload gambar ke memori browser agar animasi berjalan mulus tanpa patah-patah
        const preloadedImages = [];
        for (let i = 0; i < totalFrames; i++) {
            const frameNum = String(i).padStart(3, '0');
            const img = new Image();
            img.src = `${baseUrl}${frameNum}.webp`;
            preloadedImages.push(img);
        }

        // Loop pemutaran otomatis (Autoplay & Loop)
        setInterval(() => {
            currentFrame = (currentFrame + 1) % totalFrames;
            const frameNum = String(currentFrame).padStart(3, '0');
            imgElement.src = `${baseUrl}${frameNum}.webp`;
        }, 1000 / fps);
    });
</script>

    <div class="hero-overlay-dark"></div>

    <div class="container hero-container">
        <div class="modern-hero">
            <span class="hero-top-text">Portal Ekspor Terpadu Jawa Timur</span>
            <h1 class="hero-title">JATIM <span class="text-gradient">MELESAT</span></h1>
            <p class="hero-subtitle">
                Akselerasi produk lokal menembus pasar internasional. Kami menghadirkan ekosistem ekspor digital yang terintegrasi, aman, dan berdaya saing global.
            </p>
            <div class="tags modern-tags">
                <span class="tag-item">Jangkauan Global</span>
                <span class="tag-item">Solusi Digital</span>
                <span class="tag-item">Kolaborasi B2B</span>
            </div>
            <div class="btn-group modern-btn-group">
                <a href="#map-section" class="btn-modern btn-primary-glow">
                    Jelajahi Peluang Pasar
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===== WRAPPER KONTEN UTAMA ===== -->
<div class="container wrapper" style="padding-bottom: 50px; position: relative; z-index: 10; margin-top: -40px;">

    <!-- STATS -->
    @php
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei',
            6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober',
            11 => 'November', 12 => 'Desember',
        ];
        $captionText = $latestYear && $latestMonth
            ? 'Data per-' . ($namaBulan[$latestMonth] ?? '') . ' ' . $latestYear
            : 'Data belum tersedia';

        $statCard = function ($category) use ($exportStats, $captionText) {
            $stats = $exportStats[$category] ?? null;
            $growth = $stats['growth'] ?? null;

            if ($growth === null) {
                $class = 'trend trend-neutral';
                $arrow = '';
                $growthText = 'Data pembanding belum tersedia';
            } elseif ($growth >= 0) {
                $class = 'trend trend-up';
                $arrow = '▲';
                $growthText = number_format(abs($growth), 1, ',', '.') . '%';
            } else {
                $class = 'trend trend-down';
                $arrow = '▼';
                $growthText = number_format(abs($growth), 1, ',', '.') . '%';
            }

            return [
                'class' => $class,
                'arrow' => $arrow,
                'growthText' => $growthText,
                'value' => (int) round($stats['current'] ?? 0),
            ];
        };

        $totalCard = $statCard('total');
        $migasCard = $statCard('migas');
        $nonMigasCard = $statCard('non_migas');
    @endphp

    <div class="stats-grid fade-up">
        <!-- 🟢 KARTU 1: Data Ekspor -->
        <div class="stat-card">
            <div class="icon-shape bg-green-3d">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 3v6"></path><path d="M21 3h-6"></path><path d="M10 14L21 3"></path><path d="M14 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h9"></path>
                </svg>
            </div>
            <div class="stat-info">
                <div class="title">Data Ekspor {{ $latestYear }}</div>
                <div class="value" id="counter1">0</div>
                <div class="{{ $totalCard['class'] }}">{{ $totalCard['arrow'] }} {{ $totalCard['growthText'] }} <span>{{ $captionText }}</span></div>
            </div>
        </div>

        <!-- 🟢 KARTU 2: Migas -->
        <div class="stat-card">
            <div class="icon-shape bg-purple-3d">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h6"></path><path d="M3 21v-6"></path><path d="M14 10L3 21"></path><path d="M10 3h9a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-9"></path>
                </svg>
            </div>
            <div class="stat-info">
                <div class="title">Migas {{ $latestYear }}</div>
                <div class="value" id="counter2">0</div>
                <div class="{{ $migasCard['class'] }}">{{ $migasCard['arrow'] }} {{ $migasCard['growthText'] }} <span>{{ $captionText }}</span></div>
            </div>
        </div>

        <!-- 🟢 KARTU 3: Non Migas -->
        <div class="stat-card">
            <div class="icon-shape bg-blue-3d">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v18"></path><path d="M3 7h18"></path><path d="M4.5 7l2 10h11l2-10"></path>
                </svg>
            </div>
            <div class="stat-info">
                <div class="title">Non Migas {{ $latestYear }}</div>
                <div class="value" id="counter3">0</div>
                <div class="{{ $nonMigasCard['class'] }}">{{ $nonMigasCard['arrow'] }} {{ $nonMigasCard['growthText'] }} <span>{{ $captionText }}</span></div>
            </div>
        </div>
    </div>

    <!-- DOUBLE GRID: GRAFIK + AGENDA -->
    <div class="double-grid fade-up" style="margin-top: 30px;">
        <div class="section-block-card">
            <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
                <h2 style="margin: 0;">
                    <span class="animated-chart-title">
                        📊 <span id="chartTitle">Data Ekspor</span>
                    </span>
                </h2>
                <div class="chart-controls">
                    <div class="custom-select-wrapper">
                        <select id="yearFilter" class="year-filter">
                            @foreach ($years as $year)
                                <option value="{{ $year }}" {{ $year == $latestYear ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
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
                    <div class="agenda-date-box">
                        <span style="font-size: 1.1rem; display: block; line-height: 1;">{{ $shortDate }}</span>
                        <span style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85;">{{ $monthName }}</span>
                    </div>
                    <div class="agenda-content-box">
                        <h4>{{ $agenda->judul }}</h4>
                        <span class="agenda-hint">Klik untuk lihat detail</span>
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
                        Peta Pasar Potensial Global
                    </span>
                </h2>
                <a href="#" class="link">Lihat Semua ➜</a>
            </div>

            <div id="world-map" style="margin-bottom: 24px; height: 420px; border-radius: 16px; z-index: 1; overflow: hidden;"></div>

            <!-- DAFTAR NEGARA -->
            <div class="country-inner-box">
                @foreach ($topNegaraExport as $index => $negara)
                    <div class="country-item @if($index === 0) active @endif">
                        <span class="fi fi-{{ strtolower($negara['kode_alpha2']) }} flag"></span>
                        <h3>{{ $negara['nama_negara_id'] }}</h3>
                        <div class="badge-potensial">Potensial Tinggi</div>
                        <div class="jumlah-produk">{{ $negara['jumlah_produk'] }} Komoditas</div>
                    </div>
                @endforeach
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

<!-- MODAL HTML (DIPERBARUI UNTUK MENCEGAH BABLAS) -->
<div id="agendaModal" class="agenda-modal">
    <div class="agenda-modal-content">
        <!-- Tombol Close Melayang di atas gambar -->
        <span class="close-modal-btn" id="closeModalBtn">&times;</span>
        
        <!-- Gambar menjadi Header Modal -->
        <img id="modalPosterImg" src="" alt="Poster Agenda" class="modal-poster-img" />
        
        <!-- Area Scroll Khusus Teks -->
        <div class="modal-scroll-area">
            <div id="modalAgendaDate" class="modal-agenda-date">Tanggal</div>
            <h3 id="modalAgendaTitle" class="modal-agenda-title">Judul Agenda</h3>
            <p id="modalAgendaDesc" class="modal-agenda-desc">Deskripsi lengkap agenda akan tampil di sini.</p>
        </div>
    </div>
</div>

<!-- ===== TOMBOL FLOATING CHATBOT (DYNAMIC PILL AESTHETIC) ===== -->
<div class="modern-chatbot-btn" onclick="toggleChatWindow()">
    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
        <path d="M9 12h.01"></path>
        <path d="M15 12h.01"></path>
    </svg>
    <span class="chatbot-hover-text"> Konsul ekspor? Tanya Min-Dag aja</span>
</div>

<!-- ===== JENDELA CHATBOT INTERAKTIF (DENGAN DUKUNGAN API REAL-TIME) ===== -->
<div class="chat-window" id="chatWindow">
    <div class="chat-header">
        <div class="chat-header-info">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="10" rx="2" ry="2"></rect>
                <circle cx="12" cy="5" r="2"></circle>
                <path d="M12 7v4"></path>
                <line x1="8" y1="16" x2="8.01" y2="16" stroke-width="3"></line>
                <line x1="16" y1="16" x2="16.01" y2="16" stroke-width="3"></line>
            </svg>
            <span>AI Assistant Ekspor</span>
        </div>
        <button class="chat-close-btn" onclick="toggleChatWindow()">&times;</button>
    </div>
    
    <div class="chat-body" id="chatBody">
        <div class="chat-message message-ai">
            Halo! Saya AI Assistant Jatim Melesat. Ada yang bisa saya bantu terkait informasi dan potensi ekspor Jawa Timur?
        </div>
    </div>
    
    <!-- TEMPLATE 5 PERTANYAAN -->
    <div class="chat-suggestions">
        <button class="suggestion-btn" onclick="askQuestion('Syarat Ekspor')">Syarat Ekspor</button>
        <button class="suggestion-btn" onclick="askQuestion('Komoditas Unggulan')">Komoditas Unggulan</button>
        <button class="suggestion-btn" onclick="askQuestion('Cek HS Code')">Cek HS Code</button>
    </div>

    <div class="chat-input-area">
        <input type="text" id="chatInput" placeholder="Ketik pertanyaan..." onkeypress="handleChatKeyPress(event)">
        <button onclick="sendChatMessage()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="22" y1="2" x2="11" y2="13"></line>
                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
            </svg>
        </button>
    </div>
</div>

@endsection

@push('scripts')
<!-- LIBRARY SCRIPT UNTUK CHART & MAP -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<!-- LIBRARY MARKED.JS UNTUK RENDER MARKDOWN/HTML CHATBOT -->
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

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
                        animateValue("counter1", 0, {{ (int) round($totalCard['value'] ?? 0) }}, 2000, "$ ", " Juta");
                        animateValue("counter2", 0, {{ (int) round($migasCard['value'] ?? 0) }}, 2000, "$ ", " Juta");
                        animateValue("counter3", 0, {{ (int) round($nonMigasCard['value'] ?? 0) }}, 2000, "$ ", " Juta");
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
        // 1. INISIALISASI CHART.JS
        // ==========================================
        const monthLabelsFull = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

        const allYearsData = @json($allYearsChartData);

        const indikatorLabel = {
            total: 'Data Ekspor',
            non_migas: 'Data Ekspor (Non Migas)',
            migas: 'Data Ekspor (Migas)'
        };

        const ctx = document.getElementById('monthlyChart');
        const indikatorSelect = document.getElementById('indikatorFilter');
        const yearSelect = document.getElementById('yearFilter');
        const chartTitleEl = document.getElementById('chartTitle');
        let monthlyChart = null;

        function renderChart() {
            if (!ctx || typeof Chart === 'undefined') return;
            const indikator = indikatorSelect ? indikatorSelect.value : 'total';
            const tahun = yearSelect ? yearSelect.value : '{{ $latestYear }}';

            const yearData = allYearsData[tahun] || { labels: [], datasets: { total: [], migas: [], non_migas: [] } };
            const baseData = {
                total: yearData.datasets.total || [],
                migas: yearData.datasets.migas || [],
                nonMigas: yearData.datasets.non_migas || []
            };
            const labels = yearData.labels.map(bulan => monthLabelsFull[bulan - 1]);

            if (chartTitleEl) chartTitleEl.textContent = indikatorLabel[indikator] || 'Data Ekspor';

            const canvasCtx = ctx.getContext('2d');
            
            const gradientTotal = canvasCtx.createLinearGradient(0, 0, 0, 340);
            gradientTotal.addColorStop(0, 'rgba(139, 92, 246, 0.25)');
            gradientTotal.addColorStop(1, 'rgba(139, 92, 246, 0.0)');

            let datasetsConfig = [];

            if (indikator === 'total') {
                datasetsConfig = [
                    {
                        label: 'Total Ekspor',
                        data: baseData.total,
                        borderColor: '#8b5cf6',
                        backgroundColor: gradientTotal,
                        borderWidth: 3.5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#8b5cf6',
                        pointBorderWidth: 2, pointRadius: 5, pointHoverRadius: 7,
                        fill: true, tension: 0.4
                    },
                    {
                        label: 'Non-Migas',
                        data: baseData.nonMigas,
                        borderColor: '#10b981',
                        backgroundColor: 'transparent',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#10b981',
                        pointBorderWidth: 2, pointRadius: 4, pointHoverRadius: 6,
                        fill: false, tension: 0.4
                    },
                    {
                        label: 'Migas',
                        data: baseData.migas,
                        borderColor: '#ef4444',
                        backgroundColor: 'transparent',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#ef4444',
                        pointBorderWidth: 2, pointRadius: 4, pointHoverRadius: 6,
                        fill: false, tension: 0.4
                    }
                ];
            } else if (indikator === 'non_migas') {
                datasetsConfig = [
                    {
                        label: 'Data Ekspor (Non Migas)',
                        data: baseData.nonMigas,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.15)',
                        borderWidth: 3.5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#10b981',
                        pointBorderWidth: 2, pointRadius: 5, pointHoverRadius: 7,
                        fill: true, tension: 0.4
                    }
                ];
            } else if (indikator === 'migas') {
                datasetsConfig = [
                    {
                        label: 'Data Ekspor (Migas)',
                        data: baseData.migas,
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.15)',
                        borderWidth: 3.5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#ef4444',
                        pointBorderWidth: 2, pointRadius: 5, pointHoverRadius: 7,
                        fill: true, tension: 0.4
                    }
                ];
            }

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

            const createFlagIcon = (countryCode) => {
                return L.divIcon({
                    html: `<span class="fi fi-${countryCode}" style="font-size:28px; display:inline-block; border-radius:3px; box-shadow:0 4px 10px rgba(0,0,0,0.25); border:1.5px solid #ffffff;"></span>`,
                    iconSize: [28, 21],
                    iconAnchor: [14, 10],
                    popupAnchor: [0, -14],
                    className: ''
                });
            };

            const topNegaraExportData = @json($topNegaraExport);
            const marketData = topNegaraExportData.map(negara => ({
                coords: [negara.lat, negara.lng],
                name: negara.nama_negara_id,
                value: negara.jumlah_produk + ' Komoditas',
                countryCode: negara.kode_alpha2.toLowerCase()
            }));

            marketData.forEach(item => {
                L.marker(item.coords, { icon: createFlagIcon(item.countryCode) })
                  .addTo(map)
                  .bindPopup(`<b>${item.name}</b>Jumlah Komoditas: ${item.value}`);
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

        // ==========================================
        // 🤖 INTEGRASI CHATBOT AI INTERAKTIF (REAL API)
        // ==========================================
        window.toggleChatWindow = function() {
            const chatWindow = document.getElementById('chatWindow');
            const floatingBtn = document.querySelector('.modern-chatbot-btn');
            
            chatWindow.classList.toggle('show');
            floatingBtn.classList.toggle('hide'); 
        }

        window.handleChatKeyPress = function(e) {
            if (e.key === 'Enter') sendChatMessage();
        }

        window.askQuestion = function(questionText) {
            const input = document.getElementById('chatInput');
            input.value = questionText;
            sendChatMessage();
        }

        window.sendChatMessage = async function() {
            const input = document.getElementById('chatInput');
            const text = input.value.trim();
            if (!text) return;

            // 1. Tampilkan pesan user ke layar
            appendMessage('human', text);
            input.value = '';

            // 2. Tampilkan animasi "Typing Indicator"
            const typingId = showTypingIndicator();

            try {
                // 3. Kirim permintaan via AJAX ke backend Laravel (MENGGUNAKAN RELATIVE ROUTE)
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const response = await fetch("{{ route('chatbot.ask', [], false) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken || '',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ message: text })
                });

                const data = await response.json();
                removeTypingIndicator(typingId);

                if (data && data.reply) {
                    appendMessage('ai', data.reply);
                } else {
                    showFallbackMessage(text);
                }

            } catch (error) {
                console.error("Chatbot API Error:", error);
                removeTypingIndicator(typingId);
                showFallbackMessage(text);
            }
        }

        function showTypingIndicator() {
            const id = 'typing-' + Date.now();
            const typingHTML = `
                <div class="typing-dots">
                    <span></span><span></span><span></span>
                </div>
            `;
            const chatBody = document.getElementById('chatBody');
            const msgDiv = document.createElement('div');
            msgDiv.className = `chat-message message-ai`;
            msgDiv.id = id;
            msgDiv.innerHTML = typingHTML;
            chatBody.appendChild(msgDiv);
            chatBody.scrollTop = chatBody.scrollHeight;
            return id;
        }

        function removeTypingIndicator(id) {
            const el = document.getElementById(id);
            if (el) el.remove();
        }

        function showFallbackMessage(userText) {
            const waNumber = '6281234567890'; 
            const waMessage = 'Halo CS Jatim Melesat, saya butuh bantuan terkait: ' + userText;
            const waLink = `https://wa.me/${waNumber}?text=${encodeURIComponent(waMessage)}`;
            
            const fallbackHTML = `
                Maaf, terjadi kendala saat terhubung ke server AI.<br><br>
                Silakan hubungi tim Customer Service kami melalui WhatsApp:<br><br>
                <a href="${waLink}" target="_blank" style="display:inline-flex; align-items:center; gap:6px; background:linear-gradient(135deg, #25D366 0%, #128C7E 100%); color:white; padding:8px 14px; border-radius:8px; text-decoration:none; font-weight:700; font-size:12px; box-shadow:0 4px 10px rgba(37, 211, 102, 0.3); margin-top:4px;">
                    💬 Chat WhatsApp CS
                </a>
            `;
            appendMessage('ai', fallbackHTML);
        }

        // ==========================================
        // 🛠️ FUNGSI PEMBANTU UNTUK RENDER HTML/MARKDOWN
        // ==========================================
        function decodeHTML(html) {
            var txt = document.createElement("textarea");
            txt.innerHTML = html;
            return txt.value;
        }

        function appendMessage(sender, text) {
            const chatBody = document.getElementById('chatBody');
            const msgDiv = document.createElement('div');
            msgDiv.className = `chat-message message-${sender}`;
            
            // Lakukan decoding terlebih dahulu untuk menghindari HTML Entity (misal &lt; menjadi <)
            let cleanText = decodeHTML(text);

            // Cek apakah pesan berasal dari AI dan library Marked.js sudah ter-load
            if (sender === 'ai' && typeof marked !== 'undefined') {
                // Menghilangkan bungkus blok tag HTML (```html ... ```) jika AI memberikannya
                cleanText = cleanText.replace(/```html\n?/g, '').replace(/```\n?/g, '');
                
                // Konversi Markdown menjadi elemen HTML
                msgDiv.innerHTML = marked.parse(cleanText);
            } else {
                // Jika dari user (human), atau jika marked tidak ditemukan, render teks aslinya
                msgDiv.innerHTML = cleanText;
            }
            
            chatBody.appendChild(msgDiv);
            chatBody.scrollTop = chatBody.scrollHeight;
        }
    });
</script>
@endpush