<?php if (!empty($siteHasPageMain)): ?>
</main>
<?php endif; ?>
<footer class="site-home-footer">
  <div class="container">
    <div class="site-home-footer-grid">
      <section class="site-home-footer-about">
        <div class="site-home-footer-logo">
          <img src="assets/corporate/img/logos/LOGO HKBP.png" width="48" height="48" alt="Logo HKBP Tiberias">
        </div>
        <h2>HKBP Tiberias</h2>
        <p>Segala kemuliaan hanya bagi Allah.</p>
        <p class="site-home-footer-verse">“Hendaklah kamu berakar di dalam Dia.” (Kolose 2:7)</p>
      </section>

      <section>
        <h2>Alamat</h2>
        <p class="site-home-footer-contact">
          <i class="fa fa-map-marker" aria-hidden="true"></i>
          <span>Jl. Ujung 22351, Jl. D.I Panjaitan, Lumban Bulbul, Kec. Balige, Toba, Sumatera Utara 22312</span>
        </p>
      </section>

      <section>
        <h2>Hubungi Kami</h2>
        <ul class="site-home-footer-contact-list">
          <li>
            <i class="fa fa-phone" aria-hidden="true"></i>
            <span class="site-home-footer-contact-details">
              <span class="site-home-footer-contact-name">Pdt Hasannudin</span>
              <a href="tel:+6281361589112">(081361589112)</a>
            </span>
          </li>
          <li>
            <i class="fa fa-phone" aria-hidden="true"></i>
            <span class="site-home-footer-contact-details">
              <span class="site-home-footer-contact-name">St. H Siahaan</span>
              <a href="tel:+6282162118932">(082162118932)</a>
            </span>
          </li>
          <li>
            <i class="fa fa-phone" aria-hidden="true"></i>
            <span class="site-home-footer-contact-details">
              <span class="site-home-footer-contact-name">St. F Simangunsong</span>
              <a href="tel:+6282161746898">(082161746898)</a>
            </span>
          </li>
        </ul>
      </section>

      <section>
        <h2>Tautan Cepat</h2>
        <ul class="site-home-footer-links">
          <li><a href="index.php">Beranda</a></li>
          <li><a href="index.php#jadwal-ibadah">Jadwal Ibadah</a></li>
          <li><a href="Warta Jemaat.php">Warta Jemaat</a></li>
          <li><a href="Galeri.php">Galeri</a></li>
        </ul>
        <div class="site-home-social-links" aria-label="Media sosial">
          <a href="javascript:;" aria-label="Facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a>
          <a href="javascript:;" aria-label="YouTube"><i class="fa fa-youtube" aria-hidden="true"></i></a>
          <a href="javascript:;" aria-label="Instagram"><i class="fa fa-instagram" aria-hidden="true"></i></a>
        </div>
      </section>
    </div>
  </div>
  <div class="site-home-footer-bottom">
    <div class="container">© 2025 HKBP Tiberias. Dibuat oleh Agnes, Boas, Sri</div>
  </div>
</footer>
<button class="site-home-back-top" type="button" aria-label="Kembali ke atas" aria-hidden="true" tabindex="-1">
  <i class="fa fa-arrow-up" aria-hidden="true"></i>
</button>
<script>
  (function () {
    var footer = document.querySelector('.site-home-footer');
    var backToTop = document.querySelector('.site-home-back-top');
    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (footer) {
      footer.classList.add('site-home-footer-reveal');

      if (reducedMotion || !('IntersectionObserver' in window)) {
        footer.classList.add('is-visible');
      } else {
        var footerObserver = new IntersectionObserver(function (entries, observer) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              footer.classList.add('is-visible');
              observer.unobserve(entry.target);
            }
          });
        }, { threshold: 0.08 });

        footerObserver.observe(footer);
      }
    }

    if (!backToTop) return;

    var updateBackToTop = function () {
      var isVisible = window.scrollY > 300;
      var footerBounds = footer ? footer.getBoundingClientRect() : null;

      if (isVisible && footerBounds && footerBounds.top < window.innerHeight && footerBounds.bottom > 0) {
        var buttonTop = footerBounds.top - 58;
        if (buttonTop < 0) isVisible = false;
        else backToTop.style.bottom = (window.innerHeight - buttonTop - 46) + 'px';
      } else {
        backToTop.style.bottom = '24px';
      }

      backToTop.classList.toggle('is-visible', isVisible);
      backToTop.setAttribute('aria-hidden', String(!isVisible));
      backToTop.tabIndex = isVisible ? 0 : -1;
    };

    window.addEventListener('scroll', updateBackToTop, { passive: true });
    window.addEventListener('resize', updateBackToTop);
    updateBackToTop();

    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
    });
  })();
</script>
