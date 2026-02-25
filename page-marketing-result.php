<?php
/* Template Name: マーケティング診断結果 */

/**
 * 1. セッション開始とデータの受け取り
 */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// 診断結果が存在しない（直接アクセス等）場合は診断TOP（マーケティング）へ戻す
if ( empty($_SESSION['diagnosis_result']) ) {
    // リダイレクト先をマーケティングのスラッグに合わせて調整してください
    wp_redirect( home_url('/marketing/') ); 
    exit;
}

$result  = $_SESSION['diagnosis_result'];
$display = $result['display']; // 日本語変換済みの回答データ
$posts   = $result['posts'];   // スコアリング済みの企業投稿データ
$is_fallback_mode = $result['is_fallback'];

// 最大スコアの設定（カテゴリ1点 + 重視するポイント。適宜調整してください）
$max_possible_score = 2;

get_header(); ?>

<main class="result-content">
    <div class="inner">
        <h2 class="p-result-title">
            あなたにおすすめのマーケティング支援企業
        </h2>

        <?php if ( ! empty($posts) ) : ?>

            <?php if ( $is_fallback_mode ) : ?>
                <div class="p-result-fallback-msg">
                    <p>
                        「<?php echo esc_html($display['category']); ?>」対応の専門企業が少なかったため、<br>
                        総合マーケティング支援を含めてご紹介しています。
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
                                <strong>所在地：</strong><?php the_field('company_address'); ?>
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
                            サービス詳細を見る
                        </a>
                    </article>
                <?php endforeach; wp_reset_postdata(); ?>
            </div>

        <?php else : ?>

            <div class="c-no-result">
                <p class="p-result-noresult__title">申し訳ございません。現在、該当カテゴリーのマーケティング企業を拡充中です。</p>
                <p class="p-result-noresult__text">条件を広げて再検索いただくか、直接お問い合わせいただければ最適な支援会社をご紹介可能です。</p>
                
                <div class="p-result-actions">
                    <a href="<?php echo esc_url(home_url('/marketing/')); ?>" class="c-button" style="background:#666; color:#fff; padding:10px 20px; text-decoration:none; border-radius:4px;">条件を変えて戻る</a>
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="c-button" style="background:#000; color:#fff; padding:10px 20px; text-decoration:none; border-radius:4px;">プロに直接相談する</a>
                </div>
            </div>

        <?php endif; ?>

        <div class="p-result-cta">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="c-button p-result-cta__link">
                おすすめ企業へ一括で見積り依頼
            </a>
        </div>
    </div>
</main>

<?php get_footer(); ?>