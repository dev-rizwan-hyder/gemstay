let map, markersLayer;

document.addEventListener("DOMContentLoaded", function() {
  map = L.map('map').setView([30.3753, 69.3451], 5);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);
  markersLayer = L.layerGroup().addTo(map);

  const firstCountry = Object.keys(allCountriesData)[0];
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
  const props = allCountriesData[country];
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
