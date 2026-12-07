<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Novel extends Model
{
    use HasFactory;

    protected $fillable = [
        'genre_id',
        'judul_novel',
        'nama_penulis',
        'tahun_terbit',
        'penerbit',
        'jumlah_halaman',
        'sinopsis',
        'status',
    ];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}