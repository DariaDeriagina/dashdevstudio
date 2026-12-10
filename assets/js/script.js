/**
 * ======================================================
 * DashDev Studio — Main Script
 * Clean, subtle, studio-level interactions
 * ======================================================
 */

document.addEventListener("DOMContentLoaded", () => {
  /* =====================================================
     Splash Screen — Minimal Accent Dot
  ===================================================== */
  const splash = document.getElementById("splash");

  const hideSplash = () => {
    if (splash) {
      setTimeout(() => {
        splash.classList.add("is-hidden");
        sessionStorage.setItem("dashdevSplashSeen", "true");
      }, 1800); // 1.8s: text (0.7s) + subtitle (0.6s) + 0.5s dwell
    }
  };

  if (splash) {
    const splashSeen = sessionStorage.getItem("dashdevSplashSeen");

    if (!splashSeen) {
      // First time visitor — show splash
      hideSplash();
    } else {
      // Return visitor — skip splash
      splash.classList.add("is-hidden");
    }
  }

  // Logo click — replay splash animation
  const logo = document.querySelector(".dashdev-logo-wrap");
  if (logo && splash) {
    logo.addEventListener("click", (e) => {
      // Only if not on first load
      if (sessionStorage.getItem("dashdevSplashSeen")) {
        e.preventDefault();
        splash.classList.remove("is-hidden");
        hideSplash();
      }
    });
  }

  /* =====================================================
     Minimal Luxury Hero Entrance
  ===================================================== */
  const hero = document.querySelector("[data-hero]");

  if (hero) {
    const hasSeenHeroReveal = sessionStorage.getItem("dashdevHeroRevealSeen");

    if (!hasSeenHeroReveal) {
      document.body.classList.add("is-first-load");

      setTimeout(() => {
        document.body.classList.add("is-loaded");
        sessionStorage.setItem("dashdevHeroRevealSeen", "true");
      }, 300);
    }
  }

  /* =====================================================
     Smooth Scroll to #contact
  ===================================================== */
  document.querySelectorAll('a[href="#contact"]').forEach((link) => {
    link.addEventListener("click", (e) => {
      e.preventDefault();

      const target = document.getElementById("contact");
      if (!target) return;

      const offset = 100;
      const top = target.getBoundingClientRect().top + window.pageYOffset - offset;

      window.scrollTo({
        top,
        behavior: "smooth",
      });
    });
  });

  /* =====================================================
     Auto-Close Mobile Navbar on Scroll
  ===================================================== */
  window.addEventListener("scroll", () => {
    const navCollapse = document.querySelector(".navbar-collapse");
    const toggler = document.querySelector(".navbar-toggler");

    if (
      navCollapse &&
      navCollapse.classList.contains("show") &&
      toggler &&
      getComputedStyle(toggler).display !== "none"
    ) {
      toggler.click();
    }
  });

  /* =====================================================
     Navbar Glass / Shrink State on Scroll
  ===================================================== */
  const navbarEl = document.querySelector(".navbar");

  if (navbarEl) {
    const SCROLL_THRESHOLD = 40;

    const updateNavbarScrollState = () => {
      navbarEl.classList.toggle("is-scrolled", window.scrollY > SCROLL_THRESHOLD);
    };

    updateNavbarScrollState();
    window.addEventListener("scroll", updateNavbarScrollState, { passive: true });
  }

  /* =====================================================
     Services Tabs
  ===================================================== */
  const tabs = document.querySelectorAll(".dd-services__tab");
  const panels = document.querySelectorAll(".dd-services__content");

  if (tabs.length && panels.length) {
    const activate = (key) => {
      tabs.forEach((tab) => {
        const isActive = tab.dataset.service === key;
        tab.classList.toggle("is-active", isActive);
        tab.setAttribute("aria-selected", String(isActive));
      });

      panels.forEach((panel) => {
        const isActive = panel.dataset.content === key;
        panel.hidden = !isActive;
        panel.classList.toggle("is-active", isActive);
      });
    };

    tabs.forEach((tab) => {
      tab.addEventListener("click", () => {
        activate(tab.dataset.service);
      });
    });

    activate("websites");
  }

  /* =====================================================
     Global Stagger Reveal
     Usage: data-reveal
  ===================================================== */
  const revealItems = document.querySelectorAll("[data-reveal]");

  if (revealItems.length) {
    const revealObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;

          const el = entry.target;
          const delay = el.style.getPropertyValue("--reveal-delay") || "0ms";
          el.style.transitionDelay = delay;
          el.classList.add("is-visible");
          observer.unobserve(el);
        });
      },
      {
        threshold: 0.15,
        rootMargin: "0px 0px -80px 0px",
      }
    );

    revealItems.forEach((el, index) => {
      el.style.setProperty("--reveal-delay", `${index * 90}ms`);
      revealObserver.observe(el);
    });
  }

  /* =====================================================
     Contact Chips → Textarea + Hidden Input
  ===================================================== */
  const chips = document.querySelectorAll(".dd-chipBtn");
  const textarea =
    document.getElementById("ddMessage") ||
    document.querySelector("textarea[name='your-message']");
  const hiddenInput =
    document.getElementById("ddChipsValue") ||
    document.querySelector("input[name='thinking-tags']");

  if (chips.length && textarea) {
    const selected = new Set();

    const syncMessage = () => {
      const values = Array.from(selected);

      if (hiddenInput) {
        hiddenInput.value = values.join(", ");
      }

      const prefix = values.length
        ? `Interested in:\n- ${values.join("\n- ")}\n\n`
        : "";

      const regex = /^Interested in:\n(?:- .*\n)+\n?/m;
      const current = textarea.value;

      textarea.value = prefix
        ? regex.test(current)
          ? current.replace(regex, prefix)
          : prefix + current
        : current.replace(regex, "");
    };

    chips.forEach((btn) => {
      btn.setAttribute("aria-pressed", "false");

      btn.addEventListener("click", () => {
        const value = btn.dataset.chip || btn.textContent.trim();

        if (selected.has(value)) {
          selected.delete(value);
          btn.classList.remove("is-selected");
          btn.setAttribute("aria-pressed", "false");
        } else {
          selected.add(value);
          btn.classList.add("is-selected");
          btn.setAttribute("aria-pressed", "true");
        }

        syncMessage();
        textarea.focus();
      });
    });
  }

  /* =====================================================
     Orb Logo Animation (CSS-based, no JS needed)
  ===================================================== */
  // The orb logo animation is handled via CSS keyframes
  // Rotation on hover and pulsing glow are defined in style.css
  /* =====================================================
   Hero 3D Objects — Scroll Reaction
===================================================== */

