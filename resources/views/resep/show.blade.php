@extends('layouts.app')

@section('title', 'Detail Resep - Sistem Rawat Jalan RS')
@section('page-title', 'Detail Resep Obat')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('resep.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('resep.edit', $resep) }}" class="btn btn-warning">
            <i class="fas fa-edit me-1"></i>
            Edit
        </a>
        <a href="{{ route('resep.print', $resep) }}" class="btn btn-primary" target="_blank">
            <i class="fas fa-print me-1"></i>
            Cetak
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Data Resep -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Data Resep</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>No. Resep:</strong></td>
                        <td><span class="badge bg-primary">{{ $resep->no_resep }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal:</strong></td>
                        <td>{{ $resep->created_at->format('d F Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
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
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Total Obat:</strong></td>
                        <td><span class="badge bg-info">{{ $resep->detailReseps->count() }} item</span></td>
                    </tr>
                    <tr>
                        <td><strong>Total Harga:</strong></td>
                        <td><strong>Rp {{ number_format($resep->detailReseps->sum('harga'), 0, ',', '.') }}</strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Data Pasien -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-success">Data Pasien</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-user-circle fa-4x text-success"></i>
                </div>
                
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Nama:</strong></td>
                        <td>{{ $resep->antrian->pasien->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>No. Rekam Medis:</strong></td>
                        <td><span class="badge bg-primary">{{ $resep->antrian->pasien->no_rekam_medis }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Umur:</strong></td>
                        <td>{{ $resep->antrian->pasien->umur }} tahun</td>
                    </tr>
                    <tr>
                        <td><strong>Jenis Kelamin:</strong></td>
                        <td>
                            @if($resep->antrian->pasien->jenis_kelamin == 'L')
                                <i class="fas fa-male text-primary"></i> Laki-laki
                            @else
                                <i class="fas fa-female text-pink"></i> Perempuan
                            @endif
                        </td>
                    </tr>
                    @if($resep->antrian->pasien->no_bpjs)
                    <tr>
                        <td><strong>No. BPJS:</strong></td>
                        <td><span class="badge bg-success">{{ $resep->antrian->pasien->no_bpjs }}</span></td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Data Dokter -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-info">Data Dokter</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-user-md fa-4x text-info"></i>
                </div>
                
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Nama:</strong></td>
                        <td>{{ $resep->dokter->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>Spesialisasi:</strong></td>
                        <td><span class="badge bg-info">{{ $resep->dokter->spesialisasi }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>No. SIP:</strong></td>
                        <td>{{ $resep->dokter->no_sip }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Instruksi Penggunaan -->
@if($resep->instruksi_penggunaan)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    Instruksi Penggunaan
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $resep->instruksi_penggunaan }}</p>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Daftar Obat -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-pills me-2"></i>
                    Daftar Obat
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Obat</th>
                                <th>Dosis</th>
                                <th>Satuan</th>
                                <th>Jumlah</th>
                                <th>Aturan Pakai</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($resep->detailReseps as $index => $detail)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $detail->nama_obat }}</strong></td>
                                <td>{{ $detail->dosis }}</td>
                                <td><span class="badge bg-secondary">{{ $detail->satuan }}</span></td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>{{ $detail->aturan_pakai }}</td>
                                <td><strong>Rp {{ number_format($detail->harga, 0, ',', '.') }}</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-primary">
                                <td colspan="6" class="text-end"><strong>Total Harga:</strong></td>
                                <td><strong>Rp {{ number_format($resep->detailReseps->sum('harga'), 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Pembayaran -->
@if($resep->pembayaran)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-success">
                    <i class="fas fa-credit-card me-2"></i>
                    Status Pembayaran
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>No. Transaksi:</strong><br>
                        <span class="badge bg-primary">{{ $resep->pembayaran->no_transaksi }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>Jenis Pembayaran:</strong><br>
                        @if($resep->pembayaran->jenis_pembayaran == 'bpjs')
                            <span class="badge bg-success">BPJS</span>
                        @else
                            <span class="badge bg-warning">Mandiri</span>
                        @endif
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <strong>Status:</strong><br>
                        @switch($resep->pembayaran->status)
                            @case('pending')
                                <span class="badge bg-warning">Pending</span>
                                @break
                            @case('lunas')
                                <span class="badge bg-success">Lunas</span>
                                @break
                            @case('gagal')
                                <span class="badge bg-danger">Gagal</span>
                                @break
                        @endswitch
                    </div>
                    <div class="col-md-6">
                        <strong>Total Biaya:</strong><br>
                        <strong>Rp {{ number_format($resep->pembayaran->total_biaya, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
