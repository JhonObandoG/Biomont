<?php
/**
 * Biomont Theme Functions
 *
 * @package Biomont_Theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Configuración del tema
 */
function biomont_theme_setup() {
    // Soporte para título del sitio
    add_theme_support('title-tag');
    
    // Soporte para imágenes destacadas
    add_theme_support('post-thumbnails');
    
    // Soporte para logo personalizado
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Soporte para menús
    register_nav_menus(array(
        'primary' => __('Menú Principal', 'biomont'),
        'footer'  => __('Menú Footer', 'biomont'),
    ));
    
    // Soporte para HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'biomont_theme_setup');

/**
 * Encolar estilos y scripts
 */
function biomont_theme_scripts() {
    // Estilos
    wp_enqueue_style('biomont-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Scripts
    wp_enqueue_script('biomont-script', get_template_directory_uri() . '/js/main.js', array('jquery'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'biomont_theme_scripts');

/**
 * Registrar áreas de widgets
 */
function biomont_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar Principal', 'biomont'),
        'id'            => 'sidebar-1',
        'description'   => __('Widgets para la barra lateral', 'biomont'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 1', 'biomont'),
        'id'            => 'footer-1',
        'description'   => __('Primera columna del footer', 'biomont'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 2', 'biomont'),
        'id'            => 'footer-2',
        'description'   => __('Segunda columna del footer', 'biomont'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 3', 'biomont'),
        'id'            => 'footer-3',
        'description'   => __('Tercera columna del footer', 'biomont'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'biomont_widgets_init');

/**
 * Personalizar excerpt length
 */
function biomont_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'biomont_excerpt_length');

/**
 * Personalizar excerpt more
 */
function biomont_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'biomont_excerpt_more');

