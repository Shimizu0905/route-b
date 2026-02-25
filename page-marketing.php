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
</div>
<div class="inner">
    <div class="comparison__lead">具体的にどんなマーケティング支援をお探しですか</div>
    <div class="comparison__lead-small">下記の選択肢よりお選びください</div>
</div>

<?php 
    $slug = $post->post_name;
    // 結果ページへの送信先URL
    $result_url = home_url('/' . $slug . '-result/');
?>

<form action="<?php echo esc_url( get_permalink() ); ?>" method="post">
    <input type="hidden" name="industry" value="<?php echo esc_attr( $slug ); ?>">
    
    <div class="inner">
        <h3 class="comparison__title">マーケティングカテゴリーを選択してください</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="category" value="marketing_sns" required> SNS</label>
            <label><input type="radio" name="category" value="marketing_content"> コンテンツ</label>
            <label><input type="radio" name="category" value="marketing_seo"> SEO</label>
            <label><input type="radio" name="category" value="marketing_ads"> Web広告</label>
            <label><input type="radio" name="category" value="marketing_offline"> オフライン</label>
        </div>

        <h3 class="comparison__title">重視するポイント（強み）</h3>
        <div class="comparison__grid">
            <label><input type="radio" name="priority_point" value="marketing_priority_point_quick"> 即対応</label>
            <label><input type="radio" name="priority_point" value="marketing_priority_point_lowbudget"> 低予算</label>
            <label><input type="radio" name="priority_point" value="marketing_priority_point_expert"> 専門性が高い</label>
            <label><input type="radio" name="priority_point" value="marketing_priority_point_results"> 実績が多い</label>
            <label><input type="radio" name="priority_point" value="marketing_priority_point_operation"> 保守運営対応</label>
        </div>

        <button class="p-question__button" type="submit">最適なマーケティング会社を検索</button>
    </div>
</form>

<?php endwhile; endif; ?>

<?php get_footer(); ?>