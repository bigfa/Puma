<?php
/*
Template Name: Post Archive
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
        <?php endwhile; ?>
        <div class="pArchive">
            <?php
            $output = get_transient('puma_post_archive_html');
            if ($output === false) {
                $args = array(
                    'post_type'              => 'post',
                    'post_status'            => 'publish',
                    'posts_per_page'         => -1,
                    'ignore_sticky_posts'    => 1,
                    'no_found_rows'          => true,
                    'update_post_meta_cache' => false,
                    'update_post_term_cache' => false,
                );
                $the_query     = new WP_Query($args);
                $posts_rebuild = array();
                while ($the_query->have_posts()) : $the_query->the_post();
                    $post_year = get_the_time('Y');
                    $post_mon  = get_the_time('m');
                    $posts_rebuild[$post_year][$post_mon][] = sprintf(
                        '<div class="pArchive--item"><a href="%s" class="pArchive--title">%s</a> <span class="pArchive--meta">(%d)</span></div>',
                        esc_url(get_permalink()),
                        esc_html(get_the_title()),
                        (int) get_comments_number()
                    );
                endwhile;
                wp_reset_postdata();

                $output = '';
                foreach ($posts_rebuild as $year => $months) {
                    $output .= '<div data-year="' . esc_attr($year) . '" class="pArchive--yearly">';
                    foreach ($months as $month => $items) {
                        $output .= '<h3 class="pArchive--monthly">' . esc_html($year . ' - ' . $month) . '</h3><div class="pArchive--list">';
                        foreach ($items as $item_html) {
                            $output .= $item_html;
                        }
                        $output .= '</div>';
                    }
                    $output .= '</div>';
                }
                set_transient('puma_post_archive_html', $output, HOUR_IN_SECONDS);
            }
            echo $output;
            ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
