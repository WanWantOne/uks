@extends('layouts.app')

@section('title', 'Data Obat')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Data Obat</h1>
        <a class="btn btn-primary" href="{{ route('obat.create') }}">Tambah Obat</a>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Jumlah Stok</th>
                        <th>Satuan</th>
                        <th>Tanggal Kadaluarsa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obats as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->nama_obat }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>{{ $item->jumlah_stok }}</td>
                            <td>{{ $item->satuan }}</td>
                            <td>{{ $item->tanggal_kadaluarsa }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-edit" href="{{ route('obat.edit', $item) }}">Edit</a>
                                    <form
                                        method="POST"
                                        action="{{ route('obat.destroy', $item) }}"
                                        onsubmit="return confirm('Hapus data obat ini?')"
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
                            <td colspan="7" class="empty-cell">Belum ada data obat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
