<?php
namespace App\Http\Controllers;
use App\Models\kunjungan;
use App\Models\obat;
use App\Models\siswa;
class Dashboard extends Controller
{
    public function index()
    {
        $stats = ['siswa'=>siswa::count(),'obat'=>obat::count(),'kunjungan'=>kunjungan::count(),'stok'=>obat::sum('jumlah_stok')];
        $kunjunganTerbaru = kunjungan::with(['siswa','obat'])->latest('tanggal_kunjungan')->take(5)->get();
        return view('dashboard', compact('stats','kunjunganTerbaru'));
    }
}
