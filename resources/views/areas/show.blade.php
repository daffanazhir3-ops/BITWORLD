<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $area->name }} - BITWORLD</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#111a2e;color:#f4f1e8;font-family:Segoe UI,sans-serif}
header{padding:22px 7%;background:#19243d;border-bottom:2px solid #34415d;display:flex;justify-content:space-between}
.logo{color:#ffd45c;font-size:23px;font-weight:900;letter-spacing:2px}
a{color:inherit;text-decoration:none}
header nav a{margin-left:18px;color:#c4cee0;font-size:14px}
main{max-width:1000px;margin:auto;padding:45px 22px}
.back{color:#ffd45c;font-size:14px}
.hero{margin-top:25px;padding:30px;background:#202d49;border:2px solid #3a4a6c;border-radius:14px}
.icon{font-size:52px}
h1{font-size:clamp(28px,5vw,42px);margin:12px 0}
.description{color:#b6c2d7;line-height:1.7}
.stats{color:#ffd45c;font-size:13px;margin-top:20px}
h2{margin-top:42px}
.material-list{display:grid;gap:14px;margin-top:20px}
.material{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:20px;background:#202d49;border:2px solid #3a4a6c;border-radius:10px;transition:.2s}
.material:hover{border-color:#ffd45c;transform:translateX(4px)}
.material h3{margin:0 0 7px;font-size:17px}
.material p{margin:0;color:#9eacc5;font-size:13px}
.number{color:#ffd45c;font-weight:900;font-size:20px}
.arrow{color:#ffd45c;font-size:20px}
.empty{padding:25px;color:#bdc8da;background:#202d49;border-radius:10px}
footer{text-align:center;padding:30px;color:#74839e;font-size:12px}
@media(max-width:600px){header{padding:18px}main{padding:30px 16px}.hero{padding:22px}}
</style>
</head>
<body>
<header>
<a href="{{ route('home') }}" class="logo">BITWORLD</a>
<nav>
<a href="{{ route('areas.index') }}">Semua Area</a>
<a href="{{ route('world') }}">World Map</a>
</nav>
</header>
<main>
<a class="back" href="{{ route('areas.index') }}">← Kembali ke Semua Area</a>
<section class="hero">
<div class="icon">{{ $area->icon ?: '🌍' }}</div>
<h1>{{ $area->name }}</h1>
<p class="description">{{ $area->description ?: 'Selamat datang! Mulai petualangan belajarmu di area ini.' }}</p>
<div class="stats">{{ $area->materials->count() }} MATERI · LEVEL {{ $area->unlock_level }}</div>
</section>
<h2>Materi Pembelajaran</h2>
<p class="description">Pilih materi untuk mulai belajar dan menambah pengalamanmu.</p>
<section class="material-list">
@forelse ($area->materials as $index => $material)
<a class="material" href="{{ route('materials.show', $material->slug) }}">
<div style="display:flex;align-items:center;gap:16px">
<div class="number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
<div>
<h3>{{ $material->title }}</h3>
<p>Materi pembelajaran · {{ $area->name }}</p>
</div>
</div>
<span class="arrow">→</span>
</a>
@empty
<div class="empty">Belum ada materi yang diterbitkan di area ini.</div>
@endforelse
</section>
</main>
<footer>BITWORLD · Learn, Play, and Level Up</footer>
</body>
</html>