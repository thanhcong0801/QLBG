<?php
require_once 'auth_check.php';
require_once '../config/db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten_sp = $_POST['ten_san_pham'];
    $gia = $_POST['gia'];
    $mo_ta = $_POST['mo_ta'];
    $loai_sp = $_POST['loai_san_pham']; // Lấy loại sản phẩm

    // Xử lý upload ảnh
    $hinh_anh = "";
    if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['name'] != "") {
        $target_dir = "../assets/uploads/";
        
        // Tạo tên file duy nhất để tránh trùng và lỗi ký tự tiếng Việt
        // Ví dụ: 1765488061_ten_file.avif
        $file_name = time() . "_" . basename($_FILES["hinh_anh"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
            $hinh_anh = $file_name;
        } else {
            $error = "Lỗi khi upload file.";
        }
    }

    if (empty($error)) {
        // Lưu vào bảng sanpham, bao gồm cột loai_san_pham
        $sql = "INSERT INTO sanpham (ten_san_pham, gia, mo_ta, hinh_anh, loai_san_pham) 
                VALUES ('$ten_sp', $gia, '$mo_ta', '$hinh_anh', '$loai_sp')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Thêm sản phẩm thành công!'); window.location.href='products.php';</script>"; 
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
    <title>Thêm sản phẩm mới</title>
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

        .btn-action { padding: 12px 25px; font-size: 16px; border-radius: 8px; cursor: pointer; transition: 0.2s; }
        .btn-save { background: #2ecc71; color: white; border: none; }
        .btn-save:hover { background: #27ae60; }
        .btn-cancel { background: #95a5a6; color: white; border: none; margin-left: 10px; }
        .btn-cancel:hover { background: #7f8c8d; }
    </style>
</head>
<body>

    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <h1><i class="fa-solid fa-plus-circle"></i> Thêm sản phẩm mới</h1>
        
        <?php if($error): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                Lỗi: <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST" enctype="multipart/form-data">
                
                <label for="ten_san_pham">Tên sản phẩm:</label>
                <input type="text" id="ten_san_pham" name="ten_san_pham" required>

                <div style="display: flex; gap: 20px;">
                    <div style="flex: 1;">
                        <label for="gia">Giá (VNĐ):</label>
                        <input type="number" id="gia" name="gia" required min="1000">
                    </div>
                    <div style="flex: 1;">
                        <label for="loai_san_pham">Phân loại sản phẩm:</label>
                        <select id="loai_san_pham" name="loai_san_pham" required>
                            <option value="">-- Chọn loại --</option>
                            <option value="quan_ao">Quần áo (S, M, L...)</option>
                            <option value="giay">Giày dép (36, 37, 38...)</option>
                            <option value="phu_kien">Phụ kiện (Freesize)</option>
                        </select>
                    </div>
                </div>

                <label for="hinh_anh">Hình ảnh:</label>
                <input type="file" id="hinh_anh" name="hinh_anh" required>

                <label for="mo_ta">Mô tả:</label>
                <textarea id="mo_ta" name="mo_ta" rows="5"></textarea>

                <button type="submit" class="btn-action btn-save">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Lưu sản phẩm
                </button>
                <a href="products.php" class="btn-action btn-cancel">Hủy</a>
            </form>
        </div>
    </div>

</body>
</html>