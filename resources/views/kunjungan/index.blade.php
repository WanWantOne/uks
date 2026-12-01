@extends('layouts.app')

@section('title', 'Data Kunjungan')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Data Kunjungan</h1>
        <a class="btn btn-primary" href="{{ route('kunjungan.create') }}">Tambah Kunjungan</a>
    </div>

    <div class="card">
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjungans as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                            <td>{{ $item->siswa->nama }}</td>
                            <td>{{ $item->keluhan }}</td>
                            <td>{{ $item->obat->nama_obat }}</td>
                            <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-edit" href="{{ route('kunjungan.edit', $item) }}">Edit</a>
                                    <form
                                        method="POST"
                                        action="{{ route('kunjungan.destroy', $item) }}"
                                        onsubmit="return confirm('Hapus data kunjungan ini?')"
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
                            <td colspan="7" class="empty-cell">Belum ada data kunjungan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
