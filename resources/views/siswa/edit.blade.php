@extends('layouts.app')

@section('title', 'Ubah Siswa')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Ubah Siswa</h1>
    </div>

    <div class="card form-card">
        <div class="card-body">
            <form method="POST" action="{{ route('siswa.update', $item) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="nama">Nama Lengkap</label>
                    <input
                        class="form-control"
                        id="nama"
                        type="text"
                        name="nama"
                        value="{{ old('nama', $item->nama) }}"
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
                            value="{{ old('kelas', $item->kelas) }}"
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
                            value="{{ old('jurusan', $item->jurusan) }}"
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
                            <option
                                value="Laki-laki"
                                @selected(old('jenis_kelamin', $item->jenis_kelamin) === 'Laki-laki')
                            >
                                Laki-laki
                            </option>
                            <option
                                value="Perempuan"
                                @selected(old('jenis_kelamin', $item->jenis_kelamin) === 'Perempuan')
                            >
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
                            value="{{ old('no_hp', $item->no_hp) }}"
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
