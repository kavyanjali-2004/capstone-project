<?php
session_start();

// ══════════════════════════════════════════════
//  DB CONNECTION
// ══════════════════════════════════════════════
$host   = "localhost";
$dbname = "deshskill";
$dbuser = "root";
$dbpass = "";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}

$lang    = $_GET['lang'] ?? $_SESSION['elec_lang'] ?? 'en';
$_SESSION['elec_lang'] = $lang;
$user_id = $_SESSION['user_id'] ?? 1;
$isTe    = ($lang === 'te');

// ══════════════════════════════════════════════
//  LOCAL VIDEOS — place .mp4 files in /videos/electrician/
// ══════════════════════════════════════════════
$videos = [
['file'=>'e1.mp4',
 'en'=>['title'=>'Electrical Safety Rules','desc'=>'Essential safety precautions every electrician must follow before starting any work.'],
 'te'=>['title'=>'విద్యుత్ భద్రతా నియమాలు','desc'=>'పని ప్రారంభించే ముందు ప్రతి ఎలక్ట్రీషియన్ పాటించవలసిన భద్రతా జాగ్రత్తలు.'],
 'mins'=>14],

['file'=>'e2.mp4',
 'en'=>['title'=>'Basic House Wiring','desc'=>'Step-by-step guide to house wiring — live, neutral and earth wire identification.'],
 'te'=>['title'=>'బేసిక్ హౌస్ వైరింగ్','desc'=>'ఇంటి వైరింగ్‌కు దశలవారీ గైడ్ — లైవ్, న్యూట్రల్ మరియు ఎర్త్ వైర్ గుర్తింపు.'],
 'mins'=>20],

['file'=>'e3.mp4',
 'en'=>['title'=>'Reading Circuit Diagrams','desc'=>'How to read and understand basic electrical circuit diagrams and symbols.'],
 'te'=>['title'=>'సర్క్యూట్ డయాగ్రమ్‌లు చదవడం','desc'=>'బేసిక్ ఎలక్ట్రికల్ సర్క్యూట్ డయాగ్రమ్‌లు మరియు చిహ్నాలను అర్థం చేసుకోవడం.'],
 'mins'=>18],

['file'=>'e4.mp4',
 'en'=>['title'=>'Installing Switches & Sockets','desc'=>'Correct way to install electrical switches, sockets, and distribution boards.'],
 'te'=>['title'=>'స్విచ్‌లు & సాకెట్లు ఇన్‌స్టాల్ చేయడం','desc'=>'ఎలక్ట్రికల్ స్విచ్‌లు, సాకెట్లు మరియు డిస్ట్రిబ్యూషన్ బోర్డులను సరిగ్గా ఇన్‌స్టాల్ చేయడం.'],
 'mins'=>22],

['file'=>'tools_guide.mp4',
 'en'=>['title'=>'Electrician Tools & Equipment','desc'=>'Complete guide to tools — multimeter, wire stripper, screwdrivers, pliers and more.'],
 'te'=>['title'=>'ఎలక్ట్రీషియన్ సాధనాలు & పరికరాలు','desc'=>'సాధనాలకు సంపూర్ణ గైడ్ — మల్టీమీటర్, వైర్ స్ట్రిప్పర్, స్క్రూడ్రైవర్లు, ప్లయర్లు మరియు మరెన్నో.'],
 'mins'=>16],

['file'=>'home_repairs.mp4',
 'en'=>['title'=>'Common Home Electrical Repairs','desc'=>'Fix fan, lights, MCB tripping and other common electrical problems at home.'],
 'te'=>['title'=>'సాధారణ గృహ విద్యుత్ మరమ్మతులు','desc'=>'ఫ్యాన్, లైట్లు, MCB ట్రిప్పింగ్ మరియు ఇంటిలో సాధారణ విద్యుత్ సమస్యలను పరిష్కరించండి.'],
 'mins'=>19],
];

// ══════════════════════════════════════════════
//  JOB / SALARY INFO — hardcoded
// ══════════════════════════════════════════════
$jobs = [
    ['icon'=>'🏠','en'=>'Home Electrician',            'te'=>'హోమ్ ఎలక్ట్రీషియన్',
     'salary_en'=>'₹8,000 – ₹15,000/month',           'salary_te'=>'₹8,000 – ₹15,000/నెల',
     'demand'=>'high',   'exp_en'=>'0–2 years',        'exp_te'=>'0–2 సంవత్సరాలు'],
    ['icon'=>'🏗️','en'=>'Construction Electrician',   'te'=>'నిర్మాణ ఎలక్ట్రీషియన్',
     'salary_en'=>'₹12,000 – ₹22,000/month',          'salary_te'=>'₹12,000 – ₹22,000/నెల',
     'demand'=>'high',   'exp_en'=>'1–3 years',        'exp_te'=>'1–3 సంవత్సరాలు'],
    ['icon'=>'🏭','en'=>'Industrial Electrician',      'te'=>'పారిశ్రామిక ఎలక్ట్రీషియన్',
     'salary_en'=>'₹18,000 – ₹35,000/month',          'salary_te'=>'₹18,000 – ₹35,000/నెల',
     'demand'=>'medium', 'exp_en'=>'3–5 years',        'exp_te'=>'3–5 సంవత్సరాలు'],
    ['icon'=>'⚡','en'=>'Self-Employed / Contractor',  'te'=>'స్వయం ఉపాధి / కాంట్రాక్టర్',
     'salary_en'=>'₹25,000 – ₹60,000/month',          'salary_te'=>'₹25,000 – ₹60,000/నెల',
     'demand'=>'high',   'exp_en'=>'2+ years',         'exp_te'=>'2+ సంవత్సరాలు'],
];

// ══════════════════════════════════════════════
//  SAFETY TIPS — hardcoded
// ══════════════════════════════════════════════
$safety = [
    ['icon'=>'🔌','en'=>'Always switch OFF the MCB before working on any circuit.',
                  'te'=>'ఏ సర్క్యూట్‌లో పని చేయడానికి ముందు MCB ఆఫ్ చేయండి.'],
    ['icon'=>'🧤','en'=>'Wear insulated gloves and rubber-soled shoes at all times.',
                  'te'=>'ఎల్లప్పుడూ ఇన్సులేటెడ్ గ్లవ్స్ మరియు రబ్బర్ జోళ్ళు ధరించండి.'],
    ['icon'=>'🔴','en'=>'Never work on live wires. Test with a tester before touching.',
                  'te'=>'లైవ్ వైర్లపై పని చేయకండి. తాకే ముందు టెస్టర్‌తో పరీక్షించండి.'],
    ['icon'=>'🏷️','en'=>'Put a "Do Not Switch ON" tag on the MCB while working.',
                  'te'=>'పని చేస్తున్నప్పుడు MCB పై "స్విచ్ ఆన్ చేయకండి" అని ట్యాగ్ పెట్టండి.'],
    ['icon'=>'💧','en'=>'Never work near water or in wet conditions.',
                  'te'=>'నీటి దగ్గర లేదా తడి పరిస్థితులలో పని చేయకండి.'],
    ['icon'=>'🧯','en'=>'Always keep a fire extinguisher nearby when doing major work.',
                  'te'=>'ప్రధాన పని చేసేటప్పుడు ఎల్లప్పుడూ దగ్గరలో అగ్నిమాపక పరికరం ఉంచండి.'],
];

