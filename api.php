<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? ($data['action'] ?? '');

if ($method === 'POST') {
    if ($action === 'register') {
        $pass = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        try {
            $stmt->execute([$data['username'], $pass]);
            echo json_encode(['status' => 'success', 'message' => 'Đăng ký thành công!']);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Tên đăng nhập đã tồn tại.']);
        }
        exit;
    }

    if ($action === 'login') {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$data['username']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($data['password'], $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];
            echo json_encode(['status' => 'success', 'user' => ['username' => $user['username'], 'role' => $user['role']]]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Sai tài khoản hoặc mật khẩu.']);
        }
        exit;
    }
}

if ($method === 'GET') {
    if ($action === 'check_session') {
        if (isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'logged_in', 'user' => ['username' => $_SESSION['username'], 'role' => $_SESSION['role']]]);
        } else {
            echo json_encode(['status' => 'not_logged_in']);
        }
        exit;
    }
    if ($action === 'logout') {
        session_destroy();
        echo json_encode(['status' => 'success']);
        exit;
    }
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'unauthorized', 'message' => 'Vui lòng đăng nhập.']);
    exit;
}
$uid = $_SESSION['user_id'];

if ($method === 'POST') {
    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO toeic_vocab (user_id, word, meaning, part_of_speech, phonetics, image_url, example_sentence) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$uid, $data['word'], $data['meaning'], $data['pos'], $data['phonetics'], $data['image_url'], $data['example']]);
        echo json_encode(['status' => 'success']);
        exit;
    }

    if ($action === 'delete_word') {
        $stmt = $pdo->prepare("DELETE FROM toeic_vocab WHERE id = ? AND user_id = ?");
        $stmt->execute([$data['word_id'], $uid]);
        echo json_encode(['status' => 'success']);
        exit;
    }

    if ($action === 'update_streak') {
        $stmt = $pdo->prepare("SELECT * FROM streak_tracker WHERE user_id = ?");
        $stmt->execute([$uid]);
        $streak = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        if (!$streak) {
            $pdo->prepare("INSERT INTO streak_tracker (user_id, last_study_date, streak_count) VALUES (?, ?, 1)")->execute([$uid, $today]);
            echo json_encode(['streak' => 1]);
        } else {
            $last_date = $streak['last_study_date'];
            $count = $streak['streak_count'];
            if ($last_date === $today) { echo json_encode(['streak' => $count]); } 
            elseif ($last_date === $yesterday) {
                $count++;
                $pdo->prepare("UPDATE streak_tracker SET last_study_date = ?, streak_count = ? WHERE user_id = ?")->execute([$today, $count, $uid]);
                echo json_encode(['streak' => $count]);
            } else {
                $pdo->prepare("UPDATE streak_tracker SET last_study_date = ?, streak_count = 1 WHERE user_id = ?")->execute([$today, $uid]);
                echo json_encode(['streak' => 1]);
            }
        }
        exit;
    }

    // --- CÁC CHỨC NĂNG CHỈ DÀNH CHO ADMIN ---
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        if ($action === 'add_user') {
            $pass = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            try {
                $stmt->execute([$data['username'], $pass, $data['role']]);
                echo json_encode(['status' => 'success']);
            } catch (Exception $e) { echo json_encode(['status' => 'error', 'message' => 'Tên đăng nhập đã tồn tại!']); }
            exit;
        }

        if ($action === 'update_user') {
            try {
                if (!empty($data['password'])) {
                    $pass = password_hash($data['password'], PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET username = ?, role = ?, password = ? WHERE id = ?");
                    $stmt->execute([$data['username'], $data['role'], $pass, $data['user_id']]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET username = ?, role = ? WHERE id = ?");
                    $stmt->execute([$data['username'], $data['role'], $data['user_id']]);
                }
                echo json_encode(['status' => 'success']);
            } catch (Exception $e) { echo json_encode(['status' => 'error', 'message' => 'Tên đăng nhập đã tồn tại hoặc lỗi CSDL!']); }
            exit;
        }

        if ($action === 'delete_user') {
            if ($data['user_id'] == $uid) { echo json_encode(['status' => 'error', 'message' => 'Bạn không thể tự xóa chính mình!']); exit; }
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$data['user_id']]);
            echo json_encode(['status' => 'success']);
            exit;
        }

        if ($action === 'reset_password') {
            $new_pass = password_hash('123456', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$new_pass, $data['user_id']]);
            echo json_encode(['status' => 'success']); exit;
        }
        if ($action === 'cleanup_users') {
            $stmt = $pdo->query("DELETE u FROM users u LEFT JOIN streak_tracker s ON u.id = s.user_id WHERE u.role != 'admin' AND (s.last_study_date < DATE_SUB(NOW(), INTERVAL 30 DAY) OR (s.last_study_date IS NULL AND u.created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)))");
            echo json_encode(['status' => 'success', 'deleted' => $stmt->rowCount()]); exit;
        }
        if ($action === 'cleanup_vocab') {
            $stmt = $pdo->query("DELETE FROM toeic_vocab WHERE LENGTH(word) < 2 OR meaning = '' OR meaning IS NULL");
            echo json_encode(['status' => 'success', 'deleted' => $stmt->rowCount()]); exit;
        }
    }
}

