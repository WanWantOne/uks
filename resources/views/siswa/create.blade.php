@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Tambah Siswa</h1>
    </div>

    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('siswa.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="nama">Nama Lengkap</label>
                    <input
                        class="form-control"
                        id="nama"
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                    >
                    @error('nama')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="kelas">Kelas</label>
                        <input
                            class="form-control"
                            id="kelas"
                            type="text"
                            name="kelas"
                            value="{{ old('kelas') }}"
                        >
                        @error('kelas')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="jurusan">Jurusan</label>
                        <input
                            class="form-control"
                            id="jurusan"
                            type="text"
                            name="jurusan"
                            value="{{ old('jurusan', 'PPLG') }}"
                        >
                        @error('jurusan')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="jenis_kelamin">Jenis Kelamin</label>
                        <select class="form-control" id="jenis_kelamin" name="jenis_kelamin">
                            <option value="">Pilih</option>
                            <option value="Laki-laki" @selected(old('jenis_kelamin') === 'Laki-laki')>
                                Laki-laki
                            </option>
                            <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>
                                Perempuan
                            </option>
                        </select>
                        @error('jenis_kelamin')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="no_hp">No. HP</label>
                        <input
                            class="form-control"
                            id="no_hp"
                            type="text"
                            name="no_hp"
                            value="{{ old('no_hp') }}"
                        >
                        @error('no_hp')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
