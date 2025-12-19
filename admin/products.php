<?php
require_once 'auth_check.php';
require_once '../config/db.php';

// Xóa sản phẩm nếu có yêu cầu
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $sql_delete = "DELETE FROM sanpham WHERE id = $id";
    if ($conn->query($sql_delete)) {
        echo "<script>alert('Xóa thành công!'); window.location.href='products.php';</script>";
    } else {
        echo "<script>alert('Lỗi xóa: " . $conn->error . "');</script>";
    }
}

// Lấy danh sách sản phẩm
$sql = "SELECT * FROM sanpham ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; background: #f4f7f6; margin: 0; }
        .main-content { margin-left: 250px; padding: 20px; } 
        h1 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        
        /* CSS cho Bảng */
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 20px; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; vertical-align: middle; }
        th { background: #f8f9fa; color: #555; font-size: 13px; text-transform: uppercase; }
        
        .img-thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid #ccc; }
        
        /* Nút chung */
        .btn { padding: 8px 12px; text-decoration: none; border-radius: 5px; color: white; margin-right: 5px; font-size: 14px; display: inline-flex; align-items: center; gap: 5px; transition: 0.2s; }
        .btn-add { background: #2ecc71; color: white; padding: 12px 20px; font-weight: bold; display: inline-flex; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(46, 204, 113, 0.4); }
        .btn-add:hover { background: #27ae60; }
        .btn-edit { background: #3498db; }
        .btn-edit:hover { background: #2980b9; }
        .btn-delete { background: #e74c3c; }
        .btn-delete:hover { background: #c0392b; }
    </style>
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <h1><i class="fa-solid fa-shirt"></i> Quản lý Sản phẩm</h1>
        
        <a href="product_add.php" class="btn btn-add"><i class="fa-solid fa-plus"></i> Thêm sản phẩm mới</a>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Loại SP</th>
                        <th>Giá (VNĐ)</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <img src="../assets/uploads/<?php echo $row['hinh_anh']; ?>" class="img-thumb" alt="Ảnh SP">
                            </td>
                            <td style="font-weight: 600;"><?php echo $row['ten_san_pham']; ?></td>
                            <td>
                                <?php 
                                    // Hiển thị tên loại sản phẩm cho dễ nhìn
                                    if ($row['loai_san_pham'] == 'giay') echo 'Giày dép';
                                    elseif ($row['loai_san_pham'] == 'quan_ao') echo 'Quần áo';
                                    elseif ($row['loai_san_pham'] == 'phu_kien') echo 'Phụ kiện';
                                    else echo 'Khác';
                                ?>
                            </td>
                            <td style="color: #27ae60; font-weight: 700;"><?php echo number_format($row['gia'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="product_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-edit"><i class="fa-solid fa-pen-to-square"></i> Sửa</a>
                                <a href="products.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Bạn chắc chắn muốn xóa sản phẩm này?');"><i class="fa-solid fa-trash-can"></i> Xóa</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align:center; padding: 50px; background: white; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <i class="fa-solid fa-box-open" style="font-size: 30px; color: #ccc;"></i>
                <p style="font-size: 18px; margin-top: 10px;">Chưa có sản phẩm nào trong cửa hàng.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>