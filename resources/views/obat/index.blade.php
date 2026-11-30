@extends('layouts.app')
@section('title', 'Data Obat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Obat</h4>
    <a href="{{ route('obat.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah Obat</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama obat...">
            </div>
            <div class="col-md-3">
                <select name="jenis" class="form-select">
                    <option value="">Semua jenis</option>
                    @foreach (['Tablet', 'Sirup', 'Cair', 'Salep', 'P3K'] as $j)
                        <option value="{{ $j }}" @selected(request('jenis') == $j)>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button>
                @if (request('q') || request('jenis'))
                    <a href="{{ route('obat.index') }}" class="btn btn-link">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Obat</th>
                        <th>Jenis</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($dataObat as $o)
                    <tr>
                        <td>{{ $dataObat->firstItem() + $loop->index }}</td>
                        <td>{{ $o->nama_obat }}</td>
                        <td>{{ $o->jenis }}</td>
                        <td>
                            <span class="badge {{ $o->stok <= 5 ? 'bg-danger' : 'bg-success' }}">{{ $o->stok }} {{ $o->satuan }}</span>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('obat.show', $o) }}" class="btn btn-sm btn-info text-white">Detail</a>
                            <a href="{{ route('obat.edit', $o) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('obat.destroy', $o) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus obat ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada data obat.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $dataObat->links() }}
    </div>
</div>
@endsection