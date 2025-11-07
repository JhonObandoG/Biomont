<?php
/**
 * Template para entradas individuales
 *
 * @package Biomont_Theme
 */

get_header();
?>

<main id="main" class="site-main">
    <div class="single-container section-container">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
                <header class="entry-header">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                    
                    <div class="entry-meta">
                        <span class="posted-on">
                            <time datetime="<?php echo get_the_date('c'); ?>">
                                <?php echo get_the_date(); ?>
                            </time>
                        </span>
                        <span class="byline">
                            Por <?php the_author(); ?>
                        </span>
                    </div>
                </header>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <footer class="entry-footer">
                    <?php
                    $categories = get_the_category();
                    if ($categories) :
                    ?>
                        <div class="post-categories">
                            <span>Categorías: </span>
                            <?php the_category(', '); ?>
                        </div>
                    <?php endif; ?>

                    <?php
                    $tags = get_the_tags();
                    if ($tags) :
                    ?>
                        <div class="post-tags">
                            <?php the_tags('Etiquetas: ', ', '); ?>
                        </div>
                    <?php endif; ?>
                </footer>
            </article>

            <?php
            // Navegación de posts
            the_post_navigation(array(
                'prev_text' => '<span class="nav-subtitle">' . __('Anterior:', 'biomont') . '</span> <span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-subtitle">' . __('Siguiente:', 'biomont') . '</span> <span class="nav-title">%title</span>',
            ));
            ?>

            <?php
            // Comentarios
            if (comments_open() || get_comments_number()) :
                comments_template();
            endif;
            ?>

        <?php endwhile; ?>
    </div>
</main>

<?php
get_footer();

