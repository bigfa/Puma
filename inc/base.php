<?php

class pumaBase
{
    public function __construct()
    {
        global $pumaSetting;

        add_action('after_setup_theme', array($this, 'setup_theme'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_filter('excerpt_length', array($this, 'excerpt_length'));
        add_filter('excerpt_more', array($this, 'excerpt_more'));
        add_filter('the_excerpt', array($this, 'custom_excerpt_length'), 999);
        add_filter('pre_option_link_manager_enabled', '__return_true');
        add_action('wp_head', array($this, 'head_output'), 11);
        add_action('edit_category_form_fields', array($this, 'add_category_cover_form_item'));
        add_action('edited_terms', array($this, 'update_my_category_fields'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));

        if ($pumaSetting->get_setting('toc')) {
            add_filter('the_content', array($this, 'puma_toc'));
        }
        if ($pumaSetting->get_setting('gravatar_proxy')) {
            add_filter('get_avatar_url', array($this, 'gravatar_proxy'), 10, 3);
        }
        if ($pumaSetting->get_setting('exclude_status')) {
            add_action('pre_get_posts', array($this, 'exclude_post_format'));
        }
        if ($pumaSetting->get_setting('image_zoom')) {
            add_filter('the_content', array($this, 'image_zoom'));
        }
        if ($pumaSetting->get_setting('rss_tag')) {
            add_action('rss2_head', array($this, 'add_rss_tag'));
        }
    }

    public function setup_theme()
    {
        load_theme_textdomain('Puma', get_template_directory() . '/languages');
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ));
        add_theme_support('title-tag');
        add_theme_support('post-formats', array('status'));
        add_theme_support('post-thumbnails');
        register_nav_menu('puma', __('Primary Menu', 'Puma'));
    }

    public function add_rss_tag()
    {
        global $pumaSetting;
        echo $pumaSetting->get_setting('rss_tag');
    }

    public function image_zoom($content)
    {
        $pattern     = "/<a(.*?)href=('|\")([^>]*)\.(bmp|gif|jpeg|jpg|png|webp)('|\")(.*?)>(.*?)<\/a>/i";
        $replacement = '<a$1href=$2$3.$4$5 data-action="imageZoomIn" $6>$7</a>';
        return preg_replace($pattern, $replacement, $content);
    }

    public function exclude_post_format($query)
    {
        if ($query->is_home() && $query->is_main_query()) {
            $tax_query = $query->get('tax_query');
            if (!is_array($tax_query)) {
                $tax_query = array();
            }
            $tax_query[] = array(
                'taxonomy' => 'post_format',
                'field'    => 'slug',
                'terms'    => array('post-format-status'),
                'operator' => 'NOT IN',
            );
            $query->set('tax_query', $tax_query);
        }
    }

    public function update_my_category_fields($term_id)
    {
        if (!isset($_POST['taxonomy']) || $_POST['taxonomy'] !== 'category') {
            return;
        }
        if (!isset($_POST['_category_cover'])) {
            return;
        }
        if (!current_user_can('manage_categories')) {
            return;
        }
        $nonce = isset($_POST['puma_category_cover_nonce'])
            ? sanitize_text_field(wp_unslash($_POST['puma_category_cover_nonce']))
            : '';
        if (!wp_verify_nonce($nonce, 'puma_category_cover_action')) {
            return;
        }

        $cover = esc_url_raw(trim(wp_unslash($_POST['_category_cover'])));
        if ($cover !== '') {
            update_term_meta($term_id, '_thumb', $cover);
        } else {
            delete_term_meta($term_id, '_thumb');
        }
    }

    /**
     * Add the custom cover field to the category editor.
     */
    public function add_category_cover_form_item($category)
    {
        $cover = (string) get_term_meta($category->term_id, '_thumb', true);
        wp_nonce_field('puma_category_cover_action', 'puma_category_cover_nonce');
?>
        <table class="form-table">
            <tr class="form-field">
                <th scope="row" valign="top"><label for="_category_cover"><?php esc_html_e('Cover', 'Puma'); ?></label></th>
                <td>
                    <input name="_category_cover" id="_category_cover" type="text" size="40" aria-required="false" value="<?php echo esc_attr($cover); ?>" class="regular-text ltr" />
                    <p class="description"><button type="button" id="upload-categoryCover" class="button"><?php esc_html_e('Upload', 'Puma'); ?></button></p>
                    <p class="description"><?php esc_html_e('Category cover url.', 'Puma'); ?></p>
                </td>
            </tr>
        </table>
<?php
    }

    public function gravatar_proxy($url, $id_or_email, $args)
    {
        global $pumaSetting;
        $proxy = trim((string) $pumaSetting->get_setting('gravatar_proxy'));
        $proxy = preg_replace('#^https?://#i', '', $proxy);
        $proxy = rtrim($proxy, '/');
        if ($proxy === '') {
            return $url;
        }

        return str_replace(
            array('www.gravatar.com', 'cn.gravatar.com', '0.gravatar.com', '1.gravatar.com', '2.gravatar.com', 'secure.gravatar.com', 'gravatar.com'),
            $proxy,
            $url
        );
    }