const heroSection = document.querySelector(".hero-statement");
const heroObjectsWrap = document.querySelector("[data-dd-hero-objects]");
const orbObject = document.querySelector(".dd-3d-object--orb");
const ringObject = document.querySelector(".dd-3d-object--ring");
const cubeObject = document.querySelector(".dd-3d-object--cube");

const clamp = (value, min, max) => {
  return Math.min(Math.max(value, min), max);
};

let heroMotionTicking = false;

const updateHeroObjectsOnScroll = () => {
  if (!heroSection || !heroObjectsWrap || !orbObject || !ringObject || !cubeObject) {
    return;
  }

  const rect = heroSection.getBoundingClientRect();
  const heroHeight = heroSection.offsetHeight || window.innerHeight;

  /*
    progress:
    0 = hero at start
    1 = hero mostly passed
  */
  const progress = clamp(-rect.top / heroHeight, 0, 1);

  /*
    Optional: keep mobile calmer
  */
  const isMobile = window.innerWidth <= 768;
  const motionPower = isMobile ? 0.45 : 1;

  // Orb — moves left/up and softens
  orbObject.style.transform = `
    translate(
      ${progress * -120 * motionPower}px,
      ${progress * -90 * motionPower}px
    )
    scale(${1 + progress * 0.25})
  `;

  orbObject.style.opacity = `${1 - progress * 0.35}`;
  orbObject.style.filter = `blur(${progress * 3}px)`;

  // Ring — moves right/up, becomes more dramatic
  ringObject.style.transform = `
    translate(
      ${progress * 150 * motionPower}px,
      ${progress * -130 * motionPower}px
    )
    scale(${1 + progress * 0.35})
  `;

  ringObject.style.opacity = `${1 - progress * 0.28}`;
  ringObject.style.filter = `blur(${progress * 4}px)`;

  // Cube — moves down/right toward video section
  cubeObject.style.transform = `
    translate(
      ${progress * 80 * motionPower}px,
      ${progress * 130 * motionPower}px
    )
    scale(${1 + progress * 0.22})
  `;

  cubeObject.style.opacity = `${1 - progress * 0.32}`;
  cubeObject.style.filter = `blur(${progress * 3}px)`;

  heroMotionTicking = false;
};

const requestHeroMotionUpdate = () => {
  if (!heroMotionTicking) {
    window.requestAnimationFrame(updateHeroObjectsOnScroll);
    heroMotionTicking = true;
  }
};

window.addEventListener("scroll", requestHeroMotionUpdate, { passive: true });
window.addEventListener("resize", requestHeroMotionUpdate);

updateHeroObjectsOnScroll();
});

