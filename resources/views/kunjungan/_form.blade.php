<div class="mb-3">
    <label class="form-label">Siswa</label>
    <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror">
        <option value="">-- Pilih Siswa --</option>
        @foreach ($siswa as $s)
            <option value="{{ $s->id }}" @selected(old('siswa_id', $kunjungan->siswa_id ?? '') == $s->id)>
                {{ $s->nis }} - {{ $s->nama }} ({{ $s->kelas }})
            </option>
        @endforeach
    </select>
    @error('siswa_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Tanggal &amp; Jam Kunjungan</label>
    <input type="datetime-local" name="tanggal_kunjungan"
           value="{{ old('tanggal_kunjungan', isset($kunjungan) ? $kunjungan->tanggal_kunjungan->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
           class="form-control @error('tanggal_kunjungan') is-invalid @enderror">
    @error('tanggal_kunjungan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Keluhan</label>
    <textarea name="keluhan" rows="3" class="form-control @error('keluhan') is-invalid @enderror">{{ old('keluhan', $kunjungan->keluhan ?? '') }}</textarea>
    @error('keluhan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-8 mb-3">
        <label class="form-label">Obat yang Diberikan</label>
        <select name="obat_id" class="form-select @error('obat_id') is-invalid @enderror">
            <option value="">-- Pilih Obat --</option>
            @foreach ($obat as $o)
                <option value="{{ $o->id }}" @selected(old('obat_id', $kunjungan->obat_id ?? '') == $o->id)>
                    {{ $o->nama_obat }} (stok: {{ $o->stok }} {{ $o->satuan }})
                </option>
            @endforeach
        </select>
        @error('obat_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah_obat" min="1" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat ?? 1) }}"
               class="form-control @error('jumlah_obat') is-invalid @enderror">
        @error('jumlah_obat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Tindakan (opsional)</label>
    <textarea name="tindakan" rows="2" class="form-control">{{ old('tindakan', $kunjungan->tindakan ?? '') }}</textarea>
</div>