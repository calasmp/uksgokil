@extends('layouts.app')
@section('title', 'Detail Obat')

@section('content')
<div class="card mb-3">
    <div class="card-body d-flex gap-3 align-items-center">
        @if ($obat->foto)
            <img src="{{ asset('storage/' . $obat->foto) }}" alt="{{ $obat->nama_obat }}" class="img-thumbnail" style="width: 140px; height: 140px; object-fit: cover">
        @endif
        <div>
            <h4>{{ $obat->nama_obat }}</h4>
            <p class="mb-0 text-muted">
                Kategori: {{ $obat->kategori }} &middot; Stok:
                <span class="badge {{ $obat->jumlah_stok <= 5 ? 'bg-danger' : 'bg-success' }}">{{ $obat->jumlah_stok }} {{ $obat->satuan }}</span>
                &middot; Kadaluarsa: {{ $obat->tanggal_kadaluarsa->format('d-m-Y') }}
                @if ($obat->tanggal_kadaluarsa->isPast())
                    <span class="badge bg-danger">Kadaluarsa</span>
                @endif
            </p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Riwayat Pemberian ({{ $obat->kunjungan->count() }} kali)</h5>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Keluhan</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($obat->kunjungan as $k)
                    <tr>
                        <td>{{ $k->tanggal_kunjungan->format('d-m-Y') }}</td>
                        <td>{{ $k->siswa->nama }}</td>
                        <td>{{ $k->keluhan }}</td>
                        <td>{{ $k->jumlah_obat }} {{ $obat->satuan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-muted">Belum pernah diberikan.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <a href="{{ route('obat.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