/* =====================================================
   Clay-Style Video Scroll Zoom
===================================================== */
window.addEventListener("scroll", () => {
  const video = document.querySelector(".video-proof");
  if (!video) return;

  const rect = video.getBoundingClientRect();
  const vh = window.innerHeight;
  const progress = Math.min(Math.max(1 - rect.top / vh, 0), 1);
  const scale = 0.92 + progress * 0.08;

  video.style.transform = `scale(${scale})`;
});
/* =====================================================
   Video Section — Ambient 3D Objects Reveal
===================================================== */

const videoSection = document.querySelector("[data-video-section]");
const ambientLayer = document.querySelector(".dd-video-ambient");
const videoRing = document.querySelector(".dd-video-object--ring");
const videoOrb = document.querySelector(".dd-video-object--orb");
const videoCube = document.querySelector(".dd-video-object--cube");

let videoAmbientTicking = false;

const updateVideoAmbient = () => {
  if (!videoSection || !ambientLayer) {
    videoAmbientTicking = false;
    return;
  }

  const rect = videoSection.getBoundingClientRect();
  const vh = window.innerHeight;

  const progress = Math.min(
    Math.max((vh - rect.top) / vh, 0),
    1
  );

  const softProgress = progress * progress * (3 - 2 * progress);

  ambientLayer.style.opacity = `${softProgress}`;

  if (videoRing) {
    videoRing.style.transform = `
      translate(${softProgress * 60}px, ${softProgress * 26}px)
      rotate(${-18 + softProgress * 14}deg)
      scale(${0.88 + softProgress * 0.14})
    `;
  }

  if (videoOrb) {
    videoOrb.style.transform = `
      translate(${softProgress * -20}px, ${(1 - softProgress) * 100}px)
      scale(${0.86 + softProgress * 0.18})
    `;
  }

  if (videoCube) {
    videoCube.style.transform = `
      translate(${softProgress * -58}px, ${softProgress * -30}px)
      rotate(${softProgress * -10}deg)
      scale(${0.88 + softProgress * 0.16})
    `;
  }

  videoAmbientTicking = false;
};

const requestVideoAmbientUpdate = () => {
  if (!videoAmbientTicking) {
    window.requestAnimationFrame(updateVideoAmbient);
    videoAmbientTicking = true;
  }
};

window.addEventListener("scroll", requestVideoAmbientUpdate, { passive: true });
window.addEventListener("resize", requestVideoAmbientUpdate);

updateVideoAmbient();
/* =====================================================
   Services — Subtle 3D Parallax Accent
===================================================== */

window.addEventListener("scroll", () => {
  const services = document.querySelector(".dd-services");
  const ring = document.querySelector(".dd-services-object--ring");
  const orb = document.querySelector(".dd-services-object--orb");

  if (!services || !ring || !orb) return;

  const rect = services.getBoundingClientRect();
  const vh = window.innerHeight;

  const progress = Math.min(
    Math.max((vh - rect.top) / (vh + rect.height), 0),
    1
  );

  ring.style.transform = `
    translateY(${progress * 54}px)
    rotate(${-18 + progress * 12}deg)
    scale(${0.96 + progress * 0.08})
  `;

  orb.style.transform = `
    translateY(${progress * -38}px)
    scale(${0.96 + progress * 0.08})
  `;
}, { passive: true });
/* =====================================================
   Work — Subtle 3D Parallax Accent
===================================================== */

window.addEventListener("scroll", () => {
  const work = document.querySelector(".dd-work");
  const cube = document.querySelector(".dd-work-object--cube");
  const ring = document.querySelector(".dd-work-object--ring");

  if (!work || !cube || !ring) return;

  const rect = work.getBoundingClientRect();
  const vh = window.innerHeight;

  const progress = Math.min(
    Math.max((vh - rect.top) / (vh + rect.height), 0),
    1
  );

  cube.style.transform = `
    translateY(${progress * 70}px)
    rotate(${-8 + progress * 10}deg)
    scale(${0.96 + progress * 0.08})
  `;

  ring.style.transform = `
    translateY(${progress * -56}px)
    rotate(${18 - progress * 12}deg)
    scale(${0.96 + progress * 0.08})
  `;
}, { passive: true });
/* =====================================================
   Process — Dark 3D Parallax Atmosphere
===================================================== */

