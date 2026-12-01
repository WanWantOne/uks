<?php

namespace Tests\Feature;

use App\Models\obat;
use App\Models\siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KunjunganTest extends TestCase
{
    use RefreshDatabase;

    public function test_kunjungan_cannot_be_saved_when_medicine_quantity_exceeds_stock(): void
    {
        $siswa = siswa::create([
            'nama' => 'Siswa Uji',
            'kelas' => '10',
            'jurusan' => 'IPA',
            'jenis_kelamin' => 'Laki-laki',
        ]);
        $obat = obat::create([
            'nama_obat' => 'Obat Uji',
            'kategori' => 'Tablet',
            'jumlah_stok' => 2,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-01',
        ]);

        $response = $this->post(route('kunjungan.store'), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Keluhan uji',
            'jumlah_obat' => 3,
        ]);

        $response->assertSessionHasErrors('jumlah_obat');
        $this->assertDatabaseCount('kunjungans', 0);
    }

    public function test_kunjungan_can_be_saved_when_medicine_quantity_matches_stock(): void
    {
        $siswa = siswa::create([
            'nama' => 'Siswa Uji',
            'kelas' => '10',
            'jurusan' => 'IPA',
            'jenis_kelamin' => 'Laki-laki',
        ]);
        $obat = obat::create([
            'nama_obat' => 'Obat Uji',
            'kategori' => 'Tablet',
            'jumlah_stok' => 2,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-01',
        ]);

        $response = $this->post(route('kunjungan.store'), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Keluhan uji',
            'jumlah_obat' => 2,
        ]);

        $response->assertRedirect(route('kunjungan.index'));
        $this->assertDatabaseHas('kunjungans', [
            'obat_id' => $obat->id,
            'jumlah_obat' => 2,
        ]);
        $this->assertDatabaseHas('obats', [
            'id' => $obat->id,
            'jumlah_stok' => 0,
        ]);
    }

    public function test_updating_kunjungan_adjusts_medicine_stock(): void
    {
        $siswa = siswa::create([
            'nama' => 'Siswa Uji',
            'kelas' => '10',
            'jurusan' => 'IPA',
            'jenis_kelamin' => 'Laki-laki',
        ]);
        $obat = obat::create([
            'nama_obat' => 'Obat Uji',
            'kategori' => 'Tablet',
            'jumlah_stok' => 5,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-01',
        ]);

        $kunjungan = \App\Models\kunjungan::create([
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Keluhan lama',
            'jumlah_obat' => 2,
        ]);
        $obat->update(['jumlah_stok' => 3]);

        $response = $this->put(route('kunjungan.update', $kunjungan), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Keluhan baru',
            'jumlah_obat' => 1,
        ]);

        $response->assertRedirect(route('kunjungan.index'));
        $this->assertDatabaseHas('obats', [
            'id' => $obat->id,
            'jumlah_stok' => 4,
        ]);
    }

    public function test_deleting_kunjungan_restores_medicine_stock(): void
    {
        $siswa = siswa::create([
            'nama' => 'Siswa Uji',
            'kelas' => '10',
            'jurusan' => 'IPA',
            'jenis_kelamin' => 'Laki-laki',
        ]);
        $obat = obat::create([
            'nama_obat' => 'Obat Uji',
            'kategori' => 'Tablet',
            'jumlah_stok' => 3,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-01',
        ]);
        $kunjungan = \App\Models\kunjungan::create([
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Keluhan uji',
            'jumlah_obat' => 2,
        ]);

        $response = $this->delete(route('kunjungan.destroy', $kunjungan));

        $response->assertRedirect(route('kunjungan.index'));
        $this->assertDatabaseHas('obats', [
            'id' => $obat->id,
            'jumlah_stok' => 5,
        ]);
        $this->assertDatabaseMissing('kunjungans', ['id' => $kunjungan->id]);
    }
}
