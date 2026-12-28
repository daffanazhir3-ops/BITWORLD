<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $material->title }} - BITWORLD</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#111a2e;color:#f4f1e8;font-family:Segoe UI,sans-serif}
header{padding:22px 7%;background:#19243d;border-bottom:2px solid #34415d;display:flex;justify-content:space-between}
.logo{color:#ffd45c;font-size:23px;font-weight:900;letter-spacing:2px}
a{color:inherit;text-decoration:none}
header nav a{margin-left:18px;color:#c4cee0;font-size:14px}
main{max-width:850px;margin:auto;padding:45px 22px}
.back{color:#ffd45c;font-size:14px}
.content{margin-top:25px;padding:35px;background:#202d49;border:2px solid #3a4a6c;border-radius:14px}
.eyebrow{color:#ffd45c;font-size:12px;font-weight:bold;letter-spacing:2px}
h1{font-size:clamp(27px,5vw,40px);margin:14px 0}
.area-name{color:#aebbd2;font-size:14px}
.material-content{margin-top:30px;padding-top:25px;border-top:1px solid #43516d;color:#d4dced;line-height:1.9;font-size:16px;overflow-wrap:anywhere}
.empty-content{color:#aebbd2;font-style:italic}
.bottom{margin-top:28px;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}
.btn{display:inline-block;padding:12px 18px;border-radius:7px;background:#ffd45c;color:#19243d;font-weight:800;font-size:13px}
.secondary{background:#344563;color:#f4f1e8}
footer{text-align:center;padding:30px;color:#74839e;font-size:12px}
@media(max-width:600px){header{padding:18px}main{padding:30px 16px}.content{padding:22px}}
</style>
</head>
<body>
<header>
<a href="{{ route('home') }}" class="logo">BITWORLD</a>
<nav>
<a href="{{ route('areas.index') }}">Area Belajar</a>
<a href="{{ route('world') }}">World Map</a>
</nav>
</header>
<main>
<a class="back" href="{{ route('areas.show', $material->area->slug) }}">â† Kembali ke {{ $material->area->name }}</a>
<article class="content">
<div class="eyebrow">LEARNING MATERIAL</div>
<h1>{{ $material->title }}</h1>
<div class="area-name">Area: {{ $material->area->name }}</div>
<div class="material-content">
@if (filled($material->content))
{!! nl2br(e($material->content)) !!}
@else
<p class="empty-content">Konten materi ini belum tersedia. Silakan kembali lagi nanti.</p>
@endif
</div>
<div style="margin-top:25px">
<a class="btn" href="{{ route('quiz.show', $material->slug) }}">MULAI QUIZ</a>
</div>
<div class="bottom">
<a class="btn secondary" href="{{ route('areas.show', $material->area->slug) }}">KEMBALI</a>
<a class="btn" href="{{ route('areas.index') }}">LIHAT AREA LAIN â†’</a>
</div>
</article>
</main>
<footer>BITWORLD Â· Learn, Play, and Level Up</footer>
</body>
</html>
