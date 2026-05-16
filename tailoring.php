<?php
$lang = $_GET['lang'] ?? 'en';

$text = [
    'en' => [
        'title' => 'Tailoring Skill Learning',
        'button' => 'Government Schemes',
        'topics' => [
            'Basics of Stitching',
            'Types of Sewing Machines',
            'Body Measurements',
            'Dress Patterns'
        ]
    ],
    'te' => [
        'title' => 'టైలరింగ్ నైపుణ్య అభ్యాసం',
        'button' => 'ప్రభుత్వ పథకాలు',
        'topics' => [
            'కుట్టే ప్రాథమికాలు',
            'కుట్టు యంత్రాల రకాలు',
            'శరీర కొలతలు',
            'దుస్తుల నమూనాలు'
        ]
    ]
];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo $text[$lang]['title']; ?></title>

<style>
:root{
    --green:#2e7d32;
    --accent:#4caf50;
    --card:#ffffff;
    --shadow:0 10px 25px rgba(0,0,0,0.15);
}

*{ box-sizing:border-box; }

body{
    margin:0;
    font-family:'Poppins','Segoe UI',sans-serif;
    background:linear-gradient(135deg,#e8f5e9,#ffffff);
    overflow-x:hidden;
}

/* BACKGROUND ICONS */
.bg-icons{
    position:fixed;
    inset:0;
    pointer-events:none;
    z-index:0;
}

.bg-icons span{
    position:absolute;
    font-size:46px;
    opacity:0.6;
    filter:drop-shadow(0 0 10px rgba(0,200,0,0.9));
    animation:linear infinite;
}

@keyframes moveRight{
    from{ transform:translateX(-200px); }
    to{ transform:translateX(120vw); }
}

@keyframes moveLeft{
    from{ transform:translateX(120vw); }
    to{ transform:translateX(-200px); }
}

/* TOP BAR */
.topbar{
    position:relative;
    z-index:2;
    background:linear-gradient(135deg,#1b5e20,#43a047);
    color:white;
    padding:20px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-radius:0 0 35px 35px;
    box-shadow:0 12px 30px rgba(0,0,0,0.35);
}

.topbar h1{
    margin:0;
    font-size:24px;
    font-weight:700;
}

/* CONTROLS */
.controls{
    display:flex;
    gap:12px;
}

.controls select,
.controls button{
    padding:9px 18px;
    border-radius:25px;
    border:none;
    font-weight:600;
    cursor:pointer;
}

/* MAIN */
.main{
    position:relative;
    z-index:2;
    max-width:1000px;
    margin:40px auto;
    padding:0 16px;
}

/* TOPIC CARD */
.topic{
    background:var(--card);
    border-radius:20px;
    margin-bottom:24px;
    box-shadow:var(--shadow);
    overflow:hidden;
}

/* HEADER */
.topic-header{
    padding:18px 24px;
    font-size:18px;
    font-weight:600;
    cursor:pointer;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:linear-gradient(to right,#e8f5e9,#ffffff);
    border-left:7px solid var(--accent);
}

.topic-header .left{
    display:flex;
    align-items:center;
    gap:12px;
}

/* BODY */
.topic-body{
    display:none;
    padding:22px;
}

/* MEDIA GRID */
.media{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
}

.media img{
    width:100%;
    height:240px;
    object-fit:cover;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

/* VIDEOS – full visible (NO CROP) */
.media video,
.media iframe{
    width:100%;
    height:240px;
    object-fit:contain;
    background:#000;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}
</style>
</head>

<body>

<!-- BACKGROUND ICONS -->
<div class="bg-icons">
    <span style="top:8%; animation:moveRight 18s;">🧵</span>
    <span style="top:18%; animation:moveLeft 22s;">✂️</span>
    <span style="top:30%; animation:moveRight 20s;">🪡</span>
    <span style="top:45%; animation:moveLeft 24s;">📏</span>
    <span style="top:60%; animation:moveRight 19s;">👗</span>
    <span style="top:75%; animation:moveLeft 23s;">🧶</span>
</div>

<div class="topbar">
    <h1>🧵 <?php echo $text[$lang]['title']; ?></h1>

    <div class="controls">

        <!-- NEW SKILLS BUTTON (ONLY ADDITION) -->
        <button onclick="window.location.href='skills.php'" style="
            padding:6px 14px;
            font-size:13px;
            border-radius:18px;
            background:#ffffff;
            color:#1b5e20;
            font-weight:600;
        ">
            Back
        </button>

        <!-- EXISTING BUTTON -->
        <button onclick="window.open('https://www.india.gov.in/spotlight/pm-vishwakarma-scheme','_blank')">
            <?php echo $text[$lang]['button']; ?>
        </button>

        <select onchange="location='?lang='+this.value">
            <option value="en" <?php if($lang=='en') echo 'selected'; ?>>English</option>
            <option value="te" <?php if($lang=='te') echo 'selected'; ?>>తెలుగు</option>
        </select>
    </div>
</div>

<div class="main">

<div class="topic">
    <div class="topic-header" onclick="toggle(this)">
        <div class="left">🪡 <?php echo $text[$lang]['topics'][0]; ?></div> ▼
    </div>
    <div class="topic-body">
        <div class="media">
            <img src="t1.jpg">
            <img src="t2.jpg">
            <video controls><source src="t11.mp4"></video>
        </div>
    </div>
</div>

<div class="topic">
    <div class="topic-header" onclick="toggle(this)">
        <div class="left">🧵 <?php echo $text[$lang]['topics'][1]; ?></div> ▼
    </div>
    <div class="topic-body">
        <div class="media">
            <img src="m1.jpg">
            <img src="m2.png">
        </div>
    </div>
</div>

<div class="topic">
    <div class="topic-header" onclick="toggle(this)">
        <div class="left">📏 <?php echo $text[$lang]['topics'][2]; ?></div> ▼
    </div>
    <div class="topic-body">
        <div class="media">
            <video controls><source src="m11.mp4"></video>
        </div>
    </div>
</div>

<div class="topic">
    <div class="topic-header" onclick="toggle(this)">
        <div class="left">👗 <?php echo $text[$lang]['topics'][3]; ?></div> ▼
    </div>
    <div class="topic-body">
        <div class="media">
            <img src="p3.jpg">
            <img src="p2.png">
        </div>
    </div>
</div>

</div>

<script>
function toggle(el){
    let body = el.nextElementSibling;
    body.style.display = body.style.display === "block" ? "none" : "block";
}
</script>

</body>
</html>
