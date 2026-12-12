<?php

/**
 * Display theme credit message.
 *
 * @since Puma 2.1.0
 */
function puma_credit_print()
{
    $output = 'Just a <a href="https://fatesinger.com" target="_blank" rel="noopener noreferrer">bigfa</a> theme<span class="sep"></span>Blog since ' . esc_html(puma_get_site_created_year());
    echo apply_filters('puma_footer', $output);
}
add_action('puma_credit', 'puma_credit_print');

/**
 * Fallback menu callback linking admins to the menu manager.
 *
 * @since Puma 2.1.0
 *
 * @param array $args wp_nav_menu arguments.
 * @return string|void
 */
function puma_link_to_menu_editor($args)
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $args = wp_parse_args($args, array(
        'before'          => '',
        'after'           => '',
        'link_before'     => '',
        'link_after'      => '',
        'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
        'menu_id'         => '',
        'menu_class'      => '',
        'container'       => '',
        'container_class' => '',
        'container_id'    => '',
        'echo'            => true,
    ));

    $link = $args['link_before']
        . '<a href="' . esc_url(admin_url('nav-menus.php')) . '">'
        . $args['before'] . esc_html__('Add a menu', 'Puma') . $args['after']
        . '</a>'
        . $args['link_after'];

    if (false !== stripos($args['items_wrap'], '<ul') || false !== stripos($args['items_wrap'], '<ol')) {
        $link = '<li>' . $link . '</li>';
    }

    $output = sprintf($args['items_wrap'], esc_attr($args['menu_id']), esc_attr($args['menu_class']), $link);
    if (!empty($args['container'])) {
        $container = tag_escape($args['container']);
        $output    = sprintf(
            '<%1$s class="%2$s" id="%3$s">%4$s</%1$s>',
            $container,
            esc_attr($args['container_class']),
            esc_attr($args['container_id']),
            $output
        );
    }

    if ($args['echo']) {
        echo $output;
    }

    return $output;
}

/**
 * Get taxonomy links with post counts.
 *
 * @since Puma 2.1.0
 *
 * @param int    $id       Post ID.
 * @param string $taxonomy Taxonomy name.
 * @return string|false|WP_Error
 */
function puma_get_the_term_list($id, $taxonomy)
{
    $terms = get_the_terms($id, $taxonomy);
    if (is_wp_error($terms)) {
        return $terms;
    }
    if (empty($terms)) {
        return false;
    }

    $term_links = '';
    foreach ($terms as $term) {
        $link = get_term_link($term, $taxonomy);
        if (is_wp_error($link)) {
            return $link;
        }
        $term_links .= sprintf(
            '<a href="%s" class="post--keyword" data-title="%s" data-type="%s" data-term-id="%d">%s<sup>[%d]</sup></a>',
            esc_url($link),
            esc_attr($term->name),
            esc_attr($taxonomy),
            (int) $term->term_id,
            esc_html($term->name),
            (int) $term->count
        );
    }

    return $term_links;
}

/**
 * Get link items by category ID.
 *
 * @since Puma 2.1.0
 *
 * @param int|null $id Link category ID.
 * @return string
 */
function puma_get_the_link_items($id = null)
{
    $args = array('orderby' => 'date');
    if ($id !== null) {
        $args['category'] = (int) $id;
    }

    $bookmarks = get_bookmarks($args);
    $output    = '';
    if (!empty($bookmarks)) {
        $output .= '<div class="pLink--list">';
        foreach ($bookmarks as $bookmark) {
            $output .= sprintf(
                '<div class="pLink--item"><a href="%s" title="%s" target="_blank" rel="noopener noreferrer">%s<strong>%s</strong><span class="sitename">%s</span></a></div>',
                esc_url($bookmark->link_url),
                esc_attr($bookmark->link_description),
                get_avatar($bookmark->link_notes, 32),
                esc_html($bookmark->link_name),
                esc_html($bookmark->link_description)
            );
        }
        $output .= '</div>';
    } else {
        $output = esc_html__('No links', 'Puma');
    }

    return $output;
}

/**
 * Get grouped link items for the blogroll page.
 *
 * @since Puma 2.1.0
 *
 * @return string
 */
function puma_get_link_items()
{
    $linkcats = get_terms(array('taxonomy' => 'link_category'));
    $result   = '';
    if (!is_wp_error($linkcats) && !empty($linkcats)) {
        foreach ($linkcats as $linkcat) {
            $result .= '<h3 class="pLink--title">' . esc_html($linkcat->name) . '</h3>';
            if (!empty($linkcat->description)) {
                $result .= '<div class="pLink--subtitle">' . esc_html($linkcat->description) . '</div>';
            }
            $result .= puma_get_the_link_items($linkcat->term_id);
        }
    } else {
        $result = puma_get_the_link_items();
    }

    return $result;
}

/**
 * Get site creation year safely (even if user ID 1 no longer exists).
 *
 * @since Puma 2.1.4
 *
 * @return string
 */
