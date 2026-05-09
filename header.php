<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package wetee
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <title><?php bloginfo('name'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400..800&family=Grandstander:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/libs/glide/glide.core.min.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/libs/glide/glide.theme.min.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/css/main.css">
	<style>
		.woocommerce form .form-row-first, .woocommerce-page form .form-row-first {
			width: 100%
		}
		.woocommerce-checkout-payment button {
			font-size: 20px !important;
			font-family: 'Grandstander', cursive !important;
			text-transform: uppercase;
			border-radius: 10px !important;
			font-weight: 600 !important;
		}
		
		.header nav .menu-item-has-children {
			position: relative;
		}
		
		.header nav ul.sub-menu {
			display: none;
			flex-direction: column;
			position: static;
			white-space: nowrap;
			border-radius: 10px;
			overflow: hidden;
			padding: 0 0 8px;
		}
		
		.header nav .sub-menu a {
			color: #1B449C;
			margin: 0;
			border: 0;
		}
		
		.header nav .sub-menu a::after {
			display: none;
		}
		
		.header nav .sub-menu li {
			border-bottom: 1px solid #1B449C;
			width: 100%;
		}
		
		.header nav .sub-menu li:last-child {
			border: 0;
		}
		
		.header nav .menu-item-has-children:hover ul.sub-menu {
			display: flex;
		}
		
		@media (min-width: 1024px) {
			.woocommerce form .form-row-first, .woocommerce-page form .form-row-first {
				width: 49%
			}
		}
		
		@media (min-width: 1320px) {
			.header nav ul.sub-menu {
				position: absolute;
				top: 100%;
				left: 0;
				background: #1B449C;
				padding: 2px 8px;
			}
			
			.header nav ul.sub-menu li {
				border-bottom: 1px solid #FFF;
			}
			
			.header nav ul.sub-menu a {
				text-align: left;
				color: #FFF;
			}
		}
	</style>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="header">
        <div class="container">
            <a href="<?php bloginfo('url'); ?>" class="logo">

                <img src="<?php bloginfo('template_directory'); ?>/images/common/logo.svg">
            </a>
            <nav>
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'topmenu',
                        'container' => 'false',
                        'menu_id' => 'top-menu',
                        'menu_class' => 'topmenu'
                    )
                );
                ?>

                <?php
// Kiểm tra nếu có sản phẩm trong giỏ hàng
$active_class = WC()->cart->get_cart_contents_count() > 0 ? 'active' : '';
?>
                <div class="tool-bar">
                    <button class="btn btn-outline" onClick="location.href = '/contact'">Tư vấn ngay</button>
                    <button class="btn btn-icon <?php echo $active_class; ?>"
                        onClick="location.href = '<?php echo wc_get_cart_url(); ?>'"><img
                            src="<?php bloginfo('template_directory'); ?>/images/icons/cart.svg"></button>
                </div>
            </nav>
			<button class="mobile-cart btn btn-icon <?php echo $active_class; ?>"
                        onClick="location.href = '<?php echo wc_get_cart_url(); ?>'"><img
                            src="<?php bloginfo('template_directory'); ?>/images/icons/cart.svg"></button>
            <button class="btn nav-trigger"></button>
        </div>
    </header>