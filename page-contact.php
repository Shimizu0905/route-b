<?php get_header(); ?>

<?php if ( has_post_thumbnail() ) : 
    $eyecatch_url = get_the_post_thumbnail_url(get_the_ID(), 'full'); 
?>
    <div class="custom-page-header" style="background-image: linear-gradient(135deg, rgba(212, 212, 212, 0.7), rgba(212, 212, 212, 0.7)), url('<?php echo $eyecatch_url; ?>');">
        <div class="inner">
            <h1 class="p-page-title"><?php the_title(); ?></h1>
        </div>
    </div>
<?php endif; ?>

<style>
.custom-page-header {
    height: 300px;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    /* オーバーレイがあるので、テキストの影は薄くても綺麗に見えます */
    text-shadow: 1px 1px 5px rgba(0,0,0,0.2);
}
.p-page-title {
    font-size: 2rem;
    font-weight: bold;
    margin: 0;
}
</style>

<div class="p-question-header">
    <div class="inner">
        <img src="<?php echo get_template_directory_uri(); ?>/img/question-image.png" alt="">
    </div>
</div>

<main id="main" class="p-contact">
	<div class="inner contact__inner">
			<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
				<h1 class="p-contact__title"><?php the_title(); ?></h1>
				
				<div class="p-contact__form">
					<?php the_content(); // ここにMW WP Formのショートコードが表示されます ?>
				</div>
			<?php endwhile; endif; ?>
	</div>
</main>

<?php get_footer(); ?>