// ══════════════════════════════════════════════
//  QUIZ — hardcoded, 100% client-side
// ══════════════════════════════════════════════
$quizzes = [
    ['id'=>1,
     'en'=>'What color is the LIVE wire in Indian electrical systems?',
     'te'=>'భారతీయ విద్యుత్ వ్యవస్థలో LIVE వైర్ రంగు ఏమిటి?',
     'opts'=>['a'=>['en'=>'Black','te'=>'నలుపు'],
              'b'=>['en'=>'Green','te'=>'ఆకుపచ్చ'],
              'c'=>['en'=>'Red','te'=>'ఎరుపు'],
              'd'=>['en'=>'Yellow','te'=>'పసుపు']],
     'ans'=>'c',
     'exp'=>['en'=>'In India, RED = Live wire, BLACK = Neutral wire, GREEN = Earth wire. Always remember this before starting work.',
             'te'=>'భారతదేశంలో, ఎరుపు = లైవ్ వైర్, నలుపు = న్యూట్రల్ వైర్, ఆకుపచ్చ = ఎర్త్ వైర్. పని ప్రారంభించే ముందు ఇది ఎల్లప్పుడూ గుర్తుంచుకోండి.']],

    ['id'=>2,
     'en'=>'What tool is used to measure voltage, current and resistance?',
     'te'=>'వోల్టేజ్, కరెంట్ మరియు రెసిస్టెన్స్ కొలవడానికి ఏ సాధనం వాడతారు?',
     'opts'=>['a'=>['en'=>'Voltmeter','te'=>'వోల్టమీటర్'],
              'b'=>['en'=>'Multimeter','te'=>'మల్టీమీటర్'],
              'c'=>['en'=>'Ammeter','te'=>'అమ్మీటర్'],
              'd'=>['en'=>'Tester','te'=>'టెస్టర్']],
     'ans'=>'b',
     'exp'=>['en'=>'A Multimeter measures voltage (V), current (A) and resistance (Ω) — the most important tool for any electrician.',
             'te'=>'మల్టీమీటర్ వోల్టేజ్ (V), కరెంట్ (A) మరియు రెసిస్టెన్స్ (Ω) కొలుస్తుంది — ఇది ఏ ఎలక్ట్రీషియన్‌కైనా అత్యంత ముఖ్యమైన సాధనం.']],

    ['id'=>3,
     'en'=>'What is the purpose of the EARTH wire in a circuit?',
     'te'=>'సర్క్యూట్‌లో EARTH వైర్ యొక్క ఉద్దేశ్యం ఏమిటి?',
     'opts'=>['a'=>['en'=>'Carry power to appliances','te'=>'పరికరాలకు విద్యుత్ పంపించడం'],
              'b'=>['en'=>'Complete the circuit','te'=>'సర్క్యూట్‌ను పూర్తి చేయడం'],
              'c'=>['en'=>'Safety – prevent electric shock','te'=>'భద్రత – ఎలక్ట్రిక్ షాక్ నివారించడం'],
              'd'=>['en'=>'Reduce voltage','te'=>'వోల్టేజ్ తగ్గించడం']],
     'ans'=>'c',
     'exp'=>['en'=>'The Earth wire provides a safe path for fault current to flow into the ground, protecting people from electric shock.',
             'te'=>'ఎర్త్ వైర్ లోపం కరెంట్ భూమిలోకి ప్రవహించడానికి సురక్షితమైన మార్గాన్ని అందిస్తుంది, ప్రజలను ఎలక్ట్రిక్ షాక్ నుండి రక్షిస్తుంది.']],

    ['id'=>4,
     'en'=>'What does MCB stand for in electrical systems?',
     'te'=>'విద్యుత్ వ్యవస్థలో MCB అంటే ఏమిటి?',
     'opts'=>['a'=>['en'=>'Main Circuit Breaker','te'=>'మెయిన్ సర్క్యూట్ బ్రేకర్'],
              'b'=>['en'=>'Miniature Circuit Breaker','te'=>'మినియేచర్ సర్క్యూట్ బ్రేకర్'],
              'c'=>['en'=>'Motor Control Board','te'=>'మోటార్ కంట్రోల్ బోర్డ్'],
              'd'=>['en'=>'Manual Control Box','te'=>'మాన్యువల్ కంట్రోల్ బాక్స్']],
     'ans'=>'b',
     'exp'=>['en'=>'MCB = Miniature Circuit Breaker. It automatically switches off when there is excess current, protecting your wiring from damage.',
             'te'=>'MCB = మినియేచర్ సర్క్యూట్ బ్రేకర్. అధిక కరెంట్ వచ్చినప్పుడు ఇది స్వయంచాలకంగా ఆఫ్ అవుతుంది, మీ వైరింగ్‌ను నష్టం నుండి రక్షిస్తుంది.']],

    ['id'=>5,
     'en'=>'How many volts is the standard household supply in India?',
     'te'=>'భారతదేశంలో స్టాండర్డ్ గృహ విద్యుత్ సరఫరా ఎన్ని వోల్ట్లు?',
     'opts'=>['a'=>['en'=>'110V','te'=>'110V'],
              'b'=>['en'=>'220V','te'=>'220V'],
              'c'=>['en'=>'380V','te'=>'380V'],
              'd'=>['en'=>'440V','te'=>'440V']],
     'ans'=>'b',
     'exp'=>['en'=>'India uses 220–240V AC at 50Hz for household supply. Industrial supply is 440V (3-phase). Always check before working.',
             'te'=>'భారతదేశంలో గృహ విద్యుత్ సరఫరాకు 220–240V AC 50Hz వాడతారు. పారిశ్రామిక సరఫరా 440V (3-ఫేజ్). పని చేయడానికి ముందు ఎల్లప్పుడూ తనిఖీ చేయండి.']],

    ['id'=>6,
     'en'=>'What is the first thing to do before repairing a faulty switch?',
     'te'=>'లోపభూయిష్ట స్విచ్‌ను రిపేర్ చేయడానికి ముందు మొదట ఏమి చేయాలి?',
     'opts'=>['a'=>['en'=>'Get your tools ready','te'=>'మీ సాధనాలు సిద్ధం చేసుకోండి'],
              'b'=>['en'=>'Switch OFF the MCB / main supply','te'=>'MCB / మెయిన్ సప్లై ఆఫ్ చేయండి'],
              'c'=>['en'=>'Test the switch with multimeter','te'=>'మల్టీమీటర్‌తో స్విచ్‌ను పరీక్షించండి'],
              'd'=>['en'=>'Remove the switch cover','te'=>'స్విచ్ కవర్‌ను తొలగించండి']],
     'ans'=>'b',
     'exp'=>['en'=>'ALWAYS switch off the MCB/main supply FIRST. Never work on live circuits. This is the most important safety rule.',
             'te'=>'ఎల్లప్పుడూ ముందు MCB/మెయిన్ సప్లై ఆఫ్ చేయండి. లైవ్ సర్క్యూట్లపై పని చేయకండి. ఇది అత్యంత ముఖ్యమైన భద్రతా నియమం.']],
];

