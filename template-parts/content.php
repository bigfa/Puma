<article class="pBlock--item<?php if (is_sticky()) echo ' sticky'; ?>" itemscope itemtype="https://schema.org/Article">
    <header class="pBlock--header">
        <h2 class="pBlock--title" itemprop="headline">
            <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><?php the_title(); ?></a>
        </h2>
        <div class="pBlock--postMetaWrap">
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>" itemprop="datePublished"><?php echo esc_html(human_time_diff(get_the_time('U'), current_time('U')) . __(' ago', 'Puma')); ?></time>
        </div>
    </header>
    <div class="pBlock--snippet pGraph" itemprop="about">
        <?php
        global $pumaSetting;
        if ((has_post_thumbnail() || !$pumaSetting->get_setting('hide_home_cover')) && puma_is_has_image(get_the_ID())) : ?>
            <p class="with-img">
                <img src="<?php echo esc_url(puma_get_background_image(get_the_ID())); ?>" alt="<?php the_title_attribute(); ?>" class="home--cover" itemprop="image" />
            </p>
            <?php if (post_password_required()) : ?>
                <?php the_content(__('Read More.', 'Puma')); ?>
            <?php else : ?>
                <?php if (has_excerpt()) : ?>
                    <?php the_excerpt(); ?>
                <?php else : ?>
                    <p><?php echo esc_html(puma_get_post_excerpt(get_the_ID(), 220)); ?></p>
                <?php endif; ?>
                <p><a class="more-link" href="<?php the_permalink(); ?>" rel="nofollow" title="<?php the_title_attribute(); ?>"><?php esc_html_e('Read More.', 'Puma'); ?></a></p>
            <?php endif; ?>
        <?php else : ?>
            <?php the_content(__('Read More.', 'Puma')); ?>
        <?php endif; ?>
    </div>
    <div class="pBlock--footer">
        <?php the_category(','); ?>
        <span class="sep"></span>
        <?php echo esc_html(puma_get_post_views_text(false, false, false, get_the_ID())); ?>
        <span class="sep"></span>
        <?php echo esc_html(puma_get_post_read_time_text(get_the_ID())); ?>
    </div>
</article>
