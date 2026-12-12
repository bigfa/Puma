<div class="pRelated--item" itemscope itemtype="https://schema.org/Article">
    <a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>" title="<?php the_title_attribute(); ?>" itemprop="url">
        <?php if (puma_is_has_image(get_the_ID())) : ?>
            <div class="pRelated--image">
                <img src="<?php echo esc_url(puma_get_background_image(get_the_ID(), 400, 200)); ?>" class="cover" alt="<?php the_title_attribute(); ?>" itemprop="image" />
            </div>
        <?php endif; ?>
        <div class="pRelated--title" itemprop="headline">
            <?php the_title(); ?>
        </div>
        <div class="pRelated--meta">
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>" itemprop="datePublished">
                <?php echo esc_html(get_the_date('Y-m-d')); ?>
            </time>
            <span class="sep"></span>
            <?php echo esc_html(puma_get_post_read_time_text(get_the_ID())); ?>
        </div>
    </a>
</div>