// ══════════════════════════════════════════════
//  AJAX HANDLERS
// ══════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');

    if ($_POST['action'] === 'complete_lesson') {
        $idx = (int)$_POST['lesson_idx'];
        $pdo->prepare("INSERT IGNORE INTO electrician_progress (user_id,lesson_id,completed_at) VALUES (?,?,NOW())")->execute([$user_id,$idx]);
        $cnt = (int)$pdo->query("SELECT COUNT(*) FROM electrician_progress WHERE user_id=$user_id")->fetchColumn();
        echo json_encode(['success'=>true,'completed'=>$cnt]); exit;
    }

    if ($_POST['action'] === 'chat') {
        $msg  = strtolower(trim($_POST['message']??''));
        $stmt = $pdo->prepare("SELECT response_en,response_te FROM electrician_chat WHERE ? LIKE CONCAT('%',keyword,'%') LIMIT 1");
        $stmt->execute([$msg]);
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);
        $rep  = $row ? ($isTe?$row['response_te']:$row['response_en'])
                     : ($isTe?'క్షమించండి, దయచేసి మళ్ళీ వివరంగా అడగండి. ఉదా: "వైరింగ్ ఎలా చేయాలి"':'Sorry, I could not find an answer. Try asking about wiring, safety, tools, or MCB.');
        echo json_encode(['reply'=>$rep]); exit;
    }
    exit;
}

