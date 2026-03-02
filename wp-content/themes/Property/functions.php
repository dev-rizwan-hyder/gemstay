<?php
/**
* Theme Functions
* -------------------------
* Property Website
*/

require_once get_template_directory() . '/sentry-init.php';
require_once get_template_directory() . '/class-wp-bootstrap-navwalker.php';

/** Register Menus **/
add_action('after_setup_theme', function () {
    register_nav_menus(['top-menu' => __('Top Menu', 'property-website')]);
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
});

/** Enqueue Styles and Scripts **/
add_action('wp_enqueue_scripts', function () {
    $uri = get_template_directory_uri();
    $dir = get_template_directory();

    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css');
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Source+Sans+3:wght@400;600&family=Poppins:wght@400;600&display=swap');
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css');

    wp_enqueue_style('main-style', get_stylesheet_uri(), ['bootstrap-css'], filemtime("$dir/style.css"));

    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', ['jquery'], null, true);
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js', [], null, true);
});

/** Register Custom Post Type **/
function register_property_cpt() {
    $labels = [
        'name' => 'Properties',
        'singular_name' => 'Property',
        'add_new_item' => 'Add New Property',
        'edit_item' => 'Edit Property',
        'menu_name' => 'Properties',
    ];

    $args = [
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-admin-home',
        'supports' => ['title', 'editor', 'thumbnail'],
        'show_in_rest' => true,
    ];

    register_post_type('property', $args);
}
add_action('init', 'register_property_cpt');

// ===== AJAX SEARCH HANDLER =====
add_action('wp_ajax_search_properties', 'search_properties_ajax_handler');
add_action('wp_ajax_nopriv_search_properties', 'search_properties_ajax_handler');

function search_properties_ajax_handler() {
    $search = isset($_POST['s']) ? sanitize_text_field($_POST['s']) : '';
    $location = isset($_POST['location']) ? sanitize_text_field($_POST['location']) : '';
    $type     = isset($_POST['type']) ? sanitize_text_field($_POST['type']) : '';

    $args = [
        'post_type'     => 'property-carousel',
        'posts_per_page' => 12,
        'post_status'    => 'publish',
    ];

    if ($search) {
        $args['s'] = $search;
    }

    $meta_query = [];
    if (!empty($location)) {
        $meta_query[] = [
            'key'     => 'location',
            'value' => $location,
            'compare' => 'LIKE',
        ];
    }

    $tax_query = [];
    if (!empty($type)) {
        $tax_query[] = [
            'taxonomy' => 'property-type',
            'field'    => 'slug',
            'terms'    => $type,
        ];
    }

    if ($meta_query) $args['meta_query'] = $meta_query;
    if ($tax_query) $args['tax_query'] = $tax_query;

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        echo '<div class="row g-4">';
        while ($query->have_posts()) : $query->the_post();
            $name     = get_field('name') ?: get_the_title();
            $location = get_field('location') ?: 'N/A';
            $area     = get_field('area') ?: '-';
            $price    = get_field('price') ?: '-';
            $img     = get_field('image') ?: get_template_directory_uri() . '/assets/images/default-property.jpg';
            ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
                    <div class="property-card fade-in">
                        <div class="image-wrapper">
                            <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($name); ?>" class="property-image">
                            <div class="image-overlay"><span class="view-details">View Details</span></div>
                        </div>
                        <div class="card-body">
                            <h5 class="property-title"><?php echo esc_html($name); ?></h5>
                            <p class="property-location"><i class="fas fa-map-marker-alt"></i> <?php echo esc_html($location); ?></p>
                            <p class="property-meta">Area: <?php echo esc_html($area); ?></p>
                            <p class="property-price"><?php echo esc_html($price); ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <?php
        endwhile;
        echo '</div>';
        wp_reset_postdata();
    else :
        echo '<p class="text-center text-muted">No properties found.</p>';
    endif;

    wp_die();
}

// Add WhatsApp floating button site-wide
function add_whatsapp_floating_button() {
    ?>
    <a href="https://wa.me/923001234567?text=Hi, I am interested!" target="_blank" class="floating-whatsapp">
        <i class="fab fa-whatsapp"></i>
    </a>
    <style>
    .floating-whatsapp {
        position: fixed;
        bottom: 25px;
        right: 25px;
        width: 60px;
        height: 60px;
        background-color: #25D366;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        z-index: 9999;
        text-decoration: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .floating-whatsapp:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    }
    </style>
    <?php
}
add_action('wp_footer', 'add_whatsapp_floating_button');

add_action('wp_ajax_search_properties_ar', 'search_properties_ar');
add_action('wp_ajax_nopriv_search_properties_ar', 'search_properties_ar');

