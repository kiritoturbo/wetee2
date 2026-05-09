<?php get_header(); ?>
<?php global $product;

$product_id = get_the_ID();
$product = wc_get_product($product_id);
$product_images = get_post_meta($product_id, 'product_images', true);
$image_id  = get_post_thumbnail_id($product_id);
$image_url = wp_get_attachment_image_url($image_id, 'full');
?>

<main class="product-detail-page">
	<section class="hero">
		<div class="container">
			<div class="grid product">
				<?php
				/**
				 * Hook: woocommerce_before_single_product_summary.
				 *
				 * @hooked woocommerce_show_product_sale_flash - 10
				 * @hooked woocommerce_show_product_images - 20
				 */
				// do_action('woocommerce_before_single_product_summary');
				?>
				<?php
				if ($image_url) {
					echo '<div class="image product-image" style="background-image: url(' . esc_url($image_url) . ')"></div>';
				}
				?>
				<div class=" content">
					<p class="cate-name"><?php echo get_field('age_range') ?></p>
					<h1 class="name"><?php the_title(); ?></h1>
					<img src="<?php bloginfo('template_directory'); ?>/images/stars/rating.svg">
					<!-- <p class="price">
						<span
							class="text-pink mr-8"><?php echo ($product->get_sale_price() ? wc_price($product->get_sale_price()) : $product->get_price_html()); ?></span>
						<?php if ($product->get_regular_price() != $product->get_sale_price() && $product->get_sale_price()) : ?>
							<del>
								<?php
								echo wc_price($product->get_regular_price());
								?></del>
						<?php endif; ?>
					</p> -->
					<p class="price">
						<!-- <span class="text-pink mr-8"> -->
						<?php
						// Kiểm tra xem có biến thể nào đang được chọn không
						if ($product->is_type('variable')) {
							// Lấy biến thể đầu tiên
							$variations = $product->get_available_variations();
							$first_variation = reset($variations); // Lấy biến thể đầu tiên
							$variation_id = $first_variation['variation_id'];
							$variation = new WC_Product_Variation($variation_id);

							$sale_price = $variation->get_sale_price();
							$regular_price = $variation->get_regular_price();

							// Hiển thị giá của biến thể đầu tiên
							// echo wc_price($variation->get_price());
							// Hiển thị giá khuyến mãi trong thẻ <span>
							if ($sale_price) {
								echo "<span class='text-pink mr-8'>" . wc_price($sale_price) . "</span>";
							} else {
								// Nếu không có giá khuyến mãi, hiển thị giá hiện tại
								echo "<span class='text-pink mr-8'>" . wc_price($variation->get_price()) . "</span>";
							}

							// Hiển thị giá gốc trong thẻ <del> nếu có
							if ($regular_price && $regular_price != $sale_price) {
								echo "<del id='regular_price'>" . wc_price($regular_price) . "</del>";
							}
						} else {
							// Nếu không có biến thể nào được chọn, hiển thị giá gốc hoặc giá khuyến mãi
							echo '<span class="text-pink mr-8">' . ($product->get_sale_price() ? wc_price($product->get_sale_price()) : $product->get_price_html()) . '</span>';
						}
						?>
						<!-- </span> -->
						<?php if ($product->get_regular_price() != $product->get_sale_price() && $product->get_sale_price()) : ?>
							<del>
								<?php echo wc_price($product->get_regular_price()); ?>
							</del>
						<?php endif; ?>
					</p>

					<div class="attributes">
						<?php
						$product = wc_get_product($product_id);
						if ($product && $product->is_type('variable')) {
							$variations = $product->get_available_variations();
							$attributes = $product->get_variation_attributes();
							if (!empty($attributes)) {
								foreach ($attributes as $attribute_name => $options) {
									$attribute_label = wc_attribute_label($attribute_name);
						?>
									<h4 class="mb-4"><?php echo esc_html($attribute_label); ?></h4>
									<div class="d-flex align-items-center mb-18">
										<?php
										$index = 0;
										// foreach ($options as $option) {
										// 	$is_active = ($index == 0) ? 'active' : '';
										// 
										?>
										<!-- // 	<span class="attribute-item <?php echo esc_attr($is_active); ?> mr-8"><?php echo esc_html($option); ?></span> -->
										<?php
										// 	$index++;
										// }
										// foreach ($options as $option) {
										// 	$variation_id = ''; // Lấy variation ID từ cơ sở dữ liệu của WooCommerce
										// 	foreach ($variations as $variation) {
										// 		if ($variation['attributes']['attribute_' . $attribute_name] == $option) {
										// 			$variation_id = $variation['variation_id'];
										// 			break;
										// 		}
										// 	}
										// 	$is_active = ($index == 0) ? 'active' : '';
										// 
										?>
										<!-- // 	<span class="attribute-item <?php echo esc_attr($is_active); ?> mr-8" data-variation-id="<?php echo esc_attr($variation_id); ?>"> -->
										<!-- // 		<?php echo esc_html($option); ?> -->
										<!-- // 	</span> -->
										<?php
										// 	$index++;
										// }
										foreach ($options as $option) {
											$variation_id = '';
											$price = ''; // Khởi tạo biến giá
											$sale_price = ''; // Khởi tạo giá khuyến mãi
											$regular_price = ''; // Khởi tạo giá gốc
											$image_url = '';

											// Lấy tên tùy chọn bằng tiếng Việt
											$term = get_term_by('slug', $option, $attribute_name);
											$option_name = $term ? $term->name : $option;


											// Lấy nhãn thuộc tính (bằng tiếng Việt nếu có)
											$attribute_label = wc_attribute_label($attribute_name);
											// Lấy thông tin của từng variation
											foreach ($variations as $variation) {
												if ($variation['attributes']['attribute_' . $attribute_name] == $option) {
													$variation_id = $variation['variation_id'];
													$price = wc_price($variation['display_price']); // Giá hiển thị
													// $sale_price = wc_price($variation['display_regular_price']); // Giá khuyến mãi nếu có
													$sale_price = $variation['display_price'] < $variation['display_regular_price'] ? wc_price($variation['display_price']) : '';
													// $regular_price = wc_price($variation['display_regular_price']); // Giá thường
													$regular_price = wc_price($variation['display_regular_price']);
													$image_url = wp_get_attachment_image_url($variation['image_id'], 'full'); // Lấy URL hình ảnh của biến thể
													break;
												}
											}
											$is_active = ($index == 0) ? 'active' : '';
										?>
											<span class="attribute-item <?php echo esc_attr($is_active); ?> mr-8"
												data-variation-id="<?php echo esc_attr($variation_id); ?>"
												data-price="<?php echo esc_attr($price); ?>"
												data-sale-price="<?php echo esc_attr($sale_price); ?>"
												data-regular-price="<?php echo esc_attr($regular_price); ?>"
												data-image-url="<?php echo esc_url($image_url); ?>"> <!-- Thêm dữ liệu hình ảnh -->
												<?php echo esc_html($option_name); ?>
											</span>
										<?php
											$index++;
										}


										?>
									</div>
						<?php
								}
							}
						}
						?>



						<p class="mb-4">
							<?php
							if (empty($product->get_short_description())) {
								echo 'Mô tả sản phẩm';
							} else {
								the_excerpt();
							}
							?>
						</p>
						<p class="mb-4"><b style="color: #1B449C;">Nơi sản xuất:</b> <?php echo  get_field('noi_san_xuat'); ?></p>
						<p class="mb-18"><b style="color: #1B449C;">Bảo quản: </b> <?php echo get_field('bao_quan'); ?>
						</p>

						<div class="grid gap-28 mb-18">
							<?php
							$images = get_field('image_bonus');

							$size = 'full';

							if ($images):
							?>
								<?php foreach ($images as $image_id): ?>
									<span>
										<?php echo wp_get_attachment_image($image_id, $size); ?>
									</span>
								<?php endforeach; ?>
							<?php endif; ?>

						</div>
						<div class="d-flex align-items-center">
							<a href="<?php echo esc_url($product->add_to_cart_url()) ?>" class="addCart">Mua hàng</a>
							<?php
							$field_lazada = get_field('lazada');
							$field_shopee = get_field('shopee');
							$field_tiki = get_field('tiki');

							if ($field_lazada) {
								echo '<a href="' . esc_html($field_lazada) . ' " class="mr-8"><img src="' . get_bloginfo('template_directory') . '/images/icons/lazada.png"></a>';
							}
							if ($field_shopee) {
								echo '<a href="' . esc_html($field_shopee) . ' " class="mr-8"><img src="' . get_bloginfo('template_directory') . '/images/icons/shopee.png"></a>';
							}
							if ($field_tiki) {
								echo '<a href="' . esc_html($field_tiki) . '"><img src="' . get_bloginfo('template_directory') . '/images/icons/tiki.png"></a>';
							}


							?>

						</div>
					</div>
				</div>

			</div>

			<div class="tab">
				<nav class="nav-tab">
					<span data-tab="#desc-1" class="tab-item active">Thông tin sản phẩm</span>
					<span data-tab="#desc-2" class="tab-item">HD mua hàng</span>
					<span data-tab="#desc-3" class="tab-item">Đổi trả</span>
				</nav>
				<div class="tab-content">
					<div id="desc-1" class="tab-pane active">
						<?php // Lấy mô tả đầy đủ của sản phẩm
						$full_description = apply_filters('the_content', get_the_content());

						// Hiển thị mô tả
						echo $full_description; ?>
					</div>
					<div id="desc-2" class="tab-pane">
						<?php the_field("huong_dan_mua_hang"); ?>
					</div>
					<div id="desc-3" class="tab-pane">
						<?php the_field("doi_tra"); ?>
					</div>
				</div>
			</div>
		</div>
		<div class="wave-tail flip"></div>
	</section>
	<section class="products">
		<div class="container">
			<div class="section-title">
				<h2 class="wrapper pink">
					<p><span class="text-pink granstander-font">Sản phẩm </span><span class="granstander-font">cùng độ
							tuổi</span></p>
				</h2>
			</div>

			<div id="cate_1" class="glide">
				<div class="glide__track" data-glide-el="track">
					<ul class="glide__slides">

						<?php
						$current_product_id = $product->get_id();
						$related_limit = 10;
						$related_ids = wc_get_related_products($current_product_id, $related_limit);

						if (! empty($related_ids)) {
							$args = array(
								'post_type'      => 'product',
								'post__in'       => $related_ids,
								'posts_per_page' => $related_limit,
							);

							$related_products = new WP_Query($args);

							if ($related_products->have_posts()) :
								while ($related_products->have_posts()) : $related_products->the_post();
									$related_product = wc_get_product(get_the_ID());
						?>
									<li class="glide__slide">
										<a href="<?php the_permalink(); ?>">
											<div class="product-card">
												<div class="image"
													style="background-image: url(<?php echo esc_url(wp_get_attachment_image_url(get_post_thumbnail_id(get_the_ID()), 'full')); ?>);">
												</div>
												<div class="content">
													<h4 class="text-uppercase granstander-font"><?php the_title(); ?></h4>

													<p class="price">
														<!-- <span class="text-pink mr-8">
															<?php
															echo ($related_product->get_sale_price()) ? wc_price($related_product->get_sale_price()) : $related_product->get_price_html();
															?>
														</span>
														<?php if ($related_product->get_regular_price() != $related_product->get_sale_price() && $related_product->get_sale_price()) : ?>
															<del>
																<?php echo wc_price($related_product->get_regular_price()); ?>
															</del>
														<?php endif; ?> -->
														<?php
														if ($product->is_type('variable')) {
															$available_variations = $product->get_available_variations();
															$first_variation = !empty($available_variations) ? $available_variations[0] : null;

															if ($first_variation) {
																$first_variation_price = $first_variation['display_price'];
																$first_variation_regular_price = $first_variation['display_regular_price'];

																if ($first_variation_price < $first_variation_regular_price) {
																	echo '<span class="text-pink mr-8">' . wc_price($first_variation_price) . '</span>';
																	echo '<del>' . wc_price($first_variation_regular_price) . '</del>';
																} else {
																	echo '<span class="text-pink mr-8">' . wc_price($first_variation_regular_price) . '</span>';
																}
															}
														} else {
															// Hiển thị giá cho sản phẩm đơn
															echo '<span class="text-pink mr-8">' . ($product->get_sale_price() ? wc_price($product->get_sale_price()) : $product->get_price_html()) . '</span>';
															if ($product->get_regular_price() != $product->get_sale_price() && $product->get_sale_price()) :
																echo '<del>' . wc_price($product->get_regular_price()) . '</del>';
															endif;
														}
														?>
													</p>

												</div>
											</div>
										</a>
									</li>
						<?php
								endwhile;

								wp_reset_postdata();
							endif;
						}
						?>
					</ul>
				</div>

				<div class="glide__arrows" data-glide-el="controls">
					<button class="glide__arrow glide__arrow--left btn-slider prev" data-glide-dir="<"></button>
					<button class="glide__arrow glide__arrow--right btn-slider next" data-glide-dir=">"></button>
				</div>
			</div>
		</div>
	</section>
