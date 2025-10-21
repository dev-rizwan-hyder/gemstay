<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
  <style>
    /* ===== Header Styling ===== */
    .site-header {
      position: sticky;
      top: 0;
      z-index: 999;
      background-color: #f9f2ec;
      border-bottom: 1px solid #ddd;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .container.header-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 15px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .site-branding .site-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #2a1e1a;
      margin: 0;
      text-transform: capitalize;
    }

    .main-navigation .nav-menu {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: 2rem;
    }

    .main-navigation .nav-menu li a {
      text-decoration: none;
      color: #2a1e1a;
      font-weight: 600;
      transition: color 0.2s ease;
    }

    .main-navigation .nav-menu li a:hover {
      color: #000;
    }

    /* ===== Responsive Mobile Menu ===== */
    .menu-toggle {
      display: none;
      background: none;
      border: none;
      font-size: 1.8rem;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .main-navigation .nav-menu {
        display: none;
        flex-direction: column;
        background: #f9f2ec;
        position: absolute;
        top: 70px;
        right: 0;
        width: 200px;
        padding: 20px;
        box-shadow: 0 5px 10px rgba(0,0,0,0.1);
      }

      .main-navigation.active .nav-menu {
        display: flex;
      }

      .menu-toggle {
        display: block;
        color: #2a1e1a;
      }
    }
  </style>
</head>

<body <?php body_class(); ?>>
  <header class="site-header">
    <div class="container header-inner">
      
      <!-- ✅ Site Logo or Title -->
      <div class="site-branding">
          <?php
          if (has_custom_logo()) {
            the_custom_logo(); // Displays uploaded logo
          } else {
            echo '<h1 class="site-title">' . get_bloginfo('name') . '</h1>';
          }
          ?>
        </a>
      </div>

      <!-- ✅ Menu Toggle (for mobile) -->
      <button class="menu-toggle" aria-label="Toggle Menu">☰</button>

      <!-- ✅ Dynamic Top Menu -->
      <nav class="main-navigation">
        <?php
        wp_nav_menu(array(
          'theme_location' => 'top-menu', // use your registered menu name
          'menu_class'     => 'nav-menu',
          'container'      => false,
        ));
        ?>
      </nav>
    </div>
  </header>

  <!-- Page Content Starts -->
  <main class="site-content">

  <script>
    // ===== Toggle mobile menu =====
    document.addEventListener("DOMContentLoaded", function() {
      const toggle = document.querySelector(".menu-toggle");
      const nav = document.querySelector(".main-navigation");
      toggle.addEventListener("click", () => {
        nav.classList.toggle("active");
      });
    });
  </script>

  <?php wp_footer(); ?>
</body>
</html>
