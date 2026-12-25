<?php
$pageTitle = 'MedChem Laboratory | Chemical and Medical Laboratory';
$pageDescription = 'MedChem Laboratory in Moratuwa, Sri Lanka — Chemistry Laboratory and Medical Laboratory.';
require_once __DIR__ . '/includes/header.php';

$allServices = getLabServices();
$featuredServices = array_values(array_filter($allServices, fn($s) => !empty($s['is_featured'])));
?>

<!-- 1. CINEMATIC VIDEO HERO -->
<section class="hero-editorial">
  <div class="hero-media-layer" aria-hidden="true">
    <img src="assets/images/about-facility.jpg" alt="" class="hero-poster" width="1344" height="756" fetchpriority="high" decoding="async">
    <canvas id="heroMolecularCanvas" class="hero-canvas"></canvas>
    <video class="hero-video" autoplay muted loop playsinline preload="none" data-src="assets/video/medchem-hero.mp4"></video>
    <div class="hero-overlay"></div>
  </div>

  <div class="container hero-inner">
    <span class="kicker" style="color:#38BDF8;">Moratuwa, Sri Lanka</span>
    <h1 class="hero-headline">
      Analytical <em>Precision.</em><br>Clinical Clarity.
    </h1>

    <div class="hero-bottom-row">
      <p class="hero-subcopy">
        Dual-division chemical and medical testing for environmental safety, food quality, and healthcare.
      </p>
      <div class="hero-actions">
        <a href="services.php" class="btn btn-light">Explore Services</a>
        <a href="contact.php#inquiry-form" class="btn btn-outline" style="color:#FAF9F6;border-color:rgba(242,239,233,0.35);">Book a Test</a>
      </div>
    </div>
  </div>

  <!-- Architectural Bottom Index Bar -->
  <div class="hero-index-bar">
    <div class="container hero-index-grid">
      <a href="services.php?division=chemistry-laboratory#chemistry" class="hero-index-cell">
        <span>01 / Division</span>
        <strong>Chemistry Laboratory</strong>
      </a>
      <a href="services.php?division=medical-laboratory#medical" class="hero-index-cell">
        <span>02 / Division</span>
        <strong>Medical Laboratory</strong>
      </a>
      <a href="tel:0117790140" class="hero-index-cell">
        <span>Lab Hotline</span>
        <strong>011 7790140</strong>
      </a>
      <div class="hero-index-cell">
        <span>Open Daily</span>
        <strong>Mon–Sun, 7.00 a.m – 7.00 p.m</strong>
      </div>
    </div>
  </div>
</section>

<!-- 2. MARQUEE TICKER -->
<div class="marquee-strip" aria-hidden="true">
  <div class="marquee-track">
    <span class="marquee-item">Water &amp; Wastewater Analysis</span>
    <span class="marquee-item">&bull;</span>
    <span class="marquee-item">Food &amp; Beverage Testing</span>
    <span class="marquee-item">&bull;</span>
    <span class="marquee-item">Clinical Blood Diagnostics</span>
    <span class="marquee-item">&bull;</span>
    <span class="marquee-item">Urinalysis &amp; Microbiology</span>
    <span class="marquee-item">&bull;</span>
    <span class="marquee-item">ISO-Aligned Quality Control</span>
    <span class="marquee-item">&bull;</span>
    <span class="marquee-item">Water &amp; Wastewater Analysis</span>
    <span class="marquee-item">&bull;</span>
    <span class="marquee-item">Food &amp; Beverage Testing</span>
    <span class="marquee-item">&bull;</span>
    <span class="marquee-item">Clinical Blood Diagnostics</span>
    <span class="marquee-item">&bull;</span>
    <span class="marquee-item">Urinalysis &amp; Microbiology</span>
  </div>
</div>

