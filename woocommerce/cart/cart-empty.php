<?php get_header() ?>
<style>h1 {display: none;} .related-articles{display: none;}</style>
<script>document.querySelector('.blog-detail-page').classList.remove('blog-detail-page');</script>
<main class="cart-page">
	<div class="container">
		<div class="text-center">
			<h2 class="section-title">Giỏ hàng của bạn đang trống</h2>
			<img src="<?php bloginfo('template_directory'); ?>/images/common/empty_cart.png" style="margin: 40px 0;">

			<div class="payment-section"><a href="<?php echo esc_url(get_permalink(woocommerce_get_page_id('shop'))); ?>" class="btn-payment" style="max-width: 265px; margin: auto;">Quay lại mua hàng</a></div>
		</div>

	</div>
</main>