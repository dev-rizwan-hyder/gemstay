<?php get_header(); ?>
<section class="hero-section">
  <div class="hero-overlay"></div>

  <!-- Center Card -->
  <div class="hero-content">
    <div class="hero-card">
      <h1>Find Your Dream Home</h1>
      <p>Explore top-rated properties tailored to your lifestyle and budget.</p>
      <a href="#" class="hero-btn">Explore Now</a>
    </div>
  </div>
</section>

<style>
/* ====== Hero Section with Background ====== */
.hero-section {
  position: relative;
  height: 100vh;
  background: url('<?php echo get_template_directory_uri(); ?>/assets/images/hero-bg.jpg') no-repeat center center/cover;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

/* ====== Overlay ====== */
.hero-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(10, 10, 10, 0.25); /* black transparent overlay */
  z-index: 1;
}

/* ====== Center Content ====== */
.hero-content {
  position: relative;
  z-index: 2;
  width: 90%;
  max-width: 700px;
  text-align: center;
}

/* ====== Card ====== */
.hero-card {
  background: #F5E7D5;
  padding: 60px 40px;
  border-radius: 16px;
 ;
  backdrop-filter: blur(20px);
}

.hero-card h1 {
  font-size: 48px;
  color: #222;
  font-weight: 700;
  margin-bottom: 20px;
  font-family: 'Poppins', sans-serif;
}

.hero-card p {
  font-size: 18px;
  color: #555;
  margin-bottom: 30px;
  font-family: 'Source Sans 3', sans-serif;
}

.hero-btn {
  display: inline-block;
  background-color: #1F1709;
  color: #fff;
  padding: 14px 35px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s ease-in-out;
}

.hero-btn:hover {
  background-color: #B88F44;
  transform: translateY(-2px);
  color:#fff;
}

/* ====== Responsive (Tablet) ====== */
@media (max-width: 992px) {
  .hero-card {
    padding: 50px 30px;
  }
  .hero-card h1 {
    font-size: 38px;
  }
  .hero-card p {
    font-size: 17px;
  }
}

/* ====== Responsive (Mobile) ====== */
@media (max-width: 576px) {
  .hero-card {
    padding: 40px 25px;
  }
  .hero-card h1 {
    font-size: 28px;
    line-height: 1.3;
  }
  .hero-card p {
    font-size: 15px;
  }
  .hero-btn {
    padding: 12px 28px;
    font-size: 15px;
  }
}
</style>



<!-- ====== About Section ====== -->
<section class="about-section">
  <div class="container about-container">

    <!-- Left Side: Image -->
    <div class="about-left">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-image.jpg" alt="About Us">
    </div>

    <!-- Right Side: Content -->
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
      <a href="#" class="about-btn">Learn More</a>
    </div>

  </div>
</section>

<style>
/* ====== About Section ====== */
.about-section {
  background-color: #F5E7D5;
  padding: 100px 0;
  overflow: hidden;
}

.about-container {
  width: 90%;
  max-width: 1300px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 80px;
  position: relative;
}

/* ====== Left Image ====== */
.about-left {
  flex: 1;
  transform: translateX(-5%); /* Move slightly left */
}

.about-left img {
  width: 105%;
  height: auto;
  border-radius: 12px;
  box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
  object-fit: cover;
}

/* ====== Right Content ====== */
.about-right {
  flex: 1;
  transform: translateX(5%); /* Move slightly right */
}

.about-right h2 {
  font-size: 42px;
  font-weight: 700;
  color: #1a1a1a;
  margin-bottom: 25px;
  font-family: 'Poppins', sans-serif;
}

.about-right p {
  font-size: 18px;
  line-height: 1.8;
  color: #555;
  margin-bottom: 20px;
  font-family: 'Source Sans 3', sans-serif;
}

.about-btn {
  display: inline-block;
  margin-top: 15px;
  background-color: #1F1709;
  color: #fff;
  padding: 14px 36px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s ease-in-out;
}

.about-btn:hover {
  background-color: #B88F44;
  transform: translateY(-2px);
  color: #fff;
}

/* ====== Responsive (Tablet) ====== */
@media (max-width: 992px) {
  .about-container {
    flex-direction: column;
    text-align: center;
    gap: 50px;
  }

  .about-left {
    transform: translateX(0);
  }

  .about-right {
    transform: translateX(0);
  }

  .about-right h2 {
    font-size: 36px;
  }

  .about-right p {
    font-size: 17px;
  }
}

/* ====== Responsive (Mobile) ====== */
@media (max-width: 576px) {
  .about-section {
    padding: 60px 20px;
  }

  .about-right h2 {
    font-size: 28px;
  }

  .about-right p {
    font-size: 16px;
  }

  .about-btn {
    padding: 12px 28px;
    font-size: 15px;
  }

  .about-left img {
    width: 100%;
  }
}
</style>
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

