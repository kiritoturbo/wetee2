<?php get_header();
// Lấy đối tượng danh mục hiện tại
$category = get_queried_object();

// Kiểm tra xem đối tượng có tồn tại không và lấy ID
if ($category && isset($category->term_id)) {
    $category_id = $category->term_id;
    $cat = get_term_by('id', $category_id, 'product_cat');
} else {
    echo 'Không tìm thấy danh mục sản phẩm.';
}
?>
<main class="category-page">
    <section class="hero">
        <div class="container">
            <div class="hero-image">
                <figure></figure>
            </div>
            <div class="hero-title-image">
                <img src="<?php bloginfo('template_directory'); ?>/images/products/cate_12.svg">
            </div>
        </div>
    </section>
    <section class="products">
        <div class="container">
            <!-- <div class="section-title">
                <h2 class="wrapper pink">
                    <p><span class="granstander-font text-pink"><?php echo $cat->name; ?> </span><span class="granstander-font">khuyên dùng</span></p>
                </h2>
            </div> -->
            <div class="section-title">
                <h2 class="wrapper <?php
                                    if ($category_id == '17') {
                                        echo 'pink';
                                    } elseif ($category_id == '18') {
                                        echo 'green';
                                    } elseif ($category_id == '19') {
                                        echo 'yellow';
                                    }
                                    ?>">
                    <p>
                        <span class="granstander-font <?php
                                                        if ($category_id == '17') {
                                                            echo 'text-pink';
                                                        } elseif ($category_id == '18') {
                                                            echo 'text-green';
                                                        } elseif ($category_id == '19') {
                                                            echo 'text-yellow';
                                                        }
                                                        ?>">
                            <?php echo esc_html($cat->name); ?>
                        </span>
                        <span class="granstander-font">khuyên dùng</span>
                    </p>
                </h2>
            </div>
            <div class="grid">
                <?php
                // Lấy sản phẩm mới nhất
                $args = array(
                    'post_type' => 'product',
                    'posts_per_page' => -1,
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'product_cat',
                            'field'    => 'term_id',
                            'terms'    => $cat->term_id,
                        ),
                    ),
                );

                $getposts = new WP_query($args);
                global $wp_query;
                $wp_query->in_the_loop = true;
                ?>
                <?php while ($getposts->have_posts()) : $getposts->the_post(); ?>
                    <?php global $product; ?>
                    <div class="product-card">
                        <a href="<?php the_permalink(); ?>">
                            <div class="image" style="background-image: url(<?php echo wp_get_attachment_image_url(get_post_thumbnail_id(get_the_id()), 'full'); ?>)"></div>
                            <div class="content">
                                <img src="<?php bloginfo('template_directory'); ?>/images/common/fake_rating.png">
                                <h4 class="text-uppercase"><a class="granstander-font" href="#"><?php the_title(); ?></a></h4>
                                <p class="price">
                                    <!-- <span class="text-pink mr-8"><?php echo ($product->get_sale_price() ? wc_price($product->get_sale_price()) : $product->get_price_html()); ?></span>
                                    <?php if ($product->get_regular_price() != $product->get_sale_price() && $product->get_sale_price()) : ?>
                                        <del>
                                            <?php
                                            echo wc_price($product->get_regular_price());
                                            ?></del>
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
                        </a>
                    </div>

                <?php endwhile;
                wp_reset_postdata(); ?>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>