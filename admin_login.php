<?php
session_start();

// Logout handler
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: role.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "deshskill");

// STATS
$totalUsers    = $conn->query("SELECT COUNT(*) AS c FROM users1")->fetch_assoc()['c'];
$activeUsers   = $conn->query("SELECT COUNT(*) AS c FROM users1 WHERE last_login >= NOW() - INTERVAL 1 DAY")->fetch_assoc()['c'];
$newThisMonth  = $conn->query("SELECT COUNT(*) AS c FROM users1 WHERE MONTH(registered_date)=MONTH(NOW()) AND YEAR(registered_date)=YEAR(NOW())")->fetch_assoc()['c'];
$searchesToday = $conn->query("SELECT COUNT(*) AS c FROM user_activity WHERE DATE(searched_at)=CURDATE()")->fetch_assoc()['c'];
$inactiveUsers = $conn->query("SELECT COUNT(*) AS c FROM users1 WHERE last_login < NOW() - INTERVAL 30 DAY OR last_login IS NULL")->fetch_assoc()['c'];

// TOP USERS
$topUsers = $conn->query("SELECT user_email, COUNT(*) AS total_searches FROM user_activity GROUP BY user_email ORDER BY total_searches DESC LIMIT 5");

// TOP MODULES
$topModules = $conn->query("SELECT module_name, COUNT(*) AS usage_count FROM user_activity GROUP BY module_name ORDER BY usage_count DESC LIMIT 5");

// CHART DATA
$chartRes = $conn->query("SELECT DATE(searched_at) AS day, COUNT(*) AS count FROM user_activity WHERE searched_at >= NOW() - INTERVAL 7 DAY GROUP BY DATE(searched_at) ORDER BY day ASC");
$chartLabels = []; $chartData = [];
while ($r = $chartRes->fetch_assoc()) {
    $chartLabels[] = $r['day'];
    $chartData[]   = $r['count'];
}

