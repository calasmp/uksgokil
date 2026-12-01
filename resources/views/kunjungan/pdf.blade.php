<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2 { text-align: center; margin: 0; }
        p.sub { text-align: center; margin: 4px 0 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 5px; }
        th { background: #d1e7dd; }
    </style>
</head>
<body>
    <h2>Laporan Kunjungan UKS</h2>
    <p class="sub">
        Dicetak {{ now()->format('d-m-Y H:i') }}
    </p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Keluhan</th>
                <th>Obat</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($data as $k)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $k->tanggal_kunjungan->format('d-m-Y') }}</td>
                <td>{{ $k->siswa->nama }}</td>
                <td>{{ $k->siswa->kelas }}</td>
                <td>{{ $k->siswa->jurusan }}</td>
                <td>{{ $k->keluhan }}</td>
                <td>{{ $k->obat->nama_obat }}</td>
                <td>{{ $k->jumlah_obat }} {{ $k->obat->satuan }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align: center">Tidak ada data.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
    <p>Total kunjungan: {{ $data->count() }}</p>
</body>
</html>
