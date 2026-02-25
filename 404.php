<?php get_header(); ?>

<div id="content" class="l-content">
    <div class="l-main">
        <section class="u-v-center" style="padding: 100px 20px; text-align: center;">
            <h1 style="font-size: 80px; color: #E6A83C;">404</h1>
            <p style="font-size: 20px; margin-bottom: 30px;">お探しのページは見つかりませんでした。</p>
            <p>移動または削除された可能性があります。</p>
            
            <div style="margin-top: 40px;">
                <a href="<?php echo home_url(); ?>" 
                   style="background: #E6A83C; color: #fff; padding: 15px 40px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                   TOPページ（無料診断）へ戻る
                </a>
            </div>
        </section>
    </div>
</div>

<?php get_footer(); ?>