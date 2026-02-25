<?php get_header(); ?>

<?php
// 1. ここから「ループ」を開始する
if (have_posts()) : 
    while (have_posts()) : the_post(); 
?>

<div class="p-question-header">
    <div class="inner">
        <img src="<?php echo get_template_directory_uri(); ?>/img/question-image.png" alt="">
    </div>
</div>

<main id="main" class="p-single-company">
    <div class="inner">
        <div class="p-single-company__content">
            <h1 class="p-single-company__title"><?php the_title(); ?></h1>
            <div class="p-single-company__text">
                <?php the_content(); ?>
            </div>
        </div>
    </div>

<?php 
    // 2. ここで「ループ」を閉じる
    endwhile; 
endif; 
?>

<?php get_footer();