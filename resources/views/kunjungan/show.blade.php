@extends('layouts.app')
@section('title', 'Detail Kunjungan')

@section('content')
<div class="card col-md-8">
    <div class="card-body">
        <h4 class="mb-3">Detail Kunjungan</h4>
        <table class="table table-borderless">
            <tr><th width="180">Tanggal</th><td>{{ $kunjungan->tanggal_kunjungan->format('d-m-Y H:i') }}</td></tr>
            <tr><th>Siswa</th><td>{{ $kunjungan->siswa->nama }} ({{ $kunjungan->siswa->nis }})</td></tr>
            <tr><th>Kelas</th><td>{{ $kunjungan->siswa->kelas }}</td></tr>
            <tr><th>Keluhan</th><td>{{ $kunjungan->keluhan }}</td></tr>
            <tr><th>Obat</th><td>{{ $kunjungan->obat->nama_obat }} &times; {{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan }}</td></tr>
            <tr><th>Tindakan</th><td>{{ $kunjungan->tindakan ?? '-' }}</td></tr>
        </table>
        <a href="{{ route('kunjungan.edit', $kunjungan) }}" class="btn btn-warning">Ubah</a>
        <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection