<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Area Pembelajaran - BITWORLD</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#111a2e;color:#f4f1e8;font-family:Segoe UI,sans-serif}
header{padding:22px 7%;display:flex;justify-content:space-between;background:#19243d;border-bottom:2px solid #34415d}
.logo{color:#ffd45c;font-weight:900;font-size:23px;letter-spacing:2px}
a{color:inherit;text-decoration:none}
nav a{margin-left:20px;color:#c4cee0;font-size:14px}
main{max-width:1150px;margin:auto;padding:55px 24px}
.eyebrow{color:#ffd45c;font-weight:bold;letter-spacing:3px;font-size:12px}
h1{font-size:clamp(30px,5vw,48px);margin:12px 0}
.intro{color:#aebbd2;max-width:620px;line-height:1.7}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-top:38px}
.card{background:#202d49;border:2px solid #3a4a6c;border-radius:12px;padding:24px;transition:.2s}
.card:hover{transform:translateY(-5px);border-color:#ffd45c}
.icon{width:65px;height:65px;display:grid;place-items:center;background:#303f60;border-radius:12px;font-size:34px;margin-bottom:20px}
.card h2{font-size:21px;margin:0 0 10px}
.card p{color:#aebbd2;min-height:48px;line-height:1.6;font-size:14px}
.meta{color:#ffd45c;font-size:13px;margin:18px 0}
.btn{display:inline-block;padding:11px 16px;border-radius:7px;background:#ffd45c;color:#19243d;font-weight:800;font-size:13px}
.empty{padding:30px;background:#202d49;border:1px dashed #60708e;border-radius:10px;color:#bdc8da;grid-column:1/-1}
footer{text-align:center;color:#74839e;padding:30px;font-size:12px}
@media(max-width:600px){header{padding:18px}main{padding:38px 18px}}
</style>
</head>
<body>
<header>
<a href="{{ route('home') }}" class="logo">BITWORLD</a>
<nav>
<a href="{{ route('home') }}">Beranda</a>
<a href="{{ route('world') }}">World Map</a>
</nav>
</header>
<main>
<div class="eyebrow">YOUR LEARNING ADVENTURE</div>
<h1>Pilih Area Petualangan</h1>
<p class="intro">Jelajahi dunia BITWORLD, pelajari hal baru, selesaikan materi, dan tingkatkan kemampuanmu melalui setiap area pembelajaran.</p>
<section class="grid">
@forelse ($areas as $area)
<article class="card">
<div class="icon">{{ $area->icon ?: '🌍' }}</div>
<h2>{{ $area->name }}</h2>
<p>{{ $area->description ?: 'Jelajahi area ini dan temukan materi pembelajaran baru.' }}</p>
<div class="meta">{{ $area->materials_count }} Materi · Level {{ $area->unlock_level }}</div>
<a class="btn" href="{{ route('areas.show', $area->slug) }}">MASUK AREA →</a>
</article>
@empty
<div class="empty">Belum ada area pembelajaran yang tersedia.</div>
@endforelse
</section>
</main>
<footer>BITWORLD · Learn, Play, and Level Up</footer>
</body>
</html>