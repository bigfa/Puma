<?php

/**
 * Validate semantic version string (e.g. 6.0.3).
 *
 * @param mixed $version Version value.
 * @return bool
 */
function puma_is_valid_version($version)
{
    return is_string($version) && (bool) preg_match('/^\d+(?:\.\d+){1,3}$/', $version);
}

/**
 * Check whether a newer Puma release is available.
 * Only runs in admin for users who can update themes.
 *
 * @return bool
 */
function puma_is_get_new()
{
    if (!is_admin() || !current_user_can('update_themes')) {
        return false;
    }

    $cached = get_transient('puma_latest');
    if ($cached !== false) {
        $latest = (string) $cached;
    } else {
        $response = wp_remote_get('https://v.wpista.com/latest?theme=puma', array(
            'timeout'   => 5,
            'sslverify' => true,
        ));
        if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
            set_transient('puma_latest', '0', HOUR_IN_SECONDS);
            return false;
        }
        $decoded = json_decode(wp_remote_retrieve_body($response), true);
        $latest  = (is_array($decoded) && isset($decoded['version']) && is_string($decoded['version']))
            ? trim($decoded['version'])
            : '';

        if (!puma_is_valid_version($latest)) {
            set_transient('puma_latest', '0', HOUR_IN_SECONDS);
            return false;
        }

        set_transient('puma_latest', $latest, DAY_IN_SECONDS);
    }

    if (!puma_is_valid_version($latest)) {
        return false;
    }

    return version_compare((string) PUMA_VERSION, $latest, '<');
}

function puma_update_notice()
{
    global $pumaSetting;

    if (!current_user_can('update_themes') || !$pumaSetting->get_setting('auto_update') || !puma_is_get_new()) {
        return;
    }

    $latest = (string) get_transient('puma_latest');
    if (!puma_is_valid_version($latest)) {
        return;
    }

    add_thickbox();
    $update_url = wp_nonce_url(
        admin_url('admin-ajax.php?action=puma_theme_update&TB_iframe=true&width=772&height=312'),
        'puma_theme_update'
    );

    printf(
        '<div class="updated"><p>%s</p></div>',
        sprintf(
            /* translators: 1: latest version, 2: current version, 3: update URL */
            wp_kses(
                __('Theme latest version is %1$s, current version is %2$s. Please back up your files before upgrading, as existing theme files will be replaced. <a class="thickbox" href="%3$s">Confirm Upgrade</a>', 'Puma'),
                array('a' => array('class' => array(), 'href' => array()))
            ),
            esc_html($latest),
            esc_html((string) PUMA_VERSION),
            esc_url($update_url)
        )
    );
}
add_action('admin_notices', 'puma_update_notice');

add_action('wp_ajax_puma_theme_update', 'puma_theme_update_callback');
function puma_theme_update_callback()
{
    if (!current_user_can('update_themes')) {
        wp_die(esc_html__('Sorry, you are not allowed to update themes for this site.', 'Puma'), 403);
    }

    check_admin_referer('puma_theme_update');

    $version = (string) get_transient('puma_latest');
    if (!puma_is_valid_version($version)) {
        wp_die(esc_html__('Invalid theme version information.', 'Puma'), 400);
    }

    include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

    $slug          = get_template();
    $download_link = 'https://github.com/bigfa/Puma/archive/refs/tags/v' . rawurlencode($version) . '.zip';

    delete_site_transient('update_themes');

    $themes  = wp_get_themes();
    $current = (object) array(
        'last_checked' => time(),
        'checked'      => array(),
        'response'     => array(),
        'translations' => array(),
    );

    foreach ($themes as $stylesheet => $theme_obj) {
        $current->checked[$stylesheet] = $theme_obj->get('Version');
    }

    $current->response[$slug] = array(
        'theme'       => $slug,
        'new_version' => $version,
        'url'         => 'https://github.com/bigfa/Puma',
        'package'     => $download_link,
    );

    set_site_transient('update_themes', $current);

    $title = __('Update Theme');
    $nonce = 'upgrade-theme_' . $slug;
    $url   = 'update.php?action=upgrade-theme&theme=' . urlencode($slug);
    $theme = $slug;

    $upgrader = new Theme_Upgrader(new Theme_Upgrader_Skin(compact('title', 'nonce', 'url', 'theme')));
    $upgrader->upgrade($slug);

    exit;
}
