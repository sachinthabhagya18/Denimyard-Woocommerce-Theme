<?php
if (!defined('ABSPATH') || post_password_required()) {
    return;
}
?>
<div id="comments" class="comments-area mt-4">
    <?php if (have_comments()) : ?>
        <ol class="comment-list list-unstyled"><?php wp_list_comments(); ?></ol>
    <?php endif; ?>
    <?php comment_form(); ?>
</div>
