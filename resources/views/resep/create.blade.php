@extends('layouts.app')

@section('title', 'Buat Resep - Sistem Rawat Jalan RS')
@section('page-title', 'Buat Resep Obat')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('resep.index') }}" class="btn btn-outline-secondary">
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
                <h6 class="m-0 font-weight-bold text-primary">Form Resep Obat</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('resep.store') }}" method="POST" id="resepForm">
                    @csrf
                    
                    <!-- Pilih Antrian -->
                    <div class="mb-4">
                        <label for="antrian_id" class="form-label">Pilih Antrian <span class="text-danger">*</span></label>
                        <select class="form-select @error('antrian_id') is-invalid @enderror" 
                                id="antrian_id" name="antrian_id" required>
                            <option value="">Pilih Antrian</option>
                            @foreach($antrians as $antrianOption)
                                <option value="{{ $antrianOption->id }}" 
                                        data-pasien-nama="{{ optional($antrianOption->pasien)->nama ?? '' }}"
                                        data-dokter-id="{{ optional($antrianOption->dokter)->id ?? '' }}"
                                        {{ old('antrian_id', $antrian?->id) == $antrianOption->id ? 'selected' : '' }}>
                                    Antrian {{ $antrianOption->no_antrian }} - {{ optional($antrianOption->pasien)->nama ?? 'Nama tidak tersedia' }} 
                                    ({{ optional($antrianOption->dokter)->nama ?? 'Dokter tidak tersedia' }})
                                </option>
                            @endforeach
                        </select>
                        @error('antrian_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($antrians->isEmpty())
                            <div class="alert alert-warning mt-2">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Tidak ada antrian yang tersedia untuk dibuatkan resep.
                            </div>
                        @endif
                    </div>

                    <!-- Info Pasien -->
                    <div id="infoPasien" class="alert alert-info" style="{{ $antrian ? '' : 'display: none;' }}">
                        <h6><i class="fas fa-user-injured me-2"></i>Data Pasien</h6>
                        <div class="row" id="infoPasienContent">
                            @if($antrian)
                            <div class="col-md-6">
                                <strong>Nama:</strong> <span id="infoNama">{{ $antrian->pasien->nama }}</span><br>
                                <strong>Umur:</strong> <span id="infoUmur">{{ $antrian->pasien->umur }}</span> tahun<br>
                                <strong>Jenis Kelamin:</strong> <span id="infoJenisKelamin">{{ $antrian->pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </div>
                            <div class="col-md-6">
                                <strong>No. Rekam Medis:</strong> <span id="infoNoRekamMedis">{{ $antrian->pasien->no_rekam_medis }}</span><br>
                                <strong>Dokter:</strong> <span id="infoDokter">{{ $antrian->dokter->nama }}</span><br>
                                <strong>Diagnosa:</strong> <span id="infoDiagnosa">{{ $antrian->rekamMedis?->diagnosa ?? '-' }}</span>
                            </div>
                            @else
                            <div class="col-md-6">
                                <strong>Nama:</strong> <span id="infoNama">-</span><br>
                                <strong>Umur:</strong> <span id="infoUmur">-</span> tahun<br>
                                <strong>Jenis Kelamin:</strong> <span id="infoJenisKelamin">-</span>
                            </div>
                            <div class="col-md-6">
                                <strong>No. Rekam Medis:</strong> <span id="infoNoRekamMedis">-</span><br>
                                <strong>Dokter:</strong> <span id="infoDokter">-</span><br>
                                <strong>Diagnosa:</strong> <span id="infoDiagnosa">-</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="dokter_id" class="form-label">Dokter <span class="text-danger">*</span></label>
                            @php
                                $selectedDokterId = old('dokter_id', $antrian?->dokter_id ?? ($currentDokter?->id ?? ''));
                                $isDokterLogin = $currentDokter && auth()->user()->role === 'dokter';
                                $isAdmin = auth()->user()->role === 'admin';
                            @endphp
                            <select class="form-select @error('dokter_id') is-invalid @enderror" 
                                    id="dokter_id" name="dokter_id" 
                                    required
                                    {{ ($isDokterLogin && !$isAdmin) ? 'disabled' : '' }}>
                                <option value="">Pilih Dokter</option>
                                @foreach($dokters as $dokter)
                                    <option value="{{ $dokter->id }}" 
                                            {{ $selectedDokterId == $dokter->id ? 'selected' : '' }}>
                                        {{ $dokter->nama }} - {{ $dokter->spesialisasi }}
                                    </option>
                                @endforeach
                            </select>
                            @if($isDokterLogin && !$isAdmin)
                                <input type="hidden" name="dokter_id" value="{{ $currentDokter->id }}">
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Dokter otomatis terisi sesuai akun Anda
                                </small>
                            @endif
                            @error('dokter_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="instruksi_penggunaan" class="form-label">Instruksi Penggunaan</label>
                        <textarea class="form-control @error('instruksi_penggunaan') is-invalid @enderror" 
                                  id="instruksi_penggunaan" name="instruksi_penggunaan" rows="3">{{ old('instruksi_penggunaan') }}</textarea>
                        @error('instruksi_penggunaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Daftar Obat -->
                    <h6 class="text-primary mb-3"><i class="fas fa-pills me-2"></i>Daftar Obat</h6>
                    
                    <div id="obatList">
                        <div class="obat-item card mb-3">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Nama Obat <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="obat[0][nama_obat]" required>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Dosis <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="obat[0][dosis]" required>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Satuan <span class="text-danger">*</span></label>
                                        <select class="form-select" name="obat[0][satuan]" required>
                                            <option value="">Pilih</option>
                                            <option value="tablet">Tablet</option>
                                            <option value="kapsul">Kapsul</option>
                                            <option value="botol">Botol</option>
                                            <option value="tube">Tube</option>
                                            <option value="sachet">Sachet</option>
                                            <option value="ml">ml</option>
                                            <option value="mg">mg</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="obat[0][jumlah]" min="1" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Harga <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" class="form-control" name="obat[0][harga]" min="0" step="1" required placeholder="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-10 mb-3">
                                        <label class="form-label">Aturan Pakai <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="obat[0][aturan_pakai]" 
                                               placeholder="Contoh: 3x1 sehari sesudah makan" required>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="button" class="btn btn-danger w-100" onclick="removeObat(this)">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="button" class="btn btn-outline-primary" onclick="addObat()">
                            <i class="fas fa-plus me-1"></i>
                            Tambah Obat
                        </button>
                    </div>


                    <div class="d-flex justify-content-end">
                        <a href="{{ route('resep.index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Buat Resep
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-info">Antrian Tersedia</h6>
            </div>
            <div class="card-body">
                @if($antrians->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($antrians as $antrianOption)
                            @if($antrianOption->pasien && $antrianOption->dokter)
                            <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                                <div>
                                    <small class="fw-bold">Antrian {{ $antrianOption->no_antrian }}</small><br>
                                    <small class="text-muted">{{ $antrianOption->pasien->nama }}</small><br>
                                    <small class="text-muted">{{ $antrianOption->dokter->nama }}</small>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                        onclick="selectAntrian({{ $antrianOption->id }}, '{{ addslashes($antrianOption->pasien->nama) }}', '{{ addslashes($antrianOption->dokter->nama) }}', '{{ $antrianOption->dokter->id }}')">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted">
                        <i class="fas fa-user-md fa-3x mb-3"></i>
                        <p>Tidak ada antrian yang tersedia</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let obatIndex = 1;

    function addObat() {
        const obatList = document.getElementById('obatList');
        const obatItem = document.createElement('div');
        obatItem.className = 'obat-item card mb-3';
        obatItem.innerHTML = `
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Nama Obat <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="obat[${obatIndex}][nama_obat]" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Dosis <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="obat[${obatIndex}][dosis]" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Satuan <span class="text-danger">*</span></label>
                        <select class="form-select" name="obat[${obatIndex}][satuan]" required>
                            <option value="">Pilih</option>
                            <option value="tablet">Tablet</option>
                            <option value="kapsul">Kapsul</option>
                            <option value="botol">Botol</option>
                            <option value="tube">Tube</option>
                            <option value="sachet">Sachet</option>
                            <option value="ml">ml</option>
                            <option value="mg">mg</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="obat[${obatIndex}][jumlah]" min="1" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Harga <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" name="obat[${obatIndex}][harga]" min="0" step="1" required placeholder="0">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-10 mb-3">
                        <label class="form-label">Aturan Pakai <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="obat[${obatIndex}][aturan_pakai]" 
                               placeholder="Contoh: 3x1 sehari sesudah makan" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" class="btn btn-danger w-100" onclick="removeObat(this)">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        `;
        obatList.appendChild(obatItem);
        obatIndex++;

    }

    function removeObat(button) {
        const obatItem = button.closest('.obat-item');
        if (document.querySelectorAll('.obat-item').length > 1) {
            obatItem.remove();
        } else {
            alert('Minimal harus ada satu obat dalam resep.');
        }
    }

    // Data antrian untuk JavaScript
    const antriansData = @json($antriansData ?? []);

    function selectAntrian(antrianId, namaPasien, namaDokter, dokterId) {
        document.getElementById('antrian_id').value = antrianId;
        document.getElementById('dokter_id').value = dokterId;
        
        // Cari data antrian lengkap
        const antrianData = antriansData.find(a => a.id == antrianId);
        if (antrianData) {
            updateInfoPasien(antrianData);
        }
    }

    function updateInfoPasien(antrianData) {
        const infoDiv = document.getElementById('infoPasien');
        const pasien = antrianData.pasien;
        const dokter = antrianData.dokter;
        const rekamMedis = antrianData.rekam_medis;
        
        // Update semua field
        document.getElementById('infoNama').textContent = pasien.nama;
        document.getElementById('infoUmur').textContent = pasien.umur;
        document.getElementById('infoJenisKelamin').textContent = pasien.jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan';
        document.getElementById('infoNoRekamMedis').textContent = pasien.no_rekam_medis;
        document.getElementById('infoDokter').textContent = dokter.nama;
        document.getElementById('infoDiagnosa').textContent = rekamMedis?.diagnosa || '-';
        
        // Tampilkan info pasien
        infoDiv.style.display = 'block';
    }

    // Event listener untuk dropdown antrian
    document.addEventListener('DOMContentLoaded', function() {
        const antrianSelect = document.getElementById('antrian_id');
        
        if (antrianSelect) {
            antrianSelect.addEventListener('change', function() {
                const antrianId = this.value;
                const selectedOption = this.options[this.selectedIndex];
                
                if (antrianId) {
                    // Cari data antrian lengkap dari antriansData
                    const antrianData = antriansData.find(a => a.id == antrianId);
                    
                    if (antrianData) {
                        // Update dokter_id
                        document.getElementById('dokter_id').value = antrianData.dokter.id;
                        // Update info pasien
                        updateInfoPasien(antrianData);
                    } else {
                        console.error('Data antrian tidak ditemukan untuk ID:', antrianId);
                    }
                } else {
                    document.getElementById('infoPasien').style.display = 'none';
                }
            });
            
            // Trigger change event jika sudah ada nilai yang dipilih (saat halaman dimuat)
            if (antrianSelect.value) {
                antrianSelect.dispatchEvent(new Event('change'));
            }
        }
    });


    // Form validation
    document.getElementById('resepForm').addEventListener('submit', function(e) {
        const obatItems = document.querySelectorAll('.obat-item');
        if (obatItems.length === 0) {
            e.preventDefault();
            alert('Minimal harus ada satu obat dalam resep.');
            return false;
        }
    });
</script>
@endsection
