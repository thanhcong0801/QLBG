<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: history.php");
    exit();
}

$order_id = $_GET['id'];

// 1. Lấy thông tin đơn hàng (phải kiểm tra user_id để bảo mật)
$sql_order = "SELECT * FROM donhang WHERE id = $order_id AND user_id = $user_id";
$res_order = $conn->query($sql_order);
$order = $res_order->fetch_assoc();

if (!$order) {
    echo "<script>alert('Đơn hàng không tồn tại hoặc không phải của bạn!'); window.location.href='history.php';</script>";
    exit();
}

// 2. Lấy danh sách sản phẩm trong đơn
$sql_items = "SELECT c.*, s.ten_san_pham, s.hinh_anh 
              FROM chitietdonhang c 
              JOIN sanpham s ON c.sanpham_id = s.id 
              WHERE c.donhang_id = $order_id";
$res_items = $conn->query($sql_items);

// Hàm hiển thị Badge trạng thái (tái sử dụng)
function displayStatusBadge($status) {
    $badge_class = '';
    $status_text = '';
    switch($status) {
        case 'cho_xac_nhan': $status_text = 'Chờ xác nhận'; $badge_class = 'badge-wait'; break;
        case 'dang_giao': $status_text = 'Đang giao'; $badge_class = 'badge-ship'; break;
        case 'hoan_thanh': $status_text = 'Hoàn thành'; $badge_class = 'badge-done'; break;
        case 'huy': $status_text = 'Đã hủy'; $badge_class = 'badge-cancel'; break;
        default: $status_text = $status; $badge_class = 'badge-default';
    }
    return "<span class='badge {$badge_class}'>{$status_text}</span>";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng #<?php echo $order_id; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .detail-card { 
            background: white; 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: var(--shadow); 
            margin-bottom: 20px;
        }
        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .detail-header h1 { margin: 0; font-size: 24px; color: var(--primary-color); }

        /* Bảng chi tiết sản phẩm */
        .item-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .item-table th, .item-table td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; vertical-align: middle; }
        .item-table th { background: #f8f9fa; color: #555; font-size: 13px; text-transform: uppercase; }
        .img-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc; }

        .total-price-row {
            font-size: 20px;
            font-weight: 700;
            color: #e74c3c;
            text-align: right;
            padding: 15px;
            background: #f8f9fa;
        }
        
        /* CSS cho Badge trạng thái (tái sử dụng) */
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .badge-wait { background: #fff3cd; color: #856404; }
        .badge-ship { background: #d1ecf1; color: #0c5460; }
        .badge-done { background: #d4edda; color: #155724; }
        .badge-cancel { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="container" style="min-height: 50vh;">
        <a href="history.php" style="color: #3498db; text-decoration: none; font-weight: 600; margin-bottom: 20px; display: inline-block;">
            ← Quay lại Lịch sử đơn hàng
        </a>

        <div class="detail-card">
            <div class="detail-header">
                <h1>Đơn hàng #<?php echo $order['id']; ?></h1>
                <?php echo displayStatusBadge($order['trang_thai']); ?>
            </div>
            
            <div style="margin-bottom: 20px;">
                <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['ngay_tao'])); ?></p>
                <p><strong>Người nhận:</strong> <?php echo $order['ho_ten']; ?></p>
                <p><strong>Số điện thoại:</strong> <?php echo $order['so_dien_thoai']; ?></p>
                <p><strong>Địa chỉ giao hàng:</strong> <?php echo $order['dia_chi']; ?></p>
                <p><strong>Tổng tiền:</strong> <span style="color: #e74c3c; font-weight: 700;"><?php echo number_format($order['tong_tien'], 0, ',', '.'); ?> VNĐ</span></p>
                <p><strong>Ghi chú:</strong> <em><?php echo !empty($order['ghi_chu']) ? $order['ghi_chu'] : 'Không có.'; ?></em></p>
            </div>

            <h2 style="font-size: 18px; color: #333; border-top: 1px solid #eee; padding-top: 20px;">Danh sách sản phẩm</h2>
            
            <?php if ($res_items->num_rows > 0): ?>
                <table class="item-table">
                    <thead>
                        <tr>
                            <th style="width: 50%;">Sản phẩm</th>
                            <th>Kích cỡ</th>
                            <th>Số lượng</th>
                            <th>Đơn giá</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        while($item = $res_items->fetch_assoc()): 
                            $thanh_tien = $item['don_gia'] * $item['so_luong'];
                        ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <img src="assets/uploads/<?php echo $item['hinh_anh']; ?>" class="img-thumb" alt="Ảnh SP">
                                    <span><?php echo $item['ten_san_pham']; ?></span>
                                </div>
                            </td>
                            <td><?php echo ($item['size_id'] != 0) ? $item['size_id'] : 'Freesize'; ?></td>
                            <td>x<?php echo $item['so_luong']; ?></td>
                            <td><?php echo number_format($item['don_gia'], 0, ',', '.'); ?>đ</td>
                            <td style="font-weight: 600;"><?php echo number_format($thanh_tien, 0, ',', '.'); ?>đ</td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <tr>
                            <td colspan="4" class="total-price-row">Tổng cộng:</td>
                            <td class="total-price-row"><?php echo number_format($order['tong_tien'], 0, ',', '.'); ?> VNĐ</td>
                        </tr>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Đơn hàng này không có sản phẩm nào.</p>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>