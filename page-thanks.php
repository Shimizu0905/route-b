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

    <section class="contact-page">
        <div class="inner">
            <p class="contact__big-text">お問い合わせ<br>
                                        ありがとうございます。</p>
            <p class="contact__small-text">お問い合わせいただきました内容は、<br>
                入力したメールアドレスに送らせていただきます。<br>
                メールのご確認をお願いいたします。<br>
                お問い合わせいただきました内容を確認し、担当者よりご連絡いたします。<br>
                お問い合わせありがとうございました。</p>
            <button class="p-question__button"><a href="<?php echo home_url(); ?>">ホームに戻る</a></button>
        </div>
    </section>


<?php get_footer(); ?>