window.addEventListener("scroll", () => {
  const process = document.querySelector(".dd-process");
  const ring = document.querySelector(".dd-process-object--ring");
  const orb = document.querySelector(".dd-process-object--orb");
  const cube = document.querySelector(".dd-process-object--cube");

  if (!process || !ring || !orb || !cube) return;

  const rect = process.getBoundingClientRect();
  const vh = window.innerHeight;

  const progress = Math.min(
    Math.max((vh - rect.top) / (vh + rect.height), 0),
    1
  );

  ring.style.transform = `
    translateY(${progress * 80}px)
    rotate(${-18 + progress * 14}deg)
    scale(${0.94 + progress * 0.1})
  `;

  orb.style.transform = `
    translateY(${progress * -70}px)
    scale(${0.95 + progress * 0.08})
  `;

  cube.style.transform = `
    translate(${progress * -36}px, ${progress * -56}px)
    rotate(${8 - progress * 12}deg)
    scale(${0.96 + progress * 0.08})
  `;
}, { passive: true });

/* =====================================================
   Smooth Scroll-Reveal Animations
===================================================== */
const revealElements = document.querySelectorAll("[data-scroll-reveal]");

if (revealElements.length > 0) {
  const observerOptions = {
    root: null,
    rootMargin: "0px 0px -60px 0px",
    threshold: 0.1,
  };

  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("is-revealed");
        revealObserver.unobserve(entry.target);
      }
    });
  }, observerOptions);

  revealElements.forEach((el) => revealObserver.observe(el));
}

/* =====================================================
   Image Reveal on Scroll
===================================================== */
const imageReveals = document.querySelectorAll("[data-image-reveal]");

if (imageReveals.length > 0) {
  const imageObserverOptions = {
    root: null,
    rootMargin: "0px 0px -80px 0px",
    threshold: 0.05,
  };

  const imageObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("is-revealed");
        imageObserver.unobserve(entry.target);
      }
    });
  }, imageObserverOptions);

  imageReveals.forEach((el) => imageObserver.observe(el));
}

/* =====================================================
   Hero Headline Word Reveal
===================================================== */
const heroHeadline = document.querySelector(".hero-headline");

if (heroHeadline) {
  const text = heroHeadline.textContent;
  const words = text.split(/\s+/);

  heroHeadline.innerHTML = words
    .map(
      (word) =>
        `<span data-word><span>${word.replace(/&/g, "&amp;")}</span></span>`
    )
    .join(" ");
}

/* =====================================================
   Smooth Link Hover Lines
===================================================== */
document.querySelectorAll("a[data-link-hover]").forEach((link) => {
  link.addEventListener("mouseenter", function () {
    this.style.color = "rgba(255, 255, 255, 1)";
  });

  link.addEventListener("mouseleave", function () {
    this.style.color = "";
  });
});

/* =====================================================
   FAQ Accordion - 2027 Smooth Interaction
===================================================== */
const faqTriggers = document.querySelectorAll(".dd-faq__trigger");

faqTriggers.forEach((trigger) => {
  trigger.addEventListener("click", () => {
    const isExpanded = trigger.getAttribute("aria-expanded") === "true";
    const faqItem = trigger.closest(".dd-faq__item");
    const content = faqItem.querySelector(".dd-faq__content");

    // Close all other FAQ items
    faqTriggers.forEach((otherTrigger) => {
      if (otherTrigger !== trigger) {
        otherTrigger.setAttribute("aria-expanded", "false");
        otherTrigger.closest(".dd-faq__item").classList.remove("is-open");
      }
    });

    // Toggle current item
    trigger.setAttribute("aria-expanded", !isExpanded);
    faqItem.classList.toggle("is-open");
  });

  // Close on Escape key
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      trigger.setAttribute("aria-expanded", "false");
      trigger.closest(".dd-faq__item").classList.remove("is-open");
    }
  });
});

/* =====================================================
   Insights Hero — Figma-style GSAP Canvas
   Dot-grid + blurred orbs + floating brand shapes +
   word-stagger title + drawn gradient lines
===================================================== */
const insightsHero = document.querySelector("[data-gsap-insights-hero]");

