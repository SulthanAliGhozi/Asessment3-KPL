<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>HACKED BY RED TEAM 2</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap');

  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    background: #000;
    color: #0f0;
    font-family: 'Share Tech Mono', monospace;
    overflow: hidden;
    height: 100vh;
    width: 100vw;
    user-select: none;
  }

  canvas#matrix {
    position: fixed;
    top: 0; left: 0;
    z-index: 1;
  }

  .overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: 2;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: radial-gradient(ellipse at center, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.9) 100%);
    pointer-events: none;
  }

  /* Glitch overlay */
  .glitch-bg {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: 3;
    pointer-events: none;
    background: repeating-linear-gradient(
      0deg,
      transparent,
      transparent 2px,
      rgba(0,255,0,0.015) 2px,
      rgba(0,255,0,0.015) 4px
    );
    animation: scanlines 0.1s linear infinite;
  }

  @keyframes scanlines {
    0% { transform: translateY(0); }
    100% { transform: translateY(4px); }
  }

  .container {
    position: relative;
    z-index: 4;
    text-align: center;
    padding: 20px;
    max-width: 900px;
  }

  /* Skull ASCII art */
  .skull {
    font-size: 8px;
    line-height: 1.1;
    color: #0f0;
    white-space: pre;
    text-shadow: 0 0 10px #0f0, 0 0 20px #0f0;
    margin-bottom: 20px;
    animation: flicker 3s infinite;
  }

  @keyframes flicker {
    0%, 19%, 21%, 23%, 25%, 54%, 56%, 100% { opacity: 1; }
    20%, 24%, 55% { opacity: 0.6; }
  }

  .main-title {
    font-size: clamp(28px, 5vw, 52px);
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 8px;
    text-shadow: 0 0 10px #f00, 0 0 30px #f00, 0 0 60px #f00;
    color: #f00;
    animation: glitch 2s infinite;
  }

  .main-title::before,
  .main-title::after {
    content: attr(data-text);
    position: absolute;
    top: 0; left: 0;
    width: 100%;
  }

  .main-title::before {
    left: 2px;
    text-shadow: -2px 0 #0ff;
    clip: rect(24px, 550px, 90px, 0);
    animation: glitch-before 3s infinite linear alternate-reverse;
  }

  .main-title::after {
    left: -2px;
    text-shadow: -2px 0 #f0f;
    clip: rect(85px, 550px, 140px, 0);
    animation: glitch-after 2s infinite linear alternate-reverse;
  }

  @keyframes glitch {
    0%, 90%, 100% { transform: translate(0); }
    92% { transform: translate(-3px, 2px); }
    94% { transform: translate(3px, -2px); }
    96% { transform: translate(-2px, -1px); }
    98% { transform: translate(2px, 1px); }
  }

  @keyframes glitch-before {
    0% { clip: rect(10px, 9999px, 50px, 0); }
    20% { clip: rect(60px, 9999px, 100px, 0); }
    40% { clip: rect(30px, 9999px, 70px, 0); }
    60% { clip: rect(80px, 9999px, 120px, 0); }
    80% { clip: rect(0px, 9999px, 40px, 0); }
    100% { clip: rect(50px, 9999px, 90px, 0); }
  }

  @keyframes glitch-after {
    0% { clip: rect(80px, 9999px, 120px, 0); }
    20% { clip: rect(0px, 9999px, 40px, 0); }
    40% { clip: rect(50px, 9999px, 90px, 0); }
    60% { clip: rect(10px, 9999px, 50px, 0); }
    80% { clip: rect(60px, 9999px, 100px, 0); }
    100% { clip: rect(30px, 9999px, 70px, 0); }
  }

  .subtitle {
    font-size: clamp(14px, 2.5vw, 22px);
    color: #0f0;
    text-shadow: 0 0 10px #0f0;
    margin: 8px 0 20px;
    letter-spacing: 5px;
    opacity: 0;
    animation: fadeIn 1s ease 0.5s forwards;
  }

  @keyframes fadeIn {
    to { opacity: 1; }
  }

  .divider {
    width: 80%;
    height: 2px;
    background: linear-gradient(90deg, transparent, #f00, #f00, transparent);
    margin: 20px auto;
    box-shadow: 0 0 10px #f00, 0 0 20px #f00;
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0%, 100% { opacity: 0.3; box-shadow: 0 0 5px #f00; }
    50% { opacity: 1; box-shadow: 0 0 30px #f00, 0 0 60px #f00; }
  }

  .team-box {
    background: rgba(0,0,0,0.7);
    border: 1px solid #0f0;
    border-radius: 4px;
    padding: 20px 30px;
    margin-top: 16px;
    box-shadow: 0 0 20px rgba(0,255,0,0.2), inset 0 0 20px rgba(0,255,0,0.05);
    animation: borderGlow 3s infinite;
  }

  @keyframes borderGlow {
    0%, 100% { border-color: #0f0; box-shadow: 0 0 20px rgba(0,255,0,0.2); }
    50% { border-color: #f00; box-shadow: 0 0 30px rgba(255,0,0,0.3); }
  }

  .team-list {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px 20px;
    font-size: 14px;
    color: #c0c0c0;
    margin-top: 10px;
    text-shadow: 0 0 5px #0f0;
  }

  .team-list .lead {
    color: #f00;
    text-shadow: 0 0 10px #f00;
    font-weight: bold;
  }

  .vuln-tag {
    display: inline-block;
    margin-top: 16px;
    padding: 6px 16px;
    border: 1px solid #f00;
    color: #f00;
    font-size: 12px;
    letter-spacing: 2px;
    text-shadow: 0 0 10px #f00;
    animation: flicker 2s infinite;
  }

  .cursor {
    display: inline-block;
    width: 12px;
    height: 22px;
    background: #0f0;
    animation: blink 1s step-end infinite;
    vertical-align: middle;
    margin-left: 4px;
  }

  @keyframes blink {
    50% { opacity: 0; }
  }

  .typing-text {
    color: #0f0;
    font-size: 14px;
    margin-top: 8px;
    min-height: 20px;
    letter-spacing: 2px;
  }

  @media (max-width: 600px) {
    .team-list { grid-template-columns: repeat(2, 1fr); font-size: 11px; }
    .skull { font-size: 5px; }
  }
</style>
</head>
<body>

<canvas id="matrix"></canvas>
<div class="glitch-bg"></div>

<div class="overlay">
  <div class="container">

    <!-- Anon Skull ASCII -->
    <div class="skull">
       ...............
    .;okKXNX0Oxo:,'...
   .,xXXKxlccd0XX0o,...
   .cXNk:,'..,:lOXNk,..
   .oXXc'cxxdoc,.:OO;..
   .lNNd,c0XNNXXk;lXO..
   .:KXO:;cdOKXNX0OKXc.
   ..;OXOo:;;cox0XX0o'.
   ...'coxkOOOOkxdl;'..
   .......,;;;;'.......
    </div>

    <div class="main-title" data-text="HACKED BY RED TEAM 2">
      ⚡ HACKED BY RED TEAM 2 ⚡
    </div>

    <div class="subtitle">
      KPL ASESMEN 3 &mdash; KELOMPOK TIM 2
    </div>

    <div class="divider"></div>

    <div class="typing-text" id="typing"></div>

    <div class="team-box">
      <div style="color:#0f0;font-size:12px;letter-spacing:3px;margin-bottom:6px;">
        ▸ RED TEAM 2 SQUAD ◂
      </div>
      <div class="team-list">
        <span class="lead">⚔ Ali</span>
        <span>Adit</span>
        <span>Kelvin</span>
        <span>Arsa</span>
        <span>Andi</span>
        <span>Lutfi</span>
      </div>
    </div>

    <div class="vuln-tag">
      CWE-434 :: UNRESTRICTED FILE UPLOAD → WEB SHELL → DEFACEMENT
    </div>

    <div style="margin-top:24px;font-size:10px;color:#555;letter-spacing:2px;">
      [ SYSTEM COMPROMISED :: <?= date('Y-m-d H:i:s') ?> ]
    </div>

  </div>
</div>

<script>
// ============================================================
// MATRIX RAIN EFFECT
// ============================================================
const canvas = document.getElementById('matrix');
const ctx = canvas.getContext('2d');

function resizeCanvas() {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener('resize', resizeCanvas);

const chars = 'アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン0123456789ABCDEF<>/{}[]!@#$%^&*()';
const fontSize = 14;
const columns = Math.floor(canvas.width / fontSize);
const drops = new Array(columns).fill(0);

function drawMatrix() {
  ctx.fillStyle = 'rgba(0, 0, 0, 0.05)';
  ctx.fillRect(0, 0, canvas.width, canvas.height);

  ctx.fillStyle = '#0f0';
  ctx.font = fontSize + 'px "Share Tech Mono", monospace';

  for (let i = 0; i < drops.length; i++) {
    const char = chars[Math.floor(Math.random() * chars.length)];
    const x = i * fontSize;
    const y = drops[i] * fontSize;

    // Highlight lead character
    if (Math.random() > 0.975) {
      ctx.fillStyle = '#fff';
    } else if (Math.random() > 0.95) {
      ctx.fillStyle = '#0f0';
    } else {
      ctx.fillStyle = 'rgba(0, 255, 0, 0.6)';
    }

    ctx.fillText(char, x, y);

    if (y > canvas.height && Math.random() > 0.975) {
      drops[i] = 0;
    }
    drops[i]++;
  }
}

setInterval(drawMatrix, 40);

// Typing animation
const messages = [
  '> Establishing connection...',
  '> SQL Injection bypass on /login.php...',
  '> Payload: admin\' --',
  '> Authentication bypassed!',
  '> Uploading web shell via /upload.php...',
  '> Content-Type spoofed: image/jpeg',
  '> Web shell deployed at /uploads/webshell.php',
  '> Executing: overwrite index.php',
  '> DEFACEMENT SUCCESSFUL!',
  '> We are Red Team 2. We are legion.',
];
let msgIndex = 0;
let charIndex = 0;
const typingEl = document.getElementById('typing');
const cursorSpan = '<span class="cursor"></span>';

function typeMessage() {
  if (msgIndex >= messages.length) {
    typingEl.innerHTML = messages[messages.length - 1] + cursorSpan;
    setTimeout(() => {
      msgIndex = 0;
      charIndex = 0;
      typingEl.innerHTML = '';
      typeMessage();
    }, 5000);
    return;
  }

  const msg = messages[msgIndex];
  if (charIndex < msg.length) {
    typingEl.innerHTML = msg.substring(0, charIndex + 1) + cursorSpan;
    charIndex++;
    setTimeout(typeMessage, 40 + Math.random() * 40);
  } else {
    typingEl.innerHTML = msg + cursorSpan;
    charIndex = 0;
    msgIndex++;
    setTimeout(typeMessage, 800);
  }
}

setTimeout(typeMessage, 1500);
</script>

</body>
</html>
