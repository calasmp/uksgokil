@extends('layouts.app')
@section('title', 'Detail Kunjungan')

@section('content')
<div class="card col-md-8">
    <div class="card-body">
        <h4 class="mb-3">Detail Kunjungan</h4>
        <table class="table table-borderless">
            <tr><th width="180">Tanggal</th><td>{{ $kunjungan->tanggal_kunjungan->format('d-m-Y') }}</td></tr>
            <tr><th>Siswa</th><td>{{ $kunjungan->siswa->nama }}</td></tr>
            <tr><th>Kelas / Jurusan</th><td>{{ $kunjungan->siswa->kelas }} / {{ $kunjungan->siswa->jurusan }}</td></tr>
            <tr><th>No HP</th><td>{{ $kunjungan->siswa->no_hp }}</td></tr>
            <tr><th>Keluhan</th><td>{{ $kunjungan->keluhan }}</td></tr>
            <tr><th>Obat</th><td>{{ $kunjungan->obat->nama_obat }}</td></tr>
            <tr><th>Jumlah Obat</th><td>{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan }}</td></tr>
        </table>
        <a href="{{ route('kunjungan.edit', $kunjungan) }}" class="btn btn-warning">Ubah</a>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
