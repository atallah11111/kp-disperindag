@extends('layouts.admin')

@section('title', 'Kelola Negara - Jatim Melesat')
@section('page_title', 'Manajemen Data Negara')

@section('content')
<div class="row g-4">
    <!-- Form Input (Tambah Negara) -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-plus-circle text-primary"></i> Tambah Negara Baru
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('admin.negara.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- 🟢 Input Pencarian Nama Negara dengan Datalist -->
                    <div class="mb-3">
                        <label for="nama_negara" class="form-label fw-semibold">Cari & Pilih Negara</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" name="nama_negara" id="nama_negara" list="country_list" class="form-control border-start-0 ps-0" placeholder="Ketik nama negara... (cth: Japan)" autocomplete="off" required>
                            <datalist id="country_list">
                                <!-- Data negara akan diisi otomatis oleh JavaScript -->
                            </datalist>
                        </div>
                        <small class="text-muted" style="font-size: 11px;">Pilih dari daftar agar Bendera & Koordinat otomatis terisi.</small>
                    </div>

                    <!-- 🟢 Preview & Input Gambar Bendera -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Preview Bendera</label>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div id="flag_preview_box" class="border rounded bg-light d-flex align-items-center justify-content-center" style="width: 70px; height: 45px;">
                                <i class="fas fa-flag text-muted"></i>
                            </div>
                            <small class="text-muted" id="flag_status">Bendera akan muncul otomatis.</small>
                        </div>
                        
                        <!-- Input tersembunyi untuk menyimpan URL bendera dari API -->
                        <input type="hidden" name="gambar_url" id="gambar_url">

                        <label for="gambar" class="form-label fw-semibold text-muted small">Atau Unggah Manual (Opsional)</label>
                        <input type="file" name="gambar" id="gambar" class="form-control form-control-sm" accept="image/*">
                    </div>

                    <!-- 🟢 Auto-fill Latitude & Longitude -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="lat" class="form-label fw-semibold">Latitude</label>
                            <input type="text" name="lat" id="lat" class="form-control" placeholder="-6.2088">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="ing" class="form-label fw-semibold">Longitude</label>
                            <input type="text" name="ing" id="ing" class="form-control" placeholder="106.8456">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-2">
                        <i class="fas fa-save me-2"></i> Simpan Data
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Data Negara -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="fas fa-list text-primary"></i> Daftar Negara
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="15%" class="text-center">Gambar</th>
                                <th>Nama Negara</th>
                                <th>Koordinat (Lat, Lng)</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($negaras as $key => $negara)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                
                                <td class="text-center">
                                    @if($negara->gambar)
                                        <img src="{{ Str::startsWith($negara->gambar, 'http') ? $negara->gambar : asset('storage/' . $negara->gambar) }}" alt="{{ $negara->nama_negara }}" class="rounded shadow-sm" style="width: 50px; height: 35px; object-fit: cover; border: 1px solid #e2e8f0;">
                                    @else
                                        <div class="bg-light text-muted rounded d-flex align-items-center justify-content-center border shadow-sm mx-auto" style="width: 50px; height: 35px; font-size: 12px;">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                </td>

                                <td class="fw-semibold text-dark">{{ $negara->nama_negara }}</td>
                                
                                <td>
                                    @if($negara->lat && $negara->ing)
                                        <span class="badge bg-light text-secondary border">
                                            <i class="fas fa-map-marker-alt text-danger me-1"></i> {{ $negara->lat }}, {{ $negara->ing }}
                                        </span>
                                    @else
                                        <span class="text-muted small fst-italic">Belum diatur</span>
                                    @endif
                                </td>
                                
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- 🟢 Tombol Edit memanggil Modal -->
                                        <button type="button" class="btn btn-sm btn-warning text-white" data-bs-toggle="modal" data-bs-target="#editModal{{ $negara->id }}" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <!-- 🟢 Tombol Hapus -->
                                        <form action="{{ route('admin.negara.destroy', $negara->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus negara ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- 🟢 MODAL EDIT UNTUK SETIAP BARIS NEGARA -->
                            <div class="modal fade" id="editModal{{ $negara->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Negara: {{ $negara->nama_negara }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('admin.negara.update', $negara->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body text-start">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Nama Negara</label>
                                                    <input type="text" name="nama_negara" class="form-control" value="{{ $negara->nama_negara }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                                                    <input type="file" name="gambar" class="form-control" accept="image/*">
                                                    <small class="text-muted" style="font-size: 11px;">Abaikan jika tidak ingin mengganti gambar saat ini.</small>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label fw-semibold">Latitude</label>
                                                        <input type="text" name="lat" class="form-control" value="{{ $negara->lat }}">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label fw-semibold">Longitude</label>
                                                        <input type="text" name="ing" class="form-control" value="{{ $negara->ing }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="60" class="mb-3 opacity-50" alt="No Data"><br>
                                    Belum ada data negara yang ditambahkan.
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let countriesData = [];

        // 1. Ambil data seluruh negara dari REST Countries API
        fetch('https://restcountries.com/v3.1/all?fields=name,flags,latlng')
            .then(response => response.json())
            .then(data => {
                countriesData = data;
                const datalist = document.getElementById('country_list');
                
                // Urutkan nama negara A-Z
                data.sort((a, b) => a.name.common.localeCompare(b.name.common));

                // Masukkan opsi ke datalist
                data.forEach(country => {
                    const option = document.createElement('option');
                    option.value = country.name.common;
                    datalist.appendChild(option);
                });
            })
            .catch(error => console.error('Gagal memuat data negara:', error));

        // 2. Deteksi saat input nama negara dipilih/diisi
        document.getElementById('nama_negara').addEventListener('input', function () {
            const selectedName = this.value.trim();
            const found = countriesData.find(c => c.name.common.toLowerCase() === selectedName.toLowerCase());

            if (found) {
                // Tampilkan Bendera
                const flagUrl = found.flags.png;
                document.getElementById('gambar_url').value = flagUrl;
                document.getElementById('flag_preview_box').innerHTML = `<img src="${flagUrl}" class="rounded w-100 h-100" style="object-fit: cover;">`;
                document.getElementById('flag_status').innerText = 'Bendera terdeteksi otomatis.';

                // Isi Latitude & Longitude
                if (found.latlng && found.latlng.length >= 2) {
                    document.getElementById('lat').value = found.latlng[0];
                    document.getElementById('ing').value = found.latlng[1];
                }
            }
        });
    });
</script>
@endpush