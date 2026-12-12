<?php
/*
Template Name: Tags Template
Template Post Type: page
*/
get_header(); ?>
<main class="main-content container">
    <section class="pArticle">
        <?php while (have_posts()) : the_post(); ?>
            <header class="pArticle--header">
                <h1 class="pArticle--title"><?php the_title(); ?></h1>
            </header>
            <div class="archive--tagList">
                <?php
                $tags = get_tags();
                if (!empty($tags) && !is_wp_error($tags)) {
                    foreach ($tags as $tag) {
                        $link = get_tag_link($tag->term_id);
                        if (is_wp_error($link)) {
                            continue;
                        }
                ?>
                        <a class="archive--tagItem" title="<?php echo esc_attr($tag->name); ?>" aria-label="<?php echo esc_attr($tag->name); ?>" href="<?php echo esc_url($link); ?>">
                            <?php echo esc_html($tag->name); ?><span>(<?php echo (int) $tag->count; ?>)</span>
                        </a>
                <?php
                    }
                }
                ?>
            </div>
        <?php endwhile; ?>
    </section>
</main>
<?php get_footer(); ?>
