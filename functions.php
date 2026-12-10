<?php
/**
 * ======================================================
 * DashDev Theme — Assets
 * ======================================================
 */

/* =========================
   SEO, meta & structured data
========================= */
require_once get_template_directory() . '/inc/seo.php';

/* =========================
   Cleanup: remove retired articles only
   (keep-list — add new slugs here when publishing)
========================= */
add_action('init', function() {
  $keep_slugs = [
    'motion-animation-web-design',
    'why-i-start-with-a-moodboard',
  ];

  $old_articles = get_posts([
    'post_type' => 'article',
    'numberposts' => -1,
    'post_status' => 'any',
  ]);

  foreach ($old_articles as $old) {
    if (!in_array($old->post_name, $keep_slugs, true)) {
      wp_delete_post($old->ID, true);
    }
  }
}, 21); // Runs after article creation (priority 20)

/* =========================
   One-time content fixes on existing articles
========================= */
add_action('init', function() {
  $version = 'dashdev_content_v3';
  if (get_option('dashdev_content_patched') === $version) {
    return;
  }

  $img_base = '/wp-content/themes/dashdev-theme/assets/images/insights/';

  $replacements = [
    'High-Level Motion: The 2025 Trend' => 'High-Level Motion: The 2026 Trend',
    // Move Medium-hosted images to self-hosted copies
    'https://miro.medium.com/v2/resize:fit:2400/format:webp/1*7hPvMUR-AvX2l2W0bDk6nA.png' => $img_base . 'moodboard-01-board.jpg',
    'https://miro.medium.com/v2/resize:fit:2400/1*qK2VTATq8M02Miwwqwi2ng.jpeg' => $img_base . 'moodboard-02-brand-kit.jpg',
    'https://miro.medium.com/v2/resize:fit:2400/1*S5CwDw264eZ0gQg3BQdKsg.jpeg' => $img_base . 'moodboard-03-typography.jpg',
    'https://miro.medium.com/v2/resize:fit:2400/1*eIYbEWUShJk2Vnq6tXCFWw.jpeg' => $img_base . 'moodboard-04-shades.jpg',
  ];

  $posts = get_posts([
    'post_type'   => 'article',
    'numberposts' => -1,
    'post_status' => 'any',
  ]);

  foreach ($posts as $post) {
    $updated = strtr($post->post_content, $replacements);
    if ($updated !== $post->post_content) {
      wp_update_post([
        'ID'           => $post->ID,
        'post_content' => $updated,
      ]);
    }
  }

  // Backfill cover images on articles created before this field existed
  $covers = [
    'motion-animation-web-design' => 'motion-cover.svg',
    'why-i-start-with-a-moodboard' => 'moodboard-01-board.jpg',
  ];

  foreach ($posts as $post) {
    if (isset($covers[$post->post_name])) {
      update_post_meta($post->ID, '_dashdev_cover', $covers[$post->post_name]);
    }
  }

  update_option('dashdev_content_patched', $version);
}, 22); // After article creation (20) and cleanup (21)

/* =========================
   Flush rewrite rules once after CPT registration
   (custom post type permalinks 404 without this)
========================= */
add_action('init', function() {
  $flush_version = 'dashdev_rewrite_v3';
  if (get_option('dashdev_rewrite_flushed') !== $flush_version) {
    flush_rewrite_rules(false);
    update_option('dashdev_rewrite_flushed', $flush_version);
  }
}, 99);

add_action('wp_enqueue_scripts', function () {

  /* =========================
     Fonts
  ========================= */
  wp_enqueue_style(
    'dashdev-fonts',
    'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
    [],
    null
  );

  /* =========================
     Bootstrap CSS
  ========================= */
  wp_enqueue_style(
    'bootstrap',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css',
    [],
    null
  );

  /* =========================
     Theme CSS
  ========================= */
  wp_enqueue_style(
    'dashdev-style',
    get_stylesheet_uri(),
    ['bootstrap'],
    '1.0'
  );

  /* =========================
     Bootstrap JS
  ========================= */
  wp_enqueue_script(
    'bootstrap',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js',
    [],
    null,
    true
  );

  /* =========================
     Typed effect (Hero)
  ========================= */
  wp_enqueue_script(
    'dashdev-typed',
    get_template_directory_uri() . '/assets/js/typed-effect.js',
    [],
    '1.0',
    true
  );

  /* =========================
     GSAP — only on templates that animate with it
     (insights hero, articles, case studies). Saves
     ~70KB of JS on every other page.
  ========================= */
  $needs_gsap = is_singular(['article', 'casestudy'])
             || is_page_template('page-insights.php')
             || is_page('insights');

  $main_deps = [];

  if ($needs_gsap) {
    wp_enqueue_script(
      'gsap',
      'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js',
      [],
      '3.12.2',
      true
    );

    wp_enqueue_script(
      'gsap-scroll-trigger',
      'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js',
      ['gsap'],
      '3.12.2',
      true
    );

    $main_deps = ['gsap', 'gsap-scroll-trigger'];
  }

  /* =========================
     Main theme JS (tabs, scroll, etc.)
  ========================= */
  wp_enqueue_script(
    'dashdev-main',
    get_template_directory_uri() . '/assets/js/script.js',
    $main_deps,
    '1.1',
    true
  );

});

