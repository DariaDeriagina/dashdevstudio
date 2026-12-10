<?php
/**
 * ======================================================
 * DashDev Theme — SEO, Meta & Structured Data
 * ======================================================
 * Self-contained SEO layer: no plugin required.
 * If an SEO plugin (Yoast / RankMath / SEOPress) is ever
 * installed, this file steps aside automatically.
 */

if (!defined('ABSPATH')) {
  exit;
}

/* =========================================================
   0. Detect a conflicting SEO plugin
========================================================= */
function dashdev_seo_plugin_active() {
  return defined('WPSEO_VERSION')          // Yoast
      || defined('RANK_MATH_VERSION')      // Rank Math
      || defined('SEOPRESS_VERSION')       // SEOPress
      || class_exists('All_in_One_SEO_Pack');
}

/* =========================================================
   1. Theme supports
========================================================= */
add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('automatic-feed-links');
  add_theme_support('html5', [
    'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
  ]);

  register_nav_menus([
    'primary' => __('Primary Menu', 'dashdev'),
  ]);
});

/* Cleaner <title> separator + fallback tagline */
add_filter('document_title_separator', function () {
  return '|';
});

add_filter('document_title_parts', function ($parts) {
  if (is_front_page()) {
    // Front page title is the studio's main keyword line
    $parts['title'] = 'DashDev Studio';
    $parts['tagline'] = 'Web Design & Development for Small Business';
  }
  return $parts;
});

/* =========================================================
   2. Site-wide SEO defaults
========================================================= */
function dashdev_seo_defaults() {
  return [
    'name'        => 'DashDev Studio',
    'description' => 'DashDev Studio designs and builds fast, clear, UX-led websites on WordPress — web design, UX/UI and branding for small businesses and creatives.',
    'locale'      => get_locale() ?: 'en_US',
    'twitter'     => '', // add @handle if you make one
    'email'       => 'hello@dashdev.studio',
    'area'        => 'Canada',
  ];
}

/* Default social share image.
   Must be JPG/PNG — Facebook, LinkedIn, X and iMessage
   do NOT render SVG share images. */
function dashdev_default_share_image() {
  return get_template_directory_uri() . '/assets/images/share/og-default.png';
}

/* Reject share images social platforms can't render */
function dashdev_valid_share_image($url) {
  if (!$url) {
    return false;
  }
  $ext = strtolower(pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));
  return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
}

/* =========================================================
   Robots directives (single source of truth)
========================================================= */
add_filter('wp_robots', function ($robots) {
  if (dashdev_seo_plugin_active()) {
    return $robots;
  }

  if (is_search() || is_404()) {
    $robots['noindex'] = true;
    $robots['follow']  = true;
    unset($robots['index']);
    return $robots;
  }

  // NOTE: values must be STRINGS. WordPress's wp_robots_to_string()
  // only emits "key:value" for strings; a non-string truthy value
  // renders as a bare directive (e.g. "max-snippet" with no "-1").
  $robots['index']              = true;
  $robots['follow']             = true;
  $robots['max-image-preview']  = 'large';
  $robots['max-snippet']        = '-1';
  $robots['max-video-preview']  = '-1';

  return $robots;
});

/* =========================================================
   3. Build the description for the current view
========================================================= */
function dashdev_meta_description() {
  $defaults = dashdev_seo_defaults();

  if (is_front_page()) {
    return $defaults['description'];
  }

  if (is_singular()) {
    $post = get_queried_object();

    // Prefer a hand-written excerpt
    if (!empty($post->post_excerpt)) {
      return wp_strip_all_tags($post->post_excerpt);
    }

    // Otherwise derive from content
    $content = wp_strip_all_tags(strip_shortcodes($post->post_content));
    $content = preg_replace('/\s+/', ' ', $content);

    if ($content) {
      return rtrim(mb_substr($content, 0, 155), " \t\n\r\0\x0B.,;:") . '…';
    }
  }

  if (is_post_type_archive('article') || is_page('insights')) {
    return 'Insights on web design, UX, motion and building websites that work — from DashDev Studio.';
  }

  if (is_search()) {
    return 'Search results on ' . $defaults['name'] . '.';
  }

  if (is_404()) {
    return 'That page could not be found. Explore DashDev Studio’s work, services and insights instead.';
  }

  return $defaults['description'];
}

/* Canonical URL for the current view */
function dashdev_canonical_url() {
  if (is_front_page()) {
    return home_url('/');
  }
  if (is_singular()) {
    return get_permalink();
  }
  if (is_page()) {
    return get_permalink();
  }
  return home_url(add_query_arg([], $GLOBALS['wp']->request ? $GLOBALS['wp']->request . '/' : ''));
}

