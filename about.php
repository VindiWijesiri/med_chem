<?php
$pageTitle = 'About Us | MedChem Laboratory';
$pageDescription = 'About MedChem Laboratory in Moratuwa, Sri Lanka — Chemistry and Medical Laboratory divisions.';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <img src="assets/images/banner-about.jpg" alt="" class="page-banner__bg" aria-hidden="true">
  <div class="page-banner__overlay" aria-hidden="true"></div>
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a><span>/</span><span>About Us</span></div>
    <span class="kicker">Moratuwa, Sri Lanka</span>
    <h1 class="display-title" style="margin-top:10px;">About <em>MedChem</em></h1>
    <p class="lead-copy">
      A dual-discipline chemical and medical laboratory supporting environmental safety, food quality, and healthcare.
    </p>
  </div>
</section>

<section class="section-space">
  <div class="container split-editorial">
    <div class="reveal">
      <span class="kicker">Our Purpose</span>
      <h2 class="section-heading">Two Disciplines, <em>One</em> Standard</h2>
      <p class="lead-copy">
        Operating from Moratuwa, MedChem Laboratory houses segregated Chemistry and Medical divisions—combining industrial-grade analytical testing with rapid clinical diagnostics.
      </p>
      <div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:26px;">
        <a href="services.php" class="btn btn-primary btn-sm">Our Services</a>
        <a href="contact.php" class="btn btn-outline btn-sm">Contact Us</a>
      </div>
    </div>
    <div class="split-editorial__img reveal">
      <img src="assets/images/about-facility.jpg" alt="MedChem Laboratory Facility">
    </div>
  </div>
</section>

<section class="section-space hairline-top" style="background:var(--bg-secondary);">
  <div class="container">
    <div class="arch-grid-3 reveal">
      <div class="arch-cell" style="border:1px solid var(--border-hairline);">
        <span class="index-num">01</span>
        <h3 style="font-size:1.2rem;font-weight:700;margin:12px 0 8px;">Our Vision</h3>
        <p style="color:var(--text-secondary);font-size:0.92rem;">To be Sri Lanka’s benchmark for reliable chemical and clinical laboratory reporting.</p>
      </div>
      <div class="arch-cell" style="border:1px solid var(--border-hairline);">
        <span class="index-num">02</span>
        <h3 style="font-size:1.2rem;font-weight:700;margin:12px 0 8px;">Our Mission</h3>
        <p style="color:var(--text-secondary);font-size:0.92rem;">Delivering accurate, reproducible data through calibrated instruments and validated SOPs.</p>
      </div>
      <div class="arch-cell" style="border:1px solid var(--border-hairline);">
        <span class="index-num">03</span>
        <h3 style="font-size:1.2rem;font-weight:700;margin:12px 0 8px;">Open Daily</h3>
        <p style="color:var(--text-secondary);font-size:0.92rem;">Monday – Sunday, 7.00 a.m to 7.00 p.m in Moratuwa &bull; Tel: 011 7790140.</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
