<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Novel;
use App\Models\Genre;

class NovelSeeder extends Seeder
{
    public function run(): void
    {
        // Menghapus data novel lama saja
        Novel::query()->delete();

        $dataNovel = [
            [
                'genre' => 'Romance',
                'judul_novel' => 'Laut Bercerita',
                'nama_penulis' => 'Leila S. Chudori',
                'tahun_terbit' => 2017,
                'penerbit' => 'Kepustakaan Populer Gramedia',
                'jumlah_halaman' => 379,
                'sinopsis' => 'Kisah perjuangan mahasiswa pada masa Orde Baru.',
                'status' => 'Tersedia',
            ],
            [
                'genre' => 'Drama',
                'judul_novel' => 'Laskar Pelangi',
                'nama_penulis' => 'Andrea Hirata',
                'tahun_terbit' => 2005,
                'penerbit' => 'Bentang Pustaka',
                'jumlah_halaman' => 529,
                'sinopsis' => 'Kisah perjuangan anak-anak Belitung dalam meraih pendidikan.',
                'status' => 'Tersedia',
            ],
            [
                'genre' => 'Drama',
                'judul_novel' => 'Bumi Manusia',
                'nama_penulis' => 'Pramoedya Ananta Toer',
                'tahun_terbit' => 1980,
                'penerbit' => 'Hasta Mitra',
                'jumlah_halaman' => 535,
                'sinopsis' => 'Kisah kehidupan dan perjuangan pada masa kolonial.',
                'status' => 'Tersedia',
            ],
            [
                'genre' => 'Drama',
                'judul_novel' => 'Negeri 5 Menara',
                'nama_penulis' => 'Ahmad Fuadi',
                'tahun_terbit' => 2009,
                'penerbit' => 'Gramedia Pustaka Utama',
                'jumlah_halaman' => 424,
                'sinopsis' => 'Kisah enam santri yang mengejar impian dan cita-cita.',
                'status' => 'Tersedia',
            ],
            [
                'genre' => 'Romance',
                'judul_novel' => 'Perahu Kertas',
                'nama_penulis' => 'Dee Lestari',
                'tahun_terbit' => 2009,
                'penerbit' => 'Bentang Pustaka',
                'jumlah_halaman' => 444,
                'sinopsis' => 'Kisah persahabatan, cinta, dan perjalanan meraih impian.',
                'status' => 'Tersedia',
            ],
            [
                'genre' => 'Romance',
                'judul_novel' => 'Dilan 1990',
                'nama_penulis' => 'Pidi Baiq',
                'tahun_terbit' => 2014,
                'penerbit' => 'Pastel Books',
                'jumlah_halaman' => 332,
                'sinopsis' => 'Kisah cinta remaja Dilan dan Milea.',
                'status' => 'Tersedia',
            ],
        ];

        foreach ($dataNovel as $data) {
            $genre = Genre::firstOrCreate(
                ['nama_genre' => $data['genre']],
                [
                    'deskripsi' => 'Genre cerita ' . $data['genre'],
                    'asal_genre' => 'Indonesia',
                    'status' => 'Aktif',
                ]
            );

            Novel::create([
                'genre_id' => $genre->id,
                'judul_novel' => $data['judul_novel'],
                'nama_penulis' => $data['nama_penulis'],
                'tahun_terbit' => $data['tahun_terbit'],
                'penerbit' => $data['penerbit'],
                'jumlah_halaman' => $data['jumlah_halaman'],
                'sinopsis' => $data['sinopsis'],
                'status' => $data['status'],
            ]);
        }
    }
}
