<style>
    .footer {
        background-color: #222; /* Màu nền tối sang trọng */
        color: #bbb; /* Màu chữ xám nhạt cho dễ đọc trên nền tối */
        padding: 50px 0 20px;
        margin-top: 60px;
        font-size: 14px;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); /* Tự động chia cột responsive */
        gap: 40px;
    }

    .footer-col h3 {
        color: #fff; /* Tiêu đề màu trắng nổi bật */
        font-size: 18px;
        margin-bottom: 20px;
        position: relative;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Gạch chân nhỏ dưới tiêu đề footer cho đẹp */
    .footer-col h3::after {
        content: '';
        display: block;
        width: 50px;
        height: 2px;
        background: #d32f2f; /* Màu đỏ chủ đạo */
        margin-top: 10px;
    }

    .footer-col p {
        line-height: 1.6;
        margin-bottom: 15px;
    }

    /* Links trong footer */
    .footer-links {
        list-style: none;
        padding: 0;
    }

    .footer-links li {
        margin-bottom: 10px;
    }

    .footer-links a {
        color: #bbb;
        text-decoration: none;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .footer-links a:hover {
        color: #fff;
        transform: translateX(5px); /* Hiệu ứng đẩy nhẹ sang phải khi di chuột */
    }

    /* Icon mạng xã hội */
    .social-icons {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }
    .social-icons a {
        width: 35px;
        height: 35px;
        background: #333;
        color: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        text-decoration: none;
        transition: 0.3s;
    }
    .social-icons a:hover {
        background: #d32f2f; /* Đổi màu đỏ khi hover */
    }

    /* Dòng bản quyền dưới cùng */
    .copyright {
        text-align: center;
        border-top: 1px solid #333;
        padding-top: 20px;
        margin-top: 40px;
        color: #777;
    }
</style>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-col">
            <h3><i class="fa-solid fa-shirt" style="color: #d32f2f;"></i> MY SHOP</h3>
            <p>
                Chuyên cung cấp quần áo thể thao, thời trang nam nữ chất lượng cao. 
                Uy tín tạo nên thương hiệu. Cam kết sản phẩm chính hãng 100%.
            </p>
            <div class="social-icons">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h3>Liên kết nhanh</h3>
            <ul class="footer-links">
                <li><a href="index.php"><i class="fa-solid fa-angle-right"></i> Trang chủ</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> Sản phẩm mới</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> Khuyến mãi</a></li>
                <li><a href="#"><i class="fa-solid fa-angle-right"></i> Chính sách đổi trả</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Liên hệ</h3>
            <ul class="footer-links">
                <li>
                    <i class="fa-solid fa-location-dot" style="color: #d32f2f;"></i> 
                     TP.HCM
                </li>
                <li>
                    <i class="fa-solid fa-phone" style="color: #d32f2f;"></i> 
                    <a href="tel:0912345678">0912.345.678</a>
                </li>
                <li>
                    <i class="fa-solid fa-envelope" style="color: #d32f2f;"></i> 
                    <a href="mailto:support@myshop.com">support@myshop.com</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="copyright">
        <p>&copy; <?php echo date("Y"); ?> MY SHOP. All rights reserved. Designed by Gemini.</p>
    </div>
</footer>