<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nomor_anggota' => 'ADM-2026-0001',
                'name' => 'Kepala Pustaka BookFable',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
                'kelas_jabatan' => 'Kepala Toko / Admin',
                'telepon' => '081200001111',
                'nik' => '3171000000000001',
            ]
        );

        User::updateOrCreate(
            ['email' => 'siswa@gmail.com'],
            [
                'nomor_anggota' => 'MBR-2026-0001',
                'name' => 'Daniel',
                'password' => Hash::make('Siswa12345'),
                'role' => 'user',
                'kelas_jabatan' => 'Pelanggan Umum',
                'telepon' => '081234567890',
                'nik' => '3171000000000002',
            ]
        );

        $categories = [
            ['nama' => 'Sastra & Fiksi', 'kode_ddc' => '899.221', 'deskripsi' => 'Karya sastra Indonesia dan novel fiksi pilihan'],
            ['nama' => 'Sejarah & Budaya', 'kode_ddc' => '959.8', 'deskripsi' => 'Sejarah Nusantara, biografi, dan kajian budaya'],
            ['nama' => 'Filsafat & Esai', 'kode_ddc' => '100', 'deskripsi' => 'Pemikiran kritis, etika, dan kumpulan esai reflektif'],
            ['nama' => 'Sains & Teknologi', 'kode_ddc' => '005.1', 'deskripsi' => 'Ilmu komputer, rekayasa perangkat lunak, dan sains populer'],
        ];

        $categoryMap = [];
        foreach ($categories as $catData) {
            $category = Category::updateOrCreate(
                ['nama' => $catData['nama']],
                ['kode_ddc' => $catData['kode_ddc'], 'deskripsi' => $catData['deskripsi']]
            );
            $categoryMap[$catData['nama']] = $category->id;
        }

        $books = [
            [
                'category_id' => $categoryMap['Sastra & Fiksi'],
                'judul' => 'Bumi Manusia',
                'isbn' => '978-979-97312-3-4',
                'call_number' => '899.221 TOE b',
                'penulis' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Lentera Dipantara',
                'tahun_terbit' => 2005,
                'harga' => 135000,
                'stok' => 12,
                'total_koleksi' => 12,
                'sinopsis' => 'Roman pertama Tetralogi Buru yang mengisahkan perjalanan Minke, pemuda pribumi di awal abad ke-20 yang bergulat dengan hukum kolonial, cinta Annelies, dan kesadaran kebangsaan melalui tulisan.',
            ],
            [
                'category_id' => $categoryMap['Sastra & Fiksi'],
                'judul' => 'Laut Bercerita',
                'isbn' => '978-602-42469-4-5',
                'call_number' => '899.221 CHY l',
                'penulis' => 'Leila S. Chudori',
                'penerbit' => 'Kepustakaan Populer Gramedia',
                'tahun_terbit' => 2017,
                'harga' => 115000,
                'stok' => 9,
                'total_koleksi' => 9,
                'sinopsis' => 'Kisah persahabatan, keluarga, dan kehilangan melalui sudut pandang Biru Laut serta adiknya, Asmara Jati, dalam menelusuri jejak aktivis mahasiswa menjelang reformasi 1998.',
            ],
            [
                'category_id' => $categoryMap['Sastra & Fiksi'],
                'judul' => 'Cantik Itu Luka',
                'isbn' => '978-602-03125-8-3',
                'call_number' => '899.221 KUR c',
                'penulis' => 'Eka Kurniawan',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2018,
                'harga' => 125000,
                'stok' => 7,
                'total_koleksi' => 7,
                'sinopsis' => 'Epos keluarga Dewi Ayu di kota pesisir Halimunda yang memadukan realisme magis, cerita rakyat, dan luka sejarah kolonialisme hingga pascakemerdekaan.',
            ],
            [
                'category_id' => $categoryMap['Sejarah & Budaya'],
                'judul' => 'Max Havelaar',
                'isbn' => '978-602-29107-2-5',
                'call_number' => '959.8 MUL m',
                'penulis' => 'Multatuli',
                'penerbit' => 'Qanita Klasik',
                'tahun_terbit' => 2016,
                'harga' => 98000,
                'stok' => 5,
                'total_koleksi' => 5,
                'sinopsis' => 'Karya klasik Eduard Douwes Dekker yang membuka mata dunia terhadap praktik tanam paksa dan penindasan petani kopi di Lebak, Banten pada abad ke-19.',
            ],
            [
                'category_id' => $categoryMap['Filsafat & Esai'],
                'judul' => 'Madilog',
                'isbn' => '978-602-57521-4-8',
                'call_number' => '100 MAL m',
                'penulis' => 'Tan Malaka',
                'penerbit' => 'Narasi Pustaka',
                'tahun_terbit' => 2019,
                'harga' => 110000,
                'stok' => 8,
                'total_koleksi' => 8,
                'sinopsis' => 'Risalah filsafat Materialisme, Dialektika, dan Logika yang ditulis untuk mendorong cara berpikir rasional dan ilmiah bagi masyarakat Indonesia.',
            ],
            [
                'category_id' => $categoryMap['Filsafat & Esai'],
                'judul' => 'Catatan Pinggir 1',
                'isbn' => '978-979-44445-1-1',
                'call_number' => '899.224 MOH c',
                'penulis' => 'Goenawan Mohamad',
                'penerbit' => 'Pustaka Utama Grafiti',
                'tahun_terbit' => 2011,
                'harga' => 95000,
                'stok' => 4,
                'total_koleksi' => 4,
                'sinopsis' => 'Kumpulan esai pendek yang merenungkan kemanusiaan, politik, sastra, dan keraguan manusia dengan bahasa puitis yang jernih.',
            ],
            [
                'category_id' => $categoryMap['Sains & Teknologi'],
                'judul' => 'Designing Data-Intensive Applications',
                'isbn' => '978-144-93733-2-0',
                'call_number' => '005.74 KLE d',
                'penulis' => 'Martin Kleppmann',
                'penerbit' => 'O\'Reilly Media',
                'tahun_terbit' => 2017,
                'harga' => 185000,
                'stok' => 6,
                'total_koleksi' => 6,
                'sinopsis' => 'Panduan mendalam mengenai arsitektur sistem basis data modern, replikasi, partisi, konsistensi transaksi, serta pemrosesan aliran data skala besar.',
            ],
            [
                'category_id' => $categoryMap['Sains & Teknologi'],
                'judul' => 'Refactoring: Improving the Design of Existing Code',
                'isbn' => '978-013-47575-9-9',
                'call_number' => '005.1 FOW r',
                'penulis' => 'Martin Fowler',
                'penerbit' => 'Addison-Wesley',
                'tahun_terbit' => 2018,
                'harga' => 165000,
                'stok' => 0,
                'total_koleksi' => 3,
                'sinopsis' => 'Katalog teknik restrukturisasi kode perangkat lunak secara bertahap dan teruji tanpa mengubah perilaku eksternal program.',
            ],
        ];

        foreach ($books as $bookData) {
            Book::updateOrCreate(
                ['isbn' => $bookData['isbn']],
                $bookData
            );
        }
    }
}
