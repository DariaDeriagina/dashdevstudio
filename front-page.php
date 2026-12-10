<?php
/**
 * Front Page Template
 * DashDev Studio
 */
get_header();
?>

<main id="home">

  <!-- =========================
    MARK: SPLASH SCREEN — ORB + TEXT + LINES
  ========================== -->
  <div class="dd-splash" id="splash">
    <svg class="dd-splash__lines" viewBox="0 0 1280 720" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <defs>
        <linearGradient id="splashGradient" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" style="stop-color:#ffb347;stop-opacity:1" />
          <stop offset="100%" style="stop-color:#b238ef;stop-opacity:1" />
        </linearGradient>
      </defs>
      <!-- Line 1: Top-left diagonal -->
      <line class="dd-splash__line dd-splash__line--1" x1="80" y1="120" x2="280" y2="80" />
      <!-- Line 2: Right side angled -->
      <line class="dd-splash__line dd-splash__line--2" x1="1000" y1="100" x2="1200" y2="280" />
      <!-- Line 3: Bottom-left long -->
      <line class="dd-splash__line dd-splash__line--3" x1="100" y1="620" x2="400" y2="580" />
      <!-- Line 4: Center diagonal -->
      <line class="dd-splash__line dd-splash__line--4" x1="500" y1="150" x2="750" y2="400" />
    </svg>

    <div class="dd-splash__content">
      <div class="dd-splash__orb-wrapper">
        <img
          src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/orb-yellow.png'); ?>"
          alt=""
          class="dd-splash__orb"
        />
      </div>

      <!-- Decorative splash: intentionally not an <h1> so the hero
           headline remains the page's single H1 for SEO. -->
      <p class="dd-splash__headline" aria-hidden="true">
        DashDev<span class="dd-splash__dot"></span>Studio
      </p>
      <p class="dd-splash__subtitle" aria-hidden="true">Clear, structured design</p>
    </div>
  </div>

  <!-- =========================
    MARK:   NAVIGATION
  ========================== -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">

      <a class="navbar-brand dashdev-logo-wrap" href="#home" aria-label="DashDev Studio">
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
          <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#projects">Work</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo esc_url(home_url('/insights/')); ?>">Insights</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>

    </div>
  </nav>

<!-- =========================
     MARK: HERO — TYPOGRAPHY FIRST
========================== -->
<section class="hero-section hero-statement" data-hero>

 <div class="background-blobs" aria-hidden="true">
    <span class="blob blob1"></span>
    <span class="blob blob2"></span>
    <span class="blob blob3"></span>
  </div>

  <div class="hero-container">

    <div class="hero-left">

      <h1 class="hero-headline">
        Built for UX<br>
        designed to work.
      </h1>

      <p class="hero-subheadline" data-scroll-reveal>
        Calm digital experiences for real users — web design, UX and branding, built on WordPress.
      </p>

    </div>

    <div class="dd-hero-3d" aria-hidden="true" data-dd-hero-objects>

  <div class="dd-3d-object dd-3d-object--orb">
    <img
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/orb-yellow.png'); ?>"
      alt=""
      class="dd-3d-img"
    >
  </div>

  <div class="dd-3d-object dd-3d-object--ring">
    <img
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/ring-purple.png'); ?>"
      alt=""
      class="dd-3d-img"
    >
  </div>

  <div class="dd-3d-object dd-3d-object--cube">
    <img
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/cube-blue.png'); ?>"
      alt=""
      class="dd-3d-img"
    >
  </div>

</div>

    <div class="hero-right lottie-wrapper" aria-hidden="true">
      <dotlottie-wc
        src="https://lottie.host/68b8a416-a3ed-4dbe-8c71-c15273079080/3p011c5K3T.lottie"
        autoplay
        loop
        style="width:420px;height:420px">
      </dotlottie-wc>
    </div>

  </div>
</section>


<!-- =========================
     MARK: VIDEO PROOF SECTION
========================== -->
<section class="video-scroll-section" data-video-section>

  <div class="video-sticky">

    <div class="dd-video-ambient" aria-hidden="true">

      <img
        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/orb-yellow.png'); ?>"
        alt=""
        class="dd-video-object dd-video-object--orb"
      >

      <img
        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/ring-purple.png'); ?>"
        alt=""
        class="dd-video-object dd-video-object--ring"
      >

      <img
        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/cube-blue.png'); ?>"
        alt=""
        class="dd-video-object dd-video-object--cube"
      >

    </div>
    
<div class="dd-video-label" aria-hidden="true">
  <span>Featured Reel</span>
  <strong>Design. Development. Digital clarity.</strong>
