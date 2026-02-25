<?php
/**
 * Emanon Premium child functions
 */

if ( ! defined('ABSPATH') ) {
    exit;
}

/**
 * =====================================================
 * CSS / JS
 * =====================================================
 */
add_action( 'wp_enqueue_scripts', function () {

    wp_enqueue_style(
        'parent-style',
        T_DIRE_URI . '/style.css',
        [],
        THEME_VERSION
    );

    wp_enqueue_style(
        'comparison-style',
        get_stylesheet_directory_uri() . '/assets/css/comparison.css',
        ['parent-style'],
        filemtime( get_stylesheet_directory() . '/assets/css/comparison.css' )
    );
});

function add_custom_js() {
    wp_enqueue_script(
        'custom-js',
        get_stylesheet_directory_uri() . '/assets/js/custom.js',
        array('jquery'),
        null,
        true
    );
    wp_enqueue_script(
        'policy-check-js',
        get_stylesheet_directory_uri() . '/js/policy-check.js',
        array('jquery'),
        filemtime(get_stylesheet_directory() . '/js/policy-check.js'),
        true
    );
}
add_action('wp_enqueue_scripts', 'add_custom_js');
/**
 * =====================================================
 * セッション開始
 * =====================================================
 */
add_action('init', function () {
    if ( session_status() !== PHP_SESSION_ACTIVE ) {
        session_start();
    }
});

/**
 * =====================================================
 * 診断ロジック実行
 * =====================================================
 */

add_action('template_redirect', function () {
    // 1. POSTデータがない、または「結果ページ」自体にいる場合は何もしない
    if ( empty($_POST['category']) || strpos($_SERVER['REQUEST_URI'], '-result') !== false ) {
        return;
    }

    // 2. 診断入力ページから送信された時だけ、ハブを読み込む
    $dir = get_stylesheet_directory() . '/inc/diagnosis/';
    require_once $dir . 'display_maps.php';   // 変換表
    require_once $dir . 'normalize.php';      // データ正規化
    require_once $dir . 'scoring.php';        // スコア計算（各業界ロジック入り）
    require_once $dir . 'display.php';        // 日本語表示変換
    require_once $dir . 'mail.php';           // メール送信
    require_once $dir . 'diagnosis_execute.php'; // 実行・ジャンプ
}, 1 );
/**
 * =====================================================
 * MW WP Form 連携
 * =====================================================
 */
add_filter( 'mwform_value_mw-wp-form-116', function ( $value, $name ) {
    if ( $name !== 'genre' ) {
        return $value;
    }

    $genre_map = [
        'plumbing'     => '管工業',
        'hvac'         => '空調設備',
        'construction' => '建設業',
        'consulting'   => 'コンサル業',
        'backoffice'   => 'バックオフィス',
    ];

    if ( is_array( $value ) ) {
        $converted = array_map( fn($v) => $genre_map[$v] ?? $v, $value );
        return implode( '、', $converted );
    }

    return $genre_map[$value] ?? $value;

}, 10, 2 );

add_filter( 'mwform_value_mw-wp-form-116', function ( $value, $name ) {

    if ( empty($_SESSION['diagnosis_result']['display']) ) {
        return $value;
    }

    $display = $_SESSION['diagnosis_result']['display'];

    $map = [
        'cat_res'      => 'category',
        'area_res'     => 'area',
        'priority_res' => 'priority_point',
        'budget_res'   => 'budget',
        'deadline_res' => 'deadline',
    ];

    return isset($map[$name]) ? ($display[$map[$name]] ?? $value) : $value;

}, 10, 2 );
