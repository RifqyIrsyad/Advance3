@extends('layouts.app')

@section('title', 'Detail Pembayaran - Sistem Rawat Jalan RS')
@section('page-title', 'Detail Pembayaran')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('pembayaran.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('pembayaran.edit', $pembayaran) }}" class="btn btn-warning">
            <i class="fas fa-edit me-1"></i>
            Edit
        </a>
        <a href="{{ route('pembayaran.print', $pembayaran) }}" class="btn btn-primary" target="_blank">
            <i class="fas fa-print me-1"></i>
            Cetak Struk
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Data Pembayaran -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Data Pembayaran</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>No. Transaksi:</strong></td>
                        <td><span class="badge bg-primary">{{ $pembayaran->no_transaksi }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal:</strong></td>
                        <td>{{ $pembayaran->created_at->format('d F Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jenis Pembayaran:</strong></td>
                        <td>
                            @if($pembayaran->jenis_pembayaran == 'bpjs')
                                <span class="badge bg-success">BPJS</span>
                            @else
                                <span class="badge bg-warning">Mandiri</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            @switch($pembayaran->status)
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
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Total Biaya:</strong></td>
                        <td><strong>Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}</strong></td>
                    </tr>
                    @if($pembayaran->metode_pembayaran)
                    <tr>
                        <td><strong>Metode Pembayaran:</strong></td>
                        <td>{{ $pembayaran->metode_pembayaran }}</td>
                    </tr>
                    @endif
                    @if($pembayaran->waktu_bayar)
                    <tr>
                        <td><strong>Waktu Bayar:</strong></td>
                        <td>{{ $pembayaran->waktu_bayar->format('d F Y H:i') }}</td>
                    </tr>
                    @endif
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
                        <td>{{ $pembayaran->resep->antrian->pasien->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>No. Rekam Medis:</strong></td>
                        <td><span class="badge bg-primary">{{ $pembayaran->resep->antrian->pasien->no_rekam_medis }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Umur:</strong></td>
                        <td>{{ $pembayaran->resep->antrian->pasien->umur }} tahun</td>
                    </tr>
                    <tr>
                        <td><strong>Jenis Kelamin:</strong></td>
                        <td>
                            @if($pembayaran->resep->antrian->pasien->jenis_kelamin == 'L')
                                <i class="fas fa-male text-primary"></i> Laki-laki
                            @else
                                <i class="fas fa-female text-pink"></i> Perempuan
                            @endif
                        </td>
                    </tr>
                    @if($pembayaran->resep->antrian->pasien->no_bpjs)
                    <tr>
                        <td><strong>No. BPJS:</strong></td>
                        <td><span class="badge bg-success">{{ $pembayaran->resep->antrian->pasien->no_bpjs }}</span></td>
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
                        <td>{{ $pembayaran->resep->dokter->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>Spesialisasi:</strong></td>
                        <td><span class="badge bg-info">{{ $pembayaran->resep->dokter->spesialisasi }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>No. SIP:</strong></td>
                        <td>{{ $pembayaran->resep->dokter->no_sip }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Catatan -->
@if($pembayaran->catatan)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-warning">
                    <i class="fas fa-sticky-note me-2"></i>
                    Catatan
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $pembayaran->catatan }}</p>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Detail Obat -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-pills me-2"></i>
                    Detail Obat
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
                            @foreach($pembayaran->resep->detailReseps as $index => $detail)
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
                                <td><strong>Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
