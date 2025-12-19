<?php
session_start();
require_once 'config/db.php'; 

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Bảo mật: Chống SQL Injection cho Email
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password']; 

    // 2. Lấy thông tin user từ DB theo Email
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $mat_khau_trong_db = $row['mat_khau']; 
        // --- 3. KIỂM TRA MẬT KHẨU MÃ HÓA ---
        if (password_verify($password, $mat_khau_trong_db)) { 
            
            // --- ĐĂNG NHẬP THÀNH CÔNG ---
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['ho_ten'];
            $_SESSION['role'] = $row['role']; 

            // --- KIỂM TRA QUYỀN ĐỂ CHUYỂN HƯỚNG ---
            if ($row['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();

        } else {
            // Mật khẩu nhập vào không khớp với mã hóa
            $error = "Mật khẩu không đúng!";
        }
    } else {
        $error = "Email không tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập - My Shop</title>
    <link rel="stylesheet" href="assets/css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;">

    <div class="card" style="width: 400px;">
        <h2 class="text-center" style="margin-bottom: 30px; color: var(--primary-color);">Đăng Nhập Hệ Thống</h2>
        
        <?php if($error): ?>
            <div style="color: #721c24; background: #f8d7da; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                <i class="fa-solid fa-triangle-exclamation"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Email:</label>
            <input type="email" name="email" placeholder="Nhập email của bạn..." required>

            <label>Mật khẩu:</label>
            <input type="password" name="password" placeholder="Nhập mật khẩu..." required>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px; font-size: 16px;">
                <i class="fa-solid fa-right-to-bracket"></i> ĐĂNG NHẬP
            </button>
        </form>
        
        <p class="text-center mt-20">
            Chưa có tài khoản? <a href="register.php" style="color: var(--primary-color); font-weight: 600;">Đăng ký tại đây</a>
        </p>
         <p class="text-center">
            <a href="index.php" style="font-size: 14px; color: #777;">← Quay về trang chủ</a>
        </p>
    </div>

</body>
</html>