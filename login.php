<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "deshskill");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // Fetch user
    $stmt = $conn->prepare("SELECT * FROM users1 WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {

        $user = $res->fetch_assoc();

        if (password_verify($pass, $user['password'])) {

            // Store session
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name']  = $user['name'];

            // Update last login time
            date_default_timezone_set("Asia/Kolkata");
            $time = date("Y-m-d H:i:s");

// ✅ NEW — updates last_login + increments login_count
$update = $conn->prepare("UPDATE users1 SET last_login = ?, login_count = login_count + 1 WHERE email = ?");
$update->bind_param("ss", $time, $email);
$update->execute();

// ✅ Also log activity
$module = "Login";
$activity = $conn->prepare("INSERT INTO user_activity (user_email, module_name, searched_at) VALUES (?, ?, NOW())");
$activity->bind_param("ss", $email, $module);
$activity->execute();

            // Redirect to skills page
            header("Location: skills.php");
            exit();

        } else {
            $msg = "Wrong Password | తప్పు పాస్‌వర్డ్";
        }

    } else {
        $msg = "User Not Found | వినియోగదారు లభించలేదు";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>User Login</title>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Noto+Sans+Telugu:wght@400;600&display=swap" rel="stylesheet"/>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --saffron:    #FF6B35;
    --saffron-d:  #E8521C;
    --green:      #2D7D46;
    --green-d:    #1B5E30;
    --navy:       #1A2B4A;
    --gold:       #F5A623;
    --cream:      #FFF9F5;
    --white:      #FFFFFF;
    --border:     #E8DDD5;
    --muted:      #8A7A70;
    --red:        #C0392B;
    --red-bg:     #FEF0EE;
    --red-border: #F5C0BB;
    --ink:        #2C1810;
    --radius:     14px;
}

html, body {
    height: 100%;
    font-family: 'DM Sans', sans-serif;
    background: var(--cream);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 16px;
    position: relative;
    overflow-y: auto;
}

/* ── Background blobs ── */
body::before, body::after {
    content: '';
    position: fixed;
    border-radius: 50%;
    pointer-events: none;
    z-index: 0;
}
body::before {
    width: 520px; height: 520px;
    top: -170px; right: -150px;
    background: radial-gradient(circle, rgba(255,107,53,0.11) 0%, transparent 65%);
}
body::after {
    width: 440px; height: 440px;
    bottom: -140px; left: -140px;
    background: radial-gradient(circle, rgba(45,125,70,0.10) 0%, transparent 65%);
}

/* Dot grid */
.bg-dots {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    background-image: radial-gradient(circle, rgba(245,166,35,0.14) 1.5px, transparent 1.5px);
    background-size: 36px 36px;
}

/* ── Wrapper ── */
.wrapper {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 440px;
    animation: floatUp 0.6s cubic-bezier(0.16,1,0.3,1) both;
}
@keyframes floatUp {
    from { opacity: 0; transform: translateY(32px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0)   scale(1); }
}

/* ── Brand ── */
.brand {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 12px;
}
.brand-icon {
    width: 40px; height: 40px;
    background: linear-gradient(135deg, var(--saffron), var(--saffron-d));
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    box-shadow: 0 6px 18px rgba(255,107,53,0.35);
}
.brand-name {
    font-family: 'Baloo 2', sans-serif;
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--navy);
    line-height: 1;
}
.brand-name span { color: var(--saffron); }

/* ── Card ── */
.card {
    background: var(--white);
    border-radius: 24px;
    box-shadow:
        0 1px 0 rgba(255,255,255,0.9) inset,
        0 2px 4px rgba(44,24,16,0.04),
        0 12px 32px rgba(44,24,16,0.10),
        0 40px 80px rgba(44,24,16,0.06);
    overflow: hidden;
}

/* Card strip header */
.card-strip {
    background: linear-gradient(135deg, var(--navy) 0%, #243650 50%, #1B4332 100%);
    padding: 18px 32px 16px;
    position: relative;
    overflow: hidden;
    text-align: center;
}
.card-strip::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}
.card-strip::after {
    content: '👋';
    position: absolute;
    right: 24px; top: 50%; transform: translateY(-50%);
    font-size: 3.5rem;
    opacity: 0.13;
}

/* Avatar ring */
.avatar-ring {
    width: 58px; height: 58px;
    background: linear-gradient(135deg, var(--saffron), var(--gold));
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem;
    margin: 0 auto 10px;
    box-shadow: 0 0 0 4px rgba(255,255,255,0.15), 0 8px 24px rgba(255,107,53,0.35);
    position: relative;
    z-index: 1;
}
.card-strip h2 {
    font-family: 'Baloo 2', sans-serif;
    font-size: 1.3rem;
    font-weight: 800;
    color: #fff;
    margin-bottom: 3px;
    position: relative;
    z-index: 1;
}
.card-strip .sub {
    font-size: 13px;
    color: rgba(255,255,255,0.6);
    position: relative;
    z-index: 1;
}

/* Card body */
.card-body {
    padding: 20px 32px 24px;
}

