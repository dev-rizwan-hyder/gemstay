<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Theme setup
 */
function mizan_real_estate_setup() {
    load_theme_textdomain( 'mizan-real-estate', get_template_directory() . '/languages' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_image_size( 'homepage-banner', 1920, 800, true );
    add_image_size( 'property-thumb', 600, 400, true );
    add_image_size( 'agent-photo', 300, 300, true );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'mizan-real-estate' ),
        'footer'  => __( 'Footer Menu', 'mizan-real-estate' ),
    ) );

    add_theme_support( 'custom-logo', array( 'height' => 60, 'width' => 200, 'flex-width' => true ) );
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption' ) );
}
add_action( 'after_setup_theme', 'mizan_real_estate_setup' );

/**
 * Enqueue scripts and styles
 */
function mizan_real_estate_scripts() {
    // Google Fonts (change families as needed)
    wp_enqueue_style( 'mizan-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Roboto:wght@400;500;700&display=swap', array(), null );

    // Bootstrap & theme CSS
    wp_enqueue_style( 'bootstrap-css', get_template_directory_uri() . '/assets/css/bootstrap.css' );
    wp_enqueue_style( 'mizan-style', get_stylesheet_uri(), array('bootstrap-css'), filemtime( get_template_directory() . '/style.css' ) );

    // JS
    wp_enqueue_script( 'bootstrap-js', get_template_directory_uri() . '/assets/js/bootstrap.js', array('jquery'), '5.0.0', true );
    wp_enqueue_script( 'mizan-custom', get_template_directory_uri() . '/assets/js/custom.js', array('jquery','bootstrap-js'), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'mizan_real_estate_scripts' );

/**
 * Register widget areas
 */
function mizan_real_estate_widgets_init() {
    register_sidebar( array(
        'name' => __( 'Primary Sidebar', 'mizan-real-estate' ),
        'id' => 'sidebar-1',
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget' => '</aside>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ) );
}
add_action( 'widgets_init', 'mizan_real_estate_widgets_init' );

/* Optional: include extra files */
if ( file_exists( get_template_directory() . '/inc/customizer.php' ) ) {
    require get_template_directory() . '/inc/customizer.php';
}