if (insightsHero && typeof gsap !== "undefined") {
  // Split the title into words for stagger reveal
  const insightsTitle = insightsHero.querySelector('[data-gsap="title"]');
  if (insightsTitle) {
    const words = insightsTitle.textContent.trim().split(/\s+/);
    insightsTitle.innerHTML = words
      .map(
        (word) =>
          `<span data-word><span>${word.replace(/&/g, "&amp;")}</span></span>`
      )
      .join(" ");
  }

  const grid = insightsHero.querySelector(".dd-insights-hero__grid");
  const orbs = insightsHero.querySelectorAll(".dd-insights-hero__orb");
  const floats = insightsHero.querySelectorAll(".dd-insights-hero__float");
  const kicker = insightsHero.querySelector('[data-gsap="kicker"]');
  const titleWords = insightsHero.querySelectorAll(
    '[data-gsap="title"] [data-word] span'
  );
  const subtitle = insightsHero.querySelector('[data-gsap="subtitle"]');
  const lines = insightsHero.querySelectorAll('[data-gsap="line"]');

  // Set initial states
  gsap.set(titleWords, { y: "110%" });
  gsap.set(kicker, { opacity: 0, y: 16 });
  gsap.set(subtitle, { opacity: 0, y: 14 });

  // Entrance timeline
  const tl = gsap.timeline({ defaults: { ease: "power3.out" } });

  tl.to(grid, { opacity: 1, duration: 1.2 }, 0)
    .to(orbs, { opacity: 0.55, duration: 1.4, stagger: 0.15 }, 0.1)
    .to(
      floats,
      { opacity: 1, duration: 1, stagger: 0.15, ease: "back.out(1.6)" },
      0.3
    )
    .to(kicker, { opacity: 1, y: 0, duration: 0.6 }, 0.35)
    .to(
      titleWords,
      { y: "0%", duration: 0.9, stagger: 0.06, ease: "power4.out" },
      0.45
    )
    .to(subtitle, { opacity: 1, y: 0, duration: 0.7 }, "-=0.5")
    .to(
      lines,
      { strokeDashoffset: 0, duration: 1.4, stagger: 0.2, ease: "power2.inOut" },
      0.5
    );

  // Ambient floating loops for orbs — soft, organic drift
  orbs.forEach((orb, i) => {
    gsap.to(orb, {
      x: i % 2 === 0 ? 30 : -30,
      y: i % 2 === 0 ? -24 : 24,
      duration: 6 + i * 1.5,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut",
      delay: 1.2,
    });
  });

  // Ambient floating loops for brand shapes — gentle bob + rotate
  floats.forEach((shape, i) => {
    gsap.to(shape, {
      y: "+=14",
      rotation: i % 2 === 0 ? 6 : -6,
      duration: 3.2 + i * 0.6,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut",
      delay: 1.4 + i * 0.2,
    });
  });

  // Subtle mouse parallax on brand shapes (desktop only)
  if (window.matchMedia("(hover: hover) and (pointer: fine)").matches) {
    const quickSetters = Array.from(floats).map((shape) => ({
      x: gsap.quickTo(shape, "x", { duration: 0.8, ease: "power3.out" }),
      strength: parseFloat(shape.dataset.parallax) || 0.4,
    }));

    insightsHero.addEventListener("mousemove", (e) => {
      const rect = insightsHero.getBoundingClientRect();
      const relX = (e.clientX - rect.left) / rect.width - 0.5;

      quickSetters.forEach(({ x, strength }) => {
        x(relX * 40 * strength);
      });
    });
  }
}
/* =====================================================
   Article Page — GSAP Showcase-style motion
   Hero word-stagger, scroll reveals, reading progress
===================================================== */
const gsapArticle = document.querySelector(".gsap-article");

