<?php 
// Đảm bảo session_start() đã được gọi ở auth_check.php
$username = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Admin';
?>

<style>
    :root {
        --sidebar-bg: #2c3e50; /* Xanh than */
        --sidebar-link: #ecf0f1; /* Trắng sáng */
        --sidebar-hover: #34495e; /* Xanh đậm hơn */
        --sidebar-active: #1abc9c; /* Xanh ngọc nổi bật */
        --sidebar-active-text: #2c3e50;
    }
    .sidebar {
        width: 250px;
        min-height: 100vh;
        background: var(--sidebar-bg);
        color: var(--sidebar-link);
        padding: 20px 0;
        box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        position: fixed; /* Dính cố định */
        top: 0;
        left: 0;
        z-index: 99;
        transition: width 0.3s;
    }
    .sidebar-header {
        text-align: center;
        padding: 10px 0 30px;
        border-bottom: 1px solid #34495e;
    }
    .sidebar-header h3 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: var(--sidebar-active);
    }
    .user-info {
        font-size: 14px;
        margin-top: 5px;
        color: #bdc3c7;
    }
    .sidebar-menu {
        list-style: none;
        padding: 0;
        margin-top: 20px;
    }
    .sidebar-menu a {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px 20px;
        color: var(--sidebar-link);
        text-decoration: none;
        transition: background 0.3s, color 0.3s;
        border-left: 5px solid transparent;
    }
    .sidebar-menu a i {
        font-size: 16px;
    }
    .sidebar-menu a:hover {
        background: var(--sidebar-hover);
        color: white;
    }
    /* Thêm class 'active' vào menu đang được chọn */
    .sidebar-menu a.active {
        background: var(--sidebar-active);
        color: var(--sidebar-active-text);
        border-left: 5px solid #2980b9;
        font-weight: 600;
    }
    .sidebar-menu a.logout-btn {
        margin-top: 30px;
        border-top: 1px solid #34495e;
        color: #e74c3c; /* Đỏ cho nút Đăng xuất */
    }
    .sidebar-menu a.logout-btn:hover {
        background: #e74c3c;
        color: white;
    }
</style>

<div class="sidebar">
    <div class="sidebar-header">
        <h3>ADMIN PANEL</h3>
        <div class="user-info">Chào mừng, <?php echo htmlspecialchars($username); ?></div>
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="dashboard.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-house-chimney"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="orders.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'orders.php' || basename($_SERVER['PHP_SELF']) == 'order_detail.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-box"></i> Quản lý Đơn hàng
            </a>
        </li>
        <li>
            <a href="products.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'products.php' || basename($_SERVER['PHP_SELF']) == 'product_add.php' || basename($_SERVER['PHP_SELF']) == 'product_edit.php') ? 'active' : ''; ?>">
                <i class="fa-solid fa-shirt"></i> Quản lý Sản phẩm
            </a>
        </li>
        <li>
            <a href="../logout.php" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
            </a>
        </li>
    </ul>
</div>