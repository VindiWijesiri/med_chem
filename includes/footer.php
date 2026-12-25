  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col footer-col--brand">
          <div class="footer-brand-row">
            <a href="index.php" class="brand-lockup">
              <img src="assets/images/medchem-logo.svg" alt="MedChem Laboratory Logo" class="brand-logo brand-logo--footer" width="44" height="48" loading="lazy" decoding="async">
              <div class="brand-text">
                <span class="brand-title">MedChem Laboratory</span>
                <span class="brand-subtitle">Chemical and Medical Laboratory</span>
              </div>
            </a>
            <a href="tel:0117790140" class="footer-mobile-phone">011 7790140</a>
          </div>
          <p class="footer-tagline">
            Precision analytical chemistry and clinical diagnostics in Moratuwa, Sri Lanka.
          </p>
          <p class="footer-mobile-meta">
            Moratuwa, Sri Lanka &bull; Daily 7.00 a.m – 7.00 p.m
          </p>
        </div>

        <div class="footer-col footer-col--pages">
          <h3 class="footer-heading">Pages</h3>
          <ul class="footer-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="services.php"><span class="hide-xs">Laboratory </span>Services</a></li>
            <li><a href="quality-policy.php">Quality<span class="hide-xs"> Policy</span></a></li>
            <li><a href="training-consultancy.php">Training<span class="hide-xs"> &amp; Consultancy</span></a></li>
            <li><a href="about.php">About<span class="hide-xs"> Us</span></a></li>
            <li><a href="contact.php">Contact<span class="hide-xs"> Us</span></a></li>
          </ul>
        </div>

        <div class="footer-col footer-col--divisions">
          <h3 class="footer-heading">Divisions</h3>
          <ul class="footer-links">
            <li><a href="services.php?division=chemistry-laboratory#chemistry">Chemistry Laboratory</a></li>
            <li><a href="services.php?division=chemistry-laboratory#chemistry">Water &amp; Wastewater</a></li>
            <li><a href="services.php?division=chemistry-laboratory#chemistry">Food &amp; Environmental</a></li>
            <li><a href="services.php?division=medical-laboratory#medical">Medical Laboratory</a></li>
            <li><a href="services.php?division=medical-laboratory#medical">Blood &amp; Urine Testing</a></li>
          </ul>
        </div>

        <div class="footer-col footer-col--visit">
          <h3 class="footer-heading">Visit &amp; Hours</h3>
          <ul class="footer-contact">
            <li>Moratuwa, Sri Lanka</li>
            <li><a href="tel:0117790140" style="color:#FAF9F6;font-weight:700;font-size:1.05rem;">011 7790140</a></li>
            <li>Monday – Sunday<br>7.00 a.m to 7.00 p.m</li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> MedChem Laboratory.<span class="hide-xs"> All rights reserved.</span></p>
        <p>Developed by <a href="https://www.facebook.com/chandilagroups/" target="_blank" rel="noopener noreferrer" class="chandila-link">Chandila</a></p>
      </div>
    </div>
  </footer>

  <div class="mobile-quick-bar" aria-label="Quick Actions">
    <a href="tel:0117790140" class="mobile-quick-bar__btn">011 7790140</a>
    <a href="services.php" class="mobile-quick-bar__btn">Services</a>
    <a href="contact.php#inquiry-form" class="mobile-quick-bar__btn mobile-quick-bar__btn--primary">Book Test</a>
  </div>

  <button type="button" class="back-to-top" id="backToTop" aria-label="Back to top">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
  </button>

  <script src="assets/js/main.js?v=<?= @filemtime(__DIR__ . '/../assets/js/main.js') ?: '1' ?>" defer></script>
</body>
</html>
