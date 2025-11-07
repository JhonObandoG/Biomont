<?php
/**
 * Template principal
 *
 * @package Biomont_Theme
 */

get_header();
?>

<main id="main" class="site-main">
    <?php if (have_posts()) : ?>
        <div class="posts-container section-container">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('post-item'); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('large'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="post-content">
                        <h2 class="post-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        
                        <div class="post-meta">
                            <span class="post-date"><?php echo get_the_date(); ?></span>
                            <span class="post-author">Por <?php the_author(); ?></span>
                        </div>
                        
                        <div class="post-excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <a href="<?php the_permalink(); ?>" class="btn-primary">Leer más</a>
                    </div>
                </article>
            <?php endwhile; ?>
            
            <div class="pagination">
                <?php
                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => __('&laquo; Anterior', 'biomont'),
                    'next_text' => __('Siguiente &raquo;', 'biomont'),
                ));
                ?>
            </div>
        </div>
    <?php else : ?>
        <div class="no-posts section-container">
            <h2><?php _e('No se encontraron publicaciones', 'biomont'); ?></h2>
            <p><?php _e('Lo sentimos, no hay contenido disponible.', 'biomont'); ?></p>
        </div>
    <?php endif; ?>
</main>

<?php
get_footer();

