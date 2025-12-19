<?php
require_once 'auth_check.php';
require_once '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = $_GET['id'];

// Lấy dữ liệu sản phẩm hiện tại
$sql = "SELECT * FROM sanpham WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Sản phẩm không tồn tại!";
    exit();
}
$row = $result->fetch_assoc();


// --- XỬ LÝ CẬP NHẬT SẢN PHẨM ---
$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten_sp = $_POST['ten_san_pham'];
    $gia = $_POST['gia'];
    $mo_ta = $_POST['mo_ta'];
    $loai_sp = $_POST['loai_san_pham'];
    $hinh_anh = $row['hinh_anh']; // Giữ ảnh cũ mặc định

    // Nếu có chọn ảnh mới thì upload và thay thế
    if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['name'] != "") {
        $target_dir = "../assets/uploads/";
        $file_name = time() . "_" . basename($_FILES["hinh_anh"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
            $hinh_anh = $file_name; // Cập nhật tên ảnh mới
            
            // Xóa ảnh cũ (Tùy chọn: nếu muốn dọn dẹp server)
            // if (!empty($row['hinh_anh']) && file_exists($target_dir . $row['hinh_anh'])) {
            //     unlink($target_dir . $row['hinh_anh']);
            // }
        } else {
            $error = "Lỗi khi upload file mới.";
        }
    }

    if (empty($error)) {
        // Cập nhật vào Database, bao gồm cột loai_san_pham
        $sql_update = "UPDATE sanpham SET ten_san_pham='$ten_sp', gia=$gia, mo_ta='$mo_ta', hinh_anh='$hinh_anh', loai_san_pham='$loai_sp' WHERE id=$id";
        
        if ($conn->query($sql_update) === TRUE) {
            echo "<script>alert('Cập nhật sản phẩm thành công!'); window.location.href='products.php';</script>";
            exit();
        } else {
            $error = "Lỗi SQL: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm #<?php echo $id; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; background: #f4f7f6; margin: 0; }
        .main-content { margin-left: 250px; padding: 20px; } 
        h1 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }

        /* Form Layout */
        .form-card { 
            max-width: 800px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            margin-top: 20px;
        }
        
        input[type="text"], input[type="number"], input[type="file"], textarea, select { 
            width: 100%; 
            padding: 12px 15px; 
            margin-bottom: 20px; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            box-sizing: border-box; 
            transition: 0.3s;
        }
        input:focus, textarea:focus, select:focus {
             border-color: #3498db; 
             box-shadow: 0 0 5px rgba(52, 152, 219, 0.5);
             outline: none;
        }
        label { display: block; font-weight: 600; margin-bottom: 5px; color: #555; }
        .old-img { width: 100px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 8px; object-fit: cover; }

        .btn-action { padding: 12px 25px; font-size: 16px; border-radius: 8px; cursor: pointer; transition: 0.2s; }
        .btn-save { background: #3498db; color: white; border: none; }
        .btn-save:hover { background: #2980b9; }
        .btn-cancel { background: #95a5a6; color: white; border: none; margin-left: 10px; }
        .btn-cancel:hover { background: #7f8c8d; }
    </style>
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <a href="products.php" style="color: #3498db; text-decoration: none; font-weight: 600;">← Quay lại danh sách sản phẩm</a>
        <h1><i class="fa-solid fa-pen-to-square"></i> Sửa sản phẩm #<?php echo $id; ?></h1>
        
        <?php if($error): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                Lỗi: <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST" enctype="multipart/form-data">
                
                <label for="ten_san_pham">Tên sản phẩm:</label>
                <input type="text" id="ten_san_pham" name="ten_san_pham" value="<?php echo htmlspecialchars($row['ten_san_pham']); ?>" required>

                <div style="display: flex; gap: 20px;">
                    <div style="flex: 1;">
                        <label for="gia">Giá (VNĐ):</label>
                        <input type="number" id="gia" name="gia" value="<?php echo $row['gia']; ?>" required min="1000">
                    </div>
                    <div style="flex: 1;">
                        <label for="loai_san_pham">Phân loại sản phẩm:</label>
                        <select id="loai_san_pham" name="loai_san_pham" required>
                            <option value="">-- Chọn loại --</option>
                            <option value="quan_ao" <?php if($row['loai_san_pham'] == 'quan_ao') echo 'selected'; ?>>Quần áo (S, M, L...)</option>
                            <option value="giay" <?php if($row['loai_san_pham'] == 'giay') echo 'selected'; ?>>Giày dép (36, 37, 38...)</option>
                            <option value="phu_kien" <?php if($row['loai_san_pham'] == 'phu_kien') echo 'selected'; ?>>Phụ kiện (Freesize)</option>
                        </select>
                    </div>
                </div>

                <label>Hình ảnh hiện tại:</label>
                <?php if ($row['hinh_anh']): ?>
                    <img src="../assets/uploads/<?php echo $row['hinh_anh']; ?>" class="old-img" alt="Ảnh SP hiện tại">
                <?php else: ?>
                    <p style="color: #e74c3c;">Chưa có ảnh!</p>
                <?php endif; ?>
                
                <label for="hinh_anh">Chọn ảnh mới (nếu muốn thay đổi):</label>
                <input type="file" id="hinh_anh" name="hinh_anh">

                <label for="mo_ta">Mô tả:</label>
                <textarea id="mo_ta" name="mo_ta" rows="5"><?php echo htmlspecialchars($row['mo_ta']); ?></textarea>

                <button type="submit" class="btn-action btn-save">
                    <i class="fa-solid fa-floppy-disk"></i> Cập nhật
                </button>
                <a href="products.php" class="btn-action btn-cancel">Hủy</a>
            </form>
        </div>
    </div>

</body>
</html>