/* Share image for the current view */
function dashdev_share_image() {
  if (is_singular()) {
    $id = get_queried_object_id();

    if (has_post_thumbnail($id)) {
      $url = get_the_post_thumbnail_url($id, 'full');
      if (dashdev_valid_share_image($url)) {
        return $url;
      }
    }

    $cover = get_post_meta($id, '_dashdev_cover', true);
    if ($cover) {
      $url = get_template_directory_uri() . '/assets/images/insights/' . $cover;
      if (dashdev_valid_share_image($url)) {
        return $url;
      }
    }

    // First image in the content
    $content = get_post_field('post_content', $id);
    if ($content && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $m)) {
      if (dashdev_valid_share_image($m[1])) {
        return $m[1];
      }
    }
  }

  return dashdev_default_share_image();
}

/* =========================================================
   4. Output meta tags
========================================================= */
add_action('wp_head', function () {
  if (dashdev_seo_plugin_active()) {
    return; // let the plugin own this
  }

  $defaults    = dashdev_seo_defaults();
  $description = dashdev_meta_description();
  $canonical   = dashdev_canonical_url();
  $image       = dashdev_share_image();
  $title       = wp_get_document_title();
  $is_article  = is_singular(['article', 'casestudy', 'post']);

  echo "\n<!-- DashDev SEO -->\n";

  printf('<meta name="description" content="%s" />' . "\n", esc_attr($description));
  printf('<link rel="canonical" href="%s" />' . "\n", esc_url($canonical));

  // (robots directives are handled via the wp_robots filter below,
  //  so we don't emit a second, conflicting <meta name="robots">)

  // Open Graph
  printf('<meta property="og:type" content="%s" />' . "\n", $is_article ? 'article' : 'website');
  printf('<meta property="og:title" content="%s" />' . "\n", esc_attr($title));
  printf('<meta property="og:description" content="%s" />' . "\n", esc_attr($description));
  printf('<meta property="og:url" content="%s" />' . "\n", esc_url($canonical));
  printf('<meta property="og:site_name" content="%s" />' . "\n", esc_attr($defaults['name']));
  printf('<meta property="og:locale" content="%s" />' . "\n", esc_attr($defaults['locale']));
  printf('<meta property="og:image" content="%s" />' . "\n", esc_url($image));
  echo '<meta property="og:image:width" content="1200" />' . "\n";
  echo '<meta property="og:image:height" content="630" />' . "\n";
  printf('<meta property="og:image:alt" content="%s" />' . "\n", esc_attr($title));

  if ($is_article) {
    printf('<meta property="article:published_time" content="%s" />' . "\n", esc_attr(get_the_date('c')));
    printf('<meta property="article:modified_time" content="%s" />' . "\n", esc_attr(get_the_modified_date('c')));
    $cat = get_post_meta(get_queried_object_id(), '_dashdev_category', true);
    if ($cat) {
      printf('<meta property="article:section" content="%s" />' . "\n", esc_attr($cat));
    }
    $tags = get_post_meta(get_queried_object_id(), '_dashdev_tags', true);
    if ($tags) {
      foreach (array_map('trim', explode(',', $tags)) as $tag) {
        printf('<meta property="article:tag" content="%s" />' . "\n", esc_attr($tag));
      }
    }
  }

  // Twitter
  echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
  printf('<meta name="twitter:title" content="%s" />' . "\n", esc_attr($title));
  printf('<meta name="twitter:description" content="%s" />' . "\n", esc_attr($description));
  printf('<meta name="twitter:image" content="%s" />' . "\n", esc_url($image));
  if (!empty($defaults['twitter'])) {
    printf('<meta name="twitter:site" content="%s" />' . "\n", esc_attr($defaults['twitter']));
  }

  echo '<meta name="theme-color" content="#0b0b0d" />' . "\n";
  echo '<!-- /DashDev SEO -->' . "\n\n";
}, 1);

