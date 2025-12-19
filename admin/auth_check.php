<?php
// Nếu session chưa start thì start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Nếu chưa đăng nhập -> Đá về trang login ở thư mục GỐC
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php"); 
    exit();
}

// 2. Nếu đăng nhập rồi nhưng không phải admin -> Đá về trang chủ
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Bạn không có quyền truy cập!'); window.location.href = '../index.php';</script>";
    exit();
}
?>