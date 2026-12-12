<?php

class pumaSetting
{
    public $config = null;
    private $settings = null;

    public function __construct($config = null)
    {
        if (is_array($config) && !empty($config)) {
            $this->config = $config;
        }
        add_action('admin_menu', [$this, 'setting_menu']);
        add_action('admin_enqueue_scripts', [$this, 'setting_scripts']);
        add_action('wp_ajax_puma_setting', [$this, 'setting_callback']);
    }

    /**
     * Lazily build settings schema so translations only run after init/after_setup_theme.
     *
     * @return array
     */
    public function get_config()
    {
        if (is_array($this->config)) {
            return $this->config;
        }

        $this->config = [
            'header' => [
                [
                    'id'    => 'basic',
                    'title' => __('Basic Setting', 'Puma'),
                    'icon'  => 'basic',
                ],
                [
                    'id'    => 'feature',
                    'title' => __('Feature Setting', 'Puma'),
                    'icon'  => 'slider',
                ],
                [
                    'id'    => 'singular',
                    'title' => __('Singular Setting', 'Puma'),
                    'icon'  => 'feature',
                ],
                [
                    'id'    => 'meta',
                    'title' => __('SNS Setting', 'Puma'),
                    'icon'  => 'social-contact',
                ],
                [
                    'id'    => 'custom',
                    'title' => __('Custom Setting', 'Puma'),
                    'icon'  => 'interface',
                ],
            ],
            'body' => [
                [
                    'id'      => 'basic',
                    'content' => [
                        [
                            'type'        => 'textarea',
                            'sanitize'    => 'textarea',
                            'name'        => 'description',
                            'label'       => __('Description', 'Puma'),
                            'description' => __('Site description', 'Puma'),
                        ],
                        [
                            'type'        => 'input',
                            'sanitize'    => 'url',
                            'name'        => 'banner',
                            'label'       => __('Banner', 'Puma'),
                            'description' => __('Header banner address.', 'Puma'),
                        ],
                        [
                            'type'        => 'input',
                            'sanitize'    => 'url',
                            'name'        => 'og_default_thumb',
                            'label'       => __('Og default thumb', 'Puma'),
                            'description' => __('Og meta default thumb address.', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'disable_block_css',
                            'label'       => __('Disable block css', 'Puma'),
                            'description' => __('Do not load block-style files.', 'Puma'),
                        ],
                        [
                            'type'        => 'input',
                            'sanitize'    => 'host',
                            'name'        => 'gravatar_proxy',
                            'label'       => __('Gravatar proxy', 'Puma'),
                            'description' => __('Gravatar proxy domain,like <code>cravatar.cn</code>', 'Puma'),
                        ],
                        [
                            'type'        => 'textarea',
                            'sanitize'    => 'unfiltered',
                            'name'        => 'rss_tag',
                            'label'       => __('RSS Tag', 'Puma'),
                            'description' => __('You can add tag in rss to verify follow.', 'Puma'),
                        ],
                    ],
                ],
                [
                    'id'      => 'feature',
                    'docs'    => 'https://docs.wpista.com/config/feature.html',
                    'content' => [
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'auto_update',
                            'label'       => __('Update notice', 'Puma'),
                            'description' => __('Get theme update notice.', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'upyun',
                            'label'       => __('Upyun CDN', 'Puma'),
                            'description' => __('Make sure all images are uploaded to Upyun, otherwise thumbnails may not display properly.', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'oss',
                            'label'       => __('Aliyun OSS CDN', 'Puma'),
                            'description' => __('Make sure all images are uploaded to Aliyun OSS, otherwise thumbnails may not display properly.', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'qiniu',
                            'label'       => __('Qiniu OSS CDN', 'Puma'),
                            'description' => __('Make sure all images are uploaded to Qiniu OSS, otherwise thumbnails may not display properly.', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'darkmode',
                            'label'       => __('Dark Mode', 'Puma'),
                            'description' => __('Enable dark mode', 'Puma'),
                        ],
                        [
                            'type'        => 'input',
                            'sanitize'    => 'url',
                            'name'        => 'default_thumbnail',
                            'label'       => __('Default thumbnail', 'Puma'),
                            'description' => __('Default thumbnail address', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'back2top',
                            'label'       => __('Back to top', 'Puma'),
                            'description' => __('Enable back to top', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'hide_home_cover',
                            'label'       => __('Hide home cover', 'Puma'),
                            'description' => __('Hide home cover', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'exclude_status',
                            'label'       => __('Exclude status', 'Puma'),
                            'description' => __('Exclude post type status in homepage', 'Puma'),
                        ],
                    ],
                ],
                [
                    'id'      => 'singular',
                    'content' => [
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'related',
                            'label'       => __('Related posts', 'Puma'),
                            'description' => __('Enable related posts', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'postlike',
                            'label'       => __('Post like', 'Puma'),
                            'description' => __('Enable post like', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'post_navigation',
                            'label'       => __('Post navigation', 'Puma'),
                            'description' => __('Enable post navigation', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'show_copylink',
                            'label'       => __('Copy link', 'Puma'),
                            'description' => __('Enable copy link', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'show_parent',
                            'label'       => __('Show parent comment', 'Puma'),
                            'description' => __('Enable show parent comment', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'toc',
                            'label'       => __('Table of content', 'Puma'),
                            'description' => __('Enable table of content', 'Puma'),
                        ],
                        [
                            'type'        => 'input',
                            'sanitize'    => 'heading_level',
                            'name'        => 'toc_start',
                            'label'       => __('Start heading', 'Puma'),
                            'description' => __('Start heading level (2-6), default 3 (h3)', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'show_author',
                            'label'       => __('Post Author', 'Puma'),
                            'description' => __('Show post author tip in comment', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'disable_comment_link',
                            'label'       => __('Disable comment link', 'Puma'),
                            'description' => __('Disable comment author url', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'friend_icon',
                            'label'       => __('Friend icon', 'Puma'),
                            'description' => __('Show icon when comment author url is in blogroll.', 'Puma'),
                        ],
                    ],
                ],
                [
                    'id'      => 'meta',
                    'docs'    => 'https://docs.wpista.com/config/sns.html',
                    'content' => [
                        [
                            'type'        => 'input',
                            'sanitize'    => 'url',
                            'name'        => 'telegram',
                            'label'       => __('Telegram', 'Puma'),
                            'description' => __('Telegram link', 'Puma'),
                        ],
                        [
                            'type'        => 'input',
                            'sanitize'    => 'email',
                            'name'        => 'email',
                            'label'       => __('Email', 'Puma'),
                            'description' => __('Your email address', 'Puma'),
                        ],
                        [
                            'type'        => 'input',
                            'sanitize'    => 'url',
                            'name'        => 'instagram',
                            'label'       => __('Instagram', 'Puma'),
                            'description' => __('Instagram link', 'Puma'),
                        ],
                        [
                            'type'        => 'input',
                            'sanitize'    => 'url',
                            'name'        => 'twitter',
                            'label'       => __('Twitter', 'Puma'),
                            'description' => __('Twitter link', 'Puma'),
                        ],
                        [
                            'type'        => 'switch',
                            'sanitize'    => 'switch',
                            'name'        => 'rss',
                            'label'       => __('RSS', 'Puma'),
                            'description' => __('RSS link', 'Puma'),
                        ],
                        [
                            'type'        => 'input',
                            'sanitize'    => 'url',
                            'name'        => 'github',
                            'label'       => __('Github', 'Puma'),
                            'description' => __('Github link', 'Puma'),
                        ],
                        [
                            'type'        => 'input',
                            'sanitize'    => 'url',
                            'name'        => 'discord',
                            'label'       => __('Discord', 'Puma'),
                            'description' => __('Discord link', 'Puma'),
                        ],
                        [
                            'type'        => 'input',
                            'sanitize'    => 'url',
                            'name'        => 'mastodon',
                            'label'       => __('Mastodon', 'Puma'),
                            'description' => __('Mastodon link', 'Puma'),
                        ],
                        [
                            'type'        => 'textarea',
                            'sanitize'    => 'unfiltered',
                            'name'        => 'custom_sns',
                            'label'       => __('Custom', 'Puma'),
                            'description' => __('Custom sns link,use html.', 'Puma'),
                        ],
                    ],
                ],
                [
                    'id'      => 'custom',
                    'content' => [
                        [
                            'type'        => 'textarea',
                            'sanitize'    => 'unfiltered',
                            'name'        => 'css',
                            'label'       => __('CSS', 'Puma'),
                            'description' => __('Custom CSS', 'Puma'),
                        ],
                        [
                            'type'        => 'textarea',
                            'sanitize'    => 'unfiltered',
                            'name'        => 'javascript',
                            'label'       => __('Javascript', 'Puma'),
                            'description' => __('Custom Javascript', 'Puma'),
                        ],
                    ],
                ],
            ],
        ];

        return $this->config;
    }

    /**
     * Sanitize submitted settings against the field schema whitelist.
     *
     * @param array $raw_data Raw POST array for PUMA_SETTING_KEY.
     * @return array
     */
    private function sanitize_settings($raw_data)
    {
        $config    = $this->get_config();
        $sanitized = [];
        $existing  = $this->get_setting();
        if (!is_array($existing)) {
            $existing = [];
        }

        foreach ($config['body'] as $section) {
            foreach ($section['content'] as $field) {
                $name = $field['name'];
                $rule = isset($field['sanitize']) ? $field['sanitize'] : $field['type'];
                $val  = isset($raw_data[$name]) ? wp_unslash($raw_data[$name]) : '';

                if (is_array($val)) {
                    $val = '';
                }
                $val = (string) $val;

                switch ($rule) {
                    case 'switch':
                        $sanitized[$name] = !empty($val) ? 1 : 0;
                        break;

                    case 'url':
                        $sanitized[$name] = $val !== '' ? esc_url_raw(trim($val)) : '';
                        break;

                    case 'email':
                        $sanitized[$name] = $val !== '' ? sanitize_email(trim($val)) : '';
                        break;

                    case 'host':
                        $host = trim($val);
                        $host = preg_replace('#^https?://#i', '', $host);
                        $host = rtrim($host, '/');
                        $sanitized[$name] = sanitize_text_field($host);
                        break;

                    case 'heading_level':
                        $trimmed = trim($val);
                        if ($trimmed === '') {
                            $sanitized[$name] = '';
                        } elseif (preg_match('/([2-6])/', $trimmed, $m)) {
                            $sanitized[$name] = (int) $m[1];
                        } else {
                            $sanitized[$name] = 3;
                        }
                        break;

                    case 'textarea':
                        $sanitized[$name] = sanitize_textarea_field($val);
                        break;

                    case 'unfiltered':
                        if (current_user_can('unfiltered_html')) {
                            $sanitized[$name] = $val;
                        } else {
                            $sanitized[$name] = isset($existing[$name]) ? $existing[$name] : '';
                        }
                        break;

                    default:
                        $sanitized[$name] = sanitize_text_field($val);
                        break;
                }
            }
        }

        return $sanitized;
    }

    public function setting_callback()
    {
        if (!current_user_can('manage_options')) {
            wp_send_json([
                'code'    => 403,
                'message' => __('Unauthorized.', 'Puma'),
            ], 403);
        }

        $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
        if (!wp_verify_nonce($nonce, 'puma_setting_nonce')) {
            wp_send_json([
                'code'    => 403,
                'message' => __('Invalid nonce.', 'Puma'),
            ], 403);
        }

        $raw_data = isset($_POST[PUMA_SETTING_KEY]) && is_array($_POST[PUMA_SETTING_KEY])
            ? $_POST[PUMA_SETTING_KEY]
            : [];

        $data = $this->sanitize_settings($raw_data);
        $this->update_setting($data);

        wp_send_json([
            'code'    => 200,
            'message' => __('Success', 'Puma'),
            'data'    => $this->get_setting(),
        ]);
    }

    public function setting_scripts($hook = '')
    {
        if ($hook === 'toplevel_page_puma' || (isset($_GET['page']) && $_GET['page'] === 'puma')) {
            wp_enqueue_style('puma-setting', get_template_directory_uri() . '/build/css/setting.min.css', [], PUMA_VERSION, 'all');
            wp_enqueue_script('puma-setting', get_template_directory_uri() . '/build/js/setting.min.js', ['jquery'], PUMA_VERSION, true);
            wp_localize_script(
                'puma-setting',
                'obvInit',
                [
                    'is_single'       => is_singular(),
                    'post_id'         => get_the_ID(),
                    'restfulBase'     => esc_url_raw(rest_url()),
                    'nonce'           => wp_create_nonce('wp_rest'),
                    'settingNonce'    => wp_create_nonce('puma_setting_nonce'),
                    'ajaxurl'         => admin_url('admin-ajax.php'),
                    'success_message' => __('Setting saved success!', 'Puma'),
                    'error_message'   => __('Failed to save settings.', 'Puma'),
                    'upload_title'    => __('Upload Image', 'Puma'),
                ]
            );
        }
    }

    public function setting_menu()
    {
        add_menu_page(__('Theme Setting', 'Puma'), __('Theme Setting', 'Puma'), 'manage_options', 'puma', [$this, 'setting_page'], '', 59);
    }

    public function setting_page()
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        $config = $this->get_config();
?>
        <div class="wrap">
            <h2><?php esc_html_e('Theme Setting', 'Puma'); ?>
                <a href="https://docs.wpista.com/" target="_blank" rel="noopener noreferrer" class="page-title-action"><?php esc_html_e('Documentation', 'Puma'); ?></a>
            </h2>
            <div class="pure-wrap">
                <div class="leftpanel">
                    <ul class="nav">
                        <?php foreach ($config['header'] as $val) {
                            $id    = $val['id'];
                            $title = $val['title'];
                            $icon  = $val['icon'];
                            $class = ($id === 'basic') ? 'active' : '';
                            printf(
                                '<li class="%1$s"><span id="tab-title-%2$s"><i class="dashicons-before dashicons-%3$s"></i>%4$s</span></li>',
                                esc_attr($class),
                                esc_attr($id),
                                esc_attr($icon),
                                esc_html($title)
                            );
                        } ?>
                    </ul>
                </div>
                <form id="pure-form" method="POST" action="">
                    <?php
                    foreach ($config['body'] as $val) {
                        $id    = $val['id'];
                        $class = ($id === 'basic') ? 'div-tab' : 'div-tab hidden';
                    ?>
                        <div id="tab-<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($class); ?>">
                            <?php if (isset($val['docs'])) : ?>
                                <div class="pure-docs">
                                    <a href="<?php echo esc_url($val['docs']); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Documentation', 'Puma'); ?></a>
                                </div>
                            <?php endif; ?>
                            <table class="form-table">
                                <tbody>
                                    <?php
                                    foreach ($val['content'] as $row) {
                                        switch ($row['type']) {
                                            case 'textarea':
                                                $this->setting_textarea($row);
                                                break;

                                            case 'switch':
                                                $this->setting_switch($row);
                                                break;

                                            case 'input':
                                                $this->setting_input($row);
                                                break;
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>
                    <div class="pure-save"><button type="button" id="pure-save" class="button--save"><?php esc_html_e('Save', 'Puma'); ?></button></div>
                </form>
            </div>
        </div>
    <?php
    }

    public function get_setting($key = null)
    {
        if ($this->settings === null) {
            $setting = get_option(PUMA_SETTING_KEY);
            $this->settings = is_array($setting) ? $setting : false;
        }

        if (!$this->settings) {
            return false;
        }

        if ($key) {
            return array_key_exists($key, $this->settings) ? $this->settings[$key] : false;
        }

        return $this->settings;
    }

    public function update_setting($setting)
    {
        $this->settings = is_array($setting) ? $setting : false;
        update_option(PUMA_SETTING_KEY, $setting);
    }

    public function empty_setting()
    {
        $this->settings = false;
        delete_option(PUMA_SETTING_KEY);
    }

    public function setting_input($params)
    {
        $default = $this->get_setting($params['name']);
        $value   = ($default !== false && $default !== null) ? (string) $default : '';
    ?>
        <tr>
            <th scope="row">
                <label for="pure-setting-<?php echo esc_attr($params['name']); ?>"><?php echo esc_html($params['label']); ?></label>
            </th>
            <td>
                <input type="text" id="pure-setting-<?php echo esc_attr($params['name']); ?>" name="<?php echo esc_attr(sprintf('%s[%s]', PUMA_SETTING_KEY, $params['name'])); ?>" value="<?php echo esc_attr($value); ?>" class="regular-text">
                <br /><br /><?php echo wp_kses_post($params['description']); ?>
            </td>
        </tr>
    <?php
    }

    public function setting_textarea($params)
    {
        $default = $this->get_setting($params['name']);
        $value   = ($default !== false && $default !== null) ? (string) $default : '';
    ?>
        <tr>
            <th scope="row">
                <label for="pure-setting-<?php echo esc_attr($params['name']); ?>"><?php echo esc_html($params['label']); ?></label>
            </th>
            <td>
                <textarea name="<?php echo esc_attr(sprintf('%s[%s]', PUMA_SETTING_KEY, $params['name'])); ?>" id="pure-setting-<?php echo esc_attr($params['name']); ?>" class="large-text code" rows="5" cols="50"><?php echo esc_textarea($value); ?></textarea>
                <br /><?php echo wp_kses_post($params['description']); ?>
            </td>
        </tr>
    <?php
    }

    public function setting_switch($params)
    {
        $val = $this->get_setting($params['name']) ? 1 : 0;
    ?>
        <tr>
            <th scope="row">
                <label for="pure-setting-<?php echo esc_attr($params['name']); ?>"><?php echo esc_html($params['label']); ?></label>
            </th>
            <td>
                <a class="pure-setting-switch<?php if ($val) echo ' active'; ?>" href="javascript:;" data-id="pure-setting-<?php echo esc_attr($params['name']); ?>">
                    <i></i>
                </a>
                <br />
                <input type="hidden" id="pure-setting-<?php echo esc_attr($params['name']); ?>" name="<?php echo esc_attr(sprintf('%s[%s]', PUMA_SETTING_KEY, $params['name'])); ?>" value="<?php echo esc_attr((string) $val); ?>" class="regular-text">
                <br /><?php echo wp_kses_post($params['description']); ?>
            </td>
        </tr>
<?php
    }
}

global $pumaSetting;
$pumaSetting = new pumaSetting();
