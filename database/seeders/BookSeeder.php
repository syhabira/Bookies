<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    /**
     * Seed the books table with a curated catalogue.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Jejak Langkah Nusantara',
                'author' => 'Raka Pratama',
                'category' => 'Sejarah',
                'quantity' => 9,
                'description' => 'Kisah perjalanan bangsa Indonesia dari era kerajaan sampai masa modern, disampaikan dengan gaya bercerita yang mudah diikuti.',
            ],
            [
                'title' => 'Algoritma untuk Semua',
                'author' => 'Nina Putri',
                'category' => 'Teknologi',
                'quantity' => 12,
                'description' => 'Panduan algoritma praktis untuk pelajar dan pengembang pemula yang ingin memahami logika pemrograman secara bertahap.',
            ],
            [
                'title' => 'Rahasia Galaksi',
                'author' => 'Dimas Astono',
                'category' => 'Sains',
                'quantity' => 7,
                'description' => 'Eksplorasi singkat mengenai pembentukan tata surya, fenomena kosmik, dan kehidupan para astronom dalam mengeksplorasi luar angkasa.',
            ],
            [
                'title' => 'Psikologi Belajar Modern',
                'author' => 'Laras Widuri',
                'category' => 'Psikologi',
                'quantity' => 6,
                'description' => 'Referensi yang memadukan teori psikologi perkembangan dengan strategi belajar efektif untuk siswa dan guru.',
            ],
            [
                'title' => 'Petualangan di Negeri Awan',
                'author' => 'Saskia Ramadhani',
                'category' => 'Fiksi Anak',
                'quantity' => 10,
                'description' => 'Cerita fantasi penuh imajinasi yang mengajarkan pentingnya persahabatan, keberanian, dan empati bagi pembaca muda.',
            ],
            [
                'title' => 'Rumus Cepat Matematika',
                'author' => 'Budi Santosa',
                'category' => 'Referensi',
                'quantity' => 15,
                'description' => 'Koleksi rumus dan trik matematika praktis yang dirancang untuk membantu persiapan ujian dan kompetisi akademik.',
            ],
            [
                'title' => 'Mengenal Biologi Laut',
                'author' => 'Clara Dwi',
                'category' => 'Biologi',
                'quantity' => 8,
                'description' => 'Pembahasan mengenai keanekaragaman hayati lautan Indonesia, mulai dari ekosistem terumbu karang hingga konservasi.',
            ],
            [
                'title' => 'Ekonomi Kreatif di Era Digital',
                'author' => 'Hendra Saputra',
                'category' => 'Bisnis',
                'quantity' => 5,
                'description' => 'Strategi membangun usaha kreatif dengan memanfaatkan platform digital, dilengkapi studi kasus pelaku industri lokal.',
            ],
            [
                'title' => 'Seni Musik Nusantara',
                'author' => 'Melati Ardana',
                'category' => 'Seni & Budaya',
                'quantity' => 11,
                'description' => 'Pengantar komprehensif terhadap alat musik tradisional Indonesia dan perkembangan musik kontemporer.',
            ],
            [
                'title' => 'Dasar-Dasar Robotika',
                'author' => 'Yusuf Rahadian',
                'category' => 'Teknologi',
                'quantity' => 9,
                'description' => 'Materi robotika tingkat awal yang mencakup pengenalan sensor, aktuator, serta pemrograman mikrokontroler sederhana.',
            ],
            [
                'title' => 'Strategi Debat Efektif',
                'author' => 'Putri Mawarni',
                'category' => 'Pengembangan Diri',
                'quantity' => 6,
                'description' => 'Panduan latihan debat dengan teknik penyusunan argumen, retorika, dan manajemen waktu untuk kompetisi sekolah.',
            ],
            [
                'title' => 'Atlas Flora Tropis',
                'author' => 'Bagas Wirawan',
                'category' => 'Geografi',
                'quantity' => 7,
                'description' => 'Atlas visual berisi ilustrasi flora tropis Indonesia, dilengkapi data distribusi dan manfaat ekologisnya.',
            ],
        ];

        foreach ($books as $data) {
            $slug = Str::slug($data['title']);

            Book::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $data['title'],
                    'slug' => $slug,
                    'author' => $data['author'],
                    'category' => $data['category'],
                    'cover_image_path' => $data['cover_image_path'] ?? null,
                    'quantity' => $data['quantity'],
                    'description' => $data['description'],
                ],
            );
        }
    }
}
