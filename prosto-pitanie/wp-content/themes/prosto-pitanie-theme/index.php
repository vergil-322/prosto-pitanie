
<?php
/**
 * Основной шаблон сайта «Просто о питании».
 */

get_header();
?>

<main class="site-main">

    <div class="content-container">

        <?php if (have_posts()) : ?>

            <?php if (is_home()) : ?>
                <h1 class="page-title">Блог</h1>
            <?php elseif (is_archive()) : ?>
                <h1 class="page-title">
                    <?php the_archive_title(); ?>
                </h1>
            <?php endif; ?>

            <?php while (have_posts()) : the_post(); ?>

                <article id="post-<?php the_ID(); ?>"
                    <?php post_class('content-card'); ?>>

                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-image">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('large'); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if (is_singular()) : ?>
                        <h1 class="post-title">
                            <?php the_title(); ?>
                        </h1>

                        <div class="post-content">
                            <?php the_content(); ?>
                        </div>
                    <?php else : ?>
                        <h2 class="post-title">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <div class="post-excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                    <?php endif; ?>

                </article>

            <?php endwhile; ?>

            <?php if (is_home() || is_archive()) : ?>
                <?php the_posts_pagination(); ?>
            <?php endif; ?>

        <?php else : ?>

            <p>Публикаций пока нет.</p>

        <?php endif; ?>

    </div>

</main>

<?php get_footer(); ?>
