<?php
/* Template Name: バックオフィス診断結果 */

/**
 * 1. セッション開始とデータの受け取り
 */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// 診断結果が存在しない（直接アクセス等）場合は診断TOPへ戻す
if ( empty($_SESSION['diagnosis_result']) ) {
    wp_redirect( home_url('/comparison/back-office/') );
    exit;
}

$result  = $_SESSION['diagnosis_result'];
$display = $result['display']; // 日本語変換済みの回答データ
$posts   = $result['posts'];   // スコアリング済みの企業投稿データ
$is_fallback_mode = $result['is_fallback'];

// バックオフィスの最大スコアは5点（カテゴリ1点 + 4つの追加項目）
$max_possible_score = 4;

get_header(); ?>

<main class="result-content">
    <div class="inner">
        <h2 class="p-result-title">
            あなたにおすすめの代行企業
        </h2>

        <?php if ( ! empty($posts) ) : ?>

            <?php if ( $is_fallback_mode ) : ?>
                <div class="p-result-fallback-msg">
                    <p>
                        「<?php echo esc_html($display['category']); ?>」対応企業が少なかったため、<br>
                        他ジャンルの代行サービスを含めてご紹介しています。
                    </p>
                </div>
            <?php endif; ?>

            <div class="p-result-list">
                <?php foreach ( $posts as $post ) : setup_postdata($post); ?>
                    <article class="p-result-item">
                        
                        <div class="p-result-item__score">
                            合致度: <?php echo esc_html($post->match_score); ?> / <?php echo $max_possible_score; ?>
                        </div>

                        <?php if ( get_field('company_address') ) : ?>
                            <div class="p-result-item__address" style="margin-bottom: 10px; font-size: 0.9em;">
                                <strong>住所：</strong><?php the_field('company_address'); ?>
                            </div>
                        <?php endif; ?>

                        <h3 class="p-result-item__title">
                            <?php the_title(); ?>
                        </h3>

                        <div class="p-result-item__excerpt">
                            <?php 
                                echo esc_html( mb_strimwidth( strip_tags(get_the_content()), 0, 160, '…' ) ); 
                            ?>
                        </div>

                        <a href="<?php the_permalink(); ?>" class="c-button p-result-item__link">
                            詳細を見る
                        </a>
                    </article>
                <?php endforeach; wp_reset_postdata(); ?>
            </div>

        <?php else : ?>

            <div class="c-no-result">
                <p class="p-result-noresult__title">申し訳ございません。現在、該当カテゴリーの企業情報を拡充中です。</p>
                <p class="p-result-noresult__text">条件を広げて再検索いただくか、直接お問い合わせいただければ最適な企業をご紹介可能です。</p>
                
                <div class="p-result-actions">
                    <a href="<?php echo esc_url(home_url('/comparison/back-office/')); ?>" class="c-button" style="background:#666; color:#fff; padding:10px 20px; text-decoration:none; border-radius:4px;">条件を変えて戻る</a>
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="c-button" style="background:#000; color:#fff; padding:10px 20px; text-decoration:none; border-radius:4px;">個別で相談する</a>
                </div>
            </div>

        <?php endif; ?>

        <div class="p-result-cta">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="c-button p-result-cta__link">
            一括見積り依頼
            </a>
        </div>
    </div>
</main>

<?php get_footer(); ?>