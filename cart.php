<?php
// cart.php
include 'config/db.php'; 

// Kiểm tra session để tránh lỗi
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- PHẦN 1: GIỮ NGUYÊN LOGIC PHP CỦA BẠN (Xử lý Size) ---
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    // Lấy size_id (mặc định là 0 nếu không có)
    $size_id = isset($_POST['size_id']) ? intval($_POST['size_id']) : 0; 
    $quantity = intval($_POST['quantity']);

    // Kiểm tra nếu khách quên chọn size
    if ($size_id == 0) {
        echo "<script>alert('Vui lòng chọn Size!'); window.history.back();</script>";
        exit();
    }

    // Lấy thông tin sản phẩm
    $sql = "SELECT * FROM sanpham WHERE id = $product_id";
    $product = $conn->query($sql)->fetch_assoc();
    
    // Lấy tên size từ bảng size
    $sql_size = "SELECT so_size FROM size WHERE id = $size_id";
    $size_query = $conn->query($sql_size);
    $size_name = "Freesize"; // Giá trị mặc định
    
    if ($size_query->num_rows > 0) {
        $size_row = $size_query->fetch_assoc();
        $size_name = $size_row['so_size'];
    }

    // Tạo mã duy nhất cho sản phẩm trong giỏ (ID sản phẩm + ID size)
    $cart_key = $product_id . '_' . $size_id;

    // Chuẩn bị dữ liệu món hàng
    $item = [
        'id' => $product['id'],
        'name' => $product['ten_san_pham'],
        'image' => $product['hinh_anh'],
        'price' => $product['gia'],
        'size' => $size_name, // QUAN TRỌNG: Lưu tên size
        'quantity' => $quantity
    ];

    // Lưu vào SESSION
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$cart_key])) {
        $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$cart_key] = $item;
    }
}

// --- PHẦN 2: XỬ LÝ XÓA SẢN PHẨM ---
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['key'])) {
    $key = $_GET['key'];
    unset($_SESSION['cart'][$key]);
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ Hàng Của Bạn</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <h2 class="text-center" style="margin: 30px 0; color: #333;">Giỏ Hàng Của Bạn</h2>

        <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
            
            <div class="card"> <table>
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_bill = 0;
                        foreach ($_SESSION['cart'] as $key => $item): 
                            $subtotal = $item['price'] * $item['quantity'];
                            $total_bill += $subtotal;
                        ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <img src="assets/uploads/<?php echo $item['image']; ?>" style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px; border: 1px solid #eee;">
                                    <div>
                                        <div style="font-weight: 600; font-size: 16px;"><?php echo $item['name']; ?></div>
                                        <div style="font-size: 13px; color: #777; margin-top: 5px;">
                                            Phân loại: <span style="font-weight: bold; color: #333; background: #eee; padding: 2px 6px; border-radius: 4px;"><?php echo isset($item['size']) ? $item['size'] : 'Freesize'; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo number_format($item['price'], 0, ',', '.'); ?>đ</td>
                            <td>
                                <span style="background: #f0f0f0; padding: 5px 15px; border-radius: 5px; font-weight: bold;">
                                    <?php echo $item['quantity']; ?>
                                </span>
                            </td>
                            <td style="color: #d32f2f; font-weight: bold; font-size: 16px;">
                                <?php echo number_format($subtotal, 0, ',', '.'); ?>đ
                            </td>
                            <td>
                                <a href="cart.php?action=remove&key=<?php echo $key; ?>" onclick="return confirm('Xóa món này?')" 
                                   style="color: #999; font-size: 18px; transition: 0.3s;" onmouseover="this.style.color='red'" onmouseout="this.style.color='#999'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div style="margin-top: 30px; padding-top: 20px; border-top: 1px dashed #ddd; text-align: right;">
                    <div style="font-size: 18px; margin-bottom: 20px;">
                        Tổng cộng: <span style="font-size: 26px; color: #d32f2f; font-weight: 800;"><?php echo number_format($total_bill, 0, ',', '.'); ?> VNĐ</span>
                    </div>
                    
                    <div style="display: flex; justify-content: flex-end; gap: 15px;">
                        <a href="index.php" class="btn btn-outline">← Mua thêm</a>
                        
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="checkout.php" class="btn btn-primary" style="padding: 12px 30px; font-size: 16px;">
                                THANH TOÁN NGAY <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary">Đăng nhập để thanh toán</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <div class="card text-center" style="padding: 60px;">
                <i class="fa-solid fa-cart-arrow-down" style="font-size: 80px; color: #eee; margin-bottom: 20px;"></i>
                <p style="font-size: 18px; color: #777;">Giỏ hàng của bạn đang trống trơn!</p>
                <a href="index.php" class="btn btn-primary">Đi mua sắm ngay</a>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>

</body>
</html>