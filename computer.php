<?php
/**
 * ============================================================================
 * DeshSkill Hub - Basic Computer Skills Module
 * Complete Single-File Application with English/Telugu Support
 * Database: deshskill
 * ============================================================================
 */

// ============================================================================
// CONFIGURATION
// ============================================================================
// Hide warnings from end users (keep error logging for debugging)
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
@ini_set('display_errors', 0);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'deshskill');

session_start();

// Set default language
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'english';
}

// Handle language switch
if (isset($_GET['lang']) && in_array($_GET['lang'], ['english', 'telugu'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

// Safety: ensure $lang is always valid
$lang = $_SESSION['lang'] ?? 'english';
if (!in_array($lang, ['english', 'telugu'])) {
    $lang = 'english';
    $_SESSION['lang'] = 'english';
}

// ============================================================================
// LANGUAGE TRANSLATIONS
// ============================================================================
$translations = [
    'english' => [
        'site_title' => 'DeshSkill Hub',
        'subtitle' => 'Basic Computer Skills',
        'back_button' => 'Back',
        'hero_title' => 'Learn Computers, Move Forward!',
        'hero_subtitle' => '14 step-by-step lessons — detailed explanations and practice. Learn at your own pace!',
        'start_button' => 'Start Now',
        'lessons' => 'Lessons',
        'hours' => 'Hours',
        'free' => 'Free',
        'completely_free' => 'Completely Free',
        'what_learn' => 'What You Will Learn in This Module',
        'computer_basics' => 'Computer Basics',
        'computer_basics_desc' => 'Parts, switch on/off, desktop',
        'typing_skills' => 'Typing Skills',
        'typing_skills_desc' => 'Keyboard shortcuts, English typing',
        'ms_office' => 'MS Office',
        'ms_office_desc' => 'Word, Excel basics',
        'internet_email' => 'Internet & Email',
        'internet_email_desc' => 'Browsing, Gmail',
        'digital_payments' => 'Digital Payments',
        'digital_payments_desc' => 'UPI, PhonePe safety',
        'online_forms' => 'Online Forms',
        'online_forms_desc' => 'Government portals',
        'computer_safety' => 'Computer Safety',
        'computer_safety_desc' => 'Passwords, viruses',
        'certificate' => 'Certificate',
        'certificate_desc' => 'Completion certificate',
        'all_lessons' => 'All Lessons',
        'your_progress' => 'Your Progress',
        'complete' => 'complete',
        'lesson' => 'Lesson',
        'min' => 'min',
        'start' => 'Start',
        'review' => 'Review',
        'back_to_lessons' => 'Back to Lessons',
        'text_lesson' => 'Text Lesson',
        'typing_practice' => 'Typing Practice',
        'quiz' => 'Quiz',
        'description' => 'Description',
        'key_points' => 'Key Points',
        'mark_complete' => 'Mark as Complete',
        'completed' => 'Completed!',
        'typing_tutor' => 'Typing Practice',
        'typing_desc' => 'Type the text below. WPM and accuracy will be tracked.',
        'wpm' => 'WPM',
        'accuracy' => 'Accuracy',
        'correct' => 'Correct',
        'time' => 'Time',
        'reset' => 'Reset',
        'type_here' => 'Start typing here...',
        'question' => 'Question',
        'score' => 'Score',
        'next' => 'Next',
        'time_up' => 'Time up! WPM:',
        'quiz_passed' => 'Excellent! You Passed!',
        'quiz_failed' => 'Keep Practicing!',
        'dashboard' => 'My Dashboard',
        'lessons_complete' => 'Lessons Complete',
        'progress' => 'Progress',
        'best_wpm' => 'Best WPM',
        'certificates' => 'Certificates',
        'course_progress' => 'Course Progress',
        'remaining' => 'lessons remaining',
        'my_certificates' => 'My Certificates',
        'view' => 'View',
        'certificate_of_completion' => 'Certificate of Completion',
        'this_certifies' => 'This certifies that',
        'has_completed' => 'has successfully completed',
        'certificate_no' => 'Certificate No',
        'date' => 'Date',
        'print_certificate' => 'Print Certificate',
        'admin_panel' => 'Admin Panel',
        'students' => 'Students',
        'add_lesson' => 'Add New Lesson',
        'title' => 'Title',
        'type' => 'Type',
        'typing' => 'Typing',
        'text' => 'Text',
        'duration' => 'Duration',
        'order' => 'Order',
        'add' => 'Add Lesson',
        'status' => 'Status',
        'active' => 'Active',
        'hidden' => 'Hidden',
        'lesson_completed' => 'Lesson completed!',
        'read_carefully' => 'Read the lesson carefully, then mark it as complete.',
        'steps' => 'Steps to Follow',
        'remember' => 'Remember',
    ],
    'telugu' => [
        'site_title' => 'దేశస్కిల్ హబ్',
        'subtitle' => 'బేసిక్ కంప్యూటర్ నైపుణ్యాలు',
        'back_button' => 'వెనుకకు',
        'hero_title' => 'కంప్యూటర్ నేర్చుకోండి, ముందుకు సాగండి!',
        'hero_subtitle' => '14 స్టెప్-బై-స్టెప్ పాఠాలు — వివరణాత్మక వివరణలు మరియు ప్రాక్టీస్. మీ స్వంత వేగంలో నేర్చుకోండి!',
        'start_button' => 'ఇప్పుడే ప్రారంభించండి',
        'lessons' => 'పాఠాలు',
        'hours' => 'గంటలు',
        'free' => 'ఉచితం',
        'completely_free' => 'పూర్తిగా ఉచితం',
        'what_learn' => 'ఈ మాడ్యూల్‌లో మీరు ఏమి నేర్చుకుంటారు',
        'computer_basics' => 'కంప్యూటర్ బేసిక్స్',
        'computer_basics_desc' => 'భాగాలు, ఆన్/ఆఫ్, డెస్క్‌టాప్',
        'typing_skills' => 'టైపింగ్ నైపుణ్యాలు',
        'typing_skills_desc' => 'కీబోర్డ్ షార్ట్‌కట్లు, ఇంగ్లీష్ టైపింగ్',
        'ms_office' => 'MS ఆఫీస్',
        'ms_office_desc' => 'వర్డ్, ఎక్సెల్ బేసిక్స్',
        'internet_email' => 'ఇంటర్నెట్ & ఇమెయిల్',
        'internet_email_desc' => 'బ్రౌజింగ్, Gmail',
        'digital_payments' => 'డిజిటల్ చెల్లింపులు',
        'digital_payments_desc' => 'UPI, PhonePe సురక్షితత',
        'online_forms' => 'ఆన్‌లైన్ ఫారమ్‌లు',
        'online_forms_desc' => 'ప్రభుత్వ పోర్టల్స్',
        'computer_safety' => 'కంప్యూటర్ సేఫ్టీ',
        'computer_safety_desc' => 'పాస్‌వర్డ్లు, వైరస్‌లు',
        'certificate' => 'సర్టిఫికేట్',
        'certificate_desc' => 'పూర్తి చేసిన సర్టిఫికేట్',
        'all_lessons' => 'అన్ని పాఠాలు',
        'your_progress' => 'మీ పురోగతి',
        'complete' => 'పూర్తయింది',
        'lesson' => 'పాఠం',
        'min' => 'నిమి',
        'start' => 'ప్రారంభించండి',
        'review' => 'సమీక్షించండి',
        'back_to_lessons' => 'పాఠాలకు తిరిగి వెళ్ళండి',
        'text_lesson' => 'టెక్స్ట్ పాఠం',
        'typing_practice' => 'టైపింగ్ ప్రాక్టీస్',
        'quiz' => 'క్విజ్',
        'description' => 'వివరణ',
        'key_points' => 'ముఖ్యమైన అంశాలు',
        'mark_complete' => 'పూర్తయినట్లు గుర్తించండి',
        'completed' => 'పూర్తయింది!',
        'typing_tutor' => 'టైపింగ్ ప్రాక్టీస్',
        'typing_desc' => 'క్రింది టెక్స్ట్‌ను టైప్ చేయండి. WPM మరియు ఖచ్చితత్వం ట్రాక్ చేయబడతాయి.',
        'wpm' => 'WPM',
        'accuracy' => 'ఖచ్చితత్వం',
        'correct' => 'సరైనది',
        'time' => 'సమయం',
        'reset' => 'రీసెట్',
        'type_here' => 'ఇక్కడ టైప్ చేయడం ప్రారంభించండి...',
        'question' => 'ప్రశ్న',
        'score' => 'స్కోర్',
        'next' => 'తదుపరి',
        'time_up' => 'సమయం ముగిసింది! WPM:',
        'quiz_passed' => 'అద్భుతం! మీరు ఉత్తీర్ణులయ్యారు!',
        'quiz_failed' => 'మరింత ప్రాక్టీస్ చేయండి!',
        'dashboard' => 'నా డాష్‌బోర్డ్',
        'lessons_complete' => 'పాఠాలు పూర్తయ్యాయి',
        'progress' => 'పురోగతి',
        'best_wpm' => 'బెస్ట్ WPM',
        'certificates' => 'సర్టిఫికేట్లు',
        'course_progress' => 'కోర్సు పురోగతి',
        'remaining' => 'పాఠాలు మిగిలి ఉన్నాయి',
        'my_certificates' => 'నా సర్టిఫికేట్లు',
        'view' => 'చూడండి',
        'certificate_of_completion' => 'పూర్తి చేసిన సర్టిఫికేట్',
        'this_certifies' => 'ఇది ధృవీకరిస్తుంది',
        'has_completed' => 'విజయవంతంగా పూర్తి చేశారు',
        'certificate_no' => 'సర్టిఫికేట్ నం',
        'date' => 'తేదీ',
        'print_certificate' => 'సర్టిఫికేట్ ప్రింట్ చేయండి',
        'admin_panel' => 'అడ్మిన్ ప్యానెల్',
        'students' => 'విద్యార్థులు',
        'add_lesson' => 'కొత్త పాఠాన్ని జోడించండి',
        'title' => 'శీర్షిక',
        'type' => 'రకం',
        'typing' => 'టైపింగ్',
        'text' => 'టెక్స్ట్',
        'duration' => 'వ్యవధి',
        'order' => 'క్రమం',
        'add' => 'పాఠాన్ని జోడించండి',
        'status' => 'స్థితి',
        'active' => 'యాక్టివ్',
        'hidden' => 'దాచబడింది',
        'lesson_completed' => 'పాఠం పూర్తయింది!',
        'read_carefully' => 'పాఠాన్ని జాగ్రత్తగా చదవండి, తర్వాత పూర్తయినట్లు గుర్తించండి.',
        'steps' => 'అనుసరించవలసిన దశలు',
        'remember' => 'గుర్తుంచుకోండి',
    ]
];

// Safety: fallback to english if $lang key missing
$t = $translations[$lang] ?? $translations['english'];

// ============================================================================
// LESSON CONTENT — Rich text explanations for each lesson (no video/audio)
// ============================================================================
$lessonContent = [
    'english' => [
        // Keyed by lesson_order (1-14). Add more as needed.
        1 => [
            'icon' => '🖥️',
            'intro' => 'A computer is an electronic device that processes information. It takes input from you, processes it, and gives output. Understanding its parts is the first step to using it well.',
            'points' => [
                '🖥️ <strong>Monitor</strong> – The screen that displays everything you do. It is the output device you look at.',
                '⌨️ <strong>Keyboard</strong> – Used to type letters, numbers, and commands. It is the main input device.',
                '🖱️ <strong>Mouse</strong> – Helps you point, click, and select items on the screen.',
                '🗄️ <strong>CPU (System Unit)</strong> – The box that contains the brain of the computer (processor), memory (RAM), and storage (hard disk).',
                '🔌 <strong>Power Cable</strong> – Connects the computer to electricity.',
                '🖨️ <strong>Printer</strong> – An optional device that prints documents on paper.',
            ],
            'steps' => [
                'Step 1: Connect the monitor cable to the back of the CPU.',
                'Step 2: Plug in the keyboard and mouse (USB ports).',
                'Step 3: Connect the power cable to the CPU and switch on the power strip.',
                'Step 4: Press the Power button on the CPU to start the computer.',
                'Step 5: Wait for Windows to load. You will see the Desktop.',
            ],
            'remember' => 'Always shut down the computer properly using Start → Shut Down. Never switch off directly from the power button unless the computer is frozen.',
        ],
        2 => [
            'icon' => '💡',
            'intro' => 'Turning on and off the computer correctly protects your data and hardware. This lesson teaches you the right way to start, restart, and shut down.',
            'points' => [
                '🔴 <strong>Power Button</strong> – Press once to turn ON. Hold for 5 seconds only in an emergency to force shut down.',
                '🟢 <strong>Startup</strong> – The computer loads the operating system (Windows) automatically. Wait patiently.',
                '🔄 <strong>Restart</strong> – Use Start → Restart when the computer is slow or after installing software.',
                '⭕ <strong>Shut Down</strong> – Use Start → Shut Down to turn off safely. This saves all your settings.',
                '😴 <strong>Sleep Mode</strong> – Saves power when you take a short break. Press any key to wake up.',
            ],
            'steps' => [
                'Step 1: To turn ON – Press the Power button once.',
                'Step 2: To Shut Down – Click the Start button (Windows logo) at the bottom left.',
                'Step 3: Click the Power icon in the Start menu.',
                'Step 4: Select "Shut Down" from the options.',
                'Step 5: Wait until the screen goes completely black before leaving.',
            ],
            'remember' => 'Never turn off the power strip while the computer is running. Always use the Shut Down option to avoid losing unsaved work.',
        ],
        3 => [
            'icon' => '🗂️',
            'intro' => 'The Desktop is your main workspace in Windows. Everything you need — files, programs, and settings — can be accessed from here.',
            'points' => [
                '🖥️ <strong>Desktop</strong> – The main screen after Windows loads. You can place shortcuts here.',
                '📁 <strong>Icons</strong> – Small pictures representing programs or files. Double-click to open them.',
                '📌 <strong>Taskbar</strong> – The bar at the bottom. Shows open programs and the Start button.',
                '🔍 <strong>Start Menu</strong> – Click the Windows logo to find all installed programs.',
                '🗑️ <strong>Recycle Bin</strong> – Deleted files are kept here temporarily. You can restore or permanently delete them.',
                '📋 <strong>Right-click Menu</strong> – Right-click anywhere on the desktop for options like "New Folder" or "Display Settings".',
            ],
            'steps' => [
                'Step 1: Double-click any icon on the Desktop to open it.',
                'Step 2: Right-click an empty area on the Desktop to see options.',
                'Step 3: Click the Start button to see all your programs.',
                'Step 4: Use the Taskbar at the bottom to switch between open windows.',
                'Step 5: To create a new folder on Desktop — Right-click → New → Folder.',
            ],
            'remember' => 'Keep your Desktop clean. Too many icons slow down the computer and make it hard to find things. Use folders to organise your files.',
        ],
        4 => [
            'icon' => '⌨️',
            'intro' => 'The keyboard is your main tool for entering information. Learning all the important keys and shortcuts will make your work much faster.',
            'points' => [
                '🔤 <strong>Letter Keys (A–Z)</strong> – Type alphabets. Hold Shift to type Capital letters.',
                '🔢 <strong>Number Keys (0–9)</strong> – At the top row. Also available on the Number Pad (right side).',
                '⬆️ <strong>Shift Key</strong> – Hold Shift + letter = Capital letter. Shift + number = symbol (e.g., Shift+2 = @).',
                '⌫ <strong>Backspace</strong> – Deletes one character to the left of the cursor.',
                '⏎ <strong>Enter</strong> – Confirms an action or goes to a new line.',
                '🔲 <strong>Space Bar</strong> – The long key at the bottom. Adds a space between words.',
                '🔁 <strong>Tab Key</strong> – Moves the cursor to the next column in tables or forms.',
                '⎋ <strong>Escape (Esc)</strong> – Cancels the current action or closes a dialog box.',
                '🔒 <strong>Caps Lock</strong> – When ON, all letters are typed as CAPITALS.',
            ],
            'steps' => [
                'Step 1: Place your left hand fingers on A, S, D, F keys.',
                'Step 2: Place your right hand fingers on J, K, L, ; keys.',
                'Step 3: Use your thumbs for the Space Bar.',
                'Step 4: Practice typing without looking at the keyboard.',
                'Step 5: Use Ctrl+C to Copy, Ctrl+V to Paste, Ctrl+Z to Undo.',
            ],
            'remember' => 'Common shortcuts: Ctrl+C = Copy | Ctrl+X = Cut | Ctrl+V = Paste | Ctrl+Z = Undo | Ctrl+S = Save | Ctrl+A = Select All | Alt+F4 = Close window.',
        ],
        5 => [
            'icon' => '📝',
            'intro' => 'Microsoft Word is used to create letters, applications, resumes, and documents. It is the most widely used program in offices and government work.',
            'points' => [
                '📄 <strong>New Document</strong> – Open Word → Click "Blank Document" to start a new file.',
                '💾 <strong>Save File</strong> – Press Ctrl+S. Choose a location and give the file a name.',
                '🖨️ <strong>Print</strong> – Press Ctrl+P to open Print settings. Select printer and click Print.',
                '✂️ <strong>Cut, Copy, Paste</strong> – Select text → Right-click → Cut/Copy. Then Paste where needed.',
                '🔠 <strong>Font & Size</strong> – Use the toolbar to change the text style (Arial, Times New Roman) and size (12, 14, 16...).',
                '⬛ <strong>Bold / Italic / Underline</strong> – Ctrl+B for Bold, Ctrl+I for Italic, Ctrl+U for Underline.',
                '📑 <strong>Page Layout</strong> – Use Layout tab to change margins, paper size (A4), and orientation.',
                '🔢 <strong>Bullet & Numbered Lists</strong> – Use the Home tab to add bullet points or numbered lists.',
            ],
            'steps' => [
                'Step 1: Open Microsoft Word from Start Menu or Desktop shortcut.',
                'Step 2: Click "Blank Document" to create a new file.',
                'Step 3: Start typing your content.',
                'Step 4: Select text and use the toolbar to format (Bold, Font size, Color).',
                'Step 5: Press Ctrl+S to save. Choose Desktop or Documents folder. Give a name and click Save.',
            ],
            'remember' => 'Save your work every 5 minutes using Ctrl+S. If the computer shuts down suddenly, unsaved work will be lost. Always use .docx format for Word files.',
        ],
        6 => [
            'icon' => '📊',
            'intro' => 'Microsoft Excel is used to store and calculate data using rows and columns. It is very useful for maintaining accounts, attendance, and salary records.',
            'points' => [
                '📋 <strong>Workbook & Sheets</strong> – An Excel file is called a Workbook. It has Sheets (tabs at the bottom).',
                '🔲 <strong>Cells</strong> – The small boxes in Excel. Each cell has an address like A1, B2, C3.',
                '🔢 <strong>Enter Data</strong> – Click a cell and type text or numbers. Press Enter to move down.',
                '➕ <strong>Basic Formula</strong> – Start with = sign. Example: =A1+B1 adds two cells. =SUM(A1:A10) adds a range.',
                '📉 <strong>AutoSum</strong> – Select cells and click Σ (AutoSum) button to add them instantly.',
                '🎨 <strong>Format Cells</strong> – Right-click → Format Cells to change number format, borders, and colour.',
                '📊 <strong>Charts</strong> – Select data → Insert → Chart to create bar graphs and pie charts.',
            ],
            'steps' => [
                'Step 1: Open Excel → Click Blank Workbook.',
                'Step 2: Click cell A1 and type a heading (e.g., "Name").',
                'Step 3: Enter your data row by row.',
                'Step 4: To add numbers: click an empty cell, type =SUM( then select the numbers, close with ) and press Enter.',
                'Step 5: Save with Ctrl+S in .xlsx format.',
            ],
            'remember' => 'Always start formulas with = sign. Excel formulas are case-insensitive. Use SUM, AVERAGE, COUNT, MAX, MIN as common functions.',
        ],
        7 => [
            'icon' => '🌐',
            'intro' => 'The internet connects millions of computers worldwide. A web browser like Chrome or Edge is used to visit websites, search for information, and access online services.',
            'points' => [
                '🌍 <strong>Browser</strong> – Programs like Google Chrome, Mozilla Firefox, or Microsoft Edge are used to browse the internet.',
                '🔗 <strong>URL / Address Bar</strong> – Type a website address here. Example: www.google.com',
                '🔍 <strong>Search Engine</strong> – Google is the most popular. Type any question to find answers.',
                '⬅️ <strong>Navigation Buttons</strong> – Back (←), Forward (→), and Refresh (↻) are at the top left.',
                '📑 <strong>Tabs</strong> – Open multiple websites in the same browser window using tabs.',
                '⭐ <strong>Bookmarks</strong> – Save favourite websites by pressing Ctrl+D.',
                '⬇️ <strong>Downloads</strong> – Files downloaded from the internet go to the Downloads folder.',
                '🔒 <strong>Secure Websites</strong> – Always look for https:// and a 🔒 padlock icon before entering personal information.',
            ],
            'steps' => [
                'Step 1: Open Google Chrome from the Desktop or Taskbar.',
                'Step 2: Click the Address Bar at the top and type www.google.com → Press Enter.',
                'Step 3: In the Google search box, type what you want to find and press Enter.',
                'Step 4: Click on any result link to open the website.',
                'Step 5: Press Ctrl+T to open a new tab. Press Ctrl+W to close a tab.',
            ],
            'remember' => 'Never click on pop-up ads or suspicious links. Do not download files from unknown websites. Always log out of accounts when using a shared computer.',
        ],
        8 => [
            'icon' => '📧',
            'intro' => 'Gmail is Google\'s free email service. You can send and receive messages, share files, and manage your professional communication all in one place.',
            'points' => [
                '📬 <strong>Inbox</strong> – Where all received emails appear. Unread emails are shown in bold.',
                '✉️ <strong>Compose</strong> – Click the "Compose" button to write a new email.',
                '📎 <strong>Attachments</strong> – Click the paperclip icon to attach files (documents, images).',
                '↩️ <strong>Reply</strong> – Click Reply to respond to an email. Reply All sends to everyone in the thread.',
                '📤 <strong>Sent</strong> – All emails you have sent are stored here.',
                '🗑️ <strong>Trash</strong> – Deleted emails go here. They are permanently deleted after 30 days.',
                '⭐ <strong>Starred</strong> – Mark important emails with a star (⭐) for easy finding later.',
                '🔍 <strong>Search</strong> – Use the search bar at the top to find any email quickly.',
            ],
            'steps' => [
                'Step 1: Open Chrome and go to gmail.com.',
                'Step 2: Log in with your Google account (email and password).',
                'Step 3: To send an email – Click Compose → Enter recipient email in "To" field.',
                'Step 4: Type a Subject and write your message in the body.',
                'Step 5: Click the Send button (blue arrow). The email will appear in Sent folder.',
            ],
            'remember' => 'Your Gmail password should be at least 8 characters with letters, numbers, and symbols. Never share your password with anyone. Enable 2-Step Verification for extra security.',
        ],
        9 => [
            'icon' => '💳',
            'intro' => 'UPI (Unified Payments Interface) allows you to transfer money instantly using your mobile phone. Apps like PhonePe, Google Pay, and Paytm make digital payments simple and safe.',
            'points' => [
                '📱 <strong>UPI ID</strong> – A unique address like yourname@upi linked to your bank account.',
                '🔢 <strong>UPI PIN</strong> – A 4 or 6 digit secret number to authorize every payment. Never share it.',
                '🔍 <strong>QR Code</strong> – Scan the shopkeeper\'s QR code to pay instantly without typing any number.',
                '💸 <strong>Send Money</strong> – Enter UPI ID or mobile number of the receiver and the amount.',
                '📩 <strong>Request Money</strong> – Send a payment request to someone who owes you money.',
                '📜 <strong>Transaction History</strong> – Check all past payments in the app\'s history section.',
                '⚠️ <strong>Safety Rules</strong> – Never enter your UPI PIN when someone asks you to "receive money". You only need PIN to SEND money.',
            ],
            'steps' => [
                'Step 1: Download PhonePe or Google Pay from the Play Store.',
                'Step 2: Register with your mobile number linked to your bank account.',
                'Step 3: Add your bank account and set a UPI PIN.',
                'Step 4: To pay – Scan QR code or enter UPI ID → Enter amount → Enter UPI PIN → Confirm.',
                'Step 5: Check the transaction receipt for confirmation.',
            ],
            'remember' => 'If someone calls and asks for your UPI PIN or OTP, it is a FRAUD. Hang up immediately. Banks and payment apps never ask for your PIN.',
        ],
        10 => [
            'icon' => '📋',
            'intro' => 'Many government services are now available online. You can apply for ration cards, income certificates, caste certificates, and more without visiting the office.',
            'points' => [
                '🖥️ <strong>MeeSeva / e-Seva</strong> – Telangana\'s online service portal for certificates and applications.',
                '📝 <strong>Required Documents</strong> – Keep your Aadhaar, ration card, and mobile number ready before starting.',
                '🔐 <strong>Login / Registration</strong> – Create an account on the portal using your mobile number and OTP.',
                '📤 <strong>Upload Documents</strong> – Scan or photograph your documents and upload in JPG or PDF format.',
                '🧾 <strong>Application Number</strong> – Note down the application number after submitting. Use it to track status.',
                '📲 <strong>SMS Updates</strong> – You will receive SMS updates when your application is approved or rejected.',
                '💳 <strong>Payment</strong> – Some services require a small fee. Pay online using UPI or debit card.',
            ],
            'steps' => [
                'Step 1: Open the browser and go to meeseva.telangana.gov.in.',
                'Step 2: Click "Citizen Login" and register if you are a new user.',
                'Step 3: Select the service you need (e.g., Income Certificate).',
                'Step 4: Fill in all required details accurately.',
                'Step 5: Upload documents, pay fee (if any), and submit. Note the application number.',
            ],
            'remember' => 'Always double-check your name spelling and dates before submitting. Mistakes in applications can cause rejection or delays.',
        ],
        11 => [
            'icon' => '🛡️',
            'intro' => 'Keeping your computer and personal information safe is very important. Knowing about passwords, viruses, and online threats protects you from fraud and data loss.',
            'points' => [
                '🔑 <strong>Strong Password</strong> – Use at least 8 characters with UPPERCASE, lowercase, numbers (123), and symbols (@#$). Example: Ram@2024!',
                '🦠 <strong>Computer Virus</strong> – Harmful software that damages your files. Install a trusted antivirus like Quick Heal or Avast.',
                '🚫 <strong>Phishing</strong> – Fake emails or websites that try to steal your password or bank details. Never click suspicious links.',
                '🔒 <strong>Screen Lock</strong> – Set a password on Windows (Settings → Accounts → Sign-in options).',
                '📶 <strong>Public WiFi</strong> – Avoid using public WiFi for banking or entering personal details. Data can be stolen.',
                '🔄 <strong>Updates</strong> – Keep Windows and your antivirus updated. Updates fix security holes.',
                '💾 <strong>Backup</strong> – Copy important files to a pen drive or external hard disk regularly.',
            ],
            'steps' => [
                'Step 1: Create a strong password for Windows login. Go to Settings → Accounts → Sign-in options.',
                'Step 2: Install a free antivirus (Avast or Windows Defender is built-in).',
                'Step 3: Do not open email attachments from unknown senders.',
                'Step 4: Check websites start with https:// before entering any personal information.',
                'Step 5: Back up important files to a pen drive once a week.',
            ],
            'remember' => 'One password for all accounts is very dangerous. Use different passwords for Gmail, Facebook, and banking. Use a notebook to write them down safely.',
        ],
        12 => [
            'icon' => '📁',
            'intro' => 'Files and folders help you organise your work on the computer. Just like physical files in a cabinet, digital folders keep your documents, photos, and downloads neat and easy to find.',
            'points' => [
                '📂 <strong>Folder</strong> – A container that holds files. Create folders to organise by topic or date.',
                '📄 <strong>File</strong> – A document, image, or any saved item. Files have extensions like .docx, .jpg, .pdf.',
                '📋 <strong>Copy & Paste</strong> – Select file → Ctrl+C → go to destination folder → Ctrl+V.',
                '✂️ <strong>Cut & Paste (Move)</strong> – Ctrl+X cuts the file, Ctrl+V pastes it in the new location.',
                '🔤 <strong>Rename</strong> – Right-click file → Rename → type new name → press Enter.',
                '🗑️ <strong>Delete</strong> – Select file → Press Delete key. Recoverable from Recycle Bin.',
                '🔍 <strong>Search</strong> – Press Windows key + S and type the file name to find it quickly.',
                '🖥️ <strong>This PC / File Explorer</strong> – Press Windows key + E to open File Explorer and browse all drives.',
            ],
            'steps' => [
                'Step 1: Press Windows key + E to open File Explorer.',
                'Step 2: Go to Documents folder.',
                'Step 3: Right-click → New → Folder. Give it a name (e.g., "Work Documents").',
                'Step 4: Move related files into this folder using Cut (Ctrl+X) and Paste (Ctrl+V).',
                'Step 5: To search a file – Press Windows+S and type the file name.',
            ],
            'remember' => 'Deleted files in Recycle Bin still take disk space. Empty the Recycle Bin regularly by right-clicking it → Empty Recycle Bin.',
        ],
        13 => [
            'icon' => '🖨️',
            'intro' => 'A printer is used to create physical copies of your digital documents. Knowing how to install a printer and print correctly is an important office skill.',
            'points' => [
                '🔌 <strong>Connect Printer</strong> – Plug the USB cable from printer to the computer. Windows will install drivers automatically.',
                '📥 <strong>Install Drivers</strong> – If not automatic, download from the printer brand\'s website (HP, Canon, Epson).',
                '🖨️ <strong>Print Command</strong> – Press Ctrl+P in any document or browser to open Print dialog.',
                '📄 <strong>Page Range</strong> – Print all pages, or specific pages (e.g., 1-3 for first three pages).',
                '📐 <strong>Paper Size</strong> – Most Indian offices use A4 size paper.',
                '🔢 <strong>Copies</strong> – Set the number of copies you want to print.',
                '🖥️ <strong>Default Printer</strong> – Set your printer as default in Control Panel → Devices and Printers.',
                '⚠️ <strong>Print Preview</strong> – Always check Print Preview before printing to avoid wasting paper.',
            ],
            'steps' => [
                'Step 1: Connect the printer via USB and turn it on.',
                'Step 2: Windows will detect it. Go to Settings → Devices → Printers & Scanners to confirm.',
                'Step 3: Open the document you want to print.',
                'Step 4: Press Ctrl+P to open the Print dialog.',
                'Step 5: Select the printer, set number of copies, check preview, and click Print.',
            ],
            'remember' => 'If the printer shows "Offline", right-click the printer in settings and select "See what\'s printing" → clear the queue. Then restart the printer.',
        ],
        14 => [
            'icon' => '🏆',
            'intro' => 'Congratulations on reaching the final lesson! This session reviews everything you have learned and prepares you to take the final quiz to earn your certificate.',
            'points' => [
                '🖥️ <strong>Computer Parts</strong> – Monitor, CPU, Keyboard, Mouse, Printer.',
                '💡 <strong>Switch On/Off</strong> – Always use Start → Shut Down. Never force-power off.',
                '⌨️ <strong>Keyboard Shortcuts</strong> – Ctrl+C, Ctrl+V, Ctrl+Z, Ctrl+S are essential.',
                '📝 <strong>MS Word</strong> – Create, format, save, and print documents.',
                '📊 <strong>MS Excel</strong> – Enter data, use SUM formula, create simple charts.',
                '🌐 <strong>Internet</strong> – Browse safely, search with Google, use tabs.',
                '📧 <strong>Gmail</strong> – Compose, send, reply, and organise emails.',
                '💳 <strong>UPI Payments</strong> – Use PhonePe/GPay safely. Never share your PIN.',
                '📋 <strong>Online Forms</strong> – Fill government forms on MeeSeva portal.',
                '🛡️ <strong>Computer Safety</strong> – Strong passwords, antivirus, backup.',
            ],
            'steps' => [
                'Step 1: Review any lesson you are not confident about.',
                'Step 2: Practice typing using the Typing Practice lesson.',
                'Step 3: Click "Start Quiz" on this lesson to take the final test.',
                'Step 4: Score 60% or above to receive your certificate.',
                'Step 5: Download and print your certificate from the Dashboard.',
            ],
            'remember' => 'A certificate is a proof of your skill. Keep learning — the next module covers Advanced Computer Skills including Tally, Advanced Excel, and more!',
        ],
    ],
    'telugu' => [
        1 => [
            'icon' => '🖥️',
            'intro' => 'కంప్యూటర్ అనేది ఎలక్ట్రానిక్ పరికరం. అది మీరు ఇచ్చిన సమాచారాన్ని ప్రాసెస్ చేసి అవుట్‌పుట్ ఇస్తుంది. దాని భాగాలు అర్థం చేసుకోవడం ముఖ్యం.',
            'points' => [
                '🖥️ <strong>మానిటర్</strong> – మీరు చేసే పని చూపించే స్క్రీన్. ఇది అవుట్‌పుట్ పరికరం.',
                '⌨️ <strong>కీబోర్డ్</strong> – అక్షరాలు, సంఖ్యలు మరియు కమాండ్‌లు టైప్ చేయడానికి.',
                '🖱️ <strong>మౌస్</strong> – స్క్రీన్‌పై పాయింట్, క్లిక్, సెలెక్ట్ చేయడానికి.',
                '🗄️ <strong>CPU</strong> – ప్రాసెసర్, RAM, హార్డ్ డిస్క్ ఉండే బాక్స్.',
                '🔌 <strong>పవర్ కేబుల్</strong> – కరెంట్ కనెక్ట్ చేస్తుంది.',
            ],
            'steps' => [
                'స్టెప్ 1: మానిటర్ కేబుల్‌ను CPU వెనుక కనెక్ట్ చేయండి.',
                'స్టెప్ 2: కీబోర్డ్ మరియు మౌస్ USB పోర్ట్‌లో పెట్టండి.',
                'స్టెప్ 3: పవర్ కేబుల్ కనెక్ట్ చేసి పవర్ స్ట్రిప్ ఆన్ చేయండి.',
                'స్టెప్ 4: CPU పై పవర్ బటన్ నొక్కండి.',
                'స్టెప్ 5: విండోస్ లోడ్ అవుతుంది. డెస్క్‌టాప్ కనిపిస్తుంది.',
            ],
            'remember' => 'Start → Shut Down ఉపయోగించి సరిగ్గా షట్ డౌన్ చేయండి. పవర్ బటన్ నేరుగా నొక్కకండి.',
        ],
        2 => [
            'icon' => '💡',
            'intro' => 'కంప్యూటర్ సరిగ్గా ఆన్/ఆఫ్ చేయడం మీ డేటా మరియు హార్డ్‌వేర్ రక్షణకు చాలా ముఖ్యం.',
            'points' => [
                '🔴 <strong>పవర్ బటన్</strong> – ఒకసారి నొక్కి ఆన్ చేయండి.',
                '🟢 <strong>స్టార్టప్</strong> – విండోస్ అటోమేటిక్‌గా లోడ్ అవుతుంది.',
                '🔄 <strong>రీస్టార్ట్</strong> – Start → Restart ఉపయోగించండి.',
                '⭕ <strong>షట్ డౌన్</strong> – Start → Shut Down ఉపయోగించి సేఫ్‌గా ఆఫ్ చేయండి.',
                '😴 <strong>స్లీప్ మోడ్</strong> – పవర్ సేవ్ చేస్తుంది. ఏదైనా కీ నొక్కి లేపండి.',
            ],
            'steps' => [
                'స్టెప్ 1: ఆన్ చేయడానికి పవర్ బటన్ నొక్కండి.',
                'స్టెప్ 2: షట్ డౌన్ కు – Start బటన్ క్లిక్ చేయండి.',
                'స్టెప్ 3: పవర్ ఐకాన్ క్లిక్ చేయండి.',
                'స్టెప్ 4: "Shut Down" సెలెక్ట్ చేయండి.',
                'స్టెప్ 5: స్క్రీన్ పూర్తిగా నల్లగా అయ్యే వరకు వేచి ఉండండి.',
            ],
            'remember' => 'కంప్యూటర్ రన్ అవుతున్నప్పుడు పవర్ స్ట్రిప్ ఆఫ్ చేయకండి. సేవ్ చేయని పని పోతుంది.',
        ],
    ],
];

// Database connection
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die("Database Error: " . $e->getMessage());
        }
    }
    return $pdo;
}

