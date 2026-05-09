<main class="checkout-page">
    <div class="container">
        <h2 class="section-title" style="text-align: left">Thanh toán</h2>
        <?php if ( wc_ship_to_billing_address_only() && WC()->cart->needs_shipping() ) : ?>

        <h4 class="mb-18" style="color: #1B449C;"><?php esc_html_e( 'Billing &amp; Shipping', 'woocommerce' ); ?></h4>
        <?php else : ?>

        <h4><?php esc_html_e( 'Billing details', 'woocommerce' ); ?></h4>

        <?php endif; ?>
        <div class="grid main-grid">
            <form class="form">
                <div class="woocommerce-billing-fields__field-wrapper">
                    <?php
                    $fields = $checkout->get_checkout_fields( 'billing' );

                    foreach ( $fields as $key => $field ) {
                        // woocommerce_form_field( $key, $field, $checkout->get_value( $key ) );
                        if ( $key === 'billing_first_name' ) {
                            $field['class'][] = 'custom-first-name-input-class'; // Thêm class cho input field
                            $field['label_class'][] = 'd-block mb-4'; // Thêm class cho label
                        }
                        woocommerce_form_field( $key, $field, $checkout->get_value( $key ) );
                    }
                    ?>
                </div>
                <div class="mb-14">
                    <span class="d-block mb-4">Phương thức thanh toán</span>
                    <div class="multiple-choices-item">
                        <?php woocommerce_checkout_payment();?>
                    </div>
                </div>
                <button type="submit" class="btn btn-save-payment" name="woocommerce_checkout_place_order"
                    id="place_order" value="Đặt hàng" data-value="Đặt hàng">
                    <span class="granstander-font text-uppercase">Hoàn tất</span>
                </button>

            </form>
            <div class="cart-information">
                <div class="cart-header">
                    <h3>Đơn hàng của bạn</h3>
                    <a href="<?php echo wc_get_cart_url(); ?>"><u>Chỉnh sửa đơn hàng</u></a>
                </div>
                <div class="cart-body">
                    <div class="total d-flex align-items-center justify-content-between">
                        <b>Tổng</b>
                        <b class="text-pink"><?php echo WC()->cart->get_total(); ?></b>
                    </div>
                    <hr>
                    <ul class="cart-list">
                        <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) : 
                            $_product = $cart_item['data'];
                            $product_name = $_product->get_name();
                            $product_quantity = $cart_item['quantity'];
                            $product_price = WC()->cart->get_product_subtotal( $_product, $product_quantity );
                            $product_image = $_product->get_image();
                        ?>
                        <li class="cart-item">
                            <div class="image">
                                <?php echo $product_image; ?>
                            </div>
                            <div class="content">
                                <h4 class="mb-4 granstander-font"><?php echo $product_name; ?></h4>
                                <p>Số lượng: <?php echo $product_quantity; ?></p>
                                <p class="price text-pink"><?php echo $product_price; ?></p>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                </div>
            </div>
        </div>

    </div>
</main>