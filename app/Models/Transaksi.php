<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'tb_transaksi';

    protected $fillable = [
        'tgl_transaksi',
        'kategori',
        'keterangan',
        'jenis_transaksi',
        'nominal',
    ];

    // Opsional: Jika Anda ingin mengambil data kategori
    public function kategoriRelation()
    {
        return $this->belongsTo(Kategori::class, 'kategori', 'nama_kategori');
    }
}
