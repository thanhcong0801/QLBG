<?php
require_once 'auth_check.php';
require_once '../config/db.php';

// --- 1. Đếm đơn hàng mới (Chờ xác nhận) ---
$sql_new_orders = "SELECT COUNT(id) AS total FROM donhang WHERE trang_thai = 'cho_xac_nhan'";
$new_orders_result = $conn->query($sql_new_orders);
$new_orders = $new_orders_result->fetch_assoc()['total'];

// --- 2. TÍNH TỔNG DOANH THU (Chỉ cộng các đơn đã Hoàn thành) ---
$sql_revenue = "SELECT SUM(tong_tien) AS total FROM donhang WHERE trang_thai = 'hoan_thanh'";
$revenue_result = $conn->query($sql_revenue);
$revenue_data = $revenue_result->fetch_assoc();
// Nếu chưa có đơn nào hoàn thành thì gán bằng 0
$revenue = $revenue_data['total'] ? $revenue_data['total'] : 0;

// --- 3. Đếm tổng sản phẩm ---
$sql_products = "SELECT COUNT(id) AS total FROM sanpham";
$products_result = $conn->query($sql_products);
$total_products = $products_result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; background: #f4f7f6; margin: 0; }
        .main-content { margin-left: 250px; padding: 20px; } 
        h1 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-top: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); display: flex; align-items: center; justify-content: space-between; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-info h3 { margin: 0 0 5px 0; color: #555; font-size: 16px; }
        .stat-info p { margin: 0; font-size: 32px; font-weight: 700; color: #333; }
        .stat-icon { font-size: 40px; padding: 15px; border-radius: 50%; opacity: 0.7; }
        .icon-red { background: #ffebee; color: #e53935; }
        .icon-green { background: #e8f5e9; color: #43a047; }
        .icon-blue { background: #e3f2fd; color: #1e88e5; }
    </style>
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <h1><i class="fa-solid fa-gauge-high"></i> Bảng điều khiển</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Đơn hàng mới</h3>
                    <p><?php echo $new_orders; ?></p>
                </div>
                <i class="fa-solid fa-receipt stat-icon icon-red"></i>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>Tổng doanh thu (Hoàn thành)</h3>
                    <p><?php echo number_format($revenue, 0, ',', '.'); ?>đ</p>
                </div>
                <i class="fa-solid fa-sack-dollar stat-icon icon-green"></i>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>Tổng Sản phẩm</h3>
                    <p><?php echo $total_products; ?></p>
                </div>
                <i class="fa-solid fa-shirt stat-icon icon-blue"></i>
            </div>
        </div>
        
        <div style="margin-top: 30px; padding: 15px; background: #fff; border-radius: 8px; font-size: 14px; color: #666;">
            <i class="fa-solid fa-circle-info"></i> <strong>Lưu ý:</strong> Doanh thu chỉ được tính từ các đơn hàng có trạng thái là <b>"Hoàn thành"</b>.
        </div>
    </div>

</body>
</html>