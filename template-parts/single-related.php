<?php

/**
 * The template for displaying posts related to the current post
 *
 * @package Bigfa
 * @subpackage Puma
 * @since Puma 5.0.4
 */

$related_args = array(
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'post__not_in'        => array(get_the_ID()),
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
);

$post_categories = wp_get_post_categories(get_the_ID());
if (!empty($post_categories)) {
    $related_args['category__in'] = $post_categories;
}

$the_query = new WP_Query($related_args);
if ($the_query->have_posts()) : ?>
    <h3 class="pRelated--heroTitle"><?php esc_html_e('Related Posts', 'Puma'); ?></h3>
    <div class="pRelated--list">
        <?php while ($the_query->have_posts()) : $the_query->the_post();
            get_template_part('template-parts/content', 'related');
        endwhile; ?>
    </div>
<?php
endif;
wp_reset_postdata();