if (gsapArticle && typeof gsap !== "undefined") {
  const hasScrollTrigger = typeof ScrollTrigger !== "undefined";
  if (hasScrollTrigger) gsap.registerPlugin(ScrollTrigger);

  /* ---- Split hero title into words ---- */
  const artTitle = gsapArticle.querySelector('[data-art="title"]');
  if (artTitle) {
    const words = artTitle.textContent.trim().split(/\s+/);
    artTitle.innerHTML = words
      .map(
        (w) => `<span data-word><span>${w.replace(/&/g, "&amp;")}</span></span>`
      )
      .join(" ");
  }

  const artBack = gsapArticle.querySelector('[data-art="back"]');
  const artEyebrow = gsapArticle.querySelector('[data-art="eyebrow"]');
  const artWords = gsapArticle.querySelectorAll(
    '[data-art="title"] [data-word] span'
  );
  const artMeta = gsapArticle.querySelector('[data-art="meta"]');
  const artTags = gsapArticle.querySelector('[data-art="tags"]');
  const artRule = gsapArticle.querySelector('[data-art="rule"]');
  const artGlows = gsapArticle.querySelectorAll(".art-hero__glow");
  const artGrid = gsapArticle.querySelector(".art-hero__grid");

  /* ---- Initial states ---- */
  gsap.set(artWords, { y: "110%" });
  gsap.set([artBack, artEyebrow, artMeta, artTags], { opacity: 0, y: 18 });
  gsap.set(artGrid, { opacity: 0 });

  /* ---- Entrance timeline ---- */
  const artTl = gsap.timeline({ defaults: { ease: "power3.out" } });

  artTl
    .to(artGrid, { opacity: 0.5, duration: 1.2 }, 0)
    .to(artBack, { opacity: 1, y: 0, duration: 0.5 }, 0.1)
    .to(artEyebrow, { opacity: 1, y: 0, duration: 0.5 }, 0.2)
    .to(
      artWords,
      { y: "0%", duration: 1, stagger: 0.05, ease: "power4.out" },
      0.3
    )
    .to(artMeta, { opacity: 1, y: 0, duration: 0.5 }, "-=0.5")
    .to(artTags, { opacity: 1, y: 0, duration: 0.5 }, "-=0.35")
    .to(artRule, { width: "100%", duration: 1.2, ease: "power2.inOut" }, 0.5);

  /* ---- Ambient glow drift ---- */
  artGlows.forEach((glow, i) => {
    gsap.to(glow, {
      x: i % 2 === 0 ? 40 : -40,
      y: i % 2 === 0 ? -30 : 30,
      duration: 8 + i * 2,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut",
      delay: 1,
    });
  });

  /* ---- Scroll-triggered body reveals ---- */
  if (hasScrollTrigger) {
    const body = gsapArticle.querySelector("[data-art-body]");
    if (body) {
      const blocks = body.querySelectorAll("h2, p, ul, ol");
      blocks.forEach((block) => {
        gsap.from(block, {
          opacity: 0,
          y: 28,
          duration: 0.8,
          ease: "power3.out",
          scrollTrigger: {
            trigger: block,
            start: "top 88%",
            once: true,
          },
        });
      });
    }

    /* ---- CTA reveal ---- */
    const artCta = gsapArticle.querySelector("[data-art-cta]");
    if (artCta) {
      gsap.from(artCta, {
        opacity: 0,
        y: 40,
        duration: 0.9,
        ease: "power3.out",
        scrollTrigger: { trigger: artCta, start: "top 85%", once: true },
      });
    }

    /* ---- Reading progress bar ---- */
    const progressBar = gsapArticle.querySelector("[data-art-progress]");
    if (progressBar) {
      gsap.to(progressBar, {
        width: "100%",
        ease: "none",
        scrollTrigger: {
          trigger: gsapArticle,
          start: "top top",
          end: "bottom bottom",
          scrub: 0.3,
        },
      });
    }
  }
}

