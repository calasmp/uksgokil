@extends('layouts.app')
@section('title', 'Data Kunjungan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Kunjungan UKS</h4>
       <div class="d-flex gap-2">
        <a href="{{ route('kunjungan.pdf', request()->only('dari', 'sampai')) }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf"></i> PDF
        </a>
        <a href="{{ route('kunjungan.excel', request()->only('dari', 'sampai')) }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel"></i> Excel
        </a>
        <a href="{{ route('kunjungan.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Catat Kunjungan</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama siswa / keluhan...">
            </div>
            <div class="col-md-3">
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control" title="Dari tanggal">
            </div>
            <div class="col-md-3">
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" title="Sampai tanggal">
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button>
                @if (request('q') || request('dari') || request('sampai'))
                    <a href="{{ route('kunjungan.index') }}" class="btn btn-link">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($dataKunjungan as $k)
                    <tr>
                        <td>{{ $dataKunjungan->firstItem() + $loop->index }}</td>
                        <td class="text-nowrap">{{ $k->tanggal_kunjungan->format('d-m-Y H:i') }}</td>
                        <td>{{ $k->siswa->nama }}</td>
                        <td>{{ $k->siswa->kelas }}</td>
                        <td>{{ Str::limit($k->keluhan, 40) }}</td>
                        <td>{{ $k->obat->nama_obat }} ({{ $k->jumlah_obat }})</td>
                        <td class="text-nowrap">
                            <a href="{{ route('kunjungan.show', $k) }}" class="btn btn-sm btn-info text-white">Detail</a>
                            <a href="{{ route('kunjungan.edit', $k) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('kunjungan.destroy', $k) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus data kunjungan ini? Stok obat akan dikembalikan.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data kunjungan.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $dataKunjungan->links() }}
    </div>
</div>
@endsection