<?php
session_start();

// ── Simple admin password (change this!)
define('ADMIN_PASS', 'deshskill2024');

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

$msg     = '';
$msgType = '';

// ── LOGIN / LOGOUT
if (isset($_POST['login'])) {
    if ($_POST['password'] === ADMIN_PASS) {
        $_SESSION['farming_admin'] = true;
    } else {
        $msg = '❌ Wrong password!'; $msgType = 'error';
    }
}
if (isset($_GET['logout'])) {
    unset($_SESSION['farming_admin']);
    header('Location: farming_admin.php'); exit;
}

$loggedIn = !empty($_SESSION['farming_admin']);

// ── HANDLE FORM ACTIONS (only when logged in)
if ($loggedIn && $_SERVER['REQUEST_METHOD'] === 'POST') {

    // UPDATE single price row
    if (!empty($_POST['update_price'])) {
        $id    = (int)$_POST['id'];
        $price = (int)$_POST['price'];
        $trend = in_array($_POST['trend'], ['up','down','stable']) ? $_POST['trend'] : 'stable';
        $en    = trim($_POST['crop_en']);
        $te    = trim($_POST['crop_te']);
        $emoji = trim($_POST['emoji']);
        $pdo->prepare("UPDATE farming_market_prices SET crop_name_en=?,crop_name_te=?,emoji=?,price_per_quintal=?,trend=?,updated_at=NOW() WHERE id=?")
            ->execute([$en, $te, $emoji, $price, $trend, $id]);
        $msg = '✅ Price updated successfully!'; $msgType = 'success';
    }

    // ADD new crop
    if (!empty($_POST['add_crop'])) {
        $price = (int)$_POST['new_price'];
        $trend = in_array($_POST['new_trend'], ['up','down','stable']) ? $_POST['new_trend'] : 'stable';
        $en    = trim($_POST['new_en']);
        $te    = trim($_POST['new_te']);
        $emoji = trim($_POST['new_emoji']);
        if ($en && $te && $price) {
            $pdo->prepare("INSERT INTO farming_market_prices (crop_name_en,crop_name_te,emoji,price_per_quintal,trend,updated_at) VALUES (?,?,?,?,?,NOW())")
                ->execute([$en, $te, $emoji, $price, $trend]);
            $msg = '✅ New crop added!'; $msgType = 'success';
        } else {
            $msg = '⚠️ Please fill all required fields.'; $msgType = 'error';
        }
    }

    // DELETE crop
    if (!empty($_POST['delete_price'])) {
        $id = (int)$_POST['del_id'];
        $pdo->prepare("DELETE FROM farming_market_prices WHERE id=?")->execute([$id]);
        $msg = '🗑️ Crop removed.'; $msgType = 'success';
    }
}

