<?php
// admin/index.php
require_once 'auth_check.php';
require_once '../config/db.php';

// Xử lý xóa sản phẩm trực tiếp tại đây cho gọn (nếu có yêu cầu xóa)
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM sanpham WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Đã xóa thành công!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Lỗi: " . $conn->error . "');</script>";
    }
}

// Lấy danh sách sản phẩm mới nhất lên đầu
$sql = "SELECT * FROM sanpham ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Quản Trị - Admin</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f4f4f4; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        .btn-add { display: inline-block; background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #333; color: white; }
        img { width: 60px; height: 60px; object-fit: cover; border-radius: 4px; }
        .btn-action { padding: 5px 10px; color: white; text-decoration: none; border-radius: 3px; font-size: 14px; margin-right: 5px; }
        .btn-edit { background: #007bff; }
        .btn-delete { background: #dc3545; }
    </style>
</head>
<body>
<div style="text-align: right; margin-bottom: 10px;">
    Xin chào, <b><?php echo $_SESSION['user_name']; ?></b> | 
    <a href="logout.php" style="color: red; text-decoration: none;">Đăng xuất ❌</a>
</div>
<div class="container">
    <h1>Quản Lý Sản Phẩm</h1>
    
    <a href="product_add.php" class="btn-add">+ Thêm Giày Mới</a>
    <a href="orders.php" class="btn-add" style="background-color: #ff9800; margin-left: 10px;">📦 Quản Lý Đơn Hàng</a>
    <a href="../index.php" style="float: right; margin-top: 10px;">Ra trang chủ xem</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá (VNĐ)</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>
                        <?php if($row['hinh_anh']): ?>
                            <img src="../<?php echo $row['hinh_anh']; ?>" alt="Anh">
                        <?php endif; ?>
                    </td>
                    <td><?php echo $row['ten_san_pham']; ?></td>
                    <td><?php echo number_format($row['gia']); ?></td>
                    <td>
                        <a href="product_edit.php?id=<?php echo $row['id']; ?>" class="btn-action btn-edit">Sửa</a>
                        
                        <a href="index.php?action=delete&id=<?php echo $row['id']; ?>" 
                           class="btn-action btn-delete"
                           onclick="return confirm('Bạn có chắc chắn muốn xóa đôi giày này không?');">Xóa</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align:center;">Chưa có sản phẩm nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>