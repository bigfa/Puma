<?php
define('PUMA_VERSION', wp_get_theme(get_template())->get('Version'));
define('PUMA_SETTING_KEY', 'puma_setting');
define('PUMA_POST_LIKE_KEY', '_postlike');
define('PUMA_POST_VIEW_KEY', 'views');
define('PUMA_ARCHIVE_VIEW_KEY', 'views');

require get_template_directory() . '/inc/setting.php';

/**
 * Functional Package additions.
 */
require get_template_directory() . '/inc/pack.php';

/**
 * Theme update additions.
 */
require get_template_directory() . '/inc/update.php';

/**
 * Theme base & comment additions.
 */
require get_template_directory() . '/inc/base.php';
require get_template_directory() . '/inc/comment.php';

/**
 * Get the primary image URL for a post (cached per post ID).
 *
 * @param int      $post_id Post ID.
 * @param int|null $width   Optional crop width for CDN resize.
 * @param int|null $height  Optional crop height for CDN resize.
 * @return string
 */
function puma_get_background_image($post_id, $width = null, $height = null)
{
    static $cache = array();
    global $pumaSetting;

    $post_id = (int) $post_id;
    if (!isset($cache[$post_id])) {
        $output = '';
        if (has_post_thumbnail($post_id)) {
            $thumb_src = wp_get_attachment_image_src(get_post_thumbnail_id($post_id), 'full');
            if (is_array($thumb_src) && !empty($thumb_src[0])) {
                $output = $thumb_src[0];
            }
        }

        if (empty($output)) {
            $banner = get_post_meta($post_id, '_banner', true);
            if (!empty($banner)) {
                $output = (string) $banner;
            }
        }

        if (empty($output)) {
            $content = (string) get_post_field('post_content', $post_id);
            if (preg_match('/<img[^>]+src=[\'"]([^\'"]+)[\'"]/i', $content, $match)) {
                $output = $match[1];
            } else {
                $default_thumbnail = $pumaSetting->get_setting('default_thumbnail');
                $output = is_string($default_thumbnail) ? $default_thumbnail : '';
            }
        }

        $cache[$post_id] = $output;
    }

    $output = $cache[$post_id];
    $width  = (int) $width;
    $height = (int) $height;

    if (!empty($output) && $height > 0 && $width > 0) {
        if ($pumaSetting->get_setting('upyun')) {
            $output .= "!/both/{$width}x{$height}";
        } elseif ($pumaSetting->get_setting('oss')) {
            $output .= "?x-oss-process=image/crop,w_{$width},h_{$height}";
        } elseif ($pumaSetting->get_setting('qiniu')) {
            $output .= "?imageView2/1/w/{$width}/h/{$height}";
        }
    }

    return $output;
}

/**
 * Check whether a post has a thumbnail, banner meta, or inline image.
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function puma_is_has_image($post_id)
{
    static $has_image = array();

    $post_id = (int) $post_id;
    if (isset($has_image[$post_id])) {
        return $has_image[$post_id];
    }

    if (has_post_thumbnail($post_id)) {
        $thumb_src = wp_get_attachment_image_src(get_post_thumbnail_id($post_id), 'full');
        if (is_array($thumb_src) && !empty($thumb_src[0])) {
            $has_image[$post_id] = true;
            return true;
        }
    }

    if (get_post_meta($post_id, '_banner', true)) {
        $has_image[$post_id] = true;
        return true;
    }

    $content = (string) get_post_field('post_content', $post_id);
    $has_image[$post_id] = (bool) preg_match('/<img[^>]+src=[\'"]([^\'"]+)[\'"]/i', $content);

    return $has_image[$post_id];
}

/**
 * Handles JavaScript detection.
 *
 * Adds a `js` class to the root `<html>` element when JavaScript is detected.
 *
 * @since Puma 2.1.0
 */
function puma_javascript_detection()
{
    echo "<script>(function(html){html.className = html.className.replace(/\\bno-js\\b/,'js')})(document.documentElement);</script>\n";
}
add_action('wp_head', 'puma_javascript_detection', 0);

/**
 * Move the comment textarea field to the end of the comment form.
 *
 * @since Puma 2.0.4
 */
function puma_recover_comment_fields($comment_fields)
{
    if (isset($comment_fields['comment'])) {
        $comment = $comment_fields['comment'];
        unset($comment_fields['comment']);
        $comment_fields['comment'] = $comment;
    }
    return $comment_fields;
}
add_filter('comment_form_fields', 'puma_recover_comment_fields');

/**
 * Customize default search form.
 *
 * @since Puma 3.0.1
 */
function puma_get_search_form()
{
    $input_id = wp_unique_id('puma-search-');
    $form = '<form role="search" method="get" class="search-form" action="' . esc_url(home_url('/')) . '">'
        . '<label class="screen-reader-text" for="' . esc_attr($input_id) . '">' . esc_html__('Enter to search..', 'Puma') . '</label>'
        . '<input type="search" id="' . esc_attr($input_id) . '" class="search-field" placeholder="' . esc_attr__('Enter to search..', 'Puma') . '" value="' . esc_attr(get_search_query()) . '" name="s" />'
        . '</form>';
    return $form;
}
add_filter('get_search_form', 'puma_get_search_form');
