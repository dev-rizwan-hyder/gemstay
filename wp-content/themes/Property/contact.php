<?php
/**
 * Template Name: Contact Page
 * Description: Modern Contact page for Property Website (functional)
 */
get_header();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['contact_submit'])) {

    // Verify nonce for security
    if (!isset($_POST['contact_form_nonce']) || !wp_verify_nonce($_POST['contact_form_nonce'], 'contact_form_action')) {
        wp_die("Security check failed!");
    }

    // Sanitize input
    $name    = sanitize_text_field($_POST['name']);
    $email   = sanitize_email($_POST['email']);
    $phone   = sanitize_text_field($_POST['phone']);
    $message = sanitize_textarea_field($_POST['message']);

    // Email settings
    $to      = "rizwanhyder7609@gmail.com"; // ✅ your email
    $subject = "New Contact Form Message from $name";
    $body = "
        <strong>Name:</strong> $name <br>
        <strong>Email:</strong> $email <br>
        <strong>Phone:</strong> $phone <br><br>
        <strong>Message:</strong><br>$message
    ";

    // Use your domain email in FROM (to avoid Gmail block)
    $headers = [
        'Content-Type: text/html; charset=UTF-8',
        'From: Property Website <no-reply@yourwebsite.com>',
        "Reply-To: $name <$email>"
    ];

    if (wp_mail($to, $subject, $body, $headers)) {
        $status = "success";
    } else {
        $status = "failed";
    }
}
?>

<!-- HERO SECTION -->
<section class="contact-hero">
  <div class="contact-hero-overlay"></div>
  <div class="contact-hero-content">
    <h1>Contact Us</h1>
    <p>We’re here to help and answer your questions</p>
  </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section">
  <div class="contact-container">

    <?php if(!empty($status) && $status == "success"): ?>
        <div style="background:#d4edda; color:#155724; padding:15px; border-radius:8px; margin-bottom:20px; text-align:center;">Message sent successfully!</div>
    <?php elseif(!empty($status) && $status == "failed"): ?>
        <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:8px; margin-bottom:20px; text-align:center;">Error sending message. Please try again later.</div>
    <?php endif; ?>

    <div class="contact-form">
      <h2>Get in Touch</h2>
      <form method="POST">

        <?php wp_nonce_field('contact_form_action', 'contact_form_nonce'); ?>

        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="tel" name="phone" placeholder="Your Phone Number" required>
        <textarea name="message" placeholder="Your Message" rows="4" required></textarea>

        <button type="submit" name="contact_submit">Send Message</button>
      </form>
    </div>

    <!-- RIGHT: CONTACT INFO -->
    <div class="contact-info">
      <div class="info-text">
        <p>We’d love to hear from you. Reach out for any inquiries or assistance.</p>
        <p>Our team will get back to you as soon as possible.</p>
      </div>

      <div class="info-cards">
        <div class="info-item"><i class="fas fa-phone"></i><span>+92 300 1234567</span></div>
        <div class="info-item"><i class="fab fa-whatsapp"></i><span>+92 300 7654321</span></div>
        <div class="info-item"><i class="fas fa-envelope"></i><span>info@yourwebsite.com</span></div>
        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>123 Main Street, Karachi, Pakistan</span></div>
      </div>
    </div>

  </div>
</section>

<?php get_footer(); ?>
