<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

//do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}

?>
<style>
	.select2-container .select2-selection--single {
		height: auto;
	}

	.select2-container--default .select2-selection--single .select2-selection__arrow {}

	.select2-container .select2-selection--single,
	.woocommerce form .form-row input.input-text {
		border: 1px solid #1B449C !important;
		border-radius: 10px !important;
		display: block !important;
		width: 100% !important;
		padding: 12px 16px !important;
	}

	.select2-container--default .select2-selection--single .select2-selection__arrow {
		top: 50%;
		transform: translateY(-50%);
	}

	.woocommerce form .form-row .required {
		display: none;
	}

	.select2-container--default .select2-selection--single .select2-selection__rendered {
		line-height: 22px;
		padding: 0;
	}
	
	.woocommerce-billing-fields h3 {
		display: none;
	}
	
	h1 {display: none;} 
	
	.related-articles{display: none;} 
	
	.woocommerce-message {display: none;}
</style>
<script>document.querySelector('.blog-detail-page').classList.remove('blog-detail-page');</script>
<main class="checkout-page">
    <div class="container">
        <h2 class="section-title" style="text-align: left">Thanh toán</h2>
        <!-- <?php if ( wc_ship_to_billing_address_only() && WC()->cart->needs_shipping() ) : ?>

        <h4 class="mb-18" style="color: #1B449C;"><?php esc_html_e( 'Billing &amp; Shipping', 'woocommerce' ); ?></h4>
        <?php else : ?>

        

        <?php endif; ?> -->
        <div class="grid main-grid">
            <form name="checkout" method="post" class="checkout woocommerce-checkout"
                action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

                <?php if ( $checkout->get_checkout_fields() ) : ?>

                <?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

                <div class="col2-set" id="customer_details">
                    <div class="col-12">
                        <?php do_action( 'woocommerce_checkout_billing' ); ?>
                    </div>
                </div>

                <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

                <?php endif; ?>

                <?php  do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>

                <!-- <h3 id="order_review_heading"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h3> -->

                <?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

                <div id="order_review" class="woocommerce-checkout-review-order">
                    <?php do_action( 'woocommerce_checkout_order_review' ); ?>
                </div>

                <?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

            </form>

            <?php  do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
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