    public function puma_toc($content)
    {
        if (!is_singular() || !in_the_loop() || !is_main_query()) {
            return $content;
        }

        global $pumaSetting;
        $raw_start = (string) $pumaSetting->get_setting('toc_start');
        $toc_start = 3;
        if (preg_match('/([2-6])/', $raw_start, $m)) {
            $toc_start = (int) $m[1];
        }

        $pattern  = '/<h([' . $toc_start . '-6])([^>]*)>(.*?)<\/h\1>/is';
        $headings = array();
        $count    = 0;

        $content = preg_replace_callback($pattern, function ($match) use (&$headings, &$count) {
            $count++;
            $level      = (int) $match[1];
            $attrs      = $match[2];
            $inner_html = $match[3];

            if (preg_match('/\bid=[\'"]([^\'"]+)[\'"]/i', $attrs, $id_match)) {
                $anchor_id = $id_match[1];
                $heading   = $match[0];
            } else {
                $anchor_id = 'toc-' . $count;
                $heading   = sprintf('<h%d%s id="%s">%s</h%d>', $level, $attrs, esc_attr($anchor_id), $inner_html, $level);
            }

            $headings[] = array(
                'level' => $level,
                'id'    => $anchor_id,
                'title' => trim(wp_strip_all_tags($inner_html)),
            );

            return $heading;
        }, $content);

        if (empty($headings)) {
            return $content;
        }

        $toc   = '<ul>';
        $stack = array();

        foreach ($headings as $item) {
            $level = $item['level'];

            if (empty($stack)) {
                $stack[] = $level;
            } elseif ($level > end($stack)) {
                $toc .= '<ul>';
                $stack[] = $level;
            } else {
                while (count($stack) > 1 && $level < end($stack)) {
                    $toc .= '</li></ul>';
                    array_pop($stack);
                }
                if ($level > end($stack)) {
                    $toc .= '<ul>';
                    $stack[] = $level;
                } else {
                    if (count($stack) === 1 && $level < $stack[0]) {
                        $stack[0] = $level;
                    }
                    $toc .= '</li>';
                }
            }

            $toc .= sprintf(
                '<li><a href="#%s">%s</a>',
                esc_attr($item['id']),
                esc_html($item['title'])
            );
        }

        while (!empty($stack)) {
            $toc .= '</li></ul>';
            array_pop($stack);
        }

        return '<details class="pArticle--toc" open><summary>' . esc_html__('Table of content', 'Puma') . '</summary>' . $toc . '</details>' . $content;
    }

    public function head_output()
    {
        if (!apply_filters('puma_enable_seo_meta', true)) {
            return;
        }

        global $wp, $post, $pumaSetting;
        $current_url = home_url(add_query_arg(array(), $wp->request));

        $description = '';
        $ogmeta      = '<meta property="og:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
        $ogmeta     .= '<meta property="og:url" content="' . esc_url($current_url) . '">' . "\n";

        if (is_singular() && $post instanceof WP_Post) {
            $post_id    = $post->ID;
            $author_id  = $post->post_author;
            $custom_des = get_post_meta($post_id, '_description', true);
            if ($custom_des === '') {
                $custom_des = get_post_meta($post_id, '_desription', true);
            }
            if ($custom_des !== '') {
                $description = (string) $custom_des;
            } else {
                $description = wp_strip_all_tags($post->post_title) . '，' . __('author', 'Puma') . ':' . get_the_author_meta('nickname', $author_id) . '，' . __('published on', 'Puma') . get_the_date('Y-m-d', $post_id);
            }
            $description = mb_substr(trim($description), 0, 220, 'utf-8');
            $image_url   = puma_get_background_image($post_id);

            echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
            if (!empty($image_url)) {
                $ogmeta .= '<meta property="og:image" content="' . esc_url($image_url) . '">' . "\n";
            }
            $ogmeta .= '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
            $ogmeta .= '<meta property="og:type" content="article">' . "\n";

            $twitter_meta  = '<meta name="twitter:card" content="summary_large_image">' . "\n";
            if (!empty($image_url)) {
                $twitter_meta .= '<meta name="twitter:image:src" content="' . esc_url($image_url) . '">' . "\n";
            }
            $twitter_meta .= '<meta name="twitter:title" content="' . esc_attr(wp_strip_all_tags($post->post_title)) . '">' . "\n";
            $twitter_meta .= '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
            echo $twitter_meta;
        } else {
            if (is_home()) {
                $description = (string) $pumaSetting->get_setting('description');
            } elseif (is_category()) {
                $cat_desc    = trim(wp_strip_all_tags(category_description()));
                $description = single_cat_title('', false) . ($cat_desc !== '' ? ' - ' . $cat_desc : '');
            } elseif (is_tag()) {
                $description = trim(wp_strip_all_tags(tag_description()));
            } else {
                $description = (string) $pumaSetting->get_setting('description');
            }
            $description = mb_substr(trim($description), 0, 220, 'utf-8');

            $default_thumb = (string) $pumaSetting->get_setting('og_default_thumb');
            if ($default_thumb !== '') {
                $ogmeta .= '<meta property="og:image" content="' . esc_url($default_thumb) . '">' . "\n";
            }
            if ($description !== '') {
                $ogmeta .= '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
                echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
            }
            $ogmeta .= '<meta property="og:type" content="website">' . "\n";
        }

        echo $ogmeta;
    }

