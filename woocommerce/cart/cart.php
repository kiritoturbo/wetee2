<?php

/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.9.0
 */

defined('ABSPATH') || exit;

//do_action('woocommerce_before_cart'); 
?>


<?php
function get_total_quantity_in_cart()
{
    $cart = WC()->cart->get_cart();
    $total_quantity = 0;
    foreach ($cart as $cart_item) {
        $total_quantity += $cart_item['quantity'];
    }
    return $total_quantity;
}

$total_quantity = get_total_quantity_in_cart();
?>
<style>h1 {display: none;} .related-articles{display: none;}</style>
<script>document.querySelector('.blog-detail-page').classList.remove('blog-detail-page');</script>
<main class="cart-page">
    <div class="container">
        <h2 class="section-title mb-18" style="text-align: left">Giỏ hàng của bạn</h2>
        <!-- <h4 class="mb-18" style="color: #1B449C;">TỔNG CỘNG (<?php echo $total_quantity; ?> sản phẩm)
            <?php wc_cart_totals_subtotal_html(); ?></h4> -->
        <div class="grid grid-md-2">
            <ul class="cart-list">
                <!-- <?php
                        // Lặp qua các sản phẩm trong giỏ hàng của WooCommerce
                        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                            // Lấy thông tin sản phẩm
                            $product = $cart_item['data'];

                            // Lấy URL hình ảnh sản phẩm
                            $thumbnail_url = get_the_post_thumbnail_url($product->get_id(), 'thumbnail');
                        ?>
                <li class="cart-item" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                    <div class="image">
                        <?php if ($thumbnail_url) : ?>
                        <img src="<?php echo esc_url($thumbnail_url); ?>"
                            alt="<?php echo esc_attr($product->get_name()); ?>">
                        <?php else : ?>
                        <img src="" alt="Ảnh sản phẩm">
                        <?php endif; ?>
                    </div>
                    <div class="content">
                        <h4 class="mb-4 granstander-font"><?php echo esc_attr($product->get_name()); ?></h4>
                        <p class="mb-14">Thể tích 30ml</p>
                        <a href="<?php echo esc_url(WC()->cart->get_remove_url($cart_item_key)); ?>" class="delete"><img
                                src="<?php bloginfo('template_directory'); ?>/images/icons/close.svg"></a>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="count">
                                <button data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">-</button>
                                <span><?php echo esc_attr($cart_item['quantity']); ?></span>
                                <button data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">+</button>

                            </div>

                            <p class="price text-pink"><?php echo wc_price($cart_item['line_total']); ?></p>
                        </div>
                    </div>
                </li>
                <?php } ?> -->

                <?php
                // Lặp qua các sản phẩm trong giỏ hàng của WooCommerce
                foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                    // Lấy thông tin sản phẩm
                    $product = $cart_item['data'];

                    // Kiểm tra nếu sản phẩm là một biến thể
                    if ($product->is_type('variation')) {
                        // Lấy hình ảnh của biến thể
                        $variation_id = $product->get_id();
                        $thumbnail_url = get_the_post_thumbnail_url($variation_id, 'thumbnail');
                    } else {
                        // Lấy hình ảnh của sản phẩm chính (đối với sản phẩm đơn giản)
                        $thumbnail_url = get_the_post_thumbnail_url($product->get_id(), 'thumbnail');
                    }

                    // Nếu không có hình ảnh, sử dụng hình ảnh mặc định
                    if (!$thumbnail_url) {
                        $thumbnail_url = wc_placeholder_img_src(); // Sử dụng hình ảnh placeholder mặc định của WooCommerce
                    }
                ?>
                    <li class="cart-item" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                        <div class="image text-center">
                            <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($product->get_name()); ?>">
                        </div>
                        <div class="content">
                            <h4 class="mb-4 granstander-font"><?php echo esc_attr($product->get_name()); ?></h4>
                            <a href="<?php echo esc_url(WC()->cart->get_remove_url($cart_item_key)); ?>" class="delete"><img
                                    src="<?php bloginfo('template_directory'); ?>/images/icons/close.svg"></a>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="count">
                                    <button data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">-</button>
                                    <span><?php echo esc_attr($cart_item['quantity']); ?></span>
                                    <button data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">+</button>
                                </div>
                                <p class="price text-pink"><?php echo wc_price($cart_item['line_total']); ?></p>
                            </div>
                        </div>
                    </li>
                <?php } ?>


            </ul>

            <div class="payment-section">
                <h3 class="text-uppercase mb-4" style="color: #1B449C;">Thông tin đơn hàng</h3>
				<p class="d-flex align-items-center justify-content-between mb-4" style="color: #1B449C;">
					<b>Tổng sản phẩm</b>
					<b class="total_quantity"><?php echo $total_quantity; ?></b>
				</p>
				<p class="d-flex align-items-center justify-content-between mb-18" style="color: #1B449C;">
					<b>Tổng tiền</b>
					<b class="total_price"><?php wc_cart_totals_subtotal_html(); ?></b>
				</p>

                <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="btn-payment mb-18">
                    <img src="<?php bloginfo('template_directory'); ?>/images/icons/purchase.svg">
                    <span>Thanh toán ngay</span>
                </a>

                <a class="d-flex align-items-center" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">
                    <img class="mr-8" src="<?php bloginfo('template_directory'); ?>/images/icons/return.svg"
                        alt="Icon Return">
                    <u><b>Tiếp tục mua hàng</b></u>
                </a>

            </div>
        </div>
    </div>
</main>