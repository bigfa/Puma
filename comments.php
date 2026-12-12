<?php
if (post_password_required()) {
    return;
}
?>
<div id="comments" class="pComment--area">
    <?php
    // Build a localized comments title with proper plural handling.
    $puma_comments_title = get_comments_number_text(
        __('0 comments', 'Puma'),
        __('1 comment', 'Puma'),
        __('% comments', 'Puma')
    );
    ?>
    <h3 class="pComment--heroTitle"><?php echo esc_html($puma_comments_title); ?></h3>
    <ol class="pComment--list">
        <?php if (have_comments()) : ?>
            <?php
            wp_list_comments(array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 48,
                'callback'    => 'puma_comment',
            ));
            ?>
        <?php else : ?>
            <li class="pComment--empty"><?php esc_html_e('No comments yet.', 'Puma'); ?></li>
        <?php endif; ?>
    </ol>
    <nav class="comment-navigation" aria-label="<?php esc_attr_e('Comments navigation', 'Puma'); ?>">
        <?php paginate_comments_links(array('prev_next' => false)); ?>
    </nav>
    <?php if (comments_open()) : ?>
        <?php comment_form(array('comment_notes_after' => '')); ?>
    <?php endif; ?>
</div>
