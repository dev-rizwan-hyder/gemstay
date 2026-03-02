<?php
/**
 * Template Name: About Page
 * Description: Custom About page template for Property Website
 */

get_header(); // include the header
?>

<!-- ========================= ABOUT HERO SECTION ========================= -->
<section class="about-hero-section">
  <!-- Background Image -->
  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-property.jpg" 
       alt="About Us Background" class="hero-bg">

  <!-- Black Overlay -->
  <div class="hero-overlay"></div>

  <!-- Centered Heading -->
  <div class="hero-content">
    <h1>About Us</h1>
    <p class="hero-subheading">Discover our story, mission, and the values that drive our passion for property excellence.</p>
  </div>
</section>

<!-- ========================= ABOUT CONTENT SECTION ========================= -->
<section class="about-content-section">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left Column: Text -->
      <div class="col-md-6 mb-4 mb-md-0">
        <h2 class="section-title">Who We Are</h2>
        <p class="section-text">
          Welcome to <strong>Dream Estate Properties</strong> — your trusted partner in real estate excellence. 
          We specialize in connecting clients with their ideal homes, commercial spaces, and investment opportunities.
          Our team of experts is committed to delivering high-quality service, transparency, and personalized solutions that turn your property dreams into reality.
        </p>

        <p class="section-text">
          Whether you’re looking to buy, sell, or invest, we provide in-depth market insights and professional guidance 
          to make every transaction seamless and successful. Our success lies in helping you find more than just a property — we help you find your perfect place.
        </p>

        <a href="<?php echo get_permalink(65); ?>" class="about-btn">Learn More</a>
      </div>

      <!-- Right Column: Image -->
      <div class="col-md-6 text-center">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-property.jpg" 
             alt="Our Property Services" class="about-image">
      </div>
    </div>
  </div>
</section>

<?php get_footer(); // include the footer ?>