// Helper functions
function clean($str) { return htmlspecialchars(trim($str ?? ''), ENT_QUOTES, 'UTF-8'); }
function isLoggedIn() { return isset($_SESSION['user_id']); }
function isAdmin() { return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; }
function redirect($url) { header("Location: $url"); exit; }

// ============================================================================
// ROUTING & ACTION HANDLING
// ============================================================================
$page = $_GET['page'] ?? 'home';
$action = $_POST['action'] ?? $_GET['action'] ?? '';

$pdo = getDB();

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($action) {
        case 'mark_complete':
            if (isLoggedIn()) {
                $lessonId = (int)$_POST['lesson_id'];
                $stmt = $pdo->prepare("INSERT INTO user_progress (user_id, lesson_id, status, completed_at) VALUES (?,?,'completed',NOW()) ON DUPLICATE KEY UPDATE status='completed', completed_at=NOW()");
                $stmt->execute([$_SESSION['user_id'], $lessonId]);
                echo json_encode(['success' => true]);
                exit;
            }
            break;

        case 'submit_quiz':
            if (isLoggedIn()) {
                $lessonId = (int)$_POST['lesson_id'];
                $answers = json_decode($_POST['answers'], true);
                $score = (int)$_POST['score'];
                $total = (int)$_POST['total'];
                $percentage = round(($score / $total) * 100, 2);
                
                $stmt = $pdo->prepare("INSERT INTO quiz_attempts (user_id, lesson_id, score, total_marks, percentage, answers) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$_SESSION['user_id'], $lessonId, $score, $total, $percentage, json_encode($answers)]);
                
                if ($percentage >= 60) {
                    $cert = $pdo->prepare("INSERT IGNORE INTO certificates (user_id, module, certificate_no, issued_at) VALUES (?,'Basic Computer Skills',?,NOW())");
                    $certNo = 'DSH-BCS-' . strtoupper(substr(md5($_SESSION['user_id'] . time()), 0, 8));
                    $cert->execute([$_SESSION['user_id'], $certNo]);
                }
                
                echo json_encode(['success' => true, 'percentage' => $percentage, 'passed' => $percentage >= 60]);
                exit;
            }
            break;

        case 'save_typing':
            if (isLoggedIn()) {
                $wpm = (int)$_POST['wpm'];
                $accuracy = (float)$_POST['accuracy'];
                $stmt = $pdo->prepare("INSERT INTO typing_results (user_id, wpm, accuracy) VALUES (?,?,?)");
                $stmt->execute([$_SESSION['user_id'], $wpm, $accuracy]);
                echo json_encode(['success' => true]);
                exit;
            }
            break;

        case 'add_lesson':
            if (isAdmin()) {
                $stmt = $pdo->prepare("INSERT INTO lessons (title, description, content_type, duration_minutes, lesson_order) VALUES (?,?,?,?,?)");
                $stmt->execute([
                    clean($_POST['title']),
                    clean($_POST['description']),
                    clean($_POST['content_type']),
                    (int)$_POST['duration'],
                    (int)$_POST['order']
                ]);
                $_SESSION['success'] = $t['lesson_completed'];
                redirect("?page=admin");
            }
            break;
    }
}

