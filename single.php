
<?php get_header(); ?>

<main class="noura-content">
    <div class="noura-container">

        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>

                <article class="noura-single">

                    <h1><?php the_title(); ?></h1>

                    <div class="noura-post-meta">
                        <?php echo get_the_date(); ?>
                    </div>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="noura-post-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>

                    <div class="noura-post-content">
                        <?php the_content(); ?>
                    </div>

                </article>

            <?php endwhile; ?>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
