@extends('layouts.app')

@section('title', 'Buat Pembayaran - Sistem Rawat Jalan RS')
@section('page-title', 'Buat Pembayaran Baru')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Form Pembayaran</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('pembayaran.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="resep_id" class="form-label">Pilih Resep <span class="text-danger">*</span></label>
                        <select class="form-select @error('resep_id') is-invalid @enderror" 
                                id="resep_id" name="resep_id" required>
                            <option value="">Pilih Resep</option>
                            @foreach($reseps as $resepOption)
                            <option value="{{ $resepOption->id }}" 
                                    data-has-bpjs="{{ $resepOption->antrian->pasien->no_bpjs ? 'true' : 'false' }}"
                                    {{ old('resep_id', $resep?->id) == $resepOption->id ? 'selected' : '' }}>
                                {{ $resepOption->no_resep }} - {{ $resepOption->antrian->pasien->nama }} 
                                ({{ $resepOption->dokter->nama }})
                            </option>
                            @endforeach
                        </select>
                        @error('resep_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($reseps->isEmpty())
                            <div class="alert alert-warning mt-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Tidak ada resep yang siap dibayar. Pastikan dokter sudah membuat resep dan belum ada pembayaran untuk resep tersebut.
                            </div>
                        @endif
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jenis_pembayaran" class="form-label">Jenis Pembayaran <span class="text-danger">*</span></label>
                            <select class="form-select @error('jenis_pembayaran') is-invalid @enderror" 
                                    id="jenis_pembayaran" name="jenis_pembayaran" required>
                                <option value="">Pilih Jenis Pembayaran</option>
                                <option value="bpjs" {{ old('jenis_pembayaran') == 'bpjs' ? 'selected' : '' }}>BPJS</option>
                                <option value="mandiri" {{ old('jenis_pembayaran') == 'mandiri' ? 'selected' : '' }}>Mandiri</option>
                            </select>
                            @error('jenis_pembayaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small id="bpjsNotice" class="form-text text-muted d-none">
                                BPJS tersedia karena pasien terdaftar di BPJS.
                            </small>
                            <small id="bpjsWarning" class="form-text text-danger d-none">
                                Pasien ini tidak memiliki nomor BPJS. Gunakan pembayaran Mandiri.
                            </small>
                        </div>
                        
                        <div class="col-md-6 mb-3" id="metodePembayaranContainer" style="display: none;">
                            <label for="metode_pembayaran" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select class="form-select @error('metode_pembayaran') is-invalid @enderror" 
                                    id="metode_pembayaran" name="metode_pembayaran">
                                <option value="">Pilih Metode Pembayaran</option>
                                <option value="tunai" {{ old('metode_pembayaran') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                                <option value="transfer" {{ old('metode_pembayaran') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                            </select>
                            @error('metode_pembayaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Daftar Obat dengan Harga dari Dokter -->
                    <div id="obatListContainer" class="mb-4" style="display: none;">
                        <h6 class="text-primary mb-3"><i class="fas fa-pills me-2"></i>Daftar Obat</h6>
                        <div id="obatList" class="mb-3">
                            <!-- Obat akan dimuat via JavaScript -->
                        </div>
                        
                        <!-- Total Harga -->
                        <div class="alert alert-success">
                            <h6><i class="fas fa-calculator me-2"></i>Total Harga</h6>
                            <div class="row">
                                <div class="col-md-12">
                                    <strong>Total:</strong> <span id="totalHarga" class="fs-5">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                  id="catatan" name="catatan" rows="3">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('pembayaran.index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Buat Pembayaran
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
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Catatan:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Pembayaran BPJS otomatis lunas</li>
                        <li>Pembayaran Mandiri perlu konfirmasi manual</li>
                        <li>Data yang bertanda (*) wajib diisi</li>
                    </ul>
                </div>

                @if($resep)
                <!-- Detail Resep yang Dipilih -->
                <div class="mt-3">
                    <h6 class="text-muted">Detail Resep</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Obat</th>
                                    <th>Dosis</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($resep->detailReseps as $detail)
                                <tr>
                                    <td>{{ $detail->nama_obat }}</td>
                                    <td>{{ $detail->dosis }} {{ $detail->satuan }}</td>
                                    <td>{{ $detail->jumlah }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const resepSelect = document.getElementById('resep_id');
    const jenisPembayaranSelect = document.getElementById('jenis_pembayaran');
    const bpjsOption = jenisPembayaranSelect.querySelector('option[value="bpjs"]');
    const bpjsNotice = document.getElementById('bpjsNotice');
    const bpjsWarning = document.getElementById('bpjsWarning');
    const obatListContainer = document.getElementById('obatListContainer');
    const obatList = document.getElementById('obatList');
    let resepData = null;

    function updateJenisPembayaranOptions() {
        const selectedOption = resepSelect.options[resepSelect.selectedIndex];
        const hasBpjs = selectedOption && selectedOption.dataset.hasBpjs === 'true';

        if (hasBpjs) {
            bpjsOption.hidden = false;
            bpjsOption.disabled = false;
            bpjsNotice.classList.remove('d-none');
            bpjsWarning.classList.add('d-none');
        } else {
            bpjsOption.hidden = true;
            bpjsOption.disabled = true;
            bpjsNotice.classList.add('d-none');
            bpjsWarning.classList.remove('d-none');
            if (jenisPembayaranSelect.value === 'bpjs') {
                jenisPembayaranSelect.value = '';
            }
        }
    }

    function loadResepDetail(resepId) {
        if (!resepId) {
            obatListContainer.style.display = 'none';
            return;
        }

        // Load resep detail via AJAX
        fetch(`/api/resep/${resepId}/detail`)
            .then(response => response.json())
            .then(data => {
                resepData = data;
                renderObatList(data.detail_reseps);
                obatListContainer.style.display = 'block';
            })
            .catch(error => {
                console.error('Error loading resep detail:', error);
                // Fallback: load from page data if available
                const resepsData = @json($resepsData ?? []);
                const selectedResep = resepsData.find(r => r.id == resepId);
                if (selectedResep) {
                    resepData = selectedResep;
                    renderObatList(selectedResep.detail_reseps);
                    obatListContainer.style.display = 'block';
                }
            });
    }

    function renderObatList(detailReseps) {
        obatList.innerHTML = '';
        
        detailReseps.forEach((detail, index) => {
            const harga = parseFloat(detail.harga) || 0;
            const obatItem = document.createElement('div');
            obatItem.className = 'card mb-3';
            obatItem.innerHTML = `
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <strong>${detail.nama_obat}</strong><br>
                            <small class="text-muted">${detail.dosis} ${detail.satuan} - Jumlah: ${detail.jumlah}</small><br>
                            <small class="text-muted">Aturan: ${detail.aturan_pakai}</small>
                        </div>
                        <div class="col-md-4 text-end">
                            <label class="form-label text-muted">Harga</label>
                            <div>
                                <strong class="fs-5 text-primary">Rp ${harga.toLocaleString('id-ID')}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            obatList.appendChild(obatItem);
        });

        calculateTotal(detailReseps);
    }

    function calculateTotal(detailReseps) {
        let total = 0;
        
        if (detailReseps && detailReseps.length > 0) {
            detailReseps.forEach(detail => {
                const harga = parseFloat(detail.harga) || 0;
                total += harga;
            });
        }
        
        // Format dengan thousand separator
        document.getElementById('totalHarga').textContent = `Rp ${total.toLocaleString('id-ID')}`;
    }

    // Update metode pembayaran berdasarkan jenis pembayaran
    const metodePembayaranContainer = document.getElementById('metodePembayaranContainer');
    const metodePembayaranSelect = document.getElementById('metode_pembayaran');
    
    jenisPembayaranSelect.addEventListener('change', function() {
        if (this.value === 'mandiri') {
            metodePembayaranContainer.style.display = 'block';
            metodePembayaranSelect.required = true;
        } else {
            metodePembayaranContainer.style.display = 'none';
            metodePembayaranSelect.required = false;
            metodePembayaranSelect.value = '';
        }
    });

    resepSelect.addEventListener('change', function() {
        updateJenisPembayaranOptions();
        loadResepDetail(this.value);
    });

    document.addEventListener('DOMContentLoaded', function() {
        @if($resep)
            resepSelect.value = '{{ $resep->id }}';
            loadResepDetail('{{ $resep->id }}');
        @endif
        updateJenisPembayaranOptions();
        
        // Set initial state untuk metode pembayaran
        if (jenisPembayaranSelect.value === 'mandiri') {
            metodePembayaranContainer.style.display = 'block';
            metodePembayaranSelect.required = true;
        }
    });
</script>
@endsection