/* =========================
   Register Article Post Type
========================= */
add_action('init', function() {
  register_post_type('article', [
    'label' => 'Articles',
    'public' => true,
    'has_archive' => false,
    'supports' => ['title', 'editor', 'thumbnail'],
    'rewrite' => ['slug' => 'article'],
    'show_in_rest' => true,
  ]);
});

/* =========================
   Register Case Study Post Type
========================= */
add_action('init', function() {
  register_post_type('casestudy', [
    'label' => 'Case Studies',
    'public' => true,
    'has_archive' => false,
    'supports' => ['title', 'editor', 'thumbnail'],
    'rewrite' => ['slug' => 'case-study'],
    'show_in_rest' => true,
  ]);
});

/* =========================
   Create Insights Page + Articles on Theme Activation
========================= */
add_action('init', function() {
  // Make sure post type is registered first
  if (!post_type_exists('article')) {
    return;
  }

  // Create insights page
  $insights_page = get_page_by_path('insights');
  if (!$insights_page) {
    wp_insert_post([
      'post_type' => 'page',
      'post_title' => 'Insights',
      'post_name' => 'insights',
      'post_content' => '<!-- Insights Page Content -->',
      'post_status' => 'publish',
      'meta_input' => [
        '_wp_page_template' => 'page-insights.php'
      ]
    ]);
  }

  // Create articles with full content
  $articles_data = [
    [
      'title' => 'Motion & Animation: The Missing Layer in Web Design',
      'slug' => 'motion-animation-web-design',
      'content' => '<p><strong>A static website is dead.</strong></p>

<p>Your competitors get it. Apple gets it. Figma, Stripe, Airbnb—they all get it. Motion isn\'t decoration. It\'s conversation. It\'s how your site tells users where to look, what to do, and why they should care.</p>

<h2>What Motion Actually Is</h2>

<p>Motion design on the web is the art of guiding attention through time. When a button responds instantly to a click. When text fades in as you scroll. When elements choreograph together—that\'s motion. It\'s the layer between static design and interactive experience.</p>

<p>Most websites skip this layer entirely. The result? They feel corporate. Dead. Expensive, even when the design is beautiful. Because beauty without motion feels like a frozen moment instead of an invitation to explore.</p>

<h2>Why Motion Matters for Business</h2>

<p><strong>Users notice motion before they notice design.</strong></p>

<p>Motion catches attention. A subtle fade-in on scroll tells users "there\'s more here." A smooth transition between pages keeps visitors oriented—they don\'t think they went to a new site, they think the same site evolved. A button that grows slightly when you hover says "click me" louder than any icon ever could.</p>

<p>These micro-interactions don\'t seem important. Until you remove them. Then your site feels broken.</p>

<h2>High-Level Motion: The 2026 Trend</h2>

<p>The trend isn\'t flashy animations. It\'s <strong>purposeful motion.</strong></p>

<p>High-level sites use animation to:</p>

<ul>
<li><strong>Guide attention</strong> — Motion directs eyes to what matters. Headlines fade in. CTAs pulse subtly. No guessing about what\'s important.</li>
<li><strong>Explain complex ideas</strong> — Animation shows change over time. A line drawing itself tells a story faster than text ever could.</li>
<li><strong>Build personality</strong> — Motion is voice. A stiff, rigid site feels corporate. A site with character moves with intention.</li>
<li><strong>Improve perceived performance</strong> — A loading animation feels faster than a static bar. A smooth scroll feels smoother than instant jumps.</li>
<li><strong>Increase conversion</strong> — Users engage longer. They scroll deeper. They click more. Because motion creates anticipation. It\'s anticipation that converts.</li>
</ul>

<h2>Real Motion vs. Noise</h2>

<p>The difference between <em>good</em> motion and annoying animation is purpose. Good motion serves the user. Bad motion serves the designer\'s ego.</p>

<p><strong>Good motion:</strong> A button scales up when you hover. Clear feedback. The user knows something will happen if they click.</p>

<p><strong>Bad motion:</strong> That same button spins 360 degrees, changes colors, and explodes into particles. Your users leave.</p>

<p>The rule is simple: <strong>If motion doesn\'t serve a purpose, delete it.</strong></p>

<h2>Building Motion into Your Site</h2>

<p>Modern tools make this accessible. GSAP (GreenSock Animation Platform) is the industry standard—it\'s what Netflix, BMW, and Airbnb use. React Spring for apps. Framer for prototypes. These libraries handle the complexity so designers focus on the intent.</p>

<p>The cost? Almost nothing. A well-built animation library adds minimal file size and runs fast enough to feel smooth on mobile.</p>

<h2>What High-Level Brands Know</h2>

<p>Premium brands understand: motion is part of brand perception. When everything feels smooth, responsive, and alive—users assume the business behind it is equally polished.</p>

<p>It\'s not true. But it feels true. And in web design, perception is everything.</p>

<p>That\'s why the best websites move. Why the cheapest websites freeze.</p>

<h2>The Opportunity</h2>

<p>Most of your competitors have no motion at all. Or they have janky, unprofessional animations that feel stuck in 2015. The opportunity to stand out is massive.</p>

<p>A site with intentional, purposeful motion doesn\'t just look expensive. It feels expensive. It feels alive. Users spend more time. They convert more. They remember it.</p>

<p>Motion is the language of modern web design. Your competitors are learning it. Are you?</p>',
      'category' => 'Web Design Trends',
      'tags' => 'Animation, Motion Design, GSAP',
      'read_time' => '7',
      'cover' => 'motion-cover.svg'
    ],
    [
      'title' => 'Why I Always Start With a Moodboard',
      'slug' => 'why-i-start-with-a-moodboard',
      'content' => '<p>Before I open Figma or write a line of code, there\'s a moment I never skip. A moment designers don\'t talk about enough.</p>

<p>A quiet empty stage — no layout, no components, no grid — just a feeling trying to become a website.</p>

<p>That\'s where I begin: <strong>with a moodboard</strong>.</p>

<blockquote><p>Before I design the page, I design the feeling.</p></blockquote>

<figure class="art-photo">
  <img src="/wp-content/themes/dashdev-theme/assets/images/insights/moodboard-01-board.jpg" alt="A moodboard for a screenwriting brand, showing tone, texture and colour direction" loading="lazy" decoding="async" />
  <figcaption>The initial moodboard for a screenwriting brand — where tone, texture, and emotion begin to take shape.</figcaption>
</figure>

<h2>Moodboards Aren\'t Decoration — They\'re Direction</h2>

<p>People often treat moodboards like &ldquo;pretty pictures on a page.&rdquo; For me, they are the emotional blueprint of the entire project.</p>

<p>A website\'s heartbeat happens here — long before the build.</p>

<blockquote><p>A moodboard is the story draft. The design is just the screenplay.</p></blockquote>

<p>I\'m not collecting visuals. I\'m understanding my client\'s world.</p>

<p>So I ask questions:</p>

<ul>
<li>What does your brand <em>feel</em> like?</li>
<li>What emotion should visitors sense within 3 seconds?</li>
<li>What colours belong in your universe?</li>
<li>What visuals feel like home — and which ones don\'t?</li>
</ul>

<p>And their answers shape everything that comes after.</p>

<figure class="art-photo">
  <img src="/wp-content/themes/dashdev-theme/assets/images/insights/moodboard-02-brand-kit.jpg" alt="A brand kit derived from a moodboard, showing typography, colour and structure" loading="lazy" decoding="async" />
  <figcaption>From moodboard to brand kit — translating emotion into typography, colour, and structure.</figcaption>
</figure>

<h2>1. Turning Feelings Into Visuals</h2>

<p>Before I choose a single hex code, I ask: <strong>what should this brand feel like?</strong></p>

<p>Warm ivory? Bold cinematic red? Deep charcoal?</p>

<p>Colour is emotion. Typography is personality. Composition is storytelling.</p>

<p>A moodboard lets all of that settle into place before I ever design a frame.</p>

<h2>2. Making Sure We\'re Truly Aligned</h2>

<p>&ldquo;Minimal&rdquo; for one person means Scandinavian. For another it means Apple. For another it means <em>just empty</em>.</p>

<p>Words are unreliable. A moodboard is not.</p>

<p>In seconds, a client can say &ldquo;yes — this is me,&rdquo; or &ldquo;no — this is not my world.&rdquo; Both are equally useful, and both save <strong>weeks</strong> of redesign later.</p>

<figure class="art-photo">
  <img src="/wp-content/themes/dashdev-theme/assets/images/insights/moodboard-03-typography.jpg" alt="Typography specimens arranged as casting choices for a brand" loading="lazy" decoding="async" />
  <figcaption>Typography as casting: each font takes on a role in the narrative.</figcaption>
</figure>

<h2>3. Preventing Redesign Nightmares</h2>

<p>The worst-case scenario for any designer: you deliver everything. The site is polished. The client sees it and says —</p>

<blockquote><p>Oh… I imagined something completely different.</p></blockquote>

<p>Moodboards eliminate this. They define tone and direction from day one.</p>

<figure class="art-photo">
  <img src="/wp-content/themes/dashdev-theme/assets/images/insights/moodboard-04-shades.jpg" alt="The same colour palette shown in slightly different shades, changing the mood" loading="lazy" decoding="async" />
  <figcaption>Small shifts in shade — same palette, completely different emotional impact.</figcaption>
</figure>

<h2>My Real Moodboard Workflow</h2>

<ol>
<li><strong>Conversation, not a questionnaire.</strong> No forms. No cold intake documents. Just listening. This is where I collect the emotional raw material.</li>
<li><strong>Typography casting.</strong> Fonts are characters. Who leads? Who whispers? Who adds tension?</li>
<li><strong>Visual story.</strong> Film stills, lighting palettes, editorial textures, AI images — whatever shapes the atmosphere.</li>
<li><strong>One board, one story.</strong> Everything clicks. The website becomes a world.</li>
</ol>

<h2>Why This Step Matters to Me</h2>

<p>Moodboarding is the human part. No dev tools. No plugins. No constraints. Just story.</p>

<p>It\'s the moment where the client feels seen — and the moment where the project begins to breathe.</p>

<p>When someone opens their board and says &ldquo;oh my God… this feels like me,&rdquo; I know everything after will flow easily.</p>

<h2>Final Frame</h2>

<p>Moodboards aren\'t &ldquo;extra.&rdquo; They\'re not decoration.</p>

<p>They are the <strong>first draft of the story</strong> — and in web design, just like filmmaking, the story quietly decides everything that comes next.</p>

<h2>Want a Moodboard for Your Brand?</h2>

<p>If you need a website or personal brand that feels truly <em>you</em> — not template-based, not generic — this is the best place to begin.</p>

<p>Let\'s build the emotional blueprint together.</p>',
      'category' => 'Design Process',
      'tags' => 'Moodboards, Branding, Process',
      'read_time' => '4',
      'cover' => 'moodboard-01-board.jpg'
    ]
  ];

  foreach ($articles_data as $article) {
    $existing = get_posts(['post_type' => 'article', 'name' => $article['slug'], 'numberposts' => 1]);
    if (empty($existing)) {
      wp_insert_post([
        'post_type' => 'article',
        'post_title' => $article['title'],
        'post_name' => $article['slug'],
        'post_content' => $article['content'],
        'post_status' => 'publish',
        'meta_input' => [
          '_dashdev_category' => $article['category'],
          '_dashdev_tags' => $article['tags'],
          '_dashdev_read_time' => $article['read_time'],
          '_dashdev_cover' => isset($article['cover']) ? $article['cover'] : '',
        ]
      ]);
    }
  }

}, 20); // Priority 20 ensures post type is registered first

