<?php
session_start();
// Chặn nếu không phải admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: index.php"); 
    exit; 
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Quản Trị Hệ Thống - TOEIC Smart</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { 
            --primary: #58cc02; --primary-dark: #46a302; 
            --bg: #ffffff; --text-main: #3c3c3c; --text-muted: #afafaf; 
            --border: #e5e5e5; --danger: #ff4b4b; --danger-dark: #ea2b2b;
            --warning: #ffc800; --warning-dark: #e5b400;
            --blue: #1cb0f6; --blue-dark: #148cbd;
        }
        body { font-family: 'Nunito', sans-serif; background: var(--bg); margin: 0; padding: 0; color: var(--text-main); display: flex; justify-content: center; align-items: flex-start; min-height: 100vh;}
        
        .admin-container { width: 100%; max-width: 1000px; padding: 15px; border: none; border-radius: 0; box-shadow: none; margin-bottom: 0; background: white; min-height: 100vh; box-sizing: border-box;}
        
        @media(min-width: 768px) {
            body { padding: 20px; background: #f7f7f7; }
            .admin-container { padding: 30px; border: 2px solid var(--border); border-radius: 24px; box-shadow: 0 6px 0 var(--border); margin-bottom: 40px; min-height: auto;}
        }

        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 20px; text-align: center; border: 2px solid var(--border); box-shadow: 0 4px 0 var(--border); }
        .stat-card h2 { margin: 0 0 5px 0; color: var(--blue); font-size: 36px; font-weight: 900;}
        .stat-card p { margin: 0; color: var(--text-muted); font-weight: 700; text-transform: uppercase; font-size: 13px;}
        
        .chart-container { background: white; border: 2px solid var(--border); padding: 15px; border-radius: 20px; margin-bottom: 30px; box-shadow: 0 4px 0 var(--border); }
        
        .table-responsive { overflow-x: auto; margin-bottom: 30px; border-radius: 20px; border: 2px solid var(--border); }
        table { width: 100%; border-collapse: separate; border-spacing: 0; min-width: 600px; }
        th, td { padding: 15px 12px; text-align: left; border-bottom: 2px solid var(--border); }
        th { background: #f7f7f7; color: var(--text-muted); font-weight: 800; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;}
        tr:last-child td { border-bottom: none; }
        
        .btn { padding: 12px 15px; border-radius: 16px; border: none; cursor: pointer; font-size: 13px; font-weight: 800; color: white; transition: 0.1s; text-decoration: none; display: inline-block; text-transform: uppercase; letter-spacing: 0.5px; text-align: center;}
        .btn:active { transform: translateY(4px); box-shadow: 0 0 0 transparent !important; }
        
        .btn-green { background: var(--primary); box-shadow: 0 4px 0 var(--primary-dark); }
        .btn-blue { background: var(--blue); box-shadow: 0 4px 0 var(--blue-dark); }
        .btn-warning { background: var(--warning); box-shadow: 0 4px 0 var(--warning-dark); color: #fff;}
        .btn-danger { background: var(--danger); box-shadow: 0 4px 0 var(--danger-dark); }
        .btn-gray { background: #e5e7eb; box-shadow: 0 4px 0 #d1d5db; color: #4b5563; }
        
        .action-box { border: 2px dashed var(--border); background: #fdfdfd; padding: 20px; border-radius: 20px; margin-top: 20px; }
        
        .badge { padding: 6px 10px; border-radius: 12px; font-weight: 800; font-size: 11px; text-transform: uppercase; border: 2px solid; white-space: nowrap;}
        .badge-admin { background: #ffdfe0; color: var(--danger); border-color: #ffb3b8; }
        .badge-user { background: #f7f7f7; color: var(--text-muted); border-color: var(--border); }

        /* Modal Thêm/Sửa User */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 1000; opacity: 0; pointer-events: none; transition: 0.3s; padding: 15px; box-sizing: border-box;}
        .modal-overlay.active { opacity: 1; pointer-events: auto; }
        .modal-content { background: white; width: 100%; max-width: 400px; border-radius: 24px; padding: 25px; border: 2px solid var(--border); box-shadow: 0 8px 0 var(--border); transform: translateY(50px); transition: 0.3s; box-sizing: border-box; }
        .modal-overlay.active .modal-content { transform: translateY(0); }
        
        .modal-content input, .modal-content select { width: 100%; padding: 14px 15px; margin-bottom: 15px; border-radius: 16px; border: 2px solid var(--border); background: #f7f7f7; box-sizing: border-box; font-family: 'Nunito'; font-size: 15px; font-weight: 700; color: var(--text-main); outline: none;}
        .modal-content input:focus, .modal-content select:focus { border-color: var(--blue); background: white; }

        @media(max-width: 600px) {
            .header-controls { flex-direction: column; gap: 15px; align-items: flex-start !important; }
            .header-controls a { width: 100%; }
            .user-management-header { flex-direction: column; gap: 15px; align-items: flex-start !important;}
            .user-management-header button { width: 100%; }
            .action-box div { flex-direction: column; }
            .action-box button { width: 100%; }
        }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="header-controls" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 2px solid var(--border); padding-bottom: 15px;">
        <h2 style="margin: 0; color: var(--text-main); font-weight: 900; font-size: 24px;"><i class="fa-solid fa-shield-cat" style="color: var(--blue);"></i> Admin Dashboard</h2>
        <a href="index.php" class="btn btn-blue"><i class="fa-solid fa-house"></i> Về App Học</a>
    </div>
    
    <div class="stat-grid">
        <div class="stat-card">
            <h2 id="total-users">0</h2><p>Tài khoản</p>
        </div>
        <div class="stat-card">
            <h2 id="total-words">0</h2><p>Từ vựng toàn hệ thống</p>
        </div>
    </div>

    <div class="chart-container">
        <h3 style="margin-top: 0; margin-bottom: 15px; color: var(--text-main); font-size: 16px; font-weight: 800;"><i class="fa-solid fa-chart-line" style="color: var(--primary);"></i> Từ vựng thêm mới (7 ngày qua)</h3>
        <div style="position: relative; height: 150px; width: 100%;">
            <canvas id="vocabChart"></canvas>
        </div>
    </div>

    <div class="user-management-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h3 style="color: var(--text-main); font-size: 18px; font-weight: 800; margin: 0;"><i class="fa-solid fa-users-gear" style="color: var(--warning);"></i> Quản Lý Người Dùng</h3>
        <button class="btn btn-green" onclick="openUserModal()"><i class="fa-solid fa-user-plus"></i> Thêm Mới</button>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên Đăng Nhập</th>
                    <th>Vai trò</th>
                    <th>Ngày tham gia</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody id="user-list"></tbody>
        </table>
    </div>

    <div class="action-box">
        <h3 style="color: var(--danger); margin-top:0; font-weight: 800; font-size: 18px;"><i class="fa-solid fa-broom"></i> Dọn Dẹp Server</h3>
        <p style="font-size: 14px; color: var(--text-muted); font-weight: 600; margin-bottom: 20px;">Xóa vĩnh viễn dữ liệu rác để tối ưu tốc độ cho ứng dụng.</p>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button class="btn btn-warning" onclick="cleanupJunkVocab()"><i class="fa-solid fa-eraser"></i> Xóa Từ vựng rác</button>
            <button class="btn btn-danger" onclick="cleanupInactiveUsers()"><i class="fa-solid fa-user-slash"></i> Xóa User nghỉ > 30 ngày</button>
        </div>
    </div>
</div>

<div id="userModal" class="modal-overlay">
    <div class="modal-content">
        <h2 id="modal-title" style="margin-top: 0; color: var(--text-main); font-weight: 900; font-size: 22px;">Thêm Người Dùng</h2>
        <input type="hidden" id="modal-id">
        <label style="font-weight: 800; font-size: 13px; color: var(--text-muted); text-transform: uppercase;">Tên đăng nhập</label>
        <input type="text" id="modal-username" placeholder="Nhập tên đăng nhập">
        
        <label style="font-weight: 800; font-size: 13px; color: var(--text-muted); text-transform: uppercase;">Mật khẩu</label>
        <input type="password" id="modal-password" placeholder="Nhập mật khẩu">
        <p id="modal-pass-hint" style="font-size: 11px; color: var(--warning); margin: -10px 0 15px 0; display: none; font-weight: 700;">(Bỏ trống nếu không muốn đổi mật khẩu)</p>

        <label style="font-weight: 800; font-size: 13px; color: var(--text-muted); text-transform: uppercase;">Vai trò</label>
        <select id="modal-role">
            <option value="user">Học viên (User)</option>
            <option value="admin">Quản trị viên (Admin)</option>
        </select>

        <div style="display: flex; gap: 10px; margin-top: 15px;">
            <button class="btn btn-gray" style="flex: 1;" onclick="closeUserModal()">Hủy</button>
            <button class="btn btn-blue" style="flex: 1;" onclick="saveUser()"><i class="fa-solid fa-floppy-disk"></i> Lưu</button>
        </div>
    </div>
</div>

<script>
    let chartInstance = null;

    async function initAdmin() {
        const resStats = await fetch('api.php?action=admin_stats');
        const stats = await resStats.json();
        
        document.getElementById('total-users').innerText = stats.users;
        document.getElementById('total-words').innerText = stats.words;

        renderChart(stats.chart);
        loadUsers();
    }

    async function loadUsers() {
        const res = await fetch('api.php?action=admin_users');
        const users = await res.json();
        
        let html = '';
        users.forEach(u => {
            let roleBadge = u.role === 'admin' ? '<span class="badge badge-admin">ADMIN</span>' : '<span class="badge badge-user">Học viên</span>';
            
            let actions = `
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <button class="btn btn-blue" style="padding: 6px 10px; font-size: 12px;" onclick="openUserModal(${u.id}, '${u.username}', '${u.role}')" title="Sửa"><i class="fa-solid fa-pen"></i></button>
                    <button class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;" onclick="deleteUser(${u.id}, '${u.username}')" title="Xóa"><i class="fa-solid fa-trash-can"></i></button>
                    ${u.role !== 'admin' ? `<button class="btn btn-warning" style="padding: 6px 10px; font-size: 12px;" onclick="resetPassword(${u.id}, '${u.username}')" title="Reset Pass về 123456"><i class="fa-solid fa-key"></i></button>` : ''}
                </div>
            `;
            
            html += `<tr>
                <td style="font-weight: 700; color: var(--text-muted); font-size: 13px;">${u.id}</td>
                <td style="font-weight: 800; font-size: 15px;">${u.username}</td>
                <td>${roleBadge}</td>
                <td style="color: var(--text-muted); font-weight: 600; font-size: 13px;">${u.join_date}</td>
                <td>${actions}</td>
            </tr>`;
        });
        document.getElementById('user-list').innerHTML = html;
    }

    // --- XỬ LÝ MODAL THÊM / SỬA USER ---
    function openUserModal(id = null, username = '', role = 'user') {
        document.getElementById('modal-id').value = id || '';
        document.getElementById('modal-username').value = username;
        document.getElementById('modal-role').value = role;
        document.getElementById('modal-password').value = '';
        
        if (id) {
            document.getElementById('modal-title').innerText = "Sửa Người Dùng";
            document.getElementById('modal-pass-hint').style.display = "block";
            document.getElementById('modal-password').placeholder = "Nhập mật khẩu mới";
        } else {
            document.getElementById('modal-title').innerText = "Thêm Người Dùng";
            document.getElementById('modal-pass-hint').style.display = "none";
            document.getElementById('modal-password').placeholder = "Nhập mật khẩu";
        }

        document.getElementById('userModal').classList.add('active');
    }

    function closeUserModal() {
        document.getElementById('userModal').classList.remove('active');
    }

    async function saveUser() {
        const id = document.getElementById('modal-id').value;
        const username = document.getElementById('modal-username').value.trim();
        const password = document.getElementById('modal-password').value;
        const role = document.getElementById('modal-role').value;

        if (!username) return alert("Vui lòng nhập tên đăng nhập!");
        if (!id && !password) return alert("Vui lòng nhập mật khẩu cho người dùng mới!");

        const action = id ? 'update_user' : 'add_user';
        const payload = { action, username, role, password };
        if (id) payload.user_id = id;

        const res = await fetch('api.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (data.status === 'success') {
            closeUserModal();
            initAdmin();
        } else {
            alert(data.message);
        }
    }

    // --- XÓA USER ---
    async function deleteUser(id, username) {
        if(confirm(`Cảnh báo: Bạn sắp XÓA VĨNH VIỄN tài khoản "${username}" và toàn bộ dữ liệu từ vựng của họ. Xác nhận?`)) {
            const res = await fetch('api.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ action: 'delete_user', user_id: id })
            });
            const data = await res.json();
            if (data.status === 'success') {
                initAdmin();
            } else {
                alert(data.message);
            }
        }
    }

    function renderChart(chartData) {
        const ctx = document.getElementById('vocabChart').getContext('2d');
        const labels = chartData.map(d => d.date);
        const data = chartData.map(d => d.total);

        if(chartInstance) chartInstance.destroy();

        chartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Số từ mới',
                    data: data,
                    borderColor: '#1cb0f6',
                    backgroundColor: 'rgba(28, 176, 246, 0.15)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#1cb0f6',
                    pointBorderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: { 
                responsive: true,
                maintainAspectRatio: false, 
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }

    async function resetPassword(userId, username) {
        if(confirm(`Xác nhận đổi mật khẩu của [${username}] về 123456?`)) {
            await fetch('api.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ action: 'reset_password', user_id: userId })
            });
            alert('Đã reset mật khẩu thành công!');
        }
    }

    async function cleanupInactiveUsers() {
        if(confirm('CẢNH BÁO: Bạn chuẩn bị XÓA VĨNH VIỄN các User không học trong 30 ngày qua. Xác nhận?')) {
            const res = await fetch('api.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ action: 'cleanup_users' })
            });
            const data = await res.json();
            alert(`Thành công! Đã xóa ${data.deleted} tài khoản không hoạt động.`);
            initAdmin(); 
        }
    }

    async function cleanupJunkVocab() {
        if(confirm('Hệ thống sẽ quét và xóa các từ vựng rác. Hành động này không thể hoàn tác.')) {
            const res = await fetch('api.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ action: 'cleanup_vocab' })
            });
            const data = await res.json();
            alert(`Đã dọn dẹp ${data.deleted} từ vựng rác.`);
            initAdmin();
        }
    }

    window.onload = initAdmin;
</script>
</body>
</html>