if ($method === 'GET') {
    // API THỐNG KÊ CÁ NHÂN (TRANG CHỦ)
    if ($action === 'personal_stats') {
        $total = $pdo->prepare("SELECT COUNT(*) FROM toeic_vocab WHERE user_id = ?");
        $total->execute([$uid]);
        $totalWords = $total->fetchColumn();

        $stmt = $pdo->prepare("SELECT DATE(created_at) as date, COUNT(*) as count FROM toeic_vocab WHERE user_id = ? AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DATE(created_at) ORDER BY date ASC");
        $stmt->execute([$uid]);
        $chartData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['status' => 'success', 'total_words' => $totalWords, 'chart' => $chartData]);
        exit;
    }

    // API BẢNG XẾP HẠNG
    if ($action === 'leaderboard') {
        $stmt = $pdo->query("
            SELECT u.username, IFNULL(s.streak_count, 0) as streak, 
                   (SELECT COUNT(*) FROM toeic_vocab WHERE user_id = u.id) as total_words
            FROM users u 
            LEFT JOIN streak_tracker s ON u.id = s.user_id 
            WHERE u.role = 'user'
            ORDER BY streak DESC, total_words DESC 
            LIMIT 10
        ");
        echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        exit;
    }

    if ($action === 'list') {
        $stmt = $pdo->prepare("SELECT *, DATE_FORMAT(created_at, '%d/%m/%Y') as time_added FROM toeic_vocab WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$uid]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); exit;
    }

    if ($action === 'get_streak') {
        $stmt = $pdo->prepare("SELECT streak_count FROM streak_tracker WHERE user_id = ?");
        $stmt->execute([$uid]);
        echo json_encode(['streak' => $stmt->fetchColumn() ?: 0]); exit;
    }

    if ($action === 'quiz_session') {
        $date = $_GET['date'] ?? date('Y-m-d');
        $stmt = $pdo->prepare("SELECT * FROM toeic_vocab WHERE user_id = ? AND DATE(created_at) = ?");
        $stmt->execute([$uid, $date]);
        $words = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$words) { echo json_encode(['error' => 'Chưa có từ vựng nào được nhập trong ngày này.']); exit; }

        $fallback_meanings = ['Báo cáo tài chính', 'Quản lý nhân sự', 'Hợp đồng lao động', 'Khách hàng tiềm năng', 'Chiến lược tiếp thị', 'Thương lượng', 'Phỏng vấn', 'Lợi nhuận ròng', 'Hoàn tiền', 'Thăng chức', 'Tuyển dụng', 'Giao hàng', 'Hóa đơn', 'Bảo hiểm y tế'];
        $res = [];
        foreach($words as $w) {
            $stmtD = $pdo->prepare("SELECT meaning FROM toeic_vocab WHERE user_id = ? AND id != ? AND meaning != ? ORDER BY RAND() LIMIT 3");
            $stmtD->execute([$uid, $w['id'], $w['meaning']]);
            $distractors = $stmtD->fetchAll(PDO::FETCH_COLUMN);

            while (count($distractors) < 3) {
                $random_fake = $fallback_meanings[array_rand($fallback_meanings)];
                if (!in_array($random_fake, $distractors) && $random_fake !== $w['meaning']) {
                    $distractors[] = $random_fake;
                }
            }
            $res[] = ['word_data' => $w, 'distractors' => $distractors];
        }
        echo json_encode(['status' => 'success', 'data' => $res]); exit;
    }

    // CÁC CHỨC NĂNG LẤY DỮ LIỆU CỦA ADMIN
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        if ($action === 'admin_stats') {
            $total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
            $total_words = $pdo->query("SELECT COUNT(*) FROM toeic_vocab")->fetchColumn();
            $stmt = $pdo->query("SELECT DATE(created_at) as date, COUNT(*) as total FROM toeic_vocab GROUP BY DATE(created_at) ORDER BY date DESC LIMIT 7");
            echo json_encode(['users' => $total_users, 'words' => $total_words, 'chart' => array_reverse($stmt->fetchAll(PDO::FETCH_ASSOC))]); exit;
        }
        if ($action === 'admin_users') {
            $stmt = $pdo->query("SELECT id, username, role, DATE_FORMAT(created_at, '%d/%m/%Y') as join_date FROM users ORDER BY created_at DESC");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); exit;
        }
    }
}
?>