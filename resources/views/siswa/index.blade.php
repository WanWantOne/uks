@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Data Siswa</h1>
        <a class="btn btn-primary" href="{{ route('siswa.create') }}">Tambah Siswa</a>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswas as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->kelas }}</td>
                            <td>{{ $item->jurusan }}</td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td>{{ $item->no_hp ?: '-' }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-edit" href="{{ route('siswa.edit', $item) }}">Edit</a>
                                    <form
                                        method="POST"
                                        action="{{ route('siswa.destroy', $item) }}"
                                        onsubmit="return confirm('Hapus data siswa ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-cell">Data siswa tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
