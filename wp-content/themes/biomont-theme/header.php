<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <!-- Barra Superior Roja -->
    <div class="top-bar">
        <div class="top-bar-container">
            <nav class="secondary-navigation">
                <ul class="secondary-menu">
                    <li><a href="<?php echo esc_url(home_url('/visitas-veterinarias')); ?>">Visitas veterinarias</a></li>
                    <li><a href="<?php echo esc_url(home_url('/logros')); ?>">Logros</a></li>
                    <li><a href="<?php echo esc_url(home_url('/sol-playa-proteggo')); ?>">Sol, Playa y Proteggo</a></li>
                    <li><a href="<?php echo esc_url(home_url('/centro-canje')); ?>">Centro de Canje</a></li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Barra Principal Blanca -->
    <div class="main-header">
        <div class="header-container">
            <div class="site-logo">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-link">
                        <img src="https://biomont.com.pe/wp-content/uploads/2024/11/logo-biomont.webp" alt="<?php bloginfo('name'); ?>" class="biomont-logo">
                    </a>
                <?php endif; ?>
            </div>
            
            <nav class="main-navigation">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class'     => 'nav-menu',
                    'container'      => false,
                    'fallback_cb'    => 'biomont_default_menu',
                ));
                ?>
            </nav>

            <div class="header-actions">
                <!-- Selector de Idioma -->
                <button class="language-selector" aria-label="Seleccionar idioma">
                    <span class="flag-icon">🇵🇪</span>
                    <span class="language-text">ES</span>
                    <span class="dropdown-arrow">▼</span>
                </button>

                <!-- Botón de Búsqueda -->
                <button class="search-toggle" aria-label="Buscar">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </button>

                <!-- Menú Hamburguesa para Móvil -->
                <button class="mobile-menu-toggle" aria-label="Menú">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Barra de Búsqueda (oculta por defecto) -->
    <div class="search-bar" style="display: none;">
        <div class="search-container">
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <input type="search" name="s" placeholder="Buscar..." value="<?php echo get_search_query(); ?>">
                <button type="submit">Buscar</button>
                <button type="button" class="search-close">✕</button>
            </form>
        </div>
    </div>
</header>

<?php
// Función de respaldo para el menú
function biomont_default_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Inicio</a></li>';
    echo '<li><a href="' . esc_url(home_url('/productos')) . '">Productos</a></li>';
    echo '<li><a href="' . esc_url(home_url('/nosotros')) . '">Nosotros</a></li>';
    echo '<li><a href="' . esc_url(home_url('/novedades')) . '">Novedades</a></li>';
    echo '<li><a href="' . esc_url(home_url('/donde-comprar')) . '">¿Dónde comprar?</a></li>';
    echo '</ul>';
}
?>

