<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error   = '';
$success = '';
$mode    = 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $mode     = 'register';
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Semua field wajib diisi!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute(); $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Username atau email sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $ins  = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $ins->bind_param('sss', $username, $email, $hash);
            if ($ins->execute()) { $success = 'Pendaftaran berhasil! Silakan login.'; $mode = 'login'; }
            else { $error = 'Gagal mendaftar, coba lagi.'; }
        }
        $stmt->close();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi!';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->bind_result($id, $uname, $hash);
        if ($stmt->fetch() && password_verify($password, $hash)) {
            $_SESSION['user_id']  = $id;
            $_SESSION['username'] = $uname;
            header('Location: dashboard.php'); exit;
        } else { $error = 'Username atau password salah!'; }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Inside Your Lungs — Portal</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,700;0,900;1,400;1,700&family=Outfit:wght@200;300;400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
:root {
  --c0: #010a07;
  --c1: #021208;
  --c2: #03200f;
  --jade: #005C4B;
  --jade2: #007A62;
  --jade3: #00A884;
  --mint: #6ECAB8;
  --mint2: #A8E6D9;
  --gold: #C9A96E;
  --gold2: #E8CC8A;
  --cream: #F5F1EB;
  --mist: rgba(110,202,184,0.12);
  --border: rgba(110,202,184,0.12);
  --border2: rgba(110,202,184,0.25);
  --panel: rgba(2,16,10,0.88);
  --shadow: 0 40px 120px rgba(0,0,0,0.7);
}

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{height:100%;scroll-behavior:smooth;}
body{
  min-height:100vh;
  font-family:'Outfit',sans-serif;
  background:var(--c0);
  color:#fff;
  overflow-x:hidden;
  display:flex;
}

/* ── CURSOR ── */
*{cursor:none!important;}
#cc{width:8px;height:8px;background:var(--mint);border-radius:50%;
  position:fixed;pointer-events:none;z-index:9999;
  transform:translate(-50%,-50%);transition:transform .15s,background .3s;
  mix-blend-mode:difference;}
#cr{width:36px;height:36px;border:1.5px solid rgba(110,202,184,0.5);border-radius:50%;
  position:fixed;pointer-events:none;z-index:9998;
  transform:translate(-50%,-50%);
  transition:width .4s,height .4s,border-color .4s,opacity .3s;}
