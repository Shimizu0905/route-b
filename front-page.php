<?php
/**
 * The front page template file (Comparison Custom)
 *
 * @since 1.0.0
 * @package Emanon Premium
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header(); 
?>

<?php
// ★★★ ここを追加 ★★★
// Emanonのファーストビュー（画像スライダー等）を出す
get_template_part( 'template-parts/layout/front/first-view' );
?>

<?php
if (has_post_thumbnail()) :
    the_post_thumbnail();
endif;
?>

<div class="layout-container">
    <div class="inner">

    </div>
</div>

<main class="main-content">
    <div class="category-section">
        <div class="inner category-section__inner">
            <div class="category-section__text">
                <h1 class="category-section__lead">最適解を導く比較診断</h1>
                <div class="category-section__description">
                250社以上の実績データに基づき、貴社の課題に最適なパートナーを【最短1分】で自動選定。<br>
                Webから現場系まで網羅した独自の診断ロジックが、迷いのない意思決定をサポートします。<br>
                まずは簡易診断で、貴社専用の比較レポートを受け取ってください。</div>
            </div>
            <div class="category-section__image"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/category-section-image.jpg" alt="カテゴリーセクション画像"></div>
        </div>
    </div>

     <section class="p-step">
        <div class="inner">
            <h2 class="p-step__title">ご利用の流れ</h2>
            <div class="p-step__list">
            <div class="p-step__item p-step__item--1">
                <span class="p-step__number">01</span>
                <p class="p-step__text">業種カテゴリーを<br>選ぶ</p>
            </div>
            <div class="p-step__item p-step__item--2">
                <span class="p-step__number">02</span>
                <p class="p-step__text">アンケートに<br>回答</p>
            </div>
            <div class="p-step__item p-step__item--3">
                <span class="p-step__number">03</span>
                <p class="p-step__text">おすすめ企業<br>5選を表示</p>
            </div>
            <div class="p-step__item p-step__item--4">
                <span class="p-step__number">04</span>
                <p class="p-step__text">気になる企業を<br>チェック</p>
            </div>
            <div class="p-step__item p-step__item--5">
                <span class="p-step__number">05</span>
                <p class="p-step__text">まとめて<br>お問い合わせ</p>
            </div>
            </div>
        </div>
        </section>

        <div class="category-grid" id="category-grid">
            <div class="inner">
                <div class="category-section__lead-small">業種カテゴリー</div>
                <div class="category-section__midashi">&#92;&nbsp;&nbsp;最短1分で比較診断&nbsp;&nbsp;&frasl;</div>
                <div class="category-row row-3">
                    <a href="<?php echo esc_url(home_url('/plumbing/')); ?>" class="category-item">管工業</a>
                    <a href="<?php echo esc_url(home_url('/hvac/')); ?>" class="category-item">空調設備</a>
                    <a href="<?php echo esc_url(home_url('/back-office/')); ?>" class="category-item">バックオフィス</a>
                </div>

                <div class="category-row row-3">
                    <a href="<?php echo esc_url(home_url('/construction/')); ?>" class="category-item">建設業</a>
                    <a href="<?php echo esc_url(home_url('/consulting/')); ?>" class="category-item">コンサル業</a>
                    <a href="<?php echo esc_url(home_url('/marketing/')); ?>" class="category-item">マーケティング</a>
                </div>
            </div>
        </div>
</main>

<?php 
get_footer(); ?>