<?php
/*
Template Name: Property Locator – Clean Layout (Enhanced)
*/
get_header();
?>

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
        $lat  = get_field('lat', $post->ID);
        $lng  = get_field('lng', $post->ID);
        $price = get_field('price', $post->ID);
        $title = get_the_title($post->ID);
        $link  = get_permalink($post->ID);

        if ($city && $lat && $lng) {
          $cities[$city][] = [
            'name' => $title,
            'lat'  => $lat,
            'lng'  => $lng,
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