</div>
    <video
      class="video-proof"
      autoplay
      muted
      loop
      playsinline
    >
      <source
        src="<?php echo esc_url(get_template_directory_uri() . '/assets/video/dashdev-showreel.mp4'); ?>"
        type="video/mp4"
      >
    </video>

  </div>

</section>

  <!-- =========================
      MARK: SERVICES
  ========================== -->

<section id="services" class="dd-services" data-section>
  <div class="dd-services-ambient" aria-hidden="true">
  <img
    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/ring-purple.png'); ?>"
    alt=""
    class="dd-services-object dd-services-object--ring"
  >

  <img
    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/orb-yellow.png'); ?>"
    alt=""
    class="dd-services-object dd-services-object--orb"
  >
</div>
  <div class="dd-services__wrap">

    <header class="dd-services__header">
      <p class="dd-services__kicker">Services</p>
      <h2 class="dd-services__title">What DashDev Studio does</h2>
    </header>

    <div class="dd-services__grid">

      <!-- LEFT: list -->
      <ol class="dd-services__list" role="tablist" aria-label="Services list">
        <li class="dd-services__item" data-scroll-reveal>
          <button class="dd-services__tab is-active" type="button" role="tab" aria-selected="true" data-service="websites">
            <span class="dd-services__num">01</span>
            <span class="dd-services__name">Websites</span>
          </button>
        </li>

        <li class="dd-services__item" data-scroll-reveal>
          <button class="dd-services__tab" type="button" role="tab" aria-selected="false" data-service="uxui">
            <span class="dd-services__num">02</span>
            <span class="dd-services__name">UX / UI Design</span>
          </button>
        </li>

        <li class="dd-services__item" data-scroll-reveal>
          <button class="dd-services__tab" type="button" role="tab" aria-selected="false" data-service="wordpress">
            <span class="dd-services__num">03</span>
            <span class="dd-services__name">WordPress Development</span>
          </button>
        </li>

        <li class="dd-services__item">
          <button class="dd-services__tab" type="button" role="tab" aria-selected="false" data-service="support">
            <span class="dd-services__num">04</span>
            <span class="dd-services__name">Support & Improvements</span>
          </button>
        </li>
      </ol>

      <!-- RIGHT: details -->
      <div class="dd-services__panel">

        <!-- Websites -->
        <article class="dd-services__content is-active" data-content="websites" role="tabpanel">
          <div class="dd-services__chips" aria-label="Website types">
            <span class="dd-chip">Landing</span>
            <span class="dd-chip">Business Website</span>
            <span class="dd-chip">Portfolio</span>
            <span class="dd-chip">Small E-commerce</span>
          </div>

          <p class="dd-services__text">
            Clear, well-structured web design that explains your business and guides visitors to action.
          </p>

          <a class="dd-services__link" href="#projects">View website examples <span aria-hidden="true">→</span></a>
        </article>

        <!-- UX/UI -->
        <article class="dd-services__content" data-content="uxui" role="tabpanel" hidden>
          <div class="dd-services__chips" aria-label="UX/UI deliverables">
            <span class="dd-chip">Wireframes</span>
            <span class="dd-chip">Figma</span>
            <span class="dd-chip">User Flow</span>
            <span class="dd-chip">Prototypes</span>
          </div>

          <p class="dd-services__text">
            Thoughtful UX/UI and branding design focused on clarity, usability, and calm visuals — so your site feels easy and trustworthy.
          </p>

          <a class="dd-services__link" href="#projects">See design work <span aria-hidden="true">→</span></a>
        </article>

        <!-- WordPress -->
        <article class="dd-services__content" data-content="wordpress" role="tabpanel" hidden>
          <div class="dd-services__chips" aria-label="WordPress features">
            <span class="dd-chip">Custom Theme</span>
            <span class="dd-chip">Easy Editing</span>
            <span class="dd-chip">Performance</span>
            <span class="dd-chip">SEO-ready</span>
          </div>

          <p class="dd-services__text">
            Custom WordPress builds you can manage yourself — without breaking the structure.
          </p>

          <a class="dd-services__link" href="#contact">Ask a WordPress question <span aria-hidden="true">→</span></a>
        </article>

        <!-- Support -->
        <article class="dd-services__content" data-content="support" role="tabpanel" hidden>
          <div class="dd-services__chips" aria-label="Support items">
            <span class="dd-chip">Updates</span>
            <span class="dd-chip">Fixes</span>
            <span class="dd-chip">Content</span>
            <span class="dd-chip">Small Changes</span>
          </div>

          <p class="dd-services__text">
            Ongoing help after launch — to keep your site clean, fast, and up to date.
          </p>

          <a class="dd-services__link" href="#contact">Ask about support <span aria-hidden="true">→</span></a>
        </article>

      </div>
    </div>
  </div>
