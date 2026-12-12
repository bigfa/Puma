<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <?php if (!has_site_icon()) : ?>
        <link rel="shortcut icon" href="<?php echo esc_url(get_template_directory_uri() . '/build/images/favicon.png'); ?>" type="image/vnd.microsoft.icon">
    <?php endif; ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <?php
    global $pumaSetting;
    if ($pumaSetting->get_setting('darkmode')) : ?>
        <script>
            (function () {
                window.DEFAULT_THEME = "auto";
                try {
                    if (localStorage.getItem("theme") === null) {
                        localStorage.setItem("theme", window.DEFAULT_THEME);
                    }
                    var theme = localStorage.getItem("theme");
                    if (theme === "dark") {
                        document.body.classList.add("dark");
                    } else if (theme === "auto") {
                        document.body.classList.add("auto");
                    }
                } catch (e) {
                    document.body.classList.add("auto");
                }
            })();
        </script>
    <?php endif; ?>
    <div class="surface-content">
        <header class="pHeader">
            <div class="header-inner">
                <?php
                $site_title_tag = (is_front_page() || is_home()) ? 'h1' : 'p';
                $header_logo    = get_option('header_logo_image');
                ?>
                <<?php echo $site_title_tag; ?> class="site-title">
                    <a href="<?php echo esc_url(home_url('/')); ?>" title="<?php echo esc_attr(get_bloginfo('name')); ?>">
                        <?php if (empty($header_logo)) : ?>
                            <?php bloginfo('name'); ?>
                        <?php else : ?>
                            <img src="<?php echo esc_url($header_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                        <?php endif; ?>
                    </a>
                </<?php echo $site_title_tag; ?>>
                <?php
                $description = get_bloginfo('description', 'display');
                if ($description) : ?>
                    <p class="site-description"><?php echo esc_html($description); ?></p>
                <?php endif; ?>
                <?php echo get_search_form(); ?>
                <div class="pHeader--icons">
                    <?php get_template_part('template-parts/sns'); ?>
                </div>
            </div>
        </header>
        <nav class="pNav" aria-label="<?php esc_attr_e('Primary Menu', 'Puma'); ?>">
            <?php wp_nav_menu(array(
                'theme_location' => 'puma',
                'menu_class'     => 'pNav--list',
                'container'      => false,
                'fallback_cb'    => 'puma_link_to_menu_editor',
            )); ?>
        </nav>
