<?php
/**
 * 404 — Page Not Found
 * DashDev Studio
 * Uses the site's standard section pattern:
 * 3D ambient shapes + kicker w/ gradient underline + 32px title.
 */
get_header();
?>

<main id="error-page" class="dd-404" data-section>

  <!-- Ambient 3D objects, same language as Work / Process sections -->
  <div class="dd-404-ambient" aria-hidden="true">
    <img
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/orb-yellow.png'); ?>"
      alt=""
      class="dd-404-object dd-404-object--orb"
    >
    <img
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/ring-purple.png'); ?>"
      alt=""
      class="dd-404-object dd-404-object--ring"
    >
    <img
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/cube-blue.png'); ?>"
      alt=""
      class="dd-404-object dd-404-object--cube"
    >
  </div>

  <div class="dd-404__wrap">

    <header class="dd-404__header" data-scroll-reveal>
      <p class="dd-404__kicker">Error 404</p>
      <h1 class="dd-404__title">This page took a wrong turn.</h1>
      <p class="dd-404__lead">
        The link may be old, or the page may have moved. Here&rsquo;s where to go next.
      </p>
    </header>

    <!-- Where to go instead -->
    <div class="dd-404__grid" data-scroll-reveal>

      <a class="dd-404__card" href="<?php echo esc_url(home_url('/#services')); ?>">
        <span class="dd-404__index">01</span>
        <span class="dd-404__name">Services</span>
        <span class="dd-404__desc">Web design, UX/UI, branding and WordPress builds.</span>
        <span class="dd-404__cta">View services <span aria-hidden="true">&rarr;</span></span>
      </a>

      <a class="dd-404__card" href="<?php echo esc_url(home_url('/#projects')); ?>">
        <span class="dd-404__index">02</span>
        <span class="dd-404__name">Work</span>
        <span class="dd-404__desc">Real client websites, with the thinking behind them.</span>
        <span class="dd-404__cta">See the work <span aria-hidden="true">&rarr;</span></span>
      </a>

      <a class="dd-404__card" href="<?php echo esc_url(home_url('/insights/')); ?>">
        <span class="dd-404__index">03</span>
        <span class="dd-404__name">Insights</span>
        <span class="dd-404__desc">Notes on design, motion and building for people.</span>
        <span class="dd-404__cta">Read insights <span aria-hidden="true">&rarr;</span></span>
      </a>

    </div>

    <div class="dd-404__actions" data-scroll-reveal>
      <a class="dd-404__btn" href="<?php echo esc_url(home_url('/')); ?>">Back to home</a>
      <a class="dd-404__link" href="<?php echo esc_url(home_url('/#contact')); ?>">
        Or get in touch <span aria-hidden="true">&rarr;</span>
      </a>
    </div>

  </div>

</main>

<?php get_footer(); ?>
