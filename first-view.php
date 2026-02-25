<?php
/**
 * First view template
 *
 * @since 1.0.0
 * @package Emanon Premium
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$layout = get_theme_mod( 'firstview_layout_type', 'display_none' );
?>

<?php
if ( 'display_none' != $layout ) {
	get_template_part( 'template-parts/parts/first-view/'. $layout );
}
?>