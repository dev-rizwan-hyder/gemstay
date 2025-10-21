<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Footer Example</title>

<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    /* ======= Footer Styles ======= */
    footer.site-footer {
     background: #3b2e2a;
     padding: 60px 20px;
     color: #fff;
     font-family: 'Inter', sans-serif;
    }

    .footer-container {
     max-width: 1200px;
     margin: auto;
     display: flex;
     flex-wrap: wrap;
     justify-content: space-between;
     gap: 40px;
    }

    .footer-column {
     flex: 1 1 160px;
     min-width: 150px;
    }

    .footer-logo {
     flex: 1 1 220px;
     min-width: 220px;
    }

    .footer-column h2 {
     font-weight: 800;
     margin-bottom: 12px;
     color: #B88F44;
    }

    
.footer-column h4 {
     font-weight: 700;
     margin-bottom: 12px;
     color: #fff;
    }

    .footer-column h2 {
     font-size: 22px;
     margin-bottom: 10px;
    }

    .footer-column h4 {
     font-size: 16px;
    }

    .footer-column p,
    .footer-column ul {
     font-size: 15px;
     line-height: 1.6;
     margin: 0;
     padding: 0;
    }

    .footer-column ul {
     list-style: none;
    }

    .footer-column a {
     color: inherit;
     text-decoration: none;
    }

    .footer-column a:hover {
     text-decoration: underline;
    }

    .footer-social i {
     margin-right: 8px;
     font-size: 16px;
    }

    .footer-bottom {
     text-align: center;
     font-size: 14px;
     margin-top: 40px;
     border-top: 1px solid rgba(0, 0, 0, 0.1);
     padding-top: 20px;
    }
</style>
</head>
<body>

<footer class="site-footer">
    <div class="footer-container">

     <!-- Logo & Description -->
     <div class="footer-column footer-logo">
        <h2>GemStay</h2>
        <p>Bringing you closer to your dream home, one click at a time.</p>
     </div>

     <!-- About -->
     <div class="footer-column">
        <h4>About</h4>
        <ul>
         <li><a href="#">Our Story</a></li>
         <li><a href="#">Careers</a></li>
         <li><a href="#">Our Team</a></li>
         <li><a href="#">Resources</a></li>
        </ul>
     </div>

     <!-- Support -->
     <div class="footer-column">
        <h4>Support</h4>
        <ul>
         <li><a href="#">FAQ</a></li>
         <li><a href="#">Contact Us</a></li>
         <li><a href="#">Help Center</a></li>
         <li><a href="#">Terms of Service</a></li>
        </ul>
     </div>

     <!-- Find Us -->
     <div class="footer-column">
        <h4>Find Us</h4>
        <ul>
         <li><a href="#">Events</a></li>
         <li><a href="#">Locations</a></li>
         <li><a href="#">Newsletter</a></li>
        </ul>
     </div>

     <!-- Social -->
     <div class="footer-column footer-social">
        <h4>Our Social</h4>
        <ul>
         <li>
            <a href="https://instagram.com/yourusername" target="_blank" rel="noopener noreferrer">
             <i class="fab fa-instagram"></i> Instagram
            </a>
         </li>
         <li>
            <a href="https://facebook.com/yourusername" target="_blank" rel="noopener noreferrer">
             <i class="fab fa-facebook-f"></i> Facebook
            </a>
         </li>
         <li>
            <a href="https://twitter.com/yourusername" target="_blank" rel="noopener noreferrer">
             <i class="fab fa-x-twitter"></i> Twitter (X)
            </a>
         </li>
        </ul>
     </div>

    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom">
     © 2025 My Website. All rights reserved.
    </div>
</footer>

</body>
</html>






<?php
function mytheme_setup() {
add_theme_support('title-tag');
add_theme_support('post-thumbnails');

// ✅ Register menu location
register_nav_menus([
    'primary-menu' => __('Primary Menu', 'mytheme'),
]);
}
add_action('after_setup_theme', 'mytheme_setup');

// Enqueue styles and scripts
function mytheme_enqueue_scripts() {
wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');
wp_enqueue_style('theme-style', get_stylesheet_uri());
wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_scripts');