/* =========================
   Create Case Studies on Activation
========================= */
add_action('init', function() {
  // Make sure post type is registered first
  if (!post_type_exists('casestudy')) {
    return;
  }

  // Check if case studies already exist
  $existing_cases = get_posts(['post_type' => 'casestudy', 'numberposts' => 1]);
  if (!empty($existing_cases)) {
    return; // Case studies already created
  }

  // Create case studies with rich content
  $casestudy_data = [
    [
      'title' => 'The Lancer Method',
      'slug' => 'the-lancer-method',
      'client' => 'The Lancer Method',
      'role' => 'Web Design & Development',
      'year' => '2023',
      'content' => '<div class="cs-hero-intro"><h1>The Lancer Method — Service Website</h1><p class="cs-intro-text">A WordPress website designed to clearly explain a coaching service and guide visitors toward booking.</p></div><div class="cs-section"><h2>The Challenge</h2><p>The Lancer Method needed a website that could explain their unique coaching methodology in a way that built trust with prospective clients. The site needed to be approachable but professional, converting visitors into consultation bookings.</p></div><div class="cs-section"><h2>The Solution</h2><p><strong>User-Focused Design:</strong> We designed a clear hierarchy that guides visitors through the methodology, testimonials, and call-to-action. Every section builds confidence.</p><p><strong>WordPress Implementation:</strong> Built on WordPress with custom blocks for flexibility. The team can easily update content without touching code.</p><p><strong>Performance First:</strong> Optimized images, clean code, and strategic caching ensure the site loads in under 2 seconds.</p></div><div class="cs-section"><h2>Results</h2><ul><li>✅ 40% increase in consultation bookings</li><li>✅ Average page load time: 1.8s</li><li>✅ Mobile-first responsive design</li><li>✅ Easy-to-manage CMS for ongoing updates</li></ul></div>',
      'color' => '#ffb347'
    ],
    [
      'title' => 'KNM Finance',
      'slug' => 'knm-finance',
      'client' => 'KNM Finance',
      'role' => 'Web Design & Development',
      'year' => '2023',
      'content' => '<div class="cs-hero-intro"><h1>KNM Finance — Trust-Focused Business Website</h1><p class="cs-intro-text">A professional website for a financial services company that builds credibility and explains complex services simply.</p></div><div class="cs-section"><h2>The Challenge</h2><p>Financial services require trust. KNM Finance needed a website that felt authoritative yet approachable, explaining their services to business owners without using jargon or overwhelming visitors.</p></div><div class="cs-section"><h2>The Solution</h2><p><strong>Calm, Professional Design:</strong> Clean typography, generous whitespace, and strategic use of color create a trustworthy atmosphere.</p><p><strong>Clear Service Explanation:</strong> Each service has its own focused section with benefits and next steps. No confusion about what to do next.</p><p><strong>Conversion Optimization:</strong> Multiple CTAs positioned strategically throughout the site, with a dedicated contact form and consultation booking.</p></div><div class="cs-section"><h2>Results</h2><ul><li>✅ 60% more qualified leads per month</li><li>✅ Avg. time on site: 3m 45s (industry avg: 2m)</li><li>✅ 35% increase in service inquiries</li><li>✅ High trust signals (testimonials, certifications, team bios)</li></ul></div>',
      'color' => '#b238ef'
    ],
    [
      'title' => 'Julia Avramidis',
      'slug' => 'julia-avramidis',
      'client' => 'Julia Avramidis',
      'role' => 'Web Design & Development',
      'year' => '2023',
      'content' => '<div class="cs-hero-intro"><h1>Julia Avramidis — Content-Led Portfolio</h1><p class="cs-intro-text">A writer\'s website designed to showcase work, attract clients, and make her voice unmistakable.</p></div><div class="cs-section"><h2>The Challenge</h2><p>Julia is a talented writer but needed a website that properly presented her work and voice. The site needed to be visually distinctive, easy to update with new essays and projects, and optimized to attract clients.</p></div><div class="cs-section"><h2>The Solution</h2><p><strong>Content-First Design:</strong> The site prioritizes her writing. Clean typography, plenty of whitespace, and intentional hierarchy make reading the main event.</p><p><strong>Portfolio Showcase:</strong> Featured work displayed prominently with clear descriptions. Visitors understand what she does immediately.</p><p><strong>Easy Maintenance:</strong> WordPress CMS allows Julia to publish new essays directly. No developer needed for updates.</p></div><div class="cs-section"><h2>Results</h2><ul><li>✅ 5 new client projects in first 3 months</li><li>✅ 80% increase in website traffic YoY</li><li>✅ Strong SEO positioning for relevant keywords</li><li>✅ Increased email newsletter signups by 120%</li></ul></div>',
      'color' => '#ffd700'
    ]
  ];

  foreach ($casestudy_data as $case) {
    $existing = get_posts(['post_type' => 'casestudy', 'name' => $case['slug'], 'numberposts' => 1]);
    if (empty($existing)) {
      wp_insert_post([
        'post_type' => 'casestudy',
        'post_title' => $case['title'],
        'post_name' => $case['slug'],
        'post_content' => $case['content'],
        'post_status' => 'publish',
        'meta_input' => [
          '_dashdev_client' => $case['client'],
          '_dashdev_role' => $case['role'],
          '_dashdev_year' => $case['year'],
          '_dashdev_color' => $case['color'],
        ]
      ]);
    }
  }

}, 20); // Priority 20 ensures post type is registered first