// Progress from DB
$completed_ids = [];
try { $completed_ids = $pdo->query("SELECT lesson_id FROM electrician_progress WHERE user_id=$user_id")->fetchAll(PDO::FETCH_COLUMN); } catch(Exception $e){}
$prog_count   = count($completed_ids);
$toggle_lang  = $isTe ? 'en' : 'te';
$toggle_label = $isTe ? 'Switch to English' : 'తెలుగులో చదవండి';
?>
<!DOCTYPE html>
<html lang="<?= $isTe?'te':'en' ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= $isTe?'ఎలక్ట్రీషియన్ మాడ్యూల్':'Electrician Module' ?> | DeshSkill Hub</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Tiro+Telugu&family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
  .back-btn{
  background:#ffffff;
  color:#1a6b3c;
  padding:6px 18px;
  border-radius:30px;
  font-weight:700;
  font-size:.75rem;
  text-decoration:none;
  margin-right:12px;
  transition:0.2s;
}
.back
:root{
  --pri:#e65100;--p2:#f57c00;--p3:#ff9800;
  --gold:#ffc107;--yellow:#fff8e1;
  --dark:#1a1200;--text:#2d1a00;--muted:#795548;
  --bg:#fff8f0;--card:#fff;--border:#ffe0b2;
  --shad:0 4px 20px rgba(230,81,0,.11);--r:16px;
  --f:'Poppins','Tiro Telugu',sans-serif;
  --safe:#d32f2f;--tip:#1565c0;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:var(--f);background:var(--bg);color:var(--text);padding-bottom:80px}
/* NAV */
.tnav{background:linear-gradient(135deg,#bf360c,#e65100);padding:0 20px;position:sticky;top:0;z-index:100;box-shadow:0 2px 12px rgba(0,0,0,.3)}
.ni{max-width:1100px;margin:auto;display:flex;align-items:center;justify-content:space-between;height:62px}
.logo{color:#fff;font-weight:800;font-size:1.1rem;display:flex;align-items:center;gap:8px}
.nlinks{display:flex;gap:4px}
.nlinks a{color:rgba(255,255,255,.78);text-decoration:none;font-size:.78rem;font-weight:600;padding:6px 11px;border-radius:30px;transition:.2s}
.nlinks a:hover{background:rgba(255,255,255,.15);color:#fff}
.lbtn{background:var(--gold);color:var(--dark);border:none;padding:7px 13px;border-radius:30px;font-weight:700;font-size:.78rem;cursor:pointer;font-family:var(--f)}
/* HERO */
.hero{background:linear-gradient(135deg,#bf360c,#e65100 45%,#f57c00);padding:44px 20px 56px;text-align:center;position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60'%3E%3Ccircle cx='30' cy='30' r='1.5' fill='rgba(255,255,255,0.07)'/%3E%3C/svg%3E")}
.h-ic{font-size:3.5rem;display:block;margin-bottom:10px}
.hero h1{color:#fff;font-size:1.9rem;font-weight:800;margin-bottom:8px;position:relative}
.hero p{color:rgba(255,255,255,.88);font-size:.95rem;max-width:480px;margin:auto;position:relative}
/* STRIP */
.pstrip{background:#4e342e;display:flex;justify-content:center;flex-wrap:wrap}
.pi{padding:13px 26px;text-align:center;border-right:1px solid rgba(255,255,255,.18)}
.pi:last-child{border-right:none}
.pnum{font-size:1.5rem;font-weight:800;color:var(--gold)}
.plbl{font-size:.73rem;color:rgba(255,255,255,.82);display:block}
/* LAYOUT */
.wrap{max-width:1100px;margin:0 auto;padding:0 16px}
.sec{padding:38px 0 8px}
.sh{display:flex;align-items:center;gap:12px;margin-bottom:22px;padding-bottom:12px;border-bottom:3px solid var(--gold)}
.si{font-size:1.7rem}
.sh h2{font-size:1.25rem;font-weight:700;color:var(--pri)}
.sh p{font-size:.83rem;color:var(--muted);margin-top:2px}
.g2{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.g3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.g4{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.g2s{display:grid;grid-template-columns:repeat(2,1fr);gap:13px}
@media(max-width:900px){.g3{grid-template-columns:1fr 1fr}.g4{grid-template-columns:1fr 1fr}}
@media(max-width:768px){.g2,.g3,.g4,.g2s{grid-template-columns:1fr}.hero h1{font-size:1.4rem}.nlinks{display:none}}
/* CARD */
.card{background:var(--card);border-radius:var(--r);box-shadow:var(--shad);padding:22px;border:1px solid var(--border);transition:transform .2s,box-shadow .2s}
.card:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(230,81,0,.16)}
/* FORMS */
.fg{margin-bottom:13px}
.fg label{font-size:.83rem;font-weight:600;color:var(--pri);display:block;margin-bottom:4px}
.fg input,.fg select{width:100%;padding:10px 13px;border:2px solid var(--border);border-radius:10px;font-family:var(--f);font-size:.88rem;background:#fff8f0;transition:border-color .2s}
.fg input:focus,.fg select:focus{outline:none;border-color:var(--p2);background:#fff}
/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:6px;padding:10px 22px;border-radius:30px;border:none;font-family:var(--f);font-weight:700;font-size:.88rem;cursor:pointer;transition:all .2s}
.bp{background:var(--pri);color:#fff}.bp:hover{background:var(--p2);transform:scale(1.03)}
.bs{background:var(--gold);color:var(--dark)}.bs:hover{background:#ffb300}
.bfw{width:100%;justify-content:center}
/* RESULT */
.rb{margin-top:14px;padding:16px;border-radius:12px;background:#fff3e0;border-left:4px solid var(--p2);display:none}
.rb.show{display:block;animation:fi .3s ease}
.rb h4{color:var(--pri);font-size:.92rem;margin-bottom:7px}
.rb p{font-size:.86rem;line-height:1.65}
@keyframes fi{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}
/* VIDEOS */
.vc{border-radius:var(--r);overflow:hidden;box-shadow:var(--shad);background:var(--card)}
.vt{height:165px;background:linear-gradient(135deg,#bf360c,#f57c00);display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative;overflow:hidden}
.vt video{width:100%;height:100%;object-fit:cover;pointer-events:none}
.vfb{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:2.8rem;background:linear-gradient(135deg,#bf360c,#f57c00)}
.pbtn{position:absolute;width:52px;height:52px;background:rgba(255,255,255,.92);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;transition:transform .2s;box-shadow:0 2px 10px rgba(0,0,0,.2)}
.vt:hover .pbtn{transform:scale(1.1)}
.vi{padding:13px}
.vi h4{font-size:.9rem;font-weight:700;margin-bottom:3px}
.vi p{font-size:.76rem;color:var(--muted);margin-bottom:11px}
.vmeta{display:flex;gap:7px;align-items:center;flex-wrap:wrap}
.vtag{background:#fff3e0;color:var(--pri);padding:3px 9px;border-radius:20px;font-size:.7rem;font-weight:600}
.dbadge{background:var(--gold);color:var(--dark);padding:3px 9px;border-radius:20px;font-size:.7rem;font-weight:600}
/* JOB CARDS */
.jcard{background:var(--card);border-radius:14px;padding:20px;border:1px solid var(--border);box-shadow:var(--shad);transition:transform .2s}
.jcard:hover{transform:translateY(-3px)}
.j-icon{font-size:2.2rem;display:block;margin-bottom:10px}
.j-title{font-size:.95rem;font-weight:700;color:var(--text);margin-bottom:6px}
.j-salary{font-size:1.05rem;font-weight:800;color:var(--pri);margin-bottom:6px}
.j-row{display:flex;gap:8px;flex-wrap:wrap;margin-top:8px}
.jtag{font-size:.72rem;padding:3px 10px;border-radius:20px;font-weight:600}
.jtag.exp{background:#fff3e0;color:var(--pri)}
.jtag.dem-high{background:#e8f5e9;color:#2e7d32}
.jtag.dem-medium{background:#fff8e1;color:#f57f17}
/* SAFETY */
.stip{background:var(--card);border-radius:14px;padding:16px 18px;border:2px solid #ffcdd2;display:flex;align-items:flex-start;gap:13px;transition:transform .2s}
.stip:hover{transform:translateY(-2px)}
.stip-ic{font-size:1.7rem;flex-shrink:0;margin-top:2px}
.stip-txt{font-size:.87rem;line-height:1.6;color:var(--text);font-weight:500}
.safety-warn{background:linear-gradient(135deg,#d32f2f,#b71c1c);color:#fff;border-radius:14px;padding:16px 20px;display:flex;align-items:center;gap:12px;margin-bottom:20px;font-weight:700;font-size:.9rem}
/* QUIZ */
.qgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
@media(max-width:900px){.qgrid{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.qgrid{grid-template-columns:1fr}}
.qcard{background:var(--card);border-radius:var(--r);padding:20px;border:1px solid var(--border);box-shadow:var(--shad)}
.qnum{font-size:.7rem;font-weight:700;color:var(--muted);margin-bottom:5px;text-transform:uppercase;letter-spacing:.06em}
.qtxt{font-size:.92rem;font-weight:700;color:var(--text);margin-bottom:14px;line-height:1.5}
.qopts{display:grid;gap:8px}
.qo{width:100%;padding:10px 13px;border-radius:10px;border:2px solid var(--border);background:#fff8f0;cursor:pointer;font-size:.86rem;font-family:var(--f);font-weight:500;text-align:left;transition:all .2s;line-height:1.4}
.qo:hover:not(:disabled){border-color:var(--p2);background:#fff3e0}
.qo.correct{border-color:#2e7d32!important;background:#e8f5e9!important;color:#1b5e20!important;font-weight:700!important}
.qo.wrong{border-color:#c62828!important;background:#ffebee!important;color:#b71c1c!important}
.qexp{margin-top:11px;padding:11px 13px;background:#fff8e1;border-radius:10px;font-size:.81rem;line-height:1.65;border-left:3px solid var(--gold);display:none}
.qscore{margin-top:22px;padding:20px;background:linear-gradient(135deg,#bf360c,#f57c00);border-radius:16px;text-align:center;color:#fff;font-size:1.1rem;font-weight:800;display:none}
/* CHAT */
.cwin{height:295px;overflow-y:auto;padding:13px;background:#fff8f0;border-radius:12px;border:1px solid var(--border);margin-bottom:11px;scroll-behavior:smooth}
.cm2{margin-bottom:11px;display:flex;gap:9px;animation:fi .25s ease}
.cm2.bot{flex-direction:row}.cm2.user{flex-direction:row-reverse}
.cav{width:33px;height:33px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.95rem;flex-shrink:0}
.bot .cav{background:var(--pri);color:#fff}.user .cav{background:var(--gold);color:var(--dark)}
.cbbl{max-width:78%;padding:8px 12px;border-radius:14px;font-size:.84rem;line-height:1.55}
.bot .cbbl{background:#fff;border:1px solid var(--border);border-radius:4px 14px 14px 14px}
.user .cbbl{background:var(--pri);color:#fff;border-radius:14px 4px 14px 14px}
.crow{display:flex;gap:9px;align-items:center}
/* UPLOAD */
.upa{border:3px dashed var(--border);border-radius:13px;padding:26px;text-align:center;cursor:pointer;transition:.25s;background:#fff8f0;position:relative}
.upa:hover{border-color:var(--p2);background:#fff3e0}
.upa input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.uic{font-size:2.3rem;display:block;margin-bottom:5px}
#pimg{width:100%;max-height:165px;object-fit:contain;border-radius:10px;margin:9px 0;display:none}
/* VIDEO MODAL */
.vmod{display:none;position:fixed;inset:0;background:rgba(0,0,0,.88);z-index:500;align-items:center;justify-content:center;padding:14px}
.vmod.open{display:flex}
.vmi{background:#000;width:100%;max-width:880px;border-radius:18px;overflow:hidden}
.vmh{background:#111;padding:13px 17px;display:flex;align-items:center;justify-content:space-between}
.vmtl{color:#fff;font-size:.92rem;font-weight:600;flex:1;margin-right:10px}
.vcl{background:rgba(255,255,255,.15);border:none;color:#fff;width:33px;height:33px;border-radius:50%;cursor:pointer;font-size:1.05rem;display:flex;align-items:center;justify-content:center}
#vply{width:100%;max-height:72vh;background:#000;display:block}
/* TOAST */
.toast{position:fixed;bottom:86px;right:18px;background:var(--pri);color:#fff;padding:11px 20px;border-radius:30px;font-weight:700;font-size:.83rem;box-shadow:0 4px 16px rgba(0,0,0,.2);transform:translateY(100px);opacity:0;transition:.35s;z-index:999}
.toast.show{transform:translateY(0);opacity:1}
/* BOTTOM NAV */
.bnav{position:fixed;bottom:0;left:0;right:0;background:#fff;border-top:1px solid var(--border);display:flex;padding:5px 0;box-shadow:0 -2px 10px rgba(0,0,0,.08);z-index:100}
.bnav a{flex:1;display:flex;flex-direction:column;align-items:center;text-decoration:none;color:var(--muted);font-size:.62rem;font-weight:600;padding:4px;transition:color .2s}
.bnav a:hover{color:var(--pri)}
.bic{font-size:1.25rem;margin-bottom:2px}
.note{font-size:.72rem;color:var(--muted);margin-top:9px;font-style:italic}
</style>
</head>
<body>

<!-- NAV -->
<nav class="tnav">
  <div class="ni">
  <div style="display:flex;align-items:center;gap:12px;">
  <a href="skills.php" class="back-btn">Back</a>
  <div class="logo"><span>🌾</span> DeshSkill Hub</div>
</div>
    <div class="nlinks">
      <a href="#home"><?= $isTe?'హోమ్':'Home' ?></a>
      <a href="#videos"><?= $isTe?'వీడియోలు':'Videos' ?></a>
      <a href="#tools"><?= $isTe?'AI సాధనాలు':'AI Tools' ?></a>
      <a href="#jobs"><?= $isTe?'ఉద్యోగాలు':'Jobs' ?></a>
      <a href="#safety"><?= $isTe?'భద్రత':'Safety' ?></a>
      <a href="#quiz"><?= $isTe?'క్విజ్':'Quiz' ?></a>
    </div>
    <a href="?lang=<?= $toggle_lang ?>"><button class="lbtn">🌐 <?= $toggle_label ?></button></a>
  </div>
</nav>

<!-- HERO -->
<section class="hero" id="home">
  <span class="h-ic">⚡</span>
  <h1><?= $isTe?'ఎలక్ట్రీషియన్ మాడ్యూల్‌కు స్వాగతం':'Welcome to Electrician Module' ?></h1>
  <p><?= $isTe?'సురక్షితంగా నేర్చుకోండి, నైపుణ్యంగా పని చేయండి, స్వాతంత్ర్యంగా సంపాదించండి':'Learn safely, work skillfully, earn independently' ?></p>
</section>

<!-- PROGRESS STRIP -->
<div class="pstrip">
  <div class="pi"><div class="pnum" id="pcnt"><?= $prog_count ?></div><span class="plbl"><?= $isTe?'పూర్తయిన పాఠాలు':'Lessons Completed' ?></span></div>
  <div class="pi"><div class="pnum"><?= count($videos) ?></div><span class="plbl"><?= $isTe?'మొత్తం పాఠాలు':'Total Lessons' ?></span></div>
  <div class="pi"><div class="pnum"><?= count($jobs) ?></div><span class="plbl"><?= $isTe?'ఉద్యోగ రకాలు':'Job Types' ?></span></div>
  <div class="pi"><div class="pnum"><?= count($quizzes) ?></div><span class="plbl"><?= $isTe?'క్విజ్ ప్రశ్నలు':'Quiz Questions' ?></span></div>
</div>

<!-- ══ VIDEOS ══ -->
<div class="wrap sec" id="videos">
  <div class="sh"><span class="si">📹</span>
    <div><h2><?= $isTe?'అభ్యాస వీడియోలు':'Learning Videos' ?></h2>
    <p><?= $isTe?'ఎలక్ట్రికల్ నైపుణ్యాలు నేర్చుకోండి':'Learn electrical skills step by step' ?></p></div>
  </div>
  <div class="g3">
    <?php foreach ($videos as $i => $v):
      $done  = in_array($i+1, $completed_ids);
      $title = $isTe ? $v['te']['title'] : $v['en']['title'];
      $desc  = $isTe ? $v['te']['desc']  : $v['en']['desc'];
      $src   = htmlspecialchars($v['file']);
      $post  = htmlspecialchars($v['poster']??'');
    ?>
    <div class="vc">
      <div class="vt" onclick="openVid('<?= $src ?>','<?= htmlspecialchars(addslashes($title)) ?>')">
        <video src="<?= $src ?>" <?= $post?"poster='$post'":'' ?> muted preload="metadata"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"></video>
        <div class="vfb" style="display:none">⚡</div>
        <div class="pbtn">▶</div>
      </div>
      <div class="vi">
        <h4><?= htmlspecialchars($title) ?></h4>
        <p><?= htmlspecialchars($desc) ?></p>
        <div class="vmeta">
          <span class="vtag">⏱ <?= $v['mins'] ?> min</span>
          <?php if ($done): ?>
            <span class="dbadge">✅ <?= $isTe?'పూర్తయింది':'Done' ?></span>
          <?php else: ?>
            <button class="btn bs" style="padding:4px 11px;font-size:.7rem" onclick="markDone(<?= $i+1 ?>,this)">
              <?= $isTe?'పూర్తి గుర్తించండి':'Mark Complete' ?>
            </button>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="note">📁 <?= $isTe?'మీ వీడియో ఫైల్‌లను /videos/electrician/ ఫోల్డర్‌లో ఉంచండి':'Place your .mp4 files inside the /videos/electrician/ folder' ?></p>
</div>

<!-- ══ AI TOOLS ══ -->
<div class="wrap sec" id="tools">
  <div class="sh"><span class="si">🤖</span>
    <div><h2><?= $isTe?'AI సాధనాలు':'AI Tools' ?></h2>
    <p><?= $isTe?'తక్షణ సహాయం మరియు నిపుణ సలహా పొందండి':'Get instant help and expert electrical advice' ?></p></div>
  </div>
  <div class="g2">
    <!-- WIRE IDENTIFIER -->
    <div class="card">
      <h3 style="color:var(--pri);margin-bottom:5px">🔌 <?= $isTe?'వైర్ రంగు గుర్తింపు':'Wire Color Identifier' ?></h3>
      <p style="font-size:.82rem;color:var(--muted);margin-bottom:14px"><?= $isTe?'వైర్ రంగు ఎంచుకుని దాని వివరాలు తెలుసుకోండి':'Select a wire color to identify its purpose' ?></p>
      <div class="fg">
        <label><?= $isTe?'వైర్ రంగు ఎంచుకోండి':'Select Wire Color' ?></label>
        <select id="wc-sel" onchange="identifyWire()">
          <option value=""><?= $isTe?'రంగు ఎంచుకోండి...':'Select a color...' ?></option>
          <option value="red"><?= $isTe?'ఎరుపు (Red)':'Red' ?></option>
          <option value="black"><?= $isTe?'నలుపు (Black)':'Black' ?></option>
          <option value="green"><?= $isTe?'ఆకుపచ్చ (Green)':'Green' ?></option>
          <option value="yellow"><?= $isTe?'పసుపు-ఆకుపచ్చ (Yellow-Green)':'Yellow-Green' ?></option>
          <option value="blue"><?= $isTe?'నీలం (Blue)':'Blue' ?></option>
          <option value="brown"><?= $isTe?'గోధుమ రంగు (Brown)':'Brown' ?></option>
        </select>
      </div>
      <div class="rb" id="wire-result">
        <h4 id="wire-title"></h4>
        <p id="wire-text"></p>
      </div>
    </div>

    <!-- FAULT CHECKER -->
    <div class="card">
      <h3 style="color:var(--pri);margin-bottom:5px">🔧 <?= $isTe?'విద్యుత్ సమస్య పరీక్షించు':'Electrical Fault Checker' ?></h3>
      <p style="font-size:.82rem;color:var(--muted);margin-bottom:14px"><?= $isTe?'మీ సమస్యను ఎంచుకుని పరిష్కారం తెలుసుకోండి':'Select your problem and get a fix' ?></p>
      <div class="fg">
        <label><?= $isTe?'సమస్య రకం':'Problem Type' ?></label>
        <select id="fault-sel" onchange="checkFault()">
          <option value=""><?= $isTe?'సమస్యను ఎంచుకోండి...':'Select a problem...' ?></option>
          <option value="mcb"><?= $isTe?'MCB తరచుగా ట్రిప్ అవుతోంది':'MCB keeps tripping' ?></option>
          <option value="fan"><?= $isTe?'ఫ్యాన్ నెమ్మదిగా తిరుగుతోంది':'Fan running slowly' ?></option>
          <option value="light"><?= $isTe?'లైట్ వెలగడం లేదు':'Light not working' ?></option>
          <option value="shock"><?= $isTe?'సాకెట్ నుండి షాక్ వస్తోంది':'Getting shock from socket' ?></option>
          <option value="spark"><?= $isTe?'స్విచ్ నుండి స్పార్క్ వస్తోంది':'Sparking from switch' ?></option>
          <option value="meter"><?= $isTe?'విద్యుత్ మీటర్ వేగంగా తిరుగుతోంది':'Electricity meter running fast' ?></option>
        </select>
      </div>
      <div class="rb" id="fault-result">
        <h4>🔧 <?= $isTe?'పరిష్కారం':'Solution' ?></h4>
        <p id="fault-text"></p>
      </div>
    </div>

    <!-- CABLE SIZE CALCULATOR -->
    <div class="card">
      <h3 style="color:var(--pri);margin-bottom:5px">📐 <?= $isTe?'కేబుల్ సైజ్ కాలిక్యులేటర్':'Cable Size Calculator' ?></h3>
      <p style="font-size:.82rem;color:var(--muted);margin-bottom:14px"><?= $isTe?'లోడ్ ఆధారంగా సరైన కేబుల్ సైజ్ తెలుసుకోండి':'Find the right cable size based on your load' ?></p>
      <div class="fg">
        <label><?= $isTe?'మొత్తం లోడ్ (Watts లో)':'Total Load (in Watts)' ?></label>
        <input type="number" id="load-w" placeholder="e.g. 1000" min="1">
      </div>
      <div class="fg">
        <label><?= $isTe?'వోల్టేజ్':'Voltage' ?></label>
        <select id="volt-sel">
          <option value="230">230V (Single Phase)</option>
          <option value="440">440V (Three Phase)</option>
        </select>
      </div>
      <button class="btn bp bfw" onclick="calcCable()">⚡ <?= $isTe?'కేబుల్ సైజ్ తెలుసుకోండి':'Calculate Cable Size' ?></button>
      <div class="rb" id="cable-result">
        <h4>📐 <?= $isTe?'కేబుల్ సూచన':'Cable Recommendation' ?></h4>
        <p id="cable-text"></p>
      </div>
    </div>

    <!-- AI CHAT -->
    <div class="card">
      <h3 style="color:var(--pri);margin-bottom:5px">💬 <?= $isTe?'AI ఎలక్ట్రికల్ సహాయకుడు':'AI Electrical Assistant' ?></h3>
      <p style="font-size:.82rem;color:var(--muted);margin-bottom:11px"><?= $isTe?'తెలుగు లేదా ఇంగ్లీషులో విద్యుత్ గురించి అడగండి':'Ask anything about electrical work in Telugu or English' ?></p>
      <div class="cwin" id="cw">
        <div class="cm2 bot"><div class="cav">⚡</div>
          <div class="cbbl"><?= $isTe?'నమస్కారం! వైరింగ్, MCB, సాధనాలు, భద్రత గురించి నన్ను అడగండి!':'Hello! Ask me about wiring, MCB, tools, safety rules, or electrical repairs!' ?></div></div>
      </div>
      <div class="crow">
        <div class="fg" style="flex:1;margin:0">
          <input type="text" id="ci" placeholder="<?= $isTe?'మీ ప్రశ్న టైప్ చేయండి...':'Type your electrical question...' ?>" onkeydown="if(event.key==='Enter')sendC()">
        </div>
        <button class="btn bp" style="margin-left:8px" onclick="sendC()"><?= $isTe?'పంపండి':'Send' ?> ✈️</button>
      </div>
    </div>
  </div>
</div>

<!-- ══ JOB / SALARY INFO ══ -->
<div class="wrap sec" id="jobs">
  <div class="sh"><span class="si">💼</span>
    <div><h2><?= $isTe?'ఉద్యోగ అవకాశాలు & జీతాలు':'Job Opportunities & Salaries' ?></h2>
    <p><?= $isTe?'నైపుణ్యం పెరిగే కొద్దీ జీతం పెరుగుతుంది':'As your skills grow, your salary grows' ?></p></div>
  </div>
  <div class="g4">
    <?php foreach ($jobs as $j): ?>
    <div class="jcard">
      <span class="j-icon"><?= $j['icon'] ?></span>
      <div class="j-title"><?= $isTe?$j['te']:$j['en'] ?></div>
      <div class="j-salary"><?= $isTe?$j['salary_te']:$j['salary_en'] ?></div>
      <div class="j-row">
        <span class="jtag exp">🕐 <?= $isTe?$j['exp_te']:$j['exp_en'] ?></span>
        <span class="jtag dem-<?= $j['demand'] ?>">
          <?= $j['demand']==='high' ? ($isTe?'🔥 అధిక డిమాండ్':'🔥 High Demand') : ($isTe?'📈 మంచి డిమాండ్':'📈 Good Demand') ?>
        </span>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <div style="margin-top:20px;background:#fff3e0;border-radius:14px;padding:18px 20px;border-left:4px solid var(--p2)">
    <p style="font-size:.88rem;line-height:1.7;color:var(--text)">
      💡 <?= $isTe
        ? '<b>గమనిక:</b> ITI ఎలక్ట్రీషియన్ సర్టిఫికేట్ పొందిన తర్వాత జీతాలు మరింత పెరుగుతాయి. PMKVY లేదా DDU-GKY ద్వారా ఉచిత శిక్షణ పొందవచ్చు.'
        : '<b>Note:</b> Salaries increase significantly after getting an ITI Electrician Certificate. Free training is available through PMKVY and DDU-GKY schemes.' ?>
    </p>
  </div>
</div>

<!-- ══ SAFETY TIPS ══ -->
<div class="wrap sec" id="safety">
  <div class="sh"><span class="si">⚠️</span>
    <div><h2><?= $isTe?'భద్రతా నియమాలు':'Electrical Safety Rules' ?></h2>
    <p><?= $isTe?'ఈ నియమాలు ఎల్లప్పుడూ పాటించండి — మీ జీవితం విలువైనది':'Always follow these rules — your life is precious' ?></p></div>
  </div>
  <div class="safety-warn">
    <span style="font-size:1.6rem">⚡</span>
    <span><?= $isTe?'విద్యుత్ ప్రమాదకరం! భద్రతా నియమాలు పాటించకపోతే ప్రాణాంతక ప్రమాదాలు జరుగుతాయి.':'Electricity is dangerous! Ignoring safety rules can cause fatal accidents. Always take precautions.' ?></span>
  </div>
  <div class="g2s">
    <?php foreach ($safety as $s): ?>
    <div class="stip">
      <span class="stip-ic"><?= $s['icon'] ?></span>
      <span class="stip-txt"><?= $isTe?$s['te']:$s['en'] ?></span>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- ══ QUIZ (100% client-side, always works) ══ -->
<div class="wrap sec" id="quiz">
  <div class="sh"><span class="si">🧠</span>
    <div><h2><?= $isTe?'శీఘ్ర క్విజ్':'Quick Quiz' ?></h2>
    <p><?= $isTe?'మీ విద్యుత్ జ్ఞానాన్ని పరీక్షించండి!':'Test your electrical knowledge!' ?></p></div>
  </div>
  <div class="qgrid">
    <?php foreach ($quizzes as $q): ?>
    <div class="qcard">
      <div class="qnum"><?= $isTe?'ప్రశ్న':'Question' ?> <?= $q['id'] ?></div>
      <div class="qtxt"><?= $isTe?$q['te']:$q['en'] ?></div>
      <div class="qopts">
        <?php foreach ($q['opts'] as $k => $o): ?>
        <button class="qo" data-key="<?= $k ?>" onclick="ansQ(<?= $q['id'] ?>,'<?= $k ?>','<?= $q['ans'] ?>',this)">
          <strong><?= strtoupper($k) ?>.</strong> <?= $isTe?$o['te']:$o['en'] ?>
        </button>
        <?php endforeach; ?>
      </div>
      <div class="qexp" id="qe<?= $q['id'] ?>">💡 <?= $isTe?$q['exp']['te']:$q['exp']['en'] ?></div>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="qscore" id="qsc"></div>
</div>

<!-- VIDEO MODAL -->
<div class="vmod" id="vmod">
  <div class="vmi">
    <div class="vmh"><span class="vmtl" id="vtl"></span><button class="vcl" onclick="closeVid()">✕</button></div>
    <video id="vply" controls><?= $isTe?'మీ బ్రౌజర్ వీడియో ప్లే చేయలేకపోతోంది.':'Your browser does not support video.' ?></video>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="tst"></div>

<!-- BOTTOM NAV -->
<nav class="bnav">
  <a href="#home"><span class="bic">🏠</span><?= $isTe?'హోమ్':'Home' ?></a>
  <a href="#videos"><span class="bic">📹</span><?= $isTe?'వీడియోలు':'Videos' ?></a>
  <a href="#tools"><span class="bic">🤖</span><?= $isTe?'సాధనాలు':'Tools' ?></a>
  <a href="#jobs"><span class="bic">💼</span><?= $isTe?'ఉద్యోగాలు':'Jobs' ?></a>
  <a href="#quiz"><span class="bic">🧠</span><?= $isTe?'క్విజ్':'Quiz' ?></a>
</nav>

<script>
const TE=<?= $isTe?'true':'false' ?>;
// TOAST
function toast(m){const t=document.getElementById('tst');t.textContent=m;t.classList.add('show');setTimeout(()=>t.classList.remove('show'),2800)}
// MARK DONE
function markDone(idx,btn){
  fetch('',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`action=complete_lesson&lesson_idx=${idx}`})
  .then(r=>r.json()).then(d=>{if(d.success){btn.outerHTML=`<span class="dbadge">✅ ${TE?'పూర్తయింది':'Done'}</span>`;document.getElementById('pcnt').textContent=d.completed;toast(TE?'పాఠం పూర్తయింది! ✅':'Lesson marked complete! ✅');}});
}
// VIDEO
function openVid(src,title){document.getElementById('vtl').textContent=title;const v=document.getElementById('vply');v.src=src;v.load();v.play().catch(()=>{});document.getElementById('vmod').classList.add('open');document.body.style.overflow='hidden';}
function closeVid(){const v=document.getElementById('vply');v.pause();v.src='';document.getElementById('vmod').classList.remove('open');document.body.style.overflow='';}
document.getElementById('vmod').addEventListener('click',function(e){if(e.target===this)closeVid();});
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeVid();});

// ── WIRE COLOR IDENTIFIER
const wireData={
  red:   {en:{title:'🔴 RED = LIVE Wire',    txt:'LIVE wire carries current FROM the supply. DANGER — Never touch without switching OFF MCB first. In new ISI standard: Brown = Live.'},
          te:{title:'🔴 ఎరుపు = LIVE వైర్',  txt:'LIVE వైర్ సప్లై నుండి కరెంట్ తీసుకువస్తుంది. ప్రమాదకరం — MCB ఆఫ్ చేయకుండా తాకకండి.'}},
  black: {en:{title:'⚫ BLACK = NEUTRAL Wire', txt:'NEUTRAL wire completes the circuit and returns current. In new ISI standard: Blue = Neutral. Less dangerous but always switch OFF first.'},
          te:{title:'⚫ నలుపు = NEUTRAL వైర్',  txt:'NEUTRAL వైర్ సర్క్యూట్‌ను పూర్తి చేసి కరెంట్ తిరిగి పంపిస్తుంది. తక్కువ ప్రమాదకరం కానీ ఎల్లప్పుడూ ముందు ఆఫ్ చేయండి.'}},
  green: {en:{title:'🟢 GREEN = EARTH Wire',   txt:'EARTH wire protects you from electric shock by routing fault current safely into the ground. Never remove earth wire!'},
          te:{title:'🟢 ఆకుపచ్చ = EARTH వైర్', txt:'EARTH వైర్ లోపం కరెంట్‌ను భూమిలోకి మళ్ళించి మీకు షాక్ రాకుండా రక్షిస్తుంది. ఎర్త్ వైర్ తొలగించకండి!'}},
  yellow:{en:{title:'🟡 YELLOW-GREEN = Earth',  txt:'Yellow-green is an alternative earth/ground wire marking. Same purpose as green — safety earthing. Commonly used in newer installations.'},
          te:{title:'🟡 పసుపు-ఆకుపచ్చ = ఎర్త్', txt:'పసుపు-ఆకుపచ్చ అనేది ఎర్త్ వైర్‌కు ప్రత్యామ్నాయ గుర్తు. ఆకుపచ్చ వైర్‌తో సమానమైన భద్రత.'}},
  blue:  {en:{title:'🔵 BLUE = NEUTRAL (New)',   txt:'In IS 694 new standard (2010+), Blue = Neutral wire. If you see blue wires, it is a newer installation. Brown = Live, Green/Yellow = Earth.'},
          te:{title:'🔵 నీలం = NEUTRAL (కొత్త)',  txt:'IS 694 కొత్త ప్రమాణంలో (2010+), నీలం = న్యూట్రల్ వైర్. నీలం వైర్లు కనిపిస్తే అది కొత్త ఇన్‌స్టాలేషన్. గోధుమ = లైవ్.'}},
  brown: {en:{title:'🟫 BROWN = LIVE (New)',     txt:'In IS 694 new standard (2010+), Brown = Live wire. This is replacing the old Red color. Always treat as LIVE and handle with caution.'},
          te:{title:'🟫 గోధుమ = LIVE (కొత్త)',   txt:'IS 694 కొత్త ప్రమాణంలో (2010+), గోధుమ రంగు = లైవ్ వైర్. ఇది పాత ఎరుపు రంగును భర్తీ చేస్తోంది. ఎల్లప్పుడూ జాగ్రత్తగా నిర్వహించండి.'}},
};
function identifyWire(){
  const sel=document.getElementById('wc-sel').value;
  if(!sel)return;
  const d=wireData[sel];const info=TE?d.te:d.en;
  document.getElementById('wire-title').textContent=info.title;
  document.getElementById('wire-text').textContent=info.txt;
  document.getElementById('wire-result').classList.add('show');
}

// ── FAULT CHECKER
const faults={
  mcb:  {en:'MCB tripping = Overload or short circuit. Steps: 1) Switch off all appliances. 2) Reset MCB. 3) Turn on appliances one by one to find the faulty one. 4) Check for damaged wires.',
         te:'MCB ట్రిప్పింగ్ = అధిక లోడ్ లేదా షార్ట్ సర్క్యూట్. దశలు: 1) అన్ని పరికరాలు ఆఫ్ చేయండి. 2) MCB రీసెట్ చేయండి. 3) ఒక్కొక్కటి ఆన్ చేసి లోపభూయిష్టమైన దాన్ని గుర్తించండి.'},
  fan:  {en:'Slow fan = Capacitor failure (most common) or regulator fault. Solution: Replace the capacitor (1–2.5 µF). Cost: ₹30–₹80. If still slow, check regulator wiring.',
         te:'నెమ్మది ఫ్యాన్ = కెపాసిటర్ వైఫల్యం (సర్వసాధారణం) లేదా రెగ్యులేటర్ లోపం. పరిష్కారం: కెపాసిటర్ మార్చండి (1–2.5 µF). ఖర్చు: ₹30–₹80.'},
  light:{en:'Light not working: 1) Check if bulb is fused — replace it. 2) Test voltage at holder with tester. 3) Check switch connection. 4) Inspect holder for loose wire.',
         te:'లైట్ వేలగడం లేదు: 1) బల్బ్ పోయిందా తనిఖీ చేయండి — మార్చండి. 2) హోల్డర్‌లో వోల్టేజ్ పరీక్షించండి. 3) స్విచ్ కనెక్షన్ తనిఖీ చేయండి.'},
  shock:{en:'DANGER! Electric shock from socket = Earth wire not connected or live-neutral reversal. Fix: Switch off MCB immediately. Check earth wire. Call licensed electrician. Do not use until fixed.',
         te:'ప్రమాదం! సాకెట్ నుండి షాక్ = ఎర్త్ వైర్ కనెక్ట్ కాలేదు లేదా లైవ్-న్యూట్రల్ తిరగడం. పరిష్కారం: MCB వెంటనే ఆఫ్ చేయండి. లైసెన్స్ పొందిన ఎలక్ట్రీషియన్‌ను పిలవండి.'},
  spark:{en:'Sparking switch = Loose connections or worn-out switch contacts. Solution: 1) Switch OFF MCB. 2) Open switch box. 3) Tighten all wire connections. 4) Replace switch if contacts are burnt.',
         te:'స్పార్కింగ్ స్విచ్ = వదులైన కనెక్షన్లు లేదా అరిగిన స్విచ్ కాంటాక్ట్లు. పరిష్కారం: 1) MCB ఆఫ్ చేయండి. 2) స్విచ్ బాక్స్ తెరవండి. 3) వైర్ కనెక్షన్లు బిగించండి.'},
  meter:{en:'Fast meter = Power theft or leakage. Check for: unauthorised connections, faulty ELCB/RCB, and any electrical leakage. Turn off all mains and check if meter still runs — if yes, call electricity board.',
         te:'వేగంగా తిరుగుతున్న మీటర్ = విద్యుత్ దొంగతనం లేదా లీకేజ్. తనిఖీ చేయండి: అనధికార కనెక్షన్లు, లోపభూయిష్ట ELCB/RCB. అన్ని మెయిన్లు ఆఫ్ చేసి మీటర్ తిరుగుతుందా చూడండి.'},
};
function checkFault(){
  const sel=document.getElementById('fault-sel').value;if(!sel)return;
  document.getElementById('fault-text').textContent=TE?faults[sel].te:faults[sel].en;
  document.getElementById('fault-result').classList.add('show');
}

// ── CABLE SIZE CALCULATOR
function calcCable(){
  const w=parseFloat(document.getElementById('load-w').value);
  const v=parseFloat(document.getElementById('volt-sel').value);
  if(!w||w<1){alert(TE?'దయచేసి లోడ్ వాట్స్ నమోదు చేయండి.':'Please enter load in watts.');return;}
  const amp=w/v;
  let size,desc_en,desc_te;
  if(amp<=6)     {size='1.5 sq mm'; desc_en='For lights, fans (up to 6A)';       desc_te='లైట్లు, ఫ్యాన్ల కోసం (6A వరకు)'}
  else if(amp<=10){size='2.5 sq mm'; desc_en='For sockets, small appliances (10A)'; desc_te='సాకెట్లు, చిన్న పరికరాల కోసం (10A)'}
  else if(amp<=16){size='4 sq mm';  desc_en='For geysers, AC (16A)';             desc_te='గీజర్లు, AC కోసం (16A)'}
  else if(amp<=25){size='6 sq mm';  desc_en='For heavy appliances (25A)';        desc_te='భారీ పరికరాల కోసం (25A)'}
  else if(amp<=35){size='10 sq mm'; desc_en='Industrial / large motors (35A)';   desc_te='పారిశ్రామిక / పెద్ద మోటార్లు (35A)'}
  else            {size='16+ sq mm';desc_en='Consult a licensed electrician for this load'; desc_te='ఈ లోడ్ కోసం లైసెన్స్ పొందిన ఎలక్ట్రీషియన్‌ను సంప్రదించండి'}
  const result=TE
    ?`మీ లోడ్: ${w}W @ ${v}V = ${amp.toFixed(1)}A\n✅ సిఫార్సు కేబుల్: ${size}\n📌 వినియోగం: ${desc_te}\n⚠️ ఎల్లప్పుడూ 20% అదనపు కెపాసిటీ ఉండేలా కేబుల్ ఎంచుకోండి.`
    :`Your Load: ${w}W @ ${v}V = ${amp.toFixed(1)}A\n✅ Recommended Cable: ${size}\n📌 Used For: ${desc_en}\n⚠️ Always choose cable with 20% extra capacity for safety.`;
  document.getElementById('cable-text').textContent=result;
  document.getElementById('cable-result').classList.add('show');
}

// ── CHAT
function sendC(){
  const inp=document.getElementById('ci'),msg=inp.value.trim();if(!msg)return;
  addB(msg,'user');inp.value='';addB(TE?'ఆలోచిస్తున్నాను...':'Thinking...','bot','tbub');
  fetch('',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`action=chat&message=${encodeURIComponent(msg)}`})
  .then(r=>r.json()).then(d=>{const t=document.getElementById('tbub');if(t)t.closest('.cm2').remove();addB(d.reply,'bot');});
}
function addB(txt,role,id){
  const w=document.getElementById('cw'),d=document.createElement('div');
  d.className=`cm2 ${role}`;d.innerHTML=`<div class="cav">${role==='bot'?'⚡':'👤'}</div><div class="cbbl"${id?` id="${id}"`:''}>${txt}</div>`;
  w.appendChild(d);w.scrollTop=w.scrollHeight;
}

// ── QUIZ — 100% client-side
let qDone={},qScore=0,qTotal=<?= count($quizzes) ?>;
function ansQ(qid,chosen,correct,btn){
  if(qDone[qid])return;qDone[qid]=true;
  btn.closest('.qopts').querySelectorAll('.qo').forEach(b=>b.disabled=true);
  if(chosen===correct){btn.classList.add('correct');qScore++;toast(TE?'🎉 సరైన జవాబు! +1 పాయింట్':'🎉 Correct! +1 point');}
  else{btn.classList.add('wrong');btn.closest('.qopts').querySelectorAll('.qo').forEach(b=>{if(b.dataset.key===correct)b.classList.add('correct');});toast(TE?'❌ తప్పు జవాబు!':'❌ Wrong answer!');}
  document.getElementById('qe'+qid).style.display='block';
  if(Object.keys(qDone).length===qTotal){
    const sc=document.getElementById('qsc');sc.style.display='block';
    const b=qScore===qTotal?(TE?'అద్భుతం! మాస్టర్ ఎలక్ట్రీషియన్ 🥇':'Excellent! Master Electrician 🥇')
           :qScore>=4?(TE?'చాలా బాగుంది! స్కిల్డ్ వర్కర్ 🥈':'Well done! Skilled Worker 🥈')
           :(TE?'మళ్ళీ ప్రయత్నించండి, మీరు చేయగలరు! 🌟':'Keep learning, you can do it! 🌟');
    sc.innerHTML=`⚡ ${TE?'మీ స్కోరు':'Your Score'}: <span style="font-size:1.5rem">${qScore}/${qTotal}</span><br><span style="font-size:.9rem;opacity:.9">${b}</span>`;
  }
}
document.querySelectorAll('a[href^="#"]').forEach(a=>{a.addEventListener('click',e=>{e.preventDefault();const el=document.querySelector(a.getAttribute('href'));if(el)el.scrollIntoView({behavior:'smooth'});});});
</script>
</body>
</html>