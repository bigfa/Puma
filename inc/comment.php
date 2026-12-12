<?php

class pumaComment
{
    /**
     * Cached normalized bookmark host map for O(1) friend lookups.
     *
     * @var array<string,bool>|null
     */
    private $friend_hosts = null;

    public function __construct()
    {
        global $pumaSetting;
        add_action('rest_api_init', array($this, 'register_routes'));
        if ($pumaSetting->get_setting('show_author') && !is_admin()) {
            add_filter('get_comment_author', array($this, 'get_comment_author_hack'), 10, 3);
        }
        if ($pumaSetting->get_setting('show_parent')) {
            add_filter('get_comment_text', array($this, 'hack_get_comment_text'), 0, 2);
        }
        if ($pumaSetting->get_setting('disable_comment_link')) {
            add_filter('get_comment_author_link', array($this, 'get_comment_author_link_hack'), 10, 3);
        }
        if ($pumaSetting->get_setting('friend_icon') && !is_admin()) {
            add_filter('get_comment_author', array($this, 'show_friend_icon'), 10, 3);
        }
    }

    /**
     * Normalize a URL or host string to a lowercase host without leading www.
     *
     * @param string $url URL or hostname.
     * @return string
     */
    private function normalize_host($url)
    {
        $url = trim((string) $url);
        if ($url === '') {
            return '';
        }
        if (strpos($url, '://') === false) {
            $url = 'https://' . $url;
        }
        $host = wp_parse_url($url, PHP_URL_HOST);
        if (!is_string($host) || $host === '') {
            return '';
        }
        $host = strtolower($host);
        if (strpos($host, 'www.') === 0) {
            $host = substr($host, 4);
        }
        return $host;
    }

    /**
     * Check whether the given URL/host belongs to a site in the blogroll.
     *
     * @param string $url URL or hostname.
     * @return bool
     */
    public function is_friend($url = '')
    {
        $host = $this->normalize_host($url);
        if ($host === '') {
            return false;
        }

        if ($this->friend_hosts === null) {
            $this->friend_hosts = array();
            $bookmarks          = get_bookmarks();
            if (is_array($bookmarks)) {
                foreach ($bookmarks as $bookmark) {
                    $bookmark_host = $this->normalize_host($bookmark->link_url);
                    if ($bookmark_host !== '') {
                        $this->friend_hosts[$bookmark_host] = true;
                    }
                }
            }
        }

        return isset($this->friend_hosts[$host]);
    }

    public function show_friend_icon($comment_author, $comment_id, $comment)
    {
        $comment_author_url = isset($comment->comment_author_url) ? (string) $comment->comment_author_url : '';
        if ($comment_author_url === '') {
            return $comment_author;
        }

        return $this->is_friend($comment_author_url)
            ? $comment_author . '<svg viewBox="0 0 64 64" fill="none" role="presentation" aria-hidden="true" focusable="false" class="friend--icon" title="' . esc_attr__('Friend of author.', 'Puma') . '"><path fill-rule="evenodd" clip-rule="evenodd" d="M56.48 38.3C58.13 36.58 60 34.6 60 32c0-2.6-1.88-4.57-3.52-6.3-.95-.97-1.98-2.05-2.3-2.88-.33-.82-.35-2.17-.38-3.49-.02-2.43-.07-5.2-2-7.13-1.92-1.92-4.7-1.97-7.13-2h-.43c-1.17-.02-2.29-.04-3.07-.38-.87-.37-1.9-1.35-2.87-2.3C36.58 5.89 34.6 4 32 4c-2.6 0-4.57 1.88-6.3 3.53-.97.94-2.05 1.97-2.88 2.3-.82.32-2.17.34-3.49.37-2.43.03-5.2.08-7.13 2-1.92 1.93-1.97 4.7-2 7.13v.43c-.02 1.17-.04 2.29-.38 3.06-.37.88-1.35 1.9-2.3 2.88C5.89 27.43 4 29.4 4 32c0 2.6 1.88 4.58 3.53 6.3.94.98 1.97 2.05 2.3 2.88.32.82.34 2.17.37 3.49.03 2.43.08 5.2 2 7.13 1.93 1.93 4.7 1.98 7.13 2h.43c1.17.02 2.29.04 3.06.38.88.37 1.9 1.34 2.88 2.3C27.43 58.13 29.4 60 32 60c2.6 0 4.58-1.88 6.3-3.52.98-.95 2.05-1.98 2.88-2.3.82-.33 2.17-.35 3.49-.38 2.43-.02 5.2-.07 7.13-2 1.93-1.92 1.98-4.7 2-7.13v-.43c.02-1.17.04-2.29.38-3.07.37-.87 1.34-1.9 2.3-2.87zM33.1 45.15c-.66.47-1.55.47-2.22 0C27.57 42.8 18 35.76 18 28.9c0-6.85 6.5-10.25 13.26-4.45.43.37 1.05.37 1.48 0 6.76-5.8 13.27-2.4 13.26 4.45 0 6.56-9.57 13.9-12.89 16.24z" fill="#FFC017"></path></svg>'
            : $comment_author;
    }

