<?php
session_start();

/* 🔐 LOGIN CHECK */
if (!isset($_SESSION['user_email'])) {
    header("Location: login.php?msg=please_login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>DeshSkill Hub | Skills</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=DM+Sans:wght@400;500;600&family=Noto+Sans+Telugu:wght@400;500&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

body {
    min-height: 100vh;
    background: linear-gradient(to right, #e8f5e9, #f1f8e9);
    font-family: 'DM Sans', 'Segoe UI', sans-serif;
}

/* ═══════════════════════════════
   NAVBAR
═══════════════════════════════ */
.navbar {
    background: #1b5e20;
    padding: 0 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 60px;
    gap: 10px;
    position: sticky;
    top: 0;
    z-index: 200;
    box-shadow: 0 3px 12px rgba(0,0,0,0.25);
    flex-wrap: wrap;
}

/* Logo */
.nav-logo {
    font-family: 'Baloo 2', sans-serif;
    font-size: 1.3rem;
    font-weight: 800;
    color: #fff;
    text-decoration: none;
    white-space: nowrap;
    flex-shrink: 0;
}
.nav-logo span { color: #FF6B35; }

/* Center nav links */
.nav-links {
    display: flex;
    align-items: center;
    gap: 4px;
    flex: 1;
    justify-content: center;
}
.nav-link {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 7px 15px;
    border-radius: 50px;
    font-size: 13.5px;
    font-weight: 600;
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    border: 1.5px solid transparent;
    transition: all 0.2s;
    white-space: nowrap;
    cursor: pointer;
    background: none;
    font-family: 'DM Sans', sans-serif;
}
.nav-link:hover {
    color: #fff;
    background: rgba(255,255,255,0.12);
}
.nav-link.active {
    color: #fff;
    background: rgba(255,107,53,0.22);
    border-color: rgba(255,107,53,0.55);
}

/* NEW badge on Hiring */
.new-badge {
    background: #FF6B35;
    color: #fff;
    font-size: 9px;
    font-weight: 800;
    padding: 1px 6px;
    border-radius: 50px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

/* Right side controls */
.nav-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}
.nav-right select {
    padding: 6px 10px;
    border-radius: 8px;
    border: 1.5px solid rgba(255,255,255,0.25);
    background: rgba(255,255,255,0.12);
    color: #fff;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    outline: none;
}
.nav-right select option { background: #1b5e20; color: #fff; }

.logout-btn {
    background: rgba(211,47,47,0.25);
    color: #ffcdd2;
    border: 1.5px solid rgba(211,47,47,0.4);
    padding: 7px 14px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    font-family: 'DM Sans', sans-serif;
    transition: all 0.2s;
    white-space: nowrap;
}
.logout-btn:hover { background: rgba(211,47,47,0.45); color: #fff; }

/* ═══════════════════════════════
   ORIGINAL HEADER (kept intact)
═══════════════════════════════ */
.header {
    background: #1b5e20;
    color: white;
    padding: 22px 20px 18px;
    text-align: center;
    border-top: 1px solid rgba(255,255,255,0.1);
}
.header h2 { font-family:'Baloo 2',sans-serif; font-size:1.5rem; }
.header p  { font-size:14px; opacity:0.8; margin-top:4px; }

/* ═══════════════════════════════
   WELCOME + ORIGINAL SKILLS GRID
═══════════════════════════════ */
.welcome {
    text-align: center;
    margin: 22px 10px 10px;
}
.skills-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 25px;
    padding: 20px 30px 30px;
}
.skill-card {
    height: 260px;
    border-radius: 15px;
    cursor: pointer;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    transition: 0.3s;
}
.skill-card:hover { transform: scale(1.05); }
.skill-overlay {
    height: 100%;
    background: rgba(0,0,0,0.55);
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}
.tailoring   { background: url("tailoring.jpeg")   center/cover; }
.farming     { background: url("farming.jpg")       center/cover; }
.electrician { background: url("electrician.jpg")   center/cover; }
.computer    { background: url("computer.jpeg")     center/cover; }

/* ═══════════════════════════════
   HIRING SECTION (tab panel)
═══════════════════════════════ */
.tab-panel          { display: none; }
.tab-panel.active   { display: block; }

.hiring-section {
    max-width: 1100px;
    margin: 0 auto;
    padding: 26px 24px 40px;
}
.section-title {
    font-family: 'Baloo 2', sans-serif;
    font-size: 1.15rem;
    font-weight: 700;
    color: #1b5e20;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Filter bar */
.filter-bar {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: center;
    background: #fff;
    padding: 14px 16px;
    border-radius: 14px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.07);
    margin-bottom: 20px;
}
.fselect, .finput {
    padding: 8px 13px;
    border: 2px solid #ddd;
    border-radius: 50px;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    color: #333;
    background: #f9f9f9;
    outline: none;
    transition: border-color 0.2s;
}
.fselect:focus, .finput:focus { border-color: #FF6B35; }
.finput { min-width: 160px; }
.fsearch {
    padding: 8px 18px;
    background: #FF6B35;
    color: #fff;
    border: none;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
}
.fclear {
    padding: 8px 14px;
    background: transparent;
    color: #888;
    border: 1.5px solid #ddd;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 600;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
}
.jobs-count { margin-left: auto; font-size: 13px; color: #888; font-weight: 500; }

/* Jobs grid */
.jobs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 18px;
}

/* Job card */
.job-card {
    background: #fff;
    border-radius: 16px;
    border: 2px solid #e8e0d8;
    overflow: hidden;
    transition: all 0.25s;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}
.job-card:hover {
    transform: translateY(-4px);
    border-color: #FF6B35;
    box-shadow: 0 12px 28px rgba(255,107,53,0.14);
}
.job-inner  { padding: 18px 18px 0; }
.job-badge  {
    display: inline-block;
    padding: 3px 11px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin-bottom: 10px;
}
.b-full     { background:#E8F5E9; color:#2E7D32; }
.b-part     { background:#FFF3E0; color:#E65100; }
.b-contract { background:#E3F2FD; color:#1565C0; }
.b-daily    { background:#F3E5F5; color:#6A1B9A; }

.job-title   { font-family:'Baloo 2',sans-serif; font-size:1.05rem; font-weight:700; color:#1A2B4A; margin-bottom:3px; }
.job-company { font-size:12.5px; color:#888; margin-bottom:12px; }
.job-tags    { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:12px; }
.jtag {
    display:flex; align-items:center; gap:4px;
    background:#f9f5f2; border:1px solid #e8e0d8;
    border-radius:6px; padding:4px 9px;
    font-size:12px; color:#888;
}
.jtag strong { color:#2C1810; font-weight:600; }
.job-desc    { font-size:12.5px; color:#888; line-height:1.55; margin-bottom:12px; }
.job-footer  {
    border-top: 1px solid #e8e0d8;
    padding: 12px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.job-meta    { font-size:12px; color:#aaa; display:flex; align-items:center; gap:5px; }
.gdot        { width:7px; height:7px; background:#2D7D46; border-radius:50%; display:inline-block; }
.apply-btn {
    padding: 8px 18px;
    background: linear-gradient(135deg, #FF6B35, #E8521C);
    color: #fff;
    border: none;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    transition: all 0.2s;
}
.apply-btn:hover { transform:translateY(-1px); box-shadow:0 6px 14px rgba(255,107,53,0.3); }

/* No jobs */
.no-jobs      { text-align:center; padding:50px 20px; color:#aaa; }
.no-jobs-icon { font-size:3rem; margin-bottom:10px; }

/* ═══════════════════════════════
   APPLY MODAL
═══════════════════════════════ */
.overlay {
    display: none;
    position: fixed; inset: 0;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(4px);
    z-index: 500;
    justify-content: center;
    align-items: center;
    padding: 16px;
}
.overlay.open { display:flex; }
.modal {
    background: #fff;
    border-radius: 20px;
    width: 100%;
    max-width: 490px;
    max-height: 90vh;
    overflow-y: auto;
    animation: mIn 0.3s cubic-bezier(0.16,1,0.3,1);
}
@keyframes mIn { from{opacity:0;transform:scale(0.93) translateY(18px)} to{opacity:1;transform:scale(1) translateY(0)} }
.modal-head {
    background: linear-gradient(135deg, #1b5e20, #1A2B4A);
    padding: 20px 22px;
    border-radius: 20px 20px 0 0;
    position: relative;
}
.modal-head h3 { font-family:'Baloo 2',sans-serif; font-size:1.1rem; color:#fff; font-weight:800; margin-bottom:3px; }
.modal-head p  { font-size:12px; color:rgba(255,255,255,0.65); }
.modal-x {
    position:absolute; top:14px; right:16px;
    background:rgba(255,255,255,0.15); border:none; color:#fff;
    width:30px; height:30px; border-radius:50%; font-size:14px;
    cursor:pointer; display:flex; align-items:center; justify-content:center;
}
.modal-x:hover { background:rgba(255,255,255,0.25); }
.modal-body { padding:20px 22px; }
.mrow { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
.mfield { margin-bottom:12px; }
.mfield label { display:block; font-size:11px; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:0.06em; margin-bottom:5px; }
.mfield input, .mfield select, .mfield textarea {
    width:100%; padding:11px 12px;
    border:2px solid #e0d8d0; border-radius:10px;
    font-size:13.5px; font-family:'DM Sans',sans-serif;
    color:#2C1810; background:#f9f5f2; outline:none; transition:all 0.2s;
}
.mfield input:focus, .mfield select:focus, .mfield textarea:focus {
    border-color:#FF6B35; background:#fff; box-shadow:0 0 0 3px rgba(255,107,53,0.08);
}
.mfield textarea { resize:vertical; min-height:70px; }
.modal-submit {
    width:100%; padding:13px;
    background:linear-gradient(135deg,#FF6B35,#E8521C);
    color:#fff; border:none; border-radius:12px;
    font-size:14px; font-weight:700; font-family:'Baloo 2',sans-serif;
    cursor:pointer; margin-top:4px; transition:all 0.2s;
    box-shadow:0 4px 14px rgba(255,107,53,0.28);
}
.modal-submit:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(255,107,53,0.35); }

/* Toast */
.toast {
    position:fixed; top:72px; left:50%; transform:translateX(-50%);
    z-index:600; padding:12px 20px; border-radius:12px;
    font-size:13.5px; font-weight:600;
    display:flex; align-items:center; gap:8px;
    box-shadow:0 8px 24px rgba(0,0,0,0.14);
    animation:tIn 0.4s ease; max-width:90vw;
}
@keyframes tIn { from{opacity:0;top:52px}to{opacity:1;top:72px} }
.toast.success { background:#EDFBF2; color:#1B6B3A; border:1.5px solid #A7E8C0; }
.toast.error   { background:#FEF0EE; color:#C0392B; border:1.5px solid #F5C0BB; }

/* Mobile bottom tab bar */
.mob-bar {
    display: none;
    position: fixed; bottom:0; left:0; right:0;
    background: #1b5e20;
    border-top: 2px solid rgba(255,255,255,0.12);
    z-index: 200;
    padding: 6px 0 10px;
}
.mob-btn {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2px;
    color: rgba(255,255,255,0.5);
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    background: none;
    border: none;
    font-family: 'DM Sans', sans-serif;
    padding: 4px 0;
    transition: color 0.2s;
}
.mob-btn .mi  { font-size: 18px; }
.mob-btn.active { color: #FF6B35; }

@media(max-width: 700px) {
    .nav-links         { display: none; }
    .mob-bar           { display: flex; }
    body               { padding-bottom: 62px; }
    .skills-container  { padding: 16px; gap: 16px; }
    .mrow              { grid-template-columns: 1fr; }
    .jobs-grid         { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

<!-- ════════════════════════════════════════
     NAVBAR
════════════════════════════════════════ -->
<nav class="navbar">

    <a href="index.php" class="nav-logo">Desh<span>Skill</span> Hub</a>

    <!-- ── Nav Links ── -->
    <div class="nav-links" id="navLinks">

        <button class="nav-link active" id="link-skills" onclick="showTab('skills')">
            📚 <span class="lt" data-k="skills">Skills</span>
        </button>

        <button class="nav-link" id="link-hiring" onclick="showTab('hiring')">
            🤝 <span class="lt" data-k="hiring">Hiring</span>
            <span class="new-badge">NEW</span>
        </button>

        <button class="nav-link" id="link-videos" onclick="viewVideos()">
            🎥 <span class="lt" data-k="videos">Videos</span>
        </button>

        <button class="nav-link" id="link-upload" onclick="uploadVideo()">
            ⬆️ <span class="lt" data-k="upload">Upload</span>
        </button>

    </div>

    <!-- ── Right Controls ── -->
    <div class="nav-right">
        <select onchange="changeLanguage(this.value)" id="langSel">
            <option value="en" selected>🇬🇧 English</option>
            <option value="te">🇮🇳 తెలుగు</option>
        </select>
        <button class="logout-btn" onclick="logout()">
            🔒 <span class="lt" data-k="logout">Logout</span>
        </button>
    </div>
</nav>

<!-- ════════════════════════════════════════
     ORIGINAL HEADER
════════════════════════════════════════ -->
<div class="header">
    <h2 class="lt" data-k="title">DeshSkill Hub</h2>
    <p class="lt" data-k="subtitle">Empowering Rural Skills</p>
</div>

<!-- ════════════════════════════════════════
     TAB: SKILLS (original layout kept)
════════════════════════════════════════ -->
<div id="tab-skills" class="tab-panel active">
    <div class="welcome">
        <h3 class="lt" data-k="hello">Hello 👋</h3>
        <p class="lt" data-k="choose">Choose a skill you want to learn</p>
        <p style="color:#2e7d32;font-weight:600;">
            Logged in as: <?php echo htmlspecialchars($_SESSION['user_email']); ?>
        </p>
    </div>

    <div class="skills-container">
        <div class="skill-card tailoring" onclick="openSkill('tailoring.php','Tailoring')">
            <div class="skill-overlay">
                <h3 class="lt" data-k="s0n">Tailoring</h3>
                <p class="lt" data-k="s0d">Stitching & garment making</p>
            </div>
        </div>
        <div class="skill-card farming" onclick="openSkill('farming.php','Farming')">
            <div class="skill-overlay">
                <h3 class="lt" data-k="s1n">Farming</h3>
                <p class="lt" data-k="s1d">Modern agriculture</p>
            </div>
        </div>
        <div class="skill-card electrician" onclick="openSkill('electrician.php','Electrician')">
            <div class="skill-overlay">
                <h3 class="lt" data-k="s2n">Electrician</h3>
                <p class="lt" data-k="s2d">Wiring & repairs</p>
            </div>
        </div>
        <div class="skill-card computer" onclick="openSkill('computer.php','Computer')">
            <div class="skill-overlay">
                <h3 class="lt" data-k="s3n">Computer Skills</h3>
                <p class="lt" data-k="s3d">Basics & online services</p>
            </div>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════
     TAB: HIRING
════════════════════════════════════════ -->
<div id="tab-hiring" class="tab-panel">
    <div class="hiring-section">
        <div class="section-title">🤝 <span class="lt" data-k="jobBoard">Local Job Openings</span></div>

        <!-- Filter bar -->
        <div class="filter-bar">
            <select class="fselect" id="fSkill">
                <option value="" class="lt" data-k="fAllSkills">🛠️ All Skills</option>
                <option value="Tailoring" class="lt" data-k="fTailoring">✂️ Tailoring</option>
                <option value="Farming" class="lt" data-k="fFarming">🌾 Farming</option>
                <option value="Electrician" class="lt" data-k="fElectrician">⚡ Electrician</option>
                <option value="Computer" class="lt" data-k="fComputer">💻 Computer</option>
            </select>
            <select class="fselect" id="fType">
                <option value="" class="lt" data-k="fAllTypes">📋 All Types</option>
                <option value="Full Time" class="lt" data-k="fFullTime">Full Time</option>
                <option value="Part Time" class="lt" data-k="fPartTime">Part Time</option>
                <option value="Contract" class="lt" data-k="fContract">Contract</option>
                <option value="Daily Wage" class="lt" data-k="fDailyWage">Daily Wage</option>
            </select>
            <input class="finput" id="fLoc" placeholder="📍 Search location..." data-ph-en="📍 Search location..." data-ph-te="📍 స్థానం వెతకండి...">
            <button class="fsearch" onclick="filterJobs()">🔍 <span class="lt" data-k="btnSearch">Search</span></button>
            <button class="fclear"  onclick="clearFilters()">✕ <span class="lt" data-k="btnClear">Clear</span></button>
            <div class="jobs-count" id="jobsCount"></div>
        </div>

        <!-- Toast -->
        <div id="toast" class="toast" style="display:none;"></div>

        <!-- Jobs Grid -->
        <div class="jobs-grid" id="jobsGrid">
            <div style="text-align:center;padding:40px;color:#aaa;grid-column:1/-1;">
                <div style="font-size:2.5rem;margin-bottom:10px;">⏳</div>
                <span class="lt" data-k="loadingJobs">Loading jobs...</span>
            </div>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════
     APPLY MODAL
════════════════════════════════════════ -->
<div class="overlay" id="overlay">
    <div class="modal">
        <div class="modal-head">
            <button class="modal-x" onclick="closeModal()">✕</button>
            <h3 id="mTitle"><span class="lt" data-k="applyFor">Apply for Job</span></h3>
            <p  id="mMeta"></p>
        </div>
        <div class="modal-body">
            <form id="applyForm">
                <input type="hidden" id="aJobId" name="job_id">
                <div class="mrow">
                    <div class="mfield">
                        <label>👤 <span class="lt" data-k="lFullName">Full Name</span></label>
                        <input name="applicant_name" class="lt-ph" data-ph-en="పూర్తి పేరు / Full name" data-ph-te="పూర్తి పేరు" placeholder="పూర్తి పేరు / Full name" required>
                    </div>
                    <div class="mfield">
                        <label>📞 <span class="lt" data-k="lPhone">Phone</span></label>
                        <input name="phone" class="lt-ph" data-ph-en="మొబైల్ నంబర్" data-ph-te="మొబైల్ నంబర్" placeholder="మొబైల్ నంబర్" required>
                    </div>
                </div>
                <div class="mfield">
                    <label>📧 <span class="lt" data-k="lEmail">Email</span></label>
                    <input type="email" name="email"
                           value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>"
                           required>
                </div>
                <div class="mrow">
                    <div class="mfield">
                        <label>🏡 <span class="lt" data-k="lVillage">Village / City</span></label>
                        <input name="village" class="lt-ph" data-ph-en="గ్రామం / Village" data-ph-te="గ్రామం / పట్టణం" placeholder="గ్రామం / Village" required>
                    </div>
                    <div class="mfield">
                        <label>🛠️ <span class="lt" data-k="lSkill">Your Skill</span></label>
                        <select name="skill" required>
                            <option value="" class="lt" data-k="selSkill">Select</option>
                            <option value="Tailoring" class="lt" data-k="optTailoring">Tailoring</option>
                            <option value="Farming" class="lt" data-k="optFarming">Farming</option>
                            <option value="Electrician" class="lt" data-k="optElectrician">Electrician</option>
                            <option value="Computer" class="lt" data-k="optComputer">Computer</option>
                            <option value="Other" class="lt" data-k="optOther">Other</option>
                        </select>
                    </div>
                </div>
                <div class="mfield">
                    <label>📅 <span class="lt" data-k="lExperience">Experience</span></label>
                    <select name="experience">
                        <option class="lt" data-k="expFresher">Fresher (No experience)</option>
                        <option class="lt" data-k="expLess1">Less than 1 year</option>
                        <option class="lt" data-k="exp1to2">1-2 years</option>
                        <option class="lt" data-k="exp3to5">3-5 years</option>
                        <option class="lt" data-k="exp5plus">5+ years</option>
                    </select>
                </div>
                <div class="mfield">
                    <label>💬 <span class="lt" data-k="lWhyHire">Why should we hire you? (Optional)</span></label>
                    <textarea name="message" class="lt-ph" data-ph-en="మీ గురించి చెప్పండి..." data-ph-te="మీ గురించి చెప్పండి..." placeholder="మీ గురించి చెప్పండి..."></textarea>
                </div>
                <button type="submit" class="modal-submit">
                    🚀 <span class="lt" data-k="submitBtn">Submit Application · దరఖాస్తు పంపండి</span>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Mobile Bottom Bar -->
<div class="mob-bar" id="mobBar">
    <button class="mob-btn active" id="mb-skills"  onclick="showTab('skills')">
        <span class="mi">📚</span><span class="lt" data-k="skills">Skills</span>
    </button>
    <button class="mob-btn"        id="mb-hiring"  onclick="showTab('hiring')">
        <span class="mi">🤝</span><span class="lt" data-k="hiring">Hiring</span>
    </button>
    <button class="mob-btn"        id="mb-videos"  onclick="viewVideos()">
        <span class="mi">🎥</span><span class="lt" data-k="videos">Videos</span>
    </button>
    <button class="mob-btn"        id="mb-upload"  onclick="uploadVideo()">
        <span class="mi">⬆️</span><span class="lt" data-k="upload">Upload</span>
    </button>
    <button class="mob-btn"        id="mb-home"    onclick="location.href='index.php'">
        <span class="mi">🏠</span><span class="lt" data-k="home">Home</span>
    </button>
</div>


<!-- ════════════════════════════════════════
     SCRIPTS
════════════════════════════════════════ -->
<script>
/* ── Original functions (unchanged) ── */
function openSkill(page, module){
    fetch("track_activity.php",{
        method:"POST",
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:"module="+module
    });
    window.location.href = page;
}
function uploadVideo(){ window.location.href="upload_video.php"; }
function viewVideos() { window.location.href="view_videos.php"; }
function logout()     { window.location.href="role.php"; }

/* ── Tab switching ── */
function showTab(tab){
    // Hide all panels
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    // Remove active from nav links & mob buttons
    document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
    document.querySelectorAll('.mob-btn').forEach(b => b.classList.remove('active'));

    // Show chosen panel
    document.getElementById('tab-' + tab).classList.add('active');

    // Activate nav link & mob button
    const nl = document.getElementById('link-' + tab);
    const mb = document.getElementById('mb-'   + tab);
    if(nl) nl.classList.add('active');
    if(mb) mb.classList.add('active');

    // Load jobs the first time hiring tab is opened
    if(tab === 'hiring' && !jobsLoaded) loadJobs();
}

/* ── Jobs ── */
let jobsLoaded = false;

function loadJobs(skill='', type='', loc=''){
    const grid = document.getElementById('jobsGrid');
    grid.innerHTML = '<div style="text-align:center;padding:40px;color:#aaa;grid-column:1/-1;"><div style="font-size:2rem;margin-bottom:8px;">⏳</div>Loading...</div>';

    fetch('get_jobs.php?skill='+encodeURIComponent(skill)+'&type='+encodeURIComponent(type)+'&location='+encodeURIComponent(loc))
    .then(r => r.json())
    .then(jobs => { jobsLoaded = true; renderJobs(jobs); })
    .catch(() => {
        // If get_jobs.php not yet created, show helpful message
        grid.innerHTML = '<div class="no-jobs"><div class="no-jobs-icon">⚙️</div><p style="margin-top:8px;">Please create <strong>get_jobs.php</strong> &amp; <strong>apply_job.php</strong> to activate this section.<br><br>Run <strong>hiring.sql</strong> in your database first.</p></div>';
    });
}

const badgeMap  = {'Full Time':'b-full','Part Time':'b-part','Contract':'b-contract','Daily Wage':'b-daily'};
const skillIcon = {'Tailoring':'✂️','Farming':'🌾','Electrician':'⚡','Computer':'💻'};

function renderJobs(jobs){
    const grid    = document.getElementById('jobsGrid');
    const countEl = document.getElementById('jobsCount');
    countEl.textContent = jobs.length + ' job' + (jobs.length!==1?'s':'') + ' found';

    if(!jobs.length){
        grid.innerHTML = '<div class="no-jobs" style="grid-column:1/-1;"><div class="no-jobs-icon">🔍</div><p>No jobs found. Try different filters.</p></div>';
        return;
    }

    grid.innerHTML = jobs.map(j => {
        const badge = badgeMap[j.job_type]   || 'b-full';
        const icon  = skillIcon[j.skill_required] || '🛠️';
        const days  = Math.floor((Date.now() - new Date(j.posted_at)) / 86400000);
        const ago   = days===0 ? 'Today' : days===1 ? '1 day ago' : days+' days ago';
        const desc  = j.description ? j.description.substring(0,110)+'...' : '';
        return `
        <div class="job-card">
            <div class="job-inner">
                <span class="job-badge ${badge}">${j.job_type}</span>
                <div class="job-title">${j.job_title}</div>
                <div class="job-company">🏢 ${j.company} · ${j.employer_name}</div>
                <div class="job-tags">
                    <div class="jtag">${icon} <strong>${j.skill_required}</strong></div>
                    <div class="jtag">📍 <strong>${j.location}</strong></div>
                    <div class="jtag">💰 <strong style="color:#2D7D46">${j.salary}</strong></div>
                    <div class="jtag">👥 <strong>${j.vacancies}</strong> vacancy</div>
                </div>
                ${desc ? `<div class="job-desc">${desc}</div>` : ''}
            </div>
            <div class="job-footer">
                <div class="job-meta"><span class="gdot"></span> ${j.applied_count} applied · ${ago}</div>
                <button class="apply-btn" onclick='openApply(${JSON.stringify(j)})'>Apply Now →</button>
            </div>
        </div>`;
    }).join('');
}

function filterJobs(){
    loadJobs(
        document.getElementById('fSkill').value,
        document.getElementById('fType').value,
        document.getElementById('fLoc').value
    );
}
function clearFilters(){
    document.getElementById('fSkill').value = '';
    document.getElementById('fType').value  = '';
    document.getElementById('fLoc').value   = '';
    loadJobs();
}

/* ── Apply Modal ── */
function openApply(job){
    document.getElementById('aJobId').value = job.id;
    document.getElementById('mTitle').textContent = 'Apply: ' + job.job_title;
    document.getElementById('mMeta').textContent  = '🏢 ' + job.company + ' · ' + job.location + ' · ' + job.salary;
    document.getElementById('overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeModal(){
    document.getElementById('overlay').classList.remove('open');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if(e.key==='Escape') closeModal(); });
document.getElementById('overlay').addEventListener('click', function(e){
    if(e.target===this) closeModal();
});

document.getElementById('applyForm').addEventListener('submit', function(e){
    e.preventDefault();
    const data = new FormData(this);
    data.append('apply','1');
    fetch('apply_job.php', {method:'POST', body:data})
    .then(r => r.json())
    .then(res => {
        closeModal();
        showToast(res.success?'success':'error',
            res.success ? '✅ Application submitted! We will contact you soon.' : '⚠️ '+(res.msg||'Something went wrong.'));
        if(res.success){ loadJobs(); jobsLoaded=false; loadJobs(); }
    })
    .catch(() => showToast('error','⚠️ Something went wrong.'));
});

function showToast(type, msg){
    const t = document.getElementById('toast');
    t.className = 'toast '+type;
    t.innerHTML = msg;
    t.style.display = 'flex';
    setTimeout(() => t.style.display='none', 5000);
}

/* ── Language switch (original logic + new hiring keys) ── */
const translations = {
    en:{
        title:"DeshSkill Hub", subtitle:"Empowering Rural Skills",
        hello:"Hello 👋", choose:"Choose a skill you want to learn",
        logout:"Logout",
        home:"Home", skills:"Skills", hiring:"Hiring", videos:"Videos", upload:"Upload",
        loadingJobs:"Loading jobs...",

        /* Hiring section */
        jobBoard:"Local Job Openings",

        /* Filter bar */
        fAllSkills:"🛠️ All Skills",
        fTailoring:"✂️ Tailoring",
        fFarming:"🌾 Farming",
        fElectrician:"⚡ Electrician",
        fComputer:"💻 Computer",
        fAllTypes:"📋 All Types",
        fFullTime:"Full Time",
        fPartTime:"Part Time",
        fContract:"Contract",
        fDailyWage:"Daily Wage",
        btnSearch:"Search",
        btnClear:"Clear",

        /* Apply modal */
        applyFor:"Apply for Job",
        lFullName:"Full Name",
        lPhone:"Phone",
        lEmail:"Email",
        lVillage:"Village / City",
        lSkill:"Your Skill",
        selSkill:"Select",
        optTailoring:"Tailoring",
        optFarming:"Farming",
        optElectrician:"Electrician",
        optComputer:"Computer",
        optOther:"Other",
        lExperience:"Experience",
        expFresher:"Fresher (No experience)",
        expLess1:"Less than 1 year",
        exp1to2:"1-2 years",
        exp3to5:"3-5 years",
        exp5plus:"5+ years",
        lWhyHire:"Why should we hire you? (Optional)",
        submitBtn:"Submit Application · దరఖాస్తు పంపండి",

        /* Skill cards */
        s0n:"Tailoring",      s0d:"Stitching & garment making",
        s1n:"Farming",        s1d:"Modern agriculture",
        s2n:"Electrician",    s2d:"Wiring & repairs",
        s3n:"Computer Skills",s3d:"Basics & online services"
    },
    te:{
        title:"దేశ్కిల్ హబ్", subtitle:"గ్రామీణ నైపుణ్యాలకు శక్తినిచ్చేది",
        hello:"హలో 👋", choose:"మీరు నేర్చుకోవాలనుకునే నైపుణ్యాన్ని ఎంచుకోండి",
        logout:"లాగ్ అవుట్",
        home:"హోమ్", skills:"నైపుణ్యాలు", hiring:"నియామకం", videos:"వీడియోలు", upload:"అప్‌లోడ్",
        loadingJobs:"ఉద్యోగాలు లోడవుతున్నాయి...",

        /* Hiring section */
        jobBoard:"స్థానిక ఉద్యోగ అవకాశాలు",

        /* Filter bar */
        fAllSkills:"🛠️ అన్ని నైపుణ్యాలు",
        fTailoring:"✂️ దర్జీ పని",
        fFarming:"🌾 వ్యవసాయం",
        fElectrician:"⚡ ఎలక్ట్రిషియన్",
        fComputer:"💻 కంప్యూటర్",
        fAllTypes:"📋 అన్ని రకాలు",
        fFullTime:"పూర్తి సమయం",
        fPartTime:"పార్ట్ టైమ్",
        fContract:"కాంట్రాక్ట్",
        fDailyWage:"రోజువారీ వేతనం",
        btnSearch:"వెతకండి",
        btnClear:"తీసివేయి",

        /* Apply modal */
        applyFor:"ఉద్యోగానికి దరఖాస్తు చేయండి",
        lFullName:"పూర్తి పేరు",
        lPhone:"ఫోన్ నంబర్",
        lEmail:"ఇమెయిల్",
        lVillage:"గ్రామం / పట్టణం",
        lSkill:"మీ నైపుణ్యం",
        selSkill:"ఎంచుకోండి",
        optTailoring:"దర్జీ పని",
        optFarming:"వ్యవసాయం",
        optElectrician:"ఎలక్ట్రిషియన్",
        optComputer:"కంప్యూటర్",
        optOther:"ఇతరములు",
        lExperience:"అనుభవం",
        expFresher:"నూతన అభ్యర్థి (అనుభవం లేదు)",
        expLess1:"1 సంవత్సరం కంటే తక్కువ",
        exp1to2:"1-2 సంవత్సరాలు",
        exp3to5:"3-5 సంవత్సరాలు",
        exp5plus:"5+ సంవత్సరాలు",
        lWhyHire:"మిమ్మల్ని ఎందుకు తీసుకోవాలి? (ఐచ్ఛికం)",
        submitBtn:"దరఖాస్తు పంపండి",

        /* Skill cards */
        s0n:"దర్జీ పని",           s0d:"కుట్టు మరియు వస్త్ర తయారీ",
        s1n:"వ్యవసాయం",            s1d:"ఆధునిక సాగు పద్ధతులు",
        s2n:"ఎలక్ట్రిషియన్",      s2d:"వైరింగ్ మరియు మరమ్మత్తులు",
        s3n:"కంప్యూటర్ నైపుణ్యాలు",s3d:"మూలాలు మరియు ఆన్‌లైన్ సేవలు"
    }
};

function changeLanguage(lang){
    const t = translations[lang];

    /* Translate all .lt[data-k] elements */
    document.querySelectorAll('.lt[data-k]').forEach(el => {
        const k = el.getAttribute('data-k');
        if(t[k] !== undefined) el.textContent = t[k];
    });

    /* Update input/textarea placeholders */
    document.querySelectorAll('.lt-ph').forEach(el => {
        const ph = el.getAttribute('data-ph-' + lang);
        if(ph) el.placeholder = ph;
    });

    /* Update filter input placeholder */
    const fLoc = document.getElementById('fLoc');
    if(fLoc){
        fLoc.placeholder = lang === 'te' ? '📍 స్థానం వెతకండి...' : '📍 Search location...';
    }
}
</script>

</body>
</html>