<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BITWORLD — Explore. Play. Learn.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:#101522;--panel:#1a2233;--panel2:#222d42;
            --text:#f4f4ed;--muted:#aab5c8;--green:#a6e86c;
            --yellow:#ffd66b;--border:#34445e;
        }
        *{box-sizing:border-box}
        body{
            margin:0;background:radial-gradient(ellipse at 50% 0%,#253653 0%,transparent 55%),var(--bg);
            color:var(--text);font-family:'Nunito',sans-serif
        }
        a{color:inherit;text-decoration:none}
        .container{width:min(1120px,calc(100% - 36px));margin:auto}
        header{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:25px 0;border-bottom:1px solid var(--border)}
        .logo{font-family:'Press Start 2P',monospace;font-size:17px;color:var(--green);line-height:1.7}
        nav{display:flex;gap:25px;align-items:center}
        nav a{color:var(--muted);font-weight:800}
        nav a:hover{color:var(--green)}
        .hero{display:grid;grid-template-columns:1fr 1fr;align-items:center;gap:45px;padding:75px 0 55px}
        .eyebrow{color:var(--yellow);font-weight:900;letter-spacing:3px;font-size:12px}
        h1{font-family:'Press Start 2P',monospace;font-size:clamp(25px,4vw,43px);line-height:1.65;margin:20px 0}
        h1 span{color:var(--green)}
        .hero p{color:var(--muted);font-size:17px;line-height:1.8;max-width:490px}
        .actions{display:flex;flex-wrap:wrap;gap:13px;margin-top:27px}
        .btn{display:inline-block;padding:13px 20px;border:2px solid var(--green);background:var(--green);color:#18221b;font-weight:900;border-radius:7px;transition:.2s}
        .btn:hover{transform:translateY(-3px)}
        .btn.secondary{color:var(--text);background:transparent;border-color:var(--border)}
        .scene{min-height:290px;position:relative;overflow:hidden;border:3px solid #526580;border-radius:12px;background:linear-gradient(#6db5d0 0 55%,#8acb73 55% 100%);box-shadow:10px 10px 0 #080d16}
        .sun{position:absolute;width:62px;height:62px;background:#ffe58a;border-radius:50%;right:48px;top:35px;box-shadow:0 0 35px #ffe58a}
        .cloud{position:absolute;width:95px;height:22px;background:#eaf6f2;border-radius:20px;top:90px;left:40px}
        .cloud:before,.cloud:after{content:"";position:absolute;background:inherit;border-radius:50%}
        .cloud:before{width:38px;height:38px;left:15px;top:-18px}
        .cloud:after{width:30px;height:30px;right:15px;top:-12px}
        .mountain{position:absolute;bottom:95px;width:0;height:0;border-left:100px solid transparent;border-right:100px solid transparent;border-bottom:130px solid #668b79}
        .mountain.one{left:30px}.mountain.two{right:30px;border-bottom-color:#557b70}
        .house{position:absolute;bottom:55px;left:50%;transform:translateX(-50%);width:115px;height:90px;background:#e8a45f;border:5px solid #754d43}
        .house:before{content:"";position:absolute;width:0;height:0;border-left:70px solid transparent;border-right:70px solid transparent;border-bottom:65px solid #bd6654;left:-17px;top:-67px}
        .house:after{content:"";position:absolute;width:27px;height:47px;background:#594b58;bottom:0;left:38px}
        .scene-label{position:absolute;bottom:15px;left:0;right:0;text-align:center;color:#183126;font-weight:900;letter-spacing:3px}
        .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:15px;margin:10px 0 75px}
        .stat{background:var(--panel);border:1px solid var(--border);padding:22px;border-radius:9px}
        .stat strong{display:block;color:var(--green);font-size:30px;font-weight:900}
        .stat span{color:var(--muted);font-weight:800}
        .section-head{display:flex;justify-content:space-between;align-items:end;gap:15px;margin-bottom:25px}
        .section-head h2{font-family:'Press Start 2P',monospace;font-size:17px;line-height:1.8}
        .section-head p{color:var(--muted);margin-bottom:0}
        .areas{display:grid;grid-template-columns:repeat(3,1fr);gap:17px;margin-bottom:80px}
        .area-card{display:block;background:var(--panel);border:1px solid var(--border);border-radius:10px;padding:23px;transition:.2s}
        .area-card:hover{transform:translateY(-5px);border-color:var(--green);background:var(--panel2)}
        .area-icon{font-size:35px;margin-bottom:13px}
        .area-card h3{font-size:19px;margin:0 0 8px}
        .area-card p{color:var(--muted);line-height:1.6;min-height:48px}
        .area-meta{color:var(--green);font-size:13px;font-weight:900}
        footer{border-top:1px solid var(--border);padding:25px 0;color:var(--muted);text-align:center}
        @media(max-width:760px){
            header{align-items:flex-start;flex-direction:column}
            nav{gap:15px;flex-wrap:wrap;font-size:14px}
            .hero{grid-template-columns:1fr;padding-top:45px}
            .scene{min-height:240px}
            .areas{grid-template-columns:repeat(2,1fr)}
        }
        @media(max-width:480px){
            .areas,.stats{grid-template-columns:1fr}
            .section-head{align-items:flex-start;flex-direction:column}
            h1{font-size:25px}
        }
    </style>
</head>
<body>
<div class="container">
    <header>
        <a href="{{ route('home') }}" class="logo">BITWORLD</a>
        <nav>
            <a href="{{ route('world') }}">World Map</a>
            <a href="#areas">Learning Areas</a>
            <a href="#overview">Overview</a>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div>
                <div class="eyebrow">YOUR LEARNING ADVENTURE STARTS HERE</div>
                <h1>EXPLORE.<br><span>PLAY.</span><br>LEARN.</h1>
                <p>Selamat datang di BITWORLD! Jelajahi dunia, pelajari hal baru, dan tingkatkan kemampuanmu melalui petualangan interaktif.</p>
                <div class="actions">
                    <a class="btn" href="{{ route('world') }}">ENTER WORLD →</a>
                    <a class="btn secondary" href="{{ route('areas.index') }}">LEARN NOW</a>
                </div>
            </div>
            <div class="scene" aria-label="Ilustrasi dunia BITWORLD">
                <div class="sun"></div><div class="cloud"></div>
                <div class="mountain one"></div><div class="mountain two"></div>
                <div class="house"></div>
                <div class="scene-label">WELCOME TO BITWORLD</div>
            </div>
        </section>

        <section class="stats" id="overview">
            <div class="stat"><strong>{{ $areas->count() }}</strong><span>Learning Areas</span></div>
            <div class="stat"><strong>{{ $totalMaterials }}</strong><span>Learning Materials</span></div>
            <div class="stat"><strong>START!</strong><span>Your next adventure</span></div>
        </section>

        <section id="areas">
            <div class="section-head">
                <div>
                    <div class="eyebrow">CHOOSE YOUR DESTINATION</div>
                    <h2>LEARNING AREAS</h2>
                    <p>Semua area tersedia untuk mulai dijelajahi.</p>
                </div>
                <a class="btn secondary" href="{{ route('areas.index') }}">VIEW ALL →</a>
            </div>

            <div class="areas">
                @forelse ($areas as $area)
                    <a class="area-card" href="{{ route('areas.show', $area->slug) }}">
                        <div class="area-icon">{{ $area->icon ?: '🌍' }}</div>
                        <h3>{{ $area->name }}</h3>
                        <p>{{ $area->description ?: 'Jelajahi materi dan pelajari hal baru di area ini.' }}</p>
                        <div class="area-meta">{{ $area->materials_count }} MATERIALS &nbsp; → EXPLORE</div>
                    </a>
                @empty
                    <p>Belum ada area pembelajaran. Silakan jalankan seeder BITWORLD.</p>
                @endforelse
            </div>
        </section>
    </main>

    <footer>BITWORLD — EXPLORE. PLAY. LEARN. © {{ date('Y') }}</footer>
</div>
</body>
</html>