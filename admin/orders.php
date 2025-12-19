<?php
require_once 'auth_check.php';
require_once '../config/db.php';

// --- XỬ LÝ CẬP NHẬT TRẠNG THÁI ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['trang_thai'];
    
    // 1. Cập nhật trạng thái vào Database
    $sql_update = "UPDATE donhang SET trang_thai = '$new_status' WHERE id = $order_id";
    
    if ($conn->query($sql_update)) {
        // Kiểm tra xem dữ liệu có thay đổi không
        if ($conn->affected_rows > 0) {
            // Có thay đổi -> Thành công
            header("Location: orders.php?success=1");
        } else {
            // Không thay đổi (do chọn lại trạng thái cũ) -> Cảnh báo vàng
            header("Location: orders.php?success=2");
        }
        exit();
    } else {
        echo "<script>alert('Lỗi SQL: " . $conn->error . "');</script>";
    }
}

// Lấy danh sách đơn hàng
$sql = "SELECT * FROM donhang ORDER BY ngay_tao DESC"; 
$result = $conn->query($sql);

// Hàm hiển thị Badge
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
    <title>Quản lý đơn hàng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; background: #f4f7f6; margin: 0; }
        .main-content { margin-left: 250px; padding: 20px; } 
        h1 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 20px; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; color: #555; font-size: 13px; text-transform: uppercase; }
        tr:last-child td { border-bottom: none; }
        
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .badge-wait { background: #fff3cd; color: #856404; }
        .badge-ship { background: #d1ecf1; color: #0c5460; }
        .badge-done { background: #d4edda; color: #155724; }
        .badge-cancel { background: #f8d7da; color: #721c24; }
        
        .status-select { padding: 8px; border-radius: 5px; border: 1px solid #ccc; width: 100%; margin-bottom: 5px; cursor: pointer; }
        .btn-update { width: 100%; padding: 8px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn-update:hover { background: #218838; }
        .btn-view { color: #007bff; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <h1><i class="fa-solid fa-box-open"></i> Quản lý Đơn hàng</h1>
        
        <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <i class="fa-solid fa-check-circle"></i> Cập nhật trạng thái thành công!
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['success']) && $_GET['success'] == 2): ?>
            <div style="background: #fff3cd; color: #856404; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <i class="fa-solid fa-circle-exclamation"></i> Không có thay đổi nào (Trạng thái giữ nguyên).
            </div>
        <?php endif; ?>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái hiện tại</th>
                        <th style="width: 200px;">Cập nhật trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td>
                                <b><?php echo $row['ho_ten']; ?></b><br>
                                <small><?php echo $row['so_dien_thoai']; ?></small>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['ngay_tao'])); ?></td>
                            <td style="color: #d32f2f; font-weight: 700;">
                                <?php echo number_format($row['tong_tien'], 0, ',', '.'); ?>đ
                            </td>
                            <td>
                                <?php echo displayStatusBadge($row['trang_thai']); ?>
                            </td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                    <select name="trang_thai" class="status-select">
                                        <option value="cho_xac_nhan" <?php if($row['trang_thai']=='cho_xac_nhan') echo 'selected'; ?>>Chờ xác nhận</option>
                                        <option value="dang_giao" <?php if($row['trang_thai']=='dang_giao') echo 'selected'; ?>>Đang giao</option>
                                        <option value="hoan_thanh" <?php if($row['trang_thai']=='hoan_thanh') echo 'selected'; ?>>Hoàn thành</option>
                                        <option value="huy" <?php if($row['trang_thai']=='huy') echo 'selected'; ?>>Đã hủy</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn-update">Lưu thay đổi</button>
                                </form>
                            </td>
                            <td>
                                <a href="order_detail.php?id=<?php echo $row['id']; ?>" class="btn-view">Xem chi tiết</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align:center; padding: 50px; background: white; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <i class="fa-solid fa-bell" style="font-size: 30px; color: #ccc;"></i>
                <p style="font-size: 18px; margin-top: 10px;">Hiện chưa có đơn hàng nào.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>