<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kunjungan extends Model
{
    protected $table = 'kunjungans';

    protected $fillable = [
        'siswa_id',
        'obat_id',
        'tanggal_kunjungan',
        'keluhan',
        'jumlah_obat',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
    ];
    
    public function siswa()
    {
        return $this->belongsTo(siswa::class);
    }

    public function obat()
    {
        return $this->belongsTo(obat::class);
    }

    private static $rules = [
        'siswa_id' => 'required|exists:siswas,id',
        'obat_id' => 'required|exists:obats,id',
        'tanggal_kunjungan' => 'required|date',
        'keluhan' => 'required|string|max:255',
        'jumlah_obat' => 'required|integer|min:1',
    ];
    
}
