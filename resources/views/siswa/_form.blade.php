<div class="mb-3">
    <label class="form-label">NIS</label>
    <input type="text" name="nis" value="{{ old('nis', $siswa->nis ?? '') }}"
           class="form-control @error('nis') is-invalid @enderror">
    @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="nama" value="{{ old('nama', $siswa->nama ?? '') }}"
           class="form-control @error('nama') is-invalid @enderror">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kelas</label>
    <input type="text" name="kelas" value="{{ old('kelas', $siswa->kelas ?? '') }}"
           class="form-control @error('kelas') is-invalid @enderror" placeholder="XI PPLG 1">
    @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Jenis Kelamin</label>
    @php $jk = old('jenis_kelamin', $siswa->jenis_kelamin ?? ''); @endphp
    <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
        <option value="">-- Pilih --</option>
        <option value="L" @selected($jk == 'L')>Laki-laki</option>
        <option value="P" @selected($jk == 'P')>Perempuan</option>
    </select>
    @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>