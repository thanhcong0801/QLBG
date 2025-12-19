<?php
require_once 'auth_check.php';
require_once '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = $_GET['id'];

// 1. Lấy thông tin đơn hàng
$sql_order = "SELECT * FROM donhang WHERE id = $order_id";
$res_order = $conn->query($sql_order);
$order = $res_order->fetch_assoc();

if (!$order) {
    echo "Đơn hàng không tồn tại!";
    exit();
}

// 2. Lấy chi tiết sản phẩm
$sql_items = "SELECT c.*, s.ten_san_pham, s.hinh_anh 
              FROM chitietdonhang c 
              JOIN sanpham s ON c.sanpham_id = s.id 
              WHERE c.donhang_id = $order_id";
$res_items = $conn->query($sql_items);

function displayStatusBadge($status) {
    $badge_class = '';
    $text = '';
    switch($status) {
        case 'cho_xac_nhan': $text = 'Chờ xác nhận'; $badge_class = 'badge-wait'; break;
        case 'dang_giao': $text = 'Đang giao'; $badge_class = 'badge-ship'; break;
        case 'hoan_thanh': $text = 'Hoàn thành'; $badge_class = 'badge-done'; break;
        case 'huy': $text = 'Đã hủy'; $badge_class = 'badge-cancel'; break;
        default: $text = $status; $badge_class = '';
    }
    return "<span class='badge {$badge_class}'>{$text}</span>";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng #<?php echo $order_id; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; background: #f4f7f6; margin: 0; }
        .main-content { margin-left: 250px; padding: 20px; }
        h1 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        
        .info-box { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .info-box h3 { margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 10px; font-size: 18px; color: #555; }
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .badge-wait { background: #fff3cd; color: #856404; }
        .badge-ship { background: #d1ecf1; color: #0c5460; }
        .badge-done { background: #d4edda; color: #155724; }
        .badge-cancel { background: #f8d7da; color: #721c24; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
        .img-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc; }
    </style>
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <a href="orders.php" style="text-decoration: none; color: #007bff; font-weight: bold;">&larr; Quay lại danh sách</a>
        <h1>Chi tiết đơn hàng #<?php echo $order['id']; ?></h1>

        <div style="display: flex; gap: 20px;">
            <div class="info-box" style="flex: 1;">
                <h3><i class="fa-solid fa-user"></i> Thông tin khách hàng</h3>
                <p><strong>Họ tên:</strong> <?php echo $order['ho_ten']; ?></p>
                <p><strong>SĐT:</strong> <?php echo $order['so_dien_thoai']; ?></p>
                <p><strong>Địa chỉ:</strong> <?php echo $order['dia_chi']; ?></p>
            </div>
            <div class="info-box" style="flex: 1;">
                <h3><i class="fa-solid fa-circle-info"></i> Thông tin đơn hàng</h3>
                <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['ngay_tao'])); ?></p>
                <p><strong>Trạng thái:</strong> <?php echo displayStatusBadge($order['trang_thai']); ?></p>
                <p><strong>Ghi chú:</strong> <?php echo $order['ghi_chu'] ? $order['ghi_chu'] : 'Không có'; ?></p>
            </div>
        </div>

        <div class="info-box">
            <h3><i class="fa-solid fa-list"></i> Danh sách sản phẩm</h3>
            <table>
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Phân loại</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($item = $res_items->fetch_assoc()): ?>
                    <tr>
                        <td style="display: flex; align-items: center; gap: 10px;">
                            <img src="../assets/uploads/<?php echo $item['hinh_anh']; ?>" class="img-thumb">
                            <?php echo $item['ten_san_pham']; ?>
                        </td>
                        <td>
                            <?php 
                                // Nếu có bảng size, bạn có thể join để lấy tên size. 
                                // Tạm thời hiển thị ID size hoặc text nếu size_id = 0
                                echo ($item['size_id'] > 0) ? "Size ID: " . $item['size_id'] : "Freesize"; 
                            ?>
                        </td>
                        <td><?php echo number_format($item['don_gia']); ?>đ</td>
                        <td>x<?php echo $item['so_luong']; ?></td>
                        <td style="font-weight: bold; color: #d32f2f;">
                            <?php echo number_format($item['don_gia'] * $item['so_luong']); ?>đ
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <tr>
                        <td colspan="4" style="text-align: right; font-weight: bold;">TỔNG THANH TOÁN:</td>
                        <td style="font-weight: bold; color: #d32f2f; font-size: 18px;">
                            <?php echo number_format($order['tong_tien']); ?> VNĐ
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>