<?php
/**
 * The template for displaying header
 *
 * @since 1.0.0
 * @package Emanon Premium
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$cache_layout = get_theme_mod( 'cache_layout' );
$cache_key    = $cache_layout ? 'header_'. DEVICE : '';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> prefix="og: http://ogp.me/ns#">
<head>
    <meta name="description" content="課題解決への最短ルートを導き出す、BtoBソリューションデータベース。 Webから現場系まで網羅した「次の一手への道標」が、迷いのない意思決定と事業成長を加速させます。">
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <meta name="format-detection" content="telephone=no">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@400;700&family=Damion&family=Noto+Serif+JP:wght@400;700&family=Patua+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.8.2/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

    <?php wp_head(); // これがEmanonの全設定を読み込む心臓部です ?>
</head>

<body ontouchstart="" <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="wrapper" class="l-container">

<?php do_action( 'emanon_before_header' ); ?>

<?php
    $hide_header = post_custom( 'emanon_hide_header' );
    if ( is_singular() && $hide_header ) {
        // 特定ページでヘッダーを隠す機能
    } else {
        $header_layout = get_theme_mod( 'header_layout', 'header_default' );
        $custom_header = post_custom( 'emanon_custom_header_shortcode' );
        if ( $custom_header ) {
            $header_layout = 'header_default';
        }
        // Emanon独自のテンプレートを読み込み
        get_emanon_cached_template_part( 'template-parts/layout/header/'. $header_layout, $cache_key );
    }
?>

<?php do_action( 'emanon_after_header' ); ?>

