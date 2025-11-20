@extends('layouts.app')

@section('title', 'Laporan Obat - Sistem Rawat Jalan RS')
@section('page-title', 'Laporan Penggunaan Obat')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <button class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print me-1"></i>
            Cetak
        </button>
    </div>
</div>
@endsection

@section('content')
<!-- Filter Periode -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Filter Periode</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('laporan.obat') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" 
                               value="{{ $startDate }}">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" 
                               value="{{ $endDate }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i>
                                Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Statistik -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-pills fa-2x text-primary mb-2"></i>
                <h4 class="text-primary">{{ $totalObat }}</h4>
                <p class="text-muted mb-0">Total Item Obat</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-box fa-2x text-success mb-2"></i>
                <h4 class="text-success">{{ $obatUnik }}</h4>
                <p class="text-muted mb-0">Jenis Obat Unik</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-money-bill-wave fa-2x text-info mb-2"></i>
                <h4 class="text-info">Rp {{ number_format($totalNilai, 0, ',', '.') }}</h4>
                <p class="text-muted mb-0">Total Nilai</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-calculator fa-2x text-warning mb-2"></i>
                <h4 class="text-warning">Rp {{ $totalObat > 0 ? number_format($totalNilai / $totalObat, 0, ',', '.') : 0 }}</h4>
                <p class="text-muted mb-0">Rata-rata Harga</p>
            </div>
        </div>
    </div>
</div>

<!-- Obat Paling Populer -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">10 Obat Paling Populer</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Obat</th>
                                <th>Total Jumlah</th>
                                <th>Total Nilai</th>
                                <th>Rata-rata Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($obatPopuler as $index => $obat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $obat['nama_obat'] }}</strong></td>
                                <td><span class="badge bg-primary">{{ $obat['jumlah'] }}</span></td>
                                <td><strong>Rp {{ number_format($obat['total_harga'], 0, ',', '.') }}</strong></td>
                                <td>Rp {{ number_format($obat['total_harga'] / $obat['jumlah'], 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Obat per Dokter -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Obat per Dokter</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Dokter</th>
                                <th>Jumlah Item</th>
                                <th>Total Nilai</th>
                                <th>Rata-rata per Item</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($obatPerDokter as $dokter => $data)
                            <tr>
                                <td><strong>{{ $dokter }}</strong></td>
                                <td><span class="badge bg-info">{{ $data['jumlah_obat'] }}</span></td>
                                <td><strong>Rp {{ number_format($data['total_harga'], 0, ',', '.') }}</strong></td>
                                <td>Rp {{ $data['jumlah_obat'] > 0 ? number_format($data['total_harga'] / $data['jumlah_obat'], 0, ',', '.') : 0 }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Obat -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Detail Penggunaan Obat</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Obat</th>
                                <th>Dosis</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Pasien</th>
                                <th>Dokter</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($obats as $obat)
                            <tr>
                                <td>{{ $obat->created_at->format('d/m/Y') }}</td>
                                <td><strong>{{ $obat->nama_obat }}</strong></td>
                                <td>{{ $obat->dosis }}</td>
                                <td><span class="badge bg-secondary">{{ $obat->jumlah }} {{ $obat->satuan }}</span></td>
                                <td><strong>Rp {{ number_format($obat->harga, 0, ',', '.') }}</strong></td>
                                <td>{{ $obat->resep->antrian->pasien->nama }}</td>
                                <td>{{ $obat->resep->dokter->nama }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-pills fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Tidak ada data obat untuk periode ini</p>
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