// ── LOAD all prices
$prices = [];
if ($loggedIn) {
    $prices = $pdo->query("SELECT * FROM farming_market_prices ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Farming Admin — DeshSkill Hub</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
  --green:#1a6b3c;--g2:#2d9e5f;--lime:#8bc34a;--gold:#f5a623;
  --red:#e53935;--bg:#f0f7ee;--card:#fff;--text:#1a2b1f;--muted:#5a7a65;
  --border:#c8e6c9;--shad:0 4px 20px rgba(26,107,60,.13);--r:14px;
  --f:'Poppins',sans-serif;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{font-family:var(--f);background:var(--bg);color:var(--text);min-height:100vh}

/* TOPBAR */
.topbar{background:linear-gradient(135deg,var(--green),#0f4028);padding:0 24px;height:60px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 10px rgba(0,0,0,.3)}
.topbar h1{color:#fff;font-size:1.1rem;font-weight:800;display:flex;align-items:center;gap:8px}
.topbar a{color:rgba(255,255,255,.8);text-decoration:none;font-size:.82rem;font-weight:600;padding:6px 14px;border-radius:20px;border:1px solid rgba(255,255,255,.25);transition:.2s}
.topbar a:hover{background:rgba(255,255,255,.15);color:#fff}

/* WRAPPER */
.wrap{max-width:980px;margin:0 auto;padding:30px 16px}

/* ALERT */
.alert{padding:14px 18px;border-radius:12px;margin-bottom:22px;font-weight:600;font-size:.9rem}
.alert.success{background:#e8f5e9;color:#1b5e20;border-left:4px solid #2e7d32}
.alert.error{background:#ffebee;color:#b71c1c;border-left:4px solid var(--red)}

/* CARD */
.card{background:var(--card);border-radius:var(--r);box-shadow:var(--shad);padding:28px;border:1px solid var(--border);margin-bottom:24px}
.card h2{font-size:1.1rem;font-weight:700;color:var(--green);margin-bottom:20px;display:flex;align-items:center;gap:8px}

/* LOGIN FORM */
.login-wrap{display:flex;align-items:center;justify-content:center;min-height:100vh;background:linear-gradient(135deg,#1a6b3c,#2d9e5f)}
.login-box{background:#fff;border-radius:20px;padding:40px;width:100%;max-width:400px;box-shadow:0 20px 60px rgba(0,0,0,.25);text-align:center}
.login-box h2{font-size:1.4rem;font-weight:800;color:var(--green);margin-bottom:6px}
.login-box p{color:var(--muted);font-size:.88rem;margin-bottom:24px}

/* FORM ELEMENTS */
.fg{margin-bottom:14px;text-align:left}
.fg label{font-size:.82rem;font-weight:600;color:var(--green);display:block;margin-bottom:5px}
.fg input,.fg select{width:100%;padding:10px 14px;border:2px solid var(--border);border-radius:10px;font-family:var(--f);font-size:.9rem;transition:border-color .2s;background:#f9fdf9}
.fg input:focus,.fg select:focus{outline:none;border-color:var(--g2);background:#fff}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 20px;border-radius:30px;border:none;font-family:var(--f);font-weight:700;font-size:.85rem;cursor:pointer;transition:all .2s}
.bp{background:var(--green);color:#fff}.bp:hover{background:var(--g2)}
.bfw{width:100%;justify-content:center;padding:12px}
.bsm{padding:7px 14px;font-size:.78rem}
.bdel{background:#ffebee;color:var(--red);border:2px solid #ffcdd2}.bdel:hover{background:var(--red);color:#fff}
.bgo{background:var(--lime);color:var(--green)}.bgo:hover{background:#7cb342}

/* PRICE TABLE */
.ptable{width:100%;border-collapse:collapse;font-size:.88rem}
.ptable th{background:#f0f7ee;color:var(--green);font-weight:700;padding:11px 14px;text-align:left;border-bottom:2px solid var(--border)}
.ptable td{padding:10px 14px;border-bottom:1px solid var(--border);vertical-align:middle}
.ptable tr:hover td{background:#f9fdf9}
.ptable tr:last-child td{border-bottom:none}

/* INLINE EDIT INPUTS */
.ie{width:100%;padding:7px 10px;border:2px solid var(--border);border-radius:8px;font-family:var(--f);font-size:.85rem;background:#f9fdf9}
.ie:focus{outline:none;border-color:var(--g2);background:#fff}
.ie-price{max-width:110px}
.ie-emoji{max-width:70px;text-align:center}
.ie-trend{max-width:120px}

/* TREND BADGE */
.tb{display:inline-block;padding:3px 10px;border-radius:20px;font-size:.75rem;font-weight:700}
.tb.up{background:#e8f5e9;color:#2e7d32}
.tb.down{background:#ffebee;color:#c62828}
.tb.stable{background:#fff8e1;color:#f57f17}

/* ADD NEW FORM */
.add-grid{display:grid;grid-template-columns:70px 1fr 1fr 130px 130px;gap:12px;align-items:end}
@media(max-width:700px){.add-grid{grid-template-columns:1fr 1fr}}

/* STATS ROW */
.stats{display:flex;gap:16px;margin-bottom:24px;flex-wrap:wrap}
.stat{background:var(--card);border-radius:12px;padding:16px 22px;border:1px solid var(--border);box-shadow:var(--shad);display:flex;align-items:center;gap:12px}
.stat-ic{font-size:1.8rem}
.stat-val{font-size:1.4rem;font-weight:800;color:var(--green)}
.stat-lbl{font-size:.75rem;color:var(--muted)}

/* BACK LINK */
.back-link{display:inline-flex;align-items:center;gap:6px;color:var(--green);text-decoration:none;font-weight:600;font-size:.85rem;margin-bottom:20px;padding:8px 16px;background:#fff;border-radius:20px;border:1px solid var(--border);box-shadow:0 2px 8px rgba(0,0,0,.07)}
.back-link:hover{background:#e8f5e9}

@media(max-width:600px){.ptable{font-size:.78rem}.ptable th,.ptable td{padding:8px 8px}}
</style>
</head>
<body>

<?php if (!$loggedIn): ?>
<!-- ════════ LOGIN ════════ -->
<div class="login-wrap">
  <div class="login-box">
    <div style="font-size:3rem;margin-bottom:12px">🌾</div>
    <h2>Farming Admin</h2>
    <p>DeshSkill Hub — Market Price Manager</p>
    <?php if ($msg): ?>
      <div class="alert error" style="margin-bottom:16px"><?= $msg ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="fg">
        <label>Admin Password</label>
        <input type="password" name="password" placeholder="Enter admin password" required autofocus>
      </div>
      <button type="submit" name="login" class="btn bp bfw" style="margin-top:8px">🔐 Login</button>
    </form>
    <p style="margin-top:18px;font-size:.78rem;color:var(--muted)">Default password: <code>deshskill2024</code><br>Change it in farming_admin.php line 7</p>
  </div>
</div>

<?php else: ?>
<!-- ════════ ADMIN PANEL ════════ -->
<div class="topbar">
  <h1>🌾 Farming Admin Panel</h1>
  <a href="?logout=1">🚪 Logout</a>
</div>

<div class="wrap">

  <a href="farming.php" class="back-link">← Back to Farming Module</a>

  <?php if ($msg): ?>
    <div class="alert <?= $msgType ?>"><?= $msg ?></div>
  <?php endif; ?>

  <!-- STATS -->
  <?php
    $total  = count($prices);
    $rising = count(array_filter($prices, fn($p)=>$p['trend']==='up'));
    $fall   = count(array_filter($prices, fn($p)=>$p['trend']==='down'));
    $upd    = $prices ? $prices[0]['updated_at'] : '—';
  ?>
  <div class="stats">
    <div class="stat"><span class="stat-ic">🌾</span><div><div class="stat-val"><?= $total ?></div><div class="stat-lbl">Total Crops</div></div></div>
    <div class="stat"><span class="stat-ic">↑</span><div><div class="stat-val" style="color:#2e7d32"><?= $rising ?></div><div class="stat-lbl">Prices Rising</div></div></div>
    <div class="stat"><span class="stat-ic">↓</span><div><div class="stat-val" style="color:#c62828"><?= $fall ?></div><div class="stat-lbl">Prices Falling</div></div></div>
    <div class="stat"><span class="stat-ic">🕐</span><div><div class="stat-val" style="font-size:.9rem"><?= date('d M Y', strtotime($upd)) ?></div><div class="stat-lbl">Last Updated</div></div></div>
  </div>

  <!-- ═══ EDIT PRICES TABLE ═══ -->
  <div class="card">
    <h2>📊 Manage Market Prices</h2>
    <p style="font-size:.84rem;color:var(--muted);margin-bottom:20px">Edit price and trend for each crop, then click <b>Update</b>. Changes reflect immediately on the farming page.</p>

    <div style="overflow-x:auto">
    <table class="ptable">
      <thead>
        <tr>
          <th>Emoji</th>
          <th>Crop (English)</th>
          <th>పంట (Telugu)</th>
          <th>Price ₹ / Quintal</th>
          <th>Trend</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($prices as $p): ?>
        <tr>
          <form method="POST">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <td><input type="text" name="emoji" value="<?= htmlspecialchars($p['emoji']) ?>" class="ie ie-emoji" maxlength="5"></td>
          <td><input type="text" name="crop_en" value="<?= htmlspecialchars($p['crop_name_en']) ?>" class="ie"></td>
          <td><input type="text" name="crop_te" value="<?= htmlspecialchars($p['crop_name_te']) ?>" class="ie"></td>
          <td>
            <input type="number" name="price" value="<?= $p['price_per_quintal'] ?>" class="ie ie-price" min="1" required>
          </td>
          <td>
            <select name="trend" class="ie ie-trend">
              <option value="up"     <?= $p['trend']==='up'    ?'selected':'' ?>>↑ Rising</option>
              <option value="down"   <?= $p['trend']==='down'  ?'selected':'' ?>>↓ Falling</option>
              <option value="stable" <?= $p['trend']==='stable'?'selected':'' ?>>→ Stable</option>
            </select>
          </td>
          <td style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            <button type="submit" name="update_price" value="1" class="btn bp bsm">💾 Update</button>
          </form>
          <form method="POST" onsubmit="return confirm('Delete this crop?')">
            <input type="hidden" name="del_id" value="<?= $p['id'] ?>">
            <button type="submit" name="delete_price" value="1" class="btn bdel bsm">🗑 Delete</button>
          </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>

  <!-- ═══ ADD NEW CROP ═══ -->
  <div class="card">
    <h2>➕ Add New Crop Price</h2>
    <form method="POST">
      <div class="add-grid">
        <div class="fg" style="margin:0">
          <label>Emoji</label>
          <input type="text" name="new_emoji" placeholder="🌿" maxlength="5" class="ie">
        </div>
        <div class="fg" style="margin:0">
          <label>Crop Name (English) *</label>
          <input type="text" name="new_en" placeholder="e.g. Wheat" required class="ie">
        </div>
        <div class="fg" style="margin:0">
          <label>పంట పేరు (Telugu) *</label>
          <input type="text" name="new_te" placeholder="ఉదా: గోధుమ" required class="ie">
        </div>
        <div class="fg" style="margin:0">
          <label>Price ₹ / Quintal *</label>
          <input type="number" name="new_price" placeholder="2000" min="1" required class="ie">
        </div>
        <div class="fg" style="margin:0">
          <label>Trend</label>
          <select name="new_trend" class="ie">
            <option value="up">↑ Rising</option>
            <option value="stable" selected>→ Stable</option>
            <option value="down">↓ Falling</option>
          </select>
        </div>
      </div>
      <button type="submit" name="add_crop" value="1" class="btn bgo" style="margin-top:16px">
        ➕ Add Crop to Market
      </button>
    </form>
  </div>

  <!-- ═══ HOW TO USE ═══ -->
  <div class="card" style="background:#fffde7;border-color:#ffe082">
    <h2 style="color:#f57f17">📖 How to Use This Admin Panel</h2>
    <div style="font-size:.88rem;line-height:1.9;color:#555">
      <p>1. <b>Edit prices inline</b> — Click on any price number, change it, click <b>💾 Update</b></p>
      <p>2. <b>Change trend arrows</b> — Select ↑ Rising / ↓ Falling / → Stable from the dropdown</p>
      <p>3. <b>Add a new crop</b> — Fill the form below the table and click <b>➕ Add Crop</b></p>
      <p>4. <b>Delete a crop</b> — Click 🗑 Delete (you'll be asked to confirm)</p>
      <p>5. <b>Changes are instant</b> — Open <a href="smart_farming.php" style="color:var(--green);font-weight:700">smart_farming.php</a> to see updated prices immediately</p>
      <p style="margin-top:10px;color:#888">⚙️ To change admin password, edit line 7 in <code>farming_admin.php</code></p>
    </div>
  </div>

</div>
<?php endif; ?>
</body>
</html>