<?php

namespace App\Http\Controllers;

use App\Models\obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obats = obat::query()
            ->orderBy('nama_obat')
            ->get();

        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_obat' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:20',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        obat::create($validatedData);

        return redirect()->route('obat.index')->with('success', 'Obat berhasil ditambahkan.');
    }

    public function show(obat $obat)
    {
        $siswa = $obat->kunjungans()->with('siswa')->get();
        return view('obat.show', compact('obat'));
    }

    public function edit(obat $obat)
    {
        return view('obat.edit', ['item' => $obat]);
    }

    public function update(Request $request, obat $obat)
    {
        $validatedData = $request->validate([
            'nama_obat' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:20',
            'tanggal_kadaluarsa' => 'required|date',
        ]);

        $obat->update($validatedData);

        return redirect()->route('obat.index')->with('success', 'Obat berhasil diperbarui.');
    }

    public function destroy(obat $obat)
    {
        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Obat berhasil dihapus.');
    }
}