</section>

<!-- =========================
  MARK:    WORK 
========================== -->
<section id="projects" class="dd-work" data-section>
<div class="dd-work-ambient" aria-hidden="true">
  <img
    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/cube-blue.png'); ?>"
    alt=""
    class="dd-work-object dd-work-object--cube"
  >

  <img
    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/ring-purple.png'); ?>"
    alt=""
    class="dd-work-object dd-work-object--ring"
  >
</div>

  <div class="dd-work__wrap">

    <header class="dd-work__header">
      <p class="dd-work__kicker">Work</p>
      <h2 class="dd-work__title">Selected work</h2>
      <p class="dd-work__lead">
        A few real website projects built for small businesses.
      </p>
    </header>

    <div class="dd-work__grid">

      <!-- 01 -->
      <article class="dd-work__item">
        <span class="dd-work__index">01</span>

        <a class="dd-work__media" href="<?php echo esc_url(home_url('/case-study/the-lancer-method/')); ?>">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/work/lancer.jpg" alt="The Lancer Method website — service web design case study" loading="lazy" decoding="async">
        </a>

        <h3 class="dd-work__name">The Lancer Method</h3>
        <p class="dd-work__desc">
          Service website designed to clearly explain the offer and guide visitors.
        </p>
      </article>

      <!-- 02 -->
      <article class="dd-work__item">
        <span class="dd-work__index">02</span>

        <a class="dd-work__media" href="<?php echo esc_url(home_url('/case-study/knm-finance/')); ?>">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/work/knm.jpg" alt="KNM Finance website — financial services web design case study" loading="lazy" decoding="async">
        </a>

        <h3 class="dd-work__name">KNM Finance</h3>
        <p class="dd-work__desc">
          Trust-focused business website for financial services.
        </p>
      </article>

      <!-- 03 -->
      <article class="dd-work__item">
        <span class="dd-work__index">03</span>

        <a class="dd-work__media" href="<?php echo esc_url(home_url('/case-study/julia-avramidis/')); ?>">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/work/julia.jpg" alt="Julia Avramidis website — portfolio web design case study" loading="lazy" decoding="async">
        </a>

        <h3 class="dd-work__name">Julia Avramidis</h3>
        <p class="dd-work__desc">
          Content-led website presenting writing and projects clearly.
        </p>
      </article>

    </div>
  </div>
</section>

  <!-- =========================
       MARK: How it works
  ========================== -->
<section class="dd-process">
  <div class="dd-process-ambient" aria-hidden="true">
  <img
    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/orb-yellow.png'); ?>"
    alt=""
    class="dd-process-object dd-process-object--orb"
  >

  <img
    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/ring-purple.png'); ?>"
    alt=""
    class="dd-process-object dd-process-object--ring"
  >

  <img
    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3d-shapes/cube-blue.png'); ?>"
    alt=""
    class="dd-process-object dd-process-object--cube"
  >
</div>
  <div class="dd-process__wrap">

    <header class="dd-process__header" data-reveal>
      <p class="dd-process__kicker">How it works</p>
      <h2 class="dd-process__title">A simple, structured process.</h2>
    </header>

    <div class="dd-process__grid">
      <div class="dd-process__step" data-reveal>
        <span class="dd-process__num">01</span>
        <h3>Conversation</h3>
        <p>Getting to know your business, goals, and what you want the website to do.</p>
      </div>

      <div class="dd-process__step" data-reveal>
        <span class="dd-process__num">02</span>
        <h3>Structure</h3>
        <p>Shaping the content so visitors quickly understand who you are and what you offer.</p>
      </div>

      <div class="dd-process__step" data-reveal>
        <span class="dd-process__num">03</span>
        <h3>Design & build</h3>
        <p>Creating a clean website on WordPress that’s easy for you to use.</p>
      </div>

      <div class="dd-process__step" data-reveal>
        <span class="dd-process__num">04</span>
        <h3>Ongoing support</h3>
        <p>Helping you keep the website updated after launch.</p>
      </div>
    </div>

    <p class="dd-process__note" data-reveal>
      This usually starts with a short conversation.
    </p>

  </div>
</section>



<!-- =========================
     MARK: CONTACT
