<?php
/**
 * Single Property Page Template
 */

get_header(); ?>

<style>
/* ===== Page Background with Overlay ===== */
.single-property-wrapper {
  position: relative;
  background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/detailed.jpg'); /* Apni background image ka path yahan dein */
  background-size: cover;
  background-attachment: fixed;
  background-position: center;
  min-height: 100vh;
  z-index: 1;
}

.single-property-wrapper::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.5); /* Overlay darkness */
  z-index: 1;
}

/* ===== Property Content ===== */
.single-property-content {
  position: relative;
  z-index: 2;
  padding: 100px 0;
  display: flex;
  justify-content: center;   /* Horizontally center */
  align-items: center;       /* Vertically center (optional) */
  min-height: 100vh;         /* Full height center alignment */
}

.single-property-card {
  background: rgba(255, 255, 255, 0.15); /* Transparent white */
  border-radius: 16px;
  box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
  padding: 40px;
  max-width: 900px;
  width: 90%;
  text-align: center;
  backdrop-filter: blur(12px); /* 🔥 blur effect */
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  margin: auto;                /* Ensures centering if flex fails */
}


.single-property-card img {
  width: 100%;
  max-height: 400px;
  object-fit: cover;
  border-radius: 12px;
  margin-bottom: 25px;
}

.single-property-card h1 {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 15px;
  color: #B88F44;
}

.property-info {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 25px;
  margin-bottom: 30px;
}

.property-info span {
  background: #F5F1E6;
  padding: 10px 18px;
  border-radius: 12px;
  font-size: 1rem;
  color: #333;
}

.booking-calendar {
  background: #F5F1E6;
  padding: 25px;
  border-radius: 14px;
  max-width: 400px;
  margin: 40px auto 0;
}

.booking-calendar h3 {
  font-size: 1.3rem;
  margin-bottom: 15px;
  color: #222;
}

.booking-calendar input[type="date"] {
  width: 100%;
  padding: 12px 15px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 1rem;
}

.book-btn {
  display: inline-block;
  margin-top: 25px;
  background-color: #3b2e2a;
  color: #fff;
  padding: 12px 24px;
  border-radius: 8px;
  font-size: 1rem;
  transition: all 0.3s ease;
  text-decoration: none;
}

.book-btn:hover {
  background-color: #B88F44;
}

/* ===== Popup ===== */
.booking-modal {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.6);
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

.booking-modal.active {
  display: flex;
}

.modal-content {
  background: #F5F1E6;
  padding: 30px;
  border-radius: 16px;
  width: 90%;
  max-width: 450px;
  position: relative;
}

.modal-content h2 {
  font-size: 1.5rem;
  margin-bottom: 20px;
  color: #222;
  text-align: center;
}

.modal-content label {
  font-weight: 600;
  font-size: 0.9rem;
  margin-bottom: 5px;
  display: block;
}

.modal-content input {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 8px;
  margin-bottom: 15px;
}

.modal-content button {
  width: 100%;
  background-color: #3b2e2a ;
  color: #fff;
  border: none;
  padding: 12px;
  border-radius: 8px;
  font-size: 1rem;
  transition: 0.3s;
}

.modal-content button:hover {
  background-color: #B88F44;
}

.close-modal {
  position: absolute;
  top: 12px;
  right: 14px;
  font-size: 1.5rem;
  color: #555;
  cursor: pointer;
}

@media (max-width: 768px) {
  .single-property-card {
    padding: 25px;
  }
  .single-property-card h1 {
    font-size: 1.5rem;
  }
}
</style>

<div class="single-property-wrapper">
  <div class="single-property-content">
    <?php
    if (have_posts()):
      while (have_posts()): the_post();
        $image = get_field('image') ?: get_template_directory_uri() . '/assets/images/default-property.jpg';
        $name  = get_field('name') ?: get_the_title();
        $area  = get_field('area') ?: '-';
        $price = get_field('price') ?: '-';
    ?>
      <div class="single-property-card">
        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($name); ?>">
        <h1><?php echo esc_html($name); ?></h1>

        <div class="property-info">
          <span><strong>Area:</strong> <?php echo esc_html($area); ?></span>
          <span><strong>Price:</strong> <?php echo esc_html($price); ?></span>
        </div>

        <div class="booking-calendar">
          <h3>Select Booking Date</h3>
          <input type="date" id="booking-date" name="booking_date">
          <a href="#" class="book-btn" id="openBookingModal">Book Now</a>
        </div>
      </div>
    <?php endwhile; endif; ?>
  </div>
</div>

<!-- ===== Booking Popup ===== -->
<div class="booking-modal" id="bookingModal">
  <div class="modal-content">
    <span class="close-modal" id="closeBookingModal">&times;</span>
    <h2>Book This Property</h2>
    <form id="bookingForm">
      <label for="user_name">Your Name</label>
      <input type="text" id="user_name" name="user_name" placeholder="Enter your name" required>

      <label for="user_email">Email Address</label>
      <input type="email" id="user_email" name="user_email" placeholder="Enter your email" required>

      <label for="user_phone">Phone</label>
      <input type="tel" id="user_phone" name="user_phone" placeholder="Enter your phone number" required>

      <label for="user_date">Booking Date</label>
      <input type="date" id="user_date" name="user_date" required>

      <button type="submit">Confirm Booking</button>
    </form>
  </div>
</div>

<script>
const openBtn = document.getElementById('openBookingModal');
const modal = document.getElementById('bookingModal');
const closeBtn = document.getElementById('closeBookingModal');
const bookingDateInput = document.getElementById('booking-date');
const userDateInput = document.getElementById('user_date');

// Open modal
openBtn.addEventListener('click', function(e) {
  e.preventDefault();
  if (bookingDateInput.value) {
    userDateInput.value = bookingDateInput.value;
  }
  modal.classList.add('active');
});

// Close modal
closeBtn.addEventListener('click', () => modal.classList.remove('active'));
modal.addEventListener('click', (e) => {
  if (e.target === modal) modal.classList.remove('active');
});

// Fake submit
document.getElementById('bookingForm').addEventListener('submit', function(e) {
  e.preventDefault();
  alert('Your booking request has been submitted successfully!');
  modal.classList.remove('active');
  this.reset();
});
</script>

<?php get_footer(); ?>
