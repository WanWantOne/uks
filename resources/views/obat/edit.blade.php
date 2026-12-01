@extends('layouts.app')

@section('title', 'Ubah Obat')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Ubah Obat</h1>
    </div>

    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('obat.update', $item) }}">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="nama_obat">Nama Obat</label>
                        <input
                            class="form-control"
                            id="nama_obat"
                            type="text"
                            name="nama_obat"
                            value="{{ old('nama_obat', $item->nama_obat) }}"
                        >
                        @error('nama_obat')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="kategori">Kategori</label>
                        <input
                            class="form-control"
                            id="kategori"
                            type="text"
                            name="kategori"
                            value="{{ old('kategori', $item->kategori) }}"
                        >
                        @error('kategori')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="jumlah_stok">Jumlah Stok</label>
                        <input
                            class="form-control"
                            id="jumlah_stok"
                            type="number"
                            min="0"
                            name="jumlah_stok"
                            value="{{ old('jumlah_stok', $item->jumlah_stok) }}"
                        >
                        @error('jumlah_stok')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="satuan">Satuan</label>
                        <input
                            class="form-control"
                            id="satuan"
                            type="text"
                            name="satuan"
                            value="{{ old('satuan', $item->satuan) }}"
                        >
                        @error('satuan')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="tanggal_kadaluarsa">Tanggal Kadaluarsa</label>
                    <input
                        class="form-control"
                        id="tanggal_kadaluarsa"
                        type="date"
                        name="tanggal_kadaluarsa"
                        value="{{ old('tanggal_kadaluarsa', $item->tanggal_kadaluarsa) }}"
                    >
                    @error('tanggal_kadaluarsa')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
