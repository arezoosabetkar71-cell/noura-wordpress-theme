
<?php get_header(); ?>

<main class="noura-content">
    <div class="noura-container">

        <h1>
            نتایج جست‌وجو برای:
            <?php echo esc_html(get_search_query()); ?>
        </h1>

        <?php if (have_posts()) : ?>

            <?php while (have_posts()) : the_post(); ?>

                <article class="noura-post">

                    <h2>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>

                    <?php the_excerpt(); ?>

                    <a href="<?php the_permalink(); ?>">
                        ادامه مطلب
                    </a>

                </article>

            <?php endwhile; ?>

            <?php the_posts_pagination(); ?>

        <?php else : ?>

            <p>مطلبی با این عنوان پیدا نشد.</p>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
