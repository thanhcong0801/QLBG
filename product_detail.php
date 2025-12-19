<?php
session_start();
require_once 'config/db.php';

// Kiểm tra ID sản phẩm
if (!isset($_GET['id'])) {
    header("Location: index.php"); 
    exit();
}

$id = $_GET['id'];

// Lấy thông tin sản phẩm và loại sản phẩm (từ cột loai_san_pham)
$sql = "SELECT * FROM sanpham WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Sản phẩm không tồn tại!";
    exit();
}
$product = $result->fetch_assoc();

// --- LOGIC PHÂN LOẠI SIZE LINH HOẠT ---
// Giả sử cột phân loại là 'loai_san_pham'
$product_type = isset($product['loai_san_pham']) ? $product['loai_san_pham'] : 'quan_ao'; 
$size_filter = ""; // Điều kiện WHERE để lọc size
$display_type = "";

if ($product_type === 'giay') {
    // Nếu là Giày (Size số từ 36-45)
    $size_filter = "WHERE so_size REGEXP '^[0-9]+$' AND CAST(so_size AS UNSIGNED) >= 36 AND CAST(so_size AS UNSIGNED) <= 45";
    $display_type = "Giày (Size số)";
} elseif ($product_type === 'quan_ao') {
    // Nếu là Quần áo (Size chữ S, M, L)
    $size_filter = "WHERE so_size IN ('S', 'M', 'L', 'XL', 'XXL', 'Freesize')"; 
    $display_type = "Quần Áo (Size chữ)";
} else {
    // Phụ kiện hoặc loại khác (chỉ hiển thị Freesize nếu có)
    $size_filter = "WHERE so_size = 'Freesize'";
    $display_type = "Phụ kiện (Freesize)";
}

// Lấy danh sách Size từ DB dựa trên bộ lọc
// Sắp xếp ưu tiên theo số (nếu là số) và sau đó là chữ cái
$sql_sizes = "SELECT id, so_size FROM size " . $size_filter . " ORDER BY CAST(so_size AS UNSIGNED) ASC, so_size ASC";
$sizes = $conn->query($sql_sizes);


// --- XỬ LÝ THÊM VÀO GIỎ HÀNG ---
if (isset($_POST['add_to_cart'])) {
    
    // START: KIỂM TRA ĐĂNG NHẬP
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng!'); window.location.href='login.php';</script>";
        exit();
    }
    // END: KIỂM TRA ĐĂNG NHẬP

    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $size_id = isset($_POST['size_id']) ? intval($_POST['size_id']) : 0; 
    
    // Kiểm tra nếu khách quên chọn size (chỉ áp dụng cho giày/quần áo)
    if ($size_id == 0 && $product_type !== 'phu_kien') { 
        echo "<script>alert('Vui lòng chọn Kích cỡ!'); window.history.back();</script>";
        exit();
    }
    
    // Lấy tên size
    $sql_size = "SELECT so_size FROM size WHERE id = $size_id";
    $size_query = $conn->query($sql_size);
    $size_name = "Freesize";
    
    if ($size_query->num_rows > 0) {
        $size_row = $size_query->fetch_assoc();
        $size_name = $size_row['so_size'];
    }

    // Tạo Key giỏ hàng (ID sản phẩm + ID size)
    $cart_key = $product['id'] . '_' . $size_id;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Chuẩn bị item
    $item = [
        'id' => $product['id'],
        'name' => $product['ten_san_pham'],
        'price' => $product['gia'],
        'image' => $product['hinh_anh'],
        'size' => $size_name,
        'quantity' => $quantity
    ];

    // Cộng dồn hoặc thêm mới
    if (isset($_SESSION['cart'][$cart_key])) {
        $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$cart_key] = $item;
    }

    echo "<script>alert('Đã thêm vào giỏ hàng thành công!'); window.history.back();</script>"; // Thêm window.history.back()
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['ten_san_pham']; ?> - My Shop</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .product-detail-layout {
            display: flex;
            background: var(--card-bg);
            padding: 30px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            gap: 40px;
        }
        .detail-left { flex: 1; }
        .detail-right { flex: 1.5; }
        .main-image { width: 100%; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .product-title { font-size: 32px; font-weight: 700; color: var(--text-color); }
        .product-price { font-size: 30px; color: var(--primary-color); font-weight: 800; margin: 15px 0; padding: 10px 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee; }
        .form-group-qty { display: flex; align-items: center; gap: 20px; margin-bottom: 25px; }
        .size-options { display: flex; flex-wrap: wrap; gap: 10px; }
        .size-radio { display: none; }
        .size-label { padding: 8px 15px; border: 2px solid #ddd; border-radius: 6px; cursor: pointer; font-weight: 500; transition: all 0.2s; background: #fff; }
        .size-radio:checked + .size-label { border-color: var(--primary-color); background: var(--primary-color); color: white; box-shadow: 0 2px 5px rgba(211, 47, 47, 0.3); }
        @media (max-width: 768px) { .product-detail-layout { flex-direction: column; } }
    </style>
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <div style="margin: 20px 0; font-size: 14px; color: #777;">
            <a href="index.php" style="color: #555;">Trang chủ</a> / <span>Chi tiết sản phẩm</span>
        </div>

        <div class="product-detail-layout">
            <div class="detail-left">
                <img src="assets/uploads/<?php echo $product['hinh_anh']; ?>" alt="<?php echo $product['ten_san_pham']; ?>" class="main-image">
            </div>

            <div class="detail-right">
                <h1 class="product-title"><?php echo $product['ten_san_pham']; ?></h1>
                
                <div class="product-price">
                    <?php echo number_format($product['gia'], 0, ',', '.'); ?>đ
                </div>
                
                <form method="POST">
                    
                    <h4 style="margin-top: 25px; margin-bottom: 10px; color: #555;">
                        Chọn Kích cỡ:
                    </h4>
                    
                    <div class="size-options">
                        <?php if ($sizes->num_rows > 0): ?>
                            <?php while($size_row = $sizes->fetch_assoc()): ?>
                                <input type="radio" id="size_<?php echo $size_row['id']; ?>" name="size_id" value="<?php echo $size_row['id']; ?>" class="size-radio" required>
                                <label for="size_<?php echo $size_row['id']; ?>" class="size-label"><?php echo $size_row['so_size']; ?></label>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p style="color:red; font-weight: bold;">Không có size phù hợp cho loại sản phẩm này!</p>
                            <input type="hidden" name="size_id" value="0">
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group-qty" style="margin-top: 25px;">
                        <label for="quantity" style="font-weight: 600; color: #555;">Số lượng:</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" style="width: 80px; padding: 10px; margin: 0;">
                    </div>
                    
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    
                    <button type="submit" name="add_to_cart" class="btn btn-primary" style="padding: 15px 30px; font-size: 18px; margin-top: 30px;">
                        <i class="fa-solid fa-cart-plus"></i> THÊM VÀO GIỎ HÀNG
                    </button>
                </form>

                <h4 style="margin-top: 40px; border-top: 1px solid #eee; padding-top: 20px; color: var(--primary-color);">Mô tả chi tiết</h4>
                <div class="product-desc" style="color: #555; line-height: 1.6;">
                    <?php 
                        echo !empty($product['mo_ta']) ? nl2br($product['mo_ta']) : "Sản phẩm chính hãng, chất liệu thoáng mát, phù hợp với mọi hoạt động thể thao. Đang cập nhật chi tiết hơn..."; 
                    ?>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

</body>
</html>