<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class TriviaQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            // EASY — used for questions 1–5.
            [
                'question_text' => 'Apa kepanjangan dari CPU?',
                'option_a' => 'Central Processing Unit',
                'option_b' => 'Computer Personal Unit',
                'option_c' => 'Central Program Utility',
                'option_d' => 'Core Processing User',
                'correct_option' => 'A',
                'difficulty' => 'easy',
            ],
            [
                'question_text' => 'Tag HTML yang digunakan untuk membuat hyperlink adalah ...',
                'option_a' => '<p>',
                'option_b' => '<a>',
                'option_c' => '<img>',
                'option_d' => '<div>',
                'correct_option' => 'B',
                'difficulty' => 'easy',
            ],
            [
                'question_text' => 'Manakah perangkat output yang digunakan untuk menampilkan gambar dari komputer?',
                'option_a' => 'Keyboard',
                'option_b' => 'Mouse',
                'option_c' => 'Monitor',
                'option_d' => 'Scanner',
                'correct_option' => 'C',
                'difficulty' => 'easy',
            ],
            [
                'question_text' => 'Satu byte terdiri dari berapa bit?',
                'option_a' => '4 bit',
                'option_b' => '8 bit',
                'option_c' => '16 bit',
                'option_d' => '32 bit',
                'correct_option' => 'B',
                'difficulty' => 'easy',
            ],
            [
                'question_text' => 'Perintah SQL yang digunakan untuk mengambil data dari tabel adalah ...',
                'option_a' => 'SELECT',
                'option_b' => 'INSERT',
                'option_c' => 'UPDATE',
                'option_d' => 'DELETE',
                'correct_option' => 'A',
                'difficulty' => 'easy',
            ],

            // MEDIUM — used for questions 6–10.
            [
                'question_text' => 'Apa arti kode status HTTP 404?',
                'option_a' => 'Bad Request',
                'option_b' => 'Not Found',
                'option_c' => 'Forbidden',
                'option_d' => 'OK',
                'correct_option' => 'B',
                'difficulty' => 'medium',
            ],
            [
                'question_text' => 'Apa fungsi utama DNS pada jaringan komputer?',
                'option_a' => 'Mengenkripsi semua paket jaringan',
                'option_b' => 'Mengatur kapasitas RAM komputer',
                'option_c' => 'Menerjemahkan nama domain menjadi alamat IP',
                'option_d' => 'Mempercepat proses kompilasi program',
                'correct_option' => 'C',
                'difficulty' => 'medium',
            ],
            [
                'question_text' => 'Query SQL yang benar untuk mengambil pengguna dengan age lebih dari 18 adalah ...',
                'option_a' => 'SELECT users WHERE age > 18;',
                'option_b' => 'GET * FROM users IF age > 18;',
                'option_c' => 'SELECT * FROM users WHERE age > 18;',
                'option_d' => 'SELECT * users HAVING age > 18;',
                'correct_option' => 'C',
                'difficulty' => 'medium',
            ],
            [
                'question_text' => 'Kompleksitas waktu O(n) umumnya menggambarkan ...',
                'option_a' => 'Waktu konstan',
                'option_b' => 'Waktu logaritmik',
                'option_c' => 'Waktu kuadratik',
                'option_d' => 'Waktu yang bertambah sebanding dengan jumlah input',
                'correct_option' => 'D',
                'difficulty' => 'medium',
            ],
            [
                'question_text' => 'Perintah Git untuk menyalin repository remote ke komputer lokal adalah ...',
                'option_a' => 'git push',
                'option_b' => 'git commit',
                'option_c' => 'git clone',
                'option_d' => 'git merge',
                'correct_option' => 'C',
                'difficulty' => 'medium',
            ],

            // HARD — used from question 11 onward.
            [
                'question_text' => 'Dalam prinsip ACID database, properti yang memastikan transaksi dijalankan seluruhnya atau dibatalkan seluruhnya adalah ...',
                'option_a' => 'Atomicity',
                'option_b' => 'Consistency',
                'option_c' => 'Isolation',
                'option_d' => 'Durability',
                'correct_option' => 'A',
                'difficulty' => 'hard',
            ],
            [
                'question_text' => 'Urutan three-way handshake pada TCP yang benar adalah ...',
                'option_a' => 'ACK → SYN → SYN-ACK',
                'option_b' => 'SYN → SYN-ACK → ACK',
                'option_c' => 'SYN-ACK → ACK → SYN',
                'option_d' => 'FIN → ACK → SYN',
                'correct_option' => 'B',
                'difficulty' => 'hard',
            ],
            [
                'question_text' => 'Salah satu karakteristik Third Normal Form (3NF) adalah ...',
                'option_a' => 'Semua kolom harus menyimpan angka',
                'option_b' => 'Setiap tabel wajib memiliki dua primary key',
                'option_c' => 'Tidak ada ketergantungan transitif atribut non-key terhadap key',
                'option_d' => 'Semua tabel harus memiliki kolom JSON',
                'correct_option' => 'C',
                'difficulty' => 'hard',
            ],
            [
                'question_text' => 'Struktur data yang umum digunakan oleh B-tree index pada database dirancang agar ...',
                'option_a' => 'Seluruh data selalu diurutkan secara acak',
                'option_b' => 'Pencarian hanya dapat dilakukan secara linear',
                'option_c' => 'Data hanya dapat dibaca setelah full table scan',
                'option_d' => 'Pencarian, penambahan, dan penghapusan dapat dilakukan secara efisien melalui pohon seimbang',
                'correct_option' => 'D',
                'difficulty' => 'hard',
            ],
            [
                'question_text' => 'Dalam sistem operasi, starvation pada proses terjadi ketika ...',
                'option_a' => 'Proses selalu selesai lebih cepat dari estimasi',
                'option_b' => 'CPU tidak pernah menjalankan instruksi',
                'option_c' => 'Semua proses memperoleh waktu CPU yang sama',
                'option_d' => 'Sebuah proses menunggu resource atau giliran terlalu lama karena terus tersisih',
                'correct_option' => 'D',
                'difficulty' => 'hard',
            ],
        ];

        foreach ($questions as $question) {
            Question::updateOrCreate(
                ['question_text' => $question['question_text']],
                [...$question, 'is_active' => true],
            );
        }
    }
}
