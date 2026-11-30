
<?php get_header(); ?>

<main class="noura-content">
    <div class="noura-container">

        <?php while (have_posts()) : the_post(); ?>

            <article class="noura-page">

                <h1><?php the_title(); ?></h1>

                <div class="noura-page-content">
                    <?php the_content(); ?>
                </div>

            </article>

        <?php endwhile; ?>

    </div>
</main>

<?php get_footer(); ?>
