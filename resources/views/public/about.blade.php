@extends('layouts.master')

@section('title', 'Tentang Kami - Jatim Melesat')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    html {
        scroll-behavior: smooth;
    }

    .about-page {
        --about-navy: #070d1a;
        --about-blue: #38bdf8;
        --about-gold: #fbbf24;
        --about-slate: #94a3b8;
        overflow: hidden;
        background: var(--about-navy);
        color: #f8fafc;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    #tentang-program {
        scroll-margin-top: 88px;
    }

    .about-page * {
        box-sizing: border-box;
    }

    .about-container {
        width: min(1180px, calc(100% - 40px));
        margin: 0 auto;
    }

    .about-hero {
        position: relative;
        min-height: 760px;
        display: flex;
        align-items: center;
        padding: 150px 0 90px;
        background:
            radial-gradient(circle at 76% 45%, rgba(37, 99, 235, 0.22), transparent 32%),
            radial-gradient(circle at 12% 22%, rgba(56, 189, 248, 0.08), transparent 28%),
            linear-gradient(145deg, #050914 0%, #0a1327 56%, #071329 100%);
    }

    .about-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        opacity: 0.15;
        background-image:
            linear-gradient(rgba(148, 163, 184, 0.12) 1px, transparent 1px),
            linear-gradient(90deg, rgba(148, 163, 184, 0.12) 1px, transparent 1px);
        background-size: 70px 70px;
        -webkit-mask-image: linear-gradient(to bottom, black, transparent 82%);
        mask-image: linear-gradient(to bottom, black, transparent 82%);
    }

    .about-hero-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(420px, 0.9fr);
        gap: 54px;
        align-items: center;
    }

    .about-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 14px;
        border: 1px solid rgba(56, 189, 248, 0.3);
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.08);
        color: #bae6fd;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .about-eyebrow::before {
        content: '';
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--about-gold);
        box-shadow: 0 0 14px var(--about-gold);
    }

    .about-hero h1 {
        max-width: 750px;
        margin: 24px 0 22px;
        font-size: clamp(3.1rem, 6.2vw, 6.3rem);
        line-height: 0.98;
        letter-spacing: -0.065em;
        text-wrap: balance;
    }

    .about-hero h1 span {
        color: transparent;
        background: linear-gradient(90deg, var(--about-blue), #60a5fa 54%, var(--about-gold));
        background-clip: text;
        -webkit-background-clip: text;
    }

    .about-hero-copy {
        max-width: 660px;
        margin: 0;
        color: #cbd5e1;
        font-size: clamp(1rem, 1.5vw, 1.15rem);
        line-height: 1.8;
    }

    .about-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 32px;
    }

    .about-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 50px;
        padding: 0 22px;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 800;
        text-decoration: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .about-button:hover {
        transform: translateY(-3px);
    }

    .about-button .fa-arrow-right {
        transition: transform 0.25s ease;
    }

    .about-button:hover .fa-arrow-right {
        transform: translateX(6px);
    }

    .about-button-primary {
        background: linear-gradient(135deg, var(--about-gold), #f59e0b);
        color: #0f172a;
        box-shadow: 0 12px 32px rgba(245, 158, 11, 0.22);
    }

    .about-button-secondary {
        border: 1px solid rgba(148, 163, 184, 0.3);
        background: rgba(15, 23, 42, 0.55);
        color: #f8fafc;
    }

    .about-button-secondary:hover {
        border-color: rgba(56, 189, 248, 0.65);
    }

    .globe-stage {
        position: relative;
        width: min(100%, 560px);
        aspect-ratio: 1;
        margin-inline: auto;
        display: grid;
        place-items: center;
        isolation: isolate;
    }

    .globe-stage::before {
        content: '';
        position: absolute;
        inset: 7%;
        border-radius: 50%;
        background: rgba(14, 165, 233, 0.2);
        filter: blur(38px);
        opacity: 0.75;
        z-index: -2;
    }

    .globe-stage::after {
        content: '';
        position: absolute;
        inset: 1%;
        border: 1px solid rgba(125, 211, 252, 0.18);
        border-radius: 50%;
        box-shadow: 0 0 55px rgba(37, 99, 235, 0.18), inset 0 0 35px rgba(56, 189, 248, 0.08);
        animation: aboutPulse 5s ease-out infinite;
        z-index: -1;
    }

    .about-globe {
        position: relative;
        z-index: 1;
        width: 96%;
        overflow: visible;
        filter: drop-shadow(0 24px 35px rgba(0, 0, 0, 0.34));
    }

    .globe-grid {
        transform-origin: 260px 260px;
        animation: aboutGlobeTurn 28s linear infinite;
    }

    .globe-route {
        stroke-dasharray: 9 13;
        animation: aboutRoute 2.7s linear infinite;
    }

    .globe-route-japan {
        animation-delay: -0.8s;
    }

    .globe-route-usa {
        animation-delay: -1.6s;
    }

    .globe-label {
        position: absolute;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border: 1px solid rgba(148, 163, 184, 0.24);
        border-radius: 10px;
        background: rgba(7, 13, 26, 0.82);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(12px);
        color: #e2e8f0;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .globe-label::before {
        content: '';
        width: 7px;
        height: 7px;
        flex: 0 0 7px;
        border-radius: 50%;
        background: var(--about-gold);
        box-shadow: 0 0 9px var(--about-gold);
    }

    .globe-label-jatim {
        right: 2%;
        bottom: 20%;
    }

    .globe-label-china {
        left: 9%;
        top: 26%;
    }

    .globe-label-japan {
        right: 5%;
        top: 23%;
    }

    .globe-label-usa {
        left: 0;
        bottom: 24%;
    }

    .globe-label-china::before { background: #38bdf8; box-shadow: 0 0 9px #38bdf8; }
    .globe-label-japan::before { background: #60a5fa; box-shadow: 0 0 9px #60a5fa; }
    .globe-label-usa::before { background: #fbbf24; box-shadow: 0 0 9px #fbbf24; }

    .globe-aircraft {
        fill: #f8fafc;
        filter: drop-shadow(0 0 5px rgba(251, 191, 36, 0.8));
    }

    .globe-stars circle {
        animation: aboutTwinkle 3.5s ease-in-out infinite alternate;
    }

    .globe-stars circle:nth-child(2n) { animation-delay: -1.2s; }
    .globe-stars circle:nth-child(3n) { animation-delay: -2.2s; }

    .about-section {
        position: relative;
        padding: 110px 0;
    }

    .about-section-light {
        background: #f8fafc;
        color: #0f172a;
    }

    .about-section-dark {
        background: #090f1d;
    }

    .about-section-kicker {
        margin: 0 0 14px;
        color: #0284c7;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 0.15em;
        text-transform: uppercase;
    }

    .about-section-dark .about-section-kicker {
        color: var(--about-gold);
    }

    .about-section-title {
        max-width: 760px;
        margin: 0;
        font-size: clamp(2.1rem, 4vw, 4rem);
        line-height: 1.08;
        letter-spacing: -0.045em;
        text-wrap: balance;
    }

    .about-intro-grid {
        display: grid;
        grid-template-columns: 0.8fr 1.2fr;
        gap: 90px;
        align-items: start;
    }

    .about-intro-copy {
        display: grid;
        gap: 22px;
        color: #475569;
        font-size: 1.02rem;
        line-height: 1.85;
    }

    .about-intro-copy p {
        margin: 0;
    }

    .about-pullquote {
        padding: 25px 28px;
        border-left: 4px solid var(--about-gold);
        background: #eef6ff;
        color: #0f172a;
        font-size: 1.12rem;
        font-weight: 700;
        line-height: 1.65;
    }

    .about-feature-head {
        display: flex;
        justify-content: space-between;
        gap: 40px;
        align-items: end;
        margin-bottom: 52px;
    }

    .about-feature-head p {
        max-width: 500px;
        margin: 0;
        color: var(--about-slate);
        line-height: 1.75;
    }

    .about-feature-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .about-feature-card {
        position: relative;
        min-height: 250px;
        padding: 30px;
        overflow: hidden;
        border: 1px solid rgba(148, 163, 184, 0.15);
        border-radius: 22px;
        background: linear-gradient(145deg, rgba(30, 41, 59, 0.56), rgba(15, 23, 42, 0.42));
        transition: transform 0.3s ease, border-color 0.3s ease;
    }

    .about-feature-card:hover {
        transform: translateY(-6px);
        border-color: rgba(56, 189, 248, 0.4);
    }

    .about-feature-number {
        display: block;
        margin-bottom: 52px;
        color: var(--about-blue);
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.12em;
    }

    .about-feature-card:nth-child(2) .about-feature-number,
    .about-feature-card:nth-child(3) .about-feature-number {
        color: var(--about-gold);
    }

    .about-feature-card h3 {
        margin: 0 0 12px;
        font-size: 1.28rem;
    }

    .about-feature-card p {
        margin: 0;
        color: #94a3b8;
        line-height: 1.75;
    }

    .about-flow {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        margin-top: 60px;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        overflow: hidden;
        background: #fff;
    }

    .about-flow-item {
        position: relative;
        padding: 34px;
    }

    .about-flow-item + .about-flow-item {
        border-left: 1px solid #e2e8f0;
    }

    .about-flow-item span {
        color: #0284c7;
        font-size: 0.73rem;
        font-weight: 800;
        letter-spacing: 0.12em;
    }

    .about-flow-item h3 {
        margin: 34px 0 10px;
        font-size: 1.2rem;
    }

    .about-flow-item p {
        margin: 0;
        color: #64748b;
        line-height: 1.7;
    }

    .about-cta {
        background:
            radial-gradient(circle at 76% 50%, rgba(59, 130, 246, 0.28), transparent 34%),
            #050a14;
    }

    .about-cta-box {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 12px;
        padding: 88px 58px;
        overflow: hidden;
        border: 1px solid rgba(56, 189, 248, 0.23);
        border-radius: 30px;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(30, 64, 175, 0.25));
    }

    .about-cta-box h2 {
        max-width: 760px;
        margin: 0 auto 15px;
        font-size: clamp(2rem, 4vw, 3.7rem);
        line-height: 1.08;
        letter-spacing: -0.045em;
    }

    .about-cta-box p {
        max-width: 650px;
        margin: 0 auto;
        color: #94a3b8;
        line-height: 1.7;
    }

    .about-reveal {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.75s ease, transform 0.75s ease;
    }

    .about-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @keyframes aboutGlobeTurn {
        to { transform: rotate(360deg); }
    }

    @keyframes aboutRoute {
        to { stroke-dashoffset: -44; }
    }

    @keyframes aboutMarker {
        50% { opacity: 0.35; transform: scale(1.9); }
    }

    @keyframes aboutPulse {
        0% { opacity: 0; transform: scale(0.88); }
        35% { opacity: 0.55; }
        100% { opacity: 0; transform: scale(1.05); }
    }

    @keyframes aboutTwinkle {
        0% { opacity: 0.25; }
        100% { opacity: 0.75; }
    }

    @media (prefers-reduced-motion: reduce) {
        html,
        .about-page,
        .about-page *,
        .about-page *::before,
        .about-page *::after {
            animation: none !important;
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }

    @media (max-width: 900px) {
        .about-hero {
            padding-top: 130px;
        }

        .about-hero-grid,
        .about-intro-grid {
            grid-template-columns: 1fr;
        }

        .about-hero-grid {
            gap: 20px;
        }

        .globe-stage {
            width: min(100%, 470px);
        }

        .about-intro-grid {
            gap: 38px;
        }

        .about-feature-head,
    .about-cta-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    }

    @media (max-width: 680px) {
        .about-container {
            width: min(100% - 28px, 1180px);
        }

        .about-hero {
            min-height: auto;
            padding: 120px 0 70px;
        }

        .about-hero h1 {
            font-size: clamp(2.65rem, 15vw, 4rem);
        }

        .about-section {
            padding: 76px 0;
        }

        .about-feature-grid,
        .about-flow {
            grid-template-columns: 1fr;
        }

        .about-flow-item + .about-flow-item {
            border-top: 1px solid #e2e8f0;
            border-left: 0;
        }

        .about-cta-box {
            padding: 34px 25px;
        }

        .globe-label {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<div class="about-page">
    <section class="about-hero">
        <div class="about-container about-hero-grid">
            <div class="about-reveal">
                <span class="about-eyebrow">Tentang Jatim Melesat</span>
                <h1>Satu Pintu, <span>Tembus Pasar Dunia</span></h1>
                <p class="about-hero-copy">
                    Jatim Melesat menyatukan informasi, pendampingan, dan akses pasar ekspor dalam satu platform. Kami membantu pelaku usaha Jawa Timur bergerak lebih siap menuju pasar global.
                </p>
                <div class="about-hero-actions">
                    <a href="#tentang-program" class="about-button about-button-primary">
                        Kenali Program <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="globe-stage about-reveal">
                <svg class="about-globe" viewBox="0 0 520 520" role="img" aria-label="Ilustrasi peta jalur ekspor dari Jawa Timur ke Tiongkok, Jepang, dan Amerika Serikat">
                    <defs>
                        <radialGradient id="aboutGlobeFill" cx="34%" cy="28%">
                            <stop offset="0%" stop-color="#93c5fd" stop-opacity="0.95" />
                            <stop offset="30%" stop-color="#2563eb" stop-opacity="0.78" />
                            <stop offset="68%" stop-color="#0f2c63" stop-opacity="0.82" />
                            <stop offset="100%" stop-color="#020617" stop-opacity="0.98" />
                        </radialGradient>
                        <radialGradient id="aboutGlobeShade" cx="72%" cy="76%">
                            <stop offset="0%" stop-color="#020617" stop-opacity="0.72" />
                            <stop offset="56%" stop-color="#020617" stop-opacity="0.22" />
                            <stop offset="100%" stop-color="#020617" stop-opacity="0" />
                        </radialGradient>
                        <linearGradient id="routeChina" x1="332" y1="350" x2="185" y2="170" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#fbbf24" />
                            <stop offset="1" stop-color="#38bdf8" />
                        </linearGradient>
                        <linearGradient id="routeJapan" x1="332" y1="350" x2="415" y2="175" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#fbbf24" />
                            <stop offset="1" stop-color="#60a5fa" />
                        </linearGradient>
                        <linearGradient id="routeUsa" x1="332" y1="350" x2="90" y2="304" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#fbbf24" />
                            <stop offset="1" stop-color="#fcd34d" />
                        </linearGradient>
                        <filter id="aboutGlow" x="-40%" y="-40%" width="180%" height="180%">
                            <feGaussianBlur stdDeviation="4" result="blur" />
                            <feMerge><feMergeNode in="blur" /><feMergeNode in="SourceGraphic" /></feMerge>
                        </filter>
                        <filter id="aboutSoftGlow" x="-80%" y="-80%" width="260%" height="260%">
                            <feGaussianBlur stdDeviation="18" result="blur" />
                            <feMerge><feMergeNode in="blur" /><feMergeNode in="SourceGraphic" /></feMerge>
                        </filter>
                        <clipPath id="aboutGlobeClip"><circle cx="260" cy="260" r="205" /></clipPath>
                    </defs>

                    <g class="globe-stars" fill="#e0f2fe">
                        <circle cx="64" cy="92" r="1.6" /><circle cx="94" cy="438" r="1.2" /><circle cx="450" cy="80" r="1.5" />
                        <circle cx="492" cy="290" r="1.2" /><circle cx="28" cy="280" r="1.4" /><circle cx="390" cy="462" r="1.1" />
                        <circle cx="152" cy="60" r="1" /><circle cx="476" cy="420" r="1.5" /><circle cx="42" cy="170" r="1" />
                    </g>

                    <circle cx="260" cy="260" r="225" fill="#38bdf8" opacity="0.12" filter="url(#aboutSoftGlow)" />
                    <circle cx="260" cy="260" r="205" fill="url(#aboutGlobeFill)" stroke="#7dd3fc" stroke-opacity="0.58" stroke-width="2.5" />

                    <g class="globe-grid" clip-path="url(#aboutGlobeClip)" fill="none" stroke="#bfdbfe" stroke-opacity="0.24" stroke-width="1.15">
                        <ellipse cx="260" cy="260" rx="205" ry="52" />
                        <ellipse cx="260" cy="260" rx="205" ry="96" />
                        <ellipse cx="260" cy="260" rx="205" ry="146" />
                        <ellipse cx="260" cy="260" rx="30" ry="205" />
                        <ellipse cx="260" cy="260" rx="78" ry="205" />
                        <ellipse cx="260" cy="260" rx="128" ry="205" />
                        <ellipse cx="260" cy="260" rx="174" ry="205" />
                        <path d="M55 260h410" stroke-opacity="0.18" />
                    </g>

                    <circle cx="260" cy="260" r="205" fill="url(#aboutGlobeShade)" clip-path="url(#aboutGlobeClip)" />
                    <circle cx="260" cy="260" r="205" fill="none" stroke="#38bdf8" stroke-opacity="0.42" stroke-width="1" />

                    <g clip-path="url(#aboutGlobeClip)" fill="none" stroke-linecap="round" stroke-width="3.2" filter="url(#aboutGlow)">
                        <path id="route-to-china" class="globe-route globe-route-china" d="M332 350 C305 270 262 208 188 172" stroke="url(#routeChina)" />
                        <path id="route-to-japan" class="globe-route globe-route-japan" d="M332 350 C384 304 420 245 414 176" stroke="url(#routeJapan)" />
                        <path id="route-to-usa" class="globe-route globe-route-usa" d="M332 350 C250 384 156 366 92 305" stroke="url(#routeUsa)" />
                    </g>

                    <g filter="url(#aboutGlow)">
                        <circle cx="332" cy="350" r="6.5" fill="#fbbf24" />
                        <circle cx="188" cy="172" r="4.7" fill="#38bdf8" />
                        <circle cx="414" cy="176" r="4.7" fill="#60a5fa" />
                        <circle cx="92" cy="305" r="4.7" fill="#fcd34d" />
                    </g>

                    <circle r="6" fill="#ef4444" filter="url(#aboutGlow)">
                        <animateMotion dur="3.8s" repeatCount="indefinite">
                            <mpath href="#route-to-china" />
                        </animateMotion>
                    </circle>
                    <circle r="6" fill="#ef4444" filter="url(#aboutGlow)">
                        <animateMotion dur="4.3s" repeatCount="indefinite" begin="-1.1s">
                            <mpath href="#route-to-japan" />
                        </animateMotion>
                    </circle>
                    <circle r="6" fill="#ef4444" filter="url(#aboutGlow)">
                        <animateMotion dur="5.2s" repeatCount="indefinite" begin="-2.1s">
                            <mpath href="#route-to-usa" />
                        </animateMotion>
                    </circle>
                </svg>
                <span class="globe-label globe-label-jatim">Jawa Timur</span>
                <span class="globe-label globe-label-china">Tiongkok</span>
                <span class="globe-label globe-label-japan">Jepang</span>
                <span class="globe-label globe-label-usa">Amerika Serikat</span>
            </div>
        </div>
    </section>

    <section class="about-section about-section-light" id="tentang-program">
        <div class="about-container about-intro-grid">
            <div class="about-reveal">
                <p class="about-section-kicker">Mengapa Kami Hadir</p>
                <h2 class="about-section-title">Ekspor seharusnya lebih mudah dipahami dan dijangkau.</h2>
            </div>
            <div class="about-intro-copy about-reveal">
                <p>
                    Pelaku usaha Jawa Timur memiliki produk yang mampu bersaing. Namun, informasi pasar, regulasi, sertifikasi, dan pendampingan ekspor masih tersebar di berbagai layanan. Kondisi ini membuat proses menuju pasar internasional terasa rumit, terutama bagi Industri Kecil dan Menengah.
                </p>
                <p>
                    Jatim Melesat hadir sebagai program transformasi tata kelola ekspor yang digagas oleh Dinas Perindustrian dan Perdagangan Provinsi Jawa Timur. Platform ini menjadi ruang bersama untuk menemukan data, mengenali peluang, dan mengakses dukungan ekspor dari satu tempat.
                </p>
                <div class="about-pullquote">
                    Tujuan kami sederhana: membantu lebih banyak pelaku usaha Jawa Timur siap masuk dan tumbuh di pasar dunia.
                </div>
            </div>
        </div>
    </section>

    <section class="about-section about-section-dark">
        <div class="about-container">
            <div class="about-feature-head about-reveal">
                <div>
                    <p class="about-section-kicker">Yang Kami Hubungkan</p>
                    <h2 class="about-section-title">Dari informasi menjadi langkah ekspor yang nyata.</h2>
                </div>
                <p>
                    Setiap fitur dirancang untuk mengurangi kebingungan, memperluas akses pasar, dan membantu pelaku usaha mengambil keputusan berdasarkan data.
                </p>
            </div>

            <div class="about-feature-grid">
                <article class="about-feature-card about-reveal">
                    <span class="about-feature-number">01 / DATA PASAR</span>
                    <h3>Kenali peluang sebelum melangkah</h3>
                    <p>Lihat perkembangan ekspor, negara tujuan potensial, dan komoditas yang memiliki peluang di pasar internasional.</p>
                </article>
                <article class="about-feature-card about-reveal">
                    <span class="about-feature-number">02 / KESIAPAN PRODUK</span>
                    <h3>Pahami syarat pasar tujuan</h3>
                    <p>Temukan informasi HS Code, regulasi, standar mutu, dan kebutuhan sertifikasi untuk menyiapkan produk dengan tepat.</p>
                </article>
                <article class="about-feature-card about-reveal">
                    <span class="about-feature-number">03 / PENDAMPINGAN</span>
                    <h3>Dapatkan arah yang lebih jelas</h3>
                    <p>Akses informasi pendampingan ekspor dan layanan yang membantu pelaku usaha melewati setiap tahap persiapan.</p>
                </article>
                <article class="about-feature-card about-reveal">
                    <span class="about-feature-number">04 / JARINGAN GLOBAL</span>
                    <h3>Terhubung dengan pasar dunia</h3>
                    <p>Kenali jaringan Atase Perdagangan dan ITPC yang membuka akses informasi serta peluang di berbagai negara.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="about-section about-section-light">
        <div class="about-container">
            <div class="about-reveal">
                <p class="about-section-kicker">Cara Kerja Kami</p>
                <h2 class="about-section-title">Satu ekosistem, tiga langkah lebih dekat ke pasar global.</h2>
            </div>

            <div class="about-flow">
                <article class="about-flow-item about-reveal">
                    <span>LANGKAH 01</span>
                    <h3>Temukan peluang</h3>
                    <p>Gunakan data untuk mengenali pasar tujuan dan komoditas yang paling relevan.</p>
                </article>
                <article class="about-flow-item about-reveal">
                    <span>LANGKAH 02</span>
                    <h3>Siapkan produk</h3>
                    <p>Pahami regulasi, standar mutu, serta dokumen yang dibutuhkan sebelum ekspor.</p>
                </article>
                <article class="about-flow-item about-reveal">
                    <span>LANGKAH 03</span>
                    <h3>Bangun koneksi</h3>
                    <p>Manfaatkan pendampingan dan jaringan perdagangan untuk menjangkau pasar internasional.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="about-section about-cta">
        <div class="about-container">
            <div class="about-cta-box about-reveal">
                <p class="about-section-kicker">Mulai Menjelajah</p>
                <h2>Produk Jawa Timur siap melangkah lebih jauh.</h2>
                <p>Kenali data ekspor, komoditas potensial, dan jaringan perdagangan yang tersedia melalui dashboard Jatim Melesat.</p>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const items = document.querySelectorAll('.about-reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        items.forEach((item) => observer.observe(item));

        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                const target = document.querySelector(targetId);
                if (!target) return;

                e.preventDefault();
                target.scrollIntoView({
                    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                    block: 'start'
                });
            });
        });
    });
</script>
@endpush
