
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BITWORLD — RPG Adventure</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Nunito:wght@700;800;900&display=swap');

* { box-sizing: border-box; }

body {
    margin: 0;
    background: #19243d;
    color: #f4edcf;
    font-family: Nunito, sans-serif;
    overflow: hidden;
}

header {
    height: 65px;
    padding: 0 22px;
    gap: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #19243d;
    border-bottom: 4px solid #10172b;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 900;
    font-size: 20px;
    letter-spacing: 1px;
    color: #fff;
    text-decoration: none;
}

.logo {
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    background: #ffd45c;
    color: #26304a;
    border: 4px solid #fff0b2;
    box-shadow: 4px 4px 0 #080d19;
    font: 16px 'Press Start 2P';
}

header nav {
    display: flex;
    gap: 24px;
    color: #a9b6cc;
    font-weight: 800;
}

header nav a { color: inherit; text-decoration: none; }
header nav a:first-child { color: #ffd45c; }

.player-info {
    font-weight: 900;
    color: #ffd45c;
}

.game-container {
    position: relative;
    width: 100%;
    height: calc(100vh - 65px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 15px;
}

.game-screen {
    width: 100%;
    max-width: 1100px;
    position: relative;
    border: 4px solid #344565;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 8px 8px 0 #080d19;
}

canvas {
    display: block;
    width: 100%;
    height: auto;
    image-rendering: pixelated;
    background: #78bd65;
}

.hud {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #19243dEE;
    border: 2px solid #344565;
    padding: 12px;
    border-radius: 10px;
    font-size: 12px;
    pointer-events: none;
}

.hud strong {
    display: block;
    color: #ffd45c;
    margin-bottom: 7px;
}

.controls {
    position: absolute;
    bottom: 12px;
    left: 12px;
    background: #19243dEE;
    padding: 10px 14px;
    border: 2px solid #344565;
    border-radius: 6px;
    font-size: 11px;
    line-height: 1.8;
    pointer-events: none;
}

.interaction {
    display: none;
    position: absolute;
    bottom: 75px;
    left: 50%;
    transform: translateX(-50%);
    padding: 13px 20px;
    background: #19243d;
    border: 3px solid #ffd45c;
    color: #ffd45c;
    border-radius: 10px;
    font-weight: 900;
    white-space: nowrap;
    pointer-events: none;
}

.interaction.show { display: block; }

.world-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 10;
    background: #10172bee;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.world-modal.show { display: flex; }

.modal-box {
    width: 100%;
    max-width: 520px;
    padding: 35px;
    background: #202e4b;
    border: 4px solid #344565;
    border-radius: 16px;
    text-align: center;
    box-shadow: 8px 8px 0 #10172b;
}

.modal-emoji { font-size: 65px; }

.modal-box h2 {
    color: #ffd45c;
    font: 16px 'Press Start 2P';
    line-height: 1.8;
}

.modal-box p {
    color: #a9b6cc;
    line-height: 1.7;
}

.modal-box button {
    border: 0;
    border-bottom: 5px solid #b9872d;
    border-radius: 10px;
    padding: 13px 22px;
    margin-top: 15px;
    background: #ffd45c;
    color: #26304a;
    font-weight: 900;
    cursor: pointer;
}

@media(max-width:800px) {
    header nav { display: none; }
}

@media(max-width:600px) {
    .logo { font-size: 10px; }
    .brand { font-size: 14px; }
    .hud { font-size: 9px; }
    .controls { font-size: 9px; }
}
</style>
</head>

<body>

<header>
    <a class="brand" href="{{ route('home') }}"><div class="logo">B</div> BITWORLD</a>
    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('home') }}#areas">Learning Areas</a>
        <a href="{{ route('home') }}#progress">My Progress</a>
    </nav>
    <div class="player-info">⭐ LEVEL 1 &nbsp; | &nbsp; 0 XP</div>
</header>

<div class="game-container">
    <div class="game-screen">

        <canvas id="game" width="960" height="540"></canvas>

        <div class="hud">
            <strong>🌍 BITWORLD MAP</strong>
            Player: Adventurer<br>
            Location: Main Village
        </div>

        <div class="controls">
            WASD / ARROW = BERJALAN<br>
            E = INTERAKSI<br>
            ESC = KEMBALI
        </div>

        <div class="interaction" id="interaction">
            TEKAN E UNTUK MASUK
        </div>

    </div>
</div>

