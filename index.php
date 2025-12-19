<?php
session_start();
require_once 'config/db.php';

// Logic thêm vào giỏ hàng ở trang chủ (chủ yếu là cho những sản phẩm không cần size, ví dụ: Quả bóng)
// Xử lý thêm nhanh vào giỏ hàng (chỉ dành cho sản phẩm không size)
if (isset($_POST['add_to_cart_nosize'])) {
    
    // START: KIỂM TRA ĐĂNG NHẬP
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng!'); window.location.href='login.php';</script>";
        exit();
    }
    // END: KIỂM TRA ĐĂNG NHẬP
    
    $id = $_POST['product_id'];
    $name = $_POST['product_name'];
    $price = $_POST['product_price'];
    $image = $_POST['product_image'];
    $quantity = 1;

    // Key mặc định cho sản phẩm không size (ID_0)
    $key = $id . '_0'; 

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$key])) {
        $_SESSION['cart'][$key]['quantity'] += 1;
    } else {
        $_SESSION['cart'][$key] = [
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'image' => $image,
            'size' => 'Freesize',
            'quantity' => $quantity
        ];
    }
    
    echo "<script>alert('Đã thêm vào giỏ hàng!'); window.history.back();</script>"; // Thêm window.history.back() để tránh lỗi F5
}

// Lấy danh sách sản phẩm mới nhất từ DB
$sql = "SELECT * FROM sanpham ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cửa Hàng Quần Áo - My Shop</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS Riêng cho trang chủ */
        .banner { 
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); 
            color: white;
            padding: 60px 20px; 
            text-align: center; 
            margin-bottom: 40px; 
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 30px; }
        
        /* Thẻ sản phẩm */
        .product-card { 
            background: var(--card-bg); 
            border-radius: 15px; 
            overflow: hidden; 
            transition: all 0.3s ease; 
            box-shadow: var(--shadow);
        }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .product-img { width: 100%; height: 280px; object-fit: cover; transition: transform 0.5s; }
        .product-card:hover .product-img { transform: scale(1.05); }
        .product-info { padding: 20px; text-align: center; }
        .product-name { font-size: 16px; margin: 10px 0; height: 44px; overflow: hidden; color: #333; line-height: 1.4; }
        .product-price { color: var(--primary-color); font-weight: 800; font-size: 20px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="banner">
        <div class="container">
            <h1>Bộ Sưu Tập Mới Nhất</h1>
            <p>Thời trang và phụ kiện thể thao chính hãng</p>
        </div>
    </div>

    <div class="container">
        <h2 style="text-align: center; margin-bottom: 30px; text-transform: uppercase; color: #333;">Sản phẩm nổi bật</h2>
        
        <div class="product-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <a href="product_detail.php?id=<?php echo $row['id']; ?>" style="overflow: hidden; display: block;">
                            <img src="assets/uploads/<?php echo $row['hinh_anh']; ?>" class="product-img" alt="<?php echo $row['ten_san_pham']; ?>">
                        </a>
                        
                        <div class="product-info">
                            <h3 class="product-name">
                                <a href="product_detail.php?id=<?php echo $row['id']; ?>">
                                    <?php echo $row['ten_san_pham']; ?>
                                </a>
                            </h3>
                            <div class="product-price"><?php echo number_format($row['gia'], 0, ',', '.'); ?>đ</div>
                            
                            <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" style="width: 100%; padding: 12px 0;">
                                <i class="fa-solid fa-eye"></i> XEM CHI TIẾT
                            </a>
                            
                            <?php 
                                // Giả định cột phan_loai là 'phu_kien' (không cần size)
                                if (isset($row['phan_loai']) && $row['phan_loai'] == 'phu_kien'): 
                            ?>
                            <form method="POST" action="">
                                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="product_name" value="<?php echo $row['ten_san_pham']; ?>">
                                <input type="hidden" name="product_price" value="<?php echo $row['gia']; ?>">
                                <input type="hidden" name="product_image" value="<?php echo $row['hinh_anh']; ?>">
                                <button type="submit" name="add_to_cart_nosize" class="btn btn-outline" style="width: 100%; margin-top: 5px;">
                                    THÊM NHANH
                                </button>
                            </form>
                            <?php endif; ?>

                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; width: 100%;">Chưa có sản phẩm nào được bày bán.</p>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

</body>
</html>