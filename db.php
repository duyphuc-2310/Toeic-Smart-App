<?php
$host = 'localhost';
$db   = 'toeic_db';
$user = 'root'; // User mặc định của XAMPP
$pass = '';     // Password mặc định của XAMPP thường để trống

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    // Thiết lập chế độ báo lỗi
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die(json_encode(['error' => 'Lỗi kết nối CSDL: ' . $e->getMessage()]));
}
?>