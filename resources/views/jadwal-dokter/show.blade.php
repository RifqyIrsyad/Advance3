@extends('layouts.app')

@section('title', 'Detail Jadwal Dokter - Sistem Rawat Jalan RS')
@section('page-title', 'Detail Jadwal Dokter')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('jadwal-dokter.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('jadwal-dokter.edit', $jadwalDokter) }}" class="btn btn-primary">
            <i class="fas fa-edit me-1"></i>
            Edit
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Jadwal</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="200">Dokter</th>
                        <td>
                            <strong>{{ $jadwalDokter->dokter->nama }}</strong><br>
                            <small class="text-muted">{{ $jadwalDokter->dokter->spesialisasi }}</small>
                        </td>
                    </tr>
                    <tr>
                        <th>Hari</th>
                        <td>
                            <span class="badge bg-primary">{{ $jadwalDokter->hari }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Jam Mulai</th>
                        <td>{{ $jadwalDokter->jam_mulai ? substr($jadwalDokter->jam_mulai, 0, 5) : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jam Selesai</th>
                        <td>{{ $jadwalDokter->jam_selesai ? substr($jadwalDokter->jam_selesai, 0, 5) : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Durasi</th>
                        <td>
                            @if($jadwalDokter->jam_mulai && $jadwalDokter->jam_selesai)
                                @php
                                    $start = new DateTime($jadwalDokter->jam_mulai);
                                    $end = new DateTime($jadwalDokter->jam_selesai);
                                    $diff = $start->diff($end);
                                    $hours = $diff->h + ($diff->days * 24);
                                @endphp
                                {{ $hours }} jam
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Kuota Pasien</th>
                        <td>{{ $jadwalDokter->kuota_pasien }} pasien</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($jadwalDokter->status_aktif)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $jadwalDokter->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Diperbarui</th>
                        <td>{{ $jadwalDokter->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Aksi</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('jadwal-dokter.edit', $jadwalDokter) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>
                        Edit Jadwal
                    </a>
                    <form action="{{ route('jadwal-dokter.destroy', $jadwalDokter) }}" 
                          method="POST" 
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash me-1"></i>
                            Hapus Jadwal
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

