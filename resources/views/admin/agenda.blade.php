@extends('layouts.admin')

@section('title', 'Kelola Agenda - Jatim Melesat')
@section('page_title', 'Kelola Agenda Kegiatan')

@push('styles')
<!-- CDN CSS DataTables & Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
    .card-container {
        background-color: #ffffff; 
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        padding: 24px;
        margin-top: 10px;
        border: 1px solid #e2e8f0;
    }
    
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 12px;
    }
    
    .btn-primary {
        background-color: #38bdf8;
        color: #0f172a;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        font-size: 14px;
    }
    
    .btn-primary:hover {
        background-color: #0284c7;
        color: #f8fafc;
        transform: translateY(-2px);
    }

    /* Penyesuaian Tabel DataTables */
    table.dataTable {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-top: 12px !important;
        margin-bottom: 16px !important;
    }

    table.dataTable th, table.dataTable td {
        padding: 14px 16px !important;
        vertical-align: middle;
        color: #1e293b; 
    }

    table.dataTable th {
        background-color: #f8fafc;
        font-weight: 600;
        color: #475569;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
        border-top: 1px solid #e2e8f0;
        border-bottom: 2px solid #e2e8f0 !important;
    }

    tr:hover td {
        background-color: #f8fafc;
    }

    .badge-bidang {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }

    /* Kustomisasi Elemen DataTables (Search & Length) */
    .dataTables_wrapper {
        font-size: 14px;
        color: #475569;
    }

    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 6px 10px;
        outline: none;
        background-color: #fff;
        color: #1e293b;
    }

    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 6px 12px;
        outline: none;
        margin-left: 8px;
        background-color: #fff;
        color: #1e293b;
        width: 220px;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 16px;
        color: #64748b;
        font-size: 13px;
    }

    /* PERBAIKAN UTAMA: Memperbaiki Pagination agar berjejer menyamping (Horizontal) */
    .dataTables_wrapper .dataTables_paginate {
        padding-top: 12px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        float: none !important;
    }

    .dataTables_wrapper .dataTables_paginate ul.pagination {
        display: flex !important;
        flex-direction: row !important;
        padding-left: 0;
        list-style: none;
        border-radius: 0.25rem;
        margin: 0;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 6px !important;
        border: 1px solid #cbd5e1 !important;
        background: #fff !important;
        color: #475569 !important;
        padding: 6px 12px !important;
        margin: 0 2px;
        font-weight: 500;
        cursor: pointer;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current, 
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #38bdf8 !important;
        border-color: #38bdf8 !important;
        color: #0f172a !important;
        font-weight: 600;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border-color: #94a3b8 !important;
    }
</style>
@endpush

@section('content')
<div class="card-container">
    
    <!-- Notifikasi Flash Message -->
    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px;">
            {{ session('error') }}
        </div>
    @endif

    <div class="card-header">
        <div>
            <h3 style="color: #0f172a; font-size: 18px; margin: 0 0 4px 0;">Daftar Agenda Kegiatan</h3>
            <span style="font-size: 13px; color: #64748b;">Data tersimpan di database lokal</span>
        </div>
        
        <div style="display: flex; gap: 10px;">
            <!-- Tombol Sync ke Controller -->
            <form action="{{ route('admin.agenda.sync') }}" method="POST">
                @csrf
                <button type="submit" class="btn-primary" style="background-color: #22c55e; color: #fff;">
                    <i class="fas fa-sync-alt"></i> Update dari Spreadsheet
                </button>
            </form>
            <a href="https://docs.google.com/spreadsheets/d/1vDbO8f0p6w0yqyeWMj_pcIrblczV3zUsZH8YIJEb5Qc/edit" target="_blank" class="btn-primary">
                <i class="fas fa-external-link-alt"></i> Buka Google Sheets
            </a>
        </div>
    </div>

    <div style="width: 100%; overflow-x: auto;">
        <table id="agendaTable" class="table" style="width:100%">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Kegiatan</th>
                    <th style="width: 140px;">Tanggal</th>
                    <th style="width: 220px;">Bidang</th>
                    <th style="width: 80px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- 🔴 Menggunakan foreach biasa tanpa empty agar DataTables tidak bingung -->
                @foreach($agendas as $index => $agenda)
                <tr>
                    <td style="font-weight: 500; color: #64748b;">{{ $index + 1 }}</td>
                    <td>
                        <strong style="color: #0f172a; font-size: 14px;">{{ $agenda->judul }}</strong>
                        @if(!empty($agenda->deskripsi) && $agenda->deskripsi != '-')
                        <span style="font-size: 13px; color: #64748b; display: block; margin-top: 4px; line-height: 1.5;">
                            {{ $agenda->deskripsi }}
                        </span>
                        @endif
                    </td>
                    <td style="font-weight: 500; white-space: nowrap;">{{ $agenda->tanggal }}</td>
                    <td>
                        @php
                            $bidang = $agenda->bidang;
                            $bidangLower = strtolower($bidang);
                            
                            $bg = '#f1f5f9'; $text = '#475569'; 
                            
                            if (str_contains($bidangLower, 'pembangunan')) {
                                $bg = '#fee2e2'; $text = '#991b1b'; 
                            } elseif (str_contains($bidangLower, 'pemberdayaan')) {
                                $bg = '#dcfce7'; $text = '#166534'; 
                            } elseif (str_contains($bidangLower, 'promosi') || str_contains($bidangLower, 'ekspor')) {
                                $bg = '#dbeafe'; $text = '#1e40af'; 
                            }
                        @endphp
                        
                        <span class="badge-bidang" style="background-color: {{ $bg }}; color: {{ $text }};">
                            {{ $bidang != '' ? $bidang : 'Tidak Diketahui' }}
                        </span>
                    </td>
                    <!-- Menampilkan Tombol Delete -->
                    <td style="text-align: center;">
                        <form action="{{ route('admin.agenda.destroy', $agenda->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus agenda ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 5px;" title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<!-- CDN jQuery & JS DataTables -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#agendaTable').DataTable({
            "language": {
                // 🔴 Pesan khusus saat data kosong (dikelola langsung oleh DataTables)
                "emptyTable": "Data agenda belum tersedia di database. Silakan klik tombol 'Update dari Spreadsheet' di atas.",
                
                "search": "Cari Agenda:",
                "lengthMenu": "Tampilkan _MENU_ data",
                "zeroRecords": "Data agenda tidak ditemukan",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(disaring dari _MAX_ total data)",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "›",
                    "previous": "‹"
                }
            },
            "pageLength": 5,
            "ordering": true,
            "autoWidth": false
        });
    });
</script>
@endpush