function search_properties_ar() {
    $s = isset($_POST['s']) ? sanitize_text_field($_POST['s']) : '';
    $location = isset($_POST['location_ar']) ? sanitize_text_field($_POST['location_ar']) : '';
    $type = isset($_POST['type']) ? sanitize_text_field($_POST['type']) : '';

    $args = [
        'post_type' => 'property-carousel', // Your CPT
        'post_status' => 'publish',
        'posts_per_page' => 12,
    ];

    if ($s) $args['s'] = $s;

    // Meta query for Arabic location
    $meta_query = [];
    if ($location) {
        $meta_query[] = [
            'key' => 'location_ar',
            'value' => $location,
            'compare' => 'LIKE',
        ];
    }
    if ($meta_query) $args['meta_query'] = $meta_query;

    // Taxonomy query
    $tax_query = [];
    if ($type) {
        $tax_query[] = [
            'taxonomy' => 'property-type',
            'field'    => 'slug',
            'terms'    => $type,
        ];
    }
    if ($tax_query) $args['tax_query'] = $tax_query;

    $query = new WP_Query($args);

    if ($query->have_posts()) :
        echo '<div class="row g-4">';
        while ($query->have_posts()) : $query->the_post();
            $name     = get_field('name') ?: get_the_title();
            $location = get_field('location_ar') ?: 'N/A';
            $area     = get_field('area') ?: '-';
            $price    = get_field('price') ?: '-';
            $img     = get_field('image') ?: get_template_directory_uri() . '/assets/images/default-property.jpg';
            ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
             <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
                <div class="property-card fade-in">
                 <div class="image-wrapper">
                    <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($name); ?>" class="property-image">
                    <div class="image-overlay"><span class="view-details">عرض التفاصيل</span></div>
                 </div>
                 <div class="card-body">
                    <h5 class="property-title"><?php echo esc_html($name); ?></h5>
                    <p class="property-location"><i class="fas fa-map-marker-alt"></i> <?php echo esc_html($location); ?></p>
                    <p class="property-meta">المساحة: <?php echo esc_html($area); ?></p>
                    <p class="property-price"><?php echo esc_html($price); ?></p>
                 </div>
                </div>
             </a>
            </div>
            <?php
        endwhile;
        echo '</div>';
        wp_reset_postdata();
    else :
        echo '<p class="text-center text-muted">لم يتم العثور على عقارات.</p>';
    endif;

    wp_die(); // important for AJAX
}

function theme_enqueue_about_css() {
    // Sirf About page template ke liye load karein
    if (is_page_template('about.php')) {
        wp_enqueue_style(
            'about-css', // handle
            get_template_directory_uri() . '/assets/css/about.css', // path
            array(), // dependencies
            '1.0', // version
            'all' // media
        );
    }
}
add_action('wp_enqueue_scripts', 'theme_enqueue_about_css');


// Enqueue Contact Page CSS and Font Awesome only for Contact Template
function theme_enqueue_contact_css() {
    if (is_page_template('contact.php')) {
        // Contact page custom CSS
        wp_enqueue_style(
            'contact-css', 
            get_template_directory_uri() . '/assets/css/contact.css', 
            array(), 
            '1.0', 
            'all'
        );

        // Font Awesome CDN
        wp_enqueue_style(
            'font-awesome-cdn',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css',
            array(),
            '6.5.0',
            'all'
        );
    }
}
add_action('wp_enqueue_scripts', 'theme_enqueue_contact_css');

