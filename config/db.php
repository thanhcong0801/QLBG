<?php
// Khởi tạo session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Thông tin database InfinityFree
$servername = "sql110.byetcluster.com";
$username   = "if0_40710972";
$password   = "Thanhcong0801";
$dbname     = "if0_40710972_quanlybangiay";

// Kết nối MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra lỗi kết nối
if ($conn->connect_error) {
    die("❌ Lỗi kết nối DB: " . $conn->connect_error);
}

// Charset chuẩn
$conn->set_charset("utf8mb4");
?>
