<?php

/**
 * wetee functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package wetee
 */

if (! defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}


add_filter('wc_price', 'custom_wc_price_format', 10, 3);

function custom_wc_price_format($formatted_price, $price, $args) {
    // Định dạng lại giá theo dạng '1.234.567,000 đ'
    $formatted_price = number_format($price, 3, '.', '.') . ' đ';
    return $formatted_price;
}

add_action('pre_get_posts', 'custom_archive_redirect');
function custom_archive_redirect($query) {
    if (!is_admin() && $query->is_tax('danh-muc-chuong-trinh') && $query->is_main_query()) {
        $query->set('post_type', 'chuong-trinh');
    }
}



/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
remove_action('woocommerce_checkout_order_review', 'woocommerce_order_review', 10);
add_filter('woocommerce_currency_symbol', 'change_existing_currency_symbol', 10, 2);
function change_existing_currency_symbol($currency_symbol, $currency)
{
	switch ($currency) {
		case 'VND':
			$currency_symbol = 'đ';
			break;
	}
	return $currency_symbol;
}

add_theme_support('woocommerce');
add_theme_support('wc-product-gallery-lightbox');
add_theme_support('wc-product-gallery-slider');
// add_theme_support('wc-product-gallery-zoom');


// Ẩn phần đánh giá trong trang quản trị viên (Admin)
add_action('add_meta_boxes', 'remove_reviews_meta_box', 99);
function remove_reviews_meta_box()
{
	remove_meta_box('commentsdiv', 'product', 'normal'); // Loại bỏ box đánh giá
}

if (function_exists('acf_add_options_page')) {
	acf_add_options_page(array(
		'page_title' 	=> 'Theme options', // Title hiển thị khi truy cập vào Options page
		'menu_title'	=> 'Theme options', // Tên menu hiển thị ở khu vực admin
		'menu_slug' 	=> 'theme-settings', // Url hiển thị trên đường dẫn của options page
		'capability'	=> 'edit_posts',
		'redirect'	=> false
	));
}


add_filter('woocommerce_checkout_fields', 'custom_checkout_fields_order');

function custom_checkout_fields_order($fields)
{
	// Lấy trường địa chỉ
	$address = $fields['billing']['billing_address_1'];

	// Lưu trữ trường địa chỉ vào biến tạm thời
	$address_field = $fields['billing']['billing_address_1'];
	unset($fields['billing']['billing_address_1']); // Xóa trường địa chỉ khỏi mảng

	// Chèn trường địa chỉ sau trường điện thoại
	$fields['billing']['billing_phone'] = $fields['billing']['billing_phone'];
	$fields['billing']['billing_address_1'] = $address_field; // Thêm lại trường địa chỉ vào mảng

	return $fields;
}

// Disable WooCommerce default styles
// add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );


add_action('woocommerce_thankyou', 'custom_redirect_after_successful_payment');

function custom_redirect_after_successful_payment($order_id)
{
	if (! $order_id) {
		return;
	}

	// Lấy chi tiết đơn hàng
	$order = wc_get_order($order_id);

	// Kiểm tra xem thanh toán có thành công không
	if ($order->get_status() == 'completed') {
		// Đường dẫn file hoặc trang mà bạn muốn chuyển đến
		$redirect_url = 'http://localhost/wetee/dat-hang-thanh-cong';

		// Chuyển hướng người dùng đến URL tùy chỉnh
		wp_safe_redirect($redirect_url);
		exit;
	}
}



// Enqueue custom script for AJAX payment
add_action('wp_enqueue_scripts', 'custom_enqueue_scripts');
function custom_enqueue_scripts()
{
	if (is_checkout()) {
		wp_enqueue_script('custom-ajax', get_template_directory_uri() . '/js/custom-ajax.js', array('jquery'), null, true);

		// Localize script to pass ajax URL to the script
		wp_localize_script('custom-ajax', 'ajax_params', array(
			'ajax_url' => admin_url('admin-ajax.php'),
		));
	}
}
add_action('wp_ajax_nopriv_custom_process_payment', 'custom_process_payment');
add_action('wp_ajax_custom_process_payment', 'custom_process_payment');

function update_cart_item_quantity()
{
	// Kiểm tra nonce nếu cần thiết (bảo mật)
	// check_ajax_referer('your_nonce', 'security');

	$cart_item_key = sanitize_text_field($_POST['cart_item_key']);
	$action_type = sanitize_text_field($_POST['action_type']);

	// Lấy thông tin giỏ hàng
	$cart = WC()->cart->get_cart();

	if ($action_type === '+') {
		// Tăng số lượng
		foreach ($cart as $key => $item) {
			if ($key === $cart_item_key) {
				WC()->cart->set_quantity($key, $item['quantity'] + 1);
				break;
			}
		}
	} elseif ($action_type === '-') {
		// Giảm số lượng
		foreach ($cart as $key => $item) {
			if ($key === $cart_item_key) {
				WC()->cart->set_quantity($key, max(0, $item['quantity'] - 1)); // Đảm bảo không âm
				break;
			}
		}
	}

	// Lấy số lượng mới và giá mới
	$updated_quantity = WC()->cart->get_cart_item($cart_item_key)['quantity'];
	$line_total = WC()->cart->get_cart_item($cart_item_key)['line_total'];


	// Lấy tổng số lượng và tổng tiền của giỏ hàng
	$total_quantity = WC()->cart->get_cart_contents_count(); // Tổng số lượng
	$total_price = WC()->cart->get_cart_total(); // Tổng tiền

	// Trả về dữ liệu
	wp_send_json_success(array(
		'quantity' => $updated_quantity,
		'new_price' => wc_price($line_total),
		'total_quantity' => $total_quantity, // Tổng số lượng
		'total_price' => $total_price, // Tổng tiền
	));
}
add_action('wp_ajax_update_cart_item_quantity', 'update_cart_item_quantity');
add_action('wp_ajax_nopriv_update_cart_item_quantity', 'update_cart_item_quantity');





function add_to_cart_ajax()
{
	$product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
	$variation_id = isset($_POST['variation_id']) ? absint($_POST['variation_id']) : 0;

	// Thêm sản phẩm vào giỏ hàng
	$added = WC()->cart->add_to_cart($product_id, 1, $variation_id);

	if ($added) {
		// Lấy tổng số lượng sản phẩm trong giỏ hàng sau khi thêm
		$cart_count = WC()->cart->get_cart_contents_count();

		wp_send_json_success(array(
			'message' => 'Sản phẩm đã được thêm vào giỏ hàng.',
			'cart_count' => $cart_count,
		));
	} else {
		wp_send_json_error('Không thể thêm sản phẩm vào giỏ hàng.');
	}
}
add_action('wp_ajax_add_to_cart', 'add_to_cart_ajax');
add_action('wp_ajax_nopriv_add_to_cart', 'add_to_cart_ajax');


function wetee_setup()
{
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on wetee, use a find and replace
		* to change 'wetee' to the name of your theme in all the template files.
		*/
	load_theme_textdomain('wetee', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support('title-tag');

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support('post-thumbnails');

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'wetee_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'wetee_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function wetee_content_width()
{
	$GLOBALS['content_width'] = apply_filters('wetee_content_width', 640);
}
add_action('after_setup_theme', 'wetee_content_width', 0);
function theme_setup()
{
	register_nav_menu('topmenu', __('Top menu'));
}
add_action('init', 'theme_setup');
/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function wetee_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Sidebar', 'wetee'),
			'id'            => 'sidebar-1',
			'description'   => esc_html__('Add widgets here.', 'wetee'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action('widgets_init', 'wetee_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function wetee_scripts()
{
	wp_enqueue_style('wetee-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_style_add_data('wetee-style', 'rtl', 'replace');

	wp_enqueue_script('wetee-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'wetee_scripts');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}
