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
            <label><input type="radio" name="category" value="construction_architecture" required <?php echo ($selected_type === 'construction_architecture') ? 'checked' : ''; ?>> 建築</label>
            <label><input type="radio" name="category" value="construction_civilengineering" <?php echo ($selected_type === 'construction_civilengineering') ? 'checked' : ''; ?>> 土木</label>
            <label><input type="radio" name="category" value="construction_facility" <?php echo ($selected_type === 'construction_facility') ? 'checked' : ''; ?>> 設備</label>
            <label><input type="radio" name="category" value="construction_plastering" <?php echo ($selected_type === 'construction_plastering') ? 'checked' : ''; ?>> 左官</label>
            <label><input type="radio" name="category" value="construction_electricity" <?php echo ($selected_type === 'construction_electricity') ? 'checked' : ''; ?>> 電気</label>
        </div>

        <h3 class="comparison__title">ご希望の地域はどこですか</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="area" value="hokkaido"> 北海道</label>
            <label><input type="radio" name="area" value="tohoku"> 東北</label>
            <label><input type="radio" name="area" value="kanto"> 関東</label>
            <label><input type="radio" name="area" value="cyubu"> 中部</label>
            <label><input type="radio" name="area" value="kinki"> 近畿</label>
            <label><input type="radio" name="area" value="cyugoku"> 中国</label>
            <label><input type="radio" name="area" value="shikoku"> 四国</label>
            <label><input type="radio" name="area" value="kyusyu-okinawa"> 九州・沖縄</label>
        </div>

        <h3 class="comparison__title">ご希望の予算（工事費込み）を選択してください</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="budget" value="construction_price_50"> 〜50万円</label>
            <label><input type="radio" name="budget" value="construction_price_100"> 〜100万円</label>
            <label><input type="radio" name="budget" value="construction_price_500"> 〜500万円</label>
            <label><input type="radio" name="budget" value="construction_price_over"> 500万円〜</label>
        </div>

        <h3 class="comparison__title">ご希望の工期（納期）はどれくらいですか？</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="deadline" value="construction_period_1"> 1ヶ月以内</label>
            <label><input type="radio" name="deadline" value="construction_period_3"> 3ヶ月以内</label>
            <label><input type="radio" name="deadline" value="construction_period_6"> 半年以内</label>
            <label><input type="radio" name="deadline" value="construction_period_over"> それ以上</label>
        </div>

        <button class="p-question__button" type="submit">ご希望の企業を検索</button>
    </div>
</form>

<?php endwhile; endif; ?>

<?php get_footer(); ?>