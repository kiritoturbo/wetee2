<?php

/**
 * Template Name: Contact
 */
?>
<?php get_header(); ?>

<main class="contact-page">
    <section class="hero">
        <div class="container">
            <h2 class="section-title mb-12">WETEE ĐỒNG HÀNH CÙNG HÀNH TRÌNH CHĂM RĂNG CỦA TRẺ</h2>
            <p class="text-center mb-28">Phụ huynh có câu hỏi vui lòng để lại thông tin, Wetee sẽ liên lạc lại sớm nhất có thể để giải đáp các thắc mắc và luôn đồng hành cùng hành trình chăm răng của trẻ.</p>
            <div class="form">
                <?php echo do_shortcode('[contact-form-7 id="93d4419" title="Form câu hỏi"]'); ?>
            </div>

        </div>
    </section>
</main>

<?php get_footer(); ?>