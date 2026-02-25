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
            <label><input type="radio" name="category" value="backoffice_humanresources" required> 人事</label>
            <label><input type="radio" name="category" value="backoffice_generalaffairs"> 総務</label>
            <label><input type="radio" name="category" value="backoffice_legalaffairs"> 法務</label>
            <label><input type="radio" name="category" value="backoffice_sales"> 営業</label>
            <label><input type="radio" name="category" value="backoffice_accounting"> 経理</label>
        </div>

        <h3 class="comparison__title">対応スタイル</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="work_style" value="backoffice_online"> オンライン</label>
            <label><input type="radio" name="work_style" value="backoffice_offline"> オフライン</label>
        </div>

        <h3 class="comparison__title">ご希望のサービス形態</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="service_type" value="backoffice_dispatch"> 派遣</label>
            <label><input type="radio" name="service_type" value="backoffice_introduce"> 紹介</label>
        </div>

        <h3 class="comparison__title">月額予算の目安</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="budget" value="backoffice_price3"> 月額3万円〜</label>
            <label><input type="radio" name="budget" value="backoffice_price15"> 月額15万円〜</label>
            <label><input type="radio" name="budget" value="backoffice_price40"> 月額40万円〜</label>
            <label><input type="radio" name="budget" value="backoffice_priceconsul"> 時給で相談</label>
        </div>

        <h3 class="comparison__title">契約期間</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="contract_period" value="backoffice_period1"> 1ヶ月以内</label>
            <label><input type="radio" name="contract_period" value="backoffice_period6"> 6ヶ月以内</label>
            <label><input type="radio" name="contract_period" value="backoffice_period12"> 12ヶ月以内</label>
            <label><input type="radio" name="contract_period" value="backoffice_periodover"> それ以上</label>
        </div>

        <h3 class="comparison__title">解決したい課題</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="issue" value="backoffice_poll_shortage"> 人手不足</label>
            <label><input type="radio" name="issue" value="backoffice_poll_management"> 管理不足</label>
            <label><input type="radio" name="issue" value="backoffice_poll_automation"> 自動化</label>
        </div>

        <button class="p-question__button" type="submit">ご希望の企業を検索</button>
    </div>
</form>

<?php endwhile; endif; ?>

<?php get_footer(); ?>