// ALL USERS
$allUsers = $conn->query("
    SELECT id, name, email, village, district, registered_date, last_login, login_count, is_active,
    CASE WHEN last_login >= NOW() - INTERVAL 1 DAY THEN 'Online'
         WHEN last_login >= NOW() - INTERVAL 7 DAY THEN 'Recent'
         ELSE 'Inactive' END AS status
    FROM users1 ORDER BY registered_date DESC
");

// RECENT ACTIVITY
$activities = $conn->query("SELECT user_email, module_name, searched_at FROM user_activity ORDER BY searched_at DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; background: #f0f4f2; }

  /* SIDEBAR */
  .sidebar {
    width: 220px; background: #1e4d35; min-height: 100vh;
    position: fixed; top: 0; left: 0; padding-top: 20px; z-index: 200;
  }
  .sidebar h2 { color: #7cffb2; text-align: center; font-size: 17px; margin-bottom: 28px; }
  .sidebar a {
    display: block; color: #cde8d9; padding: 13px 22px;
    text-decoration: none; font-size: 14px;
    border-left: 3px solid transparent; transition: 0.2s;
  }
  .sidebar a:hover { background: #2f6f4e; color: white; border-left: 3px solid #7cffb2; }
  .sidebar .logout-side {
    position: absolute; bottom: 20px; width: 100%; padding: 0 16px;
  }
  .sidebar .logout-side a {
    display: block; text-align: center; background: #e74c3c;
    color: white; padding: 11px; border-radius: 10px;
    font-weight: 600; font-size: 14px; border-left: none;
  }
  .sidebar .logout-side a:hover { background: #c0392b; border-left: none; }

  /* TOPBAR */
  .topbar {
    background: #2f6f4e; color: white; padding: 16px 28px;
    margin-left: 220px; display: flex; justify-content: space-between; align-items: center;
    position: sticky; top: 0; z-index: 100;
  }
  .topbar span { font-size: 13px; opacity: 0.85; }
  .topbar .logout-btn {
    background: #e74c3c; color: white; padding: 7px 18px;
    border-radius: 8px; text-decoration: none;
    font-size: 13px; font-weight: 600;
    transition: background 0.2s;
    white-space: nowrap;
  }
  .topbar .logout-btn:hover { background: #c0392b; }

  /* MAIN */
  .main { margin-left: 220px; padding: 28px; }

  /* STAT CARDS */
  .cards { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 26px; }
  .card {
    flex: 1; min-width: 140px; background: white; padding: 22px 16px;
    border-radius: 14px; box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    text-align: center; border-top: 4px solid #2f6f4e;
  }
  .card h2 { font-size: 34px; color: #2f6f4e; margin-bottom: 6px; }
  .card p  { font-size: 13px; color: #666; }
  .card.blue   { border-top-color: #2980b9; } .card.blue h2   { color: #2980b9; }
  .card.orange { border-top-color: #e67e22; } .card.orange h2 { color: #e67e22; }
  .card.red    { border-top-color: #e74c3c; } .card.red h2    { color: #e74c3c; }

  /* SECTION */
  .section {
    background: white; border-radius: 14px; padding: 22px;
    margin-bottom: 24px; box-shadow: 0 4px 14px rgba(0,0,0,0.07);
  }
  .section h3 {
    font-size: 15px; color: #2f6f4e; margin-bottom: 16px;
    border-bottom: 1px solid #e0ece6; padding-bottom: 10px;
  }

  /* TABLE */
  table { width: 100%; border-collapse: collapse; font-size: 13px; }
  th, td { padding: 11px 13px; text-align: left; border-bottom: 1px solid #eee; }
  th { background: #e8f4ed; color: #2f6f4e; font-weight: 600; }
  tr:hover td { background: #f9fcfa; }

  /* BADGES */
  .badge { padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
  .badge.Online   { background: #d4edda; color: #1a6b35; }
  .badge.Recent   { background: #fff3cd; color: #856404; }
  .badge.Inactive { background: #f8d7da; color: #842029; }
  .badge.active   { background: #d4edda; color: #1a6b35; }
  .badge.inactive { background: #f8d7da; color: #842029; }

  /* TWO COL */
  .two-col { display: flex; gap: 20px; margin-bottom: 24px; }
  .two-col .section { flex: 1; margin-bottom: 0; }

  /* SEARCH */
  .search-bar { margin-bottom: 12px; }
  .search-bar input {
    padding: 8px 14px; border: 1px solid #ccc; border-radius: 8px;
    width: 280px; font-size: 13px; outline: none;
  }
  .search-bar input:focus { border-color: #2f6f4e; }
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <h2>🌿 AdminPanel</h2>
  <a href="#overview">📊 Overview</a>
  <a href="#chart">📈 Activity Chart</a>
  <a href="#top">🏆 Top Stats</a>
  <a href="#activity">📋 Activity Log</a>
  <a href="#users">👥 All Users</a>
  <a href="admin_applications.php">View Applications</a>

  <div class="logout-side">
    <a href="?logout=1" onclick="return confirm('Logout చేయాలా? / Are you sure you want to logout?')">
      🚪 Logout
    </a>
  </div>
</div>

<!-- TOPBAR -->
<div class="topbar">
  <strong>Admin Dashboard</strong>
  <div style="display:flex; align-items:center; gap:16px;">
    <span>📅 <?= date('D, d M Y  H:i') ?> &nbsp;|&nbsp; Logged in as <strong>Admin</strong></span>
    <a href="?logout=1"
       class="logout-btn"
       onclick="return confirm('Logout చేయాలా? / Are you sure you want to logout?')">
      🚪 Logout
    </a>
  </div>
</div>

<!-- MAIN CONTENT -->
<div class="main">

  <!-- STAT CARDS -->
  <div id="overview" class="cards">
    <div class="card">
      <h2><?= $totalUsers ?></h2>
      <p>Total Users</p>
    </div>
    <div class="card blue">
      <h2><?= $activeUsers ?></h2>
      <p>Active (24 hrs)</p>
    </div>
    <div class="card orange">
      <h2><?= $newThisMonth ?></h2>
      <p>New This Month</p>
    </div>
    <div class="card">
      <h2><?= $searchesToday ?></h2>
      <p>Searches Today</p>
    </div>
    <div class="card red">
      <h2><?= $inactiveUsers ?></h2>
      <p>Inactive (30d+)</p>
    </div>
  </div>

  <!-- CHART -->
  <div id="chart" class="section">
    <h3>📈 Search Activity — Last 7 Days</h3>
    <canvas id="actChart" height="80"></canvas>
  </div>

  <!-- TOP USERS + TOP MODULES -->
  <div id="top" class="two-col">
    <div class="section">
      <h3>🏆 Most Active Users</h3>
      <table>
        <tr><th>#</th><th>Email</th><th>Searches</th></tr>
        <?php $i=1; while($r=$topUsers->fetch_assoc()): ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($r['user_email']) ?></td>
          <td><strong><?= $r['total_searches'] ?></strong></td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>
    <div class="section">
      <h3>📦 Most Used Modules</h3>
      <table>
        <tr><th>#</th><th>Module</th><th>Count</th></tr>
        <?php $i=1; while($r=$topModules->fetch_assoc()): ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($r['module_name']) ?></td>
          <td><strong><?= $r['usage_count'] ?></strong></td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </div>

  <!-- RECENT ACTIVITY -->
  <div id="activity" class="section">
    <h3>📋 Recent User Activity</h3>
    <table>
      <tr><th>Email</th><th>Module</th><th>Date & Time</th></tr>
      <?php while($r=$activities->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($r['user_email']) ?></td>
        <td><?= htmlspecialchars($r['module_name']) ?></td>
        <td><?= $r['searched_at'] ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- ALL USERS -->
  <div id="users" class="section">
    <h3>👥 All Registered Users</h3>
    <div class="search-bar">
      <input type="text" id="userSearch" placeholder="🔍 Search by name, email, village..." onkeyup="filterTable()">
    </div>
    <table id="userTable">
      <tr>
        <th>ID</th><th>Name</th><th>Email</th>
        <th>Village</th><th>District</th>
        <th>Registered</th><th>Last Login</th>
        <th>Logins</th><th>Active</th><th>Status</th>
      </tr>
      <?php while($r=$allUsers->fetch_assoc()): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['name']) ?></td>
        <td><?= htmlspecialchars($r['email']) ?></td>
        <td><?= htmlspecialchars($r['village'] ?? '—') ?></td>
        <td><?= htmlspecialchars($r['district'] ?? '—') ?></td>
        <td><?= $r['registered_date'] ?></td>
        <td><?= $r['last_login'] ?? '—' ?></td>
        <td><?= $r['login_count'] ?></td>
        <td><span class="badge <?= $r['is_active'] ? 'active' : 'inactive' ?>"><?= $r['is_active'] ? 'Yes' : 'No' ?></span></td>
        <td><span class="badge <?= $r['status'] ?>"><?= $r['status'] ?></span></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

</div><!-- end main -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('actChart').getContext('2d'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($chartLabels) ?>,
    datasets: [{
      label: 'Searches',
      data: <?= json_encode($chartData) ?>,
      backgroundColor: 'rgba(47,111,78,0.55)',
      borderColor: '#2f6f4e',
      borderWidth: 2,
      borderRadius: 6
    }]
  },
  options: {
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
  }
});

function filterTable() {
  const q = document.getElementById('userSearch').value.toLowerCase();
  document.querySelectorAll('#userTable tr:not(:first-child)').forEach(r => {
    r.style.display = r.innerText.toLowerCase().includes(q) ? '' : 'none';
  });
}

</script>
</body>
</html>