<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Speed up third-party font/CDN handshakes -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
  <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">

  <link rel="icon" type="image/png" href="<?php echo esc_url(get_template_directory_uri() . '/assets/favicon/favicon-96x96.png'); ?>" sizes="96x96" />

<link rel="icon" type="image/svg+xml" href="<?php echo esc_url(get_template_directory_uri() . '/assets/favicon/favicon.svg'); ?>" />

<link rel="shortcut icon" href="<?php echo esc_url(get_template_directory_uri() . '/assets/favicon/favicon.ico'); ?>" />

<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url(get_template_directory_uri() . '/assets/favicon/apple-touch-icon.png'); ?>" />

<link rel="manifest" href="<?php echo esc_url(get_template_directory_uri() . '/assets/favicon/site.webmanifest'); ?>" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Navigation Bar (All Pages) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">

    <a class="navbar-brand dashdev-logo-wrap" href="<?php echo esc_url(home_url('/')); ?>" aria-label="DashDev Studio">
      <span class="dashdev-premium-logo">
        <span class="logo-shapes-backdrop" aria-hidden="true">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/orb-yellow.png'); ?>" alt="" class="shape shape-orb" />
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/ring-purple.png'); ?>" alt="" class="shape shape-ring" />
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/cube-blue.png'); ?>" alt="" class="shape shape-cube" />
        </span>
        <span class="logo-text">
          <span class="logo-text-dash">Dash</span><span class="logo-text-dev">Dev</span>
        </span>
        <span class="logo-studio">Studio</span>
      </span>
    </a>

    <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navbarNav"
      aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/#services')); ?>">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/#projects')); ?>">Work</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/insights/')); ?>">Insights</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/#contact')); ?>">Contact</a></li>
      </ul>
    </div>

  </div>
</nav>