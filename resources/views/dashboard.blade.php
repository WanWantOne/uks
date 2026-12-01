@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Siswa</div>
            <div class="stat-value">{{ $stats['siswa'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Jenis Obat</div>
            <div class="stat-value">{{ $stats['obat'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Kunjungan</div>
            <div class="stat-value">{{ $stats['kunjungan'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Stok Obat</div>
            <div class="stat-value">{{ $stats['stok'] }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <strong>Kunjungan Terbaru</strong>
        </div>
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjunganTerbaru as $item)
                        <tr>
                            <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td>
                            <td>{{ $item->siswa->nama }}</td>
                            <td>{{ $item->keluhan }}</td>
                            <td>{{ $item->obat->nama_obat }}</td>
                            <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-cell">Belum ada kunjungan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
