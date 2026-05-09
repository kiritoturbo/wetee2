<?php get_header(); ?>
<main class="all-categories-page">
    <section class="hero">
        <div class="container">

            <?php $cat_pink = get_term_by('id', 17, 'product_cat'); ?>
            <?php $cat_green = get_term_by('id', 18, 'product_cat'); ?>
            <?php $cat_yellow = get_term_by('id', 19, 'product_cat'); ?>

            <h2 class="section-title mb-18">
                Lựa chọn<br> độ tuổi của bé
            </h2>
            <div class="grid grid-md-3">
                <div class="item">
                    <a href="<?php echo get_term_link($cat_pink->slug, 'product_cat') ?>"></a>
                    <img src="<?php bloginfo('template_directory'); ?>/images/products/cate_1.svg">
                </div>
                <div class="item">
                    <a href="<?php echo get_term_link($cat_green->slug, 'product_cat') ?>"></a>
                    <img src="<?php bloginfo('template_directory'); ?>/images/products/cate_2.svg">
                </div>
                <div class="item">
                    <a href="<?php echo get_term_link($cat_yellow->slug, 'product_cat') ?>"></a>
                    <img src="<?php bloginfo('template_directory'); ?>/images/products/cate_3.svg">
                </div>
            </div>
        </div>
        <div class="wave-tail flip"></div>
    </section>
    <section class="products pink">
        <div class="container">
            <div class="section-title">
                <h2 class="wrapper pink">
                    <p><span class="granstander-font text-pink"><?php echo $cat_pink->name; ?> </span><span
                            class="granstander-font">khuyên dùng</span></p>
                </h2>
            </div>
            <div id="cate_1" class="glide">
                <div class="glide__track" data-glide-el="track">
                    <ul class="glide__slides">
                        <?php
                        //get sản phẩm nổi bật 
                        $args = array(
                            'post_type' => 'product',
                            'posts_per_page' => 10,
                            'tax_query' => array(
                                'relation' => 'AND',
                                array(
                                    'taxonomy' => 'product_cat',
                                    'field'    => 'term_id',
                                    'terms'    => $cat_pink->term_id,
                                ),
                                array(
                                    'taxonomy' => 'product_visibility',
                                    'field'    => 'name',
                                    'terms'    => 'featured', // Lọc sản phẩm nổi bật
                                    'operator' => 'IN',
                                ),
                            ),

                        );

                        $getposts = new WP_query($args);
                        global $wp_query;
                        $wp_query->in_the_loop = true;
                        ?>
                        <?php while ($getposts->have_posts()) : $getposts->the_post(); ?>
                            <?php global $product; ?>
                            <li class="glide__slide">
                                <a href="<?php the_permalink(); ?>">
                                    <div class="product-card">
                                        <div class="image"
                                            style="background-image: url(<?php echo wp_get_attachment_image_url(get_post_thumbnail_id(get_the_id()), 'full'); ?>);">
                                        </div>
                                        <div class="content">
                                            <img src="<?php bloginfo('template_directory'); ?>/images/common/fake_rating.png">
                                            <h4 class="text-uppercase granstander-font"><?php the_title(); ?></h4>
                                            <p class="price">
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


                        <?php endwhile;
                        wp_reset_postdata(); ?>

                    </ul>
                </div>

                <div class="glide__arrows" data-glide-el="controls">
                    <button class="glide__arrow glide__arrow--left btn-slider prev" data-glide-dir="<"></button>
                    <button class="glide__arrow glide__arrow--right btn-slider next" data-glide-dir=">"></button>
                </div>
            </div>
            <div class="text-center">
                <a style="color: #1B449C; background: #FFF; font-size: 24px; padding: 14px; max-width: 240px; width: 100%; display: inline-block; border-radius: 20px;" href="<?php echo get_term_link($cat_pink->slug, 'product_cat') ?>" class="btn btn-outline granstander-font text-uppercase">Xem thêm</a>
            </div>
        </div>
        <div class="wave-tail"><img src="<?php bloginfo('template_directory'); ?>/images/common/curve_green.png"></div>
    </section>
    <section class="products green">
        <div class="container">
            <div class="section-title">
                <h2 class="wrapper green">
                    <p><span class="granstander-font text-green"><?php echo $cat_green->name; ?> </span><span
                            class="granstander-font">khuyên dùng</span></p>
                </h2>
            </div>
            <div id="cate_2" class="glide">
                <div class="glide__track" data-glide-el="track">
                    <ul class="glide__slides">
                        <?php
                        //get sản phẩm nổi bật 
                        $args = array(
                            'post_type' => 'product',
                            'posts_per_page' => 10,
                            'tax_query' => array(
                                'relation' => 'AND',
                                array(
                                    'taxonomy' => 'product_cat',
                                    'field'    => 'term_id',
                                    'terms'    => $cat_green->term_id,
                                ),
                                array(
                                    'taxonomy' => 'product_visibility',
                                    'field'    => 'name',
                                    'terms'    => 'featured', // Lọc sản phẩm nổi bật
                                    'operator' => 'IN',
                                ),
                            ),

                        );

                        $getposts = new WP_query($args);
                        global $wp_query;
                        $wp_query->in_the_loop = true;
                        ?>
                        <?php while ($getposts->have_posts()) : $getposts->the_post(); ?>
                            <?php global $product; ?>
                            <li class="glide__slide">
                                <a href="<?php the_permalink(); ?>">
                                    <div class="product-card">
                                        <div class="image"
                                            style="background-image: url(<?php echo wp_get_attachment_image_url(get_post_thumbnail_id(get_the_id()), 'full'); ?>);">
                                        </div>
                                        <div class="content">
                                            <img src="<?php bloginfo('template_directory'); ?>/images/common/fake_rating.png">
                                            <h4 class="text-uppercase granstander-font"><?php the_title(); ?></h4>
                                            <p class="price">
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


                        <?php endwhile;
                        wp_reset_postdata(); ?>

                    </ul>
                </div>

                <div class="glide__arrows" data-glide-el="controls">
                    <button class="glide__arrow glide__arrow--left btn-slider prev" data-glide-dir="<"></button>
                    <button class="glide__arrow glide__arrow--right btn-slider next" data-glide-dir=">"></button>
                </div>
            </div>
            <div class="text-center">
                <a style="color: #1B449C; background: #FFF; font-size: 24px; padding: 14px; max-width: 240px; width: 100%; display: inline-block; border-radius: 20px;" href="<?php echo get_term_link($cat_green->slug, 'product_cat') ?>" class="btn btn-outline granstander-font text-uppercase">Xem thêm</a>
            </div>
        </div>
        <div class="wave-tail"><img src="<?php bloginfo('template_directory'); ?>/images/common/curve_yellow.png"></div>
    </section>
    <section class="products yellow">
        <div class="container">
            <div class="section-title">
                <h2 class="wrapper yellow">
                    <p><span class="granstander-font text-yellow"><?php echo $cat_yellow->name; ?> </span><span
                            class="granstander-font">khuyên dùng</span></p>
                </h2>
            </div>
            <div id="cate_3" class="glide">
                <div class="glide__track" data-glide-el="track">
                    <ul class="glide__slides">
                        <?php
                        //get sản phẩm nổi bật 
                        $args = array(
                            'post_type' => 'product',
                            'posts_per_page' => 10,
                            'tax_query' => array(
                                'relation' => 'AND',
                                array(
                                    'taxonomy' => 'product_cat',
                                    'field'    => 'term_id',
                                    'terms'    => $cat_yellow->term_id,
                                ),
                                array(
                                    'taxonomy' => 'product_visibility',
                                    'field'    => 'name',
                                    'terms'    => 'featured', // Lọc sản phẩm nổi bật
                                    'operator' => 'IN',
                                ),
                            ),

                        );

                        $getposts = new WP_query($args);
                        global $wp_query;
                        $wp_query->in_the_loop = true;
                        ?>
                        <?php while ($getposts->have_posts()) : $getposts->the_post(); ?>
                            <?php global $product; ?>
                            <li class="glide__slide">
                                <a href="<?php the_permalink(); ?>">
                                    <div class="product-card">
                                        <div class="image"
                                            style="background-image: url(<?php echo wp_get_attachment_image_url(get_post_thumbnail_id(get_the_id()), 'full'); ?>);">
                                        </div>
                                        <div class="content">
                                            <img src="<?php bloginfo('template_directory'); ?>/images/common/fake_rating.png">
                                            <h4 class="text-uppercase granstander-font"><?php the_title(); ?></h4>
                                            <p class="price">
                                                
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


                        <?php endwhile;
                        wp_reset_postdata(); ?>

                    </ul>
                </div>

                <div class="glide__arrows" data-glide-el="controls">
                    <button class="glide__arrow glide__arrow--left btn-slider prev" data-glide-dir="<"></button>
                    <button class="glide__arrow glide__arrow--right btn-slider next" data-glide-dir=">"></button>
                </div>
            </div>
            <div class="text-center">
                <a style="color: #1B449C; background: #FFF; font-size: 24px; padding: 14px; max-width: 240px; width: 100%; display: inline-block; border-radius: 20px;" href="<?php echo get_term_link($cat_yellow->slug, 'product_cat') ?>" class="btn btn-outline granstander-font text-uppercase">Xem thêm</a>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>