/* =====================================================
   Article Live Demo Figures
   Injects interactive GSAP demos between article
   sections so the piece *shows* what it describes.
===================================================== */
(function () {
  const body = document.querySelector("[data-art-body]");
  if (!body || typeof gsap === "undefined") return;

  const reduceMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)"
  ).matches;

  /* ---------- Demo builders ---------- */
  const demos = {
    // 1. Static vs alive
    alive: {
      caption:
        "<b>Same layout, two feelings.</b> The right panel breathes. Nothing was redesigned — only time was added.",
      html: `
        <div class="art-demo-split">
          <div class="art-demo-pane">
            <div class="art-demo-card" data-dead>
              <span class="art-demo-bar art-demo-bar--w70"></span>
              <span class="art-demo-bar"></span>
              <span class="art-demo-bar art-demo-bar--w45"></span>
            </div>
            <p class="art-demo-pane__label">Without motion</p>
          </div>
          <div class="art-demo-pane">
            <div class="art-demo-card" data-alive>
              <span class="art-demo-bar art-demo-bar--accent art-demo-bar--w70"></span>
              <span class="art-demo-bar"></span>
              <span class="art-demo-bar art-demo-bar--w45"></span>
            </div>
            <p class="art-demo-pane__label art-demo-pane__label--good">With motion</p>
          </div>
        </div>`,
      init(root) {
        const card = root.querySelector("[data-alive]");
        const bars = card.querySelectorAll(".art-demo-bar");
        if (reduceMotion) return () => {};
        gsap.to(card, {
          y: -6,
          duration: 2.4,
          repeat: -1,
          yoyo: true,
          ease: "sine.inOut",
        });
        gsap.to(bars, {
          opacity: 0.55,
          duration: 1.4,
          repeat: -1,
          yoyo: true,
          stagger: 0.18,
          ease: "sine.inOut",
        });
        return () => {};
      },
    },

    // 2. Micro-interaction feedback
    feedback: {
      autoplay: true,
      caption:
        "<b>Hover the button.</b> A 4% scale and a nudged arrow — that's the whole trick. It reads as 'clickable' before you think about it.",
      html: `
        <div class="art-demo-center">
          <button class="art-demo-btn" type="button" data-fb>
            Start a project <span class="art-demo-btn__arrow" data-fb-arrow>→</span>
          </button>
        </div>`,
      init(root) {
        const btn = root.querySelector("[data-fb]");
        const arrow = root.querySelector("[data-fb-arrow]");
        const enter = () => {
          gsap.to(btn, { scale: 1.04, duration: 0.35, ease: "power3.out" });
          gsap.to(arrow, { x: 5, duration: 0.35, ease: "power3.out" });
        };
        const leave = () => {
          gsap.to(btn, { scale: 1, duration: 0.45, ease: "power3.out" });
          gsap.to(arrow, { x: 0, duration: 0.45, ease: "power3.out" });
        };
        btn.addEventListener("mouseenter", enter);
        btn.addEventListener("mouseleave", leave);
        btn.addEventListener("focus", enter);
        btn.addEventListener("blur", leave);
        // Auto-demo once so touch users see it too
        return () => {
          gsap
            .timeline()
            .to(btn, { scale: 1.04, duration: 0.35, ease: "power3.out" })
            .to(arrow, { x: 5, duration: 0.35, ease: "power3.out" }, "<")
            .to(btn, { scale: 1, duration: 0.45, ease: "power3.out" }, "+=0.5")
            .to(arrow, { x: 0, duration: 0.45, ease: "power3.out" }, "<");
        };
      },
    },

    // 3. Stagger guides the eye
    stagger: {
      caption:
        "<b>Stagger creates a reading order.</b> Your eye follows the sequence left to right — the layout tells you where to start.",
      html: `
        <div class="art-demo-stagger">
          ${[52, 88, 116, 140, 104, 72]
            .map(
              (h) =>
                `<span class="art-demo-stagger__bar" data-sbar style="height:${h}px"></span>`
            )
            .join("")}
        </div>`,
      init(root) {
        const bars = root.querySelectorAll("[data-sbar]");
        const play = () => {
          gsap.fromTo(
            bars,
            { scaleY: 0, opacity: 0 },
            {
              scaleY: 1,
              opacity: 1,
              duration: 0.7,
              stagger: 0.09,
              ease: "power3.out",
            }
          );
        };
        play();
        return play;
      },
    },

    // 4. Good motion vs noise
    noise: {
      autoplay: true,
      caption:
        "<b>Click both.</b> One confirms your action. The other performs. Same event, opposite outcome for the user.",
      html: `
        <div class="art-demo-split">
          <div class="art-demo-pane">
            <div class="art-demo-center">
              <button class="art-demo-btn" type="button" data-good>Click me</button>
            </div>
            <p class="art-demo-pane__label art-demo-pane__label--good">Purposeful</p>
          </div>
          <div class="art-demo-pane">
            <div class="art-demo-center">
              <button class="art-demo-btn art-demo-btn--plain" type="button" data-bad>Click me</button>
            </div>
            <p class="art-demo-pane__label">Noise</p>
          </div>
        </div>`,
      init(root) {
        const good = root.querySelector("[data-good]");
        const bad = root.querySelector("[data-bad]");

        const playGood = () =>
          gsap.fromTo(
            good,
            { scale: 1 },
            { scale: 0.94, duration: 0.12, yoyo: true, repeat: 1, ease: "power2.out" }
          );

        const playBad = () =>
          gsap
            .timeline()
            .to(bad, { rotation: 360, duration: 0.6, ease: "back.out(3)" })
            .to(bad, { scale: 1.35, duration: 0.15, yoyo: true, repeat: 3 }, 0)
            .to(bad, { x: 10, duration: 0.06, yoyo: true, repeat: 7 }, 0)
            .set(bad, { rotation: 0, scale: 1, x: 0 });

        good.addEventListener("click", playGood);
        bad.addEventListener("click", playBad);

        return () => {
          playGood();
          gsap.delayedCall(0.7, playBad);
        };
      },
    },

    // 5. Easing comparison
    easing: {
      caption:
        "<b>Same distance, same duration.</b> Only the easing curve changes — and only one of them feels like it belongs in the physical world.",
      html: `
        <div class="art-demo-tracks">
          ${[
            ["linear", "none"],
            ["power2.out", "power2.out"],
            ["elastic.out", "elastic.out(1, 0.5)"],
          ]
            .map(
              ([name, ease]) => `
            <div class="art-demo-track">
              <span class="art-demo-track__name">${name}</span>
              <div class="art-demo-track__rail">
                <span class="art-demo-track__dot" data-dot data-ease="${ease}"></span>
              </div>
            </div>`
            )
            .join("")}
        </div>`,
      init(root) {
        const dots = root.querySelectorAll("[data-dot]");
        const play = () => {
          dots.forEach((dot) => {
            const rail = dot.parentElement;
            const dist = rail.offsetWidth - dot.offsetWidth;
            gsap.fromTo(
              dot,
              { x: 0 },
              {
                x: dist,
                duration: 1.6,
                ease: dot.dataset.ease,
                onComplete() {
                  gsap.to(dot, { x: 0, duration: 0.4, delay: 0.5, ease: "power2.inOut" });
                },
              }
            );
          });
        };
        play();
        return play;
      },
    },
  };

  /* ---------- Which demo follows which section ---------- */
  const placement = [
    ["what motion actually is", "alive", "Fig. 01 — Static vs. alive"],
    ["why motion matters", "feedback", "Fig. 02 — Micro-interaction"],
    ["high-level motion", "stagger", "Fig. 03 — Stagger & attention"],
    ["real motion vs", "noise", "Fig. 04 — Purpose vs. noise"],
    ["building motion into", "easing", "Fig. 05 — Easing curves"],
  ];

  const headings = Array.from(body.querySelectorAll("h2"));

  placement.forEach(([match, key, label]) => {
    const demo = demos[key];
    if (!demo) return;

    const heading = headings.find((h) =>
      h.textContent.trim().toLowerCase().startsWith(match)
    );
    if (!heading) return;

    // Build figure
    const fig = document.createElement("figure");
    fig.className = "art-figure";
    fig.innerHTML = `
      <div class="art-figure__bar">
        <span class="art-figure__num">${label}</span>
        <button class="art-figure__replay" type="button" data-replay>Replay</button>
      </div>
      <div class="art-figure__frame">
        <div class="art-figure__stage">${demo.html}</div>
      </div>
      <figcaption class="art-figure__caption">${demo.caption}</figcaption>`;

    // Insert at the end of this section (just before the next h2)
    let node = heading.nextElementSibling;
    let last = heading;
    while (node && node.tagName !== "H2") {
      last = node;
      node = node.nextElementSibling;
    }
    last.insertAdjacentElement("afterend", fig);

    // Wire it up, playing on first scroll-in
    let replay = () => {};
    let started = false;

    const start = () => {
      if (started) return;
      started = true;
      replay = demo.init(fig) || (() => {});
      // Interaction-only demos get one auto pass so they read as "live"
      if (demo.autoplay && !reduceMotion) {
        gsap.delayedCall(0.45, replay);
      }
    };

    if ("IntersectionObserver" in window) {
      const io = new IntersectionObserver(
        (entries) => {
          entries.forEach((e) => {
            if (e.isIntersecting) {
              start();
              io.unobserve(e.target);
            }
          });
        },
        { threshold: 0.25 }
      );
      io.observe(fig);
    } else {
      start();
    }

    fig.querySelector("[data-replay]").addEventListener("click", () => {
      start();
      replay();
    });
  });
})();

