<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id();
            $table->ForeignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->ForeignId('obat_id')->constrained('obats')->onDelete ('cascade');
            $table->date('tanggal_kunjungan');
            $table->text('keluhan');
            $table->integer('jumlah_obat')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};
