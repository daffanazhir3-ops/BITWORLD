<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BitworldQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            [
                'material' => 'math-town-1',
                'type' => 'multiple_choice',
                'question' => 'Berapakah hasil dari 12 + 8?',
                'answer_key' => ['correct' => 'A'],
                'explanation' => '12 ditambah 8 sama dengan 20.',
                'difficulty' => 1,
                'points' => 10,
                'options' => [
                    'A' => '20',
                    'B' => '18',
                    'C' => '22',
                    'D' => '16',
                ],
            ],
            [
                'material' => 'science-lab-1',
                'type' => 'true_false',
                'question' => 'Air terdiri dari hidrogen dan oksigen.',
                'answer_key' => ['correct' => true],
                'explanation' => 'Rumus kimia air adalah H2O.',
                'difficulty' => 1,
                'points' => 10,
                'options' => [
                    'A' => 'Benar',
                    'B' => 'Salah',
                ],
            ],
            [
                'material' => 'code-academy-1',
                'type' => 'multiple_choice',
                'question' => 'Apa fungsi variabel dalam pemrograman?',
                'answer_key' => ['correct' => 'B'],
                'explanation' => 'Variabel digunakan untuk menyimpan nilai atau data.',
                'difficulty' => 1,
                'points' => 10,
                'options' => [
                    'A' => 'Menghapus program',
                    'B' => 'Menyimpan data',
                    'C' => 'Mematikan komputer',
                    'D' => 'Menghapus database',
                ],
            ],
            [
                'material' => 'history-museum-1',
                'type' => 'multiple_choice',
                'question' => 'Kapan Indonesia memproklamasikan kemerdekaan?',
                'answer_key' => ['correct' => 'A'],
                'explanation' => 'Indonesia memproklamasikan kemerdekaan pada 17 Agustus 1945.',
                'difficulty' => 1,
                'points' => 10,
                'options' => [
                    'A' => '17 Agustus 1945',
                    'B' => '10 November 1945',
                    'C' => '1 Juni 1945',
                    'D' => '20 Mei 1908',
                ],
            ],
            [
                'material' => 'language-village-1',
                'type' => 'multiple_choice',
                'question' => 'Apa arti kata "Apple" dalam bahasa Indonesia?',
                'answer_key' => ['correct' => 'C'],
                'explanation' => 'Apple berarti apel.',
                'difficulty' => 1,
                'points' => 10,
                'options' => [
                    'A' => 'Jeruk',
                    'B' => 'Mangga',
                    'C' => 'Apel',
                    'D' => 'Pisang',
                ],
            ],
            [
                'material' => 'creative-studio-1',
                'type' => 'multiple_choice',
                'question' => 'Apa unsur dasar yang digunakan dalam desain visual?',
                'answer_key' => ['correct' => 'A'],
                'explanation' => 'Garis merupakan salah satu unsur dasar desain visual.',
                'difficulty' => 1,
                'points' => 10,
                'options' => [
                    'A' => 'Garis',
                    'B' => 'Suara',
                    'C' => 'Aroma',
                    'D' => 'Rasa',
                ],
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

                $questionId = DB::table('questions')
                    ->where('material_id', $material->id)
                    ->where('question', $item['question'])
                    ->value('id');

                $data = [
                    'material_id' => $material->id,
                    'type' => $item['type'],
                    'question' => $item['question'],
                    'answer_key' => json_encode($item['answer_key']),
                    'explanation' => $item['explanation'],
                    'difficulty' => $item['difficulty'],
                    'points' => $item['points'],
                    'is_active' => true,
                    'updated_at' => now(),
                ];

                if ($questionId) {
                    DB::table('questions')
                        ->where('id', $questionId)
                        ->update($data);
                } else {
                    $data['created_at'] = now();
                    $questionId = DB::table('questions')->insertGetId($data);
                }

                DB::table('question_options')
                    ->where('question_id', $questionId)
                    ->delete();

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

        $this->command->info('6 soal percobaan BITWORLD berhasil disimpan.');
    }
}
