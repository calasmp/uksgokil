@extends('layouts.app')
@section('title', 'Detail Siswa')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <h4>{{ $siswa->nama }}</h4>
        <p class="mb-0 text-muted">
            Kelas: {{ $siswa->kelas }} &middot; Jurusan: {{ $siswa->jurusan }} &middot;
            {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }} &middot; No HP: {{ $siswa->no_hp }}
        </p>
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
