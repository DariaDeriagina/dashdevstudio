<?php
/**
 * Single Case Study Template
 * DashDev Studio
 */
get_header();
$client = get_post_meta(get_the_ID(), '_dashdev_client', true);
$role = get_post_meta(get_the_ID(), '_dashdev_role', true);
$year = get_post_meta(get_the_ID(), '_dashdev_year', true);
$color = get_post_meta(get_the_ID(), '_dashdev_color', true) ?: '#ffb347';
?>

<main id="casestudy-page">

  <!-- Hero Section with GSAP Animation -->
  <section class="cs-hero" style="--cs-color: <?php echo esc_attr($color); ?>">
    <div class="cs-hero__backdrop" aria-hidden="true"></div>

    <div class="cs-hero__content">
      <div class="cs-hero__meta" data-animate="meta">
        <span class="cs-meta__tag"><?php echo esc_html($role); ?></span>
        <span class="cs-meta__year"><?php echo esc_html($year); ?></span>
      </div>

      <h1 class="cs-hero__title" data-animate="title">
        <?php the_title(); ?>
      </h1>

      <p class="cs-hero__client" data-animate="client">
        <?php echo esc_html($client); ?>
      </p>
    </div>

    <!-- 3D shapes decoration -->
    <svg class="cs-hero__shapes" viewBox="0 0 1200 600" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <defs>
        <linearGradient id="csGradient" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" style="stop-color:<?php echo esc_attr($color); ?>;stop-opacity:0.2" />
          <stop offset="100%" style="stop-color:#b238ef;stop-opacity:0.1" />
        </linearGradient>
      </defs>
      <circle cx="100" cy="80" r="60" fill="url(#csGradient)" opacity="0.6" />
      <rect x="1050" y="450" width="100" height="100" fill="url(#csGradient)" opacity="0.4" />
    </svg>
  </section>

  <!-- Content Sections with Scroll Animations -->
  <div class="cs-content">
    <?php the_content(); ?>
  </div>

  <!-- Call to Action -->
  <section class="cs-cta" data-scroll-reveal>
    <div class="cs-cta__content">
      <h2>Let's work together</h2>
      <p>Every project is unique. Let's talk about yours.</p>
      <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="cs-cta__button">Start a project</a>
    </div>
  </section>

  <!-- Navigation to other case studies -->
  <nav class="cs-navigation" data-scroll-reveal>
    <a href="<?php echo esc_url(home_url('/case-study/the-lancer-method/')); ?>" class="cs-nav__link">
      <span class="cs-nav__label">Lancer Method</span>
      <span class="cs-nav__arrow">→</span>
    </a>
    <a href="<?php echo esc_url(home_url('/case-study/knm-finance/')); ?>" class="cs-nav__link">
      <span class="cs-nav__label">KNM Finance</span>
      <span class="cs-nav__arrow">→</span>
    </a>
    <a href="<?php echo esc_url(home_url('/case-study/julia-avramidis/')); ?>" class="cs-nav__link">
      <span class="cs-nav__label">Julia Avramidis</span>
      <span class="cs-nav__arrow">→</span>
    </a>
  </nav>

  <!-- Back to work section -->
  <div class="cs-back" data-scroll-reveal>
    <a href="<?php echo esc_url(home_url('/#projects')); ?>" class="cs-back__link">← Back to work</a>
  </div>

</main>

<?php get_footer(); ?>

<script>
// GSAP Animation on hero load
document.addEventListener('DOMContentLoaded', function() {
  // Only run if GSAP is loaded (enqueued in functions.php)
  if (typeof gsap !== 'undefined') {
    const tl = gsap.timeline();

    // Stagger animate hero elements
    tl.from('[data-animate="meta"]', { opacity: 0, y: 20, duration: 0.6 })
      .from('[data-animate="title"]', { opacity: 0, y: 30, duration: 0.8 }, '-=0.4')
      .from('[data-animate="client"]', { opacity: 0, y: 20, duration: 0.6 }, '-=0.4');

    // Animate shapes
    gsap.from('.cs-hero__shapes circle', {
      opacity: 0,
      scale: 0,
      duration: 1.2,
      stagger: 0.2,
      delay: 0.2
    });

    gsap.from('.cs-hero__shapes rect', {
      opacity: 0,
      x: 50,
      duration: 1,
      delay: 0.6
    });
  }
});
</script>
