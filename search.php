<?php echo "search.php"; ?><?php
get_header(); // ヘッダーの読み込み

if (have_posts()) :
    while (have_posts()) : the_post();
        // 5ジャンル共通の「表示用パーツ」を読み込む
        // これを書いておけば、中身のデザイン修正は1箇所で済みます
        get_template_part('parts/display', 'company-detail'); 
    endwhile;
endif;

get_footer(); // フッターの読み込み
?>