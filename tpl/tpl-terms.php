<?php
/*
Template Name: Categories
Template Post Type: page
*/
get_header(); ?>

<main class="main-content container">
    <section class="pArticle">
        <?php while (have_posts()) : the_post(); ?>
            <header class="pArticle--header">
                <h1 class="pArticle--title"><?php the_title(); ?></h1>
            </header>
            <div class="pCategory--list">
                <?php
                $categories = get_terms(array(
                    'taxonomy'   => 'category',
                    'hide_empty' => false,
                    'order'      => 'DESC',
                ));
                if (!empty($categories) && !is_wp_error($categories)) {
                    foreach ($categories as $category) {
                        $link = get_term_link($category, 'category');
                        if (is_wp_error($link)) {
                            continue;
                        }
                        $thumb = (string) get_term_meta($category->term_id, '_thumb', true);
                ?>
                        <a class="pCategory--item" title="<?php echo esc_attr($category->name); ?>" aria-label="<?php echo esc_attr($category->name); ?>" href="<?php echo esc_url($link); ?>" data-count="<?php echo (int) $category->count; ?>">
                            <?php if ($thumb !== '') : ?>
                                <img class="pCategory--image" alt="<?php echo esc_attr($category->name); ?>" src="<?php echo esc_url($thumb); ?>">
                            <?php endif; ?>
                            <div class="pCategory--meta">
                                <div class="pCategory--title"><?php echo esc_html($category->name); ?></div>
                                <div class="pCategory--description"><?php echo esc_html($category->description); ?></div>
                            </div>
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