========================== -->
<section id="contact" class="dd-contact" data-section>
  <div class="dd-contact__wrap">

    <!-- HEADER -->
    <header class="dd-contact__header" data-scroll-reveal>
      <p class="dd-contact__kicker">Contact</p>
      <h2 class="dd-contact__title">Let’s talk about your website</h2>
      <p class="dd-contact__lead">
        A short conversation to understand your goals and see if we’re a good fit.
      </p>
    </header>

    <div class="dd-contact__grid">

      <!-- LEFT: CONTACT FORM (CF7) -->
      <div class="dd-contact__form reveal">

        <div class="dd-cf7">
          <?php echo do_shortcode('[contact-form-7 id="3177fea" title="Contact form 1"]'); ?>
        </div>

        <p class="dd-contact__note">
          This usually starts with a short conversation.
        </p>

      </div>

      <!-- RIGHT: THINKING CHIPS -->
      <aside class="dd-contact__chips reveal" aria-label="You might be thinking">

        <p class="dd-contact__chipsTitle">You might be thinking…</p>

        <div class="dd-chips" role="list">
          <button class="dd-chipBtn" type="button" data-chip="I need a website">
            I need a website
          </button>

          <button class="dd-chipBtn" type="button" data-chip="I have a business but no website">
            I have a business but no website
          </button>

          <button class="dd-chipBtn" type="button" data-chip="I don’t know where to start">
            I don’t know where to start
          </button>

          <button class="dd-chipBtn" type="button" data-chip="My current website feels outdated">
            My current website feels outdated
          </button>

          <button class="dd-chipBtn" type="button" data-chip="I want something clean and simple">
            I want something clean and simple
          </button>

          <button class="dd-chipBtn" type="button" data-chip="I need help structuring content">
            I need help structuring content
          </button>

          <button class="dd-chipBtn" type="button" data-chip="I’m not technical">
            I’m not technical
          </button>

          <button class="dd-chipBtn" type="button" data-chip="I just need someone to guide me">
            I just need someone to guide me
          </button>
        </div>

        <p class="dd-contact__chipsHint">
          Click one or more — it will be added to your message.
        </p>

      </aside>

    </div>
  </div>
</section>
<!-- =========================
     MARK: FAQ - CLAY STYLE
========================== -->
<section id="faq" class="dd-faq" data-section>
  <div class="dd-faq__container">
    <header class="dd-faq__header" data-scroll-reveal>
      <p class="dd-faq__kicker">FAQ</p>
      <h2 class="dd-faq__title">Questions?</h2>
    </header>

    <div class="dd-faq__grid">

      <div class="dd-faq__item" data-scroll-reveal>
        <button class="dd-faq__trigger" aria-expanded="false">
          <span class="dd-faq__question">How long does a website project typically take?</span>
          <span class="dd-faq__icon">+</span>
        </button>
        <div class="dd-faq__content">
          <p>Most projects take 6-12 weeks depending on complexity. Simpler sites might finish in 4 weeks, while custom solutions with many integrations could take 3-4 months. We'll provide a clear timeline during our initial conversation.</p>
        </div>
      </div>

      <div class="dd-faq__item" data-scroll-reveal>
        <button class="dd-faq__trigger" aria-expanded="false">
          <span class="dd-faq__question">Can I update content myself after launch?</span>
          <span class="dd-faq__icon">+</span>
        </button>
        <div class="dd-faq__content">
          <p>Absolutely! WordPress is built for content creators. We'll set up your site so you can easily update text, images, and pages yourself. We also provide training and documentation to get you comfortable with the platform.</p>
        </div>
      </div>

      <div class="dd-faq__item" data-scroll-reveal>
        <button class="dd-faq__trigger" aria-expanded="false">
          <span class="dd-faq__question">What makes your design approach different?</span>
          <span class="dd-faq__icon">+</span>
        </button>
        <div class="dd-faq__content">
          <p>We prioritize clarity and user experience over flashy trends. Every design decision is made with your visitors in mind — clear navigation, readable content, and a calm visual atmosphere that builds trust and guides action.</p>
        </div>
      </div>

      <div class="dd-faq__item" data-scroll-reveal>
        <button class="dd-faq__trigger" aria-expanded="false">
          <span class="dd-faq__question">Do you provide ongoing support after launch?</span>
          <span class="dd-faq__icon">+</span>
        </button>
        <div class="dd-faq__content">
          <p>Yes! We offer support packages for updates, maintenance, backups, and performance optimization. You can choose monthly support or book hours as needed. We keep your site secure, fast, and up to date.</p>
        </div>
      </div>

      <div class="dd-faq__item" data-scroll-reveal>
        <button class="dd-faq__trigger" aria-expanded="false">
          <span class="dd-faq__question">What's included in the UX/UI Design phase?</span>
          <span class="dd-faq__icon">+</span>
        </button>
        <div class="dd-faq__content">
          <p>We create wireframes to outline structure, build interactive prototypes in Figma for your feedback, design final high-fidelity mockups, and conduct user testing. You'll be involved throughout and can request revisions.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<a href="#contact" class="dd-global-cta">
  Need a website?
</a>

</main>

<?php get_footer(); ?>