/* =========================================================
   5. Structured data (JSON-LD)
========================================================= */
add_action('wp_head', function () {
  if (dashdev_seo_plugin_active()) {
    return;
  }

  $defaults = dashdev_seo_defaults();
  $home     = home_url('/');
  $logo     = get_template_directory_uri() . '/assets/images/3d-shapes/orb-yellow.png';
  $graph    = [];

  /* --- The studio itself --- */
  $graph[] = [
    '@type'       => 'ProfessionalService',
    '@id'         => $home . '#studio',
    'name'        => $defaults['name'],
    'description' => $defaults['description'],
    'url'         => $home,
    'email'       => $defaults['email'],
    'image'       => $logo,
    'logo'        => $logo,
    'priceRange'  => '$$',
    'areaServed'  => ['@type' => 'Place', 'name' => 'Worldwide'],
    'address'     => [
      '@type'          => 'PostalAddress',
      'addressCountry' => 'CA',
    ],
    'knowsAbout'  => [
      'Web Design', 'Web Development', 'UX Design', 'UI Design',
      'Branding', 'WordPress Development', 'Motion Design',
      'Website Performance', 'Design Systems',
    ],
    'makesOffer' => [
      [
        '@type' => 'Offer',
        'itemOffered' => ['@type' => 'Service', 'name' => 'Web Design'],
      ],
      [
        '@type' => 'Offer',
        'itemOffered' => ['@type' => 'Service', 'name' => 'UX/UI Design'],
      ],
      [
        '@type' => 'Offer',
        'itemOffered' => ['@type' => 'Service', 'name' => 'WordPress Development'],
      ],
      [
        '@type' => 'Offer',
        'itemOffered' => ['@type' => 'Service', 'name' => 'Branding'],
      ],
    ],
  ];

  /* --- The website --- */
  $graph[] = [
    '@type'     => 'WebSite',
    '@id'       => $home . '#website',
    'url'       => $home,
    'name'      => $defaults['name'],
    'publisher' => ['@id' => $home . '#studio'],
    'inLanguage' => 'en',
  ];

  /* --- Articles & case studies --- */
  if (is_singular(['article', 'casestudy', 'post'])) {
    $id = get_queried_object_id();

    $graph[] = [
      '@type'            => is_singular('casestudy') ? 'CreativeWork' : 'BlogPosting',
      '@id'              => get_permalink($id) . '#content',
      'headline'         => get_the_title($id),
      'description'      => dashdev_meta_description(),
      'image'            => dashdev_share_image(),
      'datePublished'    => get_the_date('c', $id),
      'dateModified'     => get_the_modified_date('c', $id),
      'author'           => [
        '@type' => 'Person',
        'name'  => 'Dasha Deriagina',
        'url'   => $home,
      ],
      'publisher'        => ['@id' => $home . '#studio'],
      'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => get_permalink($id)],
      'isPartOf'         => ['@id' => $home . '#website'],
    ];

    /* Breadcrumbs */
    $graph[] = [
      '@type' => 'BreadcrumbList',
      '@id'   => get_permalink($id) . '#breadcrumb',
      'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insights', 'item' => home_url('/insights/')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => get_the_title($id)],
      ],
    ];
  }

  /* --- FAQ rich results (front page) --- */
  if (is_front_page()) {
    $faqs = dashdev_get_faqs();
    if (!empty($faqs)) {
      $entities = [];
      foreach ($faqs as $faq) {
        $entities[] = [
          '@type' => 'Question',
          'name'  => $faq['q'],
          'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
        ];
      }
      $graph[] = [
        '@type'      => 'FAQPage',
        '@id'        => $home . '#faq',
        'mainEntity' => $entities,
      ];
    }
  }

  $payload = ['@context' => 'https://schema.org', '@graph' => $graph];

  echo '<script type="application/ld+json">'
     . wp_json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
     . '</script>' . "\n";
}, 2);

/* =========================================================
   6. FAQ source — keep in sync with the front page markup
========================================================= */
function dashdev_get_faqs() {
  return [
    [
      'q' => 'What does DashDev Studio do?',
      'a' => 'DashDev Studio designs and builds custom websites on WordPress — combining UX strategy, UI design, branding and hand-coded front-end development.',
    ],
    [
      'q' => 'How long does a website take?',
      'a' => 'Most projects run four to eight weeks depending on scope. That covers discovery, moodboarding, design, build and launch.',
    ],
    [
      'q' => 'Do you work with small businesses?',
      'a' => 'Yes. Most clients are small businesses, founders and creatives who need a clear, professional site rather than a template.',
    ],
    [
      'q' => 'Will I be able to update the site myself?',
      'a' => 'Yes. Sites are built on WordPress with editable content areas, so you can update text and images without a developer.',
    ],
    [
      'q' => 'Do you design as well as develop?',
      'a' => 'Both. Every project starts with a moodboard and design phase, then moves into clean custom code — no page builders.',
    ],
  ];
}

/* =========================================================
   7. Sitemap tuning (WordPress core sitemaps)
========================================================= */

/* Keep low-value archives out of the sitemap */
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
  if ($name === 'users') {
    return false; // no author archives to index
  }
  return $provider;
}, 10, 2);

/* Exclude the raw "insights" page duplicate if it has no unique content */
add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
  if ($post_type === 'page') {
    $args['post__not_in'] = array_filter([
      (int) get_option('page_for_posts'),
    ]);
  }
  return $args;
}, 10, 2);

/* Point robots.txt at the sitemap */
add_filter('robots_txt', function ($output, $public) {
  if (!$public) {
    return $output; // site is set to discourage search engines
  }

  $lines = [
    'User-agent: *',
    'Allow: /',
    'Disallow: /wp-admin/',
    'Allow: /wp-admin/admin-ajax.php',
    'Disallow: /?s=',
    'Disallow: /search/',
    '',
    'Sitemap: ' . home_url('/wp-sitemap.xml'),
    '',
  ];

  return implode("\n", $lines);
}, 10, 2);
