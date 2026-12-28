<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quiz - BITWORLD</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#111a2e;color:#f4f1e8;font-family:Segoe UI,sans-serif}
header{padding:20px 7%;background:#19243d;border-bottom:2px solid #34415d}
.logo{color:#ffd45c;font-size:23px;font-weight:900;letter-spacing:2px;text-decoration:none}
main{max-width:760px;margin:45px auto;padding:0 20px}
.panel{background:#202d49;border:2px solid #3a4a6c;border-radius:14px;padding:30px}
.eyebrow{color:#ffd45c;font-weight:bold;font-size:12px;letter-spacing:2px}
h1{font-size:30px;margin:12px 0}
.muted{color:#aebbd2}
.question{font-size:21px;line-height:1.6;margin:28px 0}
.option{display:block;background:#293957;border:1px solid #465879;padding:15px;margin:12px 0;border-radius:8px;cursor:pointer}
.option:hover{border-color:#ffd45c}
.option input{margin-right:10px;accent-color:#ffd45c}
.btn{display:inline-block;border:0;background:#ffd45c;color:#19243d;padding:13px 20px;border-radius:7px;font-weight:900;cursor:pointer;margin-top:18px}
.result{padding:16px;border-radius:8px;background:#293957;margin:20px 0;line-height:1.7}
.success{border:1px solid #64d6a0}
.fail{border:1px solid #e6a36b}
.error{color:#ff9999}
footer{text-align:center;padding:30px;color:#74839e;font-size:12px}
</style>
</head>
<body>
<header><a class="logo" href="{{ route('home') }}">BITWORLD</a></header>
<main>
<div class="panel">
<div class="eyebrow">BITWORLD / QUIZ CHALLENGE</div>
<h1>{{ $material->title }}</h1>
<p class="muted">Pemain: {{ $player->username }} · XP: {{ $player->xp }} · Level: {{ $player->level }}</p>

@if(session('quiz_result'))
    @php($result = session('quiz_result'))
    <div class="result {{ !empty($result['correct']) ? 'success' : 'fail' }}">
        @if(!empty($result['already']))
            Soal ini sudah pernah kamu jawab.
        @elseif(!empty($result['correct']))
            <strong>Jawaban benar!</strong><br>
            Kamu mendapatkan {{ $result['xp'] }} XP.
        @else
            <strong>Jawaban belum tepat.</strong><br>
            XP tidak bertambah.
        @endif

        @if(!empty($result['explanation']))
            <p>{{ $result['explanation'] }}</p>
        @endif
    </div>
@endif

@if($completed)
    <h2>Quiz selesai!</h2>
    <p class="muted">Kamu sudah menyelesaikan semua {{ $total }} soal yang tersedia.</p>
    <a class="btn" href="{{ route('materials.show', $material->slug) }}">KEMBALI KE MATERI</a>
@elseif(!$question)
    <p>Belum ada soal aktif untuk materi ini.</p>
@else
    <p class="muted">Soal {{ $total - DB::table('player_answers')->where('player_id', $player->id)->whereIn('question_id', DB::table('questions')->where('material_id', $material->id)->pluck('id'))->count() + 1 }} dari {{ $total }}</p>
    <div class="question">{{ $question->question }}</div>

    <form method="POST" action="{{ route('quiz.answer', [$material->slug, $question->id]) }}">
        @csrf
        @foreach($options as $option)
            <label class="option">
                <input type="radio" name="answer" value="{{ $option->option_key }}" required>
                <strong>{{ $option->option_key }}.</strong>
                {{ $option->option_text }}
            </label>
        @endforeach

        @error('answer')
            <p class="error">{{ $message }}</p>
        @enderror

        <button class="btn" type="submit">KIRIM JAWABAN</button>
    </form>
@endif
</div>
</main>
<footer>BITWORLD · Learn, Play, and Level Up</footer>
</body>
</html>