<!-- 3. TWO SPECIALISED DIVISIONS (Editorial Split Cards) -->
<section class="section-space">
  <div class="container">
    <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:44px;" class="reveal">
      <div>
        <span class="kicker">Two Specialised Divisions</span>
        <h2 class="section-heading">Dedicated Science, <em>Segregated</em> Facilities</h2>
      </div>
      <a href="services.php" class="btn btn-outline btn-sm">All Services &rarr;</a>
    </div>

    <div class="arch-grid-2" style="border:none;gap:28px;">
      <article class="editorial-card reveal">
        <div class="editorial-card__media">
          <img src="assets/images/chemistry-lab.jpg" alt="Chemistry Laboratory" width="1344" height="756" loading="lazy" decoding="async">
        </div>
        <div class="editorial-card__body">
          <span class="index-num">01</span>
          <h3 style="font-size:1.5rem;font-weight:700;margin:10px 0 8px;">Chemistry Laboratory</h3>
          <p style="color:var(--text-secondary);font-size:0.95rem;margin-bottom:20px;">
            Water, wastewater, food, and chemical &amp; environmental sample analysis.
          </p>
          <a href="services.php?division=chemistry-laboratory#chemistry" class="btn btn-outline btn-sm">View Chemistry Tests &rarr;</a>
        </div>
      </article>

      <article class="editorial-card reveal">
        <div class="editorial-card__media">
          <img src="assets/images/medical-lab.jpg" alt="Medical Laboratory" width="1344" height="756" loading="lazy" decoding="async">
        </div>
        <div class="editorial-card__body">
          <span class="index-num">02</span>
          <h3 style="font-size:1.5rem;font-weight:700;margin:10px 0 8px;">Medical Laboratory</h3>
          <p style="color:var(--text-secondary);font-size:0.95rem;margin-bottom:20px;">
            Clinical diagnostics including blood testing, biochemistry, and urinalysis.
          </p>
          <a href="services.php?division=medical-laboratory#medical" class="btn btn-outline btn-sm">View Medical Tests &rarr;</a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- 4. INTERACTIVE TEST DIRECTORY PREVIEW -->
<section class="section-space hairline-top" style="background:var(--bg-secondary);">
  <div class="container">
    <div class="toolbar-row reveal">
      <div>
        <span class="kicker">Selected Assays</span>
        <h2 class="section-heading">Core <em>Testing</em> Directory</h2>
      </div>
      <div class="tab-bar" role="group" aria-label="Filter Division">
        <button type="button" class="tab-btn is-active" data-filter-division="all">All</button>
        <button type="button" class="tab-btn" data-filter-division="chemistry-laboratory">Chemistry</button>
        <button type="button" class="tab-btn" data-filter-division="medical-laboratory">Medical</button>
      </div>
    </div>

    <div class="reveal">
      <?php foreach ($featuredServices as $srv): ?>
        <div class="spec-row" data-service-card data-division="<?= e($srv['division_slug']) ?>">
          <div>
            <span class="spec-row__cat"><?= e($srv['division_name']) ?></span>
            <div class="spec-row__title"><?= e($srv['title']) ?></div>
          </div>
          <div class="spec-row__params"><?= e($srv['parameters']) ?></div>
          <div class="spec-row__tat"><?= e($srv['turnaround_time']) ?></div>
          <a href="contact.php?division=<?= urlencode($srv['division_name']) ?>&subject=<?= urlencode($srv['title']) ?>#inquiry-form" class="btn btn-outline btn-sm">Book</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. EDITORIAL FACILITY FEATURE -->
<section class="section-space">
  <div class="container split-editorial">
    <div class="split-editorial__img reveal">
      <img src="assets/images/about-facility.jpg" alt="MedChem Laboratory Moratuwa" width="1344" height="756" loading="lazy" decoding="async">
    </div>
    <div class="reveal">
      <span class="kicker">Quality &amp; Care</span>
      <h2 class="section-heading">Built on <em>Verified</em> Standards</h2>
      <p class="lead-copy">
        Every report is backed by calibrated instrumentation, daily quality controls, and dual-tier technical sign-off.
      </p>
      <div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:28px;">
        <a href="quality-policy.php" class="btn btn-primary btn-sm">Quality Policy</a>
        <a href="training-consultancy.php" class="btn btn-outline btn-sm">Training &amp; Consultancy</a>
      </div>
    </div>
  </div>
</section>

<!-- 6. CTA BAND -->
<section class="section-space" style="padding-top:0;">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <span class="kicker" style="color:#FB713A;">Open 7 Days</span>
        <h2 class="section-heading" style="color:#FAF9F6;margin-top:8px;">Ready for <em>Testing?</em></h2>
        <p style="color:rgba(242,239,233,0.75);margin-top:8px;">
          Moratuwa, Sri Lanka &bull; Monday – Sunday, 7.00 a.m to 7.00 p.m
        </p>
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:12px;">
        <a href="tel:0117790140" class="btn btn-outline" style="color:#FAF9F6;border-color:rgba(242,239,233,0.35);">Call 011 7790140</a>
        <a href="contact.php#inquiry-form" class="btn btn-light">Book Online</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