    public function get_comment_author_link_hack($comment_author_link, $comment_author, $comment_id)
    {
        return $comment_author;
    }

    public function register_routes()
    {
        register_rest_route('puma/v1', '/comment', array(
            'methods'             => 'POST',
            'callback'            => array($this, 'handle_comment_post'),
            'permission_callback' => '__return_true',
        ));

        register_rest_route('puma/v1', '/view', array(
            'methods'             => 'POST',
            'callback'            => array($this, 'handle_post_view'),
            'permission_callback' => '__return_true',
            'args'                => array(
                'id' => array(
                    'required'          => true,
                    'validate_callback' => array($this, 'validate_positive_int'),
                    'sanitize_callback' => 'absint',
                ),
            ),
        ));

        register_rest_route('puma/v1', '/like', array(
            'methods'             => 'POST',
            'callback'            => array($this, 'handle_post_like'),
            'permission_callback' => '__return_true',
            'args'                => array(
                'id' => array(
                    'required'          => true,
                    'validate_callback' => array($this, 'validate_positive_int'),
                    'sanitize_callback' => 'absint',
                ),
            ),
        ));

        register_rest_route('puma/v1', '/archive/(?P<id>\d+)', array(
            'methods'             => 'POST',
            'callback'            => array($this, 'handle_archive_view'),
            'permission_callback' => '__return_true',
            'args'                => array(
                'id' => array(
                    'required'          => true,
                    'validate_callback' => array($this, 'validate_positive_int'),
                    'sanitize_callback' => 'absint',
                ),
            ),
        ));
    }

    public function validate_positive_int($value)
    {
        return is_numeric($value) && (int) $value > 0;
    }

    public function get_comment_author_hack($comment_author, $comment_id, $comment)
    {
        if (empty($comment->user_id)) {
            return $comment_author;
        }
        $post = get_post($comment->comment_post_ID);
        if ($post && (int) $comment->user_id === (int) $post->post_author) {
            $comment_author .= '<span class="comment--author__tip">' . esc_html__('Author', 'Puma') . '</span>';
        }
        return $comment_author;
    }

    public function handle_archive_view($request)
    {
        $term_id = absint($request['id']);
        $term    = get_term($term_id);
        if (!$term || is_wp_error($term)) {
            return new WP_REST_Response(array(
                'code'    => 404,
                'message' => is_wp_error($term) ? $term->get_error_message() : __('Term not found.', 'Puma'),
            ), 404);
        }

        $views = (int) get_term_meta($term_id, PUMA_ARCHIVE_VIEW_KEY, true);
        $views++;
        update_term_meta($term_id, PUMA_ARCHIVE_VIEW_KEY, $views);

        return array(
            'code'    => 200,
            'message' => __('Success', 'Puma'),
            'data'    => $views,
        );
    }

    public function hack_get_comment_text($comment_text, $comment)
    {
        if (!is_comment_feed() && !empty($comment->comment_parent)) {
            $parent = get_comment($comment->comment_parent);
            if ($parent) {
                $parent_link  = esc_url(get_comment_link($parent));
                $name         = esc_html($parent->comment_author);
                $comment_text = '<a href="' . $parent_link . '" class="comment--parent__link">@' . $name . '</a>' . $comment_text;
            }
        }
        return $comment_text;
    }

