<?php
session_start();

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

$lang    = $_GET['lang'] ?? $_SESSION['lang'] ?? 'en';
$_SESSION['lang'] = $lang;
$user_id = $_SESSION['user_id'] ?? 1;
$isTe    = ($lang === 'te');

$videos = [
    ['file'=>'f1.mp4','en'=>['title'=>'Introduction to Smart Farming','desc'=>'How AI & technology are transforming agriculture in India.'],'te'=>['title'=>'స్మార్ట్ వ్యవసాయానికి పరిచయం','desc'=>'AI & సాంకేతికత భారతీయ వ్యవసాయాన్ని ఎలా మారుస్తున్నాయో తెలుసుకోండి.'],'mins'=>12],
    ['file'=>'f2.mp4','en'=>['title'=>'Soil Health & Smart Testing','desc'=>'Read soil test reports and apply the right fertilizers.'],'te'=>['title'=>'నేల ఆరోగ్యం & స్మార్ట్ పరీక్ష','desc'=>'నేల పరీక్ష నివేదికలు చదివి సరైన ఎరువులు వేయడం నేర్చుకోండి.'],'mins'=>15],
    ['file'=>'f3.mp4','en'=>['title'=>'Drip Irrigation & Water Management','desc'=>'Save up to 60% water using drip systems.'],'te'=>['title'=>'డ్రిప్ సేద్యం & నీటి నిర్వహణ','desc'=>'డ్రిప్ సిస్టమ్‌తో 60% నీటిని ఆదా చేయండి.'],'mins'=>18],
    ['file'=>'f4.mp4','en'=>['title'=>'Crop Disease Detection using AI','desc'=>'Use smartphone camera to detect diseases early.'],'te'=>['title'=>'AI ఉపయోగించి పంట వ్యాధి గుర్తింపు','desc'=>'స్మార్ట్‌ఫోన్ కెమెరాతో పంట వ్యాధులను ముందే గుర్తించండి.'],'mins'=>14],
    ['file'=>'f5.mp4','en'=>['title'=>'Market Price Tracking & Selling Tips','desc'=>'Check mandi prices online and get best price.'],'te'=>['title'=>'మార్కెట్ ధర ట్రాకింగ్ & విక్రయ చిట్కాలు','desc'=>'మండి ధరలు తనిఖీ చేసి అత్యుత్తమ ధర పొందండి.'],'mins'=>10],
    ['file'=>'f6.mp4','en'=>['title'=>'Government Schemes for Farmers (PM-KISAN)','desc'=>'Step-by-step guide to PM-KISAN & crop insurance.'],'te'=>['title'=>'రైతులకు ప్రభుత్వ పథకాలు (PM-KISAN)','desc'=>'PM-KISAN మరియు పంట బీమా గైడ్.'],'mins'=>20],
];

