<?php
session_start();
require_once 'config/db.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ho_ten = $_POST['ho_ten'];
    $email = $_POST['email'];
    $mat_khau = $_POST['mat_khau'];
    $xac_nhan_mk = $_POST['xac_nhan_mk'];
    $sdt = $_POST['sdt'];
    $dia_chi = $_POST['dia_chi'];

    if ($mat_khau != $xac_nhan_mk) {
        $error = "Mật khẩu xác nhận không khớp!";
    } elseif (strlen($mat_khau) < 6) {
        $error = "Mật khẩu phải có ít nhất 6 ký tự!";
    } else {
        // 1. Kiểm tra email đã tồn tại chưa
        $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
        if ($check->num_rows > 0) {
            $error = "Email này đã được đăng ký!";
        } else {
            // 2. MÃ HÓA MẬT KHẨU TRƯỚC KHI LƯU
            $hashed_password = password_hash($mat_khau, PASSWORD_DEFAULT);
            
            // 3. Lưu vào Database (Lưu mật khẩu đã mã hóa)
            $sql = "INSERT INTO users (ho_ten, email, mat_khau, so_dien_thoai, dia_chi, role) 
                    VALUES ('$ho_ten', '$email', '$hashed_password', '$sdt', '$dia_chi', 'user')";
            
            if ($conn->query($sql) === TRUE) {
                $success = "Đăng ký thành công! Đang chuyển hướng...";
                echo "<script>setTimeout(function(){ window.location.href = 'login.php'; }, 1500);</script>";
            } else {
                $error = "Lỗi hệ thống: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Ký Tài Khoản</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;">

    <div class="card" style="width: 500px;">
        <h2 class="text-center" style="margin-bottom: 20px; color: var(--primary-color);">Đăng Ký Thành Viên</h2>
        
        <?php if($error): ?>
            <div style="color: #721c24; background: #f8d7da; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                <i class="fa-solid fa-triangle-exclamation"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div style="color: #155724; background: #d4edda; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                <i class="fa-solid fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Họ và tên:</label>
            <input type="text" name="ho_ten" required placeholder="Nhập họ tên đầy đủ" value="<?php echo isset($_POST['ho_ten']) ? htmlspecialchars($_POST['ho_ten']) : ''; ?>">

            <label>Email:</label>
            <input type="email" name="email" required placeholder="Nhập email của bạn" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">

            <label>Mật khẩu:</label>
            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <input type="password" name="mat_khau" required placeholder="Nhập mật khẩu">
                </div>
                <div style="flex: 1;">
                    <input type="password" name="xac_nhan_mk" required placeholder="Xác nhận lại">
                </div>
            </div>

            <label>Số điện thoại:</label>
            <input type="text" name="sdt" required placeholder="Nhập số điện thoại" value="<?php echo isset($_POST['sdt']) ? htmlspecialchars($_POST['sdt']) : ''; ?>">

            <label>Địa chỉ:</label>
            <textarea name="dia_chi" rows="2" placeholder="Địa chỉ giao hàng mặc định"><?php echo isset($_POST['dia_chi']) ? htmlspecialchars($_POST['dia_chi']) : ''; ?></textarea>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px; font-size: 16px;">ĐĂNG KÝ NGAY</button>
        </form>
        
        <p class="text-center mt-20">
            Đã có tài khoản? <a href="login.php" style="color: var(--primary-color); font-weight: 600;">Đăng nhập</a>
        </p>
         <p class="text-center">
            <a href="index.php" style="font-size: 14px; color: #777;">← Về trang chủ</a>
        </p>
    </div>

</body>
</html>