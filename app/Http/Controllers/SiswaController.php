<?php

namespace App\Http\Controllers;

use App\Models\siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = siswa::query()
            ->orderBy('nama')
            ->get();

        return view('siswa.index', compact('siswas'));
    }
   
    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:50',
            'kelas' => 'required|string|max:10',
            'jurusan' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_hp' => 'nullable|string|max:15',
        ], [
            'nama.required' => 'Nama siswa harus diisi.',
            'kelas.required' => 'Kelas siswa harus diisi.',
            'jurusan.required' => 'Jurusan siswa harus diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin siswa harus dipilih.',
            'no_hp.max' => 'Nomor HP siswa tidak boleh lebih dari 15 karakter.',
        ]);

        siswa::create($validatedData);

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function show(siswa $siswa)
    {
        $siswa->load('kunjungans.obat');
        return view('siswa.show', compact('siswa'));
    }

    public function edit(siswa $siswa)
    {
        return view('siswa.edit', ['item' => $siswa]);
    }

    public function update(Request $request, siswa $siswa)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:50',
            'kelas' => 'required|string|max:10',
            'jurusan' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_hp' => 'nullable|string|max:15',
        ], [
            'nama.required' => 'Nama siswa harus diisi.',
            'kelas.required' => 'Kelas siswa harus diisi.',
            'jurusan.required' => 'Jurusan siswa harus diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin siswa harus dipilih.',
            'no_hp.max' => 'Nomor HP siswa tidak boleh lebih dari 15 karakter.',
        ]);

        $siswa->update($validatedData);

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }
}

