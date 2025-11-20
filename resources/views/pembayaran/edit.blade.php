@extends('layouts.app')

@section('title', 'Edit Pembayaran - Sistem Rawat Jalan RS')
@section('page-title', 'Edit Pembayaran')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('pembayaran.show', $pembayaran) }}" class="btn btn-info">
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
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Pembayaran</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('pembayaran.update', $pembayaran) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Info Pembayaran -->
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Informasi Pembayaran</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>No. Transaksi:</strong> {{ $pembayaran->no_transaksi }}<br>
                                <strong>Pasien:</strong> {{ $pembayaran->resep->antrian->pasien->nama }}<br>
                                <strong>Dokter:</strong> {{ $pembayaran->resep->dokter->nama }}
                            </div>
                            <div class="col-md-6">
                                <strong>Tanggal:</strong> {{ $pembayaran->created_at->format('d F Y H:i') }}<br>
                                <strong>Total Biaya:</strong> Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="pending" {{ old('status', $pembayaran->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="lunas" {{ old('status', $pembayaran->status) == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                <option value="gagal" {{ old('status', $pembayaran->status) == 'gagal' ? 'selected' : '' }}>Gagal</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                            <select class="form-select @error('metode_pembayaran') is-invalid @enderror" 
                                    id="metode_pembayaran" name="metode_pembayaran">
                                <option value="">Pilih Metode Pembayaran</option>
                                <option value="tunai" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'tunai' ? 'selected' : '' }}>Tunai</option>
                                <option value="transfer" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'transfer' ? 'selected' : '' }}>Transfer</option>
                            </select>
                            @error('metode_pembayaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                  id="catatan" name="catatan" rows="3">{{ old('catatan', $pembayaran->catatan) }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('pembayaran.show', $pembayaran) }}" class="btn btn-secondary me-2">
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
                        <li>Status pembayaran akan mempengaruhi proses selanjutnya</li>
                        <li>Pembayaran BPJS otomatis lunas</li>
                        <li>Data yang bertanda (*) wajib diisi</li>
                    </ul>
                </div>

                <!-- Detail Obat -->
                <div class="mt-3">
                    <h6 class="text-muted">Detail Obat</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Obat</th>
                                    <th>Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pembayaran->resep->detailReseps as $detail)
                                <tr>
                                    <td>{{ $detail->nama_obat }}</td>
                                    <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <th>Total</th>
                                    <th>Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection