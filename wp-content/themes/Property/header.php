<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/menu-icon-white.png" type="image/x-icon">
  <?php wp_head(); ?>

  <style>
    /* === General Navbar Styling === */
    .navbar {
      transition: all 0.3s ease;
    }
.navbar-brand {
  font-size: 32px;
  font-weight: 700;
  color: #fff !important;
  letter-spacing: 1px;
  text-transform: uppercase;
  transition: color 0.3s ease;
}

.navbar.scrolled .navbar-brand {
  color: #FFD700 !important; /* scroll hone par golden shade */
}

    .navbar-nav .nav-link {
      color: #fff !important;
      font-size: 18px;
      padding: 0 18px;
      transition: color 0.3s ease;
    }


    /* === Change Nav Link Color on Scroll === */
.navbar.scrolled .nav-link {
  color: #fff !important; /* white color on scroll */
}

.navbar.scrolled .nav-link:hover {
  color: #FFD700 !important; /* optional: golden hover effect */
}
    
.navbar-nav {
  gap: 40px; /* Menu items ke beech ka distance */
}

    .navbar-nav .nav-link:hover {
      color: #1F1709 !important;
    }

    /* === Navbar Background === */
    .navbar {
      background: transparent;
    }

    .navbar.scrolled {
      background: #1F1709!important;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    /* === Toggler === */
    .navbar-toggler {
      border: none;
    }

    .navbar-toggler-icon {
      width: 28px;
      height: 28px;
      background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/menu-icon-white.png');
      background-size: contain;
      background-repeat: no-repeat;
      background-position: center;
    }

    .navbar.scrolled .navbar-toggler-icon {
      background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/menu-icon-black.png');
    }

    /* === Center Menu === */
    .navbar-collapse {
      justify-content: center !important;
    }

    /* === Offcanvas (Mobile Menu) === */
    .offcanvas {
      background-color: #fff;
    }

    .offcanvas-body .nav-link {
      color: #000 !important;
      font-size: 18px;
      padding: 12px 15px;
    }

    .offcanvas-body .nav-link:hover {
      color: #007bff !important;
    }

    /* === Responsive Adjustments === */
    @media (max-width: 991px) {
      .navbar-brand img {
        height: 70px;
      }

      .navbar-collapse {
        justify-content: start !important;
      }
    }
  </style>
</head>

<body <?php body_class(); ?>>

<header class="site-header">
  <nav class="navbar navbar-expand-lg fixed-top navbar-light bg-transparent">
    <div class="container-fluid px-4">
<!-- Logo Left -->
<a class="navbar-brand text-white fw-bold" href="<?php echo esc_url(home_url('/')); ?>">
  GemStay
</a>

      <!-- Toggler Button (Mobile) -->
      <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Desktop Menu Centered -->
      <div class="collapse navbar-collapse d-none d-lg-flex">
        <?php
        if (class_exists('WP_Bootstrap_Navwalker')) {
          wp_nav_menu([
            'theme_location' => 'top-menu',
            'depth' => 1,
            'container' => false,
            'menu_class' => 'navbar-nav',
            'fallback_cb' => 'WP_Bootstrap_Navwalker::fallback',
            'walker' => new WP_Bootstrap_Navwalker(),
          ]);
        }
        ?>
      </div>

      <!-- Offcanvas Mobile Menu -->
      <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
        <div class="offcanvas-header">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/nrc.png" alt="Logo" height="45">
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <?php
          if (class_exists('WP_Bootstrap_Navwalker')) {
            wp_nav_menu([
              'theme_location' => 'top-menu',
              'depth' => 1,
              'container' => false,
              'menu_class' => 'navbar-nav',
              'fallback_cb' => 'WP_Bootstrap_Navwalker::fallback',
              'walker' => new WP_Bootstrap_Navwalker(),
            ]);
          }
          ?>
        </div>
      </div>

    </div>
  </nav>
</header>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const navbar = document.querySelector(".navbar");
  window.addEventListener("scroll", function() {
    if (window.scrollY > 50) navbar.classList.add("scrolled");
    else navbar.classList.remove("scrolled");
  });
});
</script>

<?php wp_footer(); ?>
</body>
</html>
