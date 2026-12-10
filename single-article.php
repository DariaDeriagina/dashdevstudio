<?php
/**
 * Single Article Template — GSAP Showcase-inspired
 * DashDev Studio
 */
get_header();
?>

<main id="single-article" class="gsap-article">

  <?php if (have_posts()) : while (have_posts()) : the_post();
    $category  = get_post_meta(get_the_ID(), '_dashdev_category', true);
    $tags      = get_post_meta(get_the_ID(), '_dashdev_tags', true);
    $read_time = get_post_meta(get_the_ID(), '_dashdev_read_time', true);
  ?>

  <!-- Reading progress bar -->
  <div class="art-progress" aria-hidden="true">
    <span class="art-progress__bar" data-art-progress></span>
  </div>

  <!-- =========================
       HERO
  ========================== -->
  <section class="art-hero" data-art-hero>

    <div class="art-hero__grid" aria-hidden="true"></div>
    <div class="art-hero__glow art-hero__glow--1" aria-hidden="true"></div>
    <div class="art-hero__glow art-hero__glow--2" aria-hidden="true"></div>

    <div class="art-hero__inner">

      <a href="<?php echo esc_url(home_url('/insights/')); ?>" class="art-hero__back" data-art="back">
        <span aria-hidden="true">&larr;</span> All insights
      </a>

      <?php if ($category) : ?>
        <p class="art-hero__eyebrow" data-art="eyebrow"><?php echo esc_html($category); ?></p>
      <?php endif; ?>

      <h1 class="art-hero__title" data-art="title"><?php the_title(); ?></h1>

      <div class="art-hero__meta" data-art="meta">
        <?php if ($read_time) : ?>
          <span class="art-hero__metaitem"><?php echo esc_html($read_time); ?> min read</span>
          <span class="art-hero__dot" aria-hidden="true"></span>
        <?php endif; ?>
        <span class="art-hero__metaitem"><?php echo get_the_date('M j, Y'); ?></span>
      </div>

      <?php if ($tags) : ?>
        <div class="art-hero__tags" data-art="tags">
          <?php foreach (explode(',', $tags) as $tag) : ?>
            <span class="art-hero__tag"><?php echo esc_html(trim($tag)); ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>

    <div class="art-hero__rule" aria-hidden="true"><span data-art="rule"></span></div>
  </section>

  <!-- =========================
       BODY
  ========================== -->
  <div class="art-layout">

    <aside class="art-side" aria-label="Article details">
      <div class="art-side__sticky">
        <p class="art-side__label">Written by</p>
        <p class="art-side__value">DashDev Studio</p>

        <p class="art-side__label">Topic</p>
        <p class="art-side__value"><?php echo esc_html($category ?: 'Insight'); ?></p>

        <p class="art-side__label">Length</p>
        <p class="art-side__value"><?php echo esc_html($read_time ?: '5'); ?> min</p>

        <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="art-side__cta">
          Start a project <span aria-hidden="true">&rarr;</span>
        </a>
      </div>
    </aside>

    <article class="art-body" data-art-body>
      <?php the_content(); ?>

      <!-- =========================
           MOTION IN THE WILD — real sites
           Real HTML (works without JS); JS relocates it
           inline next to the matching section.
           Only shown on the motion article.
      ========================== -->
      <?php if (get_post_field('post_name', get_the_ID()) === 'motion-animation-web-design') : ?>
      <section class="art-showcase" data-art-showcase>

        <div class="art-showcase__bar">
          <span class="art-figure__num">Motion in the wild</span>
          <a class="art-showcase__more"
             href="https://gsap.com/showcase/"
             target="_blank" rel="noopener noreferrer">
            More examples <span aria-hidden="true">&rarr;</span>
          </a>
        </div>

        <div class="art-showcase__grid">

          <a class="art-site" href="https://stripe.com"
             target="_blank" rel="noopener noreferrer">
            <span class="art-site__media">
              <span class="art-site__art art-site__art--mesh" aria-hidden="true"></span>
            </span>
            <span class="art-site__name">Stripe</span>
            <span class="art-site__note">Watch the gradient behind the hero — it never stops moving, and you never notice it working.</span>
            <span class="art-site__cta">Visit site <span aria-hidden="true">&rarr;</span></span>
          </a>

          <a class="art-site" href="https://www.apple.com/airpods-pro/"
             target="_blank" rel="noopener noreferrer">
            <span class="art-site__media">
              <span class="art-site__art art-site__art--scroll" aria-hidden="true"></span>
            </span>
            <span class="art-site__name">Apple</span>
            <span class="art-site__note">Scroll slowly. The product is revealed in steps — motion is doing the storytelling.</span>
            <span class="art-site__cta">Visit site <span aria-hidden="true">&rarr;</span></span>
          </a>

          <a class="art-site" href="https://linear.app"
             target="_blank" rel="noopener noreferrer">
            <span class="art-site__media">
              <span class="art-site__art art-site__art--sheen" aria-hidden="true"></span>
            </span>
            <span class="art-site__name">Linear</span>
            <span class="art-site__note">Hover anything. Every state change is eased, never instant — that's the whole personality.</span>
            <span class="art-site__cta">Visit site <span aria-hidden="true">&rarr;</span></span>
          </a>

          <a class="art-site" href="https://gsap.com/showcase/"
             target="_blank" rel="noopener noreferrer">
            <span class="art-site__media">
              <span class="art-site__art art-site__art--bars" aria-hidden="true">
                <i></i><i></i><i></i><i></i><i></i>
              </span>
            </span>
            <span class="art-site__name">GSAP Showcase</span>
            <span class="art-site__note">A curated gallery of sites built with the same tool described above.</span>
            <span class="art-site__cta">Visit site <span aria-hidden="true">&rarr;</span></span>
          </a>

        </div>

        <p class="art-showcase__foot">Opens in a new tab. Sites shown for reference &mdash; all trademarks belong to their owners.</p>
      </section>
      <?php endif; ?>

    </article>

  </div>

  <!-- =========================
       CTA
  ========================== -->
  <section class="art-cta" data-art-cta>
    <div class="art-cta__inner">
      <p class="art-cta__eyebrow">What&rsquo;s next</p>
      <h2 class="art-cta__title">Let&rsquo;s make your site move.</h2>
      <p class="art-cta__text">Motion, performance, and clarity &mdash; built into every project.</p>
      <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="art-cta__button">Start a project</a>
    </div>
  </section>

  <div class="art-foot">
    <a href="<?php echo esc_url(home_url('/insights/')); ?>" class="art-foot__link">
      <span aria-hidden="true">&larr;</span> Back to insights
    </a>
  </div>

  <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>
