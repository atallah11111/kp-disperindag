@extends('layouts.master')

@php
    use Illuminate\Support\Str;
@endphp

@section('title', $product->nama_produk . ' - Komoditas Ekspor')

@push('styles')
<style>
    .commodity-detail-page {
        min-height: 100vh;
        padding: 95px 0 88px;
        background: #f8fafc;
    }

    .commodity-detail-shell {
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .commodity-detail-back {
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

    .commodity-detail-back:hover {
        color: #ffffff;
        background: #0284c7;
        border-color: #0284c7;
        transform: translateY(-1px);
    }

    .commodity-back-arrow {
        display: inline-block;
        transition: transform 0.3s ease;
    }

    .commodity-detail-back:hover .commodity-back-arrow {
        transform: translateX(-4px);
    }

    .commodity-detail-hero {
        display: grid;
        grid-template-columns: minmax(280px, 0.85fr) minmax(0, 1.15fr);
        gap: 36px;
        align-items: stretch;
        padding: 22px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        box-shadow: 0 18px 40px -22px rgba(15, 23, 42, 0.35);
    }

    .commodity-detail-image {
        min-height: 330px;
        overflow: hidden;
        border-radius: 18px;
        background: #0f172a;
    }

    .commodity-detail-image img {
        width: 100%;
        height: 100%;
        min-height: 330px;
        display: block;
        object-fit: cover;
    }

    .commodity-detail-image-fallback {
        min-height: 330px;
        display: grid;
        place-items: center;
        color: #cbd5e1;
        font-size: 14px;
        font-weight: 700;
    }

    .commodity-detail-copy {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 18px 8px 18px 0;
    }

    .commodity-detail-kicker,
    .commodity-detail-eyebrow {
        margin: 0 0 10px;
        color: #0284c7;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .commodity-detail-title {
        margin: 0;
        color: #0f172a;
        font-size: clamp(2rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.08;
        letter-spacing: -1.5px;
    }

    .commodity-detail-lead {
        max-width: 620px;
        margin: 18px 0 26px;
        color: #64748b;
        font-size: 15px;
        line-height: 1.7;
    }

    .commodity-detail-stat {
        width: fit-content;
        padding: 14px 18px;
        border: 1px solid #bae6fd;
        border-radius: 14px;
        background: #f0f9ff;
    }

    .commodity-detail-stat strong {
        display: block;
        color: #0369a1;
        font-size: 1.8rem;
        line-height: 1;
    }

    .commodity-detail-stat span {
        display: block;
        margin-top: 5px;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .commodity-regulations {
        margin-top: 42px;
    }

    .commodity-regulations-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .commodity-regulations-heading h2 {
        margin: 0;
        color: #0f172a;
        font-size: clamp(1.35rem, 2.5vw, 2rem);
        line-height: 1.2;
    }

    .commodity-regulations-heading p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        font-weight: 700;
    }

    .commodity-regulation-list {
        display: grid;
        gap: 18px;
    }

    .commodity-regulation-card {
        padding: 24px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 12px 26px -22px rgba(15, 23, 42, 0.45);
    }

    .commodity-regulation-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding-bottom: 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .commodity-country {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #0f172a;
        font-size: 1.1rem;
        font-weight: 800;
    }

    .commodity-country .fi {
        font-size: 1.35rem;
        border-radius: 3px;
        box-shadow: 0 2px 7px rgba(15, 23, 42, 0.18);
    }

    .commodity-regulation-date {
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        text-align: right;
    }

    .commodity-summary {
        margin-top: 18px;
        padding: 16px 18px;
        border-left: 3px solid #38bdf8;
        border-radius: 0 12px 12px 0;
        background: #f0f9ff;
    }

    .commodity-summary p {
        margin: 0 0 8px;
        color: #334155;
        font-size: 14px;
        line-height: 1.65;
    }

    .commodity-summary p:last-child {
        margin-bottom: 0;
    }

    .commodity-regulation-body {
        margin-top: 18px;
    }

    .commodity-regulation-body h3 {
        margin: 0 0 9px;
        color: #0f172a;
        font-size: 14px;
    }

    .commodity-regulation-text {
        margin: 0;
        color: #475569;
        font-size: 14px;
        line-height: 1.75;
        white-space: pre-line;
    }

    .commodity-regulation-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-top: 14px;
    }

    .commodity-read-more,
    .commodity-source-link {
        display: inline-flex;
        align-items: center;
        border: 0;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
    }

    .commodity-read-more {
        padding: 9px 13px;
        color: #0369a1;
        background: #e0f2fe;
    }

    .commodity-read-more:hover {
        background: #bae6fd;
    }

    .commodity-source-link {
        padding: 9px 13px;
        color: #475569;
        background: #f1f5f9;
    }

    .commodity-source-link:hover {
        color: #0f172a;
        background: #e2e8f0;
    }

    .commodity-empty {
        padding: 28px;
        color: #64748b;
        text-align: center;
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 18px;
    }

    @media (max-width: 800px) {
        .commodity-detail-page {
            padding-top: 32px;
        }

        .commodity-detail-hero {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .commodity-detail-copy {
            padding: 4px 4px 12px;
        }

        .commodity-regulations-heading,
        .commodity-regulation-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .commodity-regulation-date {
            text-align: left;
        }
    }
</style>
@endpush

@section('content')
    <main class="commodity-detail-page">
        <div class="commodity-detail-shell">
            <a href="{{ route('komoditas.index') }}" class="commodity-detail-back">
                <span class="commodity-back-arrow" aria-hidden="true">&larr;</span>
                Kembali ke Komoditas
            </a>

            <section class="commodity-detail-hero" aria-labelledby="commodity-title">
                <div class="commodity-detail-image">
                    @if ($product->gambar)
                        <img src="{{ $product->gambar }}" alt="{{ $product->nama_produk }}" loading="eager">
                    @else
                        <div class="commodity-detail-image-fallback">Gambar belum tersedia</div>
                    @endif
                </div>

                <div class="commodity-detail-copy">
                    <p class="commodity-detail-kicker">Komoditas Ekspor Jawa Timur</p>
                    <h1 id="commodity-title" class="commodity-detail-title">{{ $product->nama_produk }}</h1>
                    <p class="commodity-detail-lead">
                        Informasi regulasi teknis dan persyaratan mutu ekspor berdasarkan negara tujuan.
                    </p>
                    <div class="commodity-detail-stat">
                        <strong>{{ $stats['totalNegara'] }}</strong>
                        <span>Negara tujuan ekspor</span>
                    </div>
                </div>
            </section>

            <section class="commodity-regulations" aria-labelledby="regulation-heading">
                <div class="commodity-regulations-heading">
                    <div>
                        <p class="commodity-detail-eyebrow">Regulasi dan syarat mutu</p>
                        <h2 id="regulation-heading">Persyaratan per negara tujuan</h2>
                    </div>
                    <p>{{ $stats['totalNegara'] }} negara terdaftar</p>
                </div>

                @if ($product->regulasiSyaratMutu->isEmpty())
                    <div class="commodity-empty">Belum ada data regulasi untuk produk ini.</div>
                @else
                    <div class="commodity-regulation-list">
                        @foreach ($product->regulasiSyaratMutu as $regulasi)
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
                                $fullText = trim((string) $regulasi->isi_regulasi_text);
                                $copyId = 'regulasi-copy-' . $regulasi->id;
                                $hasMoreText = mb_strlen($fullText) > 300;
                            @endphp

                            <article class="commodity-regulation-card">
                                <div class="commodity-regulation-header">
                                    <div class="commodity-country">
                                        @if ($regulasi->negara)
                                            <span class="{{ $regulasi->negara->flag_class }}" aria-hidden="true"></span>
                                            <span>{{ $regulasi->negara->nama_negara_id }}</span>
                                        @else
                                            <span>Negara tujuan tidak tersedia</span>
                                        @endif
                                    </div>
                                    <div class="commodity-regulation-date">
                                        Terbit: {{ $regulasi->tanggal_terbit ?: '-' }}
                                    </div>
                                </div>

                                @if ($executiveSummary)
                                    <div class="commodity-summary">
                                        <p class="commodity-detail-eyebrow">Executive summary</p>
                                        @foreach ($executiveSummary as $summaryLine)
                                            <p>{{ $summaryLine }}</p>
                                        @endforeach
                                    </div>
                                @endif

                                @if ($fullText !== '')
                                    <div class="commodity-regulation-body">
                                        <h3>Ringkasan regulasi</h3>
                                        <p id="{{ $copyId }}" class="commodity-regulation-text">
                                            <span data-regulation-preview>{{ Str::limit($fullText, 300) }}</span>
                                            <span data-regulation-full hidden>{{ $fullText }}</span>
                                        </p>
                                        <div class="commodity-regulation-actions">
                                            @if ($hasMoreText)
                                                <button
                                                    type="button"
                                                    class="commodity-read-more"
                                                    data-read-more="{{ $copyId }}"
                                                    aria-expanded="false"
                                                >Baca Selengkapnya</button>
                                            @endif
                                            @if ($regulasi->link_detail)
                                                <a
                                                    href="{{ $regulasi->link_detail }}"
                                                    class="commodity-source-link"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                >Sumber asli <span aria-hidden="true">&nearr;</span></a>
                                            @endif
                                        </div>
                                    </div>
                                @elseif ($regulasi->link_detail)
                                    <div class="commodity-regulation-actions">
                                        <a
                                            href="{{ $regulasi->link_detail }}"
                                            class="commodity-source-link"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >Sumber asli <span aria-hidden="true">&nearr;</span></a>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-read-more]').forEach(function (button) {
            button.addEventListener('click', function () {
                const target = document.getElementById(button.dataset.readMore);
                if (!target) return;

                const preview = target.querySelector('[data-regulation-preview]');
                const full = target.querySelector('[data-regulation-full]');
                const expanded = button.getAttribute('aria-expanded') === 'true';

                preview.hidden = !expanded;
                full.hidden = expanded;
                button.setAttribute('aria-expanded', String(!expanded));
                button.textContent = expanded ? 'Baca Selengkapnya' : 'Tampilkan Lebih Sedikit';
            });
        });
    });
</script>
@endpush