/* Field */
.field {
    margin-bottom: 10px;
    position: relative;
}
.field label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.07em;
    margin-bottom: 7px;
}
.input-wrap {
    position: relative;
}
.input-wrap .icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 15px;
    pointer-events: none;
    opacity: 0.65;
}
.input-wrap input {
    width: 100%;
    padding: 11px 14px 11px 42px;
    border: 2px solid var(--border);
    border-radius: var(--radius);
    font-size: 14.5px;
    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
    background: var(--cream);
    outline: none;
    transition: all 0.22s;
}
.input-wrap input::placeholder { color: #C4B5AC; }
.input-wrap input:focus {
    border-color: var(--saffron);
    background: var(--white);
    box-shadow: 0 0 0 4px rgba(255,107,53,0.10);
}

/* Password toggle */
.pw-toggle {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 16px;
    opacity: 0.5;
    transition: opacity 0.2s;
    background: none;
    border: none;
    padding: 0;
    line-height: 1;
}
.pw-toggle:hover { opacity: 0.9; }

/* Divider */
.divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 2px 0 10px;
    color: var(--muted);
    font-size: 12px;
    font-weight: 500;
}
.divider::before, .divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
}

/* Submit */
.submit-btn {
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: var(--radius);
    background: linear-gradient(135deg, var(--saffron) 0%, var(--saffron-d) 100%);
    color: #fff;
    font-size: 15px;
    font-weight: 700;
    font-family: 'Baloo 2', sans-serif;
    letter-spacing: 0.03em;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: all 0.25s;
    box-shadow: 0 4px 16px rgba(255,107,53,0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.submit-btn::before {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
    transition: left 0.5s;
}
.submit-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(255,107,53,0.42); }
.submit-btn:hover::before { left: 100%; }
.submit-btn:active { transform: translateY(0); }

/* Error */
.msg {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 16px;
    padding: 12px 16px;
    background: var(--red-bg);
    border: 1.5px solid var(--red-border);
    border-radius: 10px;
    color: var(--red);
    font-size: 13.5px;
    font-weight: 500;
    animation: shake 0.4s ease;
}
@keyframes shake {
    0%,100% { transform: translateX(0); }
    20%      { transform: translateX(-6px); }
    40%      { transform: translateX(6px); }
    60%      { transform: translateX(-4px); }
    80%      { transform: translateX(4px); }
}

/* Register link */
.reg-link {
    text-align: center;
    margin-top: 14px;
    font-size: 13.5px;
    color: var(--muted);
}
.reg-link a {
    color: var(--green);
    font-weight: 700;
    text-decoration: none;
    position: relative;
}
.reg-link a::after {
    content: '';
    position: absolute;
    bottom: -2px; left: 0; right: 0;
    height: 2px;
    background: var(--green);
    border-radius: 1px;
    transform: scaleX(0);
    transition: transform 0.25s;
    transform-origin: left;
}
.reg-link a:hover::after { transform: scaleX(1); }

/* Feature pills */
.features {
    display: flex;
    justify-content: center;
    gap: 6px;
    flex-wrap: wrap;
    margin-top: 10px;
}
.feature-pill {
    display: flex;
    align-items: center;
    gap: 5px;
    background: var(--cream);
    border: 1.5px solid var(--border);
    border-radius: 50px;
    padding: 4px 10px;
    font-size: 11px;
    color: var(--muted);
    font-weight: 500;
}

@media (max-width: 480px) {
    .card-strip, .card-body { padding-left: 20px; padding-right: 20px; }
    .card-strip h2 { font-size: 1.3rem; }
}
</style>
</head>
<body>

<div class="bg-dots"></div>

<div class="wrapper">

    <!-- Brand -->
    <div class="brand">
        <div class="brand-icon">🌿</div>
        <div class="brand-name">Desh<span>Skill</span> Hub</div>
    </div>

    <div class="card">

        <!-- Header strip -->
        <div class="card-strip">
            <div class="avatar-ring">🔐</div>
            <h2>Welcome Back!</h2>
            <div class="sub">తిరిగి స్వాగతం &nbsp;·&nbsp; Sign in to continue</div>
        </div>

        <!-- Form -->
        <div class="card-body">

            <form method="POST">

                <!-- Email -->
                <div class="field">
                    <label>📧 &nbsp;Email Address</label>
                    <div class="input-wrap">
                        <span class="icon">✉️</span>
                        <input name="email" type="email"
                               placeholder="ఇమెయిల్ / your@email.com" required>
                    </div>
                </div>

                <div class="divider">secure login</div>

                <!-- Password -->
                <div class="field">
                    <label>🔒 &nbsp;Password</label>
                    <div class="input-wrap">
                        <span class="icon">🔑</span>
                        <input name="password" type="password" id="pwField"
                               placeholder="పాస్‌వర్డ్ / Enter password" required>
                        <button type="button" class="pw-toggle" onclick="togglePw()" id="pwEye">👁️</button>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <span>🚀</span> Sign In &nbsp;·&nbsp; లాగిన్ చేయండి
                </button>

            </form>

            <!-- Error message -->
            <?php if ($msg != ""): ?>
            <div class="msg">
                <span>⚠️</span>
                <span><?php echo htmlspecialchars($msg); ?></span>
            </div>
            <?php endif; ?>

            <!-- Register link -->
            <div class="reg-link">
                New user? <a href="register.php">Create Account →</a>
            </div>

            <!-- Feature pills -->
            <div class="features">
                <div class="feature-pill">🔒 Secure Login</div>
                <div class="feature-pill">🆓 Free Access</div>
                <div class="feature-pill">📱 Mobile Ready</div>
            </div>

        </div><!-- /.card-body -->
    </div><!-- /.card -->
</div><!-- /.wrapper -->

<script>
function togglePw() {
    const f = document.getElementById('pwField');
    const e = document.getElementById('pwEye');
    if (f.type === 'password') {
        f.type = 'text';
        e.textContent = '🙈';
    } else {
        f.type = 'password';
        e.textContent = '👁️';
    }
}
</script>

</body>
</html>