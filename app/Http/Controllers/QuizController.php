<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QuizController extends Controller
{
    private function guestPlayer(): object
    {
        $token = session()->getId();

        $player = DB::table('players')
            ->where('guest_token', $token)
            ->first();

        if ($player) {
            return $player;
        }

        $id = DB::table('players')->insertGetId([
            'user_id' => null,
            'guest_token' => $token,
            'username' => 'Guest-' . strtoupper(Str::random(6)),
            'avatar' => 'default',
            'level' => 1,
            'xp' => 0,
            'coins' => 100,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('players')->where('id', $id)->first();
    }

    public function show(string $slug)
    {
        $material = Material::with('area')
            ->where('slug', $slug)
            ->firstOrFail();

        $player = $this->guestPlayer();

        $questions = DB::table('questions')
            ->where('material_id', $material->id)
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $answeredIds = DB::table('player_answers')
            ->where('player_id', $player->id)
            ->whereIn('question_id', $questions->pluck('id'))
            ->pluck('question_id');

        $question = $questions->first(
            fn ($item) => !$answeredIds->contains($item->id)
        );

        if (!$question) {
            return view('quiz.show', [
                'material' => $material,
                'player' => $player,
                'question' => null,
                'options' => collect(),
                'total' => $questions->count(),
                'completed' => true,
            ]);
        }

        $options = DB::table('question_options')
            ->where('question_id', $question->id)
            ->orderBy('sort_order')
            ->get();

        return view('quiz.show', [
            'material' => $material,
            'player' => $player,
            'question' => $question,
            'options' => $options,
            'total' => $questions->count(),
            'completed' => false,
        ]);
    }

    public function answer(Request $request, string $slug, int $questionId)
    {
        $request->validate([
            'answer' => ['required', 'string', 'max:20'],
        ]);

        $material = Material::where('slug', $slug)->firstOrFail();
        $player = $this->guestPlayer();

        $question = DB::table('questions')
            ->where('id', $questionId)
            ->where('material_id', $material->id)
            ->where('is_active', true)
            ->first();

        abort_unless($question, 404);

        $optionExists = DB::table('question_options')
            ->where('question_id', $question->id)
            ->where('option_key', $request->answer)
            ->exists();

        if (!$optionExists) {
            return back()->withErrors([
                'answer' => 'Pilihan jawaban tidak valid.',
            ]);
        }

        $result = DB::transaction(function () use (
            $player, $question, $request
        ) {
            $alreadyAnswered = DB::table('player_answers')
                ->where('player_id', $player->id)
                ->where('question_id', $question->id)
                ->exists();

            if ($alreadyAnswered) {
                return [
                    'already' => true,
                    'correct' => false,
                    'xp' => 0,
                ];
            }

            $answerKey = json_decode($question->answer_key, true);
            $correctAnswer = $answerKey['correct'] ?? null;

            if ($question->type === 'true_false') {
                $correctKey = $correctAnswer === true ? 'A' : 'B';
            } else {
                $correctKey = (string) $correctAnswer;
            }

            $isCorrect = strtoupper($request->answer) === strtoupper($correctKey);
            $xp = $isCorrect ? (int) $question->points : 0;

            DB::table('player_answers')->insert([
                'player_id' => $player->id,
                'question_id' => $question->id,
                'submitted_answer' => json_encode([
                    'selected' => $request->answer,
                ]),
                'is_correct' => $isCorrect,
                'xp_awarded' => $xp,
                'answered_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($xp > 0) {
                DB::table('players')
                    ->where('id', $player->id)
                    ->increment('xp', $xp);

                $currentXp = DB::table('players')
                    ->where('id', $player->id)
                    ->value('xp');

                DB::table('players')
                    ->where('id', $player->id)
                    ->update([
                        'level' => intdiv((int) $currentXp, 100) + 1,
                        'updated_at' => now(),
                    ]);
            }

            return [
                'already' => false,
                'correct' => $isCorrect,
                'xp' => $xp,
                'explanation' => $question->explanation,
            ];
        });

        return redirect()
            ->route('quiz.show', $slug)
            ->with('quiz_result', $result);
    }
}
