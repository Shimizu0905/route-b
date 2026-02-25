<main id="main" class="p-single-company">

    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

        <div class="inner">
            <div class="p-single-company__content">
                <h1 class="p-single-company__title"><?php the_title(); ?></h1>

                <div class="p-single-company__details">
                    <div class="company__image">
                        <?php 
                        $image = get_field('company_image'); // 一旦、配列として受け取る
                        if( !empty($image) ): ?>
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                        <?php endif; ?>
                    </div>
                    <ul class="company-info">
                        <?php if ( get_field('company_name') ) : ?>
                            <li><strong>事業者：</strong><?php the_field('company_name'); ?></li>
                        <?php endif; ?>

                        <?php if ( get_field('company_address') ) : ?>
                            <li><strong>住所：</strong><?php the_field('company_address'); ?></li>
                        <?php endif; ?>

                        <?php if ( get_field('company_tel') ) : ?>
                            <li><strong>電話番号：</strong><?php the_field('company_tel'); ?></li>
                        <?php endif; ?>

                        <?php if ( get_field('company_email') ) : ?>
                            <li><strong>Email：</strong><?php the_field('company_email'); ?></li>
                        <?php endif; ?>

                        <?php if ( get_field('company_business') ) : ?>
                            <li><strong>事業内容：</strong><?php the_field('company_business'); ?></li>
                        <?php endif; ?>

                        <?php if ( get_field('company_url') ) : ?>
                            <li><strong>Webサイト：</strong><a href="<?php the_field('company_url'); ?>" target="_blank" rel="noopener">公式サイトはこちら</a></li>
                        <?php endif; ?>

                        <?php if ( get_field('company_message') ) : ?>
                            <li><strong>代表者メッセージ：</strong><?php the_field('company_message'); ?></li>
                        <?php endif; ?>

                        <?php if ( get_field('company_voice') ) : ?>
                            <li><strong>お客様の声：</strong><?php the_field('company_voice'); ?></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <button class="p-question__button">
                <a href="<?php echo esc_url(home_url('/contact/')); ?>">見積り依頼</a>
            </button>
    </article>

</main>