body:has(a:hover) #cc,body:has(button:hover) #cc{transform:translate(-50%,-50%) scale(2.5);background:var(--gold);}
body:has(a:hover) #cr,body:has(button:hover) #cr{width:56px;height:56px;border-color:rgba(201,169,110,0.4);}
body:has(input:focus) #cr{opacity:0;}
@media(max-width:768px){#cc,#cr{display:none;}*{cursor:auto!important;}}

/* ══ PAGE LAYOUT ══ */
.page{display:flex;min-height:100vh;width:100%;position:relative;}

/* ══════ LEFT CINEMATIC PANEL ══════ */
.lp{
  flex:1;position:relative;overflow:hidden;
  display:none;
}
@media(min-width:860px){.lp{display:block;}}

/* Deep space background */
.lp-bg{
  position:absolute;inset:0;
  background:
    radial-gradient(ellipse 120% 80% at -10% 110%, rgba(0,100,70,0.75) 0%,transparent 50%),
    radial-gradient(ellipse 80% 90% at 110% -10%, rgba(0,60,40,0.5) 0%,transparent 55%),
    radial-gradient(ellipse 60% 50% at 50% 50%, rgba(0,30,20,0.4) 0%,transparent 70%),
    #010a07;
  animation:bgBreath 16s ease-in-out infinite alternate;
}
@keyframes bgBreath{
  from{filter:brightness(1) saturate(1);}
  to{filter:brightness(1.08) saturate(1.12);}
}

/* Canvas */
#pc{position:absolute;inset:0;z-index:1;}

/* Fine dot grid */
.lp-dots{
  position:absolute;inset:0;z-index:2;
  background-image:radial-gradient(circle,rgba(110,202,184,0.18) 1px,transparent 1px);
  background-size:38px 38px;
  mask-image:radial-gradient(ellipse 80% 80% at 40% 50%,black 20%,transparent 75%);
  -webkit-mask-image:radial-gradient(ellipse 80% 80% at 40% 50%,black 20%,transparent 75%);
}

/* Noise */
.lp-noise{
  position:absolute;inset:0;z-index:3;pointer-events:none;opacity:0.03;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
}

/* Floating orbs */
.orb{position:absolute;border-radius:50%;filter:blur(100px);animation:drift var(--t,20s) ease-in-out infinite alternate;}
.o1{width:600px;height:600px;background:radial-gradient(circle,rgba(0,120,80,0.22),transparent 70%);top:-150px;left:-150px;--t:22s;}
.o2{width:400px;height:400px;background:radial-gradient(circle,rgba(0,168,132,0.12),transparent 70%);bottom:-100px;right:-80px;--t:18s;}
.o3{width:250px;height:250px;background:radial-gradient(circle,rgba(201,169,110,0.08),transparent 70%);top:40%;left:55%;--t:27s;}
@keyframes drift{from{transform:translate(0,0) scale(1);}to{transform:translate(25px,-35px) scale(1.08);}}

/* Decorative large ring */
.lp-ring{
  position:absolute;z-index:3;
  border-radius:50%;
  border:1px solid rgba(110,202,184,0.06);
  animation:ringPulse 8s ease-in-out infinite;
}
.lp-ring.r1{width:700px;height:700px;top:50%;left:30%;transform:translate(-50%,-50%);}
.lp-ring.r2{width:500px;height:500px;top:50%;left:30%;transform:translate(-50%,-50%);border-color:rgba(110,202,184,0.04);animation-delay:-3s;}
@keyframes ringPulse{0%,100%{opacity:0.5;}50%{opacity:1;}}

/* Diagonal slash accent */
.lp-slash{
  position:absolute;z-index:3;
  bottom:0;right:0;
  width:1px;height:65%;
  background:linear-gradient(to bottom,transparent,rgba(110,202,184,0.2) 40%,rgba(110,202,184,0.4) 70%,transparent);
  transform-origin:bottom;
  transform:rotate(-15deg) translateX(-80px);
}

/* Content */
.lp-c{
  position:absolute;inset:0;z-index:4;
  display:flex;flex-direction:column;
  padding:52px 56px;
}

.lp-brand{display:flex;align-items:center;gap:14px;text-decoration:none;}
.lp-icon{
  width:44px;height:44px;border-radius:14px;
  background:linear-gradient(135deg,var(--jade3),var(--jade));
  display:flex;align-items:center;justify-content: center;font-size:22px;
  box-shadow:0 8px 28px rgba(0,168,132,0.4);
  animation:iconGlow 3s ease-in-out infinite alternate;
}
@keyframes iconGlow{from{box-shadow:0 8px 28px rgba(0,168,132,0.4);}to{box-shadow:0 8px 40px rgba(0,168,132,0.7);}}
.lp-bname{
  font-family:'Playfair Display',serif;
  font-size:20px;font-weight:500;color:white;letter-spacing:-0.01em;
}
.lp-bname em{font-style:italic;color:var(--mint);}

/* Mid hero */
.lp-mid{flex:1;display:flex;flex-direction:column;justify-content:center;padding:20px 0;}

.lp-tag{
  display:inline-flex;align-items:center;gap:10px;
  font-size:9px;font-weight:600;letter-spacing:0.22em;text-transform:uppercase;
  color:var(--mint);margin-bottom:30px;
}
.lp-tag::before{content:'';width:32px;height:1px;background:linear-gradient(to right,var(--mint),transparent);}

.lp-h{
  font-family:'Playfair Display',serif;
  font-size:clamp(46px,4.8vw,76px);
  font-weight:700;line-height:0.95;
  letter-spacing:-0.035em;
  color:white;
  margin-bottom:28px;
}
.lp-h .stroke{
  display:block;
  font-style:italic;font-weight:400;
  color:transparent;
  -webkit-text-stroke:1.2px rgba(110,202,184,0.7);
  text-shadow:0 0 60px rgba(110,202,184,0.15);
}
.lp-h .fill{display:block;}

.lp-sub{
  font-size:14px;font-weight:300;line-height:1.9;
  color:rgba(255,255,255,0.38);max-width:370px;
  margin-bottom:44px;
}

/* Stat row */
.lp-stats{display:flex;gap:0;}
.lp-stat{
  padding:20px 28px 20px 0;margin-right:28px;
  border-right:1px solid rgba(110,202,184,0.1);
}
.lp-stat:last-child{border-right:none;}
.lp-sn{
  font-family:'Playfair Display',serif;
  font-size:34px;font-weight:700;color:var(--mint);
  display:block;line-height:1;
  text-shadow:0 0 30px rgba(110,202,184,0.3);
}
.lp-sl{
  font-size:9px;font-weight:500;letter-spacing:0.1em;text-transform:uppercase;
  color:rgba(255,255,255,0.25);display:block;margin-top:6px;
}

/* Bottom tags */
.lp-bot{display:flex;flex-wrap:wrap;gap:8px;}
.lp-chip{
  padding:9px 18px;border-radius:999px;
  background:rgba(110,202,184,0.05);
  border:1px solid rgba(110,202,184,0.15);
  font-size:11px;font-weight:400;color:rgba(255,255,255,0.4);
  display:flex;align-items:center;gap:8px;
  transition:all .35s;
}
.lp-chip:hover{background:rgba(110,202,184,0.1);border-color:rgba(110,202,184,0.3);color:rgba(255,255,255,0.8);}
.chip-dot{width:4px;height:4px;border-radius:50%;background:var(--mint);opacity:0.7;}

/* Vertical label */
.lp-ver{
  position:absolute;right:0;top:50%;
  transform:translateY(-50%) rotate(90deg);
  transform-origin:center;
  font-family:'Space Mono',monospace;
  font-size:8px;letter-spacing:0.2em;text-transform:uppercase;
  color:rgba(110,202,184,0.15);white-space:nowrap;z-index:5;
  padding-right:40px;
}

/* Corner mark */
.corner{position:absolute;bottom:52px;right:52px;z-index:5;}
.corner::before,.corner::after{
  content:'';position:absolute;background:rgba(110,202,184,0.25);
}
.corner::before{width:28px;height:1px;bottom:0;right:0;}
.corner::after{width:1px;height:28px;bottom:0;right:0;}

/* ══════ RIGHT FORM PANEL ══════ */
.rp{
  width:100%;max-width:500px;min-height:100vh;
  position:relative;overflow:hidden;
  background:var(--panel);
  backdrop-filter:blur(48px) saturate(1.8);
  -webkit-backdrop-filter:blur(48px) saturate(1.8);
  border-left:1px solid var(--border);
  display:flex;flex-direction:column;justify-content:center;
  padding:64px 52px;
}
@media(max-width:859px){.rp{max-width:100%;border-left:none;padding:48px 32px;}}

/* Ambient light top-left */
.rp::before{
  content:'';position:absolute;
  top:-250px;left:-200px;
  width:550px;height:550px;
  background:radial-gradient(circle,rgba(0,120,80,0.07) 0%,transparent 65%);
  pointer-events:none;
}
/* Ambient bottom-right */
.rp::after{
  content:'';position:absolute;
  bottom:-200px;right:-200px;
  width:450px;height:450px;
  background:radial-gradient(circle,rgba(110,202,184,0.04) 0%,transparent 65%);
  pointer-events:none;
}

/* Subtle inner border glow */
.rp-glow{
  position:absolute;inset:0;pointer-events:none;z-index:0;
  background:linear-gradient(135deg,rgba(110,202,184,0.03) 0%,transparent 50%);
}

/* Mobile brand */
.mob-brand{
  display:none;align-items:center;gap:12px;margin-bottom:48px;
  position:relative;z-index:1;
}
@media(max-width:859px){.mob-brand{display:flex;}}
.mob-icon{
  width:40px;height:40px;border-radius:12px;
  background:linear-gradient(135deg,var(--jade3),var(--jade));
  display:flex;align-items:center;justify-content:center;font-size:20px;
  box-shadow:0 6px 20px rgba(0,168,132,0.4);
}
.mob-name{
  font-family:'Playfair Display',serif;
  font-size:18px;font-weight:500;color:white;
}
.mob-name em{font-style:italic;color:var(--mint);}

/* Form header */
.fh{margin-bottom:40px;position:relative;z-index:1;}
.fh-line{
  display:flex;align-items:center;gap:12px;
  font-size:9px;font-weight:600;letter-spacing:0.22em;text-transform:uppercase;
  color:var(--mint);margin-bottom:12px;
}
.fh-line::before{content:'';width:24px;height:1px;background:linear-gradient(to right,var(--mint),transparent);}
.fh-num{
  font-family:'Space Mono',monospace;
  font-size:9px;color:rgba(110,202,184,0.35);
  margin-left:auto;
}
.fh-title{
  font-family:'Playfair Display',serif;
  font-size:44px;font-weight:700;
  line-height:1;letter-spacing:-0.03em;color:white;
}
.fh-title em{font-style:italic;color:var(--mint);}
.fh-sub{
  font-size:13px;font-weight:300;
  color:rgba(255,255,255,0.32);margin-top:8px;line-height:1.6;
}

/* ── TAB SWITCHER — luxury edition ── */
.tabs{
  display:flex;gap:0;margin-bottom:38px;
  border-bottom:1px solid rgba(110,202,184,0.1);
  position:relative;z-index:1;
}
.tab-btn{
  flex:1;padding:14px 10px;
  background:none;border:none;
  font-family:'Outfit',sans-serif;
  font-size:13px;font-weight:500;
  color:rgba(255,255,255,0.3);
  transition:color .3s;
  letter-spacing:0.02em;
  position:relative;
}
.tab-btn.act{color:white;}
.tab-ink{
  position:absolute;bottom:-1px;left:0;height:2px;
  background:linear-gradient(to right,var(--mint),var(--jade3));
  border-radius:2px 2px 0 0;
  transition:left .4s cubic-bezier(.77,0,.18,1),width .4s cubic-bezier(.77,0,.18,1);
  box-shadow:0 0 12px rgba(110,202,184,0.5);
}

/* ── NOTIFICATIONS ── */
.notif{
  display:flex;align-items:flex-start;gap:12px;
  padding:16px 20px;border-radius:16px;margin-bottom:28px;
  font-size:13px;line-height:1.55;
  position:relative;z-index:1;
  animation:notifSlide .4s cubic-bezier(.34,1.2,.64,1) both;
}
@keyframes notifSlide{from{opacity:0;transform:translateY(-10px);}to{opacity:1;transform:translateY(0);}}
.notif.err{background:rgba(239,83,80,0.07);border:1px solid rgba(239,83,80,0.2);color:#ff7b78;}
.notif.ok{background:rgba(102,187,106,0.07);border:1px solid rgba(102,187,106,0.2);color:#80e083;}
.notif .material-symbols-outlined{
  font-size:16px;flex-shrink:0;margin-top:1px;
  font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;
}

/* ── FORM VIEWPORT ── */
.fvp{position:relative;overflow:hidden;transition:height .45s cubic-bezier(.77,0,.18,1);z-index:1;}
.fsl{
  position:absolute;top:0;left:0;right:0;
  transition:transform .45s cubic-bezier(.77,0,.18,1),opacity .38s ease;
  will-change:transform,opacity;
}
.fsl.gl{transform:translateX(-112%);opacity:0;pointer-events:none;}
.fsl.gr{transform:translateX(112%);opacity:0;pointer-events:none;}
.fsl.ok{transform:translateX(0);opacity:1;pointer-events:auto;}

/* ── FIELD ── */
.fg{margin-bottom:20px;}
.flb{
  display:block;font-size:9px;font-weight:600;
  letter-spacing:0.2em;text-transform:uppercase;
  color:rgba(110,202,184,0.5);margin-bottom:10px;
  transition:color .25s;
}
.fg:focus-within .flb{color:var(--mint);}
.fw{position:relative;}

.fi{
  width:100%;
  padding:16px 18px 16px 52px;
  background:rgba(255,255,255,0.03);
  border:1px solid rgba(255,255,255,0.07);
  border-radius:16px;
  font-family:'Outfit',sans-serif;
  font-size:14px;font-weight:300;color:white;
  transition:all .28s;outline:none;
  -webkit-appearance:none;
}
.fi::placeholder{color:rgba(255,255,255,0.16);}
.fi:hover{background:rgba(255,255,255,0.05);border-color:rgba(110,202,184,0.18);}
.fi:focus{
  background:rgba(110,202,184,0.04);
  border-color:rgba(110,202,184,0.4);
  box-shadow:0 0 0 4px rgba(110,202,184,0.06),inset 0 1px 0 rgba(110,202,184,0.06);
}
.fi.pt{padding-right:52px;}

/* Icon inside */
.fic{
  position:absolute;left:18px;top:50%;transform:translateY(-50%);
  color:rgba(255,255,255,0.18);font-size:18px;
  pointer-events:none;transition:color .25s;
  font-variation-settings:'FILL' 0,'wght' 300,'GRAD' 0,'opsz' 24;
}
.fg:focus-within .fic{color:var(--mint);}

/* Toggle password */
.ptog{
  position:absolute;right:16px;top:50%;transform:translateY(-50%);
  background:none;border:none;color:rgba(255,255,255,0.18);
  transition:color .25s;padding:4px;
  font-variation-settings:'FILL' 0,'wght' 300,'GRAD' 0,'opsz' 24;
}
.ptog:hover{color:var(--mint);}
.ptog .material-symbols-outlined{font-size:17px;display:block;}

/* ── SUBMIT BUTTON ── */
.btn-go{
  width:100%;margin-top:10px;
  padding:19px 28px;border:none;
  border-radius:16px;
  background:linear-gradient(135deg,var(--jade) 0%,var(--jade2) 50%,var(--jade3) 100%);
  color:white;
  font-family:'Outfit',sans-serif;
  font-size:14px;font-weight:600;letter-spacing:0.06em;text-transform:uppercase;
  display:flex;align-items:center;justify-content:center;gap:10px;
  position:relative;overflow:hidden;
  transition:all .4s cubic-bezier(.25,.8,.25,1);
  box-shadow:0 12px 40px rgba(0,90,60,0.5),0 4px 12px rgba(0,0,0,0.3),inset 0 1px 0 rgba(255,255,255,0.12);
}
.btn-go::before{
  content:'';position:absolute;inset:0;
  background:linear-gradient(105deg,transparent 30%,rgba(255,255,255,0.15) 50%,transparent 70%);
  transform:translateX(-130%);transition:transform .8s ease;
}
.btn-go:hover::before{transform:translateX(130%);}
.btn-go:hover{
  transform:translateY(-3px);
  box-shadow:0 20px 60px rgba(0,120,80,0.6),0 6px 20px rgba(0,0,0,0.3),inset 0 1px 0 rgba(255,255,255,0.15);
}
.btn-go:active{transform:translateY(-1px) scale(0.99);}
.btn-go .material-symbols-outlined{
  font-size:18px;
  font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24;
}

/* ── FOOTER ── */
.fp{
  margin-top:36px;text-align:center;
  position:relative;z-index:1;
}
.fp p{font-size:10.5px;color:rgba(255,255,255,0.18);line-height:1.8;}
.fp a{color:rgba(110,202,184,0.4);text-decoration:none;transition:color .2s;}
.fp a:hover{color:var(--mint);}

/* Large watermark */
.wm{
  position:absolute;bottom:24px;right:36px;z-index:0;
  font-family:'Playfair Display',serif;
  font-size:160px;font-weight:900;
  color:rgba(110,202,184,0.022);
  pointer-events:none;user-select:none;
  letter-spacing:-0.08em;line-height:1;
}

/* ── ANIMATIONS ── */
@keyframes fadeUp{from{opacity:0;transform:translateY(26px);}to{opacity:1;transform:translateY(0);}}
.a1{animation:fadeUp .75s ease both;}
.a2{animation:fadeUp .75s .12s ease both;}
.a3{animation:fadeUp .75s .22s ease both;}
.a4{animation:fadeUp .75s .32s ease both;}
.a5{animation:fadeUp .75s .42s ease both;}
.a6{animation:fadeUp .75s .52s ease both;}

/* Left panel stagger */
.lp-brand{animation:fadeUp .7s ease both;}
.lp-tag{animation:fadeUp .7s .15s ease both;}
.lp-h{animation:fadeUp .7s .24s ease both;}
.lp-sub{animation:fadeUp .7s .33s ease both;}
.lp-stats{animation:fadeUp .7s .42s ease both;}
.lp-bot{animation:fadeUp .7s .52s ease both;}

/* scrollbar */
::-webkit-scrollbar{width:4px;}
::-webkit-scrollbar-track{background:var(--c0);}
::-webkit-scrollbar-thumb{background:rgba(110,202,184,0.15);border-radius:99px;}
</style>
</head>
<body>

<div id="cc"></div>
<div id="cr"></div>

<div class="page">

<!-- ══════════ LEFT PANEL ══════════ -->
<div class="lp">
  <div class="lp-bg"></div>
  <div class="o1 orb"></div><div class="o2 orb"></div><div class="o3 orb"></div>
  <div class="lp-dots"></div>
  <canvas id="pc"></canvas>
  <div class="lp-noise"></div>
  <div class="lp-ring r1"></div>
  <div class="lp-ring r2"></div>
  <div class="lp-slash"></div>
  <div class="lp-ver">Inside Your Lungs · Edukasi Paru · 2026</div>
  <div class="corner"></div>

  <div class="lp-c">
    <div class="lp-brand">
      <div class="lp-icon">🫁</div>
      <span class="lp-bname">Inside <em>Your Lungs</em></span>
    </div>

    <div class="lp-mid">
      <div class="lp-tag">Platform Edukasi Kesehatan</div>
      <h2 class="lp-h">
        <span class="fill">Kenali</span>
        <span class="stroke">Paru-parumu.</span>
        <span class="fill">Jaga Hidup.</span>
      </h2>
      <p class="lp-sub">Edukasi mendalam tentang TBC, Asma, dan Pneumonia — berbasis bukti ilmiah untuk Indonesia yang lebih sehat dan sadar paru.</p>

      <div class="lp-stats">
        <div class="lp-stat"><span class="lp-sn">95%</span><span class="lp-sl">Tingkat Sembuh TBC</span></div>
        <div class="lp-stat"><span class="lp-sn">10.8M</span><span class="lp-sl">Kasus Global</span></div>
        <div class="lp-stat"><span class="lp-sn">70%</span><span class="lp-sl">Bisa Dicegah</span></div>
      </div>
    </div>

    <div class="lp-bot">
      <span class="lp-chip"><span class="chip-dot"></span>Tuberkulosis</span>
      <span class="lp-chip"><span class="chip-dot"></span>Asma Bronkial</span>
      <span class="lp-chip"><span class="chip-dot"></span>Pneumonia</span>
      <span class="lp-chip"><span class="chip-dot" style="background:var(--gold);"></span>Edukasi Berbasis Bukti</span>
    </div>
  </div>
</div>

<!-- ══════════ RIGHT FORM PANEL ══════════ -->
<div class="rp">
  <div class="rp-glow"></div>
  <div class="wm">IYL</div>

  <!-- Mobile brand -->
  <div class="mob-brand a1">
    <div class="mob-icon">🫁</div>
    <span class="mob-name">Inside <em>Your Lungs</em></span>
  </div>

  <!-- Header -->
  <div class="fh a2">
    <div class="fh-line">
      Portal Kesehatan Paru
      <span class="fh-num">01 / 26</span>
    </div>
    <h1 class="fh-title" id="fTitle">
      <?= $mode==='register' ? 'Buat <em>Akun</em>' : 'Selamat <em>Datang</em>' ?>
    </h1>
    <p class="fh-sub" id="fSub">
      <?= $mode==='register' ? 'Daftar untuk mulai mengakses portal edukasi paru' : 'Masuk ke portal edukasi kesehatan paru terpercaya' ?>
    </p>
  </div>

  <!-- Tab switcher -->
  <div class="tabs a3">
    <button class="tab-btn <?= $mode!=='register'?'act':'' ?>" id="tL" onclick="sw('login')">Masuk</button>
    <button class="tab-btn <?= $mode==='register'?'act':'' ?>" id="tR" onclick="sw('register')">Daftar</button>
    <div class="tab-ink" id="tInk"></div>
  </div>

  <!-- Notifications -->
  <?php if($error): ?>
  <div class="notif err a4">
    <span class="material-symbols-outlined">error</span>
    <span><?= htmlspecialchars($error) ?></span>
  </div>
  <?php elseif($success): ?>
  <div class="notif ok a4">
    <span class="material-symbols-outlined">check_circle</span>
    <span><?= htmlspecialchars($success) ?></span>
  </div>
  <?php endif; ?>

  <!-- Forms -->
  <div class="fvp a4" id="fvp">

    <!-- LOGIN -->
    <div class="fsl <?= $mode!=='register'?'ok':'gr' ?>" id="fLg">
      <form method="POST">
        <input type="hidden" name="action" value="login"/>
        <div class="fg">
          <label class="flb">Username</label>
          <div class="fw">
            <span class="material-symbols-outlined fic">person</span>
            <input class="fi" type="text" name="username" placeholder="Masukkan username" required autocomplete="username"/>
          </div>
        </div>
        <div class="fg">
          <label class="flb">Password</label>
          <div class="fw">
            <span class="material-symbols-outlined fic">lock</span>
            <input class="fi pt" type="password" name="password" id="p1" placeholder="Masukkan password" required autocomplete="current-password"/>
            <button type="button" class="ptog" onclick="tp('p1',this)" tabindex="-1"><span class="material-symbols-outlined">visibility</span></button>
          </div>
        </div>
        <button type="submit" class="btn-go">
          <span class="material-symbols-outlined">login</span>Masuk ke Dashboard
        </button>
      </form>
    </div>

    <!-- REGISTER -->
    <div class="fsl <?= $mode==='register'?'ok':'gr' ?>" id="fRg">
      <form method="POST">
        <input type="hidden" name="action" value="register"/>
        <div class="fg">
          <label class="flb">Username</label>
          <div class="fw">
            <span class="material-symbols-outlined fic">person</span>
            <input class="fi" type="text" name="username" placeholder="Buat username unikmu" required autocomplete="username"/>
          </div>
        </div>
        <div class="fg">
          <label class="flb">Email</label>
          <div class="fw">
            <span class="material-symbols-outlined fic">mail</span>
            <input class="fi" type="email" name="email" placeholder="Alamat email aktif" required autocomplete="email"/>
          </div>
        </div>
        <div class="fg">
          <label class="flb">Password</label>
          <div class="fw">
            <span class="material-symbols-outlined fic">lock</span>
            <input class="fi pt" type="password" name="password" id="p2" placeholder="Minimal 6 karakter" required autocomplete="new-password"/>
            <button type="button" class="ptog" onclick="tp('p2',this)" tabindex="-1"><span class="material-symbols-outlined">visibility</span></button>
          </div>
        </div>
        <button type="submit" class="btn-go">
          <span class="material-symbols-outlined">person_add</span>Buat Akun Sekarang
        </button>
      </form>
    </div>

  </div><!-- /fvp -->

  <!-- Footer -->
  <div class="fp a5">
    <p>© 2026 Inside Your Lungs &nbsp;·&nbsp; Platform Edukasi Paru Indonesia</p>
    <p><a href="#">Kebijakan Privasi</a> &nbsp;·&nbsp; <a href="#">Syarat &amp; Ketentuan</a></p>
  </div>

</div><!-- /rp -->
</div><!-- /page -->

<script>
/* ── CURSOR ── */
const cc=document.getElementById('cc'),cr=document.getElementById('cr');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;cc.style.left=mx+'px';cc.style.top=my+'px';});
(function loop(){rx+=(mx-rx)*.12;ry+=(my-ry)*.12;cr.style.left=rx+'px';cr.style.top=ry+'px';requestAnimationFrame(loop);})();

/* ── PARTICLES ── */
(function(){
  const cv=document.getElementById('pc');if(!cv)return;
  const ctx=cv.getContext('2d');
  let W,H,pts=[];
  function rsz(){W=cv.width=cv.offsetWidth;H=cv.height=cv.offsetHeight;}
  window.addEventListener('resize',rsz);rsz();
  const N=65;
  for(let i=0;i<N;i++){
    pts.push({
      x:Math.random()*W,y:Math.random()*H,
      vx:(Math.random()-.5)*.22,vy:(Math.random()-.5)*.22,
      r:Math.random()*1.8+.3,op:Math.random()*.35+.08,
      pulse:Math.random()*Math.PI*2
    });
  }
  let t=0;
  function draw(){
    ctx.clearRect(0,0,W,H);t+=.012;
    pts.forEach((p,i)=>{
      p.x+=p.vx;p.y+=p.vy;
      if(p.x<0||p.x>W)p.vx*=-1;if(p.y<0||p.y>H)p.vy*=-1;
      const po=p.op*(0.7+0.3*Math.sin(t+p.pulse));
      ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
      ctx.fillStyle=`rgba(110,202,184,${po})`;ctx.fill();
    });
    for(let i=0;i<pts.length;i++){
      for(let j=i+1;j<pts.length;j++){
        const dx=pts[i].x-pts[j].x,dy=pts[i].y-pts[j].y,d=Math.sqrt(dx*dx+dy*dy);
        if(d<120){
          ctx.beginPath();ctx.moveTo(pts[i].x,pts[i].y);ctx.lineTo(pts[j].x,pts[j].y);
          ctx.strokeStyle=`rgba(110,202,184,${.055*(1-d/120)})`;
          ctx.lineWidth=.7;ctx.stroke();
        }
      }
    }
    requestAnimationFrame(draw);
  }
  draw();
})();

/* ── TAB LOGIC ── */
let tab='<?= $mode ?>';
const tInk=document.getElementById('tInk');

function posInk(){
  const active=document.querySelector('.tab-btn.act');
  if(!active)return;
  tInk.style.left=active.offsetLeft+'px';
  tInk.style.width=active.offsetWidth+'px';
}

function setH(id){
  const vp=document.getElementById('fvp'),el=document.getElementById(id);
  vp.style.height=el.scrollHeight+'px';
}

const titles={
  login:['Selamat','<em>Datang</em>','Masuk ke portal edukasi kesehatan paru terpercaya'],
  register:['Buat','<em>Akun</em>','Daftar untuk mulai mengakses portal edukasi paru'],
};

function sw(t){
  if(t===tab)return;tab=t;
  const toR=t==='register';
  document.getElementById('fTitle').innerHTML=titles[t][0]+' '+titles[t][1];
  document.getElementById('fSub').textContent=titles[t][2];
  document.getElementById('tL').classList.toggle('act',!toR);
  document.getElementById('tR').classList.toggle('act',toR);
  posInk();
  const fl=document.getElementById('fLg'),fr=document.getElementById('fRg');
  if(toR){fl.className='fsl gl';fr.className='fsl ok';setH('fRg');}
  else{fl.className='fsl ok';fr.className='fsl gr';setH('fLg');}
}

function tp(id,btn){
  const inp=document.getElementById(id),ico=btn.querySelector('.material-symbols-outlined');
  inp.type=inp.type==='password'?'text':'password';
  ico.textContent=inp.type==='password'?'visibility':'visibility_off';
}

window.addEventListener('load',()=>{
  setH(tab==='register'?'fRg':'fLg');
  posInk();
});
window.addEventListener('resize',posInk);
</script>
</body>
</html>
