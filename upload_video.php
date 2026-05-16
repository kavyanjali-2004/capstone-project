<?php
$conn = new mysqli("localhost","root","","deshskill");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

$msg = "";

if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST['skill']) && isset($_FILES['video'])){

    $name  = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $skill = $_POST['skill'] ?? '';

    $video = $_FILES['video']['name'] ?? '';
    $tmp   = $_FILES['video']['tmp_name'] ?? '';

    if(!empty($video)){

        $folder = "uploads/";

        if(!is_dir($folder)){
            mkdir($folder,0777,true);
        }

        $path = $folder.time()."_".$video;

        if(move_uploaded_file($tmp,$path)){

            $sql = "INSERT INTO videos (user_name, email, phone, skill, video_path)
                    VALUES ('$name','$email','$phone','$skill','$path')";

            if($conn->query($sql) === TRUE){
                $msg = "success";
            } else {
                $msg = "error";
            }

        } else {
            $msg = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Skill Video</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&family=Noto+Sans+Telugu:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    :root {
        --forest:   #1B4332;
        --emerald:  #2D6A4F;
        --mint:     #52B788;
        --lime:     #95D5B2;
        --cream:    #F8FBF8;
        --white:    #FFFFFF;
        --ink:      #1A2E1F;
        --muted:    #6B8070;
        --border:   #D8EBE0;
        --error:    #C0392B;
        --gold:     #F4A261;
    }

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--cream);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        position: relative;
        overflow: hidden;
    }

    /* Decorative background blobs */
    body::before {
        content: '';
        position: fixed;
        top: -120px; left: -120px;
        width: 450px; height: 450px;
        background: radial-gradient(circle, rgba(82,183,136,0.18) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    body::after {
        content: '';
        position: fixed;
        bottom: -100px; right: -80px;
        width: 380px; height: 380px;
        background: radial-gradient(circle, rgba(45,106,79,0.13) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    /* Card */
    .card {
        background: var(--white);
        width: 100%;
        max-width: 480px;
        border-radius: 24px;
        box-shadow:
            0 4px 6px rgba(27,67,50,0.04),
            0 20px 40px rgba(27,67,50,0.12),
            0 1px 0 rgba(255,255,255,0.8) inset;
        overflow: hidden;
        position: relative;
        animation: slideUp 0.5s cubic-bezier(0.16,1,0.3,1) both;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Card header strip */
    .card-header {
        background: linear-gradient(135deg, var(--forest) 0%, var(--emerald) 60%, var(--mint) 100%);
        padding: 28px 28px 24px;
        position: relative;
        overflow: hidden;
    }
    .card-header::before {
        content: '🎬';
        position: absolute;
        right: 24px; top: 50%;
        transform: translateY(-50%);
        font-size: 3.2rem;
        opacity: 0.18;
    }
    .card-header-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }

    /* Back button */
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.15);
        color: rgba(255,255,255,0.9);
        border: 1px solid rgba(255,255,255,0.25);
        padding: 7px 14px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        transition: all 0.2s;
        text-decoration: none;
    }
    .back-btn:hover {
        background: rgba(255,255,255,0.25);
        border-color: rgba(255,255,255,0.45);
        transform: translateX(-2px);
    }

    /* Language selector */
    .lang-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .lang-label {
        font-size: 12px;
        color: rgba(255,255,255,0.7);
        font-weight: 500;
    }
    select.lang {
        padding: 6px 28px 6px 10px;
        border-radius: 50px;
        border: 1px solid rgba(255,255,255,0.3);
        background: rgba(255,255,255,0.15);
        color: white;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M6 8L1 3h10z' fill='rgba(255,255,255,0.8)'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        transition: all 0.2s;
        width: auto;
        margin: 0;
    }
    select.lang:focus { outline: none; }

    /* Heading inside header */
    .card-header h2 {
        font-family: 'Baloo 2', sans-serif;
        font-size: 1.55rem;
        font-weight: 800;
        color: white;
        line-height: 1.2;
        margin: 0;
    }
    .card-header p {
        font-size: 13px;
        color: rgba(255,255,255,0.72);
        margin-top: 4px;
        font-weight: 400;
    }

    /* Form body */
    .card-body {
        padding: 28px;
    }

    /* Field groups */
    .field {
        margin-bottom: 16px;
        position: relative;
    }
    .field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 6px;
    }
    .field-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 16px;
        pointer-events: none;
        margin-top: 11px;
    }
    .field input,
    .field select {
        width: 100%;
        padding: 13px 14px 13px 42px;
        border: 2px solid var(--border);
        border-radius: 12px;
        font-size: 14.5px;
        font-family: 'DM Sans', sans-serif;
        color: var(--ink);
        background: var(--cream);
        transition: all 0.2s;
        margin: 0;
        appearance: none;
    }
    .field select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath d='M6 8L1 3h10z' fill='%236B8070'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-color: var(--cream);
        cursor: pointer;
    }
    .field input:focus,
    .field select:focus {
        outline: none;
        border-color: var(--mint);
        background: var(--white);
        box-shadow: 0 0 0 4px rgba(82,183,136,0.12);
    }
    .field input::placeholder { color: #b0c4ba; }

    /* File upload zone */
    .file-zone {
        border: 2px dashed var(--border);
        border-radius: 12px;
        padding: 22px;
        text-align: center;
        background: var(--cream);
        cursor: pointer;
        transition: all 0.25s;
        position: relative;
        overflow: hidden;
    }
    .file-zone:hover {
        border-color: var(--mint);
        background: rgba(82,183,136,0.04);
    }
    .file-zone.has-file {
        border-color: var(--mint);
        background: rgba(82,183,136,0.06);
    }
    .file-zone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        border: none;
        background: transparent;
        box-shadow: none;
    }
    .file-zone input[type="file"]:focus { box-shadow: none; }
    .file-icon { font-size: 2rem; margin-bottom: 8px; }
    .file-text { font-size: 13px; color: var(--muted); font-weight: 500; }
    .file-text span { color: var(--emerald); font-weight: 700; }
    .file-name {
        font-size: 12px;
        color: var(--emerald);
        margin-top: 6px;
        font-weight: 600;
        display: none;
    }

    /* Submit button */
    .submit-btn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, var(--emerald), var(--forest));
        color: white;
        border: none;
        border-radius: 14px;
        font-size: 15px;
        font-weight: 700;
        font-family: 'Baloo 2', sans-serif;
        cursor: pointer;
        letter-spacing: 0.02em;
        margin-top: 8px;
        position: relative;
        overflow: hidden;
        transition: all 0.25s;
        box-shadow: 0 4px 14px rgba(27,67,50,0.3);
    }
    .submit-btn::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
        transition: left 0.5s;
    }
    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(27,67,50,0.38);
    }
    .submit-btn:hover::before { left: 100%; }
    .submit-btn:active { transform: translateY(0); }

    /* Message toast */
    .msg-box {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 18px;
        border-radius: 12px;
        margin-top: 16px;
        font-size: 14px;
        font-weight: 600;
        animation: fadeIn 0.4s ease both;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .msg-box.success {
        background: #EDFBF2;
        color: #1B6B3A;
        border: 1.5px solid #A7E8C0;
    }
    .msg-box.error {
        background: #FEF0EE;
        color: var(--error);
        border: 1.5px solid #F5C0BB;
    }
    .msg-icon { font-size: 1.3rem; flex-shrink: 0; }

    /* Divider */
    .divider {
        height: 1px;
        background: linear-gradient(to right, transparent, var(--border), transparent);
        margin: 4px 0 20px;
    }

    /* Rows for 2 fields side by side */
    .field-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    @media (max-width: 480px) {
        .field-row { grid-template-columns: 1fr; }
        .card-header h2 { font-size: 1.3rem; }
    }
</style>
</head>
<body>

<div class="card">

    <!-- ── Header ── -->
    <div class="card-header">
        <div class="card-header-top">
            <a href="skills.php" class="back-btn">← <span id="backLabel">Back</span></a>
            <div class="lang-wrap">
                <span class="lang-label">🌐</span>
                <select class="lang" onchange="changeLanguage(this.value)">
                    <option value="en" selected>English</option>
                    <option value="te">తెలుగు</option>
                </select>
            </div>
        </div>
        <h2 id="heading"></h2>
        <p id="subheading"></p>
    </div>

    <!-- ── Form Body ── -->
    <div class="card-body">

        <form method="POST" enctype="multipart/form-data" id="uploadForm">

            <!-- Name + Phone -->
            <div class="field-row">
                <div class="field">
                    <label id="labelName"></label>
                    <span class="field-icon">👤</span>
                    <input name="name" id="name" required>
                </div>
                <div class="field">
                    <label id="labelPhone"></label>
                    <span class="field-icon">📞</span>
                    <input name="phone" id="phone" required>
                </div>
            </div>

            <!-- Email -->
            <div class="field">
                <label id="labelEmail"></label>
                <span class="field-icon">📧</span>
                <input name="email" type="email" id="email" required>
            </div>

            <!-- Skill -->
            <div class="field">
                <label id="labelSkill"></label>
                <span class="field-icon">🛠️</span>
                <select name="skill" id="skill" required></select>
            </div>

            <div class="divider"></div>

            <!-- Video Upload Zone -->
            <div class="field">
                <label id="labelVideo"></label>
                <div class="file-zone" id="fileZone">
                    <div class="file-icon">🎥</div>
                    <div class="file-text" id="fileText"><span id="browseLabel">Browse</span> or drag your video here</div>
                    <div class="file-name" id="fileName"></div>
                    <input type="file" name="video" accept="video/*" required
                           onchange="showFileName(this)">
                </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="submit-btn" id="btn"></button>

        </form>

        <!-- Message -->
        <?php if($msg != ""): ?>
        <div class="msg-box <?php echo $msg; ?>" id="msgBox">
            <span class="msg-icon"><?php echo $msg === 'success' ? '✅' : '❌'; ?></span>
            <span id="msgText"></span>
        </div>
        <?php endif; ?>

    </div><!-- /.card-body -->
</div><!-- /.card -->

<script>
const content = {
    te: {
        backLabel:   "వెనుకకు",
        heading:     "నైపుణ్య వీడియో అప్‌లోడ్ చేయండి",
        subheading:  "మీ నైపుణ్యాన్ని వీడియో ద్వారా చూపించండి",
        labelName:   "పేరు",
        labelPhone:  "ఫోన్ నంబర్",
        labelEmail:  "ఇమెయిల్",
        labelSkill:  "నైపుణ్యం",
        labelVideo:  "వీడియో అప్‌లోడ్",
        name:        "మీ పేరు",
        email:       "ఇమెయిల్ చిరునామా",
        phone:       "ఫోన్ నంబర్",
        btn:         "వీడియో అప్‌లోడ్ చేయండి 🚀",
        browseLabel: "బ్రౌజ్ చేయండి",
        fileText:    " లేదా వీడియోను ఇక్కడ లాగండి",
        success:     "వీడియో విజయవంతంగా అప్‌లోడ్ అయింది!",
        error:       "అప్‌లోడ్ విఫలమైంది. మళ్ళీ ప్రయత్నించండి.",
        skills:      ["నైపుణ్యాన్ని ఎంచుకోండి","కుట్టు పని","వ్యవసాయం","ఎలక్ట్రిషియన్","కంప్యూటర్"]
    },
    en: {
        backLabel:   "Back",
        heading:     "Upload Your Skill Video",
        subheading:  "Showcase your talent to the world",
        labelName:   "Full Name",
        labelPhone:  "Phone Number",
        labelEmail:  "Email Address",
        labelSkill:  "Select Skill",
        labelVideo:  "Upload Video",
        name:        "Enter your full name",
        email:       "Enter your email",
        phone:       "Enter phone number",
        btn:         "Upload Video 🚀",
        browseLabel: "Browse",
        fileText:    " or drag your video here",
        success:     "Video uploaded successfully!",
        error:       "Upload failed. Please try again.",
        skills:      ["Select Skill","Tailoring","Farming","Electrician","Computer"]
    }
};

function changeLanguage(lang) {
    const c = content[lang];

    document.getElementById("backLabel").innerText   = c.backLabel;
    document.getElementById("heading").innerText     = c.heading;
    document.getElementById("subheading").innerText  = c.subheading;
    document.getElementById("labelName").innerText   = c.labelName;
    document.getElementById("labelPhone").innerText  = c.labelPhone;
    document.getElementById("labelEmail").innerText  = c.labelEmail;
    document.getElementById("labelSkill").innerText  = c.labelSkill;
    document.getElementById("labelVideo").innerText  = c.labelVideo;

    document.getElementById("name").placeholder  = c.name;
    document.getElementById("email").placeholder = c.email;
    document.getElementById("phone").placeholder = c.phone;

    document.getElementById("btn").innerText = c.btn;

    // ✅ Fix file text update (No duplicate IDs)
    document.getElementById("browseLabel").innerText = c.browseLabel;
    document.getElementById("fileText").childNodes[2].textContent = c.fileText;

    // ✅ Rebuild skill dropdown
    const skillSelect = document.getElementById("skill");
    skillSelect.innerHTML = "";

    c.skills.forEach((s, i) => {
        const opt = document.createElement("option");
        opt.value = i === 0 ? "" : s;
        opt.text = s;
        skillSelect.appendChild(opt);
    });

    // ✅ Update message if exists
    const msgBox = document.getElementById("msgBox");
    const msgText = document.getElementById("msgText");

    if (msgBox && msgText) {
        msgText.innerText = c[lang === "en" ? "success" : "success"] || "";
    }
}

function showFileName(input) {
    const zone = document.getElementById("fileZone");
    const nameEl = document.getElementById("fileName");
    if (input.files && input.files[0]) {
        nameEl.innerText = "📎 " + input.files[0].name;
        nameEl.style.display = "block";
        zone.classList.add("has-file");
    }
}

// Drag-and-drop highlight
const zone = document.getElementById("fileZone");
zone.addEventListener("dragover",  e => { e.preventDefault(); zone.style.borderColor = "#52B788"; });
zone.addEventListener("dragleave", () => { zone.style.borderColor = ""; });
zone.addEventListener("drop",      () => { zone.style.borderColor = ""; });

// Init language
changeLanguage("en");
</script>

</body>
</html>