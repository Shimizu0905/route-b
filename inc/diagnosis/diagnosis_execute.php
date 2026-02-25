<?php
/**
 * 診断実行ハブ（全ジャンル共通版）
 */

if ( ! defined('ABSPATH') ) exit;

if ( session_status() !== PHP_SESSION_ACTIVE ) {
    session_start();
}

/**
 * 1. 診断対象業種（industry）を自動取得
 */
$industry = '';

if ( ! empty($_POST['industry']) ) {
    $industry = sanitize_text_field($_POST['industry']);
} else {
    global $post;
    $industry = $post->post_name; 
}

if ( empty($industry) ) {
    return;
}

/**
 * 2. POSTチェック
 */
if ( empty($_POST) ) {
    return;
}

/**
 * 3. raw 正規化
 */
$raw = diagnosis_normalize($_POST, $industry);

/**
 * 4. 検索 & スコアリング
 */
$result = diagnosis_score_companies($industry, $raw);

/**
 * 5. 表示用データ生成
 */
// スコアリング結果が持つ industry（バックオフィスなどで内部的に正規化された値）を優先しつつ、
// 表示マップの定義に合わせて業種キーを揃える
$display_industry = $result['industry'] ?? $industry;

// display_maps 側の定義とスラッグ名が異なるケースを吸収
// 例: ページスラッグ・scoring は 'hvac' だが、display_maps は 'aircon'
if ($display_industry === 'hvac') {
    $display_industry = 'aircon';
}

$display = diagnosis_build_display($raw, $display_industry);

/**
 * 6. メール通知（1回のみ）
 */
diagnosis_send_mail([
    'industry' => $industry,
    'raw'      => $raw,
    'display'  => $display,
    'posts'    => $result['posts'],
]);

/**
 * 7. セッション保存
 */
$_SESSION['diagnosis_result'] = [
    'industry'    => $industry,
    'raw'         => $raw,
    'display'     => $display,
    'posts'       => $result['posts'],
    'is_fallback' => $result['is_fallback'],
];

/**
 * 8. 結果ページへリダイレクト
 */
$redirect_url = home_url($industry . '-result/');

wp_safe_redirect($redirect_url);
exit;