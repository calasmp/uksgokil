@extends('layouts.app')
@section('title', 'Detail Siswa')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <h4 class="judul-halaman mb-3">{{ $siswa->nama }}</h4>
        <div class="row g-3 text-muted">
            <div class="col-6 col-md-3"><div class="small">Kelas</div><div class="fw-semibold text-dark">{{ $siswa->kelas }}</div></div>
            <div class="col-6 col-md-3"><div class="small">Jurusan</div><div class="fw-semibold text-dark">{{ $siswa->jurusan }}</div></div>
            <div class="col-6 col-md-3"><div class="small">Jenis Kelamin</div><div class="fw-semibold text-dark">{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</div></div>
            <div class="col-6 col-md-3"><div class="small">No HP</div><div class="fw-semibold text-dark">{{ $siswa->no_hp }}</div></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Riwayat Kunjungan ({{ $siswa->kunjungan->count() }})</h5>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($siswa->kunjungan as $k)
                    <tr>
                        <td>{{ $k->tanggal_kunjungan->format('d-m-Y') }}</td>
                        <td>{{ $k->keluhan }}</td>
                        <td>{{ $k->obat->nama_obat }}</td>
                        <td>{{ $k->jumlah_obat }} {{ $k->obat->satuan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-muted">Belum pernah berkunjung.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
