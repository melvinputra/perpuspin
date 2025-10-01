<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'description' => 'Novel yang menceritakan tentang perjuangan anak-anak untuk mendapatkan pendidikan di Belitung.',
                'isbn' => '9786020314822',
                'publisher' => 'Bentang Pustaka',
                'publish_year' => 2005,
                'category' => 'Novel',
                'stock' => 5,
                'total_stock' => 5,
                'status' => 'available',
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'description' => 'Novel pertama dari Tetralogi Buru yang menceritakan kehidupan pribumi di era kolonial.',
                'isbn' => '9786020377308',
                'publisher' => 'Lentera Dipantara',
                'publish_year' => 1980,
                'category' => 'Sejarah',
                'stock' => 3,
                'total_stock' => 3,
                'status' => 'available',
            ],
            [
                'title' => 'Matematika SMA Kelas 12',
                'author' => 'Tim Penulis',
                'description' => 'Buku pelajaran matematika untuk siswa SMA kelas 12 semester 1 dan 2.',
                'isbn' => '9786024526789',
                'publisher' => 'Erlangga',
                'publish_year' => 2022,
                'category' => 'Pelajaran',
                'stock' => 10,
                'total_stock' => 10,
                'status' => 'available',
            ],
            [
                'title' => 'Fisika Modern',
                'author' => 'Dr. Bambang Murdaka',
                'description' => 'Buku tentang konsep-konsep fisika modern untuk tingkat SMA dan mahasiswa.',
                'isbn' => '9786021234567',
                'publisher' => 'ITB Press',
                'publish_year' => 2021,
                'category' => 'Sains',
                'stock' => 7,
                'total_stock' => 7,
                'status' => 'available',
            ],
            [
                'title' => 'Sejarah Indonesia',
                'author' => 'Prof. Sartono Kartodirdjo',
                'description' => 'Buku sejarah Indonesia lengkap dari masa prasejarah hingga reformasi.',
                'isbn' => '9786028397456',
                'publisher' => 'Ombak',
                'publish_year' => 2019,
                'category' => 'Sejarah',
                'stock' => 4,
                'total_stock' => 4,
                'status' => 'available',
            ],
            [
                'title' => 'Bahasa Inggris Advanced',
                'author' => 'John Smith',
                'description' => 'Buku pembelajaran bahasa Inggris tingkat lanjut dengan fokus pada grammar dan conversation.',
                'isbn' => '9786025678901',
                'publisher' => 'Cambridge',
                'publish_year' => 2023,
                'category' => 'Bahasa',
                'stock' => 8,
                'total_stock' => 8,
                'status' => 'available',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        $this->command->info('Sample books berhasil dibuat!');
    }
}


