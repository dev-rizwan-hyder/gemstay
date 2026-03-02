<?php
/**
* Template Name: Index Page
*/
get_header(); 
?>

<!-- ========================= HERO SECTION ========================= -->
<section class="hero-section">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>

  <div class="hero-container">
    <div class="hero-text">
      <div class="hero-text-card">
        <h1 class="animate-slide">Find Your <span>Dream Home</span></h1>
        <p class="animate-fade">
          Discover luxurious properties tailored to your lifestyle and budget. Your perfect home is just a click away.
        </p>
        <a href="#" class="hero-btn scroll-down-btn">Explore Now</a>
      </div>
    </div>
  </div>
</section>

<!-- ========================= ABOUT SECTION ========================= -->
<section class="about-section">
<div class="container about-container">
    <div class="about-left">
     <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-image.jpg" alt="About Us">
    </div>
    <div class="about-right">
     <h2>We Help You To Find Your Dream Home</h2>
     <p>
        We specialize in connecting you with properties that fit your lifestyle.
        From modern apartments to luxurious villas, our expert team ensures
        that every listing meets the highest standards of quality and comfort.
     </p>
     <p>
        Our mission is to make your property search seamless, transparent,
        and enjoyable. Trust us to guide you every step of the way.
     </p>
    <a href="<?php echo get_permalink(65); ?>" class="about-btn">Learn More</a>
    </div>
</div>
</section>

<!-- ========================= POPULAR RESIDENCES (SWIPER) ========================= -->
<section id="popular-residences" style="background-color:#fff;">
  <div class="container py-5">
      <div class="text-center mb-5">
        <h2 class="fw-bold" style="font-size:40px;">Our Popular Residences</h2>
        <p class="text-muted">Explore our most sought-after properties.</p>
      </div>

      <div class="swiper propertySwiper">
        <div class="swiper-wrapper">
          <?php
          $properties = new WP_Query([
            'post_type' => 'property-carousel',
            'posts_per_page' => 12,
            'post_status' => 'publish',
          ]);
          if ($properties->have_posts()):
            while ($properties->have_posts()): $properties->the_post();
              $image_url = get_field('image') ?: get_template_directory_uri() . '/assets/images/default-property.jpg';
              $name = get_field('name') ?: get_the_title();
              $area = get_field('area') ?: '-';
              $price = get_field('price') ?: '-';
          ?>
          <div class="swiper-slide">
            <a href="<?php echo get_permalink(); ?>" class="property-link" style="text-decoration:none;">
              <div class="property-card">
                  <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($location); ?>" class="property-img" />
                  <div class="property-overlay">
                    <h5><?php echo esc_html($name); ?></h5>
                    <p><?php echo esc_html($area); ?> Sq Yards</p>
                    <span><?php echo esc_html($price); ?></span>
                  </div>
              </div>
            </a>
          </div>
          <?php endwhile; wp_reset_postdata(); else: ?>
            <p class="text-center">No properties found.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="text-center mt-4">
        <a href="<?php echo get_permalink(67); ?>" class="view-more-btn scroll-fade">See More</a>
      </div>
  </div>
</section>

<!-- ===== FIXED IMAGE SECTION ===== -->
<section class="fixed-image-section"></section>

<!-- ========================= MAP LOCATOR SECTION ========================= -->
<section class="property-locator-section">
  <div class="property-locator-container">
    <div class="locator-header">
      <h1>Search on the Map</h1>
      <p>Explore real estate listings on the map — instantly discover your next property.</p>
    </div>

    <?php
    // =======================
    // Fetch All Properties
    // =======================
    $properties = get_posts([
      'post_type'      => 'map-property',
      'posts_per_page' => -1,
      'post_status'    => 'publish'
    ]);

    if ($properties):
      $countries = [];

      foreach ($properties as $post):
        $country = trim(get_field('country', $post->ID));
        $city    = trim(get_field('city', $post->ID));
        $lat     = get_field('lat', $post->ID);
        $lng     = get_field('lng', $post->ID);
        $price   = get_field('price', $post->ID);
        $title   = get_the_title($post->ID);
        $link    = get_permalink($post->ID);

        $lat = is_numeric($lat) ? floatval($lat) : 0;
        $lng = is_numeric($lng) ? floatval($lng) : 0;
        if ($lat === 0 || $lng === 0) continue;

        $country = $country ?: 'Unknown Country';
        $city    = $city ?: 'Unknown City';

        $countries[$country][$city][] = [
          'name'  => $title,
          'lat'   => $lat,
          'lng'   => $lng,
          'price' => $price,
          'link'  => $link
        ];
      endforeach;
    ?>

    <?php if (!empty($countries)): ?>
      <!-- ======================= COUNTRY TABS ======================= -->
      <div class="country-tabs text-center">
        <?php $i = 0; foreach ($countries as $country => $cities): ?>
          <button class="country-tab <?php echo $i == 0 ? 'active' : ''; ?>"
                  data-country="<?php echo esc_attr($country); ?>">
            <?php echo esc_html($country); ?>
          </button>
        <?php $i++; endforeach; ?>
      </div>
    <?php else: ?>
      <p style="text-align:center;">No countries found.</p>
    <?php endif; ?>

    <!-- ======================= MAP CONTAINER ======================= -->
    <div class="locator-layout">
      <div id="map"></div>
    </div>

    <!-- ======================= FULL MAP BUTTON ======================= -->
    <div class="full-map-button-wrapper">
      <a href="<?php echo get_permalink(171); ?>" class="full-map-button-link">See Full Map →</a>
    </div>

    <?php else: ?>
      <p style="text-align:center;">No properties found.</p>
    <?php endif; ?>
  </div>
</section>

<!-- ========================= LEAFLET MAP SCRIPTS ========================= -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
  const allCountries = <?php echo json_encode($countries ?? []); ?>;
</script>

<!-- Custom Map Script -->
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/map-locator.js"></script>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/map-locator.css">


<!-- ===== Floating WhatsApp Button ===== -->
<a href="https://wa.me/923001234567?text=Hello!%20I%20am%20interested%20in%20your%20services." 
   target="_blank" 
   class="floating-whatsapp">
   <i class="fab fa-whatsapp"></i>
</a>

<?php get_footer(); ?>
