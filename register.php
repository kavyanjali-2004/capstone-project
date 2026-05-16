<?php
$conn = new mysqli("localhost", "root", "", "deshskill");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $village  = $_POST['village'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users1 WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $check = $stmt->get_result();

    if ($check->num_rows > 0) {

        $msg = "Email already registered | ఈ ఇమెయిల్ ఇప్పటికే ఉంది";

    } else {

// ✅ NEW
$insert = $conn->prepare(
    "INSERT INTO users1 (name, email, village, password, registered_date, is_active) 
     VALUES (?, ?, ?, ?, NOW(), 1)"
);
$insert->bind_param("ssss", $name, $email, $village, $password);
$insert->execute();

        // Redirect to login page
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>User Registration</title>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Noto+Sans+Telugu:wght@400;600&display=swap" rel="stylesheet"/>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --saffron:    #FF6B35;
    --saffron-d:  #E8521C;
    --saffron-g:  rgba(255,107,53,0.08);
    --green:      #2D7D46;
    --green-d:    #1B5E30;
    --green-g:    rgba(45,125,70,0.08);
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
    min-height: 100%;
    font-family: 'DM Sans', sans-serif;
    background: var(--cream);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    position: relative;
}

/* ── Decorative background ── */
body::before, body::after {
    content: '';
    position: fixed;
    border-radius: 50%;
    pointer-events: none;
    z-index: 0;
}
body::before {
    width: 500px; height: 500px;
    top: -160px; left: -160px;
    background: radial-gradient(circle, rgba(255,107,53,0.12) 0%, transparent 65%);
}
body::after {
    width: 420px; height: 420px;
    bottom: -130px; right: -130px;
    background: radial-gradient(circle, rgba(45,125,70,0.10) 0%, transparent 65%);
}

/* Floating dots pattern */
.bg-dots {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    background-image:
        radial-gradient(circle, rgba(245,166,35,0.15) 1.5px, transparent 1.5px);
    background-size: 36px 36px;
}

/* ── Wrapper ── */
.wrapper {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 460px;
    animation: floatUp 0.6s cubic-bezier(0.16,1,0.3,1) both;
}
@keyframes floatUp {
    from { opacity: 0; transform: translateY(32px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0)   scale(1); }
}

/* ── Brand badge ── */
.brand {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 20px;
}
.brand-icon {
    width: 46px; height: 46px;
    background: linear-gradient(135deg, var(--saffron), var(--saffron-d));
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
    box-shadow: 0 6px 18px rgba(255,107,53,0.35);
}
.brand-name {
    font-family: 'Baloo 2', sans-serif;
    font-size: 1.5rem;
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

/* Card top strip */
.card-strip {
    background: linear-gradient(135deg, var(--navy) 0%, #243650 50%, #1B4332 100%);
    padding: 28px 32px 24px;
    position: relative;
    overflow: hidden;
}
.card-strip::after {
    content: '🇮🇳';
    position: absolute;
    right: 22px; top: 50%; transform: translateY(-50%);
    font-size: 3rem;
    opacity: 0.12;
}
.card-strip h2 {
    font-family: 'Baloo 2', sans-serif;
    font-size: 1.6rem;
    font-weight: 800;
    color: #fff;
    margin-bottom: 4px;
}
.card-strip .sub {
    font-size: 13px;
    color: rgba(255,255,255,0.65);
    font-weight: 400;
}

/* Progress dots */
.steps {
    display: flex;
    gap: 6px;
    margin-top: 16px;
}
.step-dot {
    height: 4px;
    border-radius: 2px;
    background: rgba(255,255,255,0.25);
    flex: 1;
    transition: background 0.3s;
}
.step-dot.active { background: var(--gold); }

/* Card body */
.card-body {
    padding: 28px 32px 32px;
}

/* Field */
.field {
    margin-bottom: 14px;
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
    margin-bottom: 6px;
}
.field label .licon { font-size: 13px; }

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
    opacity: 0.7;
}
.input-wrap input {
    width: 100%;
    padding: 13px 14px 13px 42px;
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
.input-wrap input:focus + .focus-line { width: 100%; }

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

/* Two-column row */
.field-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

/* Divider */
.divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 6px 0 18px;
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

/* Submit button */
.submit-btn {
    width: 100%;
    padding: 15px;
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
.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(255,107,53,0.42);
}
.submit-btn:hover::before { left: 100%; }
.submit-btn:active { transform: translateY(0); }

/* Error message */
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

/* Login link */
.login-link {
    text-align: center;
    margin-top: 20px;
    font-size: 14px;
    color: var(--muted);
}
.login-link a {
    color: var(--green);
    font-weight: 700;
    text-decoration: none;
    position: relative;
}
.login-link a::after {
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
.login-link a:hover::after { transform: scaleX(1); }

/* Terms note */
.terms {
    text-align: center;
    font-size: 11.5px;
    color: #B5A8A0;
    margin-top: 14px;
    line-height: 1.6;
}

/* Strength bar */
.strength-bar {
    display: flex;
    gap: 4px;
    margin-top: 6px;
    height: 3px;
}
.strength-seg {
    flex: 1;
    border-radius: 2px;
    background: var(--border);
    transition: background 0.3s;
}

@media (max-width: 480px) {
    .card-strip, .card-body { padding-left: 22px; padding-right: 22px; }
    .field-row { grid-template-columns: 1fr; }
    .card-strip h2 { font-size: 1.35rem; }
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

        <!-- Strip header -->
        <div class="card-strip">
            <h2>Create Account</h2>
            <div class="sub">ఖాతా సృష్టించండి &nbsp;·&nbsp; Join thousands of learners</div>
            <div class="steps">
                <div class="step-dot active"></div>
                <div class="step-dot active"></div>
                <div class="step-dot"></div>
            </div>
        </div>

        <!-- Form -->
        <div class="card-body">
            <form method="POST" id="regForm">

                <!-- Name + Village -->
                <div class="field-row">
                    <div class="field">
                        <label><span class="licon">👤</span> Full Name</label>
                        <div class="input-wrap">
                            <span class="icon">✏️</span>
                            <input name="name" placeholder="పూర్తి పేరు / Full name" required>
                        </div>
                    </div>
                    <div class="field">
                        <label><span class="licon">🏡</span> Village</label>
                        <div class="input-wrap">
                            <span class="icon">📍</span>
                            <input name="village" placeholder="గ్రామం / Village" required>
                        </div>
                    </div>
                </div>

                <!-- Email -->
                <div class="field">
                    <label><span class="licon">📧</span> Email Address</label>
                    <div class="input-wrap">
                        <span class="icon">✉️</span>
                        <input name="email" type="email" placeholder="ఇమెయిల్ / your@email.com" required>
                    </div>
                </div>

                <div class="divider">secure your account</div>

                <!-- Password -->
                <div class="field">
                    <label><span class="licon">🔒</span> Password</label>
                    <div class="input-wrap">
                        <span class="icon">🔑</span>
                        <input name="password" type="password" id="pwField"
                               placeholder="పాస్‌వర్డ్ / Create password"
                               required oninput="checkStrength(this.value)">
                        <button type="button" class="pw-toggle" onclick="togglePw()" id="pwEye">👁️</button>
                    </div>
                    <!-- Strength indicator -->
                    <div class="strength-bar" id="strengthBar">
                        <div class="strength-seg" id="s1"></div>
                        <div class="strength-seg" id="s2"></div>
                        <div class="strength-seg" id="s3"></div>
                        <div class="strength-seg" id="s4"></div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <span>🚀</span> Create Account &nbsp;·&nbsp; నమోదు చేయండి
                </button>

            </form>

            <?php if ($msg != ""): ?>
            <div class="msg">
                <span>⚠️</span>
                <span><?php echo htmlspecialchars($msg); ?></span>
            </div>
            <?php endif; ?>

            <div class="login-link">
                Already have an account? <a href="login.php">Sign In →</a>
            </div>

            <div class="terms">
                By registering you agree to our Terms of Service<br>
                మీరు నమోదు చేసుకోవడం ద్వారా మా నిబంధనలకు అంగీకరిస్తున్నారు
            </div>

        </div><!-- /.card-body -->
    </div><!-- /.card -->
</div><!-- /.wrapper -->

<script>
// Password visibility toggle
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

// Password strength checker
function checkStrength(val) {
    const segs  = [s1, s2, s3, s4];
    const colors = ['#E74C3C','#F39C12','#F5A623','#2D7D46'];
    let score = 0;
    if (val.length >= 6)              score++;
    if (val.length >= 10)             score++;
    if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val))    score++;

    segs.forEach((s, i) => {
        document.getElementById('s' + (i+1)).style.background =
            i < score ? colors[score - 1] : 'var(--border)';
    });
}

// Animate step dots on focus
const inputs = document.querySelectorAll('input');
inputs.forEach((inp, idx) => {
    inp.addEventListener('focus', () => {
        const dots = document.querySelectorAll('.step-dot');
        const active = Math.min(idx + 1, dots.length);
        dots.forEach((d, i) => d.classList.toggle('active', i < active));
    });
});
</script>

</body>
</html>