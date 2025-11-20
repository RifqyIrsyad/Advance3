@extends('layouts.app')

@section('title', 'Edit Resep - Sistem Rawat Jalan RS')
@section('page-title', 'Edit Resep Obat')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('resep.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('resep.show', $resep) }}" class="btn btn-info">
            <i class="fas fa-eye me-1"></i>
            Lihat Detail
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Resep Obat</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('resep.update', $resep) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Info Resep -->
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Informasi Resep</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>No. Resep:</strong> {{ $resep->no_resep }}<br>
                                <strong>Pasien:</strong> {{ $resep->antrian->pasien->nama }}<br>
                                <strong>Dokter:</strong> {{ $resep->dokter->nama }}
                            </div>
                            <div class="col-md-6">
                                <strong>Tanggal:</strong> {{ $resep->created_at->format('d F Y H:i') }}<br>
                                <strong>Status:</strong> 
                                @switch($resep->status)
                                    @case('pending')
                                        <span class="badge bg-warning">Pending</span>
                                        @break
                                    @case('diproses')
                                        <span class="badge bg-info">Diproses</span>
                                        @break
                                    @case('selesai')
                                        <span class="badge bg-success">Selesai</span>
                                        @break
                                    @case('batal')
                                        <span class="badge bg-danger">Batal</span>
                                        @break
                                @endswitch
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="dokter_id" class="form-label">Dokter <span class="text-danger">*</span></label>
                            <select class="form-select @error('dokter_id') is-invalid @enderror" 
                                    id="dokter_id" name="dokter_id" 
                                    required
                                    {{ (!$isAdmin || $isSelesai) ? 'disabled' : '' }}>
                                <option value="">Pilih Dokter</option>
                                @foreach($dokters as $dokter)
                                    <option value="{{ $dokter->id }}" 
                                            {{ old('dokter_id', $resep->dokter_id) == $dokter->id ? 'selected' : '' }}>
                                        {{ $dokter->nama }} - {{ $dokter->spesialisasi }}
                                    </option>
                                @endforeach
                            </select>
                            @if(!$isAdmin || $isSelesai)
                                <input type="hidden" name="dokter_id" value="{{ $resep->dokter_id }}">
                                @if($isSelesai)
                                    <small class="form-text text-warning">
                                        <i class="fas fa-lock"></i> Dokter tidak dapat diubah karena status sudah selesai
                                    </small>
                                @endif
                            @endif
                            @error('dokter_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="instruksi_penggunaan" class="form-label">Instruksi Penggunaan</label>
                        <textarea class="form-control @error('instruksi_penggunaan') is-invalid @enderror" 
                                  id="instruksi_penggunaan" name="instruksi_penggunaan" rows="3"
                                  {{ $isSelesai ? 'readonly' : '' }}>{{ old('instruksi_penggunaan', $resep->instruksi_penggunaan) }}</textarea>
                        @error('instruksi_penggunaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" 
                                required
                                {{ $isSelesai ? 'disabled' : '' }}>
                            <option value="pending" {{ old('status', $resep->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="diproses" {{ old('status', $resep->status) == 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ old('status', $resep->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="batal" {{ old('status', $resep->status) == 'batal' ? 'selected' : '' }}>Batal</option>
                        </select>
                        @if($isSelesai)
                            <input type="hidden" name="status" value="{{ $resep->status }}">
                            <small class="form-text text-warning">
                                <i class="fas fa-lock"></i> Status tidak dapat diubah karena sudah selesai
                            </small>
                        @endif
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Daftar Obat -->
                    <h6 class="text-primary mb-3">Daftar Obat</h6>
                    <div id="obat-container">
                        @foreach($resep->detailReseps as $index => $detail)
                        <div class="obat-item border p-3 mb-3 rounded">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Obat <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="obat[{{ $index }}][nama_obat]" 
                                           value="{{ $detail->nama_obat }}" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Dosis <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="obat[{{ $index }}][dosis]" 
                                           value="{{ $detail->dosis }}" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Satuan <span class="text-danger">*</span></label>
                                    <select class="form-select" name="obat[{{ $index }}][satuan]" required>
                                        <option value="tablet" {{ $detail->satuan == 'tablet' ? 'selected' : '' }}>Tablet</option>
                                        <option value="kapsul" {{ $detail->satuan == 'kapsul' ? 'selected' : '' }}>Kapsul</option>
                                        <option value="botol" {{ $detail->satuan == 'botol' ? 'selected' : '' }}>Botol</option>
                                        <option value="tube" {{ $detail->satuan == 'tube' ? 'selected' : '' }}>Tube</option>
                                        <option value="sachet" {{ $detail->satuan == 'sachet' ? 'selected' : '' }}>Sachet</option>
                                        <option value="ml" {{ $detail->satuan == 'ml' ? 'selected' : '' }}>ML</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="obat[{{ $index }}][jumlah]" 
                                           value="{{ $detail->jumlah }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Aturan Pakai <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="obat[{{ $index }}][aturan_pakai]" 
                                           value="{{ $detail->aturan_pakai }}" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control harga-obat" name="obat[{{ $index }}][harga]" 
                                           value="{{ $detail->harga }}" required>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-sm btn-danger hapus-obat">
                                    <i class="fas fa-trash me-1"></i>
                                    Hapus Obat
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="text-center mb-3">
                        <button type="button" class="btn btn-success" id="tambah-obat">
                            <i class="fas fa-plus me-1"></i>
                            Tambah Obat
                        </button>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('resep.show', $resep) }}" class="btn btn-secondary me-2">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-info">Informasi</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Data yang bertanda (*) wajib diisi</li>
                        <li>Pastikan data obat sudah benar</li>
                        <li>Harga obat akan mempengaruhi total biaya</li>
                    </ul>
                </div>

                <!-- Total Harga -->
                <div class="mt-3">
                    <h6 class="text-muted">Total Harga</h6>
                    <div class="alert alert-primary">
                        <h4 class="text-primary mb-0" id="total-harga">
                            Rp {{ number_format($resep->detailReseps->sum('harga'), 0, ',', '.') }}
                        </h4>
                    </div>
                </div>

                <!-- Daftar Satuan -->
                <div class="mt-3">
                    <h6 class="text-muted">Satuan Obat</h6>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item py-1">Tablet</div>
                        <div class="list-group-item py-1">Kapsul</div>
                        <div class="list-group-item py-1">Botol</div>
                        <div class="list-group-item py-1">Tube</div>
                        <div class="list-group-item py-1">Sachet</div>
                        <div class="list-group-item py-1">ML</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let obatIndex = {{ $resep->detailReseps->count() }};

    // Tambah obat
    document.getElementById('tambah-obat').addEventListener('click', function() {
        const container = document.getElementById('obat-container');
        const obatItem = document.createElement('div');
        obatItem.className = 'obat-item border p-3 mb-3 rounded';
        obatItem.innerHTML = `
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Obat <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="obat[${obatIndex}][nama_obat]" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Dosis <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="obat[${obatIndex}][dosis]" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Satuan <span class="text-danger">*</span></label>
                    <select class="form-select" name="obat[${obatIndex}][satuan]" required>
                        <option value="tablet">Tablet</option>
                        <option value="kapsul">Kapsul</option>
                        <option value="botol">Botol</option>
                        <option value="tube">Tube</option>
                        <option value="sachet">Sachet</option>
                        <option value="ml">ML</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" name="obat[${obatIndex}][jumlah]" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Aturan Pakai <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="obat[${obatIndex}][aturan_pakai]" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control harga-obat" name="obat[${obatIndex}][harga]" required>
                </div>
            </div>
            <div class="text-end">
                <button type="button" class="btn btn-sm btn-danger hapus-obat">
                    <i class="fas fa-trash me-1"></i>
                    Hapus Obat
                </button>
            </div>
        `;
        container.appendChild(obatItem);
        obatIndex++;
        updateTotalHarga();
    });

    // Hapus obat
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('hapus-obat')) {
            e.target.closest('.obat-item').remove();
            updateTotalHarga();
        }
    });

    // Update total harga
    function updateTotalHarga() {
        const hargaInputs = document.querySelectorAll('.harga-obat');
        let total = 0;
        hargaInputs.forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        document.getElementById('total-harga').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    // Event listener untuk input harga
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('harga-obat')) {
            updateTotalHarga();
        }
    });
</script>
@endsection