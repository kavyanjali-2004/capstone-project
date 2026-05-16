<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DeshSkill Hub | దేశ్‌స్కిల్ హబ్</title>
  <link href="https://fonts.googleapis.com/css2?family=Tiro+Telugu&family=Playfair+Display:wght@700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --saffron:    #FF6F00;
      --gold:       #FFC107;
      --green:      #2E7D32;
      --light-green:#A5D6A7;
      --earth:      #5D4037;
      --cream:      #FFF8E1;
      --white:      #FFFFFF;
      --text-dark:  #1A1A1A;
      --text-mid:   #4E342E;
      --shadow:     rgba(0,0,0,0.18);
    }

    html, body {
      height: 100%;
      font-family: 'Lato', sans-serif;
      background: var(--cream);
      color: var(--text-dark);
      overflow-x: hidden;
    }

    /* ── ANIMATED BACKGROUND ── */
    body::before {
      content: '';
      position: fixed; inset: 0; z-index: 0;
      background:
        radial-gradient(ellipse at 15% 20%, rgba(255,111,0,0.12) 0%, transparent 55%),
        radial-gradient(ellipse at 85% 75%, rgba(46,125,50,0.12) 0%, transparent 55%),
        radial-gradient(ellipse at 50% 50%, rgba(255,193,7,0.07) 0%, transparent 70%),
        url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23FF6F00' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }

    /* ── HEADER ── */
    header {
      position: relative; z-index: 10;
      background: linear-gradient(135deg, var(--saffron) 0%, #E65100 40%, var(--green) 100%);
      padding: 0;
      box-shadow: 0 4px 20px rgba(0,0,0,0.25);
    }
    .header-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      max-width: 1100px;
      margin: 0 auto;
      padding: 14px 24px;
      flex-wrap: wrap;
      gap: 12px;
    }
    .logo-wrap {
      display: flex; align-items: center; gap: 14px;
    }
    .logo-icon {
      width: 56px; height: 56px;
      background: var(--white);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 28px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
      flex-shrink: 0;
    }
    .logo-text h1 {
      font-family: 'Playfair Display', serif;
      font-size: 1.55rem;
      color: var(--white);
      line-height: 1.1;
      letter-spacing: .5px;
    }
    .logo-text .sub {
      font-size: .8rem;
      color: rgba(255,255,255,0.82);
      letter-spacing: 1.5px;
      text-transform: uppercase;
      margin-top: 2px;
    }

    /* Language dropdown */
    .lang-wrap { display: flex; align-items: center; gap: 10px; }
    .lang-label { color: var(--white); font-size: .85rem; font-weight: 700; letter-spacing: 1px; }
    #langSelect {
      padding: 8px 14px;
      border-radius: 30px;
      border: 2px solid rgba(255,255,255,0.6);
      background: rgba(255,255,255,0.15);
      color: var(--white);
      font-size: .92rem;
      font-weight: 700;
      cursor: pointer;
      backdrop-filter: blur(6px);
      outline: none;
      transition: border-color .2s, background .2s;
    }
    #langSelect:hover { background: rgba(255,255,255,0.25); border-color: white; }
    #langSelect option { background: var(--earth); color: white; }

    /* ── HERO BANNER ── */
    .hero {
      position: relative; z-index: 5;
      text-align: center;
      padding: 50px 20px 36px;
    }
    .hero-badge {
      display: inline-block;
      background: linear-gradient(90deg, var(--saffron), var(--gold));
      color: var(--white);
      font-size: .75rem;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      padding: 6px 20px;
      border-radius: 30px;
      margin-bottom: 16px;
      box-shadow: 0 2px 10px rgba(255,111,0,0.3);
      animation: fadeSlideDown .6s ease both;
    }
    .hero h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.8rem, 4vw, 2.8rem);
      color: var(--earth);
      line-height: 1.25;
      animation: fadeSlideDown .7s .1s ease both;
    }
    .hero .hero-telugu {
      font-family: 'Tiro Telugu', serif;
      font-size: clamp(1.1rem, 2.5vw, 1.5rem);
      color: var(--green);
      margin-top: 8px;
      animation: fadeSlideDown .7s .18s ease both;
    }
    .hero p {
      max-width: 560px; margin: 14px auto 0;
      color: var(--text-mid);
      font-size: 1rem; line-height: 1.7;
      animation: fadeSlideDown .7s .25s ease both;
    }

    /* ── MODULES STRIP ── */
    .modules-strip {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 10px;
      padding: 0 20px 36px;
      position: relative; z-index: 5;
      animation: fadeSlideDown .7s .32s ease both;
    }
    .module-chip {
      display: flex; align-items: center; gap: 7px;
      background: var(--white);
      border: 2px solid var(--light-green);
      border-radius: 40px;
      padding: 7px 18px;
      font-size: .82rem;
      font-weight: 700;
      color: var(--green);
      box-shadow: 0 2px 8px rgba(0,0,0,0.07);
      transition: transform .2s, box-shadow .2s;
    }
    .module-chip:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
    .module-chip span.chip-icon { font-size: 1.1rem; }

    /* ── ROLE CARDS ── */
    .role-section {
      position: relative; z-index: 5;
      max-width: 820px; margin: 0 auto;
      padding: 0 20px 60px;
    }
    .role-section h3 {
      text-align: center;
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      color: var(--earth);
      margin-bottom: 8px;
      animation: fadeSlideDown .7s .38s ease both;
    }
    .role-section .section-sub {
      text-align: center;
      color: #888;
      font-size: .88rem;
      margin-bottom: 34px;
      animation: fadeSlideDown .7s .42s ease both;
    }

    .cards-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 28px;
    }
    @media(max-width: 560px) { .cards-grid { grid-template-columns: 1fr; } }

    .role-card {
      background: var(--white);
      border-radius: 20px;
      padding: 40px 30px 34px;
      text-align: center;
      cursor: pointer;
      position: relative;
      overflow: hidden;
      box-shadow: 0 6px 24px var(--shadow);
      transition: transform .3s cubic-bezier(.34,1.56,.64,1), box-shadow .3s;
      animation: fadeSlideUp .7s ease both;
      border: 3px solid transparent;
    }
    .role-card:nth-child(1) { animation-delay: .48s; }
    .role-card:nth-child(2) { animation-delay: .56s; }

    .role-card::before {
      content: '';
      position: absolute; inset: 0;
      opacity: 0;
      transition: opacity .3s;
      border-radius: 18px;
    }
    .role-card.user-card::before  { background: linear-gradient(135deg, rgba(255,111,0,.06), rgba(255,193,7,.06)); }
    .role-card.admin-card::before { background: linear-gradient(135deg, rgba(46,125,50,.06), rgba(0,77,64,.06)); }

    .role-card:hover {
      transform: translateY(-8px) scale(1.025);
      box-shadow: 0 18px 40px rgba(0,0,0,0.18);
    }
    .role-card:hover::before { opacity: 1; }
    .role-card.user-card:hover  { border-color: var(--saffron); }
    .role-card.admin-card:hover { border-color: var(--green); }

    .card-icon-wrap {
      width: 88px; height: 88px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 20px;
      font-size: 2.5rem;
      transition: transform .3s;
    }
    .role-card:hover .card-icon-wrap { transform: scale(1.1) rotate(-6deg); }
    .user-card  .card-icon-wrap { background: linear-gradient(135deg, #FFF3E0, #FFE0B2); box-shadow: 0 6px 18px rgba(255,111,0,.2); }
    .admin-card .card-icon-wrap { background: linear-gradient(135deg, #E8F5E9, #C8E6C9); box-shadow: 0 6px 18px rgba(46,125,50,.2); }

    .card-title-en {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      font-weight: 900;
      color: var(--text-dark);
      margin-bottom: 4px;
    }
    .card-title-te {
      font-family: 'Tiro Telugu', serif;
      font-size: 1.1rem;
      color: #777;
      margin-bottom: 14px;
    }
    .card-desc {
      font-size: .88rem;
      color: #666;
      line-height: 1.65;
      margin-bottom: 24px;
      min-height: 52px;
    }
    .card-btn {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 12px 30px;
      border-radius: 40px;
      font-size: .9rem;
      font-weight: 700;
      letter-spacing: .5px;
      border: none; cursor: pointer;
      transition: transform .2s, box-shadow .2s, background .2s;
      text-decoration: none;
      color: white;
    }
    .user-card  .card-btn { background: linear-gradient(135deg, var(--saffron), #E65100); box-shadow: 0 4px 14px rgba(255,111,0,.35); }
    .admin-card .card-btn { background: linear-gradient(135deg, var(--green), #1B5E20); box-shadow: 0 4px 14px rgba(46,125,50,.35); }
    .card-btn:hover { transform: scale(1.05); box-shadow: 0 8px 20px rgba(0,0,0,.2); }
    .card-btn svg { width: 18px; height: 18px; stroke: white; fill: none; stroke-width: 2.5; }

    /* card ribbon */
    .card-ribbon {
      position: absolute; top: 14px; right: -22px;
      background: var(--gold);
      color: var(--earth);
      font-size: .65rem; font-weight: 900;
      letter-spacing: 1.5px; text-transform: uppercase;
      padding: 4px 32px;
      transform: rotate(40deg);
      box-shadow: 0 2px 8px rgba(0,0,0,.15);
    }

    /* ── FOOTER ── */
    footer {
      position: relative; z-index: 5;
      background: var(--earth);
      color: rgba(255,255,255,.7);
      text-align: center;
      padding: 18px 24px;
      font-size: .8rem;
      letter-spacing: .5px;
    }
    footer span { color: var(--gold); font-weight: 700; }

    /* ── FLOATING SHAPES ── */
    .shape {
      position: fixed; border-radius: 50%; opacity: .06; pointer-events: none; z-index: 1;
    }
    .shape1 { width: 340px; height: 340px; background: var(--saffron); top: -100px; left: -120px; animation: drift 14s ease-in-out infinite alternate; }
    .shape2 { width: 220px; height: 220px; background: var(--green);   bottom: -60px; right: -60px;   animation: drift 18s 2s ease-in-out infinite alternate-reverse; }
    .shape3 { width: 140px; height: 140px; background: var(--gold);    top: 40%; left: 55%;           animation: drift 10s 1s ease-in-out infinite alternate; }

    /* ── KEYFRAMES ── */
    @keyframes fadeSlideDown {
      from { opacity: 0; transform: translateY(-18px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeSlideUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes drift {
      from { transform: translate(0,0) scale(1); }
      to   { transform: translate(30px,20px) scale(1.08); }
    }

    /* ── MODAL (Admin PIN placeholder) ── */
    .modal-overlay {
      display: none; position: fixed; inset: 0; z-index: 200;
      background: rgba(0,0,0,.5); backdrop-filter: blur(4px);
      align-items: center; justify-content: center;
    }
    .modal-overlay.active { display: flex; }
    .modal {
      background: white; border-radius: 20px; padding: 40px 34px;
      width: 90%; max-width: 420px;
      box-shadow: 0 24px 60px rgba(0,0,0,.3);
      animation: popIn .35s cubic-bezier(.34,1.56,.64,1) both;
      text-align: center;
    }
    @keyframes popIn {
      from { opacity:0; transform: scale(.8); }
      to   { opacity:1; transform: scale(1); }
    }
    .modal h4 { font-family:'Playfair Display',serif; font-size:1.4rem; color:var(--earth); margin-bottom:6px; }
    .modal .modal-sub { font-size:.88rem; color:#888; margin-bottom:22px; }
    .modal input[type=password] {
      width:100%; padding:14px 18px; border-radius:12px;
      border:2px solid #ddd; font-size:1rem; outline:none;
      transition:border-color .2s; margin-bottom:18px; text-align:center; letter-spacing:4px;
    }
    .modal input[type=password]:focus { border-color:var(--green); }
    .modal-btns { display:flex; gap:12px; }
    .btn-cancel { flex:1; padding:12px; border-radius:12px; border:2px solid #ddd; background:white; cursor:pointer; font-weight:700; color:#777; transition:.2s; }
    .btn-cancel:hover { background:#f5f5f5; }
    .btn-enter  { flex:2; padding:12px; border-radius:12px; border:none; background:linear-gradient(135deg,var(--green),#1B5E20); color:white; cursor:pointer; font-weight:700; font-size:1rem; transition:.2s; }
    .btn-enter:hover { opacity:.9; }
    .modal-err { color:#d32f2f; font-size:.82rem; margin-top:10px; min-height:18px; }

    /* ── TOAST ── */
    .toast {
      display:none; position:fixed; bottom:28px; left:50%; transform:translateX(-50%);
      background:var(--earth); color:white; padding:12px 28px;
      border-radius:40px; font-size:.9rem; font-weight:600;
      box-shadow:0 6px 20px rgba(0,0,0,.25); z-index:300;
      animation: toastIn .3s ease;
    }
    .toast.show { display:block; }
    @keyframes toastIn { from{opacity:0;bottom:10px} to{opacity:1;bottom:28px} }
  </style>
</head>
<body>

<!-- Floating shapes -->
<div class="shape shape1"></div>
<div class="shape shape2"></div>
<div class="shape shape3"></div>

<!-- ═══════════ HEADER ═══════════ -->
<header>
  <div class="header-inner">
    <div class="logo-wrap">
      <div class="logo-icon">🌾</div>
      <div class="logo-text">
        <h1>DeshSkill Hub</h1>
        <div class="sub" id="tagline">Empowering Rural India</div>
      </div>
    </div>
    <div class="lang-wrap">
      <span class="lang-label" id="langLabel">🌐 Language</span>
      <select id="langSelect" onchange="switchLang(this.value)">
        <option value="en">🇮🇳 English</option>
        <option value="te">🏛️ తెలుగు</option>
      </select>
    </div>
  </div>
</header>

<!-- ═══════════ HERO ═══════════ -->
<section class="hero">
  <div class="hero-badge" id="heroBadge">Free Skill Training Platform</div>
  <h2 id="heroTitle">Welcome to DeshSkill Hub</h2>
  <div class="hero-telugu" id="heroSub">నైపుణ్యం నేర్చుకుందాం • ఉపాధి పొందుదాం</div>
  <p id="heroDesc">Bridging the gap between rural talent and employment opportunities through free, accessible skill development programs.</p>
</section>

<!-- ═══════════ MODULE CHIPS ═══════════ -->
<div class="modules-strip" id="modulesStrip">
  <div class="module-chip"><span class="chip-icon">🧵</span> <span id="m1">Tailoring</span></div>
  <div class="module-chip"><span class="chip-icon">🌱</span> <span id="m2">Smart Farming</span></div>
  <div class="module-chip"><span class="chip-icon">⚡</span> <span id="m3">Electrician</span></div>
  <div class="module-chip"><span class="chip-icon">💻</span> <span id="m4">Basic Computer Skills</span></div>
</div>

<!-- ═══════════ ROLE CARDS ═══════════ -->
<section class="role-section">
  <h3 id="roleHeading">Choose Your Role</h3>
  <div class="section-sub" id="roleSub">Select how you want to access DeshSkill Hub</div>

  <div class="cards-grid">
    <!-- USER CARD -->
    <div class="role-card user-card" onclick="goUser()">
      <div class="card-ribbon" id="freeTag">FREE</div>
      <div class="card-icon-wrap">👨‍🌾</div>
      <div class="card-title-en" id="uTitleEn">User</div>
      <div class="card-title-te" id="uTitleTe">వినియోగదారుడు</div>
      <p class="card-desc" id="uDesc">Learn new skills, enroll in free courses, track your progress and find job opportunities near you.</p>
      <button class="card-btn" id="uBtn">
        Enter as User
        <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </button>
    </div>

    <!-- ADMIN CARD -->
    <div class="role-card admin-card" onclick="openAdminModal()">
      <div class="card-icon-wrap">👨‍💼</div>
      <div class="card-title-en" id="aTitleEn">Admin</div>
      <div class="card-title-te" id="aTitleTe">నిర్వాహకుడు</div>
      <p class="card-desc" id="aDesc">Manage courses, track learner progress, add trainers, and generate reports for skill development initiatives.</p>
      <button class="card-btn" id="aBtn">
        Admin Login
        <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </button>
    </div>
  </div>
</section>

<!-- ═══════════ FOOTER ═══════════ -->
<footer>
  <span>DeshSkill Hub</span> &nbsp;|&nbsp; <span id="footerText">Empowering Rural India — Building a Skilled Bharat</span>
</footer>

<!-- ═══════════ ADMIN MODAL ═══════════ -->
<div class="modal-overlay" id="adminModal">
  <div class="modal">
    <div style="font-size:2.2rem;margin-bottom:12px">🔐</div>
    <h4 id="modalTitle">Admin Access</h4>
    <p class="modal-sub" id="modalSub">Enter your admin password to continue</p>
    <input type="password" id="adminPass" placeholder="••••••••" maxlength="20"
           onkeydown="if(event.key==='Enter') checkAdmin()" />
    <div class="modal-btns">
      <button class="btn-cancel" onclick="closeModal()" id="cancelBtn">Cancel</button>
      <button class="btn-enter" onclick="checkAdmin()" id="enterBtn">Enter →</button>
    </div>
    <div class="modal-err" id="modalErr"></div>
  </div>
</div>

<!-- ═══════════ TOAST ═══════════ -->
<div class="toast" id="toast"></div>

<script>
  /* ══════════════════════════════════
       LANGUAGE CONTENT
  ══════════════════════════════════ */
  const content = {
    en: {
      tagline:      "Empowering Rural India",
      langLabel:    "🌐 Language",
      heroBadge:    "Free Skill Training Platform",
      heroTitle:    "Welcome to DeshSkill Hub",
      heroSub:      "నైపుణ్యం నేర్చుకుందాం • ఉపాధి పొందుదాం",
      heroDesc:     "Bridging the gap between rural talent and employment opportunities through free, accessible skill development programs.",
      m1: "Tailoring",  m2: "Smart Farming",  m3: "Electrician",  m4: "Basic Computer Skills",
      roleHeading:  "Choose Your Role",
      roleSub:      "Select how you want to access DeshSkill Hub",
      uTitleEn:     "User",
      uTitleTe:     "వినియోగదారుడు",
      uDesc:        "Learn new skills, enroll in free courses, track your progress and find job opportunities near you.",
      uBtn:         "Enter as User →",
      aTitleEn:     "Admin",
      aTitleTe:     "నిర్వాహకుడు",
      aDesc:        "Manage courses, track learner progress, add trainers, and generate reports for skill development initiatives.",
      aBtn:         "Admin Login →",
      freeTag:      "FREE",
      modalTitle:   "Admin Access",
      modalSub:     "Enter your admin password to continue",
      cancelBtn:    "Cancel",
      enterBtn:     "Enter →",
      errMsg:       "❌ Incorrect password. Please try again.",
      footerText:   "Empowering Rural India — Building a Skilled Bharat",
      toastUser:    "✅ Redirecting to User Dashboard..."
    },
    te: {
      tagline:      "గ్రామీణ భారతాన్ని సాధికారం చేద్దాం",
      langLabel:    "🌐 భాష",
      heroBadge:    "ఉచిత నైపుణ్య శిక్షణ వేదిక",
      heroTitle:    "దేశ్‌స్కిల్ హబ్‌కి స్వాగతం",
      heroSub:      "Skill నేర్చుకో • ఉపాధి పొందు • ముందుకు సాగు",
      heroDesc:     "గ్రామీణ ప్రజలకు ఉచిత నైపుణ్య అభివృద్ధి కార్యక్రమాల ద్వారా ఉపాధి అవకాశాలు కల్పిస్తున్నాం.",
      m1: "టైలరింగ్",  m2: "స్మార్ట్ వ్యవసాయం",  m3: "ఎలక్ట్రీషియన్",  m4: "కంప్యూటర్ నైపుణ్యాలు",
      roleHeading:  "మీ పాత్రను ఎంచుకోండి",
      roleSub:      "దేశ్‌స్కిల్ హబ్‌ను ఎలా ఉపయోగించాలో ఎంచుకోండి",
      uTitleEn:     "వినియోగదారుడు",
      uTitleTe:     "User",
      uDesc:        "కొత్త నైపుణ్యాలు నేర్చుకోండి, ఉచిత కోర్సులలో చేరండి, మీ పురోగతిని ట్రాక్ చేయండి మరియు సమీపంలో ఉద్యోగ అవకాశాలు కనుగొనండి.",
      uBtn:         "వినియోగదారుడిగా ప్రవేశించండి →",
      aTitleEn:     "నిర్వాహకుడు",
      aTitleTe:     "Admin",
      aDesc:        "కోర్సులు నిర్వహించండి, అభ్యాసకుల పురోగతిని ట్రాక్ చేయండి, శిక్షకులను జోడించండి మరియు నివేదికలు రూపొందించండి.",
      aBtn:         "అడ్మిన్ లాగిన్ →",
      freeTag:      "ఉచిత",
      modalTitle:   "అడ్మిన్ యాక్సెస్",
      modalSub:     "కొనసాగడానికి అడ్మిన్ పాస్‌వర్డ్ నమోదు చేయండి",
      cancelBtn:    "రద్దు చేయి",
      enterBtn:     "ప్రవేశించు →",
      errMsg:       "❌ తప్పు పాస్‌వర్డ్. దయచేసి మళ్ళీ ప్రయత్నించండి.",
      footerText:   "గ్రామీణ భారతాన్ని సాధికారం చేద్దాం — నైపుణ్య భారత్ నిర్మించుదాం",
      toastUser:    "✅ వినియోగదారు డాష్‌బోర్డ్‌కి వెళ్తున్నాం..."
    }
  };

  let currentLang = 'en';

  function switchLang(lang) {
    currentLang = lang;
    const c = content[lang];
    document.getElementById('tagline').textContent    = c.tagline;
    document.getElementById('langLabel').textContent  = c.langLabel;
    document.getElementById('heroBadge').textContent  = c.heroBadge;
    document.getElementById('heroTitle').textContent  = c.heroTitle;
    document.getElementById('heroSub').textContent    = c.heroSub;
    document.getElementById('heroDesc').textContent   = c.heroDesc;
    document.getElementById('m1').textContent         = c.m1;
    document.getElementById('m2').textContent         = c.m2;
    document.getElementById('m3').textContent         = c.m3;
    document.getElementById('m4').textContent         = c.m4;
    document.getElementById('roleHeading').textContent= c.roleHeading;
    document.getElementById('roleSub').textContent    = c.roleSub;
    document.getElementById('uTitleEn').textContent   = c.uTitleEn;
    document.getElementById('uTitleTe').textContent   = c.uTitleTe;
    document.getElementById('uDesc').textContent      = c.uDesc;
    document.getElementById('uBtn').innerHTML         = c.uBtn + ' <svg viewBox="0 0 24 24" style="width:18px;height:18px;stroke:white;fill:none;stroke-width:2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>';
    document.getElementById('aTitleEn').textContent   = c.aTitleEn;
    document.getElementById('aTitleTe').textContent   = c.aTitleTe;
    document.getElementById('aDesc').textContent      = c.aDesc;
    document.getElementById('aBtn').innerHTML         = c.aBtn + ' <svg viewBox="0 0 24 24" style="width:18px;height:18px;stroke:white;fill:none;stroke-width:2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>';
    document.getElementById('freeTag').textContent    = c.freeTag;
    document.getElementById('modalTitle').textContent = c.modalTitle;
    document.getElementById('modalSub').textContent   = c.modalSub;
    document.getElementById('cancelBtn').textContent  = c.cancelBtn;
    document.getElementById('enterBtn').textContent   = c.enterBtn;
    document.getElementById('footerText').textContent = c.footerText;
    document.getElementById('modalErr').textContent   = '';
  }

  /* ══════════════════════════════════
       NAVIGATION
  ══════════════════════════════════ */
  function goUser() {
    showToast(content[currentLang].toastUser);
    setTimeout(() => { window.location.href = 'register.php'; }, 1200);
  }

  /* ══════════════════════════════════
       ADMIN MODAL
  ══════════════════════════════════ */
  function openAdminModal() {
    document.getElementById('adminModal').classList.add('active');
    document.getElementById('adminPass').value = '';
    document.getElementById('modalErr').textContent = '';
    setTimeout(() => document.getElementById('adminPass').focus(), 350);
  }

  function closeModal() {
    document.getElementById('adminModal').classList.remove('active');
  }

  document.getElementById('adminModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
  });

  /* Admin password check — change 'admin123' to your real password */
  function checkAdmin() {
    const pass = document.getElementById('adminPass').value.trim();
    if (pass === 'admin123') {
      closeModal();
      showToast('✅ Admin verified! Redirecting...');
      setTimeout(() => { window.location.href = 'admin_login.php'; }, 1200);
    } else {
      document.getElementById('modalErr').textContent = content[currentLang].errMsg;
      document.getElementById('adminPass').value = '';
      document.getElementById('adminPass').focus();
      document.getElementById('adminPass').style.borderColor = '#d32f2f';
      setTimeout(() => { document.getElementById('adminPass').style.borderColor = '#ddd'; }, 1200);
    }
  }

  /* ══════════════════════════════════
       TOAST
  ══════════════════════════════════ */
  function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3000);
  }
</script>
</body>
</html>