    public function custom_excerpt_length($excerpt)
    {
        if (has_excerpt()) {
            $excerpt = wpautop(wp_trim_words(wp_strip_all_tags($excerpt), apply_filters('excerpt_length', 80)));
        }
        return $excerpt;
    }

    public function excerpt_more($more)
    {
        return '...';
    }

    public function excerpt_length($length)
    {
        return 80;
    }

    public function admin_enqueue_scripts($hook = '')
    {
        if (in_array($hook, array('term.php', 'edit-tags.php'), true) && isset($_GET['taxonomy']) && $_GET['taxonomy'] === 'category') {
            wp_enqueue_media();
            wp_enqueue_script('puma-setting', get_template_directory_uri() . '/build/js/setting.min.js', array('jquery'), PUMA_VERSION, true);
            wp_localize_script(
                'puma-setting',
                'obvInit',
                array(
                    'is_single'       => is_singular(),
                    'post_id'         => get_the_ID(),
                    'restfulBase'     => esc_url_raw(rest_url()),
                    'nonce'           => wp_create_nonce('wp_rest'),
                    'settingNonce'    => wp_create_nonce('puma_setting_nonce'),
                    'ajaxurl'         => admin_url('admin-ajax.php'),
                    'success_message' => __('Setting saved success!', 'Puma'),
                    'error_message'   => __('Failed to save settings.', 'Puma'),
                    'upload_title'    => __('Upload Image', 'Puma'),
                    'upload_button'   => __('Set Category Image', 'Puma'),
                )
            );
        }
    }

    public function enqueue_styles()
    {
        global $pumaSetting;
        wp_dequeue_style('global-styles');
        wp_enqueue_style('puma-style', get_template_directory_uri() . '/build/css/app.min.css', array(), PUMA_VERSION, 'all');

        $custom_css = $pumaSetting->get_setting('css');
        if ($custom_css) {
            wp_add_inline_style('puma-style', $custom_css);
        }

        $banner = $pumaSetting->get_setting('banner');
        if ($banner) {
            wp_add_inline_style('puma-style', '.pHeader{background-image:url(' . esc_url($banner) . ');}');
        }

        if ($pumaSetting->get_setting('disable_block_css')) {
            wp_dequeue_style('wp-block-library');
            wp_dequeue_style('wp-block-library-theme');
            wp_dequeue_style('wc-blocks-style');
        }
    }

    public function enqueue_scripts()
    {
        global $pumaSetting;
        wp_enqueue_script('puma-script', get_template_directory_uri() . '/build/js/app.min.js', array(), PUMA_VERSION, true);
        wp_localize_script(
            'puma-script',
            'obvInit',
            array(
                'is_single'                   => is_singular(),
                'post_id'                     => (int) get_the_ID(),
                'restfulBase'                 => esc_url_raw(rest_url()),
                'nonce'                       => wp_create_nonce('wp_rest'),
                'darkmode'                    => (bool) $pumaSetting->get_setting('darkmode'),
                'version'                     => PUMA_VERSION,
                'is_archive'                  => is_archive(),
                'archive_id'                  => (int) get_queried_object_id(),
                'hide_home_cover'             => (bool) $pumaSetting->get_setting('hide_home_cover'),
                'comment_submit_success_text' => __('Comment submitted successfully!', 'Puma'),
                'comment_error_text'          => __('Failed to submit comment. Please try again.', 'Puma'),
                'copy_success_text'           => __('Copy success.', 'Puma'),
                'copy_failed_text'            => __('Failed to copy link.', 'Puma'),
                'loading_text'                => __('Loading...', 'Puma'),
                'now_text'                    => __('Just now', 'Puma'),
                'like_success_message'        => __('You liked this post!', 'Puma'),
                'already_liked_message'       => __('You have already liked this post!', 'Puma'),
            )
        );
        $custom_js = $pumaSetting->get_setting('javascript');
        if ($custom_js) {
            wp_add_inline_script('puma-script', $custom_js);
        }
        if (is_singular() && comments_open() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }
    }
}

global $pumaBase;
$pumaBase = new pumaBase();
