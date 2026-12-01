<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'          => ['required', 'max:100'],
            'kelas'         => ['required', 'max:20'],
            'jurusan'       => ['required', 'max:50'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp'         => ['required', 'regex:/^[0-9]{10,15}$/'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama.required'          => 'Nama wajib diisi.',
            'kelas.required'         => 'Kelas wajib diisi.',
            'jurusan.required'       => 'Jurusan wajib diisi.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin.',
            'no_hp.required'         => 'No HP wajib diisi.',
            'no_hp.regex'            => 'No HP harus berupa angka 10-15 digit.',
        ];
    }

    public function index(Request $request)
    {
        $dataSiswa = Siswa::withCount('kunjungan')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%$q%")
                      ->orWhere('kelas', 'like', "%$q%")
                      ->orWhere('no_hp', 'like', "%$q%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.index', compact('dataSiswa'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        Siswa::create($request->validate($this->rules(), $this->messages()));

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load(['kunjungan' => fn ($q) => $q->latest('tanggal_kunjungan'), 'kunjungan.obat']);

        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $siswa->update($request->validate($this->rules(), $this->messages()));

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diubah.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
