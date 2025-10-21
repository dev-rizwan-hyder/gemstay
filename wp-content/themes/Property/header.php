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
font-weight: 800;
color: #fff !important;
padding-left:80px;
letter-spacing: 1px;
text-transform: uppercase;
transition: color 0.3s ease;
}

.navbar.scrolled .navbar-brand {
color: #B88F44 !important; /* scroll hone par golden shade */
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
color: #B88F44 !important; /* optional: golden hover effect */
}
    
.navbar-nav {
gap: 15px; /* Menu items ke beech ka distance */
}

    .navbar-nav .nav-link:hover {
     color: #1F1709 !important;
    }

    /* === Navbar Background === */
    .navbar {
     background: transparent;
    }

    .navbar.scrolled {
     background: #3b2e2a !important;
     box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    /* === Toggler === */
    .navbar-toggler {
     border: none;
    }
/* Use Bootstrap default hamburger icon */
.navbar-toggler-icon {
background-color: transparent;
border: none;
}

/* White color hamburger icon on scroll */
.navbar.scrolled .navbar-toggler-icon {
filter: brightness(0) invert(1); /* makes icon white */
}


    /* === Center Menu === */
    .navbar-collapse {
     justify-content: center !important;
    }

    /* === Offcanvas (Mobile Menu) === */
    .offcanvas {
     background-color: rgba(255, 255, 255, 0.6); /* semi-transparent white */
     backdrop-filter: blur(10px);
     -webkit-backdrop-filter: blur(10px); /* For Safari */
     border-right: 1px solid rgba(255, 255, 255, 0.3);
    }

    .offcanvas-body .nav-link {
     color: #1F1709 !important;
     font-size: 18px;
     padding: 12px 15px;
    }


    .offcanvas.scrolled .ffcanvas-body .nav-link {
     color: #B88F44 !important;
    }

    .offcanvas-body .nav-link:hover {
     color: #007bff !important;
    }

    /* === Responsive Adjustments === */
/* === Responsive Adjustments === */
@media (max-width: 991px) {

.navbar-brand{
    padding-left: 0px;
    font-size: 25px;

}
.navbar-brand img {
    height: 90px;
}

.navbar-collapse {
    justify-content: start !important;
}
}

@media (max-width: 700px) {

.navbar-brand img {
    height: 60px;
    padding-left:20px !important;
}

.navbar-collapse {
    justify-content: flex-start !important;
}
}

@media (max-width: 360px) {
.navbar-brand img {
    height: 50px;
    padding-left:-60px !important;
}

.navbar-collapse {
    justify-content: flex-start !important;
    padding-left: 10px; /* optional: better spacing on very small screens */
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
         <img src="<?php echo get_template_directory_uri(); ?>/assets/images/menu-icon-white.png" alt="Logo" height="45">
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
const offcanvas = document.querySelector(".offcanvas");

window.addEventListener("scroll", function() {
    if (window.scrollY > 50) {
     navbar.classList.add("scrolled");
     offcanvas.classList.add("scrolled");
    } else {
     navbar.classList.remove("scrolled");
     offcanvas.classList.remove("scrolled");
    }
});
});
</script>

<?php wp_footer(); ?>
</body>
</html>
