<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObatController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_obat'          => ['required', 'max:100'],
            'kategori'           => ['required', 'max:50'],
            'jumlah_stok'        => ['required', 'integer', 'min:0'],
            'satuan'             => ['required', 'max:20'],
            'tanggal_kadaluarsa' => ['required', 'date'],
            'foto'               => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_obat.required'          => 'Nama obat wajib diisi.',
            'kategori.required'           => 'Kategori wajib diisi.',
            'jumlah_stok.required'        => 'Jumlah stok wajib diisi.',
            'jumlah_stok.integer'         => 'Jumlah stok harus berupa angka.',
            'jumlah_stok.min'             => 'Jumlah stok tidak boleh minus.',
            'satuan.required'             => 'Satuan wajib diisi.',
            'tanggal_kadaluarsa.required' => 'Tanggal kadaluarsa wajib diisi.',
            'tanggal_kadaluarsa.date'     => 'Tanggal kadaluarsa tidak valid.',
            'foto.image'                  => 'File harus berupa gambar.',
            'foto.mimes'                  => 'Foto harus berformat jpg, jpeg, png, atau webp.',
            'foto.max'                    => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded'               => 'Foto gagal diunggah, ukuran maksimal 2 MB.',
        ];
    }

    public function index(Request $request)
    {
        $dataObat = Obat::query()
            ->when($request->q, function ($query, $q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama_obat', 'like', "%$q%")
                      ->orWhere('kategori', 'like', "%$q%");
                });
            })
            ->orderBy('nama_obat')
            ->paginate(10)
            ->withQueryString();

        return view('obat.index', compact('dataObat'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('obat', 'public');
        }

        Obat::create($validated);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function show(Obat $obat)
    {
        $obat->load(['kunjungan' => fn ($q) => $q->latest('tanggal_kunjungan'), 'kunjungan.siswa']);

        return view('obat.show', compact('obat'));
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        unset($validated['foto']);

        if ($request->hasFile('foto')) {
            if ($obat->foto) {
                Storage::disk('public')->delete($obat->foto);
            }
            $validated['foto'] = $request->file('foto')->store('obat', 'public');
        } elseif ($request->boolean('hapus_foto') && $obat->foto) {
            Storage::disk('public')->delete($obat->foto);
            $validated['foto'] = null;
        }

        $obat->update($validated);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diubah.');
    }

    public function destroy(Obat $obat)
    {
        if ($obat->kunjungan()->exists()) {
            return back()->with('error', 'Obat tidak bisa dihapus karena sudah tercatat di data kunjungan.');
        }

        if ($obat->foto) {
            Storage::disk('public')->delete($obat->foto);
        }

        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }
}
