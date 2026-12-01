@extends('layouts.app')
@section('title', 'Data Obat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="judul-halaman">Data Obat</h4>
        <small class="text-muted">Daftar obat dan perlengkapan P3K beserta stoknya</small>
    </div>
    <a href="{{ route('obat.create') }}" class="btn btn-success">Tambah Obat</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama obat / kategori...">
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary">Cari</button>
                @if (request('q'))
                    <a href="{{ route('obat.index') }}" class="btn btn-link">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Jumlah Stok</th>
                        <th>Tanggal Kadaluarsa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($dataObat as $o)
                    <tr>
                        <td>{{ $dataObat->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($o->foto)
                                <img src="{{ asset('storage/' . $o->foto) }}" alt="{{ $o->nama_obat }}" class="rounded border" style="width: 56px; height: 56px; object-fit: cover">
                            @else
                                <div class="rounded border bg-light text-muted d-flex align-items-center justify-content-center text-center" style="width: 56px; height: 56px; font-size: .65rem">
                                    Tanpa foto
                                </div>
                            @endif
                        </td>
                        <td>{{ $o->nama_obat }}</td>
                        <td>{{ $o->kategori }}</td>
                        <td>
                            <span class="badge {{ $o->jumlah_stok <= 5 ? 'bg-danger' : 'bg-success' }}">{{ $o->jumlah_stok }} {{ $o->satuan }}</span>
                        </td>
                        <td>
                            {{ $o->tanggal_kadaluarsa->format('d-m-Y') }}
                            @if ($o->tanggal_kadaluarsa->isPast())
                                <span class="badge bg-danger">Kadaluarsa</span>
                            @endif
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
                        <td colspan="7" class="text-center text-muted">Belum ada data obat.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $dataObat->links() }}
    </div>
</div>
@endsection
