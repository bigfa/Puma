<?php
/*
Template Name: Blogroll
Template Post Type: page
*/
?>
<?php get_header(); ?>
<main class="main-content">
    <section class="pArticle">
        <?php while (have_posts()) : the_post(); ?>
            <header class="pArticle--header">
                <h1 class="pArticle--title"><?php the_title(); ?></h1>
            </header>
            <?php echo puma_get_link_items(); ?>
            <div class="pGraph pArticle--content" itemprop="articleBody">
                <?php the_content(); ?>
            </div>
        <?php endwhile; ?>
    </section>
</main>
<?php get_footer(); ?>
