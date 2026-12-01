@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="judul-halaman">Data Siswa</h4>
        <small class="text-muted">Daftar siswa yang terdaftar di UKS</small>
    </div>
    <a href="{{ route('siswa.create') }}" class="btn btn-success">Tambah Siswa</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, kelas, no HP...">
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary">Cari</button>
                @if (request('q'))
                    <a href="{{ route('siswa.index') }}" class="btn btn-link">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>No HP</th>
                        <th>Kunjungan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($dataSiswa as $s)
                    <tr>
                        <td>{{ $dataSiswa->firstItem() + $loop->index }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->kelas }}</td>
                        <td>{{ $s->jurusan }}</td>
                        <td>{{ $s->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td>{{ $s->no_hp }}</td>
                        <td>{{ $s->kunjungan_count }}x</td>
                        <td class="text-nowrap">
                            <a href="{{ route('siswa.show', $s) }}" class="btn btn-sm btn-info text-white">Detail</a>
                            <a href="{{ route('siswa.edit', $s) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('siswa.destroy', $s) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus siswa ini? Riwayat kunjungannya ikut terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data siswa.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $dataSiswa->links() }}
    </div>
</div>
@endsection
