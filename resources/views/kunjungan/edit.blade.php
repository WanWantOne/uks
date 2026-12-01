@extends('layouts.app')

@section('title', 'Ubah Kunjungan')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Ubah Kunjungan</h1>
    </div>

    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('kunjungan.update', $item) }}">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="siswa_id">Siswa</label>
                        <select class="form-control" id="siswa_id" name="siswa_id">
                            <option value="">Pilih Siswa</option>
                            @foreach ($siswas as $siswa)
                                <option
                                    value="{{ $siswa->id }}"
                                    @selected(old('siswa_id', $item->siswa_id) == $siswa->id)
                                >
                                    {{ $siswa->nama }} - {{ $siswa->kelas }} {{ $siswa->jurusan }}
                                </option>
                            @endforeach
                        </select>
                        @error('siswa_id')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="tanggal_kunjungan">Tanggal Kunjungan</label>
                        <input
                            class="form-control"
                            id="tanggal_kunjungan"
                            type="date"
                            name="tanggal_kunjungan"
                            value="{{ old('tanggal_kunjungan', $item->tanggal_kunjungan->format('Y-m-d')) }}"
                        >
                        @error('tanggal_kunjungan')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="obat_id">Obat</label>
                        <select class="form-control" id="obat_id" name="obat_id">
                            <option value="">Pilih Obat</option>
                            @foreach ($obats as $obat)
                                <option
                                    value="{{ $obat->id }}"
                                    @selected(old('obat_id', $item->obat_id) == $obat->id)
                                >
                                    {{ $obat->nama_obat }} (Stok {{ $obat->jumlah_stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('obat_id')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="jumlah_obat">Jumlah Obat</label>
                        <input
                            class="form-control"
                            id="jumlah_obat"
                            type="number"
                            min="1"
                            name="jumlah_obat"
                            value="{{ old('jumlah_obat', $item->jumlah_obat) }}"
                        >
                        @error('jumlah_obat')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="keluhan">Keluhan</label>
                    <textarea
                        class="form-control"
                        id="keluhan"
                        name="keluhan"
                    >{{ old('keluhan', $item->keluhan) }}</textarea>
                    @error('keluhan')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
