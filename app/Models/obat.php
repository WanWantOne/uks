<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class obat extends Model
{
    protected $table = 'obats';
    
    protected $fillable = [
        'nama_obat',
        'kategori',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa',
    ];

    public function kunjungans()
    {
        return $this->hasMany(kunjungan::class);
    }
    private static $rules = [
        'nama_obat' => 'required|string|max:100',
        'kategori' => 'required|string|max:50',
        'jumlah_stok' => 'required|string|max:20',
        'satuan' => 'required|string|max:20',
        'tanggal_kadaluarsa' => 'required|date',
    ];

}