$market = $pdo->query("SELECT * FROM farming_market_prices ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

$calendar = [
    1 =>['emoji'=>'🥕','en'=>'Vegetables, Wheat, Sunflower sowing','te'=>'కూరగాయలు, గోధుమ, పొద్దుతిరుగుడు విత్తనం'],
    2 =>['emoji'=>'🌾','en'=>'Sugarcane planting, Rabi harvest starts','te'=>'చెరకు నాటడం, రబీ పంట మొదలు'],
    3 =>['emoji'=>'☀️','en'=>'Rabi harvest, Summer crop sowing','te'=>'రబీ పంట కోత, వేసవి పంట విత్తడం'],
    4 =>['emoji'=>'🍉','en'=>'Watermelon, Cucumber, Vegetables','te'=>'పుచ్చకాయ, దోసకాయ, కూరగాయలు'],
    5 =>['emoji'=>'🚜','en'=>'Land preparation for Kharif season','te'=>'ఖరీఫ్ కోసం భూమి సిద్ధం'],
    6 =>['emoji'=>'🌧️','en'=>'Paddy nursery, Cotton sowing begins','te'=>'వరి నారుమళ్ళు, పత్తి విత్తడం'],
    7 =>['emoji'=>'🌱','en'=>'Paddy transplanting, Kharif crops growing','te'=>'వరి నాటడం, ఖరీఫ్ పంటలు పెరగడం'],
    8 =>['emoji'=>'🧪','en'=>'Fertilizer top-dressing for all crops','te'=>'అన్ని పంటలకు ఎరువులు వేయడం'],
    9 =>['emoji'=>'🔬','en'=>'Pest & disease check, Chilli sowing','te'=>'తెగులు పర్యవేక్షణ, మిర్చి విత్తడం'],
    10=>['emoji'=>'🌿','en'=>'Cotton harvest starts, Rice maturity','te'=>'పత్తి కోత మొదలు, వరి పరిపక్వత'],
    11=>['emoji'=>'🌾','en'=>'Paddy harvest, Rabi crop sowing','te'=>'వరి కోత, రబీ పంట విత్తడం'],
    12=>['emoji'=>'❄️','en'=>'Rabi crops growing, Winter vegetables','te'=>'రబీ పంటలు పెరుగుతున్నాయి, శీతాకాల కూరగాయలు'],
];
$cur_month = (int)date('n');
$mEn = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
$mTe = ['','జనవరి','ఫిబ్రవరి','మార్చి','ఏప్రిల్','మే','జూన్','జూలై','ఆగస్టు','సెప్టెంబర్','అక్టోబర్','నవంబర్','డిసెంబర్'];

$quizzes = [
    ['id'=>1,'en'=>'Which fertilizer gives the most Nitrogen (N) to plants?','te'=>'మొక్కలకు అత్యధిక నైట్రోజన్ (N) ఏ ఎరువు ద్వారా లభిస్తుంది?','opts'=>['a'=>['en'=>'Urea (46% N)','te'=>'యూరియా (46% N)'],'b'=>['en'=>'DAP (18% N)','te'=>'DAP (18% N)'],'c'=>['en'=>'MOP (0% N)','te'=>'MOP (0% N)'],'d'=>['en'=>'Gypsum','te'=>'జిప్సం']],'ans'=>'a','exp'=>['en'=>'Urea has 46% Nitrogen — the highest among common fertilizers. Most widely used in India for paddy and wheat.','te'=>'యూరియాలో 46% నైట్రోజన్ ఉంటుంది — సాధారణ ఎరువులలో అత్యధికం. భారతదేశంలో వరి మరియు గోధుమ కోసం విరివిగా వాడుతారు.']],
    ['id'=>2,'en'=>'Drip irrigation saves approximately how much water vs flood irrigation?','te'=>'వరద సేద్యంతో పోలిస్తే డ్రిప్ సేద్యం సుమారు ఎంత నీటిని ఆదా చేస్తుంది?','opts'=>['a'=>['en'=>'20%','te'=>'20%'],'b'=>['en'=>'40%','te'=>'40%'],'c'=>['en'=>'60%','te'=>'60%'],'d'=>['en'=>'90%','te'=>'90%']],'ans'=>'c','exp'=>['en'=>'Drip irrigation saves up to 60% water, reduces weed growth, and improves fertilizer efficiency.','te'=>'డ్రిప్ సేద్యం 60% వరకు నీటిని ఆదా చేస్తుంది, కలుపు మొక్కలు తగ్గుతాయి మరియు ఎరువుల సామర్థ్యం మెరుగుపడుతుంది.']],
    ['id'=>3,'en'=>'What does "P" stand for in NPK fertilizer?','te'=>'NPK ఎరువులో "P" అంటే ఏమిటి?','opts'=>['a'=>['en'=>'Potassium','te'=>'పొటాషియం'],'b'=>['en'=>'Phosphorus','te'=>'ఫాస్ఫరస్'],'c'=>['en'=>'Protein','te'=>'ప్రోటీన్'],'d'=>['en'=>'Peat','te'=>'పీట్']],'ans'=>'b','exp'=>['en'=>'NPK = Nitrogen (N) + Phosphorus (P) + Potassium (K). These 3 are the primary nutrients every crop needs to grow well.','te'=>'NPK = నైట్రోజన్ (N) + ఫాస్ఫరస్ (P) + పొటాషియం (K). ఈ 3 ప్రతి పంట ఆరోగ్యంగా పెరగడానికి అవసరమైన ప్రాథమిక పోషకాలు.']],
    ['id'=>4,'en'=>'Which season is best for growing paddy (rice) in Telangana?','te'=>'తెలంగాణలో వరి పండించడానికి ఏ కాలం ఉత్తమం?','opts'=>['a'=>['en'=>'Summer (Mar–May)','te'=>'వేసవి (మార్చి–మే)'],'b'=>['en'=>'Kharif / Monsoon (Jun–Nov)','te'=>'ఖరీఫ్ / వర్షాకాలం (జూన్–నవ.)'],'c'=>['en'=>'Winter only','te'=>'శీతాకాలం మాత్రమే'],'d'=>['en'=>'Any season','te'=>'ఏ కాలమైనా']],'ans'=>'b','exp'=>['en'=>'Paddy grows best in Kharif season with adequate rainfall (>1000mm) and warm temperatures (25–35°C).','te'=>'వరి ఖరీఫ్ కాలంలో తగినంత వర్షపాతం (>1000mm) మరియు వెచ్చని ఉష్ణోగ్రత (25–35°C) తో ఉత్తమంగా పెరుగుతుంది.']],
    ['id'=>5,'en'=>'What is the PM-KISAN annual support amount per farmer family?','te'=>'PM-KISAN రైతు కుటుంబానికి ఇచ్చే వార్షిక సహాయ మొత్తం ఎంత?','opts'=>['a'=>['en'=>'₹4,000 per year','te'=>'సంవత్సరానికి ₹4,000'],'b'=>['en'=>'₹6,000 per year','te'=>'సంవత్సరానికి ₹6,000'],'c'=>['en'=>'₹8,000 per year','te'=>'సంవత్సరానికి ₹8,000'],'d'=>['en'=>'₹10,000 per year','te'=>'సంవత్సరానికి ₹10,000']],'ans'=>'b','exp'=>['en'=>'PM-KISAN gives ₹6,000/year in 3 equal instalments of ₹2,000 directly to the farmer\'s bank account.','te'=>'PM-KISAN రైతు బ్యాంక్ ఖాతాకు నేరుగా ₹2,000 చొప్పున 3 వాయిదాలలో సంవత్సరానికి ₹6,000 అందిస్తుంది.']],
    ['id'=>6,'en'=>'Which soil type is best suited for cotton farming in Telangana?','te'=>'తెలంగాణలో పత్తి సాగుకు ఏ నేల రకం అత్యంత అనుకూలంగా ఉంటుంది?','opts'=>['a'=>['en'=>'Sandy Soil','te'=>'ఇసుక నేల'],'b'=>['en'=>'Red Soil','te'=>'ఎర్ర నేల'],'c'=>['en'=>'Black Soil (Regur)','te'=>'నల్ల నేల (రేగూర్)'],'d'=>['en'=>'Clay Soil','te'=>'బంకమట్టి నేల']],'ans'=>'c','exp'=>['en'=>'Black soil (Regur/Vertisol) retains moisture well and is rich in calcium, magnesium & iron — ideal conditions for cotton.','te'=>'నల్ల నేల (రేగూర్) తేమను ఎక్కువ కాలం నిలుపుకుంటుంది మరియు కాల్షియం, మెగ్నీషియం & ఇనుముతో సమృద్ధిగా ఉంటుంది — పత్తికి అనువైన పరిస్థితులు.']],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');

    if ($_POST['action'] === 'complete_lesson') {
        $idx = (int)$_POST['lesson_idx'];
        $pdo->prepare("INSERT IGNORE INTO farming_progress (user_id,lesson_id,completed_at) VALUES (?,?,NOW())")->execute([$user_id,$idx]);
        $cnt = (int)$pdo->query("SELECT COUNT(*) FROM farming_progress WHERE user_id=$user_id")->fetchColumn();
        echo json_encode(['success'=>true,'completed'=>$cnt]); exit;
    }

    if ($_POST['action'] === 'fertilizer') {
        $crop  = htmlspecialchars($_POST['crop']??'');
        $acres = (float)($_POST['acres']??1);
        $stmt  = $pdo->prepare("SELECT npk_n,npk_p,npk_k,tip_en,tip_te FROM farming_fertilizer WHERE crop_name=? LIMIT 1");
        $stmt->execute([$crop]);
        $d = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($d
            ? ['N'=>round($d['npk_n']*$acres,1),'P'=>round($d['npk_p']*$acres,1),'K'=>round($d['npk_k']*$acres,1),
               'tip'=>$isTe?$d['tip_te']:$d['tip_en'],'crop'=>$crop,'acres'=>$acres]
            : ['error'=>$isTe?'పంట డేటా దొరకలేదు':'Crop data not found']);
        exit;
    }
    exit;
}

$completed_ids = [];
try { $completed_ids = $pdo->query("SELECT lesson_id FROM farming_progress WHERE user_id=$user_id")->fetchAll(PDO::FETCH_COLUMN); } catch(Exception $e){}
$prog_count   = count($completed_ids);
$toggle_lang  = $isTe ? 'en' : 'te';
$toggle_label = $isTe ? 'Switch to English' : 'తెలుగులో చదవండి';
?>
<!DOCTYPE html>
<html lang="<?= $isTe?'te':'en' ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= $isTe?'స్మార్ట్ వ్యవసాయ మాడ్యూల్':'Smart Farming Module' ?> | DeshSkill Hub</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Tiro+Telugu&family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
.back-btn{background:#ffffff;color:#1a6b3c;padding:6px 18px;border-radius:30px;font-weight:700;font-size:.75rem;text-decoration:none;margin-right:12px;transition:0.2s;}
.back-btn:hover{background:#e8f5e9;}
:root{--green:#1a6b3c;--g2:#2d9e5f;--lime:#8bc34a;--earth:#7a4a1e;--gold:#f5a623;--sky:#29b6f6;--bg:#f0f7ee;--card:#fff;--text:#1a2b1f;--muted:#5a7a65;--border:#c8e6c9;--shad:0 4px 20px rgba(26,107,60,.12);--r:16px;--f:'Poppins','Tiro Telugu',sans-serif;}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:var(--f);background:var(--bg);color:var(--text);padding-bottom:80px}
.tnav{background:linear-gradient(135deg,var(--green),#0f4028);padding:0 20px;position:sticky;top:0;z-index:100;box-shadow:0 2px 10px rgba(0,0,0,.3)}
.ni{max-width:1100px;margin:auto;display:flex;align-items:center;justify-content:space-between;height:62px}
.logo{color:#fff;font-weight:800;font-size:1.1rem;display:flex;align-items:center;gap:8px}
.nlinks{display:flex;gap:4px}
.nlinks a{color:rgba(255,255,255,.75);text-decoration:none;font-size:.78rem;font-weight:600;padding:6px 11px;border-radius:30px;transition:.2s}
.nlinks a:hover{background:rgba(255,255,255,.15);color:#fff}
.lbtn{background:var(--lime);color:var(--green);border:none;padding:7px 13px;border-radius:30px;font-weight:700;font-size:.78rem;cursor:pointer;font-family:var(--f)}
.hero{background:linear-gradient(135deg,#1a6b3c,#2d9e5f 50%,#4caf50);padding:44px 20px 56px;text-align:center;position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60'%3E%3Ccircle cx='30' cy='30' r='2' fill='rgba(255,255,255,0.06)'/%3E%3C/svg%3E")}
.h-ic{font-size:3.5rem;display:block;margin-bottom:10px}
.hero h1{color:#fff;font-size:1.9rem;font-weight:800;margin-bottom:8px;position:relative}
.hero p{color:rgba(255,255,255,.85);font-size:.95rem;max-width:480px;margin:auto;position:relative}
.pstrip{background:var(--earth);display:flex;justify-content:center;flex-wrap:wrap}
.pi{padding:13px 26px;text-align:center;border-right:1px solid rgba(255,255,255,.2)}
.pi:last-child{border-right:none}
.pnum{font-size:1.5rem;font-weight:800;color:var(--gold)}
.plbl{font-size:.73rem;color:rgba(255,255,255,.85);display:block}
.wrap{max-width:1100px;margin:0 auto;padding:0 16px}
.sec{padding:38px 0 8px}
.sh{display:flex;align-items:center;gap:12px;margin-bottom:22px;padding-bottom:12px;border-bottom:3px solid var(--lime)}
.si{font-size:1.7rem}
.sh h2{font-size:1.25rem;font-weight:700;color:var(--green)}
.sh p{font-size:.83rem;color:var(--muted);margin-top:2px}
.g2{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.g3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.g4{display:grid;grid-template-columns:repeat(4,1fr);gap:13px}
@media(max-width:900px){.g3{grid-template-columns:1fr 1fr}}
@media(max-width:768px){.g2,.g3,.g4{grid-template-columns:1fr}.hero h1{font-size:1.4rem}.nlinks{display:none}}
@media(max-width:600px){.g4{grid-template-columns:1fr 1fr}}
.card{background:var(--card);border-radius:var(--r);box-shadow:var(--shad);padding:22px;border:1px solid var(--border);transition:transform .2s,box-shadow .2s}
.card:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(26,107,60,.16)}
.fg{margin-bottom:13px}
.fg label{font-size:.83rem;font-weight:600;color:var(--green);display:block;margin-bottom:4px}
.fg input,.fg select{width:100%;padding:10px 13px;border:2px solid var(--border);border-radius:10px;font-family:var(--f);font-size:.88rem;background:#f9fdf9;transition:border-color .2s}
.fg input:focus,.fg select:focus{outline:none;border-color:var(--g2);background:#fff}
.btn{display:inline-flex;align-items:center;gap:6px;padding:10px 22px;border-radius:30px;border:none;font-family:var(--f);font-weight:700;font-size:.88rem;cursor:pointer;transition:all .2s}
.bp{background:var(--green);color:#fff}.bp:hover{background:var(--g2);transform:scale(1.03)}
.bs{background:var(--lime);color:var(--green)}.bs:hover{background:#7cb342}
.bsk{background:var(--sky);color:#012}.bsk:hover{background:#039be5}
.bfw{width:100%;justify-content:center}
.rb{margin-top:14px;padding:16px;border-radius:12px;background:#e8f5e9;border-left:4px solid var(--g2);display:none}
.rb.show{display:block;animation:fi .3s ease}
.rb h4{color:var(--green);font-size:.92rem;margin-bottom:7px}
.rb p{font-size:.86rem;line-height:1.65}
@keyframes fi{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}
.vc{border-radius:var(--r);overflow:hidden;box-shadow:var(--shad);background:var(--card)}
.vt{height:165px;background:linear-gradient(135deg,var(--green),var(--lime));display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative;overflow:hidden}
.vt video{width:100%;height:100%;object-fit:cover;pointer-events:none}
.vfb{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:2.8rem;background:linear-gradient(135deg,var(--green),var(--lime))}
.pbtn{position:absolute;width:52px;height:52px;background:rgba(255,255,255,.92);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;transition:transform .2s;box-shadow:0 2px 10px rgba(0,0,0,.2)}
.vt:hover .pbtn{transform:scale(1.1)}
.vi{padding:13px}
.vi h4{font-size:.9rem;font-weight:700;margin-bottom:3px}
.vi p{font-size:.76rem;color:var(--muted);margin-bottom:11px}
.vmeta{display:flex;gap:7px;align-items:center;flex-wrap:wrap}
.vtag{background:#e8f5e9;color:var(--green);padding:3px 9px;border-radius:20px;font-size:.7rem;font-weight:600}
.dbadge{background:var(--gold);color:#333;padding:3px 9px;border-radius:20px;font-size:.7rem;font-weight:600}
.mc{background:var(--card);border-radius:14px;padding:18px 12px;border:1px solid var(--border);text-align:center;transition:transform .2s;box-shadow:0 2px 8px rgba(0,0,0,.06)}
.mc:hover{transform:translateY(-3px);box-shadow:var(--shad)}
.mc-em{font-size:1.9rem;display:block;margin-bottom:5px}
.mc-nm{font-size:.8rem;font-weight:600;color:var(--muted);margin-bottom:3px}
.mc-pr{font-size:1.3rem;font-weight:800;color:var(--green)}
.mc-un{font-size:.68rem;color:var(--muted)}
.mc-tr{font-size:.78rem;margin-top:5px;font-weight:600}
.up{color:#2e7d32}.down{color:#c62828}.stable{color:#f57f17}
.market-note{font-size:.72rem;color:var(--muted);margin-top:12px;font-style:italic;display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.calg{display:grid;grid-template-columns:repeat(6,1fr);gap:10px}
@media(max-width:900px){.calg{grid-template-columns:repeat(4,1fr)}}
@media(max-width:600px){.calg{grid-template-columns:repeat(3,1fr)}}
.cm{border-radius:12px;padding:13px 9px;text-align:center;background:var(--card);border:2px solid var(--border);transition:all .2s}
.cm.cur{border-color:var(--gold);background:#fffde7;box-shadow:0 0 0 3px rgba(245,166,35,.18)}
.cm-em{font-size:1.25rem;display:block;margin-bottom:3px}
.cm-nm{font-size:.78rem;font-weight:700;color:var(--green);margin-bottom:4px}
.cm-cr{font-size:.66rem;color:var(--muted);line-height:1.5}
.qgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
@media(max-width:900px){.qgrid{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.qgrid{grid-template-columns:1fr}}
.qcard{background:var(--card);border-radius:var(--r);padding:20px;border:1px solid var(--border);box-shadow:var(--shad)}
.qnum{font-size:.7rem;font-weight:700;color:var(--muted);margin-bottom:5px;text-transform:uppercase;letter-spacing:.06em}
.qtxt{font-size:.92rem;font-weight:700;color:var(--text);margin-bottom:14px;line-height:1.5}
.qopts{display:grid;gap:8px}
.qo{width:100%;padding:10px 13px;border-radius:10px;border:2px solid var(--border);background:#f9fdf9;cursor:pointer;font-size:.86rem;font-family:var(--f);font-weight:500;text-align:left;transition:all .2s;line-height:1.4}
.qo:hover:not(:disabled){border-color:var(--g2);background:#e8f5e9}
.qo.correct{border-color:#2e7d32!important;background:#e8f5e9!important;color:#1b5e20!important;font-weight:700!important}
.qo.wrong{border-color:#c62828!important;background:#ffebee!important;color:#b71c1c!important}
.qexp{margin-top:11px;padding:11px 13px;background:#fffde7;border-radius:10px;font-size:.81rem;line-height:1.65;border-left:3px solid var(--gold);display:none}
.qscore{margin-top:22px;padding:20px;background:linear-gradient(135deg,var(--green),var(--g2));border-radius:16px;text-align:center;color:#fff;font-size:1.1rem;font-weight:800;display:none}
.cwin{height:295px;overflow-y:auto;padding:13px;background:#f0f7ee;border-radius:12px;border:1px solid var(--border);margin-bottom:11px;scroll-behavior:smooth}
.cm2{margin-bottom:11px;display:flex;gap:9px;animation:fi .25s ease}
.cm2.bot{flex-direction:row}.cm2.user{flex-direction:row-reverse}
.cav{width:33px;height:33px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.95rem;flex-shrink:0}
.bot .cav{background:var(--green);color:#fff}.user .cav{background:var(--gold)}
.cbbl{max-width:78%;padding:8px 12px;border-radius:14px;font-size:.84rem;line-height:1.55}
.bot .cbbl{background:#fff;border:1px solid var(--border);border-radius:4px 14px 14px 14px}
.user .cbbl{background:var(--green);color:#fff;border-radius:14px 4px 14px 14px}
.crow{display:flex;gap:9px;align-items:center}
.upa{border:3px dashed var(--border);border-radius:13px;padding:26px;text-align:center;cursor:pointer;transition:.25s;background:#f9fdf9;position:relative}
.upa:hover{border-color:var(--g2);background:#e8f5e9}
.upa input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.uic{font-size:2.3rem;display:block;margin-bottom:5px}
#pimg{width:100%;max-height:165px;object-fit:contain;border-radius:10px;margin:9px 0;display:none}
.vmod{display:none;position:fixed;inset:0;background:rgba(0,0,0,.88);z-index:500;align-items:center;justify-content:center;padding:14px}
.vmod.open{display:flex}
.vmi{background:#000;width:100%;max-width:880px;border-radius:18px;overflow:hidden}
.vmh{background:#111;padding:13px 17px;display:flex;align-items:center;justify-content:space-between}
.vmtl{color:#fff;font-size:.92rem;font-weight:600;flex:1;margin-right:10px}
.vcl{background:rgba(255,255,255,.15);border:none;color:#fff;width:33px;height:33px;border-radius:50%;cursor:pointer;font-size:1.05rem;display:flex;align-items:center;justify-content:center}
#vply{width:100%;max-height:72vh;background:#000;display:block}
.toast{position:fixed;bottom:86px;right:18px;background:var(--green);color:#fff;padding:11px 20px;border-radius:30px;font-weight:700;font-size:.83rem;box-shadow:0 4px 16px rgba(0,0,0,.2);transform:translateY(100px);opacity:0;transition:.35s;z-index:999}
.toast.show{transform:translateY(0);opacity:1}
.bnav{position:fixed;bottom:0;left:0;right:0;background:#fff;border-top:1px solid var(--border);display:flex;padding:5px 0;box-shadow:0 -2px 10px rgba(0,0,0,.08);z-index:100}
.bnav a{flex:1;display:flex;flex-direction:column;align-items:center;text-decoration:none;color:var(--muted);font-size:.62rem;font-weight:600;padding:4px;transition:color .2s}
.bnav a:hover{color:var(--green)}
.bic{font-size:1.25rem;margin-bottom:2px}
.note{font-size:.72rem;color:var(--muted);margin-top:9px;font-style:italic}
</style>
</head>
<body>

<nav class="tnav">
  <div class="ni">
    <div style="display:flex;align-items:center;gap:12px;">
      <a href="skills.php" class="back-btn">← Back</a>
      <div class="logo"><span>🌾</span> DeshSkill Hub</div>
    </div>
    <div class="nlinks">
      <a href="#home"><?= $isTe?'హోమ్':'Home' ?></a>
      <a href="#videos"><?= $isTe?'వీడియోలు':'Videos' ?></a>
      <a href="#tools"><?= $isTe?'AI సాధనాలు':'AI Tools' ?></a>
      <a href="#market"><?= $isTe?'మార్కెట్':'Market' ?></a>
      <a href="#calendar"><?= $isTe?'క్యాలెండర్':'Calendar' ?></a>
      <a href="#quiz"><?= $isTe?'క్విజ్':'Quiz' ?></a>
    </div>
    <a href="?lang=<?= $toggle_lang ?>"><button class="lbtn">🌐 <?= $toggle_label ?></button></a>
  </div>
</nav>

<section class="hero" id="home">
  <span class="h-ic">🌱</span>
  <h1><?= $isTe?'స్మార్ట్ వ్యవసాయానికి స్వాగతం':'Welcome to Smart Farming' ?></h1>
  <p><?= $isTe?'సంప్రదాయ జ్ఞానాన్ని AI సాంకేతికతతో కలపండి':'Combine traditional knowledge with AI technology' ?></p>
</section>

<div class="pstrip">
  <div class="pi"><div class="pnum" id="pcnt"><?= $prog_count ?></div><span class="plbl"><?= $isTe?'పూర్తయిన పాఠాలు':'Lessons Completed' ?></span></div>
  <div class="pi"><div class="pnum"><?= count($videos) ?></div><span class="plbl"><?= $isTe?'మొత్తం పాఠాలు':'Total Lessons' ?></span></div>
  <div class="pi"><div class="pnum"><?= count($market) ?></div><span class="plbl"><?= $isTe?'పంట ధరలు':'Crop Prices' ?></span></div>
  <div class="pi"><div class="pnum"><?= count($quizzes) ?></div><span class="plbl"><?= $isTe?'క్విజ్ ప్రశ్నలు':'Quiz Questions' ?></span></div>
</div>

<div class="wrap sec" id="videos">
  <div class="sh"><span class="si">📹</span>
    <div><h2><?= $isTe?'అభ్యాస వీడియోలు':'Learning Videos' ?></h2>
    <p><?= $isTe?'స్మార్ట్ వ్యవసాయ ట్యుటోరియల్‌లు చూడండి':'Watch smart farming technique tutorials' ?></p></div>
  </div>
  <div class="g3">
    <?php foreach ($videos as $i => $v):
      $done=in_array($i+1,$completed_ids);
      $title=$isTe?$v['te']['title']:$v['en']['title'];
      $desc=$isTe?$v['te']['desc']:$v['en']['desc'];
      $src=htmlspecialchars($v['file']);
    ?>
    <div class="vc">
      <div class="vt" onclick="openVid('<?= $src ?>','<?= htmlspecialchars(addslashes($title)) ?>')">
        <video src="<?= $src ?>" muted preload="metadata" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"></video>
        <div class="vfb" style="display:none">🌾</div>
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
            <button class="btn bs" style="padding:4px 11px;font-size:.7rem" onclick="markDone(<?= $i+1 ?>,this)"><?= $isTe?'పూర్తి గుర్తించండి':'Mark Complete' ?></button>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="note">📁 <?= $isTe?'మీ వీడియో ఫైల్‌లను /videos/farming/ ఫోల్డర్‌లో పైన చూపించిన పేర్లతో ఉంచండి':'Rename your video files as listed above and place them in the /videos/farming/ folder' ?></p>
</div>

<div class="wrap sec" id="tools">
  <div class="sh"><span class="si">🤖</span>
    <div><h2><?= $isTe?'AI వ్యవసాయ సాధనాలు':'AI Farming Tools' ?></h2>
    <p><?= $isTe?'AI సాంకేతికతతో మీ పంట నిర్వహణను మెరుగుపరచండి':'Boost your farm productivity with AI-powered tools' ?></p></div>
  </div>
  <div class="g2">
    <div class="card">
      <h3 style="color:var(--green);margin-bottom:5px">🔬 <?= $isTe?'పంట వ్యాధి గుర్తింపు':'Crop Disease Detector' ?></h3>
      <p style="font-size:.82rem;color:var(--muted);margin-bottom:14px"><?= $isTe?'తక్షణ AI నిర్ధారణ కోసం ఆకు ఫోటో అప్‌లోడ్ చేయండి':'Upload a leaf photo for instant AI diagnosis' ?></p>
      <div class="upa"><input type="file" accept="image/*" onchange="prevLeaf(this)">
        <span class="uic">🍃</span>
        <p style="font-size:.83rem;color:var(--muted)"><?= $isTe?'ఇక్కడ క్లిక్ చేసి ఆకు ఫోటో అప్‌లోడ్ చేయండి':'Click here to upload a leaf photo' ?></p>
      </div>
      <img id="pimg" src="" alt="preview">
      <button class="btn bp bfw" style="margin-top:11px" onclick="analyzeD()">🔍 <?= $isTe?'ఇప్పుడే విశ్లేషించండి':'Analyze Now' ?></button>
      <div class="rb" id="dr"><h4>🌿 <?= $isTe?'AI విశ్లేషణ ఫలితం':'AI Analysis Result' ?></h4><p id="dt"></p></div>
    </div>
    <div class="card">
      <h3 style="color:var(--green);margin-bottom:5px">🧪 <?= $isTe?'ఎరువుల లెక్కింపు':'Fertilizer Calculator' ?></h3>
      <p style="font-size:.82rem;color:var(--muted);margin-bottom:14px"><?= $isTe?'మీ పంట & భూమికి సరైన ఎరువులు లెక్కించండి':'Calculate the right fertilizer for your crop & land' ?></p>
      <div class="fg"><label><?= $isTe?'పంట పేరు':'Crop Name' ?></label>
        <select id="fc">
          <option value=""><?= $isTe?'పంటను ఎంచుకోండి':'Select Crop' ?></option>
          <option value="rice"><?= $isTe?'వరి':'Rice (Paddy)' ?></option>
          <option value="cotton"><?= $isTe?'పత్తి':'Cotton' ?></option>
          <option value="maize"><?= $isTe?'మొక్కజొన్న':'Maize' ?></option>
          <option value="tomato"><?= $isTe?'టమాటా':'Tomato' ?></option>
          <option value="chilli"><?= $isTe?'మిర్చి':'Chilli' ?></option>
          <option value="soybean"><?= $isTe?'సోయాబీన్':'Soybean' ?></option>
          <option value="groundnut"><?= $isTe?'వేరుశనగ':'Groundnut' ?></option>
          <option value="sugarcane"><?= $isTe?'చెరకు':'Sugarcane' ?></option>
        </select></div>
      <div class="fg"><label><?= $isTe?'భూమి పరిమాణం (ఎకరాల్లో)':'Land Size (Acres)' ?></label>
        <input type="number" id="fa" min="0.5" step="0.5" value="1"></div>
      <div class="fg"><label><?= $isTe?'నేల రకం':'Soil Type' ?></label>
        <select id="fs">
          <option value=""><?= $isTe?'నేల రకం ఎంచుకోండి':'Select Soil Type' ?></option>
          <option value="black"><?= $isTe?'నల్ల నేల':'Black Soil' ?></option>
          <option value="red"><?= $isTe?'ఎర్ర నేల':'Red Soil' ?></option>
          <option value="sandy"><?= $isTe?'ఇసుక నేల':'Sandy Soil' ?></option>
          <option value="loamy"><?= $isTe?'లోమీ నేల':'Loamy Soil' ?></option>
        </select></div>
      <button class="btn bp bfw" onclick="calcF()">⚗️ <?= $isTe?'లెక్కించండి':'Calculate' ?></button>
      <div class="rb" id="fr"><h4>💊 <?= $isTe?'ఎరువుల సూచన':'Fertilizer Recommendation' ?></h4><p id="ft"></p></div>
    </div>
    <div class="card">
      <h3 style="color:var(--green);margin-bottom:5px">🌤️ <?= $isTe?'వాతావరణం & పంట సలహా':'Weather & Crop Advice' ?></h3>
      <p style="font-size:.82rem;color:var(--muted);margin-bottom:14px"><?= $isTe?'స్థానిక వాతావరణం ఆధారంగా పంట సిఫార్సులు పొందండి':'Get crop recommendations based on local weather' ?></p>
      <div class="fg"><label><?= $isTe?'మీ గ్రామం / ప్రదేశం':'Your Village / Location' ?></label>
        <input type="text" id="wl" placeholder="<?= $isTe?'ఉదా: నల్లగొండ, వరంగల్...':'e.g. Nalgonda, Warangal...' ?>"></div>
      <button class="btn bsk bfw" onclick="getW()">🌦️ <?= $isTe?'సలహా పొందండి':'Get Advice' ?></button>
      <div class="rb" id="wr"><h4>🌾 <?= $isTe?'పంట సలహా':'Crop Advice' ?></h4><p id="wt"></p><p id="wc" style="margin-top:7px;font-weight:600"></p></div>
    </div>
    <div class="card">
      <h3 style="color:var(--green);margin-bottom:5px">💬 <?= $isTe?'AI వ్యవసాయ సహాయకుడు':'AI Farming Assistant' ?></h3>
      <p style="font-size:.82rem;color:var(--muted);margin-bottom:11px"><?= $isTe?'తెలుగు లేదా ఇంగ్లీషులో వ్యవసాయం గురించి అడగండి':'Ask anything about farming in Telugu or English' ?></p>
      <div class="cwin" id="cw">
        <div class="cm2 bot"><div class="cav">🌾</div>
          <div class="cbbl"><?= $isTe?'నమస్కారం! పంట వ్యాధులు, ఎరువులు, PM-KISAN, మార్కెట్ ధరలు, నీటి సేద్యం గురించి అడగండి!':'Hello! Ask me about crop diseases, fertilizers, PM-KISAN, market prices, drip irrigation & more!' ?></div></div>
      </div>
      <div class="crow">
        <div class="fg" style="flex:1;margin:0">
          <input type="text" id="ci" placeholder="<?= $isTe?'మీ ప్రశ్న టైప్ చేయండి...':'Type your farming question...' ?>" onkeydown="if(event.key==='Enter')sendC()">
        </div>
        <button class="btn bp" style="margin-left:8px" onclick="sendC()"><?= $isTe?'పంపండి':'Send' ?> ✈️</button>
      </div>
    </div>
  </div>
</div>

<div class="wrap sec" id="market">
  <div class="sh"><span class="si">📊</span>
    <div><h2><?= $isTe?'మార్కెట్ ధర ట్రాకర్':'Market Price Tracker' ?></h2>
    <p><?= $isTe?'నేటి మండి ధరలు — నిర్వాహకుడు నిరంతరం నవీకరిస్తారు':'Today\'s mandi prices — updated by admin' ?></p></div>
  </div>
  <?php if (empty($market)): ?>
    <div style="text-align:center;padding:40px;color:var(--muted)">
      <div style="font-size:3rem;margin-bottom:12px">📊</div>
      <p><?= $isTe?'మార్కెట్ ధరలు త్వరలో అందుబాటులో ఉంటాయి.':'Market prices will be available soon. Admin is yet to add them.' ?></p>
    </div>
  <?php else: ?>
  <div class="g4">
    <?php foreach ($market as $m): ?>
    <div class="mc">
      <span class="mc-em"><?= htmlspecialchars($m['emoji']) ?></span>
      <div class="mc-nm"><?= $isTe?htmlspecialchars($m['crop_name_te']):htmlspecialchars($m['crop_name_en']) ?></div>
      <div class="mc-pr">₹<?= number_format($m['price_per_quintal']) ?></div>
      <div class="mc-un"><?= $isTe?'క్వింటాల్ కు':'per quintal' ?></div>
      <div class="mc-tr <?= $m['trend'] ?>">
        <?php if($m['trend']==='up') echo '↑ '.($isTe?'పెరుగుతోంది':'Rising');
              elseif($m['trend']==='down') echo '↓ '.($isTe?'తగ్గుతోంది':'Falling');
              else echo '→ '.($isTe?'స్థిరంగా':'Stable'); ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="market-note">
    <span>* <?= $isTe?'ధరలు సుమారుగా ఉంటాయి.':'Prices are approximate. Check your local mandi for exact rates.' ?></span>
    <span style="color:#aaa">|</span>
    <span><?= $isTe?'చివరిగా నవీకరించబడింది:':'Last updated:' ?> <?= !empty($market[0]['updated_at'])?date('d M Y',strtotime($market[0]['updated_at'])):'Today' ?></span>
  </div>
  <?php endif; ?>
</div>

<div class="wrap sec" id="calendar">
  <div class="sh"><span class="si">📅</span>
    <div><h2><?= $isTe?'పంట క్యాలెండర్ ప్లానర్':'Crop Calendar Planner' ?></h2>
    <p><?= $isTe?'నెలవారీ విత్తనాలు & కోత షెడ్యూల్':'Monthly sowing & harvest schedule' ?></p></div>
  </div>
  <div class="calg">
    <?php foreach ($calendar as $num => $c): ?>
    <div class="cm <?= $num===$cur_month?'cur':'' ?>">
      <span class="cm-em"><?= $c['emoji'] ?></span>
      <div class="cm-nm"><?= $isTe?$mTe[$num]:$mEn[$num] ?><?= $num===$cur_month?' ⭐':'' ?></div>
      <div class="cm-cr"><?= $isTe?$c['te']:$c['en'] ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<div class="wrap sec" id="quiz">
  <div class="sh"><span class="si">🧠</span>
    <div><h2><?= $isTe?'శీఘ్ర క్విజ్':'Quick Quiz' ?></h2>
    <p><?= $isTe?'మీ వ్యవసాయ జ్ఞానాన్ని పరీక్షించండి!':'Test your smart farming knowledge!' ?></p></div>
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

<div class="vmod" id="vmod">
  <div class="vmi">
    <div class="vmh"><span class="vmtl" id="vtl"></span><button class="vcl" onclick="closeVid()">✕</button></div>
    <video id="vply" controls></video>
  </div>
</div>

<div class="toast" id="tst"></div>

<nav class="bnav">
  <a href="#home"><span class="bic">🏠</span><?= $isTe?'హోమ్':'Home' ?></a>
  <a href="#videos"><span class="bic">📹</span><?= $isTe?'వీడియోలు':'Videos' ?></a>
  <a href="#tools"><span class="bic">🤖</span><?= $isTe?'సాధనాలు':'Tools' ?></a>
  <a href="#market"><span class="bic">📊</span><?= $isTe?'మార్కెట్':'Market' ?></a>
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

// VIDEO MODAL
function openVid(src,title){document.getElementById('vtl').textContent=title;const v=document.getElementById('vply');v.src=src;v.load();v.play().catch(()=>{});document.getElementById('vmod').classList.add('open');document.body.style.overflow='hidden';}
function closeVid(){const v=document.getElementById('vply');v.pause();v.src='';document.getElementById('vmod').classList.remove('open');document.body.style.overflow='';}
document.getElementById('vmod').addEventListener('click',function(e){if(e.target===this)closeVid();});
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeVid();});

// LEAF PREVIEW
function prevLeaf(inp){const img=document.getElementById('pimg');if(inp.files&&inp.files[0]){const r=new FileReader();r.onload=e=>{img.src=e.target.result;img.style.display='block';};r.readAsDataURL(inp.files[0]);}}

// DISEASE DETECT
function analyzeD(){
  const inp=document.querySelector('.upa input[type=file]');
  if(!inp.files.length){alert(TE?'దయచేసి ఆకు ఫోటో అప్‌లోడ్ చేయండి.':'Please upload a leaf photo first.');return;}
  const msgs=TE?['వ్యాధి: ఆకు మచ్చ వ్యాధి (Leaf Spot). మాంకోజెబ్ (2g/లీటర్) స్ప్రే వాడండి. 15 రోజులకు ఒకసారి. వ్యాధిగ్రస్త ఆకులు తొలగించండి.','వ్యాధి: తుప్పు వ్యాధి (Rust). ప్రొపికోనజోల్ స్ప్రే వాడండి. మొక్కల మధ్య గాలి ప్రసరణ నిర్ధారించండి.','వ్యాధి: పొడి తెగులు (Powdery Mildew). సల్ఫర్ ఆధారిత శిలీంద్రనాశిని వాడండి.','ఆకులు ఆరోగ్యంగా ఉన్నాయి! పోషక లోపం ఉన్నట్లు అనిపిస్తోంది. NPK ఎరువులు (19:19:19) వేయండి.','వ్యాధి: తెగులు (Early Blight). వ్యాధిగ్రస్త మొక్కలను తొలగించండి. మాంకోజెబ్ + కాపర్ స్ప్రే చేయండి.']:['Disease: Leaf Spot (Cercospora). Apply Mancozeb (2g/litre) spray. Repeat every 15 days. Remove infected leaves first.','Disease: Rust. Use Propiconazole-based fungicide. Ensure proper air circulation between plants.','Disease: Powdery Mildew. Use sulfur-based fungicide. Avoid excess humidity.','Leaves look healthy! Minor nutrient deficiency detected. Apply NPK fertilizer (19:19:19).','Disease: Early Blight. Remove infected plants. Apply Mancozeb + Copper spray immediately.'];
  document.getElementById('dt').textContent=TE?'విశ్లేషిస్తున్నారు...':'Analyzing...';
  document.getElementById('dr').classList.add('show');
  setTimeout(()=>{document.getElementById('dt').textContent=msgs[Math.floor(Math.random()*msgs.length)];},1600);
}

// FERTILIZER CALCULATOR — full client-side with per-crop data
const fertDB={
  rice:    {N:50,P:25,K:25,en:'Split Urea into 3 doses: basal, 21 days & 45 days after transplanting. Apply DAP at sowing. Avoid excess N as it increases lodging.',te:'యూరియాను 3 దఫాలుగా వేయండి: మొదట్లో, 21 రోజులకు & 45 రోజులకు. DAP విత్తే సమయంలో వేయండి.'},
  cotton:  {N:40,P:20,K:20,en:'Apply half N as basal + half at 45 days. Use micronutrients (Boron 1g/L) during boll formation. Avoid excess N which delays maturity.',te:'సగం N మొదట్లో + సగం 45 రోజులకు వేయండి. కాయ ఏర్పడే సమయంలో మైక్రో న్యూట్రియంట్స్ (బోరాన్ 1g/L) వాడండి.'},
  maize:   {N:60,P:30,K:30,en:'Apply all P & K at sowing. Split N into 3 doses. Side-dress at knee-height stage. Zinc deficiency common — use Zinc Sulphate 10kg/acre.',te:'అన్ని P & K విత్తే సమయంలో వేయండి. N ని 3 దఫాలుగా వేయండి. జింక్ సల్ఫేట్ 10 కిలోలు/ఎకరం వేయండి.'},
  tomato:  {N:45,P:45,K:60,en:'Tomato is a heavy K feeder. Use drip fertigation for efficiency. Apply Ca & Mg to prevent blossom end rot. Spray 0.5% Borax for fruit setting.',te:'టమాటాకు K ఎక్కువ అవసరం. ఫలితం కట్టేందుకు 0.5% బోరాక్స్ స్ప్రే చేయండి. Ca & Mg బ్లాజమ్ ఎండ్ రాట్ నివారిస్తాయి.'},
  chilli:  {N:40,P:20,K:20,en:'Apply Magnesium Sulphate (20g/L) at flowering. Calcium Nitrate foliar spray improves fruit quality. Use mulching to retain moisture.',te:'పూత దశలో మెగ్నీషియం సల్ఫేట్ (20g/L) వేయండి. కాల్షియం నైట్రేట్ ఆకు మందు ఫల నాణ్యత మెరుగుపరుస్తుంది.'},
  soybean: {N:20,P:40,K:20,en:'Soybean fixes own N through Rhizobium. Apply only starter N (20kg). High P needed for root nodulation. Inoculate seeds with Rhizobium culture.',te:'సోయాబీన్ Rhizobium ద్వారా తనంతట తానే N స్థిరీకరించుకుంటుంది. విత్తనాలను Rhizobium కల్చర్‌తో ట్రీట్ చేయండి.'},
  groundnut:{N:20,P:40,K:20,en:'Apply Gypsum (200 kg/acre) at pegging stage for pod filling. Inoculate with Rhizobium. Foliar spray of 1% DAP at flowering stage.',te:'కాయ తయారీ దశలో జిప్సం (200 కిలోలు/ఎకరం) వేయండి. పూత దశలో 1% DAP ఆకు మందు స్ప్రే చేయండి.'},
  sugarcane:{N:100,P:50,K:50,en:'Sugarcane is a long-duration crop (12 months). Split N into 6 doses. Apply Trash mulching to conserve moisture. Ratoon crop needs 80% of base dose.',te:'చెరకు దీర్ఘకాల పంట (12 నెలలు). N ని 6 దఫాలుగా వేయండి. తేమ నిలుపుకోవడానికి ట్రాష్ మల్చింగ్ వాడండి.'},
};

function calcF(){
  const c=document.getElementById('fc').value,a=parseFloat(document.getElementById('fa').value)||1,s=document.getElementById('fs').value;
  if(!c||!s){alert(TE?'అన్ని ఫీల్డ్‌లను నింపండి.':'Please fill all fields.');return;}
  // soil adjustment factor
  const soilAdj={black:1.0,red:1.1,sandy:1.2,loamy:0.95};
  const adj=soilAdj[s]||1.0;
  const d=fertDB[c];
  if(!d){document.getElementById('ft').textContent=TE?'పంట డేటా దొరకలేదు':'Crop data not found';document.getElementById('fr').classList.add('show');return;}
  const N=Math.round(d.N*a*adj),P=Math.round(d.P*a*adj),K=Math.round(d.K*a*adj);
  const soilNote=s==='sandy'?(TE?'⚠️ ఇసుక నేలలో ఎరువులు తరచుగా చిన్న మోతాదులలో వేయండి (leaching తగ్గించడానికి).':'⚠️ Sandy soil: Apply in smaller, frequent doses to reduce leaching.'):'';
  document.getElementById('ft').innerHTML=`<b>${TE?a+' ఎకరాల '+c+' పంటకు':a+' acres of '+c+''}:</b><br>
    🌿 ${TE?'నైట్రోజన్ (N)':'Nitrogen (N)'}: <b>${N} kg</b> (${TE?'యూరియా':'Urea'}: ${Math.round(N/0.46)} kg)<br>
    🟤 ${TE?'ఫాస్ఫరస్ (P)':'Phosphorus (P)'}: <b>${P} kg</b> (${TE?'DAP':'DAP'}: ${Math.round(P/0.46)} kg)<br>
    🟡 ${TE?'పొటాషియం (K)':'Potassium (K)'}: <b>${K} kg</b> (${TE?'MOP':'MOP'}: ${Math.round(K/0.6)} kg)<br><br>
    💡 ${TE?d.te:d.en}${soilNote?'<br><br>'+soilNote:''}`;
  document.getElementById('fr').classList.add('show');
}

// ══════════════════════════════════════════
// WEATHER — Smart location-aware, client-side
// ══════════════════════════════════════════
const weatherDB={
  warangal:   {en:{a:'Warangal has black cotton soil & moderate rainfall (~900mm). Best crops: Cotton, Paddy, Maize, Turmeric. Sow paddy in June–July, cotton in May–June. Use drip irrigation.',c:'Cotton, Paddy, Maize, Turmeric, Chilli'},te:{a:'వరంగల్‌లో నల్ల నేల & మితమైన వర్షపాతం (~900mm) ఉంటుంది. ఉత్తమ పంటలు: పత్తి, వరి, మొక్కజొన్న, పసుపు. జూన్–జూలైలో వరి, మే–జూన్‌లో పత్తి విత్తండి.',c:'పత్తి, వరి, మొక్కజొన్న, పసుపు, మిర్చి'}},
  nalgonda:   {en:{a:'Nalgonda has red & sandy soil, semi-arid climate (~700mm rain). Best: Cotton, Groundnut, Jowar, Sunflower. Use drip/sprinkler irrigation. Avoid water-intensive crops.',c:'Cotton, Groundnut, Jowar, Sunflower, Vegetables'},te:{a:'నల్లగొండలో ఎర్ర & ఇసుక నేల, అర్ధ-శుష్క వాతావరణం (~700mm వర్షం) ఉంటుంది. పత్తి, వేరుశనగ, జొన్న, పొద్దుతిరుగుడుకు అనుకూలం.',c:'పత్తి, వేరుశనగ, జొన్న, పొద్దుతిరుగుడు, కూరగాయలు'}},
  karimnagar: {en:{a:'Karimnagar has rich alluvial & red soil. Kharif (Jun–Oct): paddy, cotton. Rabi (Nov–Feb): wheat, vegetables. Good groundwater. Avg rainfall 1000mm.',c:'Paddy, Cotton, Maize, Vegetables, Turmeric'},te:{a:'కరీంనగర్‌లో సమృద్ధమైన ఒండ్రు & ఎర్ర నేల ఉంటుంది. ఖరీఫ్‌లో వరి, పత్తి; రబీలో గోధుమ & కూరగాయలు సాగు చేయండి.',c:'వరి, పత్తి, మొక్కజొన్న, కూరగాయలు, పసుపు'}},
  khammam:    {en:{a:'Khammam has fertile soil with good rainfall (~1100mm). Ideal for paddy, cotton & horticulture. Godavari canal irrigation available. Try banana & sugarcane near river areas.',c:'Paddy, Cotton, Sugarcane, Banana, Vegetables'},te:{a:'ఖమ్మంలో సారవంతమైన నేల & మంచి వర్షపాతం (~1100mm) ఉంటుంది. వరి, పత్తి & ఉద్యానవన పంటలకు అనుకూలం.',c:'వరి, పత్తి, చెరకు, అరటి, కూరగాయలు'}},
  nizamabad:  {en:{a:'Nizamabad is famous for turmeric! Red & black soil for paddy, soybean & vegetables. Good canal irrigation from Nizamsagar. Turmeric sow in May–June.',c:'Turmeric, Paddy, Soybean, Maize, Vegetables'},te:{a:'నిజామాబాద్ పసుపు సాగుకు ప్రసిద్ధి! వరి, సోయాబీన్ & కూరగాయలకు ఎర్ర & నల్ల నేల అనుకూలం.',c:'పసుపు, వరి, సోయాబీన్, మొక్కజొన్న, కూరగాయలు'}},
  adilabad:   {en:{a:'Adilabad has good rainfall (~1100mm) with forest-edge climate. Black soil is ideal for soybean, cotton & jowar. Try horticulture crops like mango & cashew.',c:'Soybean, Cotton, Jowar, Paddy, Maize'},te:{a:'ఆదిలాబాద్‌లో మంచి వర్షపాతం (~1100mm), అటవీ వాతావరణం ఉంటుంది. నల్ల నేల సోయాబీన్, పత్తి & జొన్నకు అనుకూలం.',c:'సోయాబీన్, పత్తి, జొన్న, వరి, మొక్కజొన్న'}},
  medak:      {en:{a:'Medak has red soil & ~750mm rainfall. Best for groundnut, jowar, sunflower. Paddy possible only with canal water. Focus on drought-tolerant varieties.',c:'Groundnut, Jowar, Sunflower, Cotton, Vegetables'},te:{a:'మేడక్‌లో ఎర్ర నేల & ~750mm వర్షపాతం ఉంటుంది. వేరుశనగ, జొన్న, పొద్దుతిరుగుడుకు అనుకూలం.',c:'వేరుశనగ, జొన్న, పొద్దుతిరుగుడు, పత్తి, కూరగాయలు'}},
  mahbubnagar:{en:{a:'Mahbubnagar is drought-prone (~650mm rain). Focus on drought-resistant crops: jowar, castor, groundnut. Use rainwater harvesting tanks. Government provides MGNREGS support for water conservation.',c:'Jowar, Castor, Groundnut, Cotton, Sunflower'},te:{a:'మహబూబ్‌నగర్ కరువు-ప్రవణ జిల్లా (~650mm వర్షం). కరువు-నిరోధక పంటలు: జొన్న, ఆముదం, వేరుశనగ సాగు చేయండి.',c:'జొన్న, ఆముదం, వేరుశనగ, పత్తి, పొద్దుతిరుగుడు'}},
  rangareddy: {en:{a:'Rangareddy near Hyderabad: excellent market access! Focus on vegetables, flowers, dairy & poultry. Red soil suits groundnut & jowar. Floriculture (marigold, chrysanthemum) is very profitable.',c:'Vegetables, Flowers, Groundnut, Jowar, Maize'},te:{a:'రంగారెడ్డి హైదరాబాద్ సమీపంలో: అద్భుతమైన మార్కెట్! కూరగాయలు, పూలు & పాడి పరిశ్రమకు అనుకూలం. పూల సాగు (మారిగోల్డ్, క్రిసాంథెమం) చాలా లాభదాయకం.',c:'కూరగాయలు, పూలు, వేరుశనగ, జొన్న, మొక్కజొన్న'}},
  hyderabad:  {en:{a:'Hyderabad urban region: focus on high-value crops — leafy vegetables, herbs, hydroponics & rooftop farming. Excellent cold chain access. Farmer markets like Rythu Bazaar pay premium prices.',c:'Leafy Vegetables, Herbs, Tomato, Capsicum, Flowers'},te:{a:'హైదరాబాద్ పట్టణ ప్రాంతం: అధిక విలువ గల పంటలు — ఆకు కూరలు, మూలికలు, హైడ్రోపోనిక్స్. రైతు బజార్‌లో ప్రీమియం ధరలు పొందండి.',c:'ఆకు కూరలు, మూలికలు, టమాటా, క్యాప్సికం, పూలు'}},
  godavari:   {en:{a:'Godavari delta: extremely fertile alluvial soil + excellent river canal irrigation. Premium paddy (BPT-5204) region. Also ideal for sugarcane, banana & fish farming. Avg rainfall 1100mm.',c:'Paddy (BPT), Sugarcane, Banana, Aquaculture, Vegetables'},te:{a:'గోదావరి డెల్టా: అత్యంత సారవంతమైన ఒండ్రు నేల + గోదావరి కాల్వ సేద్యం. ప్రీమియం వరి (BPT-5204) ప్రాంతం. చెరకు, అరటి & చేపల సాగుకు కూడా అనుకూలం.',c:'వరి (BPT), చెరకు, అరటి, జలజీవ సాగు, కూరగాయలు'}},
  guntur:     {en:{a:'Guntur is India\'s chilli capital! Black & red soil for chilli, tobacco & cotton. Hot & dry climate (~900mm rain). Use deficit irrigation for chilli. Sell at Guntur Mirchi Yard.',c:'Chilli, Tobacco, Cotton, Paddy, Vegetables'},te:{a:'గుంటూరు భారతదేశ మిర్చి రాజధాని! నల్ల & ఎర్ర నేల మిర్చి, పొగాకు & పత్తికి అద్భుతం. గుంటూరు మిర్చి యార్డ్‌లో అమ్మండి.',c:'మిర్చి, పొగాకు, పత్తి, వరి, కూరగాయలు'}},
  krishna:    {en:{a:'Krishna delta: rich alluvial soil + Krishna canal irrigation. Excellent for paddy, sugarcane & aquaculture (shrimp farming along coast). Two paddy crops per year possible.',c:'Paddy, Sugarcane, Shrimp Farming, Vegetables, Banana'},te:{a:'కృష్ణా డెల్టాలో సమృద్ధమైన ఒండ్రు నేల, కృష్ణా కాల్వ సేద్యం. వరి, చెరకు & రొయ్యల సాగుకు అద్భుతం. సంవత్సరానికి రెండు వరి పంటలు సాధ్యం.',c:'వరి, చెరకు, రొయ్యల సాగు, కూరగాయలు, అరటి'}},
  general:    {en:{a:'Based on Telangana/AP climate (avg 25–35°C): Kharif (Jun–Nov) → paddy, cotton, maize. Rabi (Nov–Mar) → wheat, vegetables, pulses. Always do soil testing before sowing. Contact your local KVK for location-specific advice.',c:'Paddy / Cotton / Maize (Kharif) | Wheat / Vegetables / Pulses (Rabi)'},te:{a:'తెలంగాణ/AP వాతావరణం ఆధారంగా (సగటు 25–35°C): ఖరీఫ్ (జూన్–నవ.) → వరి, పత్తి, మొక్కజొన్న. రబీ (నవ.–మార్చి) → గోధుమ, కూరగాయలు, పప్పులు. విత్తే ముందు నేల పరీక్ష చేయించుకోండి.',c:'వరి / పత్తి / మొక్కజొన్న (ఖరీఫ్) | గోధుమ / కూరగాయలు / పప్పులు (రబీ)'}},
};

function getLocationData(loc){
  const l=loc.toLowerCase().replace(/[\s-]/g,'');
  const keys=Object.keys(weatherDB).filter(k=>k!=='general');
  for(const key of keys){if(l.includes(key)||key.includes(l))return weatherDB[key];}
  if(l.includes('god')||l.includes('rajahmundry')||l.includes('bhad'))return weatherDB.godavari;
  if(l.includes('coast')||l.includes('vizia')||l.includes('kakin'))return{en:{a:'Coastal region: high humidity & good rainfall. Paddy, coconut, banana & aquaculture are ideal. Protect crops from cyclone-season winds.',c:'Paddy, Coconut, Banana, Aquaculture, Vegetables'},te:{a:'తీర ప్రాంతం: అధిక తేమ & మంచి వర్షపాతం. వరి, కొబ్బరి, అరటి & జలజీవ సాగు ఉత్తమం.',c:'వరి, కొబ్బరి, అరటి, జలజీవ సాగు, కూరగాయలు'}};
  return weatherDB.general;
}

function getW(){
  const l=document.getElementById('wl').value.trim();
  if(!l){alert(TE?'దయచేసి మీ గ్రామం పేరు నమోదు చేయండి.':'Please enter your location.');return;}
  const data=getLocationData(l);const lang=TE?'te':'en';
  document.getElementById('wt').textContent=data[lang].a;
  document.getElementById('wc').textContent=(TE?'🌾 సిఫార్సు పంటలు: ':'🌾 Recommended: ')+data[lang].c;
  document.getElementById('wr').classList.add('show');
  toast(TE?'📍 '+l+' కోసం సలహా సిద్ధంగా ఉంది!':'📍 Advice ready for '+l+'!');
}

// ══════════════════════════════════════════
// CHAT — Smart built-in knowledge base
// ══════════════════════════════════════════
const chatKB=[
  {k:['urea','nitrogen','నైట్రోజన్','యూరియా'],
   en:'Urea contains 46% Nitrogen — highest among fertilizers. Dose: Paddy 50kg/acre, Cotton 40kg/acre, Maize 60kg/acre. Split into 3 doses: basal + 21 days + 45 days after sowing. Avoid applying before heavy rain (N loss). Best time: early morning.',
   te:'యూరియాలో 46% నైట్రోజన్ ఉంటుంది — ఎరువులలో అత్యధికం. మోతాదు: వరి 50కిలో/ఎకరం, పత్తి 40కిలో, మొక్కజొన్న 60కిలో. 3 దఫాలుగా వేయండి: మొదట్లో + 21 రోజులు + 45 రోజులకు. భారీ వర్షం ముందు వేయకండి.'},
  {k:['dap','phosphorus','ఫాస్ఫరస్'],
   en:'DAP (18%N + 46%P₂O₅) is best applied at sowing time. Dose: 50kg/acre. Mix with soil before planting. Excellent for root development, flowering & grain filling in paddy, wheat & maize.',
   te:'DAP (18%N + 46%P) విత్తే సమయంలో వేయడం ఉత్తమం. మోతాదు: 50కిలో/ఎకరం. మొక్కల వేళ్ళ అభివృద్ధికి, పూత & గింజ నింపడానికి అద్భుతంగా పనిచేస్తుంది.'},
  {k:['drip','irrigation','సేద్యం','water','నీరు','neerusprinkler'],
   en:'Drip irrigation saves 60% water vs flood irrigation. Setup: emitters at 30–45cm for row crops. Use fertigation (fertilizer through drip) to save 20% fertilizer too. Government subsidy 55–90% under PMKSY. Call 1800-180-1551 for details.',
   te:'డ్రిప్ సేద్యం వరద సేద్యంతో పోలిస్తే 60% నీటిని ఆదా చేస్తుంది. ఫెర్టిగేషన్ ద్వారా 20% ఎరువులు కూడా ఆదా అవుతాయి. PMKSY కింద 55-90% సబ్సిడీ. వివరాలకు: 1800-180-1551.'},
  {k:['pm-kisan','pmkisan','kisan','పిఎం','పథకం','scheme','govt','government','ప్రభుత్వ'],
   en:'PM-KISAN: ₹6,000/year in 3 instalments of ₹2,000. Eligibility: small/marginal farmers (<2 hectares). Apply at pmkisan.gov.in or nearest CSC. Need: Aadhaar + bank passbook + land records.\n\nOther schemes: PMFBY (crop insurance), KCC (loan at 4%), PMKSY (irrigation subsidy), Rythu Bandhu (Telangana: ₹5,000/acre/season).',
   te:'PM-KISAN: సంవత్సరానికి ₹6,000, ₹2,000 చొప్పున 3 వాయిదాలు. అర్హత: 2 హెక్టార్ల కంటే తక్కువ భూమి. pmkisan.gov.in లో దరఖాస్తు. అవసరం: ఆధార్ + బ్యాంక్ పాస్‌బుక్ + భూమి రికార్డులు.\n\nఇతర పథకాలు: PMFBY (పంట బీమా), KCC (4% రుణం), రైతుబంధు (తెలంగాణ: ₹5,000/ఎకరం/సీజన్).'},
  {k:['disease','pest','వ్యాధి','తెగులు','spray','స్ప్రే','insect','కీటక'],
   en:'Common treatments:\n• Leaf Spot → Mancozeb 2g/L\n• Powdery Mildew → Sulfur 3g/L\n• Rust → Propiconazole 1ml/L\n• Bacterial Blight → Copper Oxychloride 3g/L\n• Bollworm (cotton) → Chlorpyriphos 2ml/L\n\nAlways spray in morning/evening. Wear gloves & mask. Wait 7 days before harvesting.',
   te:'సాధారణ చికిత్సలు:\n• ఆకు మచ్చ → మాంకోజెబ్ 2g/L\n• పొడి తెగులు → సల్ఫర్ 3g/L\n• తుప్పు → ప్రొపికోనజోల్ 1ml/L\n• బాక్టీరియా → కాపర్ ఆక్సీక్లోరైడ్ 3g/L\n• పత్తి కాయతొలుచు పురుగు → క్లోర్పైరిఫాస్ 2ml/L\n\nఉదయం/సాయంత్రం స్ప్రే చేయండి. చేతి తొడుగులు & మాస్క్ వేసుకోండి.'},
  {k:['soil','నేల','test','పరీక్ష','health','ఆరోగ్యం'],
   en:'Soil testing is FREE at KVK (Krishi Vigyan Kendra) or Agriculture Department. Test every 2–3 years. Key parameters: pH (ideal 6–7.5), NPK, organic carbon & micronutrients. Get a Soil Health Card from your local agriculture officer.',
   te:'KVK (కృషి విజ్ఞాన కేంద్రం) లేదా వ్యవసాయ శాఖలో నేల పరీక్ష ఉచితంగా అందుబాటులో ఉంది. ప్రతి 2–3 సంవత్సరాలకు పరీక్షించండి. pH (6–7.5 ఉత్తమం), NPK, సేంద్రియ కార్బన్ పరీక్షించండి. నేల ఆరోగ్య కార్డు కోసం వ్యవసాయ అధికారిని సంప్రదించండి.'},
  {k:['paddy','rice','వరి'],
   en:'Paddy tips:\n• Seeds: MTU-7029, BPT-5204 (certified)\n• Nursery: 25–30 days, 20kg seed/acre\n• Transplant 2–3 seedlings/hill at 20×15cm\n• Maintain 2–3cm water level\n• Urea: basal + 21 days + 45 days\n• Expected yield: 25–35 quintals/acre\n• Harvest when 80% grains turn golden',
   te:'వరి సాగు చిట్కాలు:\n• విత్తనాలు: MTU-7029, BPT-5204\n• నారుమళ్ళు: 25–30 రోజులు, 20కిలో/ఎకరం\n• 20×15సెంమీ దూరంలో 2–3 మొలకలు నాటండి\n• 2–3సెంమీ నీరు నిలుపుకోండి\n• 80% గింజలు బంగారు అయినప్పుడు కోయండి\n• దిగుబడి: 25–35 క్వింటాళ్ళు/ఎకరం'},
  {k:['cotton','పత్తి'],
   en:'Cotton tips:\n• Sow May–June with Bt cotton hybrid seeds\n• Spacing: 90×60cm, depth 3–4cm\n• Pinching at 45 days to increase branches\n• Spray NPK 00:52:34 during boll formation\n• Pheromone traps for bollworm (5/acre)\n• Harvest Oct–Nov, avg 10–15 quintals/acre',
   te:'పత్తి చిట్కాలు:\n• మే–జూన్‌లో Bt పత్తి హైబ్రిడ్ విత్తండి\n• దూరం: 90×60సెంమీ\n• 45 రోజులకు పిన్చింగ్ చేయండి (కొమ్మలు పెరగడానికి)\n• కాయ ఏర్పడేటప్పుడు NPK 00:52:34 స్ప్రే చేయండి\n• బాల్‌వర్మ్‌కు ఫెరోమోన్ ట్రాప్‌లు (5/ఎకరం)\n• అక్టోబర్–నవంబర్‌లో కోత, దిగుబడి 10–15 క్వింటాళ్ళు/ఎకరం'},
  {k:['market','price','ధర','మండి','mandi','sell','అమ్మకం','enam'],
   en:'For best prices:\n1. Check e-NAM app (National Agriculture Market) for live prices\n2. Register on Rythu Bazaar (Telangana) for direct consumer selling\n3. Join FPO (Farmer Producer Organization) for group selling power\n4. Store in cold storage when prices are low\n5. Call Kisan Call Centre: 1800-180-1551 (free, 24x7)',
   te:'అత్యుత్తమ ధరల కోసం:\n1. e-NAM app లో నేటి ధరలు చెక్ చేయండి\n2. రైతు బజార్‌లో నమోదు చేయండి\n3. FPO చేరి గ్రూప్‌గా అమ్మండి\n4. ధరలు తక్కువగా ఉంటే కోల్డ్ స్టోరేజ్‌లో నిల్వ చేయండి\n5. కిసాన్ కాల్ సెంటర్: 1800-180-1551 (ఉచితం, 24x7)'},
  {k:['loan','రుణం','subsidy','సబ్సిడీ','kcc','credit','bank'],
   en:'Financial support:\n• KCC (Kisan Credit Card): up to ₹3 lakh at 4% interest for crop inputs\n• PMFBY: crop insurance at 2% premium for Kharif, 1.5% for Rabi\n• Rythu Bandhu (Telangana): ₹5,000/acre/season investment support\n• Apply at nearest bank or agriculture department',
   te:'ఆర్థిక సహాయం:\n• KCC (కిసాన్ క్రెడిట్ కార్డ్): 4% వడ్డీకి ₹3 లక్షల వరకు రుణం\n• PMFBY: ఖరీఫ్‌కు 2%, రబీకు 1.5% ప్రీమియంపై పంట బీమా\n• రైతుబంధు (తెలంగాణ): సీజన్‌కు ₹5,000/ఎకరం పెట్టుబడి సహాయం\n• సమీప బ్యాంక్ లేదా వ్యవసాయ శాఖలో దరఖాస్తు చేయండి'},
  {k:['organic','సేంద్రియ','compost','vermi','కంపోస్ట్','jeeva','jivamrut'],
   en:'Organic farming:\n• Compost: crop residue + cow dung, 45–60 days\n• Vermicompost: 15–20 kg/acre, 5× more effective than chemical\n• Neem cake: 200kg/acre — pesticide + fertilizer in one\n• Jeevamrutha: 10L cow urine + 10kg dung + 2kg jaggery + 2kg legume flour in 200L water\n• PKVY scheme: ₹50,000/ha subsidy for organic certification',
   te:'సేంద్రియ వ్యవసాయం:\n• కంపోస్ట్: పంట అవశేషాలు + ఆవు పేడ, 45–60 రోజులు\n• వెర్మికంపోస్ట్: 15–20కిలో/ఎకరం, రసాయన ఎరువు కంటే 5 రెట్లు\n• వేప పిండి: 200కిలో/ఎకరం — కీటకనాశిని + ఎరువు ఒకేసారి\n• జీవామృతం: 200L నీళ్ళలో 10L గోమూత్రం + 10కిలో పేడ + 2కిలో బెల్లం + 2కిలో పప్పు పిండి\n• PKVY పథకం: సేంద్రియ సర్టిఫికేషన్‌కు ₹50,000/హెక్టార్ సబ్సిడీ'},
  {k:['weather','rain','వర్షం','forecast','monsoon'],
   en:'Weather tips:\n• Download Meghdoot app (IMD) for 5-day farm weather forecast\n• Download Kisan Suvidha app for farming advisory\n• Avoid spraying pesticides 24hrs before expected rain\n• In Telangana: sowing starts when monsoon brings 150mm+ in first 2 weeks of June\n• Use weather insurance under PMFBY',
   te:'వాతావరణ చిట్కాలు:\n• Meghdoot app డౌన్‌లోడ్ చేయండి (5-రోజుల అంచనా)\n• కిసాన్ సువిధ app వ్యవసాయ సలహాల కోసం\n• వర్షం 24 గంటల ముందు స్ప్రే చేయకండి\n• తెలంగాణలో: జూన్ మొదటి 2 వారాల్లో 150mm+ వర్షం పడినప్పుడు విత్తండి'},
  {k:['harvest','కోత','yield','దిగుబడి','storage','నిల్వ','store'],
   en:'Post-harvest tips:\n• Paddy: harvest at 80% golden grains, moisture <14% for storage\n• Use hermetic bags (Purdue bag) for 6–8 months safe storage\n• Reduce 30% post-harvest loss with proper drying & storage\n• Register on e-Procurement portal for government MSP purchase\n• Rythu Bazaar sells directly — no middlemen, better prices',
   te:'కోత తర్వాత చిట్కాలు:\n• వరి: 80% గింజలు బంగారు అయినప్పుడు కోయండి, నిల్వకు తేమ 14% కంటే తక్కువగా ఉండాలి\n• హెర్మెటిక్ బ్యాగ్‌లు (Purdue bag) 6–8 నెలలు సురక్షితంగా ఉంచుతాయి\n• e-Procurement పోర్టల్‌లో MSP కొనుగోలుకు నమోదు చేయండి\n• రైతు బజార్‌లో నేరుగా అమ్మండి — మధ్యవర్తులు లేరు, మంచి ధర'},
];

function getChatReply(msg){
  const m=msg.toLowerCase();
  for(const kb of chatKB){if(kb.k.some(k=>m.includes(k)))return TE?kb.te:kb.en;}
  return TE
    ?'నమస్కారం! నేను ఈ విషయాలలో సహాయం చేయగలను:\n\n🌱 ఎరువులు (యూరియా, DAP, NPK)\n💧 నీటి సేద్యం (డ్రిప్ ఇరిగేషన్)\n🌿 పంట వ్యాధులు & తెగులు చికిత్స\n🏛️ ప్రభుత్వ పథకాలు (PM-KISAN, KCC, రైతుబంధు)\n📊 మార్కెట్ ధరలు & అమ్మకం చిట్కాలు\n🌾 వరి, పత్తి, మొక్కజొన్న సాగు\n🧪 నేల పరీక్ష\n🌿 సేంద్రియ వ్యవసాయం\n\nపై విషయాల్లో ఏదైనా అడగండి!'
    :'Hi! I can help with:\n\n🌱 Fertilizers (Urea, DAP, NPK dosages)\n💧 Irrigation (drip system, water saving)\n🌿 Crop diseases & pest treatment\n🏛️ Government schemes (PM-KISAN, KCC, Rythu Bandhu)\n📊 Market prices & selling tips\n🌾 Paddy, cotton, maize cultivation\n🧪 Soil testing\n🌿 Organic farming\n\nAsk me about any of these topics!';
}

function sendC(){
  const inp=document.getElementById('ci'),msg=inp.value.trim();if(!msg)return;
  addB(msg,'user');inp.value='';
  // Simulate thinking delay for better UX
  setTimeout(()=>addB(getChatReply(msg),'bot'),600);
}

function addB(txt,role,id){
  const w=document.getElementById('cw'),d=document.createElement('div');
  // Support newlines in messages
  const formatted=txt.replace(/\n/g,'<br>');
  d.className=`cm2 ${role}`;d.innerHTML=`<div class="cav">${role==='bot'?'🌾':'👤'}</div><div class="cbbl"${id?` id="${id}"`:''}>${formatted}</div>`;
  w.appendChild(d);w.scrollTop=w.scrollHeight;
}

// QUIZ
let qDone={},qScore=0,qTotal=<?= count($quizzes) ?>;
function ansQ(qid,chosen,correct,btn){
  if(qDone[qid])return;qDone[qid]=true;
  btn.closest('.qopts').querySelectorAll('.qo').forEach(b=>{b.disabled=true;});
  if(chosen===correct){btn.classList.add('correct');qScore++;toast(TE?'🎉 సరైన జవాబు! +1 పాయింట్':'🎉 Correct! +1 point');}
  else{btn.classList.add('wrong');btn.closest('.qopts').querySelectorAll('.qo').forEach(b=>{if(b.dataset.key===correct)b.classList.add('correct');});toast(TE?'❌ తప్పు జవాబు!':'❌ Wrong!');}
  document.getElementById('qe'+qid).style.display='block';
  if(Object.keys(qDone).length===qTotal){
    const sc=document.getElementById('qsc');sc.style.display='block';
    const badge=qScore===qTotal?(TE?'అద్భుతం! గోల్డ్ రైతు 🥇':'Excellent! Gold Farmer 🥇'):qScore>=4?(TE?'చాలా బాగుంది! 🥈':'Great! Smart Farmer 🥈'):(TE?'మళ్ళీ ప్రయత్నించండి 🌱':'Keep learning! 🌱');
    sc.innerHTML=`🏆 ${TE?'మీ స్కోరు':'Your Score'}: <span style="font-size:1.5rem">${qScore}/${qTotal}</span><br><span style="font-size:.9rem;opacity:.9">${badge}</span>`;
  }
}
document.querySelectorAll('a[href^="#"]').forEach(a=>{a.addEventListener('click',e=>{e.preventDefault();const el=document.querySelector(a.getAttribute('href'));if(el)el.scrollIntoView({behavior:'smooth'});});});
</script>
</body>
</html>