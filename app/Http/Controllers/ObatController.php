<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_obat' => 'required|max:100',
            'jenis'     => 'required|max:50',
            'stok'      => 'required|integer|min:0',
            'satuan'    => 'required|max:20',
        ];
    }

    private function messages(): array
    {
        return [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'jenis.required'     => 'Pilih jenis obat.',
            'stok.required'      => 'Stok wajib diisi.',
            'stok.integer'       => 'Stok harus berupa angka.',
            'stok.min'           => 'Stok tidak boleh minus.',
            'satuan.required'    => 'Satuan wajib diisi.',
        ];
    }

    public function index(Request $request)
    {
        $dataObat = Obat::query()
            ->when($request->q, fn ($query, $q) => $query->where('nama_obat', 'like', "%$q%"))
            ->when($request->jenis, fn ($query, $j) => $query->where('jenis', $j))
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

        $obat->update($validated);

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