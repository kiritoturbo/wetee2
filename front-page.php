<?php get_header(); ?>
<script>
var imageUrlBase = '<?php echo get_template_directory_uri(); ?>/images/common/';
</script>
<style>
.home-page .tab-item span {
    width: 140px;
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
    display: block;
    font-family: 'Grandstander', cursive;
    text-transform: uppercase;
    font-weight: 700;
    padding: 4px 0;
}

@media (min-width: 768px) {
    .home-page .tab-item span {
        width: 300px;
    }
}
</style>
<div class="intro">
    <img src="<?php bloginfo('template_directory'); ?>/images/common/INTRO_GIF.gif">
    <div class="loading">
        <div class="bar"></div>
    </div>
</div>
<main class="home-page">
    <section class="hero">
        <div class="container">
            <div class="hero-image">
                <figure></figure>
            </div>
            <div class="hero-title-image">
                <img class="no-sp" src="<?php bloginfo('template_directory'); ?>/images/common/hero_title.svg">
                <img class="no-pc" src="<?php bloginfo('template_directory'); ?>/images/common/hero_title_mobile.svg">
            </div>
        </div>
        <div class="wave-tail"></div>
    </section>
    <!-------- Giới thiệu -------->
    <section class="about">
        <div class="container">
            <h2 class="section-title">
                <span class="text-pink granstander-font">wetee</span> - hành trình<br> của những chiếc răng xinh
            </h2>
            <div class="progress">
                <div class="progress-wrapper">
                    <div class="progress-bar"></div>
                    <span class="step"></span>
                    <span class="step"></span>
                    <span class="step"></span>
                </div>
                <div class="text">
                    <b>0 tuổi</b>
                    <b>1 tuổi</b>
                    <b>3 tuổi</b>
                    <b>>3 tuổi</b>
                </div>
            </div>
            <div class="age-slider">
                <div class="image">
                    <figure
                        style="background-image: url(<?php bloginfo('template_directory'); ?>/images/common/1_year.gif)">
                    </figure>
                </div>
                <nav>
                    <button style="position: relative;" class="btn-slider prev"></button>
                    <button style="position: relative;" class="btn-slider next"></button>
                </nav>
            </div>
            <div class="wave-tail flip"></div>
        </div>
    </section>
    <!-------- Sản phẩm -------->
    <section class="products">
        <div class="container">
            <div class="section-title">
                <h2 class="wrapper yellow">
                    <p><span class="granstander-font">Team </span><span class="text-pink granstander-font">thỏ
                            tee</span></p>
                </h2>
            </div>
            <div class="grid grid-md-3">
                <div class="product">
                    <figure class="image">
                        <img src="<?php bloginfo('template_directory'); ?>/images/products/pink.png">
                    </figure>
                    <?php $cat_pink = get_term_by('id', 17, 'product_cat'); ?>
                    <div class="content text-center">
                        <h3 class="text-pink granstander-font"><?php echo $cat_pink->name; ?></h3>
                    </div>

                    <div class="product-detail">
                        <div class="left">
                            <h3 class="granstander-font mb-4"><?php echo $cat_pink->name; ?><br> khuyên dùng</h3>
                            <p class="mb-18">Từ 6 tháng - 1 tuổi</p>
                            <a href="<?php echo get_term_link($cat_pink->slug, 'product_cat') ?>"
                                class="btn btn-outline btn-yellow text-uppercase granstander-font">
                                Xem thêm
                            </a>
                        </div>
                        <ul class="list">
                            <?php
                            $args_pink = array(
                                'post_type' => 'product',
                                'posts_per_page' => 10,
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => 'product_cat',
                                        'field'    => 'term_id',
                                        'terms'    => $cat_pink->term_id,
                                    ),
                                ),

                            );
                            $getposts = new WP_query($args_pink);
                            global $wp_query;
                            $wp_query->in_the_loop = true;
                            while ($getposts->have_posts()) : $getposts->the_post();
                                global $product;
                            ?>
                            <li>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>

                            </li>
                            <?php endwhile;
                            wp_reset_postdata(); ?>
                        </ul>
                    </div>
                </div>
                <div class="product">
                    <figure class="image">
                        <img src="<?php bloginfo('template_directory'); ?>/images/products/green.png">
                    </figure>
                    <div class="content text-center">
                        <?php $cat_green = get_term_by('id', 18, 'product_cat'); ?>
                        <h3 class="text-green granstander-font"><?php echo $cat_green->name; ?></h3>
                    </div>

                    <div class="product-detail">
                        <div class="left">
                            <h3 class="granstander-font mb-4"><?php echo $cat_green->name; ?><br> khuyên dùng</h3>
                            <p class="mb-18">Từ 1 - 3 tuổi</p>
                            <a href="<?php echo get_term_link($cat_green->slug, 'product_cat') ?>"
                                class="btn btn-outline btn-yellow text-uppercase granstander-font">
                                Xem thêm
                            </a>
                        </div>
                        <ul class="list">
                            <?php
                            $args = array(
                                'post_type' => 'product',
                                'posts_per_page' => 10,
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => 'product_cat',
                                        'field'    => 'term_id',
                                        'terms'    => $cat_green->term_id,
                                    ),
                                ),

                            );
                            $getposts = new WP_query($args);
                            global $wp_query;
                            $wp_query->in_the_loop = true;
                            while ($getposts->have_posts()) : $getposts->the_post();
                                global $product;
                            ?>
                            <li>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>

                            </li>
                            <?php endwhile;
                            wp_reset_postdata(); ?>
                        </ul>
                    </div>
                </div>
                <div class="product">
                    <?php $cat_yellow = get_term_by('id', 19, 'product_cat'); ?>
                    <figure class="image">
                        <img src="<?php bloginfo('template_directory'); ?>/images/products/yellow.png">
                    </figure>
                    <div class="content text-center">
                        <h3 class="text-yellow granstander-font"><?php echo $cat_yellow->name; ?></h3>
                    </div>

                    <div class="product-detail">
                        <div class="left">
                            <h3 class="granstander-font mb-4"><?php echo $cat_yellow->name; ?><br> khuyên dùng</h3>
                            <p class="mb-18">Từ 3 - 5 tuổi</p>
                            <a href="<?php echo get_term_link($cat_yellow->slug, 'product_cat') ?>"
                                class="btn btn-outline btn-yellow text-uppercase granstander-font">
                                Xem thêm
                            </a>
                        </div>
                        <ul class="list">
                            <?php
                            $args = array(
                                'post_type' => 'product',
                                'posts_per_page' => 10,
                                'tax_query' => array(
                                    array(
                                        'taxonomy' => 'product_cat',
                                        'field'    => 'term_id',
                                        'terms'    => $cat_yellow->term_id,
                                    ),
                                ),

                            );
                            $getposts = new WP_query($args);
                            global $wp_query;
                            $wp_query->in_the_loop = true;
                            while ($getposts->have_posts()) : $getposts->the_post();
                                global $product;
                            ?>
                            <li>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </li>
                            <?php endwhile;
                            wp_reset_postdata(); ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-------- Lý do -------->
    <section class="reasons">
        <div class="container">
            <div class="section-title">
                <h2 class="wrapper pink">
                    <p><span class="granstander-font">lý do </span><span class="text-yellow granstander-font">được
                            dùng</span></p>
                </h2>
            </div>
            <div class="list">
                <div class="grid grid-2 grid-md-4">
                    <div class="item text-center">
                        <div class="image"
                            style="background-image: url(<?php bloginfo('template_directory'); ?>/images/common/r_1.png)">
                        </div>
                        <p>Công thức<br> độc quyền,<br> an toàn</p>
                    </div>
                    <div class="item text-center">
                        <div class="image"
                            style="background-image: url(<?php bloginfo('template_directory'); ?>/images/common/r_2.png)">
                        </div>
                        <p>Bé<br> hợp tác</p>
                    </div>
                    <div class="item text-center">
                        <div class="image"
                            style="background-image: url(<?php bloginfo('template_directory'); ?>/images/common/r_3.png)">
                        </div>
                        <p>Vị ngọt<br> dễ dùng</p>
                    </div>
                    <div class="item text-center">
                        <div class="image"
                            style="background-image: url(<?php bloginfo('template_directory'); ?>/images/common/r_4.png)">
                        </div>
                        <p>Chăm sóc<br> theo độ tuổi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-------- Câu chuyện -------->
    <section class="stories">
        <div class="container">
            <div class="section-title">
                <h2 class="wrapper yellow">
                    <p><span class="text-green granstander-font">Câu chuyện </span><span class="granstander-font">của
                            mẹ</span></p>
                </h2>
            </div>
        </div>
        <div id="stories" class="glide">
            <div class="glide__track" data-glide-el="track">
                <ul class="glide__slides">
                    <?php
                    // Truy vấn các bài viết từ post type 'stories-mom'
                    $args = array(
                        'post_type' => 'stories-mom',
                        'posts_per_page' => -1
                    );
                    $stories_query = new WP_Query($args);

                    if ($stories_query->have_posts()) :
                        while ($stories_query->have_posts()) : $stories_query->the_post();
                            $image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                            $excerpt = get_the_excerpt();
                    ?>
                    <li class="glide__slide">
                        <div class="item text-center">
                            <span class="rating"></span>
                            <?php if ($image_url) : ?>
                            <div class="image" style="background-image: url(<?php echo esc_url($image_url); ?>);"></div>
                            <?php else : ?>
                            <div class="content">
                                <?php echo esc_html($excerpt); ?>
                            </div>
                            <?php endif; ?>
                            <div class="content">
                                <h4><?php the_title(); ?></h4>
                            </div>
                        </div>
                    </li>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>

                </ul>
            </div>

            <div class="glide__arrows" data-glide-el="controls">
                <button class="glide__arrow glide__arrow--left btn-slider prev" data-glide-dir="<"></button>
                <button class="glide__arrow glide__arrow--right btn-slider next" data-glide-dir=">"></button>
            </div>
        </div>
        <div class="wave-tail"><img src="<?php bloginfo('template_directory'); ?>/images/common/curve_white.png">
        </div>
    </section>
    <!-------- Blog -------->
    <section class="blog">
        <div class="container">
            <h2 class="section-title mb-18">
                <span class="granstander-font" style="display: block; margin-bottom: 8px;">các chương trình</span>
                <span class="text-pink granstander-font">sắp diễn ra</span>
            </h2>
            <p class="text-center sub-title">
                Cùng theo dõi các sự kiện sắp diễn ra của Wetee để nhận được <br> những “deal hời” và vô vàn món quà
                khác của Wetee nhé.
            </p>

            <?php
            // Query to get the latest posts with post_type 'chuong-trinh'
            $args = array(
                'post_type'      => 'chuong-trinh',
                'posts_per_page' => 2,
                'order'          => 'DESC',
                'orderby'        => 'date',
                'tax_query' => array(
                    array(
                        'taxonomy' => 'chuong-trinh-dien-ra',
                        // 'field'    => 'slug',
                        // 'terms' => 'mini-game',
                    ),
                ),
            );
            // $args = array(
            //     'post_type' => 'chuong-trinh',
            //     'tax_query' => array(
            //         array(
            //             'taxonomy' => 'danh-muc-chuong-trinh', // Thay đổi thành taxonomy thực tế của bạn
            //             'field'    => 'slug',
            //             'terms'    => $current_term->slug,
            //         ),
            //     ),
            // );
            $query = new WP_Query($args);

            // Check if there are posts
            if ($query->have_posts()) :
                $index = 1;
            ?>
            <div class="tab">
                <nav class="nav-tab">
                    <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <span data-tab="#blog-<?php echo $index; ?>"
                        class="tab-item <?php echo $index === 1 ? 'active' : ''; ?>">
                        <span><?php the_title(); ?></span>
                    </span>
                    <?php
                            $index++;
                        endwhile;
                        wp_reset_postdata();
                        ?>
                </nav>
                <div class="tab-content">
                    <?php
                        $index = 1;
                        $query->rewind_posts(); // Reset post loop for content display

                        while ($query->have_posts()) : $query->the_post();
                        ?>
                    <div id="blog-<?php echo $index; ?>" class="tab-pane <?php echo $index === 1 ? 'active' : ''; ?>">
                        <div class="grid">
                            <div class="image"
                                style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>')"></div>
                            <div class="content">
                                <h4><?php the_title(); ?></h4>
                                <?php the_excerpt(); ?>
                                <a href="<?php the_permalink(); ?>"
                                    class="btn btn-outline btn-yellow text-uppercase granstander-font">
                                    Xem thêm
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                            $index++;
                        endwhile;
                        ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
    document.querySelector('.current_page_item').classList.remove('current_page_item');
    </script>
</main>
<?php get_footer(); ?>