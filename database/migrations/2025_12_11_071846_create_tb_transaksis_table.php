<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_transaksi', function (Blueprint $table) {
            $table->id();
            $table->date('tgl_transaksi'); // Sesuai Gambar 2
            $table->string('kategori'); // Akan menyimpan nama kategori, atau Anda bisa menggunakan Foreign Key ke tb_kategori
            $table->string('keterangan'); // Sesuai Gambar 2
            $table->enum('jenis_transaksi', ['Masuk', 'Keluar']); // Sesuai Gambar 1 ('Jenis')
            $table->unsignedBigInteger('nominal'); // Sesuai Gambar 1 ('Total')
            // $table->foreignId('user_id')->constrained('users'); // Opsional: Untuk menghubungkan ke pengguna
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_transaksi');
    }
};
