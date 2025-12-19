<?php
session_start();
require_once 'config/db.php'; // Chắc chắn rằng file db.php tồn tại và kết nối database.

// KIỂM TRA ĐĂNG NHẬP (KHẮC PHỤC LỖI FATAL ERROR)
// Xóa dòng require_once 'auth_check_user.php'; và thay bằng logic này.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách đơn hàng của người dùng
$sql = "SELECT id, ngay_tao, tong_tien, trang_thai FROM donhang WHERE user_id = $user_id ORDER BY ngay_tao DESC";
$result = $conn->query($sql);

// Hàm hiển thị Badge trạng thái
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
    <title>Lịch sử đơn hàng</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            box-shadow: var(--shadow);
            border-radius: 8px;
            overflow: hidden;
        }
        .history-table th, .history-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        .history-table th {
            background-color: #f8f9fa;
            color: #555;
            font-size: 14px;
            text-transform: uppercase;
        }
        .history-table tr:hover {
            background-color: #f5f5f5;
        }
        .action-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }
        .action-link:hover {
            text-decoration: underline;
        }
        /* CSS cho Badge trạng thái */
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
        <h1 style="color: var(--dark-color); margin-bottom: 25px;">Lịch sử đơn hàng</h1>

        <?php if ($result->num_rows > 0): ?>
            <table class="history-table">
                <thead>
                    <tr>
                        <th style="width: 10%;">Mã Đơn</th>
                        <th style="width: 25%;">Ngày đặt</th>
                        <th style="width: 20%;">Tổng tiền</th>
                        <th style="width: 25%;">Trạng thái</th>
                        <th style="width: 20%;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['ngay_tao'])); ?></td>
                            <td style="color: #e74c3c; font-weight: 600;"><?php echo number_format($row['tong_tien'], 0, ',', '.'); ?>đ</td>
                            <td><?php echo displayStatusBadge($row['trang_thai']); ?></td>
                            <td>
                                <a href="order_detail.php?id=<?php echo $row['id']; ?>" class="action-link">Xem chi tiết</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; padding: 40px; background: #f0f0f0; border-radius: 8px;">
                <p style="font-size: 18px; color: #777;">Bạn chưa có đơn hàng nào.</p>
                <a href="index.php" class="action-link" style="font-size: 16px;">Tiếp tục mua sắm</a>
            </div>
        <?php endif; ?>

    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>