function enqueue_map_assets() {
    if (is_page_template('map-page.php')) {
        $dir = get_template_directory_uri();

        // Leaflet CSS & JS
        wp_enqueue_style('leaflet-css', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css');
        wp_enqueue_script('leaflet-js', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', [], null, true);

        // Custom CSS & JS
        wp_enqueue_style('map-css', "$dir/assets/css/map.css", [], '1.0');
        wp_enqueue_script('map-js', "$dir/assets/js/map.js", ['leaflet-js'], '1.0', true);

        // Pass PHP data to JS
        $properties = get_posts(['post_type'=>'map-property','posts_per_page'=>-1]);
        $countries = [];
        foreach ($properties as $post) {
            $country = get_field('country', $post->ID);
            $city = get_field('city', $post->ID);
            $lat = get_field('lat', $post->ID);
            $lng = get_field('lng', $post->ID);
            $price = get_field('price', $post->ID);
            $title = get_the_title($post->ID);
            $link = get_permalink($post->ID);

            if ($country && $lat && $lng) {
                $countries[$country][] = [
                    'name' => $title,
                    'city' => $city,
                    'lat' => $lat,
                    'lng' => $lng,
                    'price' => $price,
                    'link' => $link
                ];
            }
        }

        wp_localize_script('map-js', 'allCountriesData', $countries);
    }
}
add_action('wp_enqueue_scripts', 'enqueue_map_assets');

function theme_enqueue_properties_assets() {
    if (is_page_template('template-properties.php')) {
        wp_enqueue_style('properties-css', get_template_directory_uri() . '/assets/css/properties.css', [], '1.0');
        wp_enqueue_script('properties-js', get_template_directory_uri() . '/assets/js/properties.js', ['jquery'], '1.0', true);

        // Localize ajax URL
        wp_localize_script('properties-js', 'wp_vars', [
            'ajax_url' => admin_url('admin-ajax.php')
        ]);

        // FontAwesome
        wp_enqueue_script('fontawesome', 'https://kit.fontawesome.com/a076d05399.js', [], null, true);
    }
}
add_action('wp_enqueue_scripts', 'theme_enqueue_properties_assets');


function theme_enqueue_index_assets() {
    if (!is_front_page()) return;

    $uri = get_template_directory_uri();

    // Main CSS
    wp_enqueue_style('index-css', "$uri/assets/css/index.css", [], '1.0');

    // Swiper (only once)
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css', [], null);
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js', [], null, true);

    // Leaflet (only once)
    wp_enqueue_style('leaflet-css', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css', [], null);
    wp_enqueue_script('leaflet-js', 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', [], null, true);

    // Main JS (depends on Swiper + Leaflet)
    wp_enqueue_script('index-js', "$uri/assets/js/index.js", ['swiper-js','leaflet-js'], '1.0', true);

    // Pass PHP data for Leaflet
    $properties = get_posts([
        'post_type'=>'map-property',
        'posts_per_page'=>-1,
        'post_status'=>'publish'
    ]);

    $countries = [];
    foreach ($properties as $post) {
        $country = get_field('country', $post->ID) ?: 'Unknown Country';
        $city    = get_field('city', $post->ID) ?: 'Unknown City';
        $lat     = floatval(get_field('lat', $post->ID));
        $lng     = floatval(get_field('lng', $post->ID));
        $price   = get_field('price', $post->ID);
        $link    = get_permalink($post->ID);
        if ($lat && $lng) {
            $countries[$country][$city][] = [
                'name' => get_the_title($post->ID),
                'lat'  => $lat,
                'lng'  => $lng,
                'price'=> $price,
                'link' => $link
            ];
        }
    }

    wp_localize_script('index-js', 'allCountries', $countries);
}
add_action('wp_enqueue_scripts', 'theme_enqueue_index_assets');


function enqueue_header_assets() {
  wp_enqueue_style('header-css', get_template_directory_uri() . '/assets/css/header.css', array(), '1.0', 'all');
  wp_enqueue_script('header-js', get_template_directory_uri() . '/assets/js/header.js', array('jquery'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'enqueue_header_assets');

function mytheme_enqueue_footer_assets() {
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', array(), '6.5.0');

    // Footer CSS
    wp_enqueue_style('footer-css', get_template_directory_uri() . '/assets/css/footer.css', array(), '1.0');

    // Footer JS
    wp_enqueue_script('footer-js', get_template_directory_uri() . '/assets/js/footer.js', array('jquery'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_footer_assets');

function gemstay_enqueue_global_ajax_var() {
    wp_localize_script('header-js', 'wp_vars', [
        'ajax_url' => admin_url('admin-ajax.php', 'https')
    ]);
}
add_action('wp_enqueue_scripts', 'gemstay_enqueue_global_ajax_var', 20);

add_action('init', 'handle_custom_contact_form');
function handle_custom_contact_form() {

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['contact_submit'])) {

        if (!isset($_POST['contact_form_nonce']) || 
            !wp_verify_nonce($_POST['contact_form_nonce'], 'contact_form_action')) {
            wp_die("Security check failed");
        }

        $name    = sanitize_text_field($_POST['name']);
        $email   = sanitize_email($_POST['email']);
        $phone   = sanitize_text_field($_POST['phone']);
        $message = sanitize_textarea_field($_POST['message']);

        $admin_email = "syedarubabkazmi4@gmail.com";

        $subject = "New Contact Form Message | $name";

        $body = "
            <strong>Name:</strong> $name <br>
            <strong>Email:</strong> $email <br>
            <strong>Phone:</strong> $phone <br><br>
            <strong>Message:</strong><br>$message
        ";

        $headers = [
            'Content-Type: text/html; charset=UTF-8',
            "From: Website <no-reply@" . $_SERVER['SERVER_NAME'] . ">", 
            "Reply-To: $name <$email>"
        ];

        if (wp_mail($admin_email, $subject, $body, $headers)) {
            wp_redirect(home_url('/thank-you'));
        } else {
            wp_redirect(add_query_arg('status', 'failed', home_url('/contact')));
        }

        exit;
    }
}