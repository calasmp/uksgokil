<div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="nama" value="{{ old('nama', $siswa->nama ?? '') }}"
           class="form-control @error('nama') is-invalid @enderror">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kelas</label>
        <input type="text" name="kelas" value="{{ old('kelas', $siswa->kelas ?? '') }}"
               class="form-control @error('kelas') is-invalid @enderror" placeholder="XI PPLG 1">
        @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Jurusan</label>
        <input type="text" name="jurusan" value="{{ old('jurusan', $siswa->jurusan ?? '') }}"
               class="form-control @error('jurusan') is-invalid @enderror" placeholder="PPLG">
        @error('jurusan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Jenis Kelamin</label>
        @php $jk = old('jenis_kelamin', $siswa->jenis_kelamin ?? ''); @endphp
        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
            <option value="">-- Pilih --</option>
            <option value="L" @selected($jk == 'L')>Laki-laki</option>
            <option value="P" @selected($jk == 'P')>Perempuan</option>
        </select>
        @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">No HP Siswa / Orang Tua</label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $siswa->no_hp ?? '') }}"
               class="form-control @error('no_hp') is-invalid @enderror" placeholder="08xxxxxxxxxx">
        @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
