<?php
/**
* Template Name: Properties Page
* Description: Custom Properties page template for Property Website
*/
get_header(); ?>

<!-- ================= HERO SECTION ================= -->
<section class="property-hero text-center text-white">
<div class="hero-bg">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/property-bg.jpg" alt="Properties" class="hero-image">
    <div class="overlay"></div>
</div>

<div class="hero-content container">
    <h1 class="mb-4 fw-bold">Find Your Perfect Property</h1>

    <form action="" method="get" id="propertySearchForm" class="property-search-form row justify-content-center">
     <div class="col-md-3 col-sm-6 mb-2">
        <input type="text" name="s" class="form-control" placeholder="Search by property name..." value="<?php echo esc_attr(get_query_var('s')); ?>">
     </div>

     <!-- Dropdown for ACF Locations -->
     <div class="col-md-3 col-sm-6 mb-2">
        <select name="location" class="form-select">
         <option value="">All Locations</option>
         <?php
         global $wpdb;
         $results = $wpdb->get_col("SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = 'location' AND meta_value != ''");
         if ($results) {
            foreach ($results as $loc) {
             $selected = (isset($_GET['location']) && $_GET['location'] == $loc) ? 'selected' : '';
             echo '<option value="' . esc_attr($loc) . '" ' . $selected . '>' . esc_html($loc) . '</option>';
            }
         }
         ?>
        </select>
     </div>

     <div class="col-md-3 col-sm-6 mb-2">
        <select name="type" class="form-select">
         <option value="">Property Type</option>
         <?php
         $types = get_terms('property-type');
         if ($types && !is_wp_error($types)) {
            foreach ($types as $type) {
             $selected = (isset($_GET['type']) && $_GET['type'] == $type->slug) ? 'selected' : '';
             echo '<option value="' . esc_attr($type->slug) . '" ' . $selected . '>' . esc_html($type->name) . '</option>';
            }
         }
         ?>
        </select>
     </div>
<div class="col-md-2 col-sm-6 mb-2">
    <button type="submit">
        <i class="fas fa-search"></i>
    </button>
</div>
    </form>
</div>
</section>

<!-- ================= PROPERTY LISTING SECTION ================= -->
<section class="property-listing-section">
<div class="container">
    <h2 class="text-center mb-5 fw-bold section-heading">Explore Our Properties</h2>
    <div id="propertyResults">
     <?php
     $args = [
        'post_type'     => 'property-carousel',
        'posts_per_page' => 12,
        'post_status'    => 'publish',
     ];

     if (!empty($_GET['s'])) {
        $args['s'] = sanitize_text_field($_GET['s']);
     }

     $meta_query = [];
     if (!empty($_GET['location'])) {
        $meta_query[] = [
         'key'     => 'location',
         'value' => sanitize_text_field($_GET['location']),
         'compare' => 'LIKE',
        ];
     }

     $tax_query = [];
     if (!empty($_GET['type'])) {
        $tax_query[] = [
         'taxonomy' => 'property-type',
         'field'    => 'slug',
         'terms'    => sanitize_text_field($_GET['type']),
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
     ?>
    </div>
</div>
</section>

<!-- ===== STYLES ===== -->
<style>
.property-hero { position: relative; height: 50vh; display: flex; align-items: center; justify-content: center; overflow: hidden; }
.property-hero .hero-bg { position: absolute; inset: 0; }
.property-hero .hero-image { width: 100%; height: 90%; object-fit: cover; }
.property-hero .overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.55); height: 90%; }
.property-hero .hero-content { position: relative; z-index: 2; color: #fff; }
.property-search-form .form-control, .property-search-form .form-select { border-radius: 10px; border: none; box-shadow: 0 2px 6px rgba(0,0,0,0.1);  color: #666; }
.property-search-form button {
    background:transparent;
    border: none;
    border-radius: 10px;
    padding: 0.5rem 0.75rem;
    color: #fff;
    font-size: 1.5rem;
    cursor: pointer;
    margin-top:-6px;
    margin-left:-70%;
    transition: background 0.3s ease, color 0.3s ease;
}
.property-search-form button:hover {
    background: transparent;
    color: #B88F44;
}
.property-search-form .form-control::placeholder { color: #aaa; }
.property-listing-section { background: linear-gradient:#fff; padding: 100px 0; }
.section-heading { color: #1F1709; font-size: 2.4rem; position: relative; }
.section-heading::after { content: ""; display: block; width: 80px; height: 4px; background: #B88F44; margin: 12px auto 0; border-radius: 10px; }
.property-card { background: #F5F1E6; border-radius: 16px; box-shadow: 0 6px 20px rgba(0,0,0,0.08); overflow: hidden; transition: transform 0.35s ease, box-shadow 0.35s ease; height: 100%; }
.property-card:hover { transform: translateY(-6px); box-shadow: 0 12px 25px rgba(0,0,0,0.15); }
.image-wrapper { position: relative; overflow: hidden; }
.property-image { width: 100%; height: 240px; object-fit: cover; transition: transform 0.5s ease; }
.property-card:hover .property-image { transform: scale(1.05); }
.image-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.45); opacity: 0; display: flex; align-items: center; justify-content: center; transition: opacity 0.3s ease; }
.property-card:hover .image-overlay { opacity: 1; }
.image-overlay .view-details { color: #fff; font-weight: 600; background: #B88F44; padding: 10px 18px; border-radius: 30px; font-size: 0.9rem; }
.card-body { padding: 20px 16px 24px; text-align: left; }
.property-title { font-size: 1.15rem; text-align:center; font-weight: 600; color: #1F1709; }
.property-location { color: #B88F44; font-size: 0.9rem; font-weight: 500; text-align:center; }
.property-meta { color: #666; font-size: 0.9rem;text-align:center; margin-top: 5px; }
.property-price { color: #1F1709; font-weight: 700;text-align:center; font-size: 1rem; margin-top: 8px; }
.fade-in { animation: fadeIn 0.6s ease-in-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

/* ====== MOBILE HORIZONTAL SCROLL ====== */
@media (max-width: 767px) {
  .property-listing-section .row {
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    gap: 7rem;
    padding-bottom: 10px;
    scroll-behavior: smooth;

  }

  .property-listing-section .row::-webkit-scrollbar {
    height: 6px;
  }

  .property-listing-section .row::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 10px;
  }

  .property-listing-section .col-12 {
    flex: 0 0 80%;
    scroll-snap-align: start;
  }

  .property-card {
    min-width: 126%;
  }
}

/* ✅ Responsive adjustments */
@media (max-width: 991px) {
  .property-search-form .col-md-3,
  .property-search-form .col-md-2 {
    flex: 0 0 45%;
    max-width: 45%;
  }
}

@media (max-width: 767px) {
  .property-search-form {
    flex-direction: column;
    align-items: center;
    gap: 0.8rem;
  }

  .property-search-form .col-md-3,
  .property-search-form .col-md-2,
  .property-search-form .col-sm-6 {
    flex: 0 0 100%;
    max-width: 100%;
  }

  .property-search-form input,
  .property-search-form select {
    width: 100%;
    font-size: 1rem;
  }

  .property-search-form button {
    width: 100%;
    padding: 0.8rem;
    font-size: 1.1rem;
  }
}
@media (max-width: 767px) {
  .property-search-form select {
    width: 80%;        /* ✅ smaller width */
    max-width: 220px;  /* ✅ limit max size */
    margin: 0 auto;    /* ✅ center align dropdown */
    display: block;
    font-size: 0.85rem;
    height: 42px;
  }

  .property-search-form input {
    width: 80%;
    max-width: 220px;
    margin: 0 auto;
    display: block;
  }

  .property-search-form button {
    width: 80%;
    max-width: 220px;
    margin: 0 auto;
    display: block;
  }
}

@media (max-width: 767px) {
  .property-search-form button i {
    display: none; /* ✅ hides only the icon */
  }

 
}

</style>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
const form = document.getElementById("propertySearchForm");
const results = document.getElementById("propertyResults");

form.addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(form);
    formData.append("action", "search_properties");

    results.innerHTML = "<p class='text-center'>Searching...</p>";

    fetch("<?php echo admin_url('admin-ajax.php'); ?>", {
     method: "POST",
     body: formData
    })
     .then(res => res.text())
     .then(html => results.innerHTML = html)
     .catch(() => results.innerHTML = "<p class='text-center text-danger'>Error loading results.</p>");
});
});
</script>

<?php get_footer(); ?>
