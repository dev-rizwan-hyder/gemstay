<?php
/*
Template Name: Map page
*/
get_header();
?>

<style>
body {
    background: #fff !important;
    font-family: 'Inter', sans-serif;
}

/* HERO SECTION */
.property-hero {
    position: relative;
    height: 50vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin-bottom: 10px;
}

.property-hero .hero-bg {
    position: absolute;
    inset: 0;
}
.property-hero .hero-image {
    width: 100%;
    height: 90%;
    object-fit: cover;
}
.property-hero .overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.8);
    height: 90%;
}
.property-hero .hero-content {
    position: relative;
    z-index: 2;
    color: #fff;
    text-align: center;
}
.hero-content .hero-heading {
    font-size: 2.4rem;
    font-weight: 800;
    letter-spacing: 0.5px;
    text-transform: capitalize;
    color: #fff;
}
.hero-content .hero-subtext {
    font-size: 1rem;
    font-weight: 400;
    color: #f5f5f5;
    max-width: 700px;
    margin: 0 auto;
}

/* PROPERTY LOCATOR SECTION */
.property-locator-section {
    background: #fff;
    padding: 10px 20px 40px;
}

/* HEADER */
.locator-header {
    text-align: center;
    margin-bottom: 40px;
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

/* COUNTRY TABS */
.city-tabs {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
     margin-bottom: 40px; 
    margin-top: 10px;
}
.city-tab {
    background: #000;
    border: 1px solid #000;
    border-radius: 40px;
    padding: 10px 26px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #fff;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
.city-tab.active,
.city-tab:hover {
    background: #B88F44;
    color: #fff;
    border-color: #B88F44;
}

/* LAYOUT */
.locator-layout {
    display: flex;
    flex-wrap: wrap;
    gap: 35px;
}

/* PROPERTY LIST */
.property-list {
    flex: 1 1 200px;
    background: #fff;
    border-radius: 16px;
    border: 2px solid #f0edea;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    padding: 25px;
    max-height: 700px;
    overflow-y: auto;
}

.property-list:hover {
    background: #fff; 
    border-color: #B88F44; 
    transform: translateY(-2px);
    box-shadow: 0 0 8px #B88F44; 
}



.property-list::-webkit-scrollbar {
    width: 6px;
}
.property-list::-webkit-scrollbar-thumb {
    background-color: #B88F44;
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
    border: 1px solid #E0E0E0;
}
.property-item:hover {
    background: #B88F44;
    color: #fff;
    border-color: #B88F44;
    transform: translateY(-2px);
}

/* MAP */
#map {
    flex: 2 1 700px;
    height: 700px;
    border-radius: 16px;
    border: 1px solid #f0edea;
    box-shadow: 0 6px 20px rgba(0,0,0,0.04);
    overflow: hidden;
}

#map:hover {
    border-color: #B88F44; /* hover border color */
    box-shadow: 0 0 12px #B88F44; /* border ke around shadow */
    cursor: pointer; /* optional, hover effect dikhane ke liye */
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .locator-layout { flex-direction: column; }
    #map { height: 350px; }
    .property-locator-container { padding: 35px 25px; }
    .locator-header h1 { font-size: 34px; }
}
</style>

<!-- ================= HERO SECTION ================= -->
<section class="property-hero text-center text-white">
  <div class="hero-bg">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/map-bg.jpg" alt="Properties" class="hero-image">
    <div class="overlay"></div>
  </div>

  <div class="hero-content container">
    <h1 class="hero-heading">Find Properties Across Various Countries</h1>
    <p class="hero-subtext">Explore real estate listings on the map — instantly discover your next property.</p>
  </div>
</section>

<!-- ================= MAP SECTION ================= -->
<section class="property-locator-section">
  <div class="property-locator-container">
    <?php
    $properties = get_posts(['post_type' => 'map-property', 'posts_per_page' => -1]);
    if ($properties):
      $countries = [];
      foreach ($properties as $post) {
        $country = trim(get_field('country', $post->ID));
        $city = trim(get_field('city', $post->ID));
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
    ?>

    <!-- Country Tabs -->
    <div class="city-tabs">
      <?php $i=0; foreach ($countries as $country => $props): ?>
        <button class="city-tab <?php echo $i==0 ? 'active' : ''; ?>" data-country="<?php echo esc_attr($country); ?>">
          <?php echo esc_html($country); ?>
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
const allCountries = <?php echo json_encode($countries ?? []); ?>;
let map, markersLayer;

document.addEventListener("DOMContentLoaded", function() {
  map = L.map('map').setView([30.3753, 69.3451], 5);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);
  markersLayer = L.layerGroup().addTo(map);

  const firstCountry = Object.keys(allCountries)[0];
  if (firstCountry) loadCountry(firstCountry);

  document.querySelectorAll('.city-tab').forEach(btn => {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.city-tab').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      loadCountry(this.dataset.country);
    });
  });
});

function loadCountry(country) {
  const props = allCountries[country];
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
    item.innerHTML = `<strong>${prop.name}</strong><br>${prop.city ? prop.city + '<br>' : ''}${prop.price || ''}`;
    listContainer.appendChild(item);

    const popup = `<b>${prop.name}</b><br>${prop.city ? prop.city + '<br>' : ''}${prop.price ? prop.price + '<br>' : ''}<a href="${prop.link}" target="_blank">View Details</a>`;
    const marker = L.marker([lat, lng]).addTo(markersLayer).bindPopup(popup);

    item.addEventListener('click', () => {
      marker.openPopup();
      map.setView([lat, lng], 10);
    });

    bounds.push([lat, lng]);
  });

  if (bounds.length > 0) map.fitBounds(bounds, {padding: [50, 50]});
}
</script>

<?php get_footer(); ?>
