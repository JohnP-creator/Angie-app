<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Espacio de Angie 🖤🌸</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Metal+Mania&family=Raleway:wght@300;400;600;700&family=Permanent+Marker&display=swap" rel="stylesheet">
  <style>
    :root {
      --pink: #ff2d78;
      --pink-light: #ff6ea8;
      --pink-glow: #ff2d7855;
      --black: #0a0a0a;
      --black-soft: #111111;
      --card-bg: #161616;
      --green: #39ff14;
      --green-dark: #1aad00;
      --green-glow: #39ff1440;
      --white: #f0f0f0;
      --gray: #555;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: var(--black);
      color: var(--white);
      font-family: 'Raleway', sans-serif;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* ========== ANIMATED BACKGROUND ========== */
    .bg-canvas {
      position: fixed;
      inset: 0;
      z-index: 0;
      overflow: hidden;
      pointer-events: none;
    }

    .bg-canvas::before {
      content: '';
      position: absolute;
      inset: 0;
      background:
        radial-gradient(ellipse 60% 40% at 20% 10%, #ff2d7815 0%, transparent 60%),
        radial-gradient(ellipse 50% 60% at 80% 90%, #39ff1410 0%, transparent 60%),
        radial-gradient(ellipse 40% 30% at 60% 50%, #ff2d7808 0%, transparent 50%);
      animation: bgPulse 8s ease-in-out infinite alternate;
    }

    @keyframes bgPulse {
      from {
        opacity: 0.6;
      }

      to {
        opacity: 1;
      }
    }

    /* Stars / particles */
    .star {
      position: absolute;
      border-radius: 50%;
      animation: twinkle var(--dur, 3s) ease-in-out infinite alternate;
    }

    @keyframes twinkle {
      from {
        opacity: 0.1;
        transform: scale(0.8);
      }

      to {
        opacity: 0.9;
        transform: scale(1.2);
      }
    }

    /* Floating fruits */
    .fruit {
      position: absolute;
      font-size: var(--size, 1.5rem);
      animation: floatFruit var(--dur, 12s) linear infinite;
      opacity: 0.15;
      pointer-events: none;
    }

    @keyframes floatFruit {
      0% {
        transform: translateY(110vh) rotate(0deg);
        opacity: 0;
      }

      10% {
        opacity: 0.15;
      }

      90% {
        opacity: 0.15;
      }

      100% {
        transform: translateY(-10vh) rotate(360deg);
        opacity: 0;
      }
    }

    /* ========== LAYOUT ========== */
    .wrapper {
      position: relative;
      z-index: 1;
      max-width: 900px;
      margin: 0 auto;
      padding: 0 1.5rem 4rem;
    }

    /* ========== HEADER ========== */
    header {
      text-align: center;
      padding: 3.5rem 1rem 2rem;
    }

    .skull-row {
      font-size: 1.4rem;
      letter-spacing: 0.5rem;
      color: var(--pink);
      margin-bottom: 0.5rem;
      animation: glitchRow 6s infinite;
    }

    @keyframes glitchRow {

      0%,
      95%,
      100% {
        letter-spacing: 0.5rem;
        opacity: 1;
      }

      96% {
        letter-spacing: 0.8rem;
        opacity: 0.7;
        color: var(--green);
      }

      97% {
        letter-spacing: 0.2rem;
        opacity: 1;
        color: var(--pink);
      }
    }

    h1 {
      font-family: 'Metal Mania', cursive;
      font-size: clamp(2.8rem, 8vw, 5rem);
      line-height: 1.1;
      background: linear-gradient(135deg, var(--pink) 0%, #fff 50%, var(--green) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      text-shadow: none;
      filter: drop-shadow(0 0 20px var(--pink-glow));
      animation: titleGlow 3s ease-in-out infinite alternate;
    }

    @keyframes titleGlow {
      from {
        filter: drop-shadow(0 0 15px var(--pink-glow));
      }

      to {
        filter: drop-shadow(0 0 30px #ff2d7880) drop-shadow(0 0 60px #ff2d7830);
      }
    }

    .subtitle {
      font-family: 'Permanent Marker', cursive;
      font-size: 1.1rem;
      color: var(--green);
      margin-top: 0.6rem;
      letter-spacing: 0.05rem;
      opacity: 0.85;
    }

    .divider {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin: 2rem auto;
      max-width: 500px;
    }

    .divider-line {
      flex: 1;
      height: 1px;
      background: linear-gradient(90deg, transparent, var(--pink), transparent);
    }

    .divider-icon {
      font-size: 1.2rem;
    }

    /* ========== MOOD SELECTOR ========== */
    .section-title {
      font-family: 'Metal Mania', cursive;
      font-size: 1.5rem;
      color: var(--pink-light);
      text-align: center;
      margin-bottom: 1.5rem;
      letter-spacing: 0.05em;
    }

    .mood-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 1rem;
      margin-bottom: 2.5rem;
    }

    .mood-btn {
      background: var(--card-bg);
      border: 1.5px solid #2a2a2a;
      border-radius: 16px;
      padding: 1.4rem 1rem;
      cursor: pointer;
      transition: all 0.25s ease;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .mood-btn::before {
      content: '';
      position: absolute;
      inset: 0;
      opacity: 0;
      transition: opacity 0.25s;
    }

    .mood-btn.pink::before {
      background: radial-gradient(circle at center, var(--pink-glow), transparent 70%);
    }

    .mood-btn.green::before {
      background: radial-gradient(circle at center, var(--green-glow), transparent 70%);
    }

    .mood-btn:hover::before,
    .mood-btn.active::before {
      opacity: 1;
    }

    .mood-btn:hover,
    .mood-btn.active {
      border-color: var(--pink);
      transform: translateY(-4px);
      box-shadow: 0 8px 30px var(--pink-glow), 0 0 0 1px var(--pink);
    }

    .mood-btn.active {
      border-color: var(--pink);
    }

    .mood-icon {
      font-size: 2.4rem;
      display: block;
      margin-bottom: 0.5rem;
    }

    .mood-label {
      font-size: 0.85rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #bbb;
    }

    .mood-btn:hover .mood-label,
    .mood-btn.active .mood-label {
      color: var(--pink-light);
    }

    /* ========== MESSAGE CARD ========== */
    #message-area {
      min-height: 200px;
      margin-bottom: 2.5rem;
    }

    .msg-card {
      background: var(--card-bg);
      border: 1px solid #222;
      border-radius: 20px;
      padding: 2rem 2.5rem;
      position: relative;
      overflow: hidden;
      animation: cardReveal 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes cardReveal {
      from {
        opacity: 0;
        transform: translateY(20px) scale(0.96);
      }

      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    .msg-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--pink), var(--green), var(--pink));
      background-size: 200%;
      animation: borderFlow 3s linear infinite;
    }

    @keyframes borderFlow {
      from {
        background-position: 0%;
      }

      to {
        background-position: 200%;
      }
    }

    .msg-mood-icon {
      font-size: 3rem;
      display: block;
      margin-bottom: 1rem;
      animation: iconBounce 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes iconBounce {
      from {
        transform: scale(0) rotate(-20deg);
      }

      to {
        transform: scale(1) rotate(0deg);
      }
    }

    .msg-title {
      font-family: 'Metal Mania', cursive;
      font-size: 1.6rem;
      color: var(--pink);
      margin-bottom: 0.8rem;
    }

    .msg-text {
      font-size: 1.05rem;
      line-height: 1.75;
      color: #ccc;
      font-weight: 300;
    }

    .msg-text strong {
      color: var(--green);
      font-weight: 700;
    }

    .msg-text em {
      color: var(--pink-light);
      font-style: italic;
    }

    .msg-quote {
      margin-top: 1.2rem;
      padding: 1rem 1.2rem;
      background: #0a0a0a;
      border-left: 3px solid var(--pink);
      border-radius: 0 10px 10px 0;
      font-style: italic;
      color: #aaa;
      font-size: 0.95rem;
    }

    .msg-next-btn {
      margin-top: 1.5rem;
      background: transparent;
      border: 1.5px solid var(--pink);
      color: var(--pink);
      padding: 0.6rem 1.4rem;
      border-radius: 50px;
      cursor: pointer;
      font-family: 'Raleway', sans-serif;
      font-weight: 600;
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      transition: all 0.2s;
    }

    .msg-next-btn:hover {
      background: var(--pink);
      color: var(--black);
      box-shadow: 0 0 20px var(--pink-glow);
    }

    /* ========== PLAYLIST SECTION ========== */
    .playlist-section {
      margin-bottom: 2.5rem;
    }

    .track-list {
      display: flex;
      flex-direction: column;
      gap: 0.6rem;
    }

    .track {
      background: var(--card-bg);
      border: 1px solid #222;
      border-radius: 12px;
      padding: 0.9rem 1.2rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      cursor: pointer;
      transition: all 0.2s;
    }

    .track:hover,
    .track.playing {
      border-color: var(--green);
      box-shadow: 0 0 15px var(--green-glow);
    }

    .track-icon {
      font-size: 1.5rem;
      min-width: 2rem;
    }

    .track-info {
      flex: 1;
    }

    .track-name {
      font-weight: 600;
      font-size: 0.9rem;
    }

    .track-band {
      font-size: 0.78rem;
      color: var(--green);
      opacity: 0.8;
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }

    .track-bars {
      display: flex;
      align-items: flex-end;
      gap: 2px;
      height: 20px;
      opacity: 0;
      transition: opacity 0.3s;
    }

    .track.playing .track-bars {
      opacity: 1;
    }

    .bar {
      width: 3px;
      background: var(--green);
      border-radius: 2px;
      animation: barAnim var(--spd, 0.6s) ease-in-out infinite alternate;
    }

    @keyframes barAnim {
      from {
        height: 4px;
      }

      to {
        height: 20px;
      }
    }

    /* ========== ACTIVITIES SECTION ========== */
    .activities-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      margin-bottom: 2.5rem;
    }

    .activity-card {
      background: var(--card-bg);
      border: 1px solid #222;
      border-radius: 16px;
      padding: 1.4rem;
      cursor: pointer;
      transition: all 0.25s;
      text-align: center;
    }

    .activity-card:hover {
      border-color: var(--green);
      transform: translateY(-3px);
      box-shadow: 0 6px 25px var(--green-glow);
    }

    .activity-icon {
      font-size: 2.2rem;
      margin-bottom: 0.6rem;
    }

    .activity-name {
      font-weight: 700;
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.07em;
      color: var(--green);
      margin-bottom: 0.3rem;
    }

    .activity-desc {
      font-size: 0.8rem;
      color: #888;
      line-height: 1.4;
    }

    /* ========== DAILY FRUIT ========== */
    .fruit-card {
      background: var(--card-bg);
      border: 1px solid #222;
      border-radius: 20px;
      padding: 2rem;
      text-align: center;
      margin-bottom: 2.5rem;
      position: relative;
      overflow: hidden;
    }

    .fruit-card::after {
      content: '';
      position: absolute;
      bottom: -30px;
      right: -30px;
      width: 120px;
      height: 120px;
      background: radial-gradient(circle, var(--green-glow), transparent 70%);
      border-radius: 50%;
    }

    .big-fruit {
      font-size: 5rem;
      animation: fruitSpin 6s ease-in-out infinite;
    }

    @keyframes fruitSpin {

      0%,
      100% {
        transform: rotate(-5deg) scale(1);
      }

      50% {
        transform: rotate(5deg) scale(1.05);
      }
    }

    .fruit-name {
      font-family: 'Metal Mania', cursive;
      font-size: 1.8rem;
      color: var(--green);
      margin: 0.5rem 0 0.3rem;
    }

    .fruit-msg {
      font-size: 0.9rem;
      color: #999;
      max-width: 350px;
      margin: 0 auto;
      line-height: 1.5;
    }

    .fruit-power {
      display: inline-block;
      margin-top: 0.8rem;
      background: #0a0a0a;
      border: 1px solid var(--green);
      color: var(--green);
      padding: 0.3rem 0.8rem;
      border-radius: 50px;
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
    }

    /* ========== AFFIRMATION GENERATOR ========== */
    .affirm-box {
      background: var(--card-bg);
      border: 1px solid #222;
      border-radius: 20px;
      padding: 2rem;
      text-align: center;
      margin-bottom: 2.5rem;
    }

    .affirm-text {
      font-family: 'Permanent Marker', cursive;
      font-size: clamp(1.2rem, 4vw, 1.8rem);
      color: var(--white);
      line-height: 1.5;
      margin: 1.2rem 0;
      min-height: 80px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.4s ease;
    }

    .affirm-text.fade {
      opacity: 0;
      transform: scale(0.95);
    }

    .gen-btn {
      background: linear-gradient(135deg, var(--pink) 0%, var(--pink-light) 100%);
      color: var(--black);
      border: none;
      padding: 0.85rem 2rem;
      border-radius: 50px;
      cursor: pointer;
      font-family: 'Metal Mania', cursive;
      font-size: 1.1rem;
      letter-spacing: 0.05em;
      transition: all 0.25s;
      box-shadow: 0 4px 20px var(--pink-glow);
    }

    .gen-btn:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 30px var(--pink-glow);
    }

    .gen-btn:active {
      transform: scale(0.97);
    }

    /* ========== MINIGAME - STRESS CRUSHER ========== */
    .game-section {
      background: var(--card-bg);
      border: 1px solid #222;
      border-radius: 20px;
      padding: 2rem;
      margin-bottom: 2.5rem;
      text-align: center;
    }

    .game-desc {
      font-size: 0.9rem;
      color: #888;
      margin-bottom: 1.2rem;
    }

    #target-area {
      min-height: 180px;
      position: relative;
      background: #0a0a0a;
      border-radius: 14px;
      margin-bottom: 1rem;
      overflow: hidden;
      cursor: crosshair;
      border: 1px solid #1e1e1e;
    }

    .stress-ball {
      position: absolute;
      font-size: 2rem;
      cursor: pointer;
      animation: ballFloat var(--float-dur, 3s) ease-in-out infinite alternate;
      user-select: none;
      transition: transform 0.1s;
    }

    .stress-ball:active {
      transform: scale(0.5);
    }

    @keyframes ballFloat {
      from {
        transform: translateY(0);
      }

      to {
        transform: translateY(-15px);
      }
    }

    .pop-effect {
      position: absolute;
      font-size: 2rem;
      pointer-events: none;
      animation: popAnim 0.5s ease forwards;
    }

    @keyframes popAnim {
      0% {
        transform: scale(0.5);
        opacity: 1;
      }

      100% {
        transform: scale(2);
        opacity: 0;
      }
    }

    #score-display {
      font-family: 'Metal Mania', cursive;
      font-size: 1.3rem;
      color: var(--green);
    }

    .start-game-btn {
      background: transparent;
      border: 1.5px solid var(--green);
      color: var(--green);
      padding: 0.7rem 1.6rem;
      border-radius: 50px;
      cursor: pointer;
      font-family: 'Metal Mania', cursive;
      font-size: 1rem;
      letter-spacing: 0.05em;
      transition: all 0.2s;
      margin-top: 0.5rem;
    }

    .start-game-btn:hover {
      background: var(--green);
      color: var(--black);
      box-shadow: 0 0 20px var(--green-glow);
    }

    #timer-bar {
      height: 4px;
      background: #1a1a1a;
      border-radius: 2px;
      overflow: hidden;
      margin-bottom: 0.8rem;
    }

    #timer-fill {
      height: 100%;
      background: linear-gradient(90deg, var(--pink), var(--green));
      width: 100%;
      transition: width linear;
    }

    /* ========== FOOTER ========== */
    footer {
      text-align: center;
      padding: 2rem 0 1rem;
      font-size: 0.82rem;
      color: #333;
    }

    footer span {
      color: var(--pink);
    }

    /* ========== CONFETTI ========== */
    .confetti-piece {
      position: fixed;
      width: 8px;
      height: 8px;
      pointer-events: none;
      z-index: 9999;
      animation: confettiFall var(--fall-dur, 2s) linear forwards;
    }

    @keyframes confettiFall {
      0% {
        transform: translateY(-20px) rotate(0deg);
        opacity: 1;
      }

      100% {
        transform: translateY(100vh) rotate(720deg);
        opacity: 0;
      }
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 500px) {
      .mood-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .activities-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }
  </style>
