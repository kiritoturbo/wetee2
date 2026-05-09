<?php

/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package wetee
 */

get_header();
?>

<main class="blog-page">
    <section class="hero">
        <div class="container">
            <div class="grid">
                <?php
                // Lấy 1 bài viết đầu tiên
                $args = array(
                    'posts_per_page' => 1,
                    'post_type' => 'chuong-trinh',
                );
                $query = new WP_Query($args);
                if ($query->have_posts()) :
                    while ($query->have_posts()) :
                        $query->the_post();
                        $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                        if (!$thumbnail_url) {
                            $thumbnail_url = get_template_directory_uri() . '/images/common/article.png';
                        }
                ?>
                <div class="image" style="background-image: url(<?php echo esc_url($thumbnail_url); ?>)"></div>
                <div class="content">
                    <h3 class="granstander-font text-uppercase"><?php the_title(); ?></h3>
                    <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                    <a href="<?php the_permalink(); ?>" class="granstander-font btn btn-outline text-uppercase">Xem chi
                        tiết</a>
                </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
        <div class="wave-tail"></div>
    </section>


    <section class="articles">
        <div class="container">
            <div class="section-title">
                <h2 class="wrapper pink">
                    <p><span class="granstander-font text-pink"></span><?php single_term_title(); ?><span
                            class="granstander-font"></span></p>
                </h2>
            </div>
            <div class="grid grid-md-3">
                <?php
                // Lấy danh mục hiện tại
                $current_term = get_queried_object();
                if (!$current_term) {
                    echo '<p>Không có danh mục hiện tại.</p>';
                    return; // Ngưng thực hiện mã nếu không có danh mục.
                }

                $args = array(
                    'post_type' => 'chuong-trinh',
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'danh-muc-chuong-trinh',
                            'field'    => 'slug',
                            'terms'    => $current_term->slug,
                        ),
                    ),
                );
                $query = new WP_Query($args);

                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post();
                        $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                        if (!$thumbnail_url) {
                            $thumbnail_url = get_template_directory_uri() . '/images/common/article.png';
                        }
                ?>
                <article>
                    <div class="image" style="background-image: url(<?php echo esc_url($thumbnail_url); ?>)">
                        <a href="<?php the_permalink(); ?>"></a>
                    </div>
                    <div class="content">
                        <h4><a class="granstander-font text-uppercase"
                                href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                        <p class="d-flex align-items-center">
                            <img class="mr-8" src="<?php bloginfo('template_directory'); ?>/images/icons/edit.svg">
                            <span class="mr-14">Admin</span>
                            <img class="mr-8" src="<?php bloginfo('template_directory'); ?>/images/icons/clock.svg">
                            <span><?php echo get_the_date('d/m/Y'); ?></span>
                        </p>
                    </div>
                </article>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>Không có bài viết nào trong danh mục này.</p>';
                endif;
                ?>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();