// index.js

// ===== Smooth Scroll =====
document.addEventListener("DOMContentLoaded", function() {
  const scrollBtn = document.querySelector('.scroll-down-btn');
  if(scrollBtn){
    scrollBtn.addEventListener('click', function(e) {
      e.preventDefault();
      window.scrollBy({
        top: window.innerHeight * 0.8,
        behavior: 'smooth'
      });
    });
  }

  // ===== Swiper =====
  if(typeof Swiper !== 'undefined'){
    new Swiper(".propertySwiper", {
      slidesPerView: 4,
      loop: true,
      autoplay: { delay: 3000, disableOnInteraction: false },
      spaceBetween: 30,
      breakpoints: {
        0: { slidesPerView: 1, centeredSlides: true },
        768: { slidesPerView: 2 },
        992: { slidesPerView: 3 },
        1200: { slidesPerView: 4 },
      },
    });
  }

  // ===== Leaflet Map =====
  const allCountries = window.allCountries || {};
  let map, markersLayer;
  if(document.getElementById('map')){
    map = L.map('map').setView([23.8859, 45.0792], 5);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
      attribution:'© OpenStreetMap',
      maxZoom:19
    }).addTo(map);

    markersLayer = L.layerGroup().addTo(map);

    const firstCountry = Object.keys(allCountries)[0];
    if (firstCountry) loadCountry(firstCountry);

    document.querySelectorAll('.country-tab').forEach(btn => {
      btn.addEventListener('click', function () {
        document.querySelectorAll('.country-tab').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        loadCountry(this.dataset.country);
      });
    });
  }

  function loadCountry(country) {
    if(!map || !markersLayer) return;
    markersLayer.clearLayers();
    const countryData = allCountries[country];
    const bounds = [];

    if (!countryData) return;

    Object.keys(countryData).forEach(city => {
      countryData[city].forEach(prop => {
        const lat = parseFloat(prop.lat);
        const lng = parseFloat(prop.lng);
        if (isNaN(lat) || isNaN(lng)) return;

        const popup = `
          <b>${prop.name}</b><br>
          <small>${city}</small><br>
          ${prop.price ? '<strong>Price:</strong> ' + prop.price + '<br>' : ''}
          <a href="${prop.link}" target="_blank">View Details</a>
        `;
        L.marker([lat, lng]).addTo(markersLayer).bindPopup(popup);
        bounds.push([lat, lng]);
      });
    });

    if (bounds.length > 0) map.fitBounds(bounds, { padding: [50, 50] });
    else map.setView([23.8859, 45.0792], 5);
  }
});
