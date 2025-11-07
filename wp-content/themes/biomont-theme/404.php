<?php
/**
 * Template para página 404
 *
 * @package Biomont_Theme
 */

get_header();
?>

<main id="main" class="site-main">
    <div class="error-404 section-container">
        <div class="error-content" style="text-align: center; padding: 4rem 2rem;">
            <h1 style="font-size: 6rem; color: var(--primary-color); margin-bottom: 1rem;">404</h1>
            <h2 style="font-size: 2rem; margin-bottom: 1rem;">Página no encontrada</h2>
            <p style="margin-bottom: 2rem; color: var(--text-light);">
                Lo sentimos, la página que buscas no existe o ha sido movida.
            </p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-primary">
                Volver al inicio
            </a>
        </div>
    </div>
</main>

<?php
get_footer();

