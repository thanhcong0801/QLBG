<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Reset cơ bản cho navbar */
    .navbar {
        background-color: #ffffff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1); /* Đổ bóng nhẹ */
        position: sticky; /* Dính lên đầu khi cuộn chuột */
        top: 0;
        z-index: 1000;
        padding: 0 20px;
    }

    .nav-container {
        max-width: 1200px;
        margin: 0 auto;
        height: 70px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Logo */
    .nav-logo {
        font-size: 24px;
        font-weight: 800;
        color: #333;
        text-decoration: none;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .nav-logo i { color: #d32f2f; /* Màu đỏ điểm nhấn */ }

    /* Menu Links */
    .nav-menu {
        display: flex;
        gap: 25px;
        align-items: center;
    }

    .nav-link {
        text-decoration: none;
        color: #555;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .nav-link:hover {
        color: #d32f2f; /* Màu khi di chuột vào */
    }

    /* Nút Đăng nhập/Đăng ký đặc biệt hơn chút */
    .btn-auth {
        padding: 8px 20px;
        border-radius: 20px;
        border: 1px solid #333;
    }
    .btn-auth:hover {
        background: #333;
        color: #fff !important;
    }

    /* Icon giỏ hàng có số lượng */
    .cart-icon-wrapper {
        position: relative;
    }
    .cart-count {
        position: absolute;
        top: -8px;
        right: -10px;
        background: #d32f2f;
        color: white;
        font-size: 11px;
        font-weight: bold;
        width: 18px;
        height: 18px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
    }
    
    /* Responsive: Ẩn bớt khi màn hình nhỏ (Cơ bản) */
    @media (max-width: 768px) {
        .nav-text { display: none; } /* Ẩn chữ, chỉ hiện icon trên mobile */
    }
</style>

<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="nav-logo">
            <i class="fa-solid fa-shirt"></i> MY SHOP
        </a>

        <div class="nav-menu">
            <a href="index.php" class="nav-link">
                <i class="fa-solid fa-house"></i> <span class="nav-text">Trang chủ</span>
            </a>

            <?php if(isset($_SESSION['user_id'])): ?>
                
                <a href="history.php" class="nav-link">
                    <i class="fa-solid fa-clock-rotate-left"></i> <span class="nav-text">Lịch sử</span>
                </a>
                
                <span class="nav-link" style="color: #333; cursor: default;">
                    <i class="fa-solid fa-user-circle"></i> 
                    <span class="nav-text">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                </span>

                <a href="logout.php" class="nav-link btn-auth" style="border-color: #d32f2f; color: #d32f2f;">
                    <i class="fa-solid fa-right-from-bracket"></i> Thoát
                </a>

            <?php else: ?>
                
                <a href="login.php" class="nav-link">Đăng nhập</a>
                <a href="register.php" class="nav-link btn-auth">Đăng ký</a>

            <?php endif; ?>

            <a href="cart.php" class="nav-link cart-icon-wrapper">
                <i class="fa-solid fa-cart-shopping" style="font-size: 20px;"></i>
                <span class="cart-count">
                    <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                </span>
            </a>
        </div>
    </div>
</nav>