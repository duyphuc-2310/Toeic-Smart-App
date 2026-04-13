<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>TOEIC Smart - Nền Tảng Học Tập</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { 
            --primary: #58cc02; --primary-dark: #46a302; 
            --bg: #ffffff; --text-main: #3c3c3c; --text-muted: #afafaf; 
            --border: #e5e5e5; --success: #58cc02; 
            --danger: #ff4b4b; --warning: #ffc800; --blue: #1cb0f6; 
        }
        
        body { font-family: 'Nunito', sans-serif; background: var(--bg); margin: 0; display: flex; justify-content: center; align-items: flex-start; min-height: 100vh; color: var(--text-main); }
        .container { width: 100%; max-width: 600px; background: white; padding: 20px; box-sizing: border-box; min-height: 100vh; display: flex; flex-direction: column;}
        
        /* Chế độ Desktop */
        @media(min-width: 650px) {
            body { align-items: center; background: #f7f7f7; }
            .container { border: 2px solid var(--border); border-radius: 24px; box-shadow: 0 4px 0 var(--border); margin: 20px 0; min-height: auto; padding: 30px;}
        }

        .hidden { display: none !important; }
        
        input, select, textarea { width: 100%; padding: 14px 18px; margin-bottom: 15px; border-radius: 16px; border: 2px solid var(--border); background: #f7f7f7; box-sizing: border-box; font-family: 'Nunito'; font-size: 16px; font-weight: 700; color: var(--text-main); transition: 0.2s;}
        input:focus, textarea:focus { outline: none; border-color: var(--blue); background: white; }
        input::placeholder, textarea::placeholder { color: var(--text-muted); font-weight: 500; }
        
        button { background: var(--primary); color: white; font-weight: 800; font-size: 15px; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; border: none; border-radius: 16px; padding: 16px; box-shadow: 0 4px 0 var(--primary-dark); transition: 0.1s; width: 100%; }
        button:active { transform: translateY(4px); box-shadow: 0 0 0 var(--primary-dark); }
        
        .pass-box { position: relative; margin-bottom: 15px; }
        .pass-box input { margin-bottom: 0; padding-right: 45px; }
        .pass-box i { position: absolute; right: 18px; top: 18px; cursor: pointer; color: var(--text-muted); font-size: 18px; }
        
        .main-tabs { display: flex; gap: 8px; margin-bottom: 20px; overflow-x: auto; padding-bottom: 5px; }
        .main-tabs::-webkit-scrollbar { height: 0px; }
        .tab-btn { background: transparent; color: var(--text-muted); flex: 1; padding: 10px 5px; border-radius: 16px; cursor: pointer; border: 2px solid transparent; font-weight: 800; font-size: 11px; box-shadow: none; display: flex; flex-direction: column; align-items: center; gap: 5px; text-transform: none; letter-spacing: 0; min-width: 75px;}
        .tab-btn i { font-size: 20px; }
        .tab-btn.active { background: #ddf4c5; color: var(--primary); border: 2px solid var(--primary); }
        
        .mode-tabs { display: flex; gap: 8px; margin-bottom: 20px; }
        .mode-btn { background: white; color: var(--text-muted); border: 2px solid var(--border); padding: 10px; border-radius: 16px; flex: 1; font-size: 12px; font-weight: 800; cursor: pointer; transition: 0.2s; box-shadow: 0 4px 0 var(--border); text-transform: none;}
        .mode-btn.active { border-color: var(--blue); color: var(--blue); background: #eef8ff; box-shadow: 0 4px 0 #c2e5fb; }
        
        .streak-badge { color: var(--warning); font-weight: 800; font-size: 16px; display: flex; align-items: center; gap: 5px;}
        .streak-badge i { font-size: 20px; }
        
        .flip-card { background-color: transparent; width: 100%; min-height: 280px; perspective: 1000px; margin-bottom: 20px; cursor: pointer; }
        .flip-card-inner { position: relative; width: 100%; height: 100%; text-align: center; transition: transform 0.5s cubic-bezier(0.4, 0.2, 0.2, 1); transform-style: preserve-3d; min-height: 280px; }
        .flip-card.flipped .flip-card-inner { transform: rotateY(180deg); }
        .flip-card-front, .flip-card-back { position: absolute; width: 100%; height: 100%; -webkit-backface-visibility: hidden; backface-visibility: hidden; border-radius: 24px; display:flex; flex-direction:column; justify-content:center; align-items:center; padding:15px; box-sizing:border-box; border: 2px solid var(--border); box-shadow: 0 6px 0 var(--border); background: white;}
        .flip-card-back { border-color: var(--primary); box-shadow: 0 6px 0 var(--primary-dark); transform: rotateY(180deg); }

        .cram-card-front { background: white; color: var(--text-main); position:relative; width:100%; min-height: 200px; border-radius:24px; margin-bottom:20px; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px 15px 60px 15px; box-sizing: border-box; text-align: center; border: 2px solid var(--border); box-shadow: 0 6px 0 var(--border); }

        .opt-btn { background: white; border: 2px solid var(--border); color: var(--text-main); font-size: 14px; padding: 14px; border-radius: 16px; box-shadow: 0 4px 0 var(--border); text-transform: none; font-weight: 700; letter-spacing: 0;}
        .opt-btn:active { transform: translateY(4px); box-shadow: 0 0 0 var(--border); }

        .rank-item { display: flex; justify-content: space-between; align-items: center; padding: 12px; border: 2px solid var(--border); border-radius: 16px; margin-bottom: 10px; }
        .rank-badge { font-size: 11px; padding: 4px 8px; border-radius: 8px; font-weight: 800; text-transform: uppercase;}
        
        .stat-box { background: white; padding: 15px; border-radius: 20px; text-align: center; border: 2px solid var(--border); margin-bottom: 20px; box-shadow: 0 4px 0 var(--border);}
        
        .suggestion-box { position: absolute; width: 100%; background: white; border: 2px solid var(--border); border-radius: 16px; box-shadow: 0 8px 0 var(--border); z-index: 100; display: none; top: 55px; overflow: hidden;}
        .sug-item { padding: 12px 18px; cursor: pointer; border-bottom: 2px solid var(--border); font-weight: 700; color: var(--text-main);}
        .sug-item:hover { background: #f0f0f0; color: var(--blue); }

        .scrollable-list { max-height: 50vh; overflow-y: auto; padding-right: 5px; margin-top: 10px;}
        .scrollable-list::-webkit-scrollbar { width: 6px; }
        .scrollable-list::-webkit-scrollbar-thumb { background: var(--border); border-radius: 8px; }
        
        .word-item { border: 2px solid var(--border); padding: 12px; border-radius: 16px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; transition: 0.2s; background: white;}
        .delete-btn { background: transparent; color: var(--text-muted); width: auto; padding: 8px; margin: 0; box-shadow: none; border-radius: 12px; border: 2px solid transparent;}
        .delete-btn:hover { background: #ffdfe0; color: var(--danger); border-color: var(--danger); }
        .delete-btn:active { transform: scale(0.95); }

        .btn-secondary { background: white; color: var(--blue); border: 2px solid var(--border); box-shadow: 0 4px 0 var(--border); }
        .btn-secondary:active { box-shadow: 0 0 0 var(--border); }

        @media(max-width: 400px) {
            h1 { font-size: 28px !important; }
            h2 { font-size: 22px !important; }
            .stat-box h1 { font-size: 36px !important; }
            .cram-card-front h1 { font-size: 28px !important; }
            .flip-card-front h1 { font-size: 32px !important; }
            #options-cram { grid-template-columns: 1fr !important; } 
        }
    </style>
</head>
<body>

<div id="auth-screen" class="container hidden" style="display: none; justify-content: center;">
    <div style="text-align: center; margin-bottom: 30px;">
        <i class="fa-solid fa-graduation-cap" style="font-size: 55px; color: var(--primary); margin-bottom: 10px;"></i>
        <h2 id="auth-title" style="margin: 0; font-size: 28px; font-weight: 800; color: var(--text-main);">Đăng Nhập</h2>
        <p style="color: var(--text-muted); font-size: 16px; font-weight: 700; margin: 5px 0 0 0;">Chào mừng đến với TOEIC Smart</p>
    </div>
    
    <input type="text" id="auth-user" placeholder="Tên đăng nhập">
    <div class="pass-box">
        <input type="password" id="auth-pass" placeholder="Mật khẩu">
        <i class="fa-solid fa-eye-slash" id="toggle-pwd" onclick="togglePassword()"></i>
    </div>

    <button onclick="handleAuth()" id="auth-btn">Vào học ngay</button>
    <p style="text-align: center; font-size: 15px; margin-top: 25px; font-weight: 700;">
        <span id="auth-toggle-text" style="color: var(--text-muted);">Chưa có tài khoản?</span> 
        <a href="javascript:void(0)" onclick="toggleAuthMode()" id="auth-toggle-link" style="color: var(--blue); text-decoration: none;">Tạo hồ sơ ngay</a>
    </p>
</div>

<div id="app-screen" class="container hidden" style="display: none;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px solid var(--border);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 40px; height: 40px; background: var(--blue); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: white; font-size: 18px; font-weight: 800; border: 2px solid #148cbd;">
                <span id="user-avatar-letter"></span>
            </div>
            <div id="user-streak" class="streak-badge"><i class="fa-solid fa-fire"></i> <span id="streak-count">0</span></div>
        </div>
        <div id="user-controls" style="display:flex; gap:10px;">
            <button onclick="logout()" class="btn-secondary" style="padding: 8px 12px; color: var(--text-muted);"><i class="fa-solid fa-right-from-bracket"></i></button>
        </div>
    </div>

    <div class="main-tabs">
        <button class="tab-btn active" onclick="showTab('dashboard', this)"><i class="fa-solid fa-house"></i>Trang chủ</button>
        <button class="tab-btn" onclick="showTab('add', this)"><i class="fa-solid fa-book-medical"></i>Thêm từ</button>
        <button class="tab-btn" onclick="showTab('quiz', this)"><i class="fa-solid fa-dumbbell"></i>Luyện tập</button>
        <button class="tab-btn" onclick="showTab('leaderboard', this)"><i class="fa-solid fa-shield-cat"></i>Xếp hạng</button>
    </div>

    <div id="tab-dashboard" class="tab-content" style="flex: 1;">
        <div class="stat-box">
            <h3 style="margin:0; color:var(--text-muted); font-size:14px; font-weight:700; text-transform: uppercase;">Kho Từ Vựng</h3>
            <h1 id="dash-total-words" style="margin:5px 0 0 0; color:var(--primary); font-size:40px; font-weight: 800;">0</h1>
        </div>
        <div style="border: 2px solid var(--border); padding: 15px; border-radius: 20px;">
            <p style="margin: 0 0 15px 0; font-size: 15px; font-weight: 800; color: var(--text-main);">Hoạt động 7 ngày qua</p>
            <div style="position: relative; height: 200px; width: 100%;">
                <canvas id="myChart"></canvas>
            </div>
        </div>
    </div>

    <div id="tab-add" class="tab-content hidden" style="flex: 1; display: flex; flex-direction: column;">
        <div style="position: relative; margin-bottom: 10px;">
            <input type="text" id="word" placeholder="Nhập tiếng Anh vào đây..." autocomplete="off" oninput="suggestWords()" onblur="setTimeout(()=>checkDictionary(), 200)" style="margin-bottom:0;">
            <div id="suggestions" class="suggestion-box"></div>
        </div>
        <div style="display: flex; gap: 10px;">
            <input type="text" id="pos" placeholder="Loại (n, v..)">
            <input type="text" id="ipa" placeholder="Phiên âm">
        </div>
        <input type="text" id="meaning" placeholder="Nghĩa tiếng Việt">
        <input type="url" id="image_url" placeholder="Link ảnh minh họa (tùy chọn)">
        <textarea id="example" placeholder="Câu ví dụ ứng dụng..." rows="2"></textarea>
        <button onclick="addWord()"><i class="fa-solid fa-check"></i> Lưu vào kho</button>
        
        <div id="history-area" style="margin-top: 20px; flex: 1; display: flex; flex-direction: column;">
            <h4 style="margin: 0; color: var(--text-main); font-size: 16px; font-weight: 800;">Từ vựng của bạn</h4>
            <div id="history-list" class="scrollable-list"></div>
        </div>
    </div>

    <div id="tab-quiz" class="tab-content hidden" style="flex: 1;">
        <div style="background: white; padding: 12px 15px; border-radius: 16px; margin-bottom: 15px; display: flex; gap: 10px; align-items: center; border: 2px solid var(--border);">
            <label style="margin:0; font-weight:800; color:var(--text-main); flex-shrink:0; font-size: 14px;"><i class="fa-solid fa-calendar-day" style="color:var(--blue);"></i> Ngày:</label>
            <input type="date" id="quiz-date" value="<?php echo date('Y-m-d'); ?>" style="margin: 0; flex:1; border:none; background:transparent; box-shadow:none; padding:0; font-size: 14px;">
        </div>

        <p style="font-size: 14px; font-weight: 800; margin:0 0 10px 0; color: var(--text-main);">Chế độ:</p>
        <div class="mode-tabs">
            <button class="mode-btn active" id="btn-mode-cram" onclick="setMode('cramming', this)"><i class="fa-solid fa-list-check" style="font-size:20px; margin-bottom:5px;"></i><br>Trắc nghiệm</button>
            <button class="mode-btn" id="btn-mode-flash" onclick="setMode('flashcard', this)"><i class="fa-regular fa-images" style="font-size:20px; margin-bottom:5px;"></i><br>Lật thẻ</button>
            <button class="mode-btn" id="btn-mode-dict" onclick="setMode('dictation', this)"><i class="fa-solid fa-ear-listen" style="font-size:20px; margin-bottom:5px;"></i><br>Nghe viết</button>
        </div>
        
        <button onclick="startLearning()" style="margin-bottom: 20px;">Bắt đầu ngay</button>

        <div id="area-cramming" class="learn-area hidden">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <h3 style="margin:0; font-size:16px; font-weight:800;">Chọn nghĩa đúng</h3>
                <div id="q-count-cram" style="font-size:13px; font-weight:700; color:var(--blue);"></div>
            </div>
            <div class="cram-card-front">
                <img id="q-img-cram" style="width: 100%; max-height: 120px; object-fit: cover; display: none; margin-bottom: 10px; border-radius: 12px;">
                <h1 id="q-word-cram" style="margin:0; font-size:32px; color: var(--blue);"></h1>
                <p id="q-ipa-cram" style="margin:5px 0 0 0; color:var(--text-muted); font-size: 16px; font-weight:700;"></p>
                <p id="q-ex-cram" style="margin:10px 0 0 0; font-size:14px; font-style:italic; font-weight:600; color:var(--text-main); display:none;"></p>
                <button onclick="playAudio(window.lastWord)" style="position:absolute; bottom:-20px; left: 50%; transform: translateX(-50%); background:var(--blue); box-shadow: 0 4px 0 #148cbd; color:white; width:45px; height:45px; border-radius:14px; display:flex; align-items:center; justify-content:center; padding:0; font-size:18px;"><i class="fa-solid fa-volume-high"></i></button>
            </div>
            <div id="options-cram" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 25px;"></div>
        </div>

        <div id="area-flashcard" class="learn-area hidden">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <h3 style="margin:0; font-size:16px; font-weight:800;">Ghi nhớ từ vựng</h3>
                <div id="q-count-flash" style="font-size:13px; font-weight:700; color:var(--blue);"></div>
            </div>
            <div class="flip-card" onclick="this.classList.toggle('flipped')">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <img id="f-img-front" style="width: 100%; max-height: 120px; object-fit: cover; display: none; margin-bottom: 10px; border-radius: 12px;">
                        <h1 id="f-word" style="margin:0; font-size:32px; color: var(--primary);"></h1>
                        <p id="f-ipa" style="margin:5px 0 0 0; font-size:16px; color: var(--text-muted); font-weight:700;"></p>
                        <p id="f-ex-front" style="margin:10px 0 0 0; font-size:14px; font-weight:600; display:none;"></p>
                    </div>
                    <div class="flip-card-back">
                        <h2 id="f-meaning" style="margin:0; font-size:26px;"></h2>
                        <span id="f-pos" style="background:#f1f5f9; padding:6px 12px; border-radius:10px; font-size:13px; margin-top:15px; font-weight:800; color: var(--text-muted);"></span>
                    </div>
                </div>
            </div>
            <div style="display:flex; gap:10px;">
                <button onclick="nextFlashcard(false)" class="btn-secondary" style="color:var(--danger); border-color:var(--border);">Học lại</button>
                <button onclick="nextFlashcard(true)" style="background:var(--blue); box-shadow: 0 4px 0 #148cbd;">Đã nhớ</button>
            </div>
        </div>

        <div id="area-dictation" class="learn-area hidden">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h3 style="margin:0; font-size:16px; font-weight:800;">Nghe và gõ lại</h3>
                <div id="q-count-dict" style="font-size:13px; font-weight:700; color:var(--blue);"></div>
            </div>
            <div style="text-align:center; padding:30px 15px; background:white; border-radius:24px; border:2px solid var(--border); box-shadow:0 6px 0 var(--border); margin-bottom:20px;">
                <button onclick="playAudio(window.lastWord)" style="width:70px; height:70px; border-radius:20px; font-size:30px; padding:0; background:var(--blue); box-shadow: 0 6px 0 #148cbd; margin-bottom:15px; display:inline-flex; align-items:center; justify-content:center;"><i class="fa-solid fa-volume-high"></i></button>
                <p style="margin:0; color:var(--text-muted); font-size:14px; font-weight:700;">Nhấn để nghe lại</p>
            </div>
            <input type="text" id="dict-input" placeholder="Gõ tiếng Anh..." style="text-align:center; font-size:18px; font-weight:800; letter-spacing:1px; margin-bottom:15px;">
            <button onclick="checkDictation()">Kiểm tra</button>
        </div>

        <div id="quiz-empty" style="text-align: center; padding: 30px 15px; border: 2px dashed var(--border); border-radius: 24px; margin-top:10px;">
            <div style="background: #eef8ff; width: 80px; height: 80px; border-radius: 50%; display: inline-flex; justify-content: center; align-items: center; margin-bottom: 15px;">
                <i class="fa-solid fa-rocket" style="font-size: 35px; color: var(--blue);"></i>
            </div>
            <h3 style="margin:0 0 10px 0; color:var(--text-main); font-weight:800; font-size: 18px;">Bạn đã sẵn sàng?</h3>
            <p style="color: var(--text-muted); font-weight:600; margin:0; font-size: 14px;">Chọn ngày và nhấn Bắt đầu để vào bài học!</p>
        </div>
    </div>

    <div id="tab-leaderboard" class="tab-content hidden" style="flex: 1; display: flex; flex-direction: column;">
        <div style="background: var(--warning); color: white; padding: 20px; border-radius: 24px; text-align: center; margin-bottom: 15px; box-shadow: 0 6px 0 #e5b400;">
            <i class="fa-solid fa-ranking-star" style="font-size: 40px; margin-bottom: 10px;"></i>
            <h2 style="margin:0; font-weight:800; font-size: 20px; text-transform:uppercase; letter-spacing:1px;">Bảng Xếp Hạng</h2>
        </div>
        <div id="leaderboard-list" class="scrollable-list" style="flex: 1; max-height: 60vh;"></div>
    </div>
</div>

<script>
let isLoginMode = true;
let currentUser = null;
let currentMode = 'cramming'; 
let reviewQueue = [];
let originalSessionWords = [];
let chartInstance = null;
let typingTimer;
const audioCtx = new (window.AudioContext || window.webkitAudioContext)();

window.onload = async function() {
    document.getElementById('auth-screen').style.display = 'none';
    document.getElementById('app-screen').style.display = 'none';

    try {
        const res = await fetch('api.php?action=check_session');
        const data = await res.json();
        if (data.status === 'logged_in') { currentUser = data.user; showAppScreen(); } 
        else { showAuthScreen(); }
    } catch(e) { showAuthScreen(); }
};

function showAuthScreen() {
    document.getElementById('app-screen').style.display = 'none';
    document.getElementById('auth-screen').style.display = 'flex';
    document.getElementById('auth-screen').style.flexDirection = 'column';
    document.getElementById('auth-screen').classList.remove('hidden');
}

function showAppScreen() {
    document.getElementById('auth-screen').style.display = 'none';
    document.getElementById('app-screen').style.display = 'flex';
    document.getElementById('app-screen').style.flexDirection = 'column';
    document.getElementById('app-screen').classList.remove('hidden');
    
    document.getElementById('user-avatar-letter').innerText = currentUser.username.charAt(0).toUpperCase();
    
    if(currentUser.role === 'admin' && !document.getElementById('btn-go-admin')) {
        let btn = document.createElement('a');
        btn.href = 'admin.php'; btn.id = 'btn-go-admin';
        btn.innerHTML = '<button class="btn-secondary" style="padding:8px 12px; color:#ff4b4b;"><i class="fa-solid fa-shield"></i></button>';
        document.getElementById('user-controls').prepend(btn);
    }
    fetchStreak();
    showTab('dashboard', document.querySelector('.tab-btn'));
    loadHistory();
}

function showTab(tab, element) {
    document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
    document.querySelectorAll('.main-tabs .tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.remove('hidden');
    if(element) element.classList.add('active');

    if(tab === 'dashboard') loadDashboard();
    if(tab === 'leaderboard') loadLeaderboard();
    if(tab === 'add') loadHistory();
}

function setMode(mode, element) {
    currentMode = mode;
    document.querySelectorAll('.mode-btn').forEach(b => b.classList.remove('active'));
    element.classList.add('active');
}

function playFeedback(type) {
    if (!audioCtx) return;
    if (audioCtx.state === 'suspended') audioCtx.resume();
    const osc = audioCtx.createOscillator();
    const gain = audioCtx.createGain();
    osc.connect(gain); gain.connect(audioCtx.destination);

    if (type === 'correct') {
        osc.type = 'sine';
        osc.frequency.setValueAtTime(523.25, audioCtx.currentTime); 
        osc.frequency.exponentialRampToValueAtTime(880, audioCtx.currentTime + 0.1); 
        gain.gain.setValueAtTime(0.3, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.3);
        osc.start(audioCtx.currentTime); osc.stop(audioCtx.currentTime + 0.3);
    } else {
        osc.type = 'sawtooth';
        osc.frequency.setValueAtTime(150, audioCtx.currentTime); 
        osc.frequency.exponentialRampToValueAtTime(100, audioCtx.currentTime + 0.2);
        gain.gain.setValueAtTime(0.2, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.2);
        osc.start(audioCtx.currentTime); osc.stop(audioCtx.currentTime + 0.2);
    }
}

function playAudio(word) {
    if ('speechSynthesis' in window) {
        let u = new SpeechSynthesisUtterance(word);
        u.lang = 'en-US'; window.speechSynthesis.speak(u);
    }
}

function togglePassword() {
    let p = document.getElementById('auth-pass'), i = document.getElementById('toggle-pwd');
    if (p.type === 'password') { p.type = 'text'; i.classList.replace('fa-eye-slash', 'fa-eye'); } 
    else { p.type = 'password'; i.classList.replace('fa-eye', 'fa-eye-slash'); }
}

function toggleAuthMode() {
    isLoginMode = !isLoginMode;
    document.getElementById('auth-title').innerText = isLoginMode ? "Đăng Nhập" : "Tạo Tài Khoản";
    document.getElementById('auth-btn').innerText = isLoginMode ? "Vào học ngay" : "Tạo hồ sơ";
    document.getElementById('auth-toggle-text').innerText = isLoginMode ? "Chưa có tài khoản?" : "Đã có tài khoản?";
    document.getElementById('auth-toggle-link').innerText = isLoginMode ? "Tạo hồ sơ ngay" : "Đăng nhập ngay";
}

async function handleAuth() {
    let user = document.getElementById('auth-user').value, pass = document.getElementById('auth-pass').value;
    if(!user || !pass) return alert("Điền đủ thông tin!");
    let res = await fetch('api.php', { method:'POST', body: JSON.stringify({action: isLoginMode?'login':'register', username:user, password:pass}) });
    let data = await res.json();
    if(data.status === 'success') {
        if(isLoginMode) { currentUser = data.user; showAppScreen(); } 
        else { alert("Đăng ký thành công!"); document.getElementById('auth-user').value=""; document.getElementById('auth-pass').value=""; toggleAuthMode(); }
    } else alert(data.message);
}

async function logout() { await fetch('api.php?action=logout'); location.reload(); }

async function loadDashboard() {
    try {
        let res = await fetch('api.php?action=personal_stats');
        let data = await res.json();
        
        if (data.status === 'success') {
            document.getElementById('dash-total-words').innerText = data.total_words;
            
            if (typeof Chart !== 'undefined') {
                if(chartInstance) chartInstance.destroy();
                chartInstance = new Chart(document.getElementById('myChart').getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: data.chart.map(d => d.date.slice(5)), 
                        datasets: [{ label: 'Từ vựng mới', data: data.chart.map(d => d.count), backgroundColor: '#58cc02', borderRadius: 8 }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
                });
            }
        }
    } catch(e) { console.error("Lỗi Dashboard: ", e); }
}

function getBadgeHTML(streak) {
    if(streak >= 30) return '<span class="rank-badge" style="background:#fff4cc; color:#d97706; border: 2px solid #fde68a;">Vàng</span>';
    if(streak >= 7) return '<span class="rank-badge" style="background:#f1f5f9; color:#475569; border: 2px solid #e2e8f0;">Bạc</span>';
    if(streak >= 3) return '<span class="rank-badge" style="background:#ffedd5; color:#9a3412; border: 2px solid #fed7aa;">Đồng</span>';
    return '<span class="rank-badge" style="background:#dcfce7; color:#166534; border: 2px solid #bbf7d0;">Mới</span>';
}

async function loadLeaderboard() {
    try {
        let res = await fetch('api.php?action=leaderboard');
        let data = await res.json();
        if (data.status === 'success') {
            let html = '';
            data.data.forEach((u, idx) => {
                let medalColor = idx===0 ? '#ffc800' : (idx===1 ? '#94a3b8' : (idx===2 ? '#b45309' : '#e5e7eb'));
                let num = idx < 3 ? ['1','2','3'][idx] : idx+1;
                html += `<div class="rank-item">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="font-size:16px; font-weight:900; width:35px; height:35px; background:${medalColor}; color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; box-shadow: 0 3px 0 rgba(0,0,0,0.1); flex-shrink:0;">${num}</div>
                        <div><strong style="font-size:15px; color:var(--text-main);">${u.username}</strong><br><span style="font-size:12px; color:var(--text-muted); font-weight:700;">${u.total_words} từ vựng</span></div>
                    </div>
                    <div style="text-align:right;">${getBadgeHTML(u.streak)}<br><small style="color:var(--warning); font-weight:800; font-size:13px; display:inline-block; margin-top:5px;">${u.streak} <i class="fa-solid fa-fire"></i></small></div>
                </div>`;
            });
            document.getElementById('leaderboard-list').innerHTML = html;
        }
    } catch(e) {}
}

function suggestWords() {
    clearTimeout(typingTimer);
    let val = document.getElementById('word').value.trim();
    if(val.length < 2) { document.getElementById('suggestions').style.display = 'none'; return; }
    typingTimer = setTimeout(async () => {
        try {
            let res = await fetch(`https://api.datamuse.com/sug?s=${val}`);
            let data = await res.json();
            if(data.length > 0) {
                let h = ''; data.slice(0, 5).forEach(i => h += `<div class="sug-item" onclick="document.getElementById('word').value='${i.word}'; document.getElementById('suggestions').style.display='none'; checkDictionary();">${i.word}</div>`);
                document.getElementById('suggestions').innerHTML = h; document.getElementById('suggestions').style.display = 'block';
            }
        } catch(e) {}
    }, 400); 
}

async function checkDictionary() {
    let val = document.getElementById('word').value.trim();
    document.getElementById('suggestions').style.display = 'none';
    if(!val) return;
    try {
        let res = await fetch(`https://api.dictionaryapi.dev/api/v2/entries/en/${val}`);
        if(res.ok) {
            let d = await res.json();
            let phonetic = d[0].phonetics?.find(x => x.text)?.text || d[0].phonetic || '';
            let pos = d[0].meanings?.[0]?.partOfSpeech || '';
            if(pos==='noun') pos='n'; else if(pos==='verb') pos='v'; else if(pos==='adjective') pos='adj';
            if(phonetic && !document.getElementById('ipa').value) document.getElementById('ipa').value = phonetic;
            if(pos && !document.getElementById('pos').value) document.getElementById('pos').value = pos;
        }
    } catch(e) {}
}

async function addWord() {
    let payload = { action:'add', word:document.getElementById('word').value, pos:document.getElementById('pos').value, phonetics:document.getElementById('ipa').value, meaning:document.getElementById('meaning').value, image_url:document.getElementById('image_url').value, example:document.getElementById('example').value };
    if(!payload.word || !payload.meaning) return alert("Vui lòng điền Từ và Nghĩa.");
    await fetch('api.php', { method:'POST', body:JSON.stringify(payload) });
    document.querySelectorAll('#tab-add input[type=text], #tab-add input[type=url], #tab-add textarea').forEach(i => i.value="");
    loadHistory(); 
    loadDashboard(); 
}

async function deleteWord(id, word) {
    if(confirm(`Bạn có chắc muốn xóa từ "${word}" không?`)) {
        await fetch('api.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ action: 'delete_word', word_id: id }) });
        loadHistory(); 
        loadDashboard(); 
    }
}

async function loadHistory() {
    const res = await fetch('api.php?action=list');
    const data = await res.json();
    let html = "";
    data.forEach(i => {
        let posHtml = i.part_of_speech ? `<span style="font-size:11px; color:var(--text-main); border:2px solid var(--border); padding:2px 6px; border-radius:6px; font-weight:800; margin-left:5px;">${i.part_of_speech}</span>` : '';
        let ipaHtml = i.phonetics ? `<span style="font-size:13px; color:var(--text-muted); font-weight:700; margin-left:5px;">${i.phonetics}</span>` : '';
        let exHtml = i.example_sentence ? `<div style="font-size:13px; color:var(--text-muted); font-style:italic; margin-top:5px; font-weight:600;">"${i.example_sentence}"</div>` : '';
        
        html += `<div class="word-item">
                    <div style="flex: 1;">
                        <div style="display:flex; align-items:center; flex-wrap:wrap; gap:3px;">
                            <strong style="font-size:18px; color: var(--primary); font-weight:900;">${i.word}</strong> 
                            ${posHtml} ${ipaHtml}
                        </div>
                        <div style="color:var(--text-main); font-size:15px; font-weight:700; margin-top:3px;">${i.meaning}</div>
                        ${exHtml}
                    </div>
                    <button class="delete-btn" onclick="deleteWord(${i.id}, '${i.word}')"><i class="fa-solid fa-trash-can" style="font-size:18px;"></i></button>
                 </div>`;
    });
    document.getElementById('history-list').innerHTML = html || "<p style='color:var(--text-muted); text-align:center; font-weight:700;'>Bạn chưa có từ nào trong kho.</p>";
}

async function fetchStreak() {
    let res = await fetch('api.php?action=get_streak');
    let data = await res.json();
    document.getElementById('streak-count').innerText = data.streak;
}

async function startLearning() {
    let date = document.getElementById('quiz-date').value;
    let res = await fetch(`api.php?action=quiz_session&date=${date}`);
    let data = await res.json();
    
    if(data.error) {
        document.getElementById('quiz-empty').innerHTML = `<div style="background: #ffdfe0; width: 80px; height: 80px; border-radius: 50%; display: inline-flex; justify-content: center; align-items: center; margin-bottom: 15px;"><i class="fa-solid fa-face-frown" style="font-size: 40px; color: var(--danger);"></i></div><br><h3 style="margin:0 0 5px 0; color:var(--text-main); font-weight:800; font-size: 18px;">Chưa có dữ liệu</h3><p style="font-weight:700; color:var(--text-muted); font-size:14px; margin:0;">${data.error}</p>`;
        return;
    }
    
    originalSessionWords = JSON.parse(JSON.stringify(data.data));
    reviewQueue = data.data.sort(() => Math.random() - 0.5);
    
    document.getElementById('quiz-empty').classList.add('hidden');
    document.querySelectorAll('.learn-area').forEach(a => a.classList.add('hidden'));
    
    if(currentMode === 'cramming') { document.getElementById('area-cramming').classList.remove('hidden'); nextCramming(); }
    else if(currentMode === 'flashcard') { document.getElementById('area-flashcard').classList.remove('hidden'); nextFlashcard(); }
    else if(currentMode === 'dictation') { document.getElementById('area-dictation').classList.remove('hidden'); nextDictation(); }
}

async function finishLearning() {
    document.querySelectorAll('.learn-area').forEach(a => a.classList.add('hidden'));
    let box = document.getElementById('quiz-empty');
    box.classList.remove('hidden');
    
    let summaryHtml = `
        <div style="background:var(--warning); color:white; padding:8px 16px; border-radius:16px; display:inline-block; font-weight:900; font-size:20px; margin-bottom:15px; box-shadow: 0 4px 0 #e5b400;">+1 <i class="fa-solid fa-fire"></i></div>
        <h3 style="color: var(--text-main); margin: 0 0 5px 0; font-size:20px; font-weight:800;">Bài học hoàn tất!</h3>
        <p style="color: var(--text-muted); font-size: 14px; font-weight:700; margin-bottom: 15px;">Bạn đã xuất sắc ôn lại các từ sau:</p>
        <div class="scrollable-list" style="text-align: left; background: white; padding: 15px; border-radius: 20px; border: 2px solid var(--border);">
    `;
    
    originalSessionWords.forEach(item => {
        const w = item.word_data;
        summaryHtml += `
            <div style="border-bottom: 2px solid var(--border); padding: 10px 0; display: flex; justify-content: space-between; align-items: center;">
                <div><strong style="color: var(--primary); font-size: 15px; font-weight:900;">${w.word}</strong></div>
                <span style="color: var(--text-main); font-size: 14px; font-weight:700;">${w.meaning}</span>
            </div>
        `;
    });
    
    summaryHtml += `</div>
        <button onclick="document.getElementById('quiz-empty').innerHTML='<div style=\\'background: #eef8ff; width: 80px; height: 80px; border-radius: 50%; display: inline-flex; justify-content: center; align-items: center; margin-bottom: 15px;\\'><i class=\\'fa-solid fa-rocket\\' style=\\'font-size: 35px; color: var(--blue);\\'></i></div><h3 style=\\'margin:0 0 10px 0; color:var(--text-main); font-weight:800; font-size:18px;\\'>Bạn đã sẵn sàng?</h3><p style=\\'color: var(--text-muted); font-weight:600; margin:0; font-size:14px;\\'>Chọn ngày phía trên và nhấn Bắt đầu để vào bài học nhé!</p>';" 
                style="margin-top: 20px;">Tiếp tục học</button>
    `;
    box.innerHTML = summaryHtml;
    
    let res = await fetch('api.php', { method: 'POST', body: JSON.stringify({action: 'update_streak'}) });
    let data = await res.json();
    document.getElementById('streak-count').innerText = data.streak;
    loadDashboard(); 
}

function nextCramming() {
    if(reviewQueue.length === 0) return finishLearning();
    document.getElementById('q-count-cram').innerText = `${originalSessionWords.length - reviewQueue.length + 1} / ${originalSessionWords.length}`;
    
    let current = reviewQueue.shift();
    let wData = current.word_data;
    window.lastWord = wData.word;
    
    document.getElementById('q-word-cram').innerText = wData.word;
    document.getElementById('q-ipa-cram').innerText = wData.phonetics;
    
    let imgCram = document.getElementById('q-img-cram');
    if(wData.image_url) { imgCram.src = wData.image_url; imgCram.style.display = 'block'; } else { imgCram.style.display = 'none'; }
    
    let exCram = document.getElementById('q-ex-cram');
    if(wData.example_sentence) { exCram.innerText = '"' + wData.example_sentence + '"'; exCram.style.display = 'block'; } else { exCram.style.display = 'none'; }
    
    let opts = [...current.distractors, wData.meaning].sort(() => Math.random() - 0.5);
    let html = "";
    opts.forEach(o => {
        html += `<button class="opt-btn" onclick="checkCramming(this, '${o}', '${wData.meaning}', ${JSON.stringify(current).replace(/"/g, '&quot;')})">${o}</button>`;
    });
    document.getElementById('options-cram').innerHTML = html;
    playAudio(window.lastWord);
}

function checkCramming(btn, selected, correct, originalObj) {
    document.querySelectorAll('#options-cram button').forEach(b => b.disabled = true);
    if(selected === correct) {
        btn.style.background = "#d7ffb8"; btn.style.borderColor = "var(--primary)"; btn.style.color = "var(--primary-dark)";
        playFeedback('correct'); setTimeout(nextCramming, 800);
    } else {
        btn.style.background = "#ffdfe0"; btn.style.borderColor = "var(--danger)"; btn.style.color = "#ea2b2b";
        playFeedback('wrong');
        document.querySelectorAll('#options-cram button').forEach(b => { if(b.innerText === correct) { b.style.background = "#d7ffb8"; b.style.borderColor = "var(--primary)"; b.style.color = "var(--primary-dark)"; } });
        reviewQueue.push(originalObj); setTimeout(nextCramming, 1500);
    }
}

function nextFlashcard(knewIt) {
    if(knewIt === false && window.currentFlashObj) reviewQueue.push(window.currentFlashObj);
    if(reviewQueue.length === 0) return finishLearning();
    document.getElementById('q-count-flash').innerText = `Còn lại: ${reviewQueue.length} thẻ`;
    
    let current = reviewQueue.shift();
    let wData = current.word_data;
    window.currentFlashObj = current;
    document.querySelector('.flip-card').classList.remove('flipped');
    
    setTimeout(() => {
        let imgFlash = document.getElementById('f-img-front');
        if(wData.image_url) { imgFlash.src = wData.image_url; imgFlash.style.display = 'block'; } else { imgFlash.style.display = 'none'; }
        
        let exFlash = document.getElementById('f-ex-front');
        if(wData.example_sentence) { exFlash.innerText = '"' + wData.example_sentence + '"'; exFlash.style.display = 'block'; } else { exFlash.style.display = 'none'; }

        document.getElementById('f-word').innerText = wData.word;
        document.getElementById('f-ipa').innerText = wData.phonetics;
        document.getElementById('f-meaning').innerText = wData.meaning;
        document.getElementById('f-pos').innerText = wData.part_of_speech || 'Từ vựng';
        playAudio(wData.word);
    }, 200); 
}

function nextDictation() {
    if(reviewQueue.length === 0) return finishLearning();
    document.getElementById('q-count-dict').innerText = `Còn lại: ${reviewQueue.length}`;
    
    let current = reviewQueue.shift();
    window.currentDictObj = current;
    window.lastWord = current.word_data.word;
    document.getElementById('dict-input').value = "";
    document.getElementById('dict-input').focus();
    playAudio(window.lastWord);
}

function checkDictation() {
    let answer = document.getElementById('dict-input').value.trim().toLowerCase();
    let correct = window.lastWord.toLowerCase();
    
    if(answer === correct) {
        playFeedback('correct');
        document.getElementById('dict-input').style.background = "#d7ffb8";
        document.getElementById('dict-input').style.borderColor = "var(--primary)";
        setTimeout(() => { 
            document.getElementById('dict-input').style.background = "#f7f7f7"; 
            document.getElementById('dict-input').style.borderColor = "var(--border)"; 
            nextDictation(); 
        }, 800);
    } else {
        playFeedback('wrong');
        document.getElementById('dict-input').style.background = "#ffdfe0";
        document.getElementById('dict-input').style.borderColor = "var(--danger)";
        alert(`Sai rồi! Đáp án đúng là: ${window.lastWord} (${window.currentDictObj.word_data.meaning})`);
        document.getElementById('dict-input').style.background = "#f7f7f7";
        document.getElementById('dict-input').style.borderColor = "var(--border)";
        reviewQueue.push(window.currentDictObj); 
        nextDictation();
    }
}
document.getElementById('dict-input').addEventListener('keypress', function(e) { if(e.key === 'Enter') checkDictation(); });

</script>
</body>
</html>