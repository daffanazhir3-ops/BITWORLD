<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BitworldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $areas = [
            [
                'slug' => 'math-town',
                'name' => 'Math Town',
                'icon' => 'ðŸ”¢',
                'description' => 'Jelajahi dunia angka, logika, dan matematika.',
                'materials' => [
                    ['Dasar Berhitung', 'Mengenal operasi penjumlahan, pengurangan, perkalian, dan pembagian.'],
                    ['Aljabar Dasar', 'Memahami variabel, persamaan, dan operasi aljabar.'],
                    ['Geometri', 'Mempelajari bangun datar, bangun ruang, luas, dan volume.'],
                ],
            ],
            [
                'slug' => 'science-lab',
                'name' => 'Science Lab',
                'icon' => 'ðŸ§ª',
                'description' => 'Temukan rahasia alam melalui ilmu pengetahuan.',
                'materials' => [
                    ['Metode Ilmiah', 'Mengenal observasi, hipotesis, eksperimen, dan kesimpulan.'],
                    ['Fisika Dasar', 'Mempelajari gaya, gerak, energi, dan pengukuran.'],
                    ['Biologi Dasar', 'Mengenal sel, makhluk hidup, dan ekosistem.'],
                ],
            ],
            [
                'slug' => 'code-academy',
                'name' => 'Code Academy',
                'icon' => 'ðŸ’»',
                'description' => 'Bangun kemampuan pemrograman dan teknologi.',
                'materials' => [
                    ['Logika Pemrograman', 'Memahami algoritma, variabel, kondisi, dan perulangan.'],
                    ['Dasar Web', 'Mengenal HTML, CSS, dan JavaScript.'],
                    ['Dasar Database', 'Memahami tabel, relasi, primary key, dan query SQL.'],
                ],
            ],
            [
                'slug' => 'history-museum',
                'name' => 'History Museum',
                'icon' => 'ðŸ›ï¸',
                'description' => 'Jelajahi peristiwa dan peradaban masa lalu.',
                'materials' => [
                    ['Sejarah Indonesia', 'Mempelajari perjalanan sejarah Indonesia.'],
                    ['Peradaban Dunia', 'Mengenal peradaban kuno dan perkembangannya.'],
                    ['Kronologi Sejarah', 'Memahami waktu, urutan peristiwa, dan sebab akibat.'],
                ],
            ],
            [
                'slug' => 'language-village',
                'name' => 'Language Village',
                'icon' => 'ðŸ“š',
                'description' => 'Asah kemampuan bahasa dan komunikasi.',
                'materials' => [
                    ['English Vocabulary', 'Mempelajari kosakata bahasa Inggris sehari-hari.'],
                    ['English Grammar', 'Mengenal struktur kalimat dan tata bahasa Inggris.'],
                    ['Reading Comprehension', 'Melatih pemahaman bacaan dan informasi teks.'],
                ],
            ],
            [
                'slug' => 'creative-studio',
                'name' => 'Creative Studio',
                'icon' => 'ðŸŽ¨',
                'description' => 'Kembangkan kreativitas dan kemampuan desain.',
                'materials' => [
                    ['Dasar Desain', 'Mengenal warna, bentuk, komposisi, dan keseimbangan.'],
                    ['Desain Digital', 'Mempelajari elemen visual dan desain digital.'],
                    ['Kreativitas dan Ide', 'Melatih proses kreatif dan pemecahan masalah.'],
                ],
            ],
        ];

        foreach ($areas as $index => $areaData) {
            $materials = $areaData['materials'];

            unset($areaData['materials']);

            DB::table('areas')->updateOrInsert(
                ['slug' => $areaData['slug']],
                [
                    'name' => $areaData['name'],
                    'icon' => $areaData['icon'],
                    'description' => $areaData['description'],
                    'unlock_level' => 1,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $areaId = DB::table('areas')
                ->where('slug', $areaData['slug'])
                ->value('id');

            foreach ($materials as $materialIndex => $materialData) {
                $slug = $areaData['slug'] . '-' . ($materialIndex + 1);

                DB::table('materials')->updateOrInsert(
                    ['slug' => $slug],
                    [
                        'area_id' => $areaId,
                        'title' => $materialData[0],
                        'content' => $materialData[1],
                        'sort_order' => $materialIndex + 1,
                        'is_published' => true,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }

        $this->command->info(
            '6 area dan 18 materi BITWORLD berhasil disiapkan.'
        );
    }
}
