<footer class="footer">
    <div class="wave-tail"><img src="<?php bloginfo('template_directory'); ?>/images/common/curve_blue.png"></div>
    <figure class="mascot"><img src="<?php bloginfo('template_directory'); ?>/images/common/footer.png"></figure>
    <div class="container">
        <div class="grid mb-28">
            <div class="footer-col">
                <img class="logo" src="<?php bloginfo('template_directory'); ?>/images/common/logo_white.png">
                <h4 class="text-uppercase mb-12"><?php the_field("ten_cong_ty", 'option');; ?></h4>
                <p class="mb-28"><?php the_field("giay-phep-kinh-doanh", 'option'); ?></p>
                <p class="mb-4"><?php the_field("phonenumber", 'option'); ?></p>
                <p class="mb-4"><?php the_field("address", 'option'); ?></p>
                <p class="mb-4"><?php the_field("email", 'option'); ?></p>
            </div>
            <div class="footer-col fc-2">
                <h4 class="text-uppercase footer-title">Chính sách</h4>
                <p class="mb-4"><a href="/chinh-sach-doi-tra/">Chính sách đổi trả</a></p>
                <p class="mb-4"><a href="/chinh-sach-bao-mat/">Chính sách bảo mật</a></p>
                <p class="mb-4"><a href="/dieu-khoan-dich-vu/">Điều khoản dịch vụ</a></p>
                <p class="mb-4"><a href="/chinh-sach-giao-hang/">Chính sách giao hàng</a></p>
                <p class="mb-28"><a href="/huong-dan-thanh-toan/">Hướng dẫn thanh toán</a></p>
                <p class="mb-4">© Wetee 2024 <br> Developed by Layer Agency</p>
            </div>
            <div class="footer-col">
                <h4 class="text-uppercase footer-title">ĐIỀN EMAIL ĐỂ THAM GIA HÀNH TRÌNH CHĂM RĂNG CÙNG WETEE NHÉ !
                </h4>
                <form>
                    <input type="email" placeholder="Nhập email của bạn" required>
                    <button class="btn btn-outline btn-yellow text-uppercase granstander-font">Gửi</button>
                </form>
                <p class="link-list" style="margin-bottom: 40px;">
                    <a href="#"><img src="<?php bloginfo('template_directory'); ?>/images/icons/lazada.svg"></a>
                    <a href="#"><img src="<?php bloginfo('template_directory'); ?>/images/icons/shopee.svg"></a>
                    <a href="#"><img src="<?php bloginfo('template_directory'); ?>/images/icons/tiki.svg"></a>
                </p>
                <img src="<?php bloginfo('template_directory'); ?>/images/common/BCT.png">
            </div>
        </div>
    </div>
</footer>

<div class="link-list vertical" style="position: fixed; right: 28px; bottom: 40px; z-index: 11;">
    <?php
    $field_instagram = get_field('instagram', 'option');
    $field_zalo = get_field('zalo', 'option');
    $field_message = get_field('message', 'option');
    $field_facebook = get_field('facebook', 'option');
    $field_tiktok = get_field('tiktok', 'option');
    if ($field_instagram) {
        echo '<a href="' . esc_html($field_instagram) . '"><img src="'.get_bloginfo('template_directory').'/images/icons/insta.png"></a>';
    }
    if ($field_zalo) {
        echo '<a href="' . esc_html($field_zalo) . '"><img src="'.get_bloginfo('template_directory').'/images/icons/zalo.png"></a>';
    }
    if ($field_message) {
        echo '<a href="' . esc_html($field_message) . '"><img src="'.get_bloginfo('template_directory').'/images/icons/messenger.png"></a>';
    }
    if ($field_facebook) {
        echo '<a href="' . esc_html($field_facebook) . '"><img src="'.get_bloginfo('template_directory').'/images/icons/facebook.png"></a>';
    }
    if ($field_tiktok) {
        echo '<a href="' . esc_html($field_tiktok) . '"><img src="'.get_bloginfo('template_directory').'/images/icons/tiktok.png"></a>';
    }
    
    ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<script>
jQuery(document).ready(function($) {
    $(".count button[data-cart-item-key]").on("click", function() {
        var cartItemKey = $(this).data("cart-item-key");
        var action = $(this).text(); // "+" hoặc "-"
        var currentQuantity = parseInt($(`button[data-cart-item-key="${cartItemKey}"]`).siblings("span")
            .text());
        if (action === "-" && currentQuantity <= 1) {
            alert("Số lượng không thể nhỏ hơn 1!");
            return;
        }
        $.ajax({
            url: "<?php echo admin_url('admin-ajax.php');?>",
            method: "POST",
            data: {
                action: "update_cart_item_quantity", // Tên action sẽ được xử lý ở PHP
                cart_item_key: cartItemKey,
                action_type: action, // Gửi loại hành động
            },
            success: function(response) {
                if (response.success) {
                    // Cập nhật số lượng trên giao diện
                    $(`button[data-cart-item-key="${cartItemKey}"]`)
                        .siblings("span")
                        .html(response.data.quantity);
                    // Cập nhật giá nếu cần thiết
                    $(`button[data-cart-item-key="${cartItemKey}"]`)
                        .closest(".d-flex")
                        .find(".price")
                        .html(response.data.new_price);
					$('.total_quantity').html(response.data.total_quantity);
                	$('.total_price').html(response.data.total_price);
                } else {
                    alert("Đã xảy ra lỗi: " + response.message);
                }
            },
            error: function() {
                alert("Có lỗi xảy ra khi gửi yêu cầu!");
            },
        });
    });
});
</script>
<script src="<?php bloginfo('template_directory'); ?>/libs/glide/glide.js"></script>
<script src="<?php bloginfo('template_directory'); ?>/js/main.js"></script>
<?php wp_footer(); ?>
</body>

</html>