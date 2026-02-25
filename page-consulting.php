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

<?php
$selected_type = isset($_GET['type']) ? $_GET['type'] : '';
?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="p-question-header">
    <div class="inner">
        <img src="<?php echo get_template_directory_uri(); ?>/img/question-image.png" alt="">
    </div>
</div>
<div class="inner">
    <div class="comparison__lead">具体的にどんな企業をお探しですか</div>
    <div class="comparison__lead-small">下記の選択肢よりお選びください</div>
</div>
<?php 
    // スラッグ名を取得（例：plumbing）
    $slug = $post->post_name;

    // 送信先URLを生成（例: /plumbing-result/）
    $result_url = home_url('/' . $slug . '-result/');
?>

<form action="<?php echo esc_url( get_permalink() ); ?>" method="post">
    <input type="hidden" name="industry" value="<?php echo esc_attr( $slug ); ?>">
    <div class="inner">
        <h3 class="comparison__title">カテゴリーを選択してください</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="category" value="consulting_sass" required <?php echo ($selected_type === 'consulting_sass') ? 'checked' : ''; ?>> Saas</label>
            <label><input type="radio" name="category" value="consulting_marketing" <?php echo ($selected_type === 'consulting_marketing') ? 'checked' : ''; ?>> マーケティング</label>
            <label><input type="radio" name="category" value="consulting_sales" <?php echo ($selected_type === 'consulting_sales') ? 'checked' : ''; ?>> 営業代行</label>
            <label><input type="radio" name="category" value="consulting_adops" <?php echo ($selected_type === 'consulting_adops') ? 'checked' : ''; ?>> 広告運用</label>
            <label><input type="radio" name="category" value="consulting_developer" <?php echo ($selected_type === 'consulting_developer') ? 'checked' : ''; ?>> 制作会社</label>
        </div>

        <h3 class="comparison__title">ご希望の地域はどこですか</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="area" value="hokkaido" required> 北海道</label>
            <label><input type="radio" name="area" value="tohoku"> 東北</label>
            <label><input type="radio" name="area" value="kanto"> 関東</label>
            <label><input type="radio" name="area" value="cyubu"> 中部</label> 
            <label><input type="radio" name="area" value="kinki"> 近畿</label>
            <label><input type="radio" name="area" value="cyugoku"> 中国</label>
            <label><input type="radio" name="area" value="shikoku"> 四国</label>
            <label><input type="radio" name="area" value="kyusyu-okinawa"> 九州・沖縄</label>
        </div>

        <h3 class="comparison__title">事業内容</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="business_details" value="consulting_hrsupport"> 人材支援</label>
            <label><input type="radio" name="business_details" value="consulting_salessupport"> 営業支援</label>
            <label><input type="radio" name="business_details" value="consulting_realestatesupport"> 不動産</label>
            <label><input type="radio" name="business_details" value="consulting_managementsupport"> 経営支援</label>
            <label><input type="radio" name="business_details" value="consulting_successionsupport"> 事業継承支援</label>
            <label><input type="radio" name="business_details" value="consulting_marketingsupport"> マーケティング</label>
            <label><input type="radio" name="business_details" value="consulting_developersupport"> Web制作</label>
            </div>

        <h3 class="comparison__title">ご予算をご希望ですか</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="budget" value="consulting_price_5"> 〜5万円</label>
            <label><input type="radio" name="budget" value="consulting_price_20"> 〜20万円</label>
            <label><input type="radio" name="budget" value="consulting_price_50"> 〜50万円</label>
            <label><input type="radio" name="budget" value="consulting_price_over"> それ以上</label>
        </div>

        <h3 class="comparison__title">納期はどれくらいをご希望ですか？</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="deadline" value="consulting_poll_period1"> 〜1ヶ月</label>
            <label><input type="radio" name="deadline" value="consulting_poll_period6"> 〜6ヶ月</label>
            <label><input type="radio" name="deadline" value="consulting_poll_period12"> 1年〜</label>
            <label><input type="radio" name="deadline" value="consulting_poll_periodover"> それ以上</label>
        </div>

        <button class="p-question__button" type="submit">ご希望の企業を検索</button>
    </div>
</form>

<?php endwhile; endif; ?>

<?php get_footer(); ?>