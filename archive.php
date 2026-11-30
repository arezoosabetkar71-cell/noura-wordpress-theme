
<?php get_header(); ?>

<main class="noura-content">
    <div class="noura-container">

        <header class="noura-archive-header">
            <h1><?php the_archive_title(); ?></h1>
            <div>
                <?php the_archive_description(); ?>
            </div>
        </header>

        <?php if (have_posts()) : ?>

            <div class="noura-archive-posts">

                <?php while (have_posts()) : the_post(); ?>

                    <article class="noura-post">

                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium'); ?>
                            </a>
                        <?php endif; ?>

                        <h2>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <?php the_excerpt(); ?>

                    </article>

                <?php endwhile; ?>

            </div>

            <?php the_posts_pagination(); ?>

        <?php else : ?>

            <p>مطلبی برای نمایش وجود ندارد.</p>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
