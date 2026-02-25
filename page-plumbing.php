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
    display: flex; align-items: center; justify-content: center;
    color: #fff;
    text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.3);
}
.p-page-title { font-size: 2rem; font-weight: bold; margin: 0; }
</style>

<?php
// 1. URLの ?type= の値を受け取る（例: ?type=pipe_gas）
$selected_type = isset($_GET['type']) ? $_GET['type'] : '';

// 2. 現在のページスラッグに基づいて送信先URLを自動生成（plumbing なら plumbing-result へ）
$slug = $post->post_name;
$result_url = home_url('/' . $slug . '-result/');
?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="p-question-header">
    <div class="inner">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/question-image.png" alt="">
    </div>
</div>

<div class="inner">
    <div class="comparison__lead">具体的にどんな企業をお探しですか</div>
    <div class="comparison__lead-small">下記の選択肢よりお選びください</div>
</div>

<form action="<?php echo esc_url( get_permalink() ); ?>" method="post">
    <input type="hidden" name="industry" value="<?php echo esc_attr( $slug ); ?>">
    <div class="inner comparison__inner">
        
        <h3 class="comparison__title">希望のカテゴリを選択してください</h3>
        <div class="comparison__grid">
            <?php 
            // カテゴリの選択肢（業界を増やすときはここを調整）
            $categories = [
                'pipe_gas' => 'ガス',
                'pipe_water' => '水道',
                'pipe_electricity' => '電気',
                'pipe_air' => '空調設備',
                'pipe_disaster' => '防災設備'
            ];
            foreach ($categories as $val => $label) : ?>
                <label>
                    <input type="radio" name="category" value="<?php echo $val; ?>" required 
                    <?php checked($selected_type, $val); ?>> <?php echo $label; ?>
                </label>
            <?php endforeach; ?>
        </div>

        <h3 class="comparison__title">希望の地域を選択してください</h3>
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

        <h3 class="comparison__title">重視するポイントを1つ選択してください</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="priority_point" value="priority_point_price"> 低価格</label>
            <label><input type="radio" name="priority_point" value="priority_point_quick"> 即対応</label>
            <label><input type="radio" name="priority_point" value="priority_point_largescale"> 規模大きい</label>
            <label><input type="radio" name="priority_point" value="priority_point_hightskills"> 高い技術力</label>
            <label><input type="radio" name="priority_point" value="priority_point_custommade"> オーダーメイド可</label>
            <label><input type="radio" name="priority_point" value="priority_point_longestablished"> 老舗</label>
        </div>

        <h3 class="comparison__title">工事費込みのご予算（概算）</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="budget" value="price_10"> 〜10万円</label>
            <label><input type="radio" name="budget" value="price_50"> 〜50万円</label>
            <label><input type="radio" name="budget" value="price_100"> 〜100万円</label>
            <label><input type="radio" name="budget" value="price_over"> 100万円〜</label>
        </div>

        <h3 class="comparison__title">希望の納期</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="deadline" value="pipe_poll_period1"> 1ヶ月以内</label>
            <label><input type="radio" name="deadline" value="pipe_poll_period3"> 3ヶ月以内</label>
            <label><input type="radio" name="deadline" value="pipe_poll_period6"> 半年以内</label>
            <label><input type="radio" name="deadline" value="pipe_poll_periodover"> それ以上</label>
        </div>

        <button class="p-question__button" type="submit">ご希望の企業を検索</button>
    </div>
</form>

<?php endwhile; endif; ?>

<?php get_footer(); ?>