@extends('layouts.master')

@section('title', $product->nama_produk . ' ke ' . $regulasi->negara->nama_negara_id . ' - Komoditas Ekspor')

@push('styles')
<style>
    .commodity-negara-page {
        min-height: 100vh;
        padding: 95px 0 88px;
        background: #f8fafc;
    }

    .commodity-negara-shell {
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .commodity-negara-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        margin-bottom: 22px;
        padding: 9px 14px;
        color: #0369a1;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        box-shadow: 0 2px 8px -3px rgba(15, 23, 42, 0.18);
        transition: color 0.3s ease, background 0.3s ease, border-color 0.3s ease, transform 0.3s ease;
    }

    .commodity-negara-back:hover {
        color: #ffffff;
        background: #0284c7;
        border-color: #0284c7;
        transform: translateY(-1px);
    }

    .commodity-negara-back-arrow {
        display: inline-block;
        transition: transform 0.3s ease;
    }

    .commodity-negara-back:hover .commodity-negara-back-arrow {
        transform: translateX(-4px);
    }

    .commodity-negara-hero {
        display: grid;
        grid-template-columns: minmax(280px, 0.85fr) minmax(0, 1.15fr);
        gap: 36px;
        align-items: center;
        padding: 26px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        box-shadow: 0 18px 40px -22px rgba(15, 23, 42, 0.35);
    }

    .commodity-negara-image {
        min-height: 330px;
        overflow: hidden;
        border-radius: 18px;
        background: #0f172a;
    }

    .commodity-negara-image img {
        width: 100%;
        height: 100%;
        min-height: 330px;
        display: block;
        object-fit: cover;
    }

    .commodity-negara-image-fallback {
        width: 100%;
        height: 100%;
        min-height: 330px;
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 55%, #0284c7 130%);
    }

    .commodity-negara-copy {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 10px 8px 10px 0;
    }

    .regulasi-negara-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: fit-content;
        margin-bottom: 12px;
        padding: 5px 12px;
        color: #334155;
        font-size: 12.5px;
        font-weight: 800;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
    }

    .regulasi-negara-badge .fi {
        font-size: 1rem;
        border-radius: 2px;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.2);
    }

    .commodity-negara-eyebrow {
        margin: 0 0 10px;
        color: #0284c7;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .commodity-negara-title {
        margin: 0;
        color: #0f172a;
        font-size: clamp(1.6rem, 3.2vw, 2.6rem);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.8px;
    }

    .commodity-negara-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        width: fit-content;
        margin-top: 18px;
        padding: 8px 14px;
        color: #475569;
        font-size: 12.5px;
        font-weight: 700;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
    }

    .commodity-negara-summary {
        margin-top: 24px;
        padding: 20px 22px;
        border-left: 4px solid #38bdf8;
        border-radius: 0 14px 14px 0;
        background: #f0f9ff;
    }

    .commodity-negara-summary p {
        margin: 0 0 8px;
        color: #334155;
        font-size: 14.5px;
        line-height: 1.7;
    }

    .commodity-negara-summary p:last-child {
        margin-bottom: 0;
    }

    .commodity-negara-content {
        margin-top: 28px;
        padding: 32px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        box-shadow: 0 12px 26px -22px rgba(15, 23, 42, 0.45);
    }

    .commodity-negara-content-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 18px;
        color: #0f172a;
        font-size: 1.15rem;
        font-weight: 800;
    }

    .commodity-negara-text {
        margin: 0;
        color: #475569;
        font-size: 14.5px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .commodity-negara-actions {
        display: flex;
        gap: 12px;
        margin-top: 30px;
        padding-top: 24px;
        border-top: 1px solid #e2e8f0;
    }

    .commodity-negara-source {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        transition: color 0.3s ease, background 0.3s ease, border-color 0.3s ease;
    }

    .commodity-negara-source:hover {
        color: #ffffff;
        background: #0284c7;
        border-color: #0284c7;
    }

    .commodity-negara-source-arrow {
        display: inline-block;
        transition: transform 0.3s ease;
    }

    .commodity-negara-source:hover .commodity-negara-source-arrow {
        transform: translateX(4px);
    }

    @media (max-width: 800px) {
        .commodity-negara-page {
            padding-top: 32px;
        }

        .commodity-negara-hero {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .commodity-negara-copy {
            padding: 4px 4px 12px;
        }

        .commodity-negara-content {
            padding: 22px;
        }
    }
</style>
@endpush

@section('content')
    <main class="commodity-negara-page">
        <div class="commodity-negara-shell">
            <a href="{{ route('komoditas.detail', ['id' => $product->id]) }}" class="commodity-negara-back">
                <span class="commodity-negara-back-arrow" aria-hidden="true">&larr;</span>
                Kembali ke {{ $product->nama_produk }}
            </a>

            <section class="commodity-negara-hero">
                <div class="commodity-negara-image">
                    @if ($product->gambar)
                        <img src="{{ $product->gambar }}" alt="{{ $product->nama_produk }}">
                    @else
                        <div class="commodity-negara-image-fallback"></div>
                    @endif
                </div>
                <div class="commodity-negara-copy">
                    <div class="regulasi-negara-badge">
                        <span class="{{ $regulasi->negara->flag_class }}" aria-hidden="true"></span>
                        <span>{{ $regulasi->negara->nama_negara_id }}</span>
                    </div>
                    <p class="commodity-negara-eyebrow">Regulasi dan syarat mutu ekspor</p>
                    <h1 class="commodity-negara-title">
                        Persyaratan Mutu Ekspor Produk {{ $product->nama_produk }} ke {{ $regulasi->negara->nama_negara_id }}
                    </h1>
                    <div class="commodity-negara-date">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        Data per {{ $regulasi->tanggal_terbit ?: 'tersedia' }}
                    </div>
                </div>
            </section>

            @php
                $executiveSummary = $regulasi->executive_summary;
                if (is_string($executiveSummary)) {
                    $decodedSummary = json_decode($executiveSummary, true);
                    $executiveSummary = json_last_error() === JSON_ERROR_NONE
                        ? $decodedSummary
                        : [$executiveSummary];
                }
                $executiveSummary = is_array($executiveSummary)
                    ? array_values(array_filter($executiveSummary, fn ($line) => trim((string) $line) !== ''))
                    : [];
            @endphp

            @if ($executiveSummary)
                <section class="commodity-negara-summary" aria-label="Executive summary">
                    <p class="commodity-negara-eyebrow">Executive summary</p>
                    @foreach ($executiveSummary as $line)
                        <p>{{ $line }}</p>
                    @endforeach
                </section>
            @endif

            <section class="commodity-negara-content">
                <h2 class="commodity-negara-content-heading">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    Isi Regulasi dan Syarat Mutu
                </h2>
                <p class="commodity-negara-text">{{ $regulasi->isi_regulasi_text }}</p>

                <div class="commodity-negara-actions">
                    @if ($regulasi->link_detail)
                        <a href="{{ $regulasi->link_detail }}" class="commodity-negara-source" target="_blank" rel="noopener noreferrer">
                            Sumber asli
                            <svg class="commodity-negara-source-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </section>
        </div>
    </main>
@endsection
