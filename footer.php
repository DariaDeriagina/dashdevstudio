<?php wp_footer(); ?>

<!-- =========================
     FOOTER — DASHDEV STUDIO
========================== -->
<footer class="dd-footer">
  <div class="dd-footer-signature" aria-hidden="true">
  <img
    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/footer-shapes/footer-portal.png'); ?>"
    alt=""
    class="dd-footer-signature__img"
  >
</div>

  <div class="dd-footer__wrap">

    <!-- TOP -->
    <div class="dd-footer__top">

      <!-- LEFT -->
      <div class="dd-footer__left">

        <p class="dd-footer__eyebrow">
          DashDev Studio
        </p>

        <h2 class="dd-footer__title">
          Let’s talk about your website.
        </h2>

        <p class="dd-footer__text">
          A clear, thoughtful website starts with a simple conversation.
        </p>

        <a href="mailto:hello@dashdev.studio" class="dd-footer__email">
          hello@dashdev.studio
        </a>

      </div>

      <!-- RIGHT -->
      <div class="dd-footer__right">

        <nav class="dd-footer__nav">
          <ul>
            <li><a href="#services">Services</a></li>
            <li><a href="#projects">Work</a></li>
            <li><a href="#notes">Insights</a></li>
            <li><a href="#contact">Contact</a></li>
          </ul>
        </nav>

      </div>

    </div>

    <!-- DIVIDER -->
    <div class="dd-footer__divider"></div>

    <!-- BOTTOM -->
    <div class="dd-footer__bottom">

      <p>
        © <?php echo date('Y'); ?> DashDev Studio
      </p>

      <p>
        Based in Canada · Working worldwide
      </p>

    </div>

  </div>

</footer>

<!-- =========================
     REVEAL ANIMATION
========================== -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const reveals = document.querySelectorAll("[data-reveal], .reveal");

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        }
      });
    },
    {
      threshold: 0.15
    }
  );

  reveals.forEach((el) => observer.observe(el));
});
</script>

</body>
</html>