</main>
<script>
	// jQuery(document).ready(function($) {
	// 	// Khi người dùng click vào một variation
	// 	$('.attribute-item').on('click', function() {
	// 		// Xóa class 'active' từ các phần tử khác
	// 		$(this).siblings().removeClass('active');
	// 		// Thêm class 'active' vào phần tử được click
	// 		$(this).addClass('active');

	// 		// Lấy giá mới từ phần tử được click
	// 		var newPrice = $(this).data('price');
	// 		var salePrice = $(this).data('sale-price');
	// 		var regularPrice = $(this).data('regular-price');

	// 		// Thay đổi giá hiển thị
	// 		$('.price .text-pink').html(newPrice);

	// 		// Nếu có giá khuyến mãi, hiển thị giá khuyến mãi và giá gốc
	// 		if (salePrice && regularPrice && salePrice !== regularPrice) {
	// 			$('.price del').html(regularPrice);
	// 		} else {
	// 			$('.price del').html(''); // Xóa giá gốc nếu không có khuyến mãi
	// 		}
	// 	});
	// });
</script>
<!-- <script>
	jQuery(document).ready(function($) {
		// Khi người dùng click vào một variation
		$('.attribute-item').on('click', function() {
			// Xóa class 'active' từ các phần tử khác
			$(this).siblings().removeClass('active');
			// Thêm class 'active' vào phần tử được click
			$(this).addClass('active');

			// Lấy giá mới từ phần tử được click
			var newPrice = $(this).data('price');
			var salePrice = $(this).data('sale-price');
			var regularPrice = $(this).data('regular-price');
			var imageUrl = $(this).data('image-url'); // Lấy URL hình ảnh từ phần tử được click

			// // Thay đổi giá hiển thị
			// $('.price .text-pink').html(newPrice);

			// // Nếu có giá khuyến mãi, hiển thị giá khuyến mãi và giá gốc
			// if (salePrice && regularPrice && salePrice !== regularPrice) {
			// 	$('.price del').html(regularPrice);
			// } else {
			// 	$('.price del').html(''); // Xóa giá gốc nếu không có khuyến mãi
			// }
			// Thay đổi giá hiển thị
			if (salePrice) {
				$('.price .text-pink').html(salePrice); // Hiển thị giá khuyến mãi
				// Nếu có giá gốc và nó khác giá khuyến mãi, hiển thị giá gốc
				if (regularPrice && regularPrice !== salePrice) {
					$('.price del').html(regularPrice); // Hiển thị giá gốc
				} else {
					$('.price del').html(''); // Xóa giá gốc nếu không có
				}
			} else {
				$('.price .text-pink').html(newPrice); // Hiển thị giá hiện tại
				$('.price del').html(''); // Xóa giá gốc nếu không có khuyến mãi
			}

			// Thay đổi hình ảnh sản phẩm
			if (imageUrl) {
				$('.product-image').css('background-image', 'url(' + imageUrl + ')');
			}
		});
		
	});
