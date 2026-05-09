<?php
// Đặt mã này vào tệp template phù hợp (ví dụ: page-thank-you.php) hoặc sử dụng hàm hook thích hợp trong WooCommerce
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Ngăn truy cập trực tiếp
}

// Lấy thông tin đơn hàng
$order_id = absint( get_query_var( 'order-received' ) );
$order = wc_get_order( $order_id );

if ( $order ) : ?>
<style>
	h1 {display: none;} 
</style>
<script>document.querySelector('.blog-detail-page').classList.remove('blog-detail-page');</script>
<main class="thank-you-page">
    <div class="container">
        <div class="content">
            <div class="content-header">
                <div class="d-flex align-items-center">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/images/icons/check.png' ); ?>"
                        class="mr-18">
                    <div>
                        <h3 class="granstander-font text-uppercase">
                            <?php _e( 'Đặt hàng thành công', 'woocommerce' ); ?></h3>
                        <p><?php _e( 'Mã đơn hàng: ', 'woocommerce' ); ?><b>#<?php echo esc_html( $order->get_order_number() ); ?></b>
                        </p>
                    </div>
                </div>
            </div>
            <div class="content-body">
                <div>
                    <h3 class="text-center mb-18"><?php _e( 'Thông tin đơn hàng', 'woocommerce' ); ?></h3>
                    <p class="grid grid-2 mb-4">
                        <span><?php _e( 'Thời gian', 'woocommerce' ); ?></span>
                        <span
                            class="text-right"><?php echo esc_html( date_i18n( wc_date_format(), strtotime( $order->get_date_created() ) ) ); ?></span>
                    </p>
                    <p class="grid grid-2 mb-4">
                        <span><?php _e( 'Tổng sản phẩm', 'woocommerce' ); ?></span>
                        <span class="text-right"><?php echo esc_html( $order->get_item_count() ); ?></span>
                    </p>
                    <p class="grid grid-2 mb-4">
                        <span><?php _e( 'Tổng tiền', 'woocommerce' ); ?></span>
                        <span
                            class="text-right"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></span>
                    </p>
                </div>
                <hr>
                <div>
                    <h3 class="text-center mb-18"><?php _e( 'Thông tin giao hàng', 'woocommerce' ); ?></h3>
                    <p class="grid grid-2 mb-4">
                        <span><?php _e( 'Tên khách hàng', 'woocommerce' ); ?></span>
                        <span
                            class="text-right"><?php echo esc_html( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ); ?></span>
                    </p>
                    <p class="grid grid-2 mb-4">
                        <span><?php _e( 'Số điện thoại', 'woocommerce' ); ?></span>
                        <span class="text-right"><?php echo esc_html( $order->get_billing_phone() ); ?></span>
                    </p>
                    <p class="grid grid-2 mb-4">
                        <span><?php _e( 'Địa chỉ', 'woocommerce' ); ?></span>

                        <?php $billing_address_meta = $order->get_meta( '_billing_address_index' );?>
                        <span class="text-right"><?php if ( ! empty( $billing_address_meta ) ) {
							echo  $billing_address_meta ;
						} else {
							echo 'Không có thông tin địa chỉ thanh toán.';
						} ?>,
                            <?php // echo esc_html( $order->get_billing_city() ); ?></span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
<?php else : ?>
<p><?php _e( 'Đơn hàng không tồn tại.', 'woocommerce' ); ?></p>
<?php endif; ?>