@extends('layouts.admin')

@section('title', 'Kelola Produk - Jatim Melesat')
@section('page_title', 'Manajemen Data Produk Ekspor')

@section('content')
<div class="row g-4">
    <!-- Form Input -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-box-open text-primary"></i> Tambah Produk Baru
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- 🟢 Form Upload dengan enctype="multipart/form-data" -->
                <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="negara_id" class="form-label fw-semibold">Tujuan / Asal Negara</label>
                        <select name="negara_id" id="negara_id" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Negara --</option>
                            @foreach($negaras as $negara)
                                <option value="{{ $negara->id }}">{{ $negara->nama_negara }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nama_product" class="form-label fw-semibold">Nama Produk</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-tag text-muted"></i></span>
                            <input type="text" name="nama_product" id="nama_product" class="form-control border-start-0 ps-0" placeholder="Contoh: Kopi Robusta" required>
                        </div>
                    </div>

                    <!-- 🟢 Input Gambar Produk -->
                    <div class="mb-4">
                        <label for="gambar" class="form-label fw-semibold">Foto Produk</label>
                        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                        <small class="text-muted" style="font-size: 12px;">Format: JPG, PNG, WEBP (Maks 2MB)</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-2"></i> Simpan Produk
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-list text-primary"></i> Daftar Produk
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="12%" class="text-center">Foto</th> <!-- 🟢 Kolom Foto -->
                                <th>Nama Produk</th>
                                <th>Relasi Negara</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $key => $product)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>

                                <!-- 🟢 Menampilkan Gambar Produk -->
                                <td class="text-center">
                                    @if($product->gambar)
                                        <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_product }}" class="rounded-circle shadow-sm" style="width: 50px; height: 50px; object-fit: cover; border: 2px solid #e2e8f0;">
                                    @else
                                        <div class="bg-light text-muted rounded-circle d-flex align-items-center justify-content-center border shadow-sm mx-auto" style="width: 50px; height: 50px; font-size: 14px;">
                                            <i class="fas fa-box"></i>
                                        </div>
                                    @endif
                                </td>

                                <td class="fw-semibold text-dark">{{ $product->nama_product }}</td>
                                
                                <td>
                                    @if($product->negara)
                                        <span class="badge bg-info text-dark rounded-pill px-3 py-2">
                                            <i class="fas fa-flag me-1"></i> {{ $product->negara->nama_negara }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary rounded-pill px-3 py-2">Tidak Diketahui</span>
                                    @endif
                                </td>
                                
                                <td class="text-center">
                                    <button class="btn btn-sm btn-light border text-primary" title="Edit (Coming Soon)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <!-- 🟢 Ubah colspan menjadi 5 -->
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7433/7433065.png" width="60" class="mb-3 opacity-50" alt="No Data"><br>
                                    Belum ada data produk yang terdaftar.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection