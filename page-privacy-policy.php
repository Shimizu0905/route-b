<?php get_header(); ?>

<?php if ( has_post_thumbnail() ) : 
    $eyecatch_url = get_the_post_thumbnail_url(get_the_ID(), 'full'); 
?>
    <div class="custom-page-header" style="background-image: linear-gradient(135deg, rgba(63, 89, 115, 0.68), rgba(63, 89, 115, 0.68)), url('<?php echo $eyecatch_url; ?>');">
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

    <section class="privacy-policy-page">
        <div class="inner">
            <p class="privacy-policy__big-text">個人情報保護方針</p>
            <p class="privacy-policy__small-text">
            1. 個人情報の利用目的 当サイトでは、お問い合わせや診断サービスのご利用時に、お名前やメールアドレス等の個人情報を取得する場合があります。これらの情報は、ご質問に対する回答や診断結果の送付、およびサービス向上を目的とした統計データの分析にのみ利用し、目的以外での利用はいたしません。</p>
            <p class="privacy-policy__small-text">
            2. 第三者への提供 当サイトは、法令に基づき開示を求められた場合を除き、ご本人の同意なく個人情報を第三者に提供することはありません。</p>
            <p class="privacy-policy__small-text">
            3. Cookie（クッキー）の利用 当サイトでは、広告配信やアクセス解析のためにCookieを使用しています。これにより個人を特定することはありませんが、ブラウザの設定によりCookieを無効にすることも可能です。</p>
            <p class="privacy-policy__small-text">
            4. 免責事項 当サイトの診断結果は、提携企業の情報に基づいた自動選定であり、契約の成否やサービスの品質を保証するものではありません。ご利用の際は、各企業のサービス内容をご自身で最終確認いただけますようお願い申し上げます。</p>
            <p class="privacy-policy__small-text">【株式会社アイドマ・ホールディングス 個人情報保護方針について】<br><br>
            当サイトを運営する株式会社アイドマ・ホールディングスの全社共通プライバシーポリシーについては、以下のリンクよりご確認ください。<br>
            <a href="https://www.aidma-hd.jp/privacy/" target="_blank">▶株式会社アイドマ・ホールディングス 個人情報保護方針</a></p>
            <button class="p-question__button"><a href="<?php echo home_url(); ?>">ホームに戻る</a></button>
        </div>
    </section>


<?php get_footer(); ?>