/* =====================================================
   "Motion in the wild" showcase
   Lives in the HTML (so links work without JS); here we
   relocate it beside the relevant section and only let
   the ambient art animate while it's on screen.
===================================================== */
(function () {
  const showcase = document.querySelector("[data-art-showcase]");
  if (!showcase) return;

  /* ---- Move it inline, after the "premium brands" section ---- */
  const body = document.querySelector("[data-art-body]");
  if (body) {
    const heading = Array.from(body.querySelectorAll("h2")).find((h) =>
      h.textContent.trim().toLowerCase().startsWith("what high-level brands")
    );

    if (heading) {
      let node = heading.nextElementSibling;
      let last = heading;
      while (node && node.tagName !== "H2" && node !== showcase) {
        last = node;
        node = node.nextElementSibling;
      }
      last.insertAdjacentElement("afterend", showcase);
    }
  }

  /* ---- Only animate while visible (saves battery / CPU) ---- */
  if ("IntersectionObserver" in window) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          showcase.classList.toggle("is-live", e.isIntersecting);
        });
      },
      { threshold: 0.15 }
    );
    io.observe(showcase);
  } else {
    showcase.classList.add("is-live");
  }
})();

/* =====================================================
   Article photos — reveal on scroll
===================================================== */
(function () {
  const photos = document.querySelectorAll(".art-body .art-photo");
  if (!photos.length) return;

  if (!("IntersectionObserver" in window)) {
    photos.forEach((p) => p.classList.add("is-shown"));
    return;
  }

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add("is-shown");
          io.unobserve(e.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: "0px 0px -60px 0px" }
  );

  photos.forEach((p) => io.observe(p));
})();

/* Swap in a branded plate if an article photo is missing */
(function () {
  document.querySelectorAll(".art-photo img").forEach((img) => {
    const fail = () => {
      const fig = img.closest(".art-photo");
      if (!fig || fig.classList.contains("is-missing")) return;
      fig.classList.add("is-missing");
      const ph = document.createElement("span");
      ph.className = "art-photo__ph";
      ph.textContent = "Image coming soon";
      img.insertAdjacentElement("afterend", ph);
    };
    if (img.complete && img.naturalWidth === 0) fail();
    img.addEventListener("error", fail);
  });
})();
