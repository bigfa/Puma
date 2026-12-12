<?php get_header(); ?>
<main class="main-content">
    <div class="pError--area">
        <div class="pError--code">404</div>
        <p class="pError--message"><?php esc_html_e('Can not find any content', 'Puma'); ?></p>
        <div class="pRelated--list">
            <?php
            $the_query = new WP_Query(array(
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'posts_per_page'      => 6,
                'ignore_sticky_posts' => 1,
                'no_found_rows'       => true,
                'orderby'             => 'date',
                'order'               => 'DESC',
                'tax_query'           => array(
                    array(
                        'taxonomy' => 'post_format',
                        'field'    => 'slug',
                        'terms'    => array('post-format-status'),
                        'operator' => 'NOT IN',
                    ),
                ),
            ));
            while ($the_query->have_posts()) : $the_query->the_post();
                get_template_part('template-parts/content', 'related');
            endwhile;
            wp_reset_postdata(); ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>