</head>

<body>

  <div class="bg-canvas" id="bgCanvas"></div>

  <div class="wrapper">

    <!-- HEADER -->
    <header>
      <div class="skull-row">💀 🌸 🍓 🎸 🌿 🌸 💀</div>
      <h1>Espacio de Angie</h1>
      <p class="subtitle">Tu lugar seguro, siempre 🖤</p>
    </header>

    <div class="divider">
      <div class="divider-line"></div>
      <span class="divider-icon">🎸</span>
      <div class="divider-line"></div>
    </div>

    <!-- MOOD SELECTOR -->
    <p class="section-title">¿Cómo te sientes hoy, Angie?</p>
    <div class="mood-grid" id="moodGrid">
      <button class="mood-btn pink" data-mood="sad" onclick="selectMood('sad', this)">
        <span class="mood-icon">😞</span>
        <span class="mood-label">Triste</span>
      </button>
      <button class="mood-btn pink" data-mood="stressed" onclick="selectMood('stressed', this)">
        <span class="mood-icon">😤</span>
        <span class="mood-label">Estresada</span>
      </button>
      <button class="mood-btn pink" data-mood="school" onclick="selectMood('school', this)">
        <span class="mood-icon">📚</span>
        <span class="mood-label">Escuela</span>
      </button>
      <button class="mood-btn green" data-mood="tired" onclick="selectMood('tired', this)">
        <span class="mood-icon">😴</span>
        <span class="mood-label">Agotada</span>
      </button>
      <button class="mood-btn green" data-mood="angry" onclick="selectMood('angry', this)">
        <span class="mood-icon">🤬</span>
        <span class="mood-label">Enojada</span>
      </button>
      <button class="mood-btn green" data-mood="anxious" onclick="selectMood('anxious', this)">
        <span class="mood-icon">😰</span>
        <span class="mood-label">Ansiosa</span>
      </button>
    </div>

    <!-- MESSAGE AREA -->
    <div id="message-area"></div>

    <div class="divider">
      <div class="divider-line"></div>
      <span class="divider-icon">🌸</span>
      <div class="divider-line"></div>
    </div>

    <!-- AFFIRMATION GENERATOR -->
    <div class="affirm-box">
      <p class="section-title" style="margin-bottom:0.5rem">Afirmación del Momento</p>
      <p style="font-size:0.85rem;color:#777;margin-bottom:0.5rem">Toca el botón y recibe palabras de de aliento </p>
      <div class="affirm-text" id="affirmText"> Eres más fuerte que cualquier tarea </div>
      <button class="gen-btn" onclick="newAffirmation()">Necesito otra frase...</button>
    </div>

    <div class="divider">
      <div class="divider-line"></div>
      <span class="divider-icon">🍓</span>
      <div class="divider-line"></div>
    </div>

    <!-- FRUTA DEL DÍA -->
    <p class="section-title">Fruta del Día 🍉</p>
    <div class="fruit-card" id="fruitCard">
      <div class="big-fruit" id="bigFruit">🍓</div>
      <div class="fruit-name" id="fruitName">Fresa</div>
      <p class="fruit-msg" id="fruitMsg">Pequeña pero llena de energía y dulzura, como tú misma, Angie.</p>
      <span class="fruit-power" id="fruitPower">⚡ Poder: Anti-tristeza</span>
      <br><br>
      <button class="start-game-btn" onclick="newFruit()">Otra fruta</button>
    </div>

    <!-- STRESS CRUSHER GAME -->
    <div class="game-section">
      <p class="section-title" style="margin-bottom:0.3rem">Aplasta el Estrés</p>
      <p class="game-desc">¡Aplasta todo lo que te estresa en 15 segundos!</p>
      <div id="timer-bar">
        <div id="timer-fill"></div>
      </div>
      <div id="score-display">Score: <span id="scoreNum">0</span></div>
      <div id="target-area"></div>
      <button class="start-game-btn" id="gameBtn" onclick="startGame()">¡Jugar!</button>
    </div>

    <div class="divider">
      <div class="divider-line"></div>
      <span class="divider-icon">🌿</span>
      <div class="divider-line"></div>
    </div>

    <!-- METAL PLAYLIST SECTION -->
    <div class="playlist-section">
      <p class="section-title">Playlist "Tus Favoritas del momento" 🎸</p>
      <div class="track-list" id="trackList">
        <!-- filled by JS -->
      </div>
    </div>

    <!-- ACTIVITIES -->
    <p class="section-title">Cuando ya no sepas qué hacer... 🌸</p>
    <div class="activities-grid">
      <div class="activity-card" onclick="activityClick(this, '🎸 Pon tu canción metal favorita a tope. Deja que la música te llene.')">
        <div class="activity-icon">🎸</div>
        <div class="activity-name">Metal Terapia</div>
        <div class="activity-desc">Libera todo con la música</div>
      </div>
      <div class="activity-card" onclick="activityClick(this, '🍓 Come algo rico y colorido. Tu cuerpo lo necesita tanto como tu alma.')">
        <div class="activity-icon">🍉</div>
        <div class="activity-name">Snack Power</div>
        <div class="activity-desc">Frutas y energía natural</div>
      </div>
      <div class="activity-card" onclick="activityClick(this, '📓 Escribe todo lo que sientes. Sin filtros. El papel lo aguanta todo.')">
        <div class="activity-icon">📓</div>
        <div class="activity-name">Diario Metal</div>
        <div class="activity-desc">Saca todo lo que guardas</div>
      </div>
      <div class="activity-card" onclick="activityClick(this, '🌿 Sal unos minutos. Respira profundo. La naturaleza también es metal.')">
        <div class="activity-icon">🌿</div>
        <div class="activity-name">Salir un Momento</div>
        <div class="activity-desc">Aire fresco = reset mental</div>
      </div>
    </div>

    <!-- FOOTER -->
    <footer>
      Hecho por JohnP <span>💀🌸</span> especialmente para Angie &mdash; siempre <span></span>
    </footer>

  </div>

  <script>
    // ==================== MESSAGES DATA ====================
    const messages = {
      sad: [{
          icon: '🖤',
          title: 'Está bien no estar bien',
          text: 'Angie, la tristeza no te hace débil. Te hace <strong>humana</strong>. Los guerreros del metal lloran también, y siguen rugiendo después. <em>Tú también puedes.</em>',
          quote: '"Even in darkness, there is a light that never goes out." — The Smiths'
        },
        {
          icon: '🌸',
          title: 'Eres más que este momento',
          text: 'Hay días que pesan demasiado. Pero tú has cargado cosas pesadas antes <strong>y has salido adelante.</strong> Este momento también va a pasar, <em>te lo juro.</em>',
          quote: '"After every storm, there is a rainbow. After every night, a new dawn." 🌸'
        },
        {
          icon: '💀',
          title: 'Incluso las rocas se erosionan y se vuelven arena hermosa',
          text: 'El dolor que sientes ahora no es permanente. Es <strong>energía que se transforma.</strong> Deja que fluya, llora si quieres, y luego vuelve <em>más fuerte que antes.</em>',
          quote: '"What doesn\'t kill you makes you stranger." — The Dark Knight'
        }
      ],
      stressed: [{
          icon: '🤘',
          title: '¡Para. Respira. Eres un monstruo bueno.',
          text: 'El estrés es señal de que te importa algo. Eso está <strong>bien.</strong> Pero no tienes que cargarlo sola. <em>Un paso a la vez, Angie.</em> Solo uno.',
          quote: '"Take a breath. It\'s just a bad day, not a bad life." 🌿'
        },
        {
          icon: '🔥',
          title: 'El caos tiene solución',
          text: 'Cuando todo se siente fuera de control, recuerda: tú eres la protagonista aquí. <strong>Tú decides qué sigue.</strong> Haz una lista pequeña. Elige UNA cosa. <em>Solo una.</em>',
          quote: '"Heavy metal taught me that I can handle anything." 🎸'
        }
      ],
      school: [{
          icon: '📚',
          title: 'La escuela no te define. Tú defines tu historia.',
          text: 'Las tareas, los exámenes, los maestros... todo eso es temporal. <strong>Tu valor no depende de una calificación.</strong> Eres infinitamente más que un número. <em>Sigue adelante.</em>',
          quote: '"Education is the weapon you can use to change the world." — Mandela 🌍'
        },
        {
          icon: '🧠',
          title: 'Técnica Pomodoro para Angie',
          text: 'Estudia <strong>25 minutos</strong> con toda tu energía. Luego <em>5 minutos de descanso total</em> — música metal, fruta, lo que quieras. Repite. Tu cerebro metal puede con esto.',
          quote: '"Small steps every day lead to massive results." 🍓'
        },
        {
          icon: '💪',
          title: '¡Ya casi acabas!',
          text: 'Cada tarea que terminas es una batalla ganada. <strong>Eres una guerrera académica</strong> con estética oscura y corazón de fruta. <em>Nadie te detiene.</em>',
          quote: '"She believed she could, so she did." ✨'
        }
      ],
      tired: [{
        icon: '😴',
        title: 'Descansar es un acto de rebeldía',
        text: 'El mundo te dice que siempre hagas más. Pero <strong>tu cuerpo sabe la verdad.</strong> Descansar no es rendirse, es recargarse. <em>Los guerreros duermen también.</em>',
        quote: '"Rest when you\'re weary. Refresh and renew yourself." 🌿'
      }],
      angry: [{
        icon: '🔥',
        title: 'Deja que el metal se lleve esa rabia',
        text: '<strong>La rabia tiene energía.</strong> No la reprimas — transfórmala. Pon tu canción favorita, canta a todo pulmón, golpea una almohada. <em>Esa energía es tuya.</em>',
        quote: '"Anger is just love with nowhere to go." 🌸'
      }],
      anxious: [{
        icon: '🌿',
        title: 'Técnica 5-4-3-2-1 para ti',
        text: 'Nombra: <strong>5 cosas que ves</strong>, <em>4 que tocas</em>, 3 que escuchas, 2 que hueles, 1 que saboreas. Tu mente volverá al presente. <strong>Estás aquí. Estás bien.</strong>',
        quote: '"Breathe. You\'re stronger than your anxiety." 💚'
      }]
    };

    let currentMood = null;
    let msgIndex = 0;

    function selectMood(mood, btn) {
      document.querySelectorAll('.mood-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      currentMood = mood;
      msgIndex = 0;
      showMessage();
      launchConfetti();
    }

    function showMessage() {
      const pool = messages[currentMood];
      if (!pool) return;
      const msg = pool[msgIndex % pool.length];
      const area = document.getElementById('message-area');
      area.innerHTML = `
        <div class="msg-card">
            <span class="msg-mood-icon">${msg.icon}</span>
            <div class="msg-title">${msg.title}</div>
            <p class="msg-text">${msg.text}</p>
            <div class="msg-quote">${msg.quote}</div>
            ${pool.length > 1 ? `<button class="msg-next-btn" onclick="nextMessage()">🤘 Otro mensaje</button>` : ''}
        </div>`;
    }

    function nextMessage() {
      msgIndex++;
      showMessage();
    }

    // ==================== AFFIRMATIONS ====================
    const affirmations = [
      "Eres más fuerte que cualquier tarea del mundo",
      "Mereces amor, descanso y mucha fruta",
      "Eres una guerrera con alma de metal",
      "Pequeña como una fresa, poderosa como un tsunami",
      "Tu oscuridad tiene luz propia",
      "Crecer duele, pero tú floreces igual",
      "Eres exactamente quien necesitas ser hoy",
      "Los riffs más épicos nacen de momentos difíciles",
      "Angie, eres absolutamente imparable",
      "Dulce por dentro, dura por fuera — así eres tú"
    ];
    let affirmIdx = 0;

    function newAffirmation() {
      const el = document.getElementById('affirmText');
      el.classList.add('fade');
      setTimeout(() => {
        affirmIdx = (affirmIdx + 1) % affirmations.length;
        el.textContent = affirmations[affirmIdx];
        el.classList.remove('fade');
      }, 350);
      launchConfetti(10);
    }

    // ==================== FRUITS ====================
    const fruits = [{
        emoji: '🍓',
        name: 'Fresa',
        msg: 'Pequeña pero llena de energía y dulzura — exactamente como tú.',
        power: '⚡ Poder: Anti-tristeza'
      },
      {
        emoji: '🍉',
        name: 'Sandía',
        msg: 'Verde por fuera, roja y apasionada por dentro. Todo un contraste hermoso.',
        power: '💧 Poder: Hidratación total'
      },
      {
        emoji: '🍇',
        name: 'Uva',
        msg: 'En grupo son invencibles. Como tú cuando tienes a tus personas.',
        power: '🌿 Poder: Fuerza colectiva'
      },
      {
        emoji: '🥭',
        name: 'Mango',
        msg: 'Tropical, explosiva, irresistible. Así mismo eres.',
        power: '🔥 Poder: Energía pura'
      },
      {
        emoji: '🍊',
        name: 'Naranja',
        msg: 'Ácida al primer mordisco, pero termina siendo increíblemente dulce.',
        power: '☀️ Poder: Vitamina C mental'
      },
      {
        emoji: '🍍',
        name: 'Piña',
        msg: 'Dura por fuera, dulce por dentro. Nadie la aguanta... pero todos la aman.',
        power: '🤘 Poder: Metal frutal'
      },
      {
        emoji: '🍒',
        name: 'Cereza',
        msg: 'Pequeña, roja como el metal, intensa como tus emociones.',
        power: '🖤 Poder: Intensidad pura'
      },
      {
        emoji: '🥝',
        name: 'Kiwi',
        msg: 'Verde, inesperada, sorprendente. Siempre mejor de lo que parece.',
        power: '💚 Poder: Anti-estrés'
      }
    ];
    let fruitIdx = 0;

    function newFruit() {
      fruitIdx = (fruitIdx + 1) % fruits.length;
      const f = fruits[fruitIdx];
      document.getElementById('bigFruit').textContent = f.emoji;
      document.getElementById('fruitName').textContent = f.name;
      document.getElementById('fruitMsg').textContent = f.msg;
      document.getElementById('fruitPower').textContent = f.power;
      document.getElementById('bigFruit').style.animation = 'none';
      setTimeout(() => {
        document.getElementById('bigFruit').style.animation = '';
      }, 10);
    }

    // ==================== PLAYLIST ====================
    const tracks = [{
        icon: '💔',
        name: 'Si tú no vuelves',
        band: 'Miguel Bosé',
        vibe: 'Para cuando extrañas a alguien con todo el alma',
        spotify: 'https://open.spotify.com/intl-es/track/1YFBO31kSEYo1DVkjSj8LG?flow_ctx=c8aa6833-bf6a-43b8-80a7-a0d11268f437%3A1773393004'
      },
      {
        icon: '🌊',
        name: 'Digital Bath',
        band: 'Deftones',
        vibe: 'Para cuando quieres desaparecer un rato del mundo',
        spotify: 'https://open.spotify.com/intl-es/track/2jSJm3Gv6GLxduWLenmjKS'
      },
      {
        icon: '🥀',
        name: 'Nunca voy a olvidarte',
        band: 'Cristian Castro',
        vibe: 'Para cuando el corazón todavía no suelta',
        spotify: 'https://open.spotify.com/intl-es/track/2oMxKe4xctcnzWRJ3mvAia'
      },
      {
        icon: '🖤',
        name: 'Sinmigo',
        band: 'José Madero',
        vibe: 'Para cuando sientes que te perdiste a ti misma',
        spotify: 'https://open.spotify.com/intl-es/track/5iwkMedjhIsxJnuV2XvRJ7'
      },
      {
        icon: '🌿',
        name: 'A favor de la soledad',
        band: 'Gloria Trevi',
        vibe: 'Para cuando prefieres tu propio silencio',
        spotify: 'https://open.spotify.com/intl-es/track/1GLFzTGB0rYohSq2qhiJ7D'
      },
      {
        icon: '🌷',
        name: 'Tulipanes',
        band: 'Enjambre',
        vibe: 'Para cuando algo bonito duele sin razón',
        spotify: 'https://open.spotify.com/intl-es/track/7vArm99yt22uDwhtu9SuvK'
      },
    ];

    let playingTrack = null;

    function buildPlaylist() {
      const list = document.getElementById('trackList');
      list.innerHTML = tracks.map((t, i) => `
        <div class="track" id="track-${i}" onclick="playTrack(${i})">
            <span class="track-icon">${t.icon}</span>
            <div class="track-info">
                <div class="track-name">${t.name}</div>
                <div class="track-band">${t.band}</div>
                <div style="font-size:0.75rem;color:#666;margin-top:2px">${t.vibe}</div>
            </div>
            <div class="track-bars">
                <div class="bar" style="--spd:${0.4+Math.random()*0.4}s; animation-delay:${Math.random()*0.3}s"></div>
                <div class="bar" style="--spd:${0.4+Math.random()*0.4}s; animation-delay:${Math.random()*0.3}s"></div>
                <div class="bar" style="--spd:${0.4+Math.random()*0.4}s; animation-delay:${Math.random()*0.3}s"></div>
                <div class="bar" style="--spd:${0.4+Math.random()*0.4}s; animation-delay:${Math.random()*0.3}s"></div>
            </div>
        </div>`).join('');
    }

    function playTrack(i) {
      document.querySelectorAll('.track').forEach(t => t.classList.remove('playing'));
      if (playingTrack === i) {
        playingTrack = null;
        return;
      }
      playingTrack = i;
      document.getElementById(`track-${i}`).classList.add('playing');
      window.open(tracks[i].spotify, '_blank'); // 👈 esta es la línea nueva
    }

    // ==================== ACTIVITIES ====================
    function activityClick(card, msg) {
      const existing = document.getElementById('activity-toast');
      if (existing) existing.remove();
      const toast = document.createElement('div');
      toast.id = 'activity-toast';
      toast.style.cssText = `
        position:fixed;bottom:2rem;left:50%;transform:translateX(-50%);
        background:#161616;border:1px solid #ff2d78;color:#fff;
        padding:1rem 1.5rem;border-radius:14px;z-index:9999;
        font-size:0.9rem;max-width:320px;text-align:center;
        box-shadow:0 0 30px #ff2d7840;animation:cardReveal 0.4s ease;
        line-height:1.5;`;
      toast.textContent = msg;
      document.body.appendChild(toast);
      setTimeout(() => toast.remove(), 4000);
      card.style.transform = 'scale(0.95)';
      setTimeout(() => card.style.transform = '', 150);
    }

    // ==================== GAME ====================
    let gameActive = false;
    let score = 0;
    let gameTimer;
    let spawnTimer;

    const stressItems = ['📝', '📚', '😤', '📊', '🧮', '😫', '📋', '⏰', '😓', '🤯'];

    function startGame() {
      if (gameActive) return;
      gameActive = true;
      score = 0;
      document.getElementById('scoreNum').textContent = 0;
      document.getElementById('gameBtn').disabled = true;
      document.getElementById('gameBtn').textContent = '¡Aplastalos!';
      document.getElementById('target-area').innerHTML = '';

      const fill = document.getElementById('timer-fill');
      fill.style.transition = 'none';
      fill.style.width = '100%';
      setTimeout(() => {
        fill.style.transition = 'width 15s linear';
        fill.style.width = '0%';
      }, 50);

      spawnTimer = setInterval(spawnBall, 800);
      gameTimer = setTimeout(endGame, 15000);
    }

    function spawnBall() {
      const area = document.getElementById('target-area');
      const rect = area.getBoundingClientRect();
      const ball = document.createElement('div');
      ball.className = 'stress-ball';
      ball.textContent = stressItems[Math.floor(Math.random() * stressItems.length)];
      ball.style.left = Math.random() * (area.clientWidth - 50) + 'px';
      ball.style.top = Math.random() * (area.clientHeight - 50) + 'px';
      ball.style.setProperty('--float-dur', (2 + Math.random() * 2) + 's');
      ball.onclick = function(e) {
        if (!gameActive) return;
        score++;
        document.getElementById('scoreNum').textContent = score;
        const pop = document.createElement('div');
        pop.className = 'pop-effect';
        pop.textContent = '💥';
        pop.style.left = ball.style.left;
        pop.style.top = ball.style.top;
        area.appendChild(pop);
        setTimeout(() => pop.remove(), 500);
        ball.remove();
      };
      area.appendChild(ball);
      setTimeout(() => {
        if (ball.parentNode) ball.remove();
      }, 4000);
    }

    function endGame() {
      gameActive = false;
      clearInterval(spawnTimer);
      clearTimeout(gameTimer);
      document.getElementById('target-area').innerHTML = '';
      const btn = document.getElementById('gameBtn');
      btn.disabled = false;

      let msg;
      if (score >= 15) msg = ` ¡BRUTAL! ${score} pts — ¡Aplastaste TODO el estrés!`;
      else if (score >= 8) msg = `¡Bien hecho! ${score} pts — ¡Eso es liberarse!`;
      else msg = `💀 ${score} pts — Igual, eso requería valentía 🌸`;

      btn.textContent = 'Jugar de nuevo';
      document.getElementById('score-display').innerHTML = `Score: <span id="scoreNum">${score}</span> &nbsp;—&nbsp; <span style="color:var(--pink-light)">${msg}</span>`;
      if (score >= 8) launchConfetti(20);
    }

    // ==================== CONFETTI ====================
    function launchConfetti(count = 15) {
      const colors = ['#ff2d78', '#39ff14', '#fff', '#ff6ea8', '#00ff88'];
      for (let i = 0; i < count; i++) {
        setTimeout(() => {
          const el = document.createElement('div');
          el.className = 'confetti-piece';
          el.style.cssText = `
                left:${Math.random()*100}vw;
                top:0;
                background:${colors[Math.floor(Math.random()*colors.length)]};
                border-radius:${Math.random()>0.5?'50%':'2px'};
                --fall-dur:${1.5+Math.random()*1.5}s;
                transform:rotate(${Math.random()*360}deg);`;
          document.body.appendChild(el);
          setTimeout(() => el.remove(), 3000);
        }, i * 80);
      }
    }

    // ==================== BG PARTICLES ====================
    function initBg() {
      const canvas = document.getElementById('bgCanvas');
      const pinkDots = 20,
        greenDots = 15;
      for (let i = 0; i < pinkDots; i++) {
        const s = document.createElement('div');
        s.className = 'star';
        const size = 1 + Math.random() * 3;
        s.style.cssText = `
            width:${size}px;height:${size}px;
            background:#ff2d78;
            left:${Math.random()*100}%;top:${Math.random()*100}%;
            --dur:${2+Math.random()*4}s;
            animation-delay:${Math.random()*4}s;`;
        canvas.appendChild(s);
      }
      for (let i = 0; i < greenDots; i++) {
        const s = document.createElement('div');
        s.className = 'star';
        const size = 1 + Math.random() * 2;
        s.style.cssText = `
            width:${size}px;height:${size}px;
            background:#39ff14;
            left:${Math.random()*100}%;top:${Math.random()*100}%;
            --dur:${2+Math.random()*4}s;
            animation-delay:${Math.random()*4}s;`;
        canvas.appendChild(s);
      }
      const fruitEmojis = ['🍓', '🍉', '🍇', '🥭', '🍒', '🍊', '🍍', '🥝'];
      for (let i = 0; i < 10; i++) {
        const f = document.createElement('div');
        f.className = 'fruit';
        f.textContent = fruitEmojis[i % fruitEmojis.length];
        f.style.cssText = `
            left:${Math.random()*100}%;
            --size:${1+Math.random()*1.5}rem;
            --dur:${10+Math.random()*15}s;
            animation-delay:${Math.random()*15}s;`;
        canvas.appendChild(f);
      }
    }

    // ==================== INIT ====================
    buildPlaylist();
    initBg();
  </script>
</body>

</html>