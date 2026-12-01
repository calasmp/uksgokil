<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
{
    private function rules(): array
    {
        return [
            'siswa_id'          => ['required', 'exists:siswa,id'],
            'obat_id'           => ['required', 'exists:obat,id'],
            'tanggal_kunjungan' => ['required', 'date', 'before_or_equal:today'],
            'keluhan'           => ['required', 'string', 'max:500'],
            'jumlah_obat'       => ['required', 'integer', 'min:1'],
        ];
    }

    private function messages(): array
    {
        return [
            'siswa_id.required'                 => 'Pilih siswa yang berkunjung.',
            'obat_id.required'                  => 'Pilih obat yang diberikan.',
            'tanggal_kunjungan.required'        => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.before_or_equal' => 'Tanggal kunjungan tidak boleh melebihi hari ini.',
            'keluhan.required'                  => 'Keluhan wajib diisi.',
            'jumlah_obat.required'              => 'Jumlah obat wajib diisi.',
            'jumlah_obat.min'                   => 'Jumlah obat minimal 1.',
        ];
    }

    private function kurangiStok(int $obatId, int $jumlah): void
    {
        $obat = Obat::lockForUpdate()->findOrFail($obatId);

        if ($obat->jumlah_stok < $jumlah) {
            throw ValidationException::withMessages([
                'jumlah_obat' => "Stok {$obat->nama_obat} tidak cukup (sisa {$obat->jumlah_stok} {$obat->satuan}).",
            ]);
        }

        $obat->decrement('jumlah_stok', $jumlah);
    }

    public static function cari(Request $request)
    {
        return Kunjungan::with(['siswa', 'obat'])
            ->when($request->q, function ($query, $q) {
                $query->where(function ($w) use ($q) {
                    $w->whereHas('siswa', fn ($s) => $s->where('nama', 'like', "%$q%"))
                      ->orWhereHas('obat', fn ($o) => $o->where('nama_obat', 'like', "%$q%"))
                      ->orWhere('keluhan', 'like', "%$q%");
                });
            });
    }

    public function index(Request $request)
    {
        $dataKunjungan = self::cari($request)
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('kunjungan.index', compact('dataKunjungan'));
    }

    public function create()
    {
        $siswa = Siswa::orderBy('nama')->get();
        $obat  = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.create', compact('siswa', 'obat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        DB::transaction(function () use ($validated) {
            $this->kurangiStok($validated['obat_id'], $validated['jumlah_obat']);
            Kunjungan::create($validated);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dicatat.');
    }

    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['siswa', 'obat']);

        return view('kunjungan.show', compact('kunjungan'));
    }

    public function edit(Kunjungan $kunjungan)
    {
        $siswa = Siswa::orderBy('nama')->get();
        $obat  = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.edit', compact('kunjungan', 'siswa', 'obat'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        DB::transaction(function () use ($validated, $kunjungan) {
            Obat::where('id', $kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);
            $this->kurangiStok($validated['obat_id'], $validated['jumlah_obat']);
            $kunjungan->update($validated);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil diubah.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dihapus.');
    }
}
