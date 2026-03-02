<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/menu-icon-white.png" type="image/x-icon">
<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<header class="site-header">
<nav class="navbar navbar-expand-lg fixed-top navbar-light bg-transparent">
  <div class="container-fluid px-4">

    <!-- Logo -->
    <a class="navbar-brand text-white fw-bold" href="<?php echo esc_url(home_url('/')); ?>">
      GemStay
    </a>

    <!-- Desktop Client Dashboard Button -->
    <?php if(is_user_logged_in() && current_user_can('client')) : ?>
      <a href="<?php echo site_url('/client-dashboard'); ?>" class="btn btn-client-dashboard d-none d-lg-inline-block">Client Dashboard</a>
    <?php endif; ?>

    <!-- Toggler -->
    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Desktop Menu -->
    <div class="collapse navbar-collapse d-none d-lg-flex justify-content-center">
      <?php
      if(class_exists('WP_Bootstrap_Navwalker')){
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
      <!-- Desktop Language Selector -->
      <div class="header-language-selector ms-3">
        <?php echo do_shortcode('[gtranslate]'); ?>
      </div>
    </div>

    <!-- Offcanvas Mobile Menu -->
    <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
      <div class="offcanvas-header d-flex align-items-center justify-content-between">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="d-flex align-items-center">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/menu-icon-white.png" alt="Logo" height="45" class="me-2">
        </a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>

      <div class="offcanvas-body">
        <?php
        if(class_exists('WP_Bootstrap_Navwalker')){
          wp_nav_menu([
            'theme_location' => 'top-menu',
            'depth' => 1,
            'container' => false,
            'menu_class' => 'navbar-nav mb-2',
            'fallback_cb' => 'WP_Bootstrap_Navwalker::fallback',
            'walker' => new WP_Bootstrap_Navwalker(),
          ]);
        }
        ?>

        <!-- Mobile Language Selector (blurred background) -->
        <div class="header-language-selector mt-3">
          <?php echo do_shortcode('[gtranslate]'); ?>
        </div>

        <!-- Client Dashboard in mobile -->
        <?php if(is_user_logged_in() && current_user_can('client')) : ?>
          <a href="<?php echo site_url('/client-dashboard'); ?>" class="btn btn-client-dashboard mt-3">Client Dashboard</a>
        <?php endif; ?>
      </div>
    </div>

  </div>
</nav>
</header>

<?php wp_footer(); ?>
</body>
</html>
