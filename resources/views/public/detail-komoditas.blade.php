@extends('layouts.master')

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

    /* === GRID NEGARA === */
    .commodity-negara-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 16px;
    }

    .commodity-country {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #0f172a;
        font-size: 1rem;
        font-weight: 800;
    }

    .commodity-country .fi {
        font-size: 1.2rem;
        border-radius: 3px;
        box-shadow: 0 2px 7px rgba(15, 23, 42, 0.18);
    }

    .commodity-negara-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 14px;
        padding: 18px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 8px 20px -14px rgba(15, 23, 42, 0.35);
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .commodity-negara-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 28px -16px rgba(15, 23, 42, 0.4);
        border-color: #bae6fd;
    }

    .commodity-negara-actions {
        display: flex;
        gap: 8px;
    }

    .commodity-btn-ringkasan,
    .commodity-btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        border: 0;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.3s ease, color 0.3s ease;
    }

    .commodity-btn-ringkasan {
        flex: 1;
        color: #0369a1;
        background: #e0f2fe;
    }

    .commodity-btn-ringkasan:hover {
        background: #bae6fd;
    }

    .commodity-btn-detail {
        flex: 1;
        color: #475569;
        background: #f1f5f9;
    }

    .commodity-btn-detail:hover {
        color: #ffffff;
        background: #0284c7;
    }

    /* === MODAL RINGKASAN === */
    .commodity-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 99999;
        align-items: center;
        justify-content: center;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(8px);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .commodity-modal.show {
        display: flex;
        opacity: 1;
    }

    .commodity-modal-content {
        position: relative;
        width: 90%;
        max-width: 560px;
        max-height: 80vh;
        overflow-y: auto;
        padding: 28px;
        background: #ffffff;
        border-radius: 20px;
        transform: scale(0.8) translateY(20px);
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    .commodity-modal.show .commodity-modal-content {
        transform: scale(1) translateY(0);
    }

    .commodity-modal-close {
        position: absolute;
        top: 14px;
        right: 18px;
        color: #94a3b8;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        line-height: 1;
        transition: color 0.2s;
    }

    .commodity-modal-close:hover {
        color: #0f172a;
    }

    .commodity-modal-summary {
        margin-top: 18px;
        padding: 16px 18px;
        border-left: 3px solid #38bdf8;
        border-radius: 0 12px 12px 0;
        background: #f0f9ff;
    }

    .commodity-modal-summary p {
        margin: 0 0 8px;
        color: #334155;
        font-size: 14px;
        line-height: 1.65;
    }

    .commodity-modal-summary p:last-child {
        margin-bottom: 0;
    }

    .commodity-modal-actions {
        display: flex;
        gap: 10px;
        margin-top: 22px;
    }

    .commodity-btn-tutup {
        flex: 1;
        padding: 11px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        transition: background 0.3s ease, color 0.3s ease;
    }

    .commodity-btn-tutup:hover {
        background: #e2e8f0;
        color: #0f172a;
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

        .commodity-regulations-heading {
            align-items: flex-start;
            flex-direction: column;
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

                @if ($regulasi->isEmpty())
                    <div class="commodity-empty">Belum ada data regulasi untuk produk ini.</div>
                @else
                    <div class="commodity-negara-grid">
                        @foreach ($regulasi as $item)
                            <div class="commodity-negara-card">
                                <div class="commodity-country">
                                    <span class="{{ $item->negara->flag_class }}" aria-hidden="true"></span>
                                    <span>{{ $item->negara->nama_negara_id }}</span>
                                </div>
                                <div class="commodity-negara-actions">
                                    <button type="button" class="commodity-btn-ringkasan" data-modal-target="modal-{{ $item->id }}">Ringkasan</button>
                                    <a href="{{ route('komoditas.negara', ['id' => $product->id, 'slug' => $item->slug]) }}" class="commodity-btn-detail">Detail</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </main>

    @foreach ($regulasi as $item)
        @php
            $executiveSummary = $item->executive_summary;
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

        <div id="modal-{{ $item->id }}" class="commodity-modal" role="dialog" aria-modal="true" aria-label="{{ $item->negara->nama_negara_id }} - Ringkasan">
            <div class="commodity-modal-content">
                <span class="commodity-modal-close" data-modal-close="modal-{{ $item->id }}">&times;</span>
                <div class="commodity-country">
                    <span class="{{ $item->negara->flag_class }}" aria-hidden="true"></span>
                    <span>{{ $item->negara->nama_negara_id }}</span>
                </div>
                <div class="commodity-modal-summary">
                    @forelse ($executiveSummary as $line)
                        <p>{{ $line }}</p>
                    @empty
                        <p>Ringkasan belum tersedia.</p>
                    @endforelse
                </div>
                <div class="commodity-modal-actions">
                    <a href="{{ route('komoditas.negara', ['id' => $product->id, 'slug' => $item->slug]) }}" class="commodity-btn-detail">Lihat Detail Lengkap</a>
                    <button type="button" class="commodity-btn-tutup" data-modal-close="modal-{{ $item->id }}">Tutup</button>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Buka modal
        document.querySelectorAll('[data-modal-target]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const modal = document.getElementById(btn.dataset.modalTarget);
                if (modal) {
                    modal.classList.add('show');
                }
            });
        });

        // Tutup modal (tombol close & tombol tutup)
        document.querySelectorAll('[data-modal-close]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const modal = document.getElementById(btn.dataset.modalClose);
                if (modal) {
                    modal.classList.remove('show');
                }
            });
        });

        // Tutup saat klik area luar modal-content
        document.querySelectorAll('.commodity-modal').forEach(function (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    modal.classList.remove('show');
                }
            });
        });

        // Tutup dengan tombol ESC
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.commodity-modal.show').forEach(function (m) {
                    m.classList.remove('show');
                });
            }
        });
    });
</script>
@endpush
