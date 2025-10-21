<?php
/**
* Theme Functions
* -------------------------
* Property Website
*/

require_once get_template_directory() . '/sentry-init.php';
require_once get_template_directory() . '/class-wp-bootstrap-navwalker.php';

/**
* Register Menus
*/
add_action('after_setup_theme', function () {
    register_nav_menus([
        'top-menu' => __('Top Menu', 'property-website'),
    ]);

    // Enable featured images
    add_theme_support('post-thumbnails');
    // Enable <title> tag
    add_theme_support('title-tag');
});

/**
* Enqueue Styles and Scripts
*/
add_action('wp_enqueue_scripts', function () {
    $uri = get_template_directory_uri();
    $dir = get_template_directory();

    /* =========================
     ✅ STYLES
    ========================== */

    // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap-css',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css'
    );

    // Font Awesome
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css'
    );

    // Google Fonts
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Source+Sans+3:wght@400;600&family=Poppins:wght@400;600&display=swap'
    );

    // Swiper CSS ✅
    wp_enqueue_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css'
    );

    // Header CSS
    $header_css_path = "$dir/assets/css/header.css";
    if (file_exists($header_css_path)) {
        wp_enqueue_style(
            'property-header-style',
            "$uri/assets/css/header.css",
            ['bootstrap-css'],
            filemtime($header_css_path),
            'all'
        );
    }

    // About CSS (if exists)
    $about_css_path = "$dir/assets/css/about.css";
    if (file_exists($about_css_path)) {
        wp_enqueue_style(
            'property-website-about-style',
            "$uri/assets/css/about.css",
            ['bootstrap-css'],
            filemtime($about_css_path)
        );
    }

    // Main Style (style.css)
    wp_enqueue_style(
        'nrc-main-style',
        get_stylesheet_uri(),
        ['bootstrap-css'],
        filemtime("$dir/style.css"),
        'all'
    );

    /* =========================
     ✅ SCRIPTS
    ========================== */

    // Bootstrap JS (with Popper)
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        ['jquery'],
        null,
        true
    );

    // Swiper JS ✅
    wp_enqueue_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js',
        [],
        null,
        true
    );

    // Custom JS (if exists)
    $main_js_path = "$dir/assets/js/main.js";
    if (file_exists($main_js_path)) {
        wp_enqueue_script(
            'nrc-main-js',
            "$uri/assets/js/main.js",
            ['jquery'],
            filemtime($main_js_path),
            true
        );
    }

    // Swiper Init JS (optional custom initialization file)
    $swiper_init_path = "$dir/assets/js/swiper-init.js";
    if (file_exists($swiper_init_path)) {
        wp_enqueue_script(
            'nrc-swiper-init',
            "$uri/assets/js/swiper-init.js",
            ['swiper-js'],
            filemtime($swiper_init_path),
            true
    
    );


}
});

function register_property_cpt() {
$labels = array(
    'name' => 'Properties',
    'singular_name' => 'Property',
    'add_new' => 'Add New Property',
    'add_new_item' => 'Add New Property',
    'edit_item' => 'Edit Property',
    'new_item' => 'New Property',
    'view_item' => 'View Property',
    'search_items' => 'Search Properties',
    'not_found' => 'No Properties found',
    'not_found_in_trash' => 'No Properties found in Trash',
    'menu_name' => 'Properties',
);

$args = array(
    'labels' => $labels,
    'public' => true,
    'has_archive' => true,
    'menu_icon' => 'dashicons-admin-home',
    'supports' => array('title', 'editor', 'thumbnail'),
    'show_in_rest' => true,
);

register_post_type('property', $args);
}
add_action('init', 'register_property_cpt');