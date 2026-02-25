<?php
get_header();

if (have_posts()) :
    while (have_posts()) : the_post();
        // カンマを使わず、ファイル名をフルで指定（.phpは不要）
        get_template_part('parts/display-company-detail'); 
    endwhile;
endif;

get_footer();
?>