<section id="popular-residences" class="" style="background-color: #F5E7D5;">
  <div class="container py-5">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Our Popular Residences</h2>
      <p class="text-muted">Explore our most sought-after properties.</p>
    </div>

    <!-- Swiper Container -->
    <div class="swiper propertySwiper">
      <div class="swiper-wrapper">
        <?php
        // WP_Query for property-carousel CPT
        $properties = new WP_Query([
            'post_type'      => 'property-carousel',
            'posts_per_page' => 12,
            'post_status'    => 'publish',
        ]);

        if ($properties->have_posts()):
            while ($properties->have_posts()): $properties->the_post();

                // ACF fields
                $image_url = get_field('image');       // ACF Image URL
                $location  = get_field('location');    // Text
                $area      = get_field('area');        // Text/Number
                $price     = get_field('price');       // Text

                // Fallbacks
                if (empty($image_url)) {
                    $image_url = get_template_directory_uri() . '/assets/images/default-property.jpg';
                }

                $location = $location ?: get_the_title();
                $area     = $area ?: '-';
                $price    = $price ?: '-';
        ?>
        <div class="swiper-slide">
          <div class="property-card rounded-4 overflow-hidden shadow-sm position-relative">
            <!-- Property Image -->
            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($location); ?>" class="w-100 property-img" />

            <!-- Overlay -->
            <div class="property-overlay d-flex flex-column justify-content-center align-items-center text-center">
              <h5 class="fw-semibold mb-2"><?php echo esc_html($location); ?></h5>
              <p class="mb-1"><?php echo esc_html($area); ?> Sq Yards</p>
              <span class="fw-bold"><?php echo esc_html($price); ?></span>
            </div>
          </div>
        </div>
        <?php
            endwhile;
            wp_reset_postdata();
        else:
            echo '<p class="text-center">No properties found.</p>';
        endif;
        ?>
      </div>

    
    </div>
  </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
  const swiper = new Swiper(".propertySwiper", {
    slidesPerView: 4,
    slidesPerGroup: 1,
    loop: true,
    autoplay: { delay: 3000, disableOnInteraction: false },
    speed: 800,
    spaceBetween: 30,
    pagination: { el: ".swiper-pagination", clickable: true },
    breakpoints: {
      0: { slidesPerView: 1, spaceBetween: 15, centeredSlides: true },
      480: { slidesPerView: 1, spaceBetween: 20, centeredSlides: true },
      768: { slidesPerView: 2, spaceBetween: 25 },
      992: { slidesPerView: 3, spaceBetween: 25 },
      1200: { slidesPerView: 4, spaceBetween: 30 },
    },
  });

  // Hover overlay effect
  const cards = document.querySelectorAll(".property-card");
  cards.forEach(card => {
    const overlay = card.querySelector(".property-overlay");
    const img = card.querySelector(".property-img");

    card.addEventListener("mouseenter", () => {
      overlay.style.opacity = 1;
      img.style.filter = "blur(3px) brightness(70%)";
      img.style.transform = "scale(1.05)";
    });
    card.addEventListener("mouseleave", () => {
      overlay.style.opacity = 0;
      img.style.filter = "none";
      img.style.transform = "none";
    });
  });
});
</script>

<!-- CSS -->
<style>
.property-card {
  cursor: pointer;
  position: relative;
  overflow: hidden;
  border-radius: 12px;
  transition: all 0.3s ease;
}

.property-img {
  width: 100%;
  height: 300px; /* Increased height */
  object-fit: cover;
  transition: all 0.4s ease-in-out;
}

.property-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.6);
  color: #fff;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  opacity: 0;
  transition: opacity 0.3s ease;
  padding: 20px;
}

.property-overlay h5 {
  font-size: 20px;
  margin-bottom: 10px;
}

.property-overlay p, 
.property-overlay span {
  font-size: 16px;
  margin: 0;
}

/* Responsive */
@media (max-width: 576px) {
  .property-img { height: 220px; } /* Increased height for mobile */
  .property-overlay h5 { font-size: 18px; }
  .property-overlay p, .property-overlay span { font-size: 14px; }
}
</style>




<style>
body {
    background: #fff !important;
    font-family: 'Inter', sans-serif;
}

.property-locator-section {
    background: #fff;
    padding: 80px 20px;
}

.property-locator-container {
    background: linear-gradient(180deg, #ffffff 0%, #faf9f8 100%);
    border: 1px solid #f0eeec;
    border-radius: 24px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
    padding: 60px;
    max-width: 1200px;
    margin: auto;
    transition: all 0.3s ease;
}

.property-locator-container:hover {
    box-shadow: 0 12px 45px rgba(0, 0, 0, 0.08);
}

.locator-header {
    text-align: center;
    margin-bottom: 50px;
}

.locator-header h1 {
    font-size: 42px;
    font-weight: 800;
    color: #2e2e2e;
    margin-bottom: 14px;
    letter-spacing: -0.5px;
}

.locator-header p {
    color: #6c6c6c;
    font-size: 18px;
}

/* City Tabs */
.city-tabs {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 40px;
}

.city-tab {
    background: #f4f2f1;
    border: 1px solid #e6e2de;
    border-radius: 40px;
    padding: 10px 26px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #333;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}

.city-tab.active,
.city-tab:hover {
    background: #DDC7BB;
    color: #fff;
    border-color: #D2B8A8;
}

/* Layout */
.locator-layout {
    display: flex;
    flex-wrap: wrap;
    gap: 35px;
}

/* Property List */
.property-list {
    flex: 1 1 340px;
    background: #fcfbfa;
    border-radius: 16px;
    border: 1px solid #f0edea;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    padding: 25px;
    max-height: 460px;
    overflow-y: auto;
}

.property-list::-webkit-scrollbar {
    width: 6px;
}
.property-list::-webkit-scrollbar-thumb {
    background-color: #DDC7BB;
    border-radius: 4px;
}

.property-item {
    background: #fff;
    border-radius: 10px;
    margin-bottom: 12px;
    padding: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
    border: 1px solid #eee;
}
.property-item:hover {
    background: #DDC7BB;
    color: #fff;
    border-color: #D2B8A8;
    transform: translateY(-2px);
}

/* Map */
#map {
    flex: 2 1 700px;
    height: 460px;
    border-radius: 16px;
    border: 1px solid #f0edea;
    box-shadow: 0 6px 20px rgba(0,0,0,0.04);
    overflow: hidden;
}

@media (max-width: 992px) {
    .locator-layout { flex-direction: column; }
    #map { height: 350px; }
    .property-locator-container { padding: 35px 25px; }
    .locator-header h1 { font-size: 34px; }
}
</style>

<section class="property-locator-section">
<div class="property-locator-container">
    <div class="locator-header">
     <h1>Find Properties Across Various Cities</h1>
     <p>Explore real estate listings on the map — instantly discover your next property.</p>
    </div>

    <?php
    $properties = get_posts(['post_type' => 'property', 'posts_per_page' => -1]);
    if ($properties):
     $cities = [];
     foreach ($properties as $post) {
        $city = trim(get_field('city', $post->ID));
        $lat = get_field('lat', $post->ID);
        $lng = get_field('lng', $post->ID);
        $price = get_field('price', $post->ID);
        $title = get_the_title($post->ID);
        $link = get_permalink($post->ID);

        if ($city && $lat && $lng) {
         $cities[$city][] = [
            'name' => $title,
            'lat' => $lat,
            'lng' => $lng,
            'price'=> $price,
            'link' => $link
         ];
        }
     }
    ?>

    <!-- Tabs -->
    <div class="city-tabs">
     <?php $i=0; foreach ($cities as $city => $props): ?>
        <button class="city-tab <?php echo $i==0 ? 'active' : ''; ?>" data-city="<?php echo esc_attr($city); ?>">
         <?php echo esc_html($city); ?>
        </button>
     <?php $i++; endforeach; ?>
    </div>

    <!-- Layout -->
    <div class="locator-layout">
     <div class="property-list"><div id="property-list-items"></div></div>
     <div id="map"></div>
    </div>

    <?php else: ?>
     <p style="text-align:center;">No properties found.</p>
    <?php endif; ?>
</div>
</section>

<!-- Leaflet JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
const allCities = <?php echo json_encode($cities ?? []); ?>;
let map, markersLayer;

document.addEventListener("DOMContentLoaded", function() {
map = L.map('map').setView([30.3753, 69.3451], 6);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);
markersLayer = L.layerGroup().addTo(map);

const firstCity = Object.keys(allCities)[0];
if (firstCity) loadCity(firstCity);

document.querySelectorAll('.city-tab').forEach(btn => {
    btn.addEventListener('click', function() {
     document.querySelectorAll('.city-tab').forEach(b => b.classList.remove('active'));
     this.classList.add('active');
     loadCity(this.dataset.city);
    });
});
});

function loadCity(city) {
const props = allCities[city];
const listContainer = document.getElementById('property-list-items');
listContainer.innerHTML = '';
markersLayer.clearLayers();
const bounds = [];

if (!props || props.length === 0) {
    listContainer.innerHTML = '<p>No properties found.</p>';
    return;
}

props.forEach(prop => {
    const lat = parseFloat(prop.lat);
    const lng = parseFloat(prop.lng);
    if (!lat || !lng) return;

    const item = document.createElement('div');
    item.className = 'property-item';
    item.innerHTML = `<strong>${prop.name}</strong><br>${prop.price || ''}`;
    listContainer.appendChild(item);

    const popup = `<b>${prop.name}</b><br>${prop.price ? prop.price + '<br>' : ''}<a href="${prop.link}" target="_blank">View Details</a>`;
    const marker = L.marker([lat, lng]).addTo(markersLayer).bindPopup(popup);

    item.addEventListener('click', () => {
     marker.openPopup();
     map.setView([lat, lng], 14);
    });

    bounds.push([lat, lng]);
});

if (bounds.length > 0) map.fitBounds(bounds, {padding: [50, 50]});
}
</script>





<?php get_footer(); ?>
