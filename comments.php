
<?php
if (post_password_required()) {
    return;
}
?>

<div class="noura-comments" id="comments">

    <?php if (have_comments()) : ?>

        <h2>
            دیدگاه‌ها
            (<?php echo get_comments_number(); ?>)
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style' => 'ol',
                'avatar_size' => 50,
                'short_ping' => true,
            ));
            ?>
        </ol>

        <?php the_comments_navigation(); ?>

    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number()) : ?>
        <p>ارسال دیدگاه برای این نوشته بسته شده است.</p>
    <?php endif; ?>

    <?php
    comment_form(array(
        'title_reply' => 'نظر خود را بنویسید',
        'label_submit' => 'ارسال دیدگاه',
    ));
    ?>

</div>
