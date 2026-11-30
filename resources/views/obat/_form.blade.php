<div class="mb-3">
    <label class="form-label">Nama Obat</label>
    <input type="text" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat ?? '') }}"
           class="form-control @error('nama_obat') is-invalid @enderror">
    @error('nama_obat') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Jenis</label>
    @php $jenis = old('jenis', $obat->jenis ?? ''); @endphp
    <select name="jenis" class="form-select @error('jenis') is-invalid @enderror">
        <option value="">-- Pilih --</option>
        @foreach (['Tablet', 'Sirup', 'Cair', 'Salep', 'P3K'] as $j)
            <option value="{{ $j }}" @selected($jenis == $j)>{{ $j }}</option>
        @endforeach
    </select>
    @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-6 mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" min="0" value="{{ old('stok', $obat->stok ?? 0) }}"
               class="form-control @error('stok') is-invalid @enderror">
        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-6 mb-3">
        <label class="form-label">Satuan</label>
        <input type="text" name="satuan" value="{{ old('satuan', $obat->satuan ?? '') }}"
               class="form-control @error('satuan') is-invalid @enderror" placeholder="tablet / botol / pcs">
        @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>