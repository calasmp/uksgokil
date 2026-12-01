<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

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
        Obat::create($request->validate($this->rules(), $this->messages()));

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
        $obat->update($request->validate($this->rules(), $this->messages()));

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diubah.');
    }

    public function destroy(Obat $obat)
    {
        if ($obat->kunjungan()->exists()) {
            return back()->with('error', 'Obat tidak bisa dihapus karena sudah tercatat di data kunjungan.');
        }

        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }
}
