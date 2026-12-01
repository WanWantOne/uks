<?php

namespace App\Http\Controllers;

use App\Models\kunjungan;
use App\Models\obat;
use App\Models\siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
{
    public function index()
    {
        $kunjungans = kunjungan::with(["siswa","obat"])->latest("tanggal_kunjungan")->get();
        return view('kunjungan.index', compact('kunjungans'));
    }

    public function create()
    {
        $siswas = siswa::orderBy('nama')->get();
        $obats = obat::orderBy('nama_obat')->get();

        return view('kunjungan.create', compact('siswas', 'obats'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'obat_id' => 'required|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string|max:255',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validatedData) {
            $obat = obat::whereKey($validatedData['obat_id'])->lockForUpdate()->firstOrFail();
            $jumlahObat = (int) $validatedData['jumlah_obat'];

            if ($jumlahObat > $obat->jumlah_stok) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Jumlah obat melebihi stok yang tersedia ({$obat->jumlah_stok}).",
                ]);
            }

            kunjungan::create($validatedData);
            $obat->decrement('jumlah_stok', $jumlahObat);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Kunjungan berhasil ditambahkan.');
    }

    public function show(kunjungan $kunjungan)
    {
        $kunjungan->load('siswa', 'obat');
        return view('kunjungan.show', compact('kunjungan'));
    }

    public function edit(kunjungan $kunjungan)
    {
        $siswas = siswa::orderBy('nama')->get();
        $obats = obat::orderBy('nama_obat')->get();

        return view('kunjungan.edit', ['item' => $kunjungan, 'siswas' => $siswas, 'obats' => $obats]);
    }

    public function update(Request $request, kunjungan $kunjungan)
    {
        $validatedData = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'obat_id' => 'required|exists:obats,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string|max:255',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($kunjungan, $validatedData) {
            $oldObatId = (int) $kunjungan->obat_id;
            $oldJumlahObat = (int) $kunjungan->jumlah_obat;
            $newObatId = (int) $validatedData['obat_id'];
            $newJumlahObat = (int) $validatedData['jumlah_obat'];

            if ($oldObatId === $newObatId) {
                $obat = obat::whereKey($newObatId)->lockForUpdate()->firstOrFail();
                $stokTersedia = (int) $obat->jumlah_stok + $oldJumlahObat;

                if ($newJumlahObat > $stokTersedia) {
                    throw ValidationException::withMessages([
                        'jumlah_obat' => "Jumlah obat melebihi stok yang tersedia ({$stokTersedia}).",
                    ]);
                }

                $obat->update([
                    'jumlah_stok' => $stokTersedia - $newJumlahObat,
                ]);
            } else {
                $oldObat = obat::whereKey($oldObatId)->lockForUpdate()->firstOrFail();
                $oldObat->increment('jumlah_stok', $oldJumlahObat);

                $newObat = obat::whereKey($newObatId)->lockForUpdate()->firstOrFail();
                if ($newJumlahObat > $newObat->jumlah_stok) {
                    throw ValidationException::withMessages([
                        'jumlah_obat' => "Jumlah obat melebihi stok yang tersedia ({$newObat->jumlah_stok}).",
                    ]);
                }

                $newObat->decrement('jumlah_stok', $newJumlahObat);
            }

            $kunjungan->update($validatedData);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Kunjungan berhasil diperbarui.');
    }

    public function destroy(kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            $obat = obat::whereKey($kunjungan->obat_id)->lockForUpdate()->firstOrFail();
            $obat->increment('jumlah_stok', (int) $kunjungan->jumlah_obat);
            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')->with('success', 'Kunjungan berhasil dihapus.');
    }
}