// Fetch data based on page
$lessons = [];
$userProgress = [];

if (in_array($page, ['lessons', 'lesson', 'dashboard', 'admin'])) {
    $lessons = $pdo->query("SELECT * FROM lessons WHERE is_active = 1 ORDER BY lesson_order")->fetchAll();
    
    if (isLoggedIn()) {
        $prog = $pdo->prepare("SELECT lesson_id, status FROM user_progress WHERE user_id = ?");
        $prog->execute([$_SESSION['user_id']]);
        foreach ($prog->fetchAll() as $p) {
            $userProgress[$p['lesson_id']] = $p['status'];
        }
    }
}

$currentLesson = null;
$quizQuestions = [];
if ($page === 'lesson' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM lessons WHERE id = ? AND is_active = 1");
    $stmt->execute([(int)$_GET['id']]);
    $currentLesson = $stmt->fetch();
    
    if ($currentLesson && $currentLesson['content_type'] === 'quiz') {
        $qStmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE lesson_id = ? AND (lang = ? OR lang = 'english') ORDER BY lang = ? DESC, RAND()");
        $qStmt->execute([$currentLesson['id'], $lang, $lang]);
        $quizQuestions = $qStmt->fetchAll();

        // Fallback: if no questions in DB, use hardcoded bilingual questions
        if (empty($quizQuestions)) {
            $lid = $currentLesson['id'];

            $allQuestions = [
                'english' => [
                    ['id'=>1,'lesson_id'=>$lid,'question'=>'Which part of the computer is called the "brain" of the computer?','option_a'=>'Monitor','option_b'=>'Keyboard','option_c'=>'CPU (Processor)','option_d'=>'Mouse','correct_option'=>'C'],
                    ['id'=>2,'lesson_id'=>$lid,'question'=>'What is the correct way to turn off a computer?','option_a'=>'Press the power button directly','option_b'=>'Unplug the power cable','option_c'=>'Start → Shut Down','option_d'=>'Close the monitor','correct_option'=>'C'],
                    ['id'=>3,'lesson_id'=>$lid,'question'=>'Which keyboard shortcut is used to SAVE a document?','option_a'=>'Ctrl + P','option_b'=>'Ctrl + S','option_c'=>'Ctrl + C','option_d'=>'Ctrl + Z','correct_option'=>'B'],
                    ['id'=>4,'lesson_id'=>$lid,'question'=>'What does the Backspace key do?','option_a'=>'Moves cursor to next line','option_b'=>'Deletes the character to the LEFT of cursor','option_c'=>'Deletes the character to the RIGHT','option_d'=>'Saves the file','correct_option'=>'B'],
                    ['id'=>5,'lesson_id'=>$lid,'question'=>'Which program is used to create letters and documents?','option_a'=>'Microsoft Excel','option_b'=>'Microsoft PowerPoint','option_c'=>'Microsoft Word','option_d'=>'Google Chrome','correct_option'=>'C'],
                    ['id'=>6,'lesson_id'=>$lid,'question'=>'In Microsoft Excel, which symbol must you type first to start a formula?','option_a'=>'# (hash)','option_b'=>'@ (at)','option_c'=>'= (equals)','option_d'=>'$ (dollar)','correct_option'=>'C'],
                    ['id'=>7,'lesson_id'=>$lid,'question'=>'Which of these is a web browser used to surf the internet?','option_a'=>'Microsoft Word','option_b'=>'Google Chrome','option_c'=>'Microsoft Excel','option_d'=>'Notepad','correct_option'=>'B'],
                    ['id'=>8,'lesson_id'=>$lid,'question'=>'What does UPI stand for in digital payments?','option_a'=>'Unified Payments Interface','option_b'=>'Universal Payment Index','option_c'=>'United Purchase Invoice','option_d'=>'Unique Payment ID','correct_option'=>'A'],
                    ['id'=>9,'lesson_id'=>$lid,'question'=>'When should you enter your UPI PIN?','option_a'=>'When someone calls and asks for it','option_b'=>'When receiving money','option_c'=>'When sending money','option_d'=>'When opening the app','correct_option'=>'C'],
                    ['id'=>10,'lesson_id'=>$lid,'question'=>'What does the Recycle Bin on Windows Desktop do?','option_a'=>'Stores downloaded files','option_b'=>'Stores deleted files temporarily','option_c'=>'Cleans computer memory','option_d'=>'Saves backup files','correct_option'=>'B'],
                ],
                'telugu' => [
                    ['id'=>1,'lesson_id'=>$lid,'question'=>'కంప్యూటర్‌లో "మెదడు" అని పిలువబడే భాగం ఏది?','option_a'=>'మానిటర్','option_b'=>'కీబోర్డ్','option_c'=>'CPU (ప్రాసెసర్)','option_d'=>'మౌస్','correct_option'=>'C'],
                    ['id'=>2,'lesson_id'=>$lid,'question'=>'కంప్యూటర్‌ను సరిగ్గా ఆఫ్ చేయడానికి సరైన పద్ధతి ఏది?','option_a'=>'పవర్ బటన్ నేరుగా నొక్కండి','option_b'=>'పవర్ కేబుల్ తీసేయండి','option_c'=>'Start → Shut Down వాడండి','option_d'=>'మానిటర్ మూసివేయండి','correct_option'=>'C'],
                    ['id'=>3,'lesson_id'=>$lid,'question'=>'డాక్యుమెంట్ సేవ్ చేయడానికి ఏ కీబోర్డ్ షార్ట్‌కట్ వాడాలి?','option_a'=>'Ctrl + P','option_b'=>'Ctrl + S','option_c'=>'Ctrl + C','option_d'=>'Ctrl + Z','correct_option'=>'B'],
                    ['id'=>4,'lesson_id'=>$lid,'question'=>'Backspace కీ ఏమి చేస్తుంది?','option_a'=>'కర్సర్‌ను తర్వాత లైన్‌కు తరలిస్తుంది','option_b'=>'కర్సర్‌కు ఎడమవైపు అక్షరాన్ని తొలగిస్తుంది','option_c'=>'కర్సర్‌కు కుడివైపు అక్షరాన్ని తొలగిస్తుంది','option_d'=>'ఫైల్‌ను సేవ్ చేస్తుంది','correct_option'=>'B'],
                    ['id'=>5,'lesson_id'=>$lid,'question'=>'లేఖలు మరియు డాక్యుమెంట్లు రాయడానికి ఏ ప్రోగ్రామ్ వాడతారు?','option_a'=>'Microsoft Excel','option_b'=>'Microsoft PowerPoint','option_c'=>'Microsoft Word','option_d'=>'Google Chrome','correct_option'=>'C'],
                    ['id'=>6,'lesson_id'=>$lid,'question'=>'Microsoft Excel లో ఫార్ముల మొదలుపెట్టడానికి మొదట ఏ చిహ్నం టైప్ చేయాలి?','option_a'=>'# (హ్యాష్)','option_b'=>'@ (యాట్)','option_c'=>'= (ఈక్వల్స్)','option_d'=>'$ (డాలర్)','correct_option'=>'C'],
                    ['id'=>7,'lesson_id'=>$lid,'question'=>'ఇంటర్నెట్ బ్రౌజ్ చేయడానికి ఉపయోగించే వెబ్ బ్రౌజర్ ఏది?','option_a'=>'Microsoft Word','option_b'=>'Google Chrome','option_c'=>'Microsoft Excel','option_d'=>'Notepad','correct_option'=>'B'],
                    ['id'=>8,'lesson_id'=>$lid,'question'=>'డిజిటల్ చెల్లింపులలో UPI అంటే ఏమిటి?','option_a'=>'Unified Payments Interface','option_b'=>'Universal Payment Index','option_c'=>'United Purchase Invoice','option_d'=>'Unique Payment ID','correct_option'=>'A'],
                    ['id'=>9,'lesson_id'=>$lid,'question'=>'మీరు UPI PIN ఎప్పుడు నమోదు చేయాలి?','option_a'=>'ఎవరైనా ఫోన్‌లో అడిగినప్పుడు','option_b'=>'డబ్బు స్వీకరించేటప్పుడు','option_c'=>'డబ్బు పంపేటప్పుడు','option_d'=>'యాప్ తెరిచినప్పుడు','correct_option'=>'C'],
                    ['id'=>10,'lesson_id'=>$lid,'question'=>'Windows డెస్క్‌టాప్‌లో Recycle Bin ఏమి చేస్తుంది?','option_a'=>'డౌన్‌లోడ్ చేసిన ఫైల్స్ స్టోర్ చేస్తుంది','option_b'=>'తొలగించిన ఫైల్స్‌ను తాత్కాలికంగా నిల్వ చేస్తుంది','option_c'=>'కంప్యూటర్ మెమరీ శుభ్రం చేస్తుంది','option_d'=>'బ్యాకప్ ఫైల్స్ సేవ్ చేస్తుంది','correct_option'=>'B'],
                ],
            ];

            $quizQuestions = $allQuestions[$lang] ?? $allQuestions['english'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang === 'telugu' ? 'te' : 'en' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['site_title'] ?> - <?= $t['subtitle'] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600&family=Noto+Sans+Telugu:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --saffron: #FF6B35;
            --saffron-d: #E8521C;
            --green: #2D7D46;
            --navy: #1A2B4A;
            --cream: #FFF8F0;
            --gold: #F5A623;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: <?= $lang === 'telugu' ? "'Noto Sans Telugu', " : "" ?>'Poppins', sans-serif; 
            background: var(--cream); 
            color: #2C2C2C; 
            line-height: 1.6; 
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        /* Navbar */
        .navbar { background: var(--navy); color: white; padding: 15px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.2); position: sticky; top: 0; z-index: 100; }
        .navbar .container { display: flex; justify-content: space-between; align-items: center; }
        .navbar .logo { font-family: 'Baloo 2', sans-serif; font-size: 1.5rem; font-weight: 800; color: white; text-decoration: none; }
        .navbar .logo span { color: var(--saffron); }
        .navbar .nav-right { display: flex; align-items: center; gap: 15px; }
        .lang-switcher { display: flex; gap: 8px; background: rgba(255,255,255,0.1); padding: 6px; border-radius: 8px; }
        .lang-btn { padding: 6px 12px; border-radius: 6px; background: transparent; color: rgba(255,255,255,0.7); border: none; cursor: pointer; font-size: 0.85rem; font-weight: 600; transition: all 0.3s; font-family: inherit; }
        .lang-btn.active { background: var(--saffron); color: white; }
        .lang-btn:hover { color: white; }
        
        /* Buttons */
        .btn { display: inline-block; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s; cursor: pointer; border: none; font-family: inherit; font-size: 0.95rem; }
        .btn-primary { background: var(--saffron); color: white; }
        .btn-primary:hover { background: var(--saffron-d); transform: translateY(-2px); }
        .btn-green { background: var(--green); color: white; }
        .btn-outline { background: transparent; border: 2px solid var(--navy); color: var(--navy); }
        .btn-back { background: rgba(255,255,255,0.2); color: white; padding: 8px 16px; font-size: 0.9rem; }
        .btn-back:hover { background: rgba(255,255,255,0.3); }
        
        /* Hero */
        .hero { background: linear-gradient(135deg, var(--navy) 0%, #2A3F6B 100%); color: white; padding: 60px 20px; text-align: center; }
        .hero h1 { font-family: 'Baloo 2', sans-serif; font-size: 2.5rem; margin-bottom: 15px; }
        .hero h1 span { color: var(--saffron); }
        .hero p { font-size: 1.1rem; opacity: 0.9; margin-bottom: 30px; }
        .hero-stats { display: flex; justify-content: center; gap: 40px; margin-top: 30px; }
        .stat-item { text-align: center; }
        .stat-num { font-size: 2rem; font-weight: 800; color: var(--gold); display: block; }
        .stat-label { font-size: 0.85rem; opacity: 0.7; }
        
        /* Cards */
        .card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 20px; transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .card h3 { font-family: 'Baloo 2', sans-serif; color: var(--navy); margin-bottom: 10px; }
        
        /* Lessons Grid */
        .lessons-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 30px; }
        .lesson-card { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: all 0.3s; border: 2px solid transparent; }
        .lesson-card:hover { transform: translateY(-5px); border-color: var(--saffron); }
        .lesson-thumb { background: linear-gradient(135deg, var(--navy), #2A3F6B); height: 140px; display: flex; align-items: center; justify-content: center; font-size: 3rem; position: relative; }
        .lesson-badge { position: absolute; top: 10px; left: 10px; background: var(--saffron); color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .lesson-status { position: absolute; top: 10px; right: 10px; width: 30px; height: 30px; border-radius: 50%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; color: white; }
        .lesson-body { padding: 20px; }
        .lesson-title { font-family: 'Baloo 2', sans-serif; font-size: 1.1rem; color: var(--navy); margin-bottom: 8px; }
        .lesson-desc { font-size: 0.9rem; color: #6B7280; margin-bottom: 15px; }
        .lesson-meta { display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem; color: #9CA3AF; }

        /* Lesson Content — Text-based */
        .lesson-intro { background: linear-gradient(135deg, var(--navy), #2A3F6B); color: white; border-radius: 12px; padding: 25px; margin-bottom: 25px; display: flex; gap: 20px; align-items: flex-start; }
        .lesson-intro-icon { font-size: 3rem; flex-shrink: 0; }
        .lesson-intro p { font-size: 1.05rem; line-height: 1.8; opacity: 0.95; }
        
        .key-points { margin-bottom: 25px; }
        .key-points h3 { font-family: 'Baloo 2', sans-serif; color: var(--navy); margin-bottom: 15px; font-size: 1.2rem; }
        .point-item { background: white; border: 2px solid #E5E7EB; border-left: 5px solid var(--saffron); border-radius: 8px; padding: 14px 18px; margin-bottom: 10px; font-size: 0.95rem; line-height: 1.7; transition: border-color 0.2s; }
        .point-item:hover { border-color: var(--saffron); background: rgba(255,107,53,0.03); }
        
        .steps-box { background: var(--cream); border-radius: 12px; padding: 20px 25px; margin-bottom: 25px; }
        .steps-box h3 { font-family: 'Baloo 2', sans-serif; color: var(--navy); margin-bottom: 15px; font-size: 1.2rem; }
        .step-item { display: flex; gap: 15px; align-items: flex-start; margin-bottom: 12px; }
        .step-num { background: var(--saffron); color: white; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.85rem; flex-shrink: 0; margin-top: 2px; }
        .step-text { font-size: 0.95rem; line-height: 1.7; }
        
        .remember-box { background: #fff8e1; border: 2px solid var(--gold); border-radius: 12px; padding: 18px 22px; margin-bottom: 25px; display: flex; gap: 15px; align-items: flex-start; }
        .remember-box .rem-icon { font-size: 1.8rem; flex-shrink: 0; }
        .remember-box p { font-size: 0.95rem; line-height: 1.7; color: #7c5c00; }
        .remember-box strong { color: #b45309; }

        /* Typing Tutor */
        .typing-display { background: var(--navy); color: white; padding: 20px; border-radius: 8px; font-size: 1.1rem; line-height: 1.8; margin-bottom: 15px; min-height: 100px; }
        .typing-display .char.correct { color: #4ade80; }
        .typing-display .char.wrong { color: #f87171; background: rgba(248,113,113,0.2); }
        .typing-display .char.current { background: var(--saffron); animation: blink 0.8s infinite; }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
        .typing-input { width: 100%; padding: 12px; border: 2px solid #E5E7EB; border-radius: 8px; font-size: 1rem; font-family: inherit; }
        .typing-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px; }
        .stat-box { background: var(--cream); padding: 15px; border-radius: 8px; text-align: center; }
        .stat-box .num { font-size: 1.8rem; font-weight: 800; color: var(--navy); }
        .stat-box .label { font-size: 0.8rem; color: #6B7280; }
        
        /* Quiz */
        .quiz-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .quiz-timer { background: var(--cream); padding: 8px 16px; border-radius: 8px; font-weight: 700; }
        .question-box { background: var(--cream); border-radius: 12px; padding: 25px; margin-bottom: 20px; }
        .question-text { font-family: 'Baloo 2', sans-serif; font-size: 1.2rem; color: var(--navy); margin-bottom: 20px; }
        .option-item { background: white; border: 2px solid #E5E7EB; border-radius: 8px; padding: 15px; margin-bottom: 10px; cursor: pointer; display: flex; align-items: center; gap: 15px; transition: all 0.3s; }
        .option-item:hover { border-color: var(--saffron); }
        .option-item.selected { border-color: var(--saffron); background: rgba(255,107,53,0.1); }
        .option-letter { width: 35px; height: 35px; background: var(--cream); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .option-item.selected .option-letter { background: var(--saffron); color: white; }
        .option-item.correct { border-color: var(--green); background: rgba(45,125,70,0.1); }
        .option-item.correct .option-letter { background: var(--green); color: white; }
        .option-item.wrong { border-color: #ef4444; background: rgba(239,68,68,0.1); }
        
        /* Form */
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: var(--navy); }
        .form-control { width: 100%; padding: 12px; border: 2px solid #E5E7EB; border-radius: 8px; font-size: 0.95rem; font-family: inherit; }
        .form-control:focus { outline: none; border-color: var(--saffron); }
        
        /* Alert */
        .alert { padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #dcf5e7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        
        /* Certificate */
        .certificate { background: white; border: 5px solid var(--gold); border-radius: 20px; padding: 50px; text-align: center; max-width: 700px; margin: 40px auto; }
        .cert-emblem { font-size: 4rem; margin-bottom: 20px; }
        .cert-title { font-family: 'Baloo 2', sans-serif; font-size: 2rem; color: var(--navy); margin-bottom: 10px; }
        .cert-name { font-size: 2.5rem; font-weight: 800; color: var(--saffron); border-bottom: 3px solid var(--saffron); display: inline-block; padding: 0 20px 5px; margin: 20px 0; }
        
        /* Dashboard */
        .progress-bar { height: 12px; background: #E5E7EB; border-radius: 6px; overflow: hidden; margin: 10px 0; }
        .progress-fill { height: 100%; background: linear-gradient(90deg, var(--saffron), var(--gold)); transition: width 0.6s ease; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 { font-size: 1.8rem; }
            .hero-stats { flex-direction: column; gap: 20px; }
            .lessons-grid { grid-template-columns: 1fr; }
            .typing-stats { grid-template-columns: repeat(2, 1fr); }
            .navbar .nav-right { flex-wrap: wrap; }
            .lesson-intro { flex-direction: column; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="container">
        <a href="?page=home" class="logo"><?= $t['site_title'] ?> <span>Hub</span></a>
        <div class="nav-right">
            <div class="lang-switcher">
                <button class="lang-btn <?= $lang === 'english' ? 'active' : '' ?>" onclick="location.href='?page=<?= $page ?>&lang=english<?= isset($_GET['id']) ? '&id='.$_GET['id'] : '' ?>'">English</button>
                <button class="lang-btn <?= $lang === 'telugu' ? 'active' : '' ?>" onclick="location.href='?page=<?= $page ?>&lang=telugu<?= isset($_GET['id']) ? '&id='.$_GET['id'] : '' ?>'">తెలుగు</button>
            </div>
            <a href="skills.php" class="btn btn-back"><i class="fas fa-arrow-left"></i> <?= $t['back_button'] ?></a>
        </div>
    </div>
</div>

<div>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="container"><div class="alert alert-success"><?= clean($_SESSION['success']) ?></div></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php switch ($page):
        case 'home': ?>
        <!-- HOME -->
        <div class="hero">
            <div class="container">
                <h1><?= $t['hero_title'] ?></h1>
                <p><?= $t['hero_subtitle'] ?></p>
                <a href="?page=lessons&lang=<?= $lang ?>" class="btn btn-primary" style="display:inline-block;">
                    <i class="fas fa-book-open"></i> <?= $t['start_button'] ?>
                </a>
                <div class="hero-stats">
                    <div class="stat-item"><span class="stat-num">14</span><div class="stat-label"><?= $t['lessons'] ?></div></div>
                    <div class="stat-item"><span class="stat-num">30</span><div class="stat-label"><?= $t['hours'] ?></div></div>
                    <div class="stat-item"><span class="stat-num"><?= $t['free'] ?></span><div class="stat-label"><?= $t['completely_free'] ?></div></div>
                </div>
            </div>
        </div>
        
        <div class="container">
            <h2 style="font-family:'Baloo 2',sans-serif;margin:40px 0 20px;text-align:center;color:var(--navy);"><?= $t['what_learn'] ?></h2>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:20px;">
                <?php $features = [
                    ['🖥️','computer_basics','computer_basics_desc'],
                    ['⌨️','typing_skills','typing_skills_desc'],
                    ['📊','ms_office','ms_office_desc'],
                    ['🌐','internet_email','internet_email_desc'],
                    ['💳','digital_payments','digital_payments_desc'],
                    ['📋','online_forms','online_forms_desc'],
                    ['🛡️','computer_safety','computer_safety_desc'],
                    ['🏆','certificate','certificate_desc'],
                ];
                foreach ($features as [$icon,$titleKey,$descKey]): ?>
                <div class="card">
                    <div style="font-size:2rem;margin-bottom:10px;"><?= $icon ?></div>
                    <h3><?= $t[$titleKey] ?></h3>
                    <p style="font-size:0.9rem;color:#6B7280;"><?= $t[$descKey] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php break; case 'lessons': ?>
        <!-- LESSONS GRID -->
        <div class="container">
            <h2 style="font-family:'Baloo 2',sans-serif;margin:30px 0 20px;color:var(--navy);">💻 <?= $t['subtitle'] ?> — <?= $t['all_lessons'] ?></h2>
            <?php if (isLoggedIn()):
                $completed = count(array_filter($userProgress, fn($s) => $s === 'completed'));
                $total = count($lessons);
                $pct = $total > 0 ? round($completed / $total * 100) : 0;
            ?>
            <div class="card">
                <div style="display:flex;justify-content:space-between;margin-bottom:10px;"><span><?= $t['your_progress'] ?></span><strong><?= $pct ?>%</strong></div>
                <div class="progress-bar"><div class="progress-fill" style="width:<?= $pct ?>%"></div></div>
                <p style="font-size:0.85rem;color:#6B7280;margin-top:5px;">✅ <?= $completed ?>/<?= $total ?> <?= $t['complete'] ?></p>
            </div>
            <?php endif; ?>
            
            <div class="lessons-grid">
                <?php foreach ($lessons as $lesson):
                    $status = $userProgress[$lesson['id']] ?? 'not_started';
                    $icons = ['video'=>'📖','audio'=>'📖','typing'=>'⌨️','quiz'=>'📝','text'=>'📄'];
                    $icon = $icons[$lesson['content_type']] ?? '📖';
                    // Get rich icon from content if available
                    $contentData = $lessonContent[$lang][$lesson['lesson_order']] ?? $lessonContent['english'][$lesson['lesson_order']] ?? null;
                    if ($contentData) $icon = $contentData['icon'];
                ?>
                <div class="lesson-card">
                    <div class="lesson-thumb">
                        <div style="font-size:3rem;"><?= $icon ?></div>
                        <span class="lesson-badge"><?= $t['lesson'] ?> <?= $lesson['lesson_order'] ?></span>
                        <?php if ($status === 'completed'): ?>
                            <div class="lesson-status" style="background:var(--green);"><i class="fas fa-check"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="lesson-body">
                        <div style="font-size:0.75rem;color:var(--saffron);font-weight:700;margin-bottom:5px;"><?= ucfirst($lesson['content_type']) ?></div>
                        <h3 class="lesson-title"><?= clean($lesson['title']) ?></h3>
                        <p class="lesson-desc"><?= clean($lesson['description']) ?></p>
                        <div class="lesson-meta">
                            <span><i class="fas fa-clock"></i> <?= $lesson['duration_minutes'] ?> <?= $t['min'] ?></span>
                            <a href="?page=lesson&id=<?= $lesson['id'] ?>&lang=<?= $lang ?>" class="btn btn-primary" style="padding:8px 16px;font-size:0.85rem;">
                                <?= $status === 'completed' ? $t['review'] : $t['start'] ?> <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php break; case 'lesson': if (!$currentLesson) { echo "<div class='container'><p>Lesson not found!</p></div>"; break; }
        // Get rich lesson content
        $richContent = $lessonContent[$lang][$currentLesson['lesson_order']] 
                    ?? $lessonContent['english'][$currentLesson['lesson_order']] 
                    ?? null;
    ?>
        <!-- LESSON PLAYER -->
        <div class="container" style="max-width:900px;">
            <div style="margin:20px 0;">
                <a href="?page=lessons&lang=<?= $lang ?>" style="color:var(--navy);"><i class="fas fa-arrow-left"></i> <?= $t['back_to_lessons'] ?></a>
            </div>
            
            <div class="card">
                <!-- Header -->
                <div style="background:var(--navy);color:white;padding:15px 20px;margin:-24px -24px 24px;border-radius:12px 12px 0 0;">
                    <div style="font-size:0.8rem;opacity:0.7;margin-bottom:5px;">
                        <?= $t['lesson'] ?> <?= $currentLesson['lesson_order'] ?> • <?= strtoupper($currentLesson['content_type']) ?>
                    </div>
                    <h2 style="font-family:'Baloo 2',sans-serif;font-size:1.5rem;"><?= clean($currentLesson['title']) ?></h2>
                </div>

                <?php if ($currentLesson['content_type'] === 'typing'): ?>
                    <!-- TYPING PRACTICE -->
                    <div id="typingArea">
                        <h3 style="margin-bottom:15px;">⌨️ <?= $t['typing_tutor'] ?></h3>
                        <p style="color:#6B7280;margin-bottom:20px;"><?= $t['typing_desc'] ?></p>
                        <div class="typing-stats">
                            <div class="stat-box"><div class="num" id="statWPM">0</div><div class="label"><?= $t['wpm'] ?></div></div>
                            <div class="stat-box"><div class="num" id="statAccuracy">100%</div><div class="label"><?= $t['accuracy'] ?></div></div>
                            <div class="stat-box"><div class="num" id="statCorrect">0</div><div class="label"><?= $t['correct'] ?></div></div>
                            <div class="stat-box"><div class="num" id="statTime">60s</div><div class="label"><?= $t['time'] ?></div></div>
                        </div>
                        <div class="typing-display" id="typingDisplay"></div>
                        <input type="text" id="typingInput" class="typing-input" placeholder="<?= $t['type_here'] ?>" autocomplete="off">
                        <div style="margin-top:15px;display:flex;gap:10px;flex-wrap:wrap;">
                            <button class="btn btn-primary" onclick="resetTyping()"><i class="fas fa-redo"></i> <?= $t['reset'] ?></button>
                            <button class="btn btn-green" onclick="markComplete(<?= $currentLesson['id'] ?>)">
                                <i class="fas fa-check"></i> <?= $t['mark_complete'] ?>
                            </button>
                        </div>
                    </div>

                <?php elseif ($currentLesson['content_type'] === 'quiz'): ?>
                    <!-- QUIZ -->
                    <div id="quizWrapper">
                        <div class="quiz-header">
                            <div><span id="qNum"><?= $t['question'] ?> 1/<?= count($quizQuestions) ?></span> | <?= $t['score'] ?>: <strong id="scoreDisplay">0</strong></div>
                            <div class="quiz-timer" id="timer">⏱ 30s</div>
                        </div>
                        <div class="question-box">
                            <p class="question-text" id="questionText"></p>
                        </div>
                        <div id="optionsGrid"></div>
                        <div style="text-align:right;margin-top:20px;">
                            <button class="btn btn-primary" id="nextBtn" onclick="nextQuestion()" disabled><?= $t['next'] ?> <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>
                    <script>
                        var quizData = <?= json_encode(array_values($quizQuestions)) ?>;
                        var lessonId = <?= $currentLesson['id'] ?>;
                        var translations = {
                            question: '<?= $t['question'] ?>',
                            score: '<?= $t['score'] ?>',
                            timeUp: '<?= $t['time_up'] ?>',
                            passed: '<?= $t['quiz_passed'] ?>',
                            failed: '<?= $t['quiz_failed'] ?>',
                            backToLessons: '<?= $t['back_to_lessons'] ?>'
                        };
                    </script>

                <?php else: ?>
                    <!-- TEXT / RICH CONTENT LESSON -->
                    <?php if ($richContent): ?>

                        <!-- Intro Banner -->
                        <div class="lesson-intro">
                            <div class="lesson-intro-icon"><?= $richContent['icon'] ?></div>
                            <p><?= $richContent['intro'] ?></p>
                        </div>

                        <!-- Key Points -->
                        <div class="key-points">
                            <h3>📌 <?= $t['key_points'] ?></h3>
                            <?php foreach ($richContent['points'] as $point): ?>
                                <div class="point-item"><?= $point ?></div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Steps -->
                        <div class="steps-box">
                            <h3>🪜 <?= $t['steps'] ?></h3>
                            <?php foreach ($richContent['steps'] as $i => $step): ?>
                                <div class="step-item">
                                    <div class="step-num"><?= $i + 1 ?></div>
                                    <div class="step-text"><?= clean($step) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Remember -->
                        <div class="remember-box">
                            <div class="rem-icon">💡</div>
                            <p><strong><?= $t['remember'] ?>: </strong><?= $richContent['remember'] ?></p>
                        </div>

                    <?php else: ?>
                        <!-- Fallback: database description -->
                        <div style="background:var(--cream);padding:25px;border-radius:8px;line-height:1.9;font-size:1rem;">
                            <p><?= nl2br(clean($currentLesson['description'])) ?></p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Footer actions -->
                <div style="margin-top:25px;padding-top:20px;border-top:2px solid var(--cream);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                    <p style="font-size:0.85rem;color:#9CA3AF;"><i class="fas fa-info-circle"></i> <?= $t['read_carefully'] ?></p>
                    <?php if (isLoggedIn() && $currentLesson['content_type'] !== 'typing' && $currentLesson['content_type'] !== 'quiz'): ?>
                        <button class="btn btn-green" onclick="markComplete(<?= $currentLesson['id'] ?>)">
                            <i class="fas fa-check-circle"></i> <?= $t['mark_complete'] ?>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    <?php break; case 'dashboard': if (!isLoggedIn()) redirect("skills.php"); ?>
        <!-- DASHBOARD -->
        <div class="container">
            <h2 style="font-family:'Baloo 2',sans-serif;margin:30px 0 20px;color:var(--navy);">📊 <?= $t['dashboard'] ?></h2>
            <?php
                $completed = count(array_filter($userProgress, fn($s) => $s === 'completed'));
                $total = count($lessons);
                $pct = $total > 0 ? round($completed / $total * 100) : 0;
                $typingQ = $pdo->prepare("SELECT MAX(wpm) as best FROM typing_results WHERE user_id=?");
                $typingQ->execute([$_SESSION['user_id']]);
                $typing = $typingQ->fetch();
                $certQ = $pdo->prepare("SELECT * FROM certificates WHERE user_id=?");
                $certQ->execute([$_SESSION['user_id']]);
                $certs = $certQ->fetchAll();
            ?>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:20px;margin-bottom:30px;">
                <div class="card"><div style="font-size:2rem;">✅</div><div style="font-size:2rem;font-weight:800;color:var(--navy);"><?= $completed ?>/<?= $total ?></div><p style="font-size:0.85rem;color:#6B7280;"><?= $t['lessons_complete'] ?></p></div>
                <div class="card"><div style="font-size:2rem;">📈</div><div style="font-size:2rem;font-weight:800;color:var(--saffron);"><?= $pct ?>%</div><p style="font-size:0.85rem;color:#6B7280;"><?= $t['progress'] ?></p></div>
                <div class="card"><div style="font-size:2rem;">⌨️</div><div style="font-size:2rem;font-weight:800;color:var(--green);"><?= $typing['best'] ?? 0 ?></div><p style="font-size:0.85rem;color:#6B7280;"><?= $t['best_wpm'] ?></p></div>
                <div class="card"><div style="font-size:2rem;">🏆</div><div style="font-size:2rem;font-weight:800;color:var(--gold);"><?= count($certs) ?></div><p style="font-size:0.85rem;color:#6B7280;"><?= $t['certificates'] ?></p></div>
            </div>
            <div class="card">
                <h3><?= $t['course_progress'] ?></h3>
                <div class="progress-bar" style="height:20px;margin:15px 0;"><div class="progress-fill" style="width:<?= $pct ?>%"></div></div>
                <p style="font-size:0.9rem;color:#6B7280;"><?= $total - $completed ?> <?= $t['remaining'] ?></p>
            </div>
            <?php if ($certs): ?>
            <div class="card">
                <h3>🎓 <?= $t['my_certificates'] ?></h3>
                <?php foreach ($certs as $c): ?>
                <div style="background:var(--cream);padding:15px;border-radius:8px;margin-top:10px;display:flex;justify-content:space-between;align-items:center;">
                    <div><strong><?= clean($c['module']) ?></strong><p style="font-size:0.85rem;color:#6B7280;"><?= $t['certificate_no'] ?>: <?= clean($c['certificate_no']) ?></p></div>
                    <a href="?page=certificate&id=<?= $c['id'] ?>&lang=<?= $lang ?>" class="btn btn-primary" style="padding:8px 16px;font-size:0.85rem;"><?= $t['view'] ?></a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

    <?php break; case 'certificate': if (!isLoggedIn()) redirect("skills.php"); ?>
        <?php
            $certStmt = $pdo->prepare("SELECT c.*, u.name FROM certificates c JOIN users u ON c.user_id=u.id WHERE c.id=? AND c.user_id=?");
            $certStmt->execute([(int)$_GET['id'], $_SESSION['user_id']]);
            $cert = $certStmt->fetch();
            if (!$cert) { echo "<div class='container'><p>Certificate not found!</p></div>"; break; }
        ?>
        <div class="container">
            <div class="certificate">
                <div class="cert-emblem">🇮🇳</div>
                <h3 style="font-size:1rem;text-transform:uppercase;letter-spacing:2px;opacity:0.7;margin-bottom:10px;"><?= $t['site_title'] ?></h3>
                <div class="cert-title"><?= $t['certificate_of_completion'] ?></div>
                <p style="opacity:0.8;margin:15px 0;"><?= $t['this_certifies'] ?></p>
                <div class="cert-name"><?= clean($cert['name']) ?></div>
                <p style="opacity:0.8;margin:15px 0;"><?= $t['has_completed'] ?></p>
                <h2 style="font-size:1.5rem;color:var(--navy);margin-bottom:20px;">💻 <?= clean($cert['module']) ?></h2>
                <div style="display:flex;justify-content:space-around;margin-top:30px;padding-top:20px;border-top:2px solid var(--cream);font-size:0.85rem;color:#6B7280;">
                    <div><strong><?= $t['certificate_no'] ?>:</strong> <?= clean($cert['certificate_no']) ?></div>
                    <div><strong><?= $t['date'] ?>:</strong> <?= date('d M Y', strtotime($cert['issued_at'])) ?></div>
                </div>
            </div>
            <div style="text-align:center;margin-top:20px;">
                <button class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> <?= $t['print_certificate'] ?></button>
            </div>
        </div>

    <?php break; case 'admin': if (!isAdmin()) redirect("skills.php"); ?>
        <div class="container">
            <h2 style="font-family:'Baloo 2',sans-serif;margin:30px 0 20px;color:var(--navy);">⚙️ <?= $t['admin_panel'] ?></h2>
            <?php
                $totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
                $totalCerts = $pdo->query("SELECT COUNT(*) FROM certificates")->fetchColumn();
            ?>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:15px;margin-bottom:30px;">
                <div class="card"><div style="font-size:2rem;">👥</div><div style="font-size:1.8rem;font-weight:800;color:var(--navy);"><?= $totalUsers ?></div><p><?= $t['students'] ?></p></div>
                <div class="card"><div style="font-size:2rem;">📚</div><div style="font-size:1.8rem;font-weight:800;color:var(--saffron);"><?= count($lessons) ?></div><p><?= $t['lessons'] ?></p></div>
                <div class="card"><div style="font-size:2rem;">🏆</div><div style="font-size:1.8rem;font-weight:800;color:var(--green);"><?= $totalCerts ?></div><p><?= $t['certificates'] ?></p></div>
            </div>
            <div class="card">
                <h3>➕ <?= $t['add_lesson'] ?></h3>
                <form method="POST" style="margin-top:20px;">
                    <input type="hidden" name="action" value="add_lesson">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                        <div class="form-group"><label><?= $t['title'] ?></label><input type="text" name="title" class="form-control" required></div>
                        <div class="form-group">
                            <label><?= $t['type'] ?></label>
                            <select name="content_type" class="form-control">
                                <option value="text"><?= $t['text'] ?></option>
                                <option value="typing"><?= $t['typing'] ?></option>
                                <option value="quiz"><?= $t['quiz'] ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group"><label><?= $t['description'] ?></label><textarea name="description" class="form-control" rows="3"></textarea></div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                        <div class="form-group"><label><?= $t['duration'] ?> (min)</label><input type="number" name="duration" class="form-control" value="15"></div>
                        <div class="form-group"><label><?= $t['order'] ?></label><input type="number" name="order" class="form-control" value="<?= count($lessons) + 1 ?>"></div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> <?= $t['add'] ?></button>
                </form>
            </div>
            <div class="card">
                <h3>📚 <?= $t['all_lessons'] ?></h3>
                <div style="overflow-x:auto;">
                    <table style="width:100%;margin-top:15px;border-collapse:collapse;">
                        <thead><tr style="background:var(--cream);text-align:left;">
                            <th style="padding:10px;">#</th><th style="padding:10px;"><?= $t['title'] ?></th>
                            <th style="padding:10px;"><?= $t['type'] ?></th><th style="padding:10px;"><?= $t['duration'] ?></th>
                            <th style="padding:10px;"><?= $t['status'] ?></th>
                        </tr></thead>
                        <tbody>
                        <?php foreach ($lessons as $l): ?>
                        <tr style="border-bottom:1px solid var(--cream);">
                            <td style="padding:10px;"><?= $l['lesson_order'] ?></td>
                            <td style="padding:10px;font-weight:600;"><?= clean($l['title']) ?></td>
                            <td style="padding:10px;"><?= ucfirst($l['content_type']) ?></td>
                            <td style="padding:10px;"><?= $l['duration_minutes'] ?> <?= $t['min'] ?></td>
                            <td style="padding:10px;"><span style="background:<?= $l['is_active'] ? '#dcf5e7':'#fee2e2' ?>;color:<?= $l['is_active'] ? '#166534':'#991b1b' ?>;padding:3px 10px;border-radius:20px;font-size:0.8rem;"><?= $l['is_active'] ? $t['active'] : $t['hidden'] ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php break; default: ?>
        <div class="container"><p>Page not found!</p></div>
    <?php endswitch; ?>
</div>

<!-- JAVASCRIPT -->
<script>
// ── Typing Tutor ──────────────────────────────────────────────────────
const typingTexts = [
    "The computer is a powerful tool that helps people solve problems quickly.",
    "Learning to type faster will help you work more productively every day.",
    "Digital skills are important for everyone in today's modern world.",
    "Always save your work using Ctrl and S to avoid losing your documents.",
    "Use the Backspace key to delete mistakes while you are typing text.",
];

let typingState = { text:'', started:false, timer:null, timeLeft:60, totalTyped:0, correctTyped:0 };

function loadTypingText() {
    typingState.text = typingTexts[Math.floor(Math.random() * typingTexts.length)];
    document.getElementById('typingDisplay').innerHTML =
        typingState.text.split('').map(c => `<span class="char">${c === ' ' ? '&nbsp;' : c}</span>`).join('');
}

function handleTypingInput(e) {
    const input = e.target.value;
    const display = document.getElementById('typingDisplay');
    const chars = display.querySelectorAll('.char');
    if (!typingState.started) { typingState.started = true; startTypingTimer(); }
    chars.forEach((char, i) => {
        char.className = 'char';
        if (i < input.length) char.classList.add(input[i] === typingState.text[i] ? 'correct' : 'wrong');
        else if (i === input.length) char.classList.add('current');
    });
    typingState.totalTyped = input.length;
    typingState.correctTyped = input.split('').filter((c, i) => c === typingState.text[i]).length;
    const acc = typingState.totalTyped > 0 ? Math.round((typingState.correctTyped / typingState.totalTyped) * 100) : 100;
    document.getElementById('statAccuracy').textContent = acc + '%';
    document.getElementById('statCorrect').textContent = typingState.correctTyped;
}

function startTypingTimer() {
    clearInterval(typingState.timer);
    typingState.timer = setInterval(() => {
        typingState.timeLeft--;
        document.getElementById('statTime').textContent = typingState.timeLeft + 's';
        const elapsed = (60 - typingState.timeLeft) / 60;
        const wpm = elapsed > 0 ? Math.round((typingState.correctTyped / 5) / elapsed) : 0;
        document.getElementById('statWPM').textContent = wpm;
        if (typingState.timeLeft <= 0) {
            clearInterval(typingState.timer);
            alert('Time up! Your WPM: ' + wpm);
            saveTypingResult(wpm, typingState.totalTyped > 0 ? Math.round((typingState.correctTyped / typingState.totalTyped) * 100) : 0);
        }
    }, 1000);
}

function resetTyping() {
    clearInterval(typingState.timer);
    typingState = { text:'', started:false, timer:null, timeLeft:60, totalTyped:0, correctTyped:0 };
    document.getElementById('typingInput').value = '';
    document.getElementById('statWPM').textContent = '0';
    document.getElementById('statAccuracy').textContent = '100%';
    document.getElementById('statCorrect').textContent = '0';
    document.getElementById('statTime').textContent = '60s';
    loadTypingText();
}

function saveTypingResult(wpm, accuracy) {
    fetch('', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:`action=save_typing&wpm=${wpm}&accuracy=${accuracy}` });
}

if (document.getElementById('typingArea')) {
    loadTypingText();
    document.getElementById('typingInput').addEventListener('input', handleTypingInput);
}

// ── Quiz Engine ───────────────────────────────────────────────────────
let quizState = { current:0, score:0, answers:[], timer:null, timeLeft:30 };

function renderQuestion() {
    if (!window.quizData || quizState.current >= quizData.length) { finishQuiz(); return; }
    const q = quizData[quizState.current];
    const trans = window.translations || {};

    const qNumEl = document.getElementById('qNum');
    const qTextEl = document.getElementById('questionText');
    const gridEl = document.getElementById('optionsGrid');
    const nextBtn = document.getElementById('nextBtn');

    if (!qNumEl || !qTextEl || !gridEl) return; // DOM not ready

    qNumEl.textContent = `${trans.question || 'Question'} ${quizState.current+1}/${quizData.length}`;
    qTextEl.textContent = q.question;
    const texts = [q.option_a, q.option_b, q.option_c, q.option_d];
    gridEl.innerHTML = '';
    ['A','B','C','D'].forEach((letter, i) => {
        const div = document.createElement('div');
        div.className = 'option-item';
        div.innerHTML = `<div class="option-letter">${letter}</div><div>${texts[i]}</div>`;
        div.onclick = () => selectOption(div, letter, q);
        gridEl.appendChild(div);
    });
    if (nextBtn) nextBtn.disabled = true;
    startQuizTimer();
}

function selectOption(el, letter, q) {
    if (document.querySelector('.option-item.correct')) return;
    clearInterval(quizState.timer);
    document.querySelectorAll('.option-item').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    const isCorrect = letter === q.correct_option;
    if (isCorrect) { el.classList.add('correct'); quizState.score++; document.getElementById('scoreDisplay').textContent = quizState.score; }
    else { el.classList.add('wrong'); document.querySelectorAll('.option-item')[q.correct_option.charCodeAt(0)-65].classList.add('correct'); }
    quizState.answers.push({q:q.id, selected:letter, correct:q.correct_option});
    document.getElementById('nextBtn').disabled = false;
}

function nextQuestion() { quizState.current++; renderQuestion(); }

function startQuizTimer() {
    clearInterval(quizState.timer);
    quizState.timeLeft = 30;
    quizState.timer = setInterval(() => {
        quizState.timeLeft--;
        document.getElementById('timer').textContent = `⏱ ${quizState.timeLeft}s`;
        if (quizState.timeLeft <= 0) { clearInterval(quizState.timer); nextQuestion(); }
    }, 1000);
}

function finishQuiz() {
    clearInterval(quizState.timer);
    const pct = Math.round((quizState.score / quizData.length) * 100);
    const passed = pct >= 60;
    const trans = window.translations || {};
    fetch('', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:`action=submit_quiz&lesson_id=${lessonId}&score=${quizState.score}&total=${quizData.length}&answers=${JSON.stringify(quizState.answers)}` });
    document.getElementById('quizWrapper').innerHTML = `
        <div style="text-align:center;padding:40px;">
            <div style="font-size:4rem;margin-bottom:20px;">${passed ? '🏆' : '📚'}</div>
            <h2 style="font-size:2rem;color:var(--navy);margin-bottom:10px;">${quizState.score}/${quizData.length} (${pct}%)</h2>
            <p style="font-size:1.2rem;margin-bottom:20px;">${passed ? (trans.passed||'Excellent! You Passed!') : (trans.failed||'Keep Practicing!')}</p>
            <a href="?page=lessons&lang=<?= $lang ?>" class="btn btn-primary"><i class="fas fa-home"></i> ${trans.backToLessons||'Back to Lessons'}</a>
        </div>`;
}

if (window.quizData && window.quizData.length > 0) {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() { renderQuestion(); });
    } else {
        renderQuestion(); // DOM already ready
    }
}

// ── Mark Complete ─────────────────────────────────────────────────────
function markComplete(lessonId) {
    fetch('', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:`action=mark_complete&lesson_id=${lessonId}` })
    .then(r => r.json()).then(d => {
        if (d.success) { alert('<?= $t['lesson_completed'] ?>'); location.href = '?page=lessons&lang=<?= $lang ?>'; }
    });
}
</script>

</body>
</html>