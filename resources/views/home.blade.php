<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BITWORLD — Explore. Play. Learn.</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Nunito:wght@400;600;700;800;900&display=swap');
:root{--bg:#10172b;--panel:#19243d;--panel2:#202e4b;--line:#344565;--cream:#f4edcf;--muted:#a9b6cc;--yellow:#ffd45c;--green:#8ee3a1;--blue:#7ec8ff;--pink:#ff9bb8}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--cream);font-family:Nunito,system-ui,sans-serif}
.pixel{font-family:'Press Start 2P',monospace;line-height:1.7}
.wrap{max-width:1180px;margin:auto;padding:24px}
header{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:12px 0 24px}
.brand{display:flex;align-items:center;gap:12px;font-weight:900;font-size:22px;letter-spacing:1px}.logo{width:42px;height:42px;background:var(--yellow);color:#26304a;display:grid;place-items:center;border:4px solid #fff0b2;box-shadow:4px 4px 0 #080d19;font-family:'Press Start 2P';font-size:17px}
nav{display:flex;gap:24px;color:var(--muted);font-weight:800}nav a{color:inherit;text-decoration:none}nav a:first-child{color:var(--yellow)}
.profile{display:flex;align-items:center;gap:10px;background:var(--panel);border:1px solid var(--line);padding:8px 13px;border-radius:12px;font-weight:800}.avatar{width:34px;height:34px;background:#f4b56c;border:3px solid #ffe2a7;border-radius:8px;display:grid;place-items:center}
.hero{display:grid;grid-template-columns:1fr 1.05fr;gap:24px;align-items:center;margin:10px 0 22px}
.hero-copy{padding:22px 0}.eyebrow{color:var(--green);font-weight:900;letter-spacing:3px;font-size:12px}.hero h1{font-size:clamp(34px,5vw,58px);line-height:1.05;margin:15px 0;color:#fff}.hero h1 span{color:var(--yellow)}.hero p{color:var(--muted);font-size:17px;line-height:1.7;max-width:480px}
.btn{display:inline-block;background:var(--yellow);color:#26304a;text-decoration:none;font-weight:900;padding:14px 20px;border-radius:10px;box-shadow:0 5px 0 #b9872d;margin-top:12px}.btn.secondary{background:var(--panel2);color:var(--cream);border:1px solid var(--line);box-shadow:none;margin-left:8px}
.world{height:310px;border:4px solid #344565;border-radius:16px;overflow:hidden;position:relative;background:linear-gradient(#7ec8ff 0 52%,#9bdc91 52% 100%);box-shadow:8px 8px 0 #080d19}
.sun{position:absolute;right:50px;top:34px;width:54px;height:54px;background:#ffe27a;box-shadow:0 0 0 8px #ffe27a33}
.cloud{position:absolute;background:#fff5d9;height:18px;width:76px;top:70px;left:70px;box-shadow:18px -13px 0 -2px #fff5d9,35px 0 0 #fff5d9}
.mountain{position:absolute;bottom:125px;width:0;height:0;border-left:90px solid transparent;border-right:90px solid transparent;border-bottom:120px solid #6686a9}
.m1{left:20px}.m2{left:155px;border-bottom-color:#7899b8;transform:scale(.8);transform-origin:bottom}
.hill{position:absolute;bottom:0;left:-5%;width:110%;height:145px;background:#79c978;border-top:7px solid #b0ee8e;border-radius:50% 50% 0 0}
.path{position:absolute;bottom:-45px;left:35%;width:170px;height:190px;background:#d6b77b;transform:rotate(28deg);border:5px solid #b99561}
.house{position:absolute;bottom:82px;right:18%;width:112px;height:82px;background:#f4c477;border:5px solid #704d52;box-shadow:inset 0 -15px #df9d60}
.roof{position:absolute;bottom:160px;right:16%;width:0;height:0;border-left:67px solid transparent;border-right:67px solid transparent;border-bottom:65px solid #d86f66}
.door{position:absolute;bottom:82px;right:calc(18% + 39px);width:27px;height:46px;background:#80545a;border:4px solid #704d52}
.tree{position:absolute;bottom:75px;left:20%;width:24px;height:54px;background:#8b5b3e}.tree:before{content:"";position:absolute;width:65px;height:65px;background:#3f9b62;left:-20px;top:-38px;border:5px solid #28734c}
.player{position:absolute;bottom:65px;left:48%;width:25px;height:35px;background:#f4b56c;border:4px solid #39435d;box-shadow:0 -13px 0 -2px #493b68}
.world-label{position:absolute;left:16px;bottom:15px;background:#19243ddd;padding:9px 12px;border:1px solid #ffffff55;border-radius:8px;font-size:11px;font-weight:900;letter-spacing:1px}
.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin:20px 0 30px}.stat{background:var(--panel);border:1px solid var(--line);border-radius:13px;padding:17px;display:flex;align-items:center;gap:14px}.stat-icon{font-size:25px}.stat small{display:block;color:var(--muted);font-weight:800}.stat strong{font-size:20px}.xpbar{height:8px;background:#0d1425;border-radius:10px;margin-top:8px;overflow:hidden}.xpbar span{display:block;width:68%;height:100%;background:var(--green)}
.section-head{display:flex;justify-content:space-between;align-items:end;margin:25px 0 15px}.section-head h2{font-size:22px;margin:0}.section-head p{margin:4px 0 0;color:var(--muted)}
.areas{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}.area{background:var(--panel);border:1px solid var(--line);border-radius:14px;padding:17px;min-height:142px;position:relative;overflow:hidden}.area .emoji{font-size:30px}.area h3{margin:10px 0 4px}.area p{color:var(--muted);margin:0;font-size:13px}.tag{position:absolute;right:14px;top:14px;font-size:10px;font-weight:900;padding:5px 8px;border-radius:6px;background:#263c3a;color:var(--green)}.locked{opacity:.58}.locked .tag{background:#3a4050;color:#c0c8d5}
footer{padding:35px 0 15px;color:#75849e;text-align:center;font-size:12px}
@media(max-width:800px){nav{display:none}.hero{grid-template-columns:1fr}.world{height:260px}.areas{grid-template-columns:repeat(2,1fr)}}
@media(max-width:520px){.wrap{padding:16px}.profile span{display:none}.stats{grid-template-columns:1fr}.areas{grid-template-columns:1fr}.hero h1{font-size:36px}}
</style>
</head>
<body>
<div class="wrap">
<header>
  <div class="brand"><div class="logo">B</div> BITWORLD</div>
  <nav><a href="{{ route('world') }}">World</a><a href="#areas">Learning Areas</a><a href="#progress">My Progress</a></nav>
  <div class="profile"><div class="avatar">🧑</div><span>Player 01</span> ▾</div>
</header>
<main>
<section class="hero">
 <div class="hero-copy">
  <div class="eyebrow">✦ YOUR ADVENTURE STARTS HERE</div>
  <h1 class="pixel">EXPLORE.<br><span>PLAY.</span><br>LEARN.</h1>
  <p>Enter a world where every challenge teaches you something new. Explore colorful places, meet characters, complete quests, and grow your knowledge.</p>
  <a class="btn" href="{{ route('world') }}">▶ ENTER WORLD</a><a class="btn secondary" href="#areas">Explore Areas</a>
 </div>
 <div class="world" id="world" aria-label="Pixel art landscape preview">
  <div class="sun"></div><div class="cloud"></div><div class="mountain m1"></div><div class="mountain m2"></div>
  <div class="hill"></div><div class="path"></div><div class="roof"></div><div class="house"></div><div class="door"></div><div class="tree"></div><div class="player"></div>
  <div class="world-label">🌿 GREENFIELD — STARTER ZONE</div>
 </div>
</section>
<section class="stats" id="progress">
 <div class="stat"><div class="stat-icon">⭐</div><div><small>PLAYER LEVEL</small><strong>Level 05</strong><div class="xpbar"><span></span></div></div></div>
 <div class="stat"><div class="stat-icon">✨</div><div><small>EXPERIENCE</small><strong>680 / 1,000 XP</strong></div></div>
 <div class="stat"><div class="stat-icon">🪙</div><div><small>YOUR COINS</small><strong>245 Coins</strong></div></div>
</section>
<section id="areas">
 <div class="section-head"><div><h2>Choose Your Adventure</h2><p>Six places. Countless things to discover.</p></div></div>
 <div class="areas">
  <article class="area"><span class="tag">AVAILABLE</span><div class="emoji">➕</div><h3>Math Town</h3><p>Solve puzzles and become a number master.</p></article>
  <article class="area"><span class="tag">AVAILABLE</span><div class="emoji">🧪</div><h3>Science Lab</h3><p>Experiment, discover, and explore science.</p></article>
  <article class="area"><span class="tag">AVAILABLE</span><div class="emoji">💻</div><h3>Code Academy</h3><p>Learn logic and build your coding skills.</p></article>
  <article class="area locked"><span class="tag">LOCKED</span><div class="emoji">🏛️</div><h3>History Museum</h3><p>Travel through time and uncover stories.</p></article>
  <article class="area locked"><span class="tag">LOCKED</span><div class="emoji">📚</div><h3>Language Village</h3><p>Practice words, grammar, and conversation.</p></article>
  <article class="area locked"><span class="tag">LOCKED</span><div class="emoji">🎨</div><h3>Creative Studio</h3><p>Turn imagination into creative challenges.</p></article>
 </div>
</section>
</main>
<footer>BITWORLD © 2026 · EXPLORE. PLAY. LEARN.</footer>
</div>
</body>
</html>