function puma_get_site_created_year()
{
    static $year = null;
    if ($year !== null) {
        return $year;
    }

    $admin_created = get_userdata(1);
    if ($admin_created && !empty($admin_created->user_registered)) {
        $year = gmdate('Y', strtotime($admin_created->user_registered));
        return $year;
    }

    $earliest_users = get_users(array(
        'orderby' => 'registered',
        'order'   => 'ASC',
        'number'  => 1,
        'fields'  => array('user_registered'),
    ));
    if (!empty($earliest_users[0]->user_registered)) {
        $year = gmdate('Y', strtotime($earliest_users[0]->user_registered));
        return $year;
    }

    $year = gmdate('Y');
    return $year;
}

/**
 * Flush cached archive HTML whenever posts or comments change.
 */
function puma_flush_archive_cache()
{
    delete_transient('puma_post_archive_html');
}
add_action('save_post', 'puma_flush_archive_cache');
add_action('deleted_post', 'puma_flush_archive_cache');
add_action('trashed_post', 'puma_flush_archive_cache');
add_action('comment_post', 'puma_flush_archive_cache');
add_action('wp_set_comment_status', 'puma_flush_archive_cache');

/**
 * Build a plain-text excerpt without triggering the_content filters.
 *
 * @param int|null $post_id Post ID.
 * @param int      $length  Character width limit.
 * @return string
 */
function puma_get_post_excerpt($post_id = null, $length = 220)
{
    $post_id = $post_id ? (int) $post_id : (int) get_the_ID();
    $content = (string) get_post_field('post_content', $post_id);
    $plain   = wp_strip_all_tags(strip_shortcodes($content));
    $plain   = trim((string) preg_replace('/\s+/u', ' ', $plain));

    return mb_strimwidth($plain, 0, (int) $length, '...', 'UTF-8');
}

function puma_get_post_views($post_id = 0)
{
    $views_number = (int) get_post_meta((int) $post_id, PUMA_POST_VIEW_KEY, true);

    /**
     * Filters the returned views for a post.
     *
     * @since Puma 5.1.0
     */
    return apply_filters('puma_get_post_views', $views_number, $post_id);
}

/**
 * Format post view count text.
 *
 * @since Puma 5.1.0
 *
 * @param string|false $zero Zero views label.
 * @param string|false $one  Single view label.
 * @param string|false $more Multiple views label containing %d.
 * @param int          $post Post ID.
 * @return string
 */
function puma_get_post_views_text($zero = false, $one = false, $more = false, $post = 0)
{
    $views = puma_get_post_views($post);
    if ($views === 0) {
        return $zero ? $zero : __('No views yet', 'Puma');
    } elseif ($views === 1) {
        return $one ? $one : __('1 view', 'Puma');
    }

    return $more ? str_replace('%d', (string) $views, $more) : sprintf(__('%d views', 'Puma'), $views);
}

/**
 * Count inline images in post content without re-running the_content filters.
 *
 * @param int $post_id Post ID.
 * @return int
 */
function puma_get_post_image_count($post_id)
{
    static $cache = array();
    $post_id = (int) $post_id;
    if (isset($cache[$post_id])) {
        return $cache[$post_id];
    }

    $content          = (string) get_post_field('post_content', $post_id);
    $cache[$post_id]  = (int) preg_match_all('/<img[^>]+src=[\'"]([^\'"]+)[\'"]/i', $content);

    return $cache[$post_id];
}

/**
 * Estimate post reading time in minutes (supports both CJK and Latin scripts).
 *
 * @param int $post_id Post ID.
 * @return int
 */
function puma_get_post_read_time($post_id)
{
    static $cache = array();
    $post_id = (int) $post_id;
    if (isset($cache[$post_id])) {
        return $cache[$post_id];
    }

    $content = (string) get_post_field('post_content', $post_id);
    $plain   = wp_strip_all_tags(strip_shortcodes($content));

    $cjk_count   = (int) preg_match_all('/[\x{4e00}-\x{9fff}\x{3400}-\x{4dbf}\x{3040}-\x{30ff}\x{ac00}-\x{d7af}]/u', $plain);
    $non_cjk     = (string) preg_replace('/[\x{4e00}-\x{9fff}\x{3400}-\x{4dbf}\x{3040}-\x{30ff}\x{ac00}-\x{d7af}]/u', ' ', $plain);
    $latin_count = str_word_count($non_cjk);

    $reading_minutes = ($cjk_count / 350) + ($latin_count / 200);
    $image_count     = puma_get_post_image_count($post_id);
    if ($image_count > 0) {
        $reading_minutes += $image_count * 0.2;
    }

    $cache[$post_id] = max(1, (int) ceil($reading_minutes));
    return $cache[$post_id];
}

function puma_get_post_read_time_text($post_id)
{
    $reading_time = puma_get_post_read_time($post_id);
    if ($reading_time <= 1) {
        return __('1 min read', 'Puma');
    }

    return sprintf(__('%d min read', 'Puma'), $reading_time);
}
