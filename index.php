<?php
/**
 * The template for displaying index pages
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
if ( is_home() ) {
	get_template_part( 'template-parts/layout/front/first-view' );
}

if ( is_home() ) {
	get_template_part(
		'template-parts/parts/first-view/image-slider'
	);
}

get_template_part(
  'template-parts/layout/archive/archive',
  'layout'
);
get_footer();?>