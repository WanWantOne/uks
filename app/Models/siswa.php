<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class siswa extends Model
{
    protected $table = 'siswas';
    
    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
        'jenis_kelamin',
        'no_hp',
    ];

    public function kunjungans()
    {
        return $this->hasMany(kunjungan::class);
    }

    private static $rules = [
        'nama' => 'required|string|max:50',
        'kelas' => 'required|string|max:10',
        'jurusan' => 'required|string|max:50',
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        'no_hp' => 'nullable|string|max:15',
    ];
}
