
<?php get_header(); ?>

<main class="noura-main">
    <section class="noura-hero">
        <div class="noura-container">
            <span class="noura-subtitle">WELCOME TO NOURA</span>
            <h1>زیبایی در سادگی است</h1>
            <p>تجربه‌ای متفاوت از طراحی، کیفیت و زیبایی</p>
            <a href="#content" class="noura-button">مشاهده بیشتر</a>
        </div>
    </section>

    <section class="noura-content" id="content">
        <div class="noura-container">
            <h2>به دنیای نورا خوش آمدید</h2>

            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article class="noura-post">
                        <h3>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        <?php the_excerpt(); ?>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <p>مطالب جدید به‌زودی منتشر خواهند شد.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
