<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package wetee
 */

get_header();
?>

<main class="blog-detail-page">
    <section class="hero">
        <div class="container">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <img src="<?php echo get_the_post_thumbnail_url(); ?>" class="thumbnail">
            <h1 class="granstander-font mb-8"><?php the_title(); ?></h1>
            <p class="d-flex align-items-center mb-18" style="color: #1B449C;">
                <img class="mr-8" src="<?php echo get_template_directory_uri(); ?>/images/icons/edit.svg">
                <span class="mr-14"><?php the_author(); ?></span>
                <img class="mr-8" src="<?php echo get_template_directory_uri(); ?>/images/icons/clock.svg">
                <span><?php echo get_the_date('d/m/Y'); ?></span>
            </p>
            <div class="content">
                <?php the_content(); ?>
            </div>
            <?php endwhile;
            endif; ?>
        </div>
    </section>

    <section class="related-articles">
        <div class="container">
            <div class="section-title">
                <h2 class="wrapper pink">
                    <p><span class="text-pink granstander-font">Bài viết </span><span class="granstander-font">liên
                            quan</span></p>
                </h2>
            </div>

            <div id="cate_1" class="glide">
                <div class="glide__track" data-glide-el="track">
                    <ul class="glide__slides">
                        <?php
					$categories = get_the_category($post->ID);
					if ($categories) 
					{
						$category_ids = array();
						foreach($categories as $individual_category) $category_ids[] = $individual_category->term_id;
				 
						$args=array(
						'category__in' => $category_ids,
						'post__not_in' => array($post->ID),
						'showposts'=>5, // Số bài viết bạn muốn hiển thị.
						'caller_get_posts'=>1
						);
						$my_query = new wp_query($args);
						if( $my_query->have_posts() ) 
						{
							while ($my_query->have_posts())
							{
								$my_query->the_post();
								?>
                        <li class="glide__slide">
                            <article class="article-item">
                                <div class="image"
                                    style="background-image: url(<?php echo get_the_post_thumbnail_url(); ?>);">
                                    <a href="<?php the_permalink(); ?>"></a>
                                </div>
                                <div class="content">
                                    <h4><a class="granstander-font text-uppercase"
                                            href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                    <p class="d-flex align-items-center">
                                        <img class="mr-8"
                                            src="<?php echo get_template_directory_uri(); ?>/images/icons/edit.svg">
                                        <span class="mr-14"><?php the_author(); ?></span>
                                        <img class="mr-8"
                                            src="<?php echo get_template_directory_uri(); ?>/images/icons/clock.svg">
                                        <span><?php echo get_the_date('d/m/Y'); ?></span>
                                    </p>
                                </div>
                            </article>
                        </li>
                        <?php
            }
        }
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
<?php
get_sidebar();
get_footer();