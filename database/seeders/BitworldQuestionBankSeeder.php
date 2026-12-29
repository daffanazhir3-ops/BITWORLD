<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BitworldQuestionBankSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            // DASAR BERHITUNG
            [
                'material' => 'math-town-1',
                'question' => 'Berapakah hasil dari 25 + 17?',
                'correct' => 'B',
                'explanation' => '25 + 17 = 42.',
                'options' => ['A' => '40', 'B' => '42', 'C' => '43', 'D' => '45'],
                'difficulty' => 1,
            ],
            [
                'material' => 'math-town-1',
                'question' => 'Berapakah hasil dari 9 × 7?',
                'correct' => 'C',
                'explanation' => '9 dikalikan 7 menghasilkan 63.',
                'options' => ['A' => '54', 'B' => '56', 'C' => '63', 'D' => '72'],
                'difficulty' => 1,
            ],
            [
                'material' => 'math-town-1',
                'question' => 'Berapakah hasil dari 100 - 38?',
                'correct' => 'A',
                'explanation' => '100 dikurangi 38 sama dengan 62.',
                'options' => ['A' => '62', 'B' => '68', 'C' => '72', 'D' => '78'],
                'difficulty' => 1,
            ],
            [
                'material' => 'math-town-1',
                'question' => 'Berapakah hasil dari 144 ÷ 12?',
                'correct' => 'D',
                'explanation' => '144 dibagi 12 menghasilkan 12.',
                'options' => ['A' => '10', 'B' => '11', 'C' => '14', 'D' => '12'],
                'difficulty' => 2,
            ],
            [
                'material' => 'math-town-1',
                'question' => 'Berapakah 3/4 dari 80?',
                'correct' => 'B',
                'explanation' => '80 dibagi 4 lalu dikalikan 3 menghasilkan 60.',
                'options' => ['A' => '40', 'B' => '60', 'C' => '65', 'D' => '70'],
                'difficulty' => 2,
            ],
            [
                'material' => 'math-town-1',
                'question' => 'Hasil dari 2,5 + 1,75 adalah?',
                'correct' => 'C',
                'explanation' => '2,5 + 1,75 = 4,25.',
                'options' => ['A' => '3,75', 'B' => '4,00', 'C' => '4,25', 'D' => '4,50'],
                'difficulty' => 2,
            ],
            [
                'material' => 'math-town-1',
                'question' => 'Sebuah barang seharga Rp80.000 mendapat diskon 25%. Berapa harga setelah diskon?',
                'correct' => 'A',
                'explanation' => 'Diskon 25% adalah Rp20.000, sehingga harga akhirnya Rp60.000.',
                'options' => ['A' => 'Rp60.000', 'B' => 'Rp55.000', 'C' => 'Rp65.000', 'D' => 'Rp70.000'],
                'difficulty' => 3,
            ],

            // ALJABAR DASAR
            [
                'material' => 'math-town-2',
                'question' => 'Jika x + 5 = 12, berapakah nilai x?',
                'correct' => 'B',
                'explanation' => 'x = 12 - 5 = 7.',
                'options' => ['A' => '5', 'B' => '7', 'C' => '8', 'D' => '9'],
                'difficulty' => 1,
            ],
            [
                'material' => 'math-town-2',
                'question' => 'Sederhanakan bentuk 3x + 2x.',
                'correct' => 'C',
                'explanation' => 'Suku sejenis dijumlahkan: 3x + 2x = 5x.',
                'options' => ['A' => '6x', 'B' => 'x', 'C' => '5x', 'D' => '5x²'],
                'difficulty' => 2,
            ],
            [
                'material' => 'math-town-2',
                'question' => 'Jika 2x = 18, berapakah nilai x?',
                'correct' => 'A',
                'explanation' => 'Kedua sisi dibagi 2, sehingga x = 9.',
                'options' => ['A' => '9', 'B' => '8', 'C' => '10', 'D' => '12'],
                'difficulty' => 2,
            ],
            [
                'material' => 'math-town-2',
                'question' => 'Hasil dari 2(a + 3) jika a = 4 adalah?',
                'correct' => 'D',
                'explanation' => '2(4 + 3) = 2 × 7 = 14.',
                'options' => ['A' => '10', 'B' => '12', 'C' => '16', 'D' => '14'],
                'difficulty' => 3,
            ],
            [
                'material' => 'math-town-2',
                'question' => 'Jika 3x - 6 = 15, nilai x adalah?',
                'correct' => 'B',
                'explanation' => '3x = 21, sehingga x = 7.',
                'options' => ['A' => '5', 'B' => '7', 'C' => '8', 'D' => '9'],
                'difficulty' => 3,
            ],
            [
                'material' => 'math-town-2',
                'question' => 'Berapakah hasil dari (x + 2)(x + 3)?',
                'correct' => 'A',
                'explanation' => 'Hasil perkalian adalah x² + 5x + 6.',
                'options' => ['A' => 'x² + 5x + 6', 'B' => 'x² + 6x + 5', 'C' => 'x² + 5', 'D' => '2x + 5'],
                'difficulty' => 4,
            ],

            // GEOMETRI
            [
                'material' => 'math-town-3',
                'question' => 'Berapa jumlah sudut dalam sebuah segitiga?',
                'correct' => 'C',
                'explanation' => 'Jumlah sudut dalam segitiga adalah 180 derajat.',
                'options' => ['A' => '90 derajat', 'B' => '120 derajat', 'C' => '180 derajat', 'D' => '360 derajat'],
                'difficulty' => 1,
            ],
            [
                'material' => 'math-town-3',
                'question' => 'Sebuah persegi memiliki sisi 8 cm. Berapa kelilingnya?',
                'correct' => 'B',
                'explanation' => 'Keliling persegi = 4 × sisi = 32 cm.',
                'options' => ['A' => '16 cm', 'B' => '32 cm', 'C' => '48 cm', 'D' => '64 cm'],
                'difficulty' => 2,
            ],
            [
                'material' => 'math-town-3',
                'question' => 'Luas persegi panjang dengan panjang 10 cm dan lebar 4 cm adalah?',
                'correct' => 'D',
                'explanation' => 'Luas = panjang × lebar = 10 × 4 = 40 cm².',
                'options' => ['A' => '14 cm²', 'B' => '28 cm²', 'C' => '36 cm²', 'D' => '40 cm²'],
                'difficulty' => 2,
            ],
            [
                'material' => 'math-town-3',
                'question' => 'Berapakah luas lingkaran dengan jari-jari 7 cm? Gunakan π = 22/7.',
                'correct' => 'A',
                'explanation' => 'Luas = 22/7 × 7 × 7 = 154 cm².',
                'options' => ['A' => '154 cm²', 'B' => '144 cm²', 'C' => '164 cm²', 'D' => '176 cm²'],
                'difficulty' => 3,
            ],
            [
                'material' => 'math-town-3',
                'question' => 'Sebuah kubus memiliki panjang rusuk 3 cm. Berapa volumenya?',
                'correct' => 'C',
                'explanation' => 'Volume kubus = 3 × 3 × 3 = 27 cm³.',
                'options' => ['A' => '9 cm³', 'B' => '18 cm³', 'C' => '27 cm³', 'D' => '36 cm³'],
                'difficulty' => 3,
            ],
            [
                'material' => 'math-town-3',
                'question' => 'Segitiga siku-siku memiliki sisi tegak 6 cm dan 8 cm. Berapa panjang sisi miringnya?',
                'correct' => 'B',
                'explanation' => 'Teorema Pythagoras: √(6² + 8²) = √100 = 10 cm.',
                'options' => ['A' => '9 cm', 'B' => '10 cm', 'C' => '12 cm', 'D' => '14 cm'],
                'difficulty' => 4,
            ],
            // METODE ILMIAH
            [
                'material' => 'science-lab-1',
                'question' => 'Apa tujuan utama metode ilmiah?',
                'correct' => 'B',
                'explanation' => 'Metode ilmiah memperoleh pengetahuan berdasarkan bukti.',
                'options' => ['A' => 'Menghafal teori', 'B' => 'Memperoleh pengetahuan berdasarkan bukti', 'C' => 'Membuat dugaan tanpa pengujian', 'D' => 'Menghindari eksperimen'],
                'difficulty' => 1,
            ],
            [
                'material' => 'science-lab-1',
                'question' => 'Langkah pertama dalam metode ilmiah biasanya adalah?',
                'correct' => 'A',
                'explanation' => 'Penelitian biasanya dimulai dengan observasi.',
                'options' => ['A' => 'Melakukan observasi', 'B' => 'Menulis kesimpulan', 'C' => 'Membuat laporan akhir', 'D' => 'Menyebarkan hasil'],
                'difficulty' => 1,
            ],
            [
                'material' => 'science-lab-1',
                'question' => 'Dugaan sementara yang dapat diuji disebut?',
                'correct' => 'C',
                'explanation' => 'Hipotesis adalah jawaban sementara yang dapat diuji.',
                'options' => ['A' => 'Kesimpulan', 'B' => 'Variabel', 'C' => 'Hipotesis', 'D' => 'Teori'],
                'difficulty' => 1,
            ],
            [
                'material' => 'science-lab-1',
                'question' => 'Dalam penelitian pengaruh cahaya terhadap pertumbuhan tanaman, faktor yang sengaja diubah adalah?',
                'correct' => 'B',
                'explanation' => 'Intensitas cahaya merupakan variabel bebas.',
                'options' => ['A' => 'Tinggi tanaman', 'B' => 'Intensitas cahaya', 'C' => 'Jenis penggaris', 'D' => 'Warna pot'],
                'difficulty' => 2,
            ],
            [
                'material' => 'science-lab-1',
                'question' => 'Mengapa eksperimen perlu dilakukan berulang kali?',
                'correct' => 'D',
                'explanation' => 'Pengulangan membantu meningkatkan keandalan hasil penelitian.',
                'options' => ['A' => 'Agar hasil selalu berbeda', 'B' => 'Agar penelitian lebih mahal', 'C' => 'Untuk mengubah hipotesis', 'D' => 'Untuk meningkatkan keandalan hasil'],
                'difficulty' => 2,
            ],
            [
                'material' => 'science-lab-1',
                'question' => 'Kelompok yang tidak diberi perlakuan khusus dalam eksperimen disebut?',
                'correct' => 'A',
                'explanation' => 'Kelompok kontrol digunakan sebagai pembanding.',
                'options' => ['A' => 'Kelompok kontrol', 'B' => 'Kelompok eksperimen', 'C' => 'Kelompok acak', 'D' => 'Kelompok pengamat'],
                'difficulty' => 3,
            ],
            [
                'material' => 'science-lab-1',
                'question' => 'Hasil eksperimen tidak sesuai hipotesis. Apa tindakan yang tepat?',
                'correct' => 'C',
                'explanation' => 'Hasil penelitian harus dilaporkan secara jujur.',
                'options' => ['A' => 'Mengubah data', 'B' => 'Membuang hasil penelitian', 'C' => 'Melaporkan hasil apa adanya', 'D' => 'Memaksakan hipotesis benar'],
                'difficulty' => 3,
            ],

            // FISIKA DASAR
            [
                'material' => 'science-lab-2',
                'question' => 'Satuan SI untuk panjang adalah?',
                'correct' => 'A',
                'explanation' => 'Satuan dasar panjang dalam SI adalah meter.',
                'options' => ['A' => 'Meter', 'B' => 'Liter', 'C' => 'Kilogram', 'D' => 'Sekon'],
                'difficulty' => 1,
            ],
            [
                'material' => 'science-lab-2',
                'question' => 'Benda menempuh jarak 100 meter dalam 20 sekon. Berapa kecepatannya?',
                'correct' => 'B',
                'explanation' => 'Kecepatan = jarak / waktu = 100 / 20 = 5 m/s.',
                'options' => ['A' => '2 m/s', 'B' => '5 m/s', 'C' => '10 m/s', 'D' => '20 m/s'],
                'difficulty' => 2,
            ],
            [
                'material' => 'science-lab-2',
                'question' => 'Jika resultan gaya pada benda bernilai nol, bagaimana keadaan benda?',
                'correct' => 'C',
                'explanation' => 'Menurut hukum Newton I, benda tetap diam atau bergerak lurus beraturan.',
                'options' => ['A' => 'Selalu semakin cepat', 'B' => 'Selalu berhenti', 'C' => 'Tetap diam atau bergerak lurus beraturan', 'D' => 'Berubah arah otomatis'],
                'difficulty' => 2,
            ],
            [
                'material' => 'science-lab-2',
                'question' => 'Benda bermassa 2 kg mengalami percepatan 3 m/s². Berapa gaya yang bekerja?',
                'correct' => 'D',
                'explanation' => 'F = m x a = 2 x 3 = 6 N.',
                'options' => ['A' => '3 N', 'B' => '4 N', 'C' => '5 N', 'D' => '6 N'],
                'difficulty' => 3,
            ],
            [
                'material' => 'science-lab-2',
                'question' => 'Energi yang dimiliki benda karena gerakannya disebut?',
                'correct' => 'A',
                'explanation' => 'Energi kinetik merupakan energi akibat gerakan benda.',
                'options' => ['A' => 'Energi kinetik', 'B' => 'Energi potensial', 'C' => 'Energi kimia', 'D' => 'Energi nuklir'],
                'difficulty' => 2,
            ],
            [
                'material' => 'science-lab-2',
                'question' => 'Benda bermassa 2 kg berada pada ketinggian 5 meter. Jika g = 10 m/s², berapa energi potensialnya?',
                'correct' => 'C',
                'explanation' => 'EP = m x g x h = 2 x 10 x 5 = 100 joule.',
                'options' => ['A' => '10 J', 'B' => '50 J', 'C' => '100 J', 'D' => '200 J'],
                'difficulty' => 3,
            ],

            // BIOLOGI DASAR
            [
                'material' => 'science-lab-3',
                'question' => 'Unit struktural dan fungsional terkecil makhluk hidup adalah?',
                'correct' => 'B',
                'explanation' => 'Sel merupakan unit dasar penyusun makhluk hidup.',
                'options' => ['A' => 'Organ', 'B' => 'Sel', 'C' => 'Jaringan', 'D' => 'Sistem organ'],
                'difficulty' => 1,
            ],
            [
                'material' => 'science-lab-3',
                'question' => 'Organel tempat berlangsungnya fotosintesis pada tumbuhan adalah?',
                'correct' => 'A',
                'explanation' => 'Kloroplas mengandung klorofil yang membantu fotosintesis.',
                'options' => ['A' => 'Kloroplas', 'B' => 'Mitokondria', 'C' => 'Ribosom', 'D' => 'Lisosom'],
                'difficulty' => 2,
            ],
            [
                'material' => 'science-lab-3',
                'question' => 'Organ tubuh manusia yang berfungsi memompa darah adalah?',
                'correct' => 'D',
                'explanation' => 'Jantung memompa darah ke seluruh tubuh.',
                'options' => ['A' => 'Paru-paru', 'B' => 'Hati', 'C' => 'Ginjal', 'D' => 'Jantung'],
                'difficulty' => 1,
            ],
            [
                'material' => 'science-lab-3',
                'question' => 'Proses tumbuhan membuat makanan dengan bantuan cahaya matahari disebut?',
                'correct' => 'C',
                'explanation' => 'Fotosintesis menggunakan cahaya, air, dan karbon dioksida.',
                'options' => ['A' => 'Respirasi', 'B' => 'Transpirasi', 'C' => 'Fotosintesis', 'D' => 'Fermentasi'],
                'difficulty' => 2,
            ],
            [
                'material' => 'science-lab-3',
                'question' => 'Hewan yang memakan tumbuhan disebut?',
                'correct' => 'B',
                'explanation' => 'Herbivora adalah hewan pemakan tumbuhan.',
                'options' => ['A' => 'Karnivora', 'B' => 'Herbivora', 'C' => 'Omnivora', 'D' => 'Insektivora'],
                'difficulty' => 1,
            ],
            [
                'material' => 'science-lab-3',
                'question' => 'Organisme yang dapat membuat makanannya sendiri dalam rantai makanan disebut?',
                'correct' => 'D',
                'explanation' => 'Produsen seperti tumbuhan hijau dapat membuat makanan sendiri.',
                'options' => ['A' => 'Konsumen primer', 'B' => 'Pengurai', 'C' => 'Predator', 'D' => 'Produsen'],
                'difficulty' => 3,
            ],
            // DASAR PEMROGRAMAN
            [
                'material' => 'code-academy-1',
                'question' => 'Apa fungsi utama variabel dalam pemrograman?',
                'correct' => 'B',
                'explanation' => 'Variabel digunakan untuk menyimpan data yang dapat digunakan atau diubah selama program berjalan.',
                'options' => ['A' => 'Menghapus program', 'B' => 'Menyimpan data', 'C' => 'Mematikan komputer', 'D' => 'Menghubungkan internet'],
                'difficulty' => 1,
            ],
            [
                'material' => 'code-academy-1',
                'question' => 'Tipe data yang digunakan untuk menyimpan nilai benar atau salah adalah?',
                'correct' => 'C',
                'explanation' => 'Boolean memiliki dua nilai, yaitu true dan false.',
                'options' => ['A' => 'String', 'B' => 'Integer', 'C' => 'Boolean', 'D' => 'Float'],
                'difficulty' => 1,
            ],
            [
                'material' => 'code-academy-1',
                'question' => 'Perintah untuk menampilkan teks pada Python adalah?',
                'correct' => 'A',
                'explanation' => 'Fungsi print() digunakan untuk menampilkan keluaran.',
                'options' => ['A' => 'print()', 'B' => 'input()', 'C' => 'show()', 'D' => 'displayText()'],
                'difficulty' => 1,
            ],
            [
                'material' => 'code-academy-1',
                'question' => 'Struktur yang digunakan untuk menjalankan kode berdasarkan kondisi adalah?',
                'correct' => 'D',
                'explanation' => 'Percabangan if-else memilih tindakan berdasarkan kondisi.',
                'options' => ['A' => 'Loop', 'B' => 'Array', 'C' => 'Function', 'D' => 'If-else'],
                'difficulty' => 2,
            ],
            [
                'material' => 'code-academy-1',
                'question' => 'Perulangan yang menjalankan kode selama kondisi bernilai benar disebut?',
                'correct' => 'B',
                'explanation' => 'While loop terus berjalan selama kondisinya bernilai true.',
                'options' => ['A' => 'If', 'B' => 'While', 'C' => 'Switch', 'D' => 'Return'],
                'difficulty' => 2,
            ],
            [
                'material' => 'code-academy-1',
                'question' => 'Apa kegunaan komentar dalam kode program?',
                'correct' => 'C',
                'explanation' => 'Komentar membantu menjelaskan kode dan tidak dijalankan sebagai instruksi program.',
                'options' => ['A' => 'Mempercepat internet', 'B' => 'Menghapus variabel', 'C' => 'Memberi penjelasan kode', 'D' => 'Mengubah sistem operasi'],
                'difficulty' => 1,
            ],
            [
                'material' => 'code-academy-1',
                'question' => 'Kumpulan instruksi yang dibuat untuk menjalankan tugas tertentu dan dapat dipanggil kembali disebut?',
                'correct' => 'A',
                'explanation' => 'Function atau fungsi mengelompokkan instruksi agar dapat digunakan kembali.',
                'options' => ['A' => 'Function', 'B' => 'Operator', 'C' => 'Comment', 'D' => 'Syntax error'],
                'difficulty' => 2,
            ],

            // PEMROGRAMAN WEB
            [
                'material' => 'code-academy-2',
                'question' => 'Bahasa utama untuk menyusun struktur halaman web adalah?',
                'correct' => 'B',
                'explanation' => 'HTML digunakan untuk membentuk struktur dan konten halaman web.',
                'options' => ['A' => 'SQL', 'B' => 'HTML', 'C' => 'Python', 'D' => 'C++'],
                'difficulty' => 1,
            ],
            [
                'material' => 'code-academy-2',
                'question' => 'Apa fungsi utama CSS pada website?',
                'correct' => 'C',
                'explanation' => 'CSS mengatur tampilan seperti warna, ukuran, jarak, dan tata letak.',
                'options' => ['A' => 'Menyimpan database', 'B' => 'Mengelola server', 'C' => 'Mengatur tampilan', 'D' => 'Mengirim email'],
                'difficulty' => 1,
            ],
            [
                'material' => 'code-academy-2',
                'question' => 'Bahasa yang umum digunakan untuk membuat interaksi pada halaman web adalah?',
                'correct' => 'A',
                'explanation' => 'JavaScript dapat menangani interaksi dan perubahan konten halaman web.',
                'options' => ['A' => 'JavaScript', 'B' => 'HTML', 'C' => 'CSS', 'D' => 'XML'],
                'difficulty' => 1,
            ],
            [
                'material' => 'code-academy-2',
                'question' => 'Tag HTML untuk membuat tautan ke halaman lain adalah?',
                'correct' => 'D',
                'explanation' => 'Elemen anchor atau tag a digunakan untuk membuat hyperlink.',
                'options' => ['A' => '<p>', 'B' => '<img>', 'C' => '<div>', 'D' => '<a>'],
                'difficulty' => 2,
            ],
            [
                'material' => 'code-academy-2',
                'question' => 'Apa kepanjangan dari URL?',
                'correct' => 'B',
                'explanation' => 'URL adalah Uniform Resource Locator, yaitu alamat suatu sumber di internet.',
                'options' => ['A' => 'Universal Read Link', 'B' => 'Uniform Resource Locator', 'C' => 'United Resource List', 'D' => 'Uniform Record Link'],
                'difficulty' => 2,
            ],
            [
                'material' => 'code-academy-2',
                'question' => 'Dalam arsitektur client-server, browser biasanya berperan sebagai?',
                'correct' => 'C',
                'explanation' => 'Browser bertindak sebagai client yang mengirim permintaan kepada server.',
                'options' => ['A' => 'Database', 'B' => 'Sistem operasi', 'C' => 'Client', 'D' => 'Router'],
                'difficulty' => 3,
            ],

            // ALGORITMA DAN BASIS DATA
            [
                'material' => 'code-academy-3',
                'question' => 'Urutan langkah logis untuk menyelesaikan masalah disebut?',
                'correct' => 'A',
                'explanation' => 'Algoritma adalah rangkaian langkah terstruktur untuk menyelesaikan masalah.',
                'options' => ['A' => 'Algoritma', 'B' => 'Browser', 'C' => 'Monitor', 'D' => 'Jaringan'],
                'difficulty' => 1,
            ],
            [
                'material' => 'code-academy-3',
                'question' => 'Simbol flowchart berbentuk belah ketupat biasanya menunjukkan?',
                'correct' => 'D',
                'explanation' => 'Simbol belah ketupat digunakan untuk menunjukkan keputusan atau percabangan.',
                'options' => ['A' => 'Mulai', 'B' => 'Proses', 'C' => 'Input-output', 'D' => 'Keputusan'],
                'difficulty' => 2,
            ],
            [
                'material' => 'code-academy-3',
                'question' => 'Struktur data yang menyimpan beberapa nilai dalam satu variabel berdasarkan indeks disebut?',
                'correct' => 'B',
                'explanation' => 'Array menyimpan kumpulan elemen yang dapat diakses melalui indeks.',
                'options' => ['A' => 'Loop', 'B' => 'Array', 'C' => 'Operator', 'D' => 'Function'],
                'difficulty' => 2,
            ],
            [
                'material' => 'code-academy-3',
                'question' => 'Perintah SQL untuk mengambil data dari tabel adalah?',
                'correct' => 'C',
                'explanation' => 'SELECT digunakan untuk membaca atau mengambil data dari database.',
                'options' => ['A' => 'DELETE', 'B' => 'UPDATE', 'C' => 'SELECT', 'D' => 'DROP'],
                'difficulty' => 1,
            ],
            [
                'material' => 'code-academy-3',
                'question' => 'Apa fungsi primary key dalam tabel database?',
                'correct' => 'A',
                'explanation' => 'Primary key mengidentifikasi setiap baris secara unik.',
                'options' => ['A' => 'Menjadi identitas unik baris', 'B' => 'Menghapus seluruh tabel', 'C' => 'Mengubah warna tabel', 'D' => 'Menyimpan gambar saja'],
                'difficulty' => 2,
            ],
            [
                'material' => 'code-academy-3',
                'question' => 'Kesalahan dalam penulisan aturan bahasa pemrograman disebut?',
                'correct' => 'D',
                'explanation' => 'Syntax error terjadi ketika kode melanggar aturan penulisan bahasa pemrograman.',
                'options' => ['A' => 'Hardware error', 'B' => 'Network error', 'C' => 'Logic gate', 'D' => 'Syntax error'],
                'difficulty' => 2,
            ],
        ];

        DB::transaction(function () use ($questions) {
            foreach ($questions as $item) {
                $material = DB::table('materials')
                    ->where('slug', $item['material'])
                    ->first();

                if (!$material) {
                    throw new \RuntimeException(
                        "Materi tidak ditemukan: {$item['material']}"
                    );
                }

                // Hindari membuat soal duplikat jika seeder dijalankan ulang.
                $exists = DB::table('questions')
                    ->where('material_id', $material->id)
                    ->where('question', $item['question'])
                    ->exists();

                if ($exists) {
                    continue;
                }

                $questionId = DB::table('questions')->insertGetId([
                    'material_id' => $material->id,
                    'type' => 'multiple_choice',
                    'question' => $item['question'],
                    'answer_key' => json_encode(['correct' => $item['correct']]),
                    'explanation' => $item['explanation'],
                    'difficulty' => $item['difficulty'],
                    'points' => 10,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $options = [];

                foreach ($item['options'] as $key => $value) {
                    $options[] = [
                        'question_id' => $questionId,
                        'option_key' => $key,
                        'option_text' => $value,
                        'sort_order' => count($options) + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
        ];
                }

                DB::table('question_options')->insert($options);
            }
        });

        $this->command->info('Soal tambahan Math Town dan Science Lab berhasil diproses.');
    }
}

