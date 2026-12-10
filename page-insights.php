<?php
/**
 * Template Name: Insights Page
 * Template Post Type: page
 * Insights Page Template — Clay-Inspired Blog Layout
 * DashDev Studio
 */
get_header();
?>

<main id="insights-page">

  <!-- =========================
     MARK: INSIGHTS HERO HEADER — Figma-style canvas
  ========================== -->
  <!-- Padding is handled in CSS so it can respond at mobile breakpoints.
       (An inline style here would out-specify the media queries.) -->
  <section class="dd-insights-hero" data-gsap-insights-hero>

    <!-- Dot-grid canvas backdrop -->
    <div class="dd-insights-hero__grid" aria-hidden="true"></div>

    <!-- Blurred gradient orbs -->
    <div class="dd-insights-hero__orb dd-insights-hero__orb--1" aria-hidden="true"></div>
    <div class="dd-insights-hero__orb dd-insights-hero__orb--2" aria-hidden="true"></div>
    <div class="dd-insights-hero__orb dd-insights-hero__orb--3" aria-hidden="true"></div>

    <!-- Floating brand shapes (reused 3D assets) -->
    <img
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/orb-yellow.png'); ?>"
      alt=""
      class="dd-insights-hero__float dd-insights-hero__float--orb"
      data-parallax="0.6"
      aria-hidden="true"
    >
    <img
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/ring-purple.png'); ?>"
      alt=""
      class="dd-insights-hero__float dd-insights-hero__float--ring"
      data-parallax="0.35"
      aria-hidden="true"
    >
    <img
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/cube-blue.png'); ?>"
      alt=""
      class="dd-insights-hero__float dd-insights-hero__float--cube"
      data-parallax="0.45"
      aria-hidden="true"
    >

    <div class="dd-insights-hero__content">
      <p class="dd-insights-hero__kicker" data-gsap="kicker">Insights</p>
      <h1 class="dd-insights-hero__title" data-gsap="title">Thoughts on Design & Code</h1>
      <p class="dd-insights-hero__subtitle" data-gsap="subtitle">Modern solutions to real problems — unfiltered takes on web design, performance, and building for people.</p>
    </div>

    <!-- Decorative lines -->
    <svg class="dd-insights-hero__lines" viewBox="0 0 1280 100" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <defs>
        <linearGradient id="insightsGradient" x1="0%" y1="0%" x2="100%" y2="0%">
          <stop offset="0%" style="stop-color:#ffb347;stop-opacity:0.6" />
          <stop offset="100%" style="stop-color:#b238ef;stop-opacity:0.6" />
        </linearGradient>
      </defs>
      <line class="dd-insights-hero__line" data-gsap="line" x1="100" y1="80" x2="400" y2="60" stroke="url(#insightsGradient)" stroke-width="1" />
      <line class="dd-insights-hero__line" data-gsap="line" x1="900" y1="70" x2="1150" y2="85" stroke="url(#insightsGradient)" stroke-width="1" />
    </svg>
  </section>

  <!-- =========================
     MARK: FEATURED/LATEST SECTION
  ========================== -->
  <section class="dd-insights-featured" data-section>
    <div class="dd-insights-featured__container">
      <h2 class="dd-insights-featured__label" data-scroll-reveal>Latest Insights</h2>

      <div class="dd-insights-featured__grid">

        <?php
          $articles = get_posts([
            'post_type' => 'article',
            'numberposts' => 3,
            'orderby' => 'date',
            'order' => 'DESC'
          ]);

          $index = 1;
          foreach ($articles as $article) :
            $category = get_post_meta($article->ID, '_dashdev_category', true);
            $tags = get_post_meta($article->ID, '_dashdev_tags', true);
            $read_time = get_post_meta($article->ID, '_dashdev_read_time', true);
            $cover = get_post_meta($article->ID, '_dashdev_cover', true);

            // Featured image wins; then the cover meta; then a gradient
            $cover_url = '';
            if (has_post_thumbnail($article->ID)) {
              $cover_url = get_the_post_thumbnail_url($article->ID, 'large');
            } elseif ($cover) {
              $cover_url = get_template_directory_uri() . '/assets/images/insights/' . $cover;
            }

            // Gradient colors for cards
            $gradients = [
              1 => 'linear-gradient(135deg, #ffb347 0%, #b238ef 100%)',
              2 => 'linear-gradient(135deg, #b238ef 0%, #ffb347 100%)',
              3 => 'linear-gradient(135deg, #ffb347 0%, #ffd700 100%)'
            ];
            $gradient = isset($gradients[$index]) ? $gradients[$index] : $gradients[1];
        ?>

        <a href="<?php echo esc_url(get_permalink($article->ID)); ?>" class="dd-featured-card dd-featured-card--<?php echo $index; ?>" data-scroll-reveal style="text-decoration: none; color: inherit;">
          <div class="dd-featured-card__image-area">
            <div class="dd-featured-card__image-placeholder" style="background: <?php echo $gradient; ?>;"></div>
            <?php if ($cover_url) : ?>
              <img
                class="dd-featured-card__image"
                src="<?php echo esc_url($cover_url); ?>"
                alt="<?php echo esc_attr($article->post_title); ?>"
                loading="lazy"
                decoding="async"
                onerror="this.remove();"
              />
            <?php endif; ?>
            <span class="dd-featured-card__category"><?php echo esc_html($category); ?></span>
          </div>
          <div class="dd-featured-card__content">
            <h3 class="dd-featured-card__headline"><?php echo esc_html($article->post_title); ?></h3>
            <p class="dd-featured-card__excerpt"><?php echo wp_trim_words($article->post_content, 20); ?></p>
            <div class="dd-featured-card__meta">
              <?php foreach (explode(', ', $tags) as $tag) : ?>
                <span class="dd-featured-card__tag"><?php echo esc_html(trim($tag)); ?></span>
              <?php endforeach; ?>
              <span class="dd-featured-card__read-time"><?php echo esc_html($read_time); ?> min read</span>
            </div>
            <span class="dd-featured-card__cta">Read article →</span>
          </div>
        </a>

        <?php $index++; endforeach; ?>

      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