<div class="world-modal" id="worldModal">
    <div class="modal-box">
        <div class="modal-emoji" id="modalEmoji">🏘️</div>
        <h2 id="modalTitle">MATH TOWN</h2>
        <p id="modalDescription"></p>
        <p>Selamat datang di wilayah petualanganmu!</p>
        <p>🚧 Konten pembelajaran wilayah ini akan kita bangun selanjutnya.</p>
        <button id="backButton">KEMBALI KE WORLD MAP</button>
    </div>
</div>

<script>
const canvas = document.getElementById("game");
const ctx = canvas.getContext("2d");

ctx.imageSmoothingEnabled = false;

const WORLD = {
    width: 1800,
    height: 1200
};

const player = {
    x: 900,
    y: 650,
    speed: 3,
    size: 24,
    direction: "down"
};

const keys = {};

let activeWorld = null;
let nearbyBuilding = null;

const buildings = [
    {
        name: "Math Town",
        emoji: "🏘️",
        x: 350, y: 250,
        color: "#e6a35c",
        description: "Jelajahi angka, logika, matematika, dan pecahkan berbagai teka-teki."
    },
    {
        name: "Science Lab",
        emoji: "🧪",
        x: 850, y: 250,
        color: "#72c9e8",
        description: "Temukan rahasia sains melalui eksperimen dan tantangan."
    },
    {
        name: "Code Academy",
        emoji: "💻",
        x: 1350, y: 250,
        color: "#9b8be8",
        description: "Pelajari pemrograman, algoritma, dan logika komputer."
    },
    {
        name: "History Museum",
        emoji: "🏛️",
        x: 350, y: 850,
        color: "#d5a46c",
        description: "Jelajahi sejarah dan temukan cerita dari masa lalu."
    },
    {
        name: "Language Village",
        emoji: "📚",
        x: 850, y: 850,
        color: "#e98eae",
        description: "Belajar bahasa dan tingkatkan kemampuan komunikasi."
    },
    {
        name: "Creative Studio",
        emoji: "🎨",
        x: 1350, y: 850,
        color: "#70c76b",
        description: "Kembangkan kreativitas melalui aktivitas menarik."
    }
];

const trees = [];

for (let i = 0; i < 45; i++) {
    const x = 70 + Math.random() * 1660;
    const y = 70 + Math.random() * 1060;

    const nearBuilding = buildings.some(b =>
        Math.abs(x - b.x) < 130 &&
        Math.abs(y - b.y) < 115
    );

    if (!nearBuilding) trees.push({ x, y });
}

function rectangle(x, y, w, h, color) {
    ctx.fillStyle = color;
    ctx.fillRect(Math.round(x), Math.round(y), w, h);
}

function drawGround(cameraX, cameraY) {
    rectangle(0, 0, WORLD.width, WORLD.height, "#78bd65");

    // Pola rumput
    for (let y = 0; y < WORLD.height; y += 32) {
        for (let x = 0; x < WORLD.width; x += 32) {
            if ((x + y) % 64 === 0) {
                rectangle(x, y, 3, 3, "#6aaf59");
            }
        }
    }

    // Jalan utama
    rectangle(0, 555, WORLD.width, 90, "#d9bb83");
    rectangle(855, 0, 90, WORLD.height, "#d9bb83");

    // Persimpangan
    rectangle(400, 290, 90, 620, "#d9bb83");
    rectangle(1300, 290, 90, 620, "#d9bb83");

    // Detail jalan
    for (let x = 0; x < WORLD.width; x += 55) {
        rectangle(x, 595, 25, 4, "#c5a66f");
    }

    for (let y = 0; y < WORLD.height; y += 55) {
        rectangle(898, y, 4, 25, "#c5a66f");
    }
}

function drawTree(tree) {
    const x = tree.x;
    const y = tree.y;

    rectangle(x + 10, y + 25, 12, 25, "#80502f");
    rectangle(x, y + 5, 32, 30, "#327e46");
    rectangle(x + 6, y, 25, 25, "#48a956");
    rectangle(x + 10, y + 8, 7, 7, "#82d36e");
}

function drawBuilding(building) {
    const x = building.x;
    const y = building.y;

    // Bayangan
    rectangle(x - 5, y + 72, 150, 15, "#477c48");

    // Badan bangunan
    rectangle(x, y + 20, 140, 65, building.color);

    // Atap
    rectangle(x - 10, y + 5, 160, 20, "#914e42");
    rectangle(x + 10, y - 5, 120, 12, "#b7674d");

    // Pintu
    rectangle(x + 55, y + 47, 30, 38, "#65412e");

    // Jendela
    rectangle(x + 15, y + 38, 25, 20, "#9de4ef");
    rectangle(x + 100, y + 38, 25, 20, "#9de4ef");

    // Tulisan bangunan
    ctx.font = "bold 13px Nunito";
    ctx.textAlign = "center";
    ctx.fillStyle = "#19243d";
    ctx.fillText(building.name, x + 70, y + 110);

    // Tanda interaksi
    const distance = Math.hypot(
        player.x - (x + 70),
        player.y - (y + 65)
    );

    if (distance < 115) {
        rectangle(x + 48, y - 40, 44, 27, "#19243d");
        ctx.fillStyle = "#ffd45c";
        ctx.font = "bold 17px Nunito";
        ctx.fillText("[ E ]", x + 70, y - 21);
    }
}

function drawPlayer() {
    const x = player.x;
    const y = player.y;

    // Bayangan
    rectangle(x - 10, y + 12, 22, 6, "#477c48");

    // Badan
    rectangle(x - 9, y - 3, 20, 19, "#3b76bd");

    // Kepala
    rectangle(x - 8, y - 19, 18, 16, "#f2bd91");

    // Rambut
    rectangle(x - 9, y - 21, 19, 6, "#593d32");

    // Mata
    rectangle(x - 4, y - 13, 3, 3, "#19243d");
    rectangle(x + 4, y - 13, 3, 3, "#19243d");

    // Kaki
    rectangle(x - 8, y + 16, 7, 8, "#39465b");
    rectangle(x + 2, y + 16, 7, 8, "#39465b");
}

function update() {
    if (activeWorld) return;

    let dx = 0;
    let dy = 0;

    if (keys["w"] || keys["arrowup"]) dy -= 1;
    if (keys["s"] || keys["arrowdown"]) dy += 1;
    if (keys["a"] || keys["arrowleft"]) dx -= 1;
    if (keys["d"] || keys["arrowright"]) dx += 1;

    if (dx !== 0 || dy !== 0) {
        const length = Math.hypot(dx, dy);
        dx /= length;
        dy /= length;

        if (Math.abs(dx) > Math.abs(dy)) {
            player.direction = dx > 0 ? "right" : "left";
        } else {
            player.direction = dy > 0 ? "down" : "up";
        }

        const nextX = player.x + dx * player.speed;
        const nextY = player.y + dy * player.speed;

        // Batas map
        if (nextX > 20 && nextX < WORLD.width - 20) {
            player.x = nextX;
        }

        if (nextY > 20 && nextY < WORLD.height - 20) {
            player.y = nextY;
        }
    }

    nearbyBuilding = null;

    for (const building of buildings) {
        const distance = Math.hypot(
            player.x - (building.x + 70),
            player.y - (building.y + 65)
        );

        if (distance < 115) {
            nearbyBuilding = building;
            break;
        }
    }

    document.getElementById("interaction")
        .classList.toggle("show", !!nearbyBuilding);
}

function enterBuilding() {
    if (!nearbyBuilding || activeWorld) return;

    activeWorld = nearbyBuilding;

    document.getElementById("modalEmoji").textContent =
        activeWorld.emoji;

    document.getElementById("modalTitle").textContent =
        activeWorld.name.toUpperCase();

    document.getElementById("modalDescription").textContent =
        activeWorld.description;

    document.getElementById("worldModal").classList.add("show");
}

function exitBuilding() {
    activeWorld = null;
    document.getElementById("worldModal").classList.remove("show");
}

function draw() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // Kamera mengikuti pemain
    const cameraX = Math.max(
        0,
        Math.min(player.x - canvas.width / 2,
        WORLD.width - canvas.width)
    );

    const cameraY = Math.max(
        0,
        Math.min(player.y - canvas.height / 2,
        WORLD.height - canvas.height)
    );

    ctx.save();
    ctx.translate(-Math.floor(cameraX), -Math.floor(cameraY));

    drawGround(cameraX, cameraY);

    trees.forEach(drawTree);
    buildings.forEach(drawBuilding);
    drawPlayer();

    ctx.restore();
}

function gameLoop() {
    update();
    draw();
    requestAnimationFrame(gameLoop);
}

// Keyboard
document.addEventListener("keydown", event => {
    const key = event.key.toLowerCase();

    if ([
        "arrowup", "arrowdown",
        "arrowleft", "arrowright", " "
    ].includes(key)) {
        event.preventDefault();
    }

    keys[key] = true;

    if (key === "e" && !event.repeat) {
        enterBuilding();
    }

    if (key === "escape") {
        exitBuilding();
    }
});

document.addEventListener("keyup", event => {
    keys[event.key.toLowerCase()] = false;
});

window.addEventListener("blur", () => {
    Object.keys(keys).forEach(key => keys[key] = false);
});

document.getElementById("backButton")
    .addEventListener("click", exitBuilding);

gameLoop();
</script>

</body>
</html>
