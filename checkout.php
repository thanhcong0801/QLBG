<?php
// checkout.php
require_once 'config/db.php'; 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra giỏ hàng, nếu trống thì đá về trang chủ
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: index.php");
    exit();
}

// --- PHẦN 1: TỰ ĐỘNG LẤY THÔNG TIN NGƯỜI DÙNG ---
$user_id_sql = "NULL"; 
$pre_name = "";
$pre_phone = "";
$pre_address = "";

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $user_id_sql = $user_id;

    $sql_user = "SELECT * FROM users WHERE id = $user_id";
    $res_user = $conn->query($sql_user);
    if ($row_user = $res_user->fetch_assoc()) {
        $pre_name = $row_user['ho_ten'];
        $pre_phone = $row_user['so_dien_thoai'];
        $pre_address = $row_user['dia_chi'];
    }
}

// --- PHẦN 2: XỬ LÝ KHI BẤM NÚT ĐẶT HÀNG ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ho_ten = $_POST['ho_ten'];
    $sdt = $_POST['sdt'];
    $dia_chi = $_POST['dia_chi'];
    $ghi_chu = $_POST['ghi_chu'];
    
    // Tính tổng tiền
    $tong_tien = 0;
    foreach ($_SESSION['cart'] as $item) {
        $tong_tien += $item['price'] * $item['quantity'];
    }

    // Lưu vào bảng donhang
    $sql_order = "INSERT INTO donhang (user_id, ho_ten, so_dien_thoai, dia_chi, ghi_chu, tong_tien, trang_thai) 
                  VALUES ($user_id_sql, '$ho_ten', '$sdt', '$dia_chi', '$ghi_chu', $tong_tien, 'cho_xac_nhan')";

    if ($conn->query($sql_order) === TRUE) {
        $order_id = $conn->insert_id;

        // Lưu chi tiết đơn hàng
        foreach ($_SESSION['cart'] as $key => $item) {
            $sp_id = $item['id'];
            
            // Xử lý lấy size_id từ cart key (nếu có logic size)
            // Nếu key dạng "12_5" (id_size) thì tách ra
            $parts = explode('_', $key);
            $size_id = (count($parts) > 1) ? intval($parts[1]) : 0;

            $so_luong = $item['quantity'];
            $don_gia = $item['price'];

            $sql_detail = "INSERT INTO chitietdonhang (donhang_id, sanpham_id, size_id, so_luong, don_gia) 
                           VALUES ($order_id, $sp_id, $size_id, $so_luong, $don_gia)";
            $conn->query($sql_detail);
        }

        // Xóa giỏ hàng và thông báo
        unset($_SESSION['cart']);
        echo "<script>
                alert('🎉 Đặt hàng thành công! Mã đơn: #$order_id');
                window.location.href = 'index.php'; 
              </script>";
        exit();
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh Toán</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Layout chia cột cho màn hình lớn */
        .checkout-container {
            display: grid;
            grid-template-columns: 1.5fr 1fr; /* Bên trái rộng hơn */
            gap: 30px;
        }
        
        @media (max-width: 768px) {
            .checkout-container { grid-template-columns: 1fr; }
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed #eee;
            padding: 10px 0;
            font-size: 14px;
        }
        .summary-total {
            font-size: 20px;
            font-weight: bold;
            color: #d32f2f;
            text-align: right;
            margin-top: 20px;
            border-top: 2px solid #eee;
            padding-top: 15px;
        }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <h2 class="text-center" style="margin: 30px 0; color: #333;">Xác Nhận Đơn Hàng</h2>

        <form method="POST" action="">
            <div class="checkout-container">
                
                <div class="card">
                    <h3 style="margin-top: 0; color: #333; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                        <i class="fa-solid fa-location-dot"></i> Thông tin giao hàng
                    </h3>
                    
                    <label>Họ và tên người nhận:</label>
                    <input type="text" name="ho_ten" required value="<?php echo htmlspecialchars($pre_name); ?>" placeholder="Nhập họ tên...">

                    <label>Số điện thoại:</label>
                    <input type="text" name="sdt" required value="<?php echo htmlspecialchars($pre_phone); ?>" placeholder="Nhập số điện thoại...">

                    <label>Địa chỉ giao hàng:</label>
                    <textarea name="dia_chi" rows="3" required placeholder="Số nhà, tên đường, phường/xã..."><?php echo htmlspecialchars($pre_address); ?></textarea>

                    <label>Ghi chú (Tùy chọn):</label>
                    <textarea name="ghi_chu" rows="2" placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi giao..."></textarea>
                </div>

                <div class="card" style="height: fit-content;">
                    <h3 style="margin-top: 0; color: #333; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                        <i class="fa-solid fa-receipt"></i> Đơn hàng của bạn
                    </h3>

                    <?php 
                    $total = 0;
                    if(isset($_SESSION['cart'])){
                        foreach ($_SESSION['cart'] as $item): 
                            $thanh_tien = $item['price'] * $item['quantity'];
                            $total += $thanh_tien;
                    ?>
                        <div class="summary-item">
                            <div style="flex: 1;">
                                <b><?php echo $item['name']; ?></b>
                                <div style="font-size: 12px; color: #777;">
                                    Size: <?php echo isset($item['size']) ? $item['size'] : 'Freesize'; ?> | x<?php echo $item['quantity']; ?>
                                </div>
                            </div>
                            <div><?php echo number_format($thanh_tien, 0, ',', '.'); ?>đ</div>
                        </div>
                    <?php endforeach; } ?>

                    <div class="summary-total">
                        Tổng cộng: <?php echo number_format($total, 0, ',', '.'); ?> VNĐ
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px; padding: 15px; font-size: 18px;">
                        ĐẶT HÀNG NGAY <i class="fa-solid fa-check"></i>
                    </button>
                    
                    <div style="text-align: center; margin-top: 15px;">
                        <a href="cart.php" style="color: #777; font-size: 14px; text-decoration: underline;">Quay lại giỏ hàng</a>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <?php include 'includes/footer.php'; ?>

</body>
</html>