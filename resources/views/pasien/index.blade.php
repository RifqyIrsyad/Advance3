@extends('layouts.app')

@section('title', 'Data Pasien - Sistem Rawat Jalan RS')
@section('page-title', 'Data Pasien')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('pasien.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Tambah Pasien
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Pasien</h6>
    </div>
    <div class="card-body">
        <!-- Search Form -->
        <div class="row mb-3">
            <div class="col-md-6">
                <form method="GET" action="{{ route('pasien.index') }}">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Cari berdasarkan nama, NIK, atau no. rekam medis...">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Rekam Medis</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Jenis Kelamin</th>
                        <th>Umur</th>
                        <th>No. BPJS</th>
                        <th>Total Kunjungan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pasiens as $pasien)
                    <tr>
                        <td>
                            <span class="badge bg-primary">{{ $pasien->no_rekam_medis }}</span>
                        </td>
                        <td>{{ $pasien->nama }}</td>
                        <td>{{ $pasien->nik }}</td>
                        <td>
                            @if($pasien->jenis_kelamin == 'L')
                                <i class="fas fa-male text-primary"></i> Laki-laki
                            @else
                                <i class="fas fa-female text-pink"></i> Perempuan
                            @endif
                        </td>
                        <td>{{ $pasien->umur }} tahun</td>
                        <td>
                            @if($pasien->no_bpjs)
                                <span class="badge bg-success">{{ $pasien->no_bpjs }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $pasien->antrians->count() }}</span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('pasien.show', $pasien) }}" 
                                   class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('pasien.edit', $pasien) }}" 
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('pasien.kartu', $pasien) }}" 
                                   class="btn btn-sm btn-outline-primary" title="Cetak Kartu" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                                <form action="{{ route('pasien.destroy', $pasien) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pasien ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-user-injured fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data pasien</p>
                            <a href="{{ route('pasien.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>
                                Tambah Pasien Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($pasiens->hasPages())
        <div class="d-flex justify-content-center">
            {{ $pasiens->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