</script> -->
<script>
	jQuery(document).ready(function($) {
		$('.attribute-item').on('click', function() {
			$(this).siblings().removeClass('active');
			$(this).addClass('active');

			var newPrice = $(this).data('price');
			var salePrice = $(this).data('sale-price');
			var regularPrice = $(this).data('regular-price');
			var imageUrl = $(this).data('image-url');


			console.log(regularPrice)
			if (salePrice) {
				$('.price .text-pink').html(salePrice);
				if (regularPrice && regularPrice !== salePrice) {
					$('regular_price').html(regularPrice);
				} else {
					$('regular_price').html('');
				}
			} else {
				$('.price .text-pink').html(newPrice);
				$('regular_price').html('');
			}

			if (imageUrl) {
				$('.product-image').css('background-image', 'url(' + imageUrl + ')');
			}
		});
	});
</script>



<script>
	jQuery(document).ready(function($) {
		$('.addCart').on('click', function(e) {
			e.preventDefault();

			// Lấy product ID
			var product_id = <?php echo $product_id; ?>;

			// Nếu có lựa chọn các variation (giả sử chỉ có một biến thể được chọn)
			var variation_id = $('.attribute-item.active').data('variation-id');

			// Dữ liệu AJAX
			var data = {
				action: 'add_to_cart', // Tên hành động AJAX
				product_id: product_id,
				variation_id: variation_id
			};

			// Gửi AJAX đến server
			$.ajax({
				type: 'POST',
				url: wc_add_to_cart_params.ajax_url, // URL AJAX của WooCommerce
				data: data,
				success: function(response) {
					if (response.success) {
						alert('Sản phẩm đã được thêm vào giỏ hàng.');
						// Cập nhật giỏ hàng (ví dụ cập nhật số lượng trong giỏ hàng)
						$('.woocommerce-cart-menu-item .count').text(response.cart_count);
					} else {
						alert('Có lỗi xảy ra khi thêm sản phẩm vào giỏ hàng.');
					}
				},
				error: function() {
					alert('Yêu cầu AJAX bị lỗi.');
				}
			});
		});
	});
</script>


<?php get_footer(); ?>