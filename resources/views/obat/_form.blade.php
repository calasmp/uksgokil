<div class="mb-3">
    <label class="form-label">Nama Obat / Perlengkapan</label>
    <input type="text" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat ?? '') }}"
           class="form-control @error('nama_obat') is-invalid @enderror">
    @error('nama_obat') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <input type="text" name="kategori" value="{{ old('kategori', $obat->kategori ?? '') }}" list="daftar-kategori"
           class="form-control @error('kategori') is-invalid @enderror" placeholder="Obat Demam">
    <datalist id="daftar-kategori">
        @foreach (['Obat Demam', 'Obat Maag', 'Obat Batuk', 'Obat Luar', 'Perlengkapan P3K'] as $k)
            <option value="{{ $k }}">
        @endforeach
    </datalist>
    @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Jumlah Stok</label>
        <input type="number" name="jumlah_stok" min="0" value="{{ old('jumlah_stok', $obat->jumlah_stok ?? 0) }}"
               class="form-control @error('jumlah_stok') is-invalid @enderror">
        @error('jumlah_stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Satuan</label>
        <input type="text" name="satuan" value="{{ old('satuan', $obat->satuan ?? '') }}"
               class="form-control @error('satuan') is-invalid @enderror" placeholder="tablet / botol / pcs">
        @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Tanggal Kadaluarsa</label>
        <input type="date" name="tanggal_kadaluarsa"
               value="{{ old('tanggal_kadaluarsa', isset($obat) ? $obat->tanggal_kadaluarsa->format('Y-m-d') : '') }}"
               class="form-control @error('tanggal_kadaluarsa') is-invalid @enderror">
        @error('tanggal_kadaluarsa') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Foto Obat (opsional)</label>
    @if (!empty($obat->foto))
        <div class="mb-2">
            <img src="{{ asset('storage/' . $obat->foto) }}" alt="{{ $obat->nama_obat }}" class="img-thumbnail" style="max-height: 120px">
        </div>
        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapus_foto">
            <label class="form-check-label" for="hapus_foto">Hapus foto ini</label>
        </div>
    @endif
    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp"
           class="form-control @error('foto') is-invalid @enderror">
    <div class="form-text">Format jpg, jpeg, png, atau webp. Maksimal 2 MB.{{ !empty($obat->foto) ? ' Pilih file baru untuk mengganti foto.' : '' }}</div>
    @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