    public function handle_post_view($request)
    {
        $post_id = absint($request['id']);
        $post    = get_post($post_id);
        if (!$post || $post->post_status !== 'publish') {
            return new WP_REST_Response(array(
                'code'    => 404,
                'message' => __('Post not found.', 'Puma'),
            ), 404);
        }

        $post_views = (int) get_post_meta($post_id, PUMA_POST_VIEW_KEY, true);
        $post_views++;
        update_post_meta($post_id, PUMA_POST_VIEW_KEY, $post_views);

        return array(
            'code'    => 200,
            'message' => __('Success', 'Puma'),
            'data'    => $post_views,
        );
    }

    public function handle_post_like($request)
    {
        $post_id = absint($request['id']);
        $post    = get_post($post_id);
        if (!$post || $post->post_status !== 'publish') {
            return new WP_REST_Response(array(
                'code'    => 404,
                'message' => __('Post not found.', 'Puma'),
            ), 404);
        }

        $post_likes = (int) get_post_meta($post_id, PUMA_POST_LIKE_KEY, true);
        $post_likes++;
        update_post_meta($post_id, PUMA_POST_LIKE_KEY, $post_likes);

        return array(
            'code'    => 200,
            'message' => __('Success', 'Puma'),
            'data'    => $post_likes,
        );
    }

    public function handle_comment_post($request)
    {
        $params  = $request->get_params();
        $comment = wp_handle_comment_submission($params);
        if (is_wp_error($comment)) {
            $message = $comment->get_error_message();
            return new WP_REST_Response(array(
                'code'    => 400,
                'message' => $message ? wp_strip_all_tags($message) : __('Failed to submit comment. Please try again.', 'Puma'),
            ), 400);
        }

        $user = wp_get_current_user();
        do_action('set_comment_cookies', $comment, $user);
        $GLOBALS['comment'] = $comment;

        return array(
            'code'    => 200,
            'message' => __('Success', 'Puma'),
            'data'    => array(
                'author_avatar_urls' => esc_url_raw(get_avatar_url($comment->comment_author_email, array('size' => 64))),
                'comment_author'     => $comment->comment_author,
                'comment_author_url' => esc_url_raw($comment->comment_author_url),
                'comment_content'    => apply_filters('comment_text', get_comment_text($comment->comment_ID), $comment, array()),
                'comment_date'       => date_i18n('Y-m-d', strtotime($comment->comment_date)),
                'comment_date_gmt'   => $comment->comment_date_gmt,
                'comment_ID'         => (int) $comment->comment_ID,
            ),
        );
    }
}

new pumaComment();

// Comment template callback.
function puma_comment($comment, $args, $depth)
{
    $GLOBALS['comment'] = $comment;
    switch ($comment->comment_type) :
        case 'pingback':
        case 'trackback':
?>
            <li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">
                <div class="pingback-content"><?php comment_author_link(); ?></div>
            <?php
            break;
        default:
            ?>
            <li <?php comment_class('pComment--item'); ?> itemtype="https://schema.org/Comment" data-id="<?php comment_ID(); ?>" itemscope itemprop="comment" id="comment-<?php comment_ID(); ?>">
                <div class="pComment--body">
                    <div class="pComment--header">
                        <?php echo get_avatar($comment, 42); ?>
                        <div class="pComment--author" itemprop="author">
                            <?php echo get_comment_author_link(); ?>
                        </div>
                        <?php
                        comment_reply_link(array_merge($args, array(
                            'depth'      => $depth,
                            'max_depth'  => isset($args['max_depth']) ? $args['max_depth'] : get_option('thread_comments_depth'),
                            'reply_text' => __('Reply', 'Puma'),
                        )));
                        ?>
                    </div>
                    <div class="pComment--content" itemprop="description">
                        <?php comment_text(); ?>
                    </div>
                    <footer class="pComment--footer">
                        <time class="pComment--time" itemprop="datePublished" datetime="<?php echo esc_attr(get_comment_date('c')); ?>"><?php echo esc_html(human_time_diff(get_comment_time('U'), current_time('U')) . __(' ago', 'Puma')); ?></time>
                        <?php do_action('easy_location'); ?>
                    </footer>
                </div>
    <?php
            break;
    endswitch;
}
