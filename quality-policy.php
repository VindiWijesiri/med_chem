<?php
$pageTitle = 'Quality Policy | MedChem Laboratory';
$pageDescription = 'MedChem Laboratory Quality Policy — ISO-aligned analytical and clinical standards, traceability, and verification.';
require_once __DIR__ . '/includes/header.php';

$standards = getQualityStandards();
?>

<section class="page-banner">
  <img src="assets/images/banner-quality.jpg" alt="" class="page-banner__bg" width="1344" height="756" fetchpriority="high" decoding="async" aria-hidden="true">
  <div class="page-banner__overlay" aria-hidden="true"></div>
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a><span>/</span><span>Quality Policy</span></div>
    <span class="kicker">Standards &amp; Ethics</span>
    <h1 class="display-title" style="margin-top:10px;">Quality <em>Policy</em></h1>
    <p class="lead-copy">
      Uncompromising accuracy, impartiality, and traceability across every sample we analyse.
    </p>
  </div>
</section>

<section class="section-space">
  <div class="container">
    <div class="reveal" style="max-width:820px;margin-bottom:56px;">
      <p style="font-family:var(--font-serif);font-size:clamp(1.45rem,2.6vw,2rem);line-height:1.35;color:var(--text-primary);">
        “MedChem Laboratory is committed to delivering accurate, reliable, and quality-driven results through validated methods aligned with <em>ISO/IEC 17025</em> and <em>ISO 15189</em> principles.”
      </p>
    </div>

    <div class="arch-grid-2 reveal" style="margin-bottom:64px;">
      <?php foreach ($standards as $i => $std): ?>
        <article class="arch-cell">
          <span class="index-num">0<?= $i + 1 ?></span>
          <div style="font-family:var(--font-mono);font-size:0.74rem;letter-spacing:0.12em;color:var(--accent-gold);margin-top:12px;">
            <?= e($std['code']) ?> &bull; <?= e($std['pillar']) ?>
          </div>
          <h3 style="font-size:1.25rem;font-weight:700;margin:8px 0 10px;"><?= e($std['title']) ?></h3>
          <p style="color:var(--text-secondary);font-size:0.93rem;"><?= e($std['description']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="reveal" style="margin-bottom:28px;">
      <span class="kicker">Verification Workflow</span>
      <h2 class="section-heading">Three-Stage <em>Control</em></h2>
    </div>

    <div class="arch-grid-3 reveal">
      <div class="arch-cell" style="border:1px solid var(--border-hairline);">
        <span class="kicker">01 / Pre-Analytical</span>
        <h3 style="font-size:1.15rem;font-weight:700;margin:12px 0 8px;">Sample Integrity</h3>
        <p style="color:var(--text-secondary);font-size:0.9rem;">Sterile containers, barcoded chain-of-custody, and strict acceptance checks.</p>
      </div>
      <div class="arch-cell" style="border:1px solid var(--border-hairline);">
        <span class="kicker">02 / Analytical</span>
        <h3 style="font-size:1.15rem;font-weight:700;margin:12px 0 8px;">Calibrated Precision</h3>
        <p style="color:var(--text-secondary);font-size:0.9rem;">Daily internal quality controls, certified standards, and duplicate verification.</p>
      </div>
      <div class="arch-cell" style="border:1px solid var(--border-hairline);">
        <span class="kicker">03 / Post-Analytical</span>
        <h3 style="font-size:1.15rem;font-weight:700;margin:12px 0 8px;">Authorized Sign-Off</h3>
        <p style="color:var(--text-secondary);font-size:0.9rem;">Dual-tier review by qualified scientists prior to confidential report release.</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
