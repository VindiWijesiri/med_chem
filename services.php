<?php
$pageTitle = 'Laboratory Services | MedChem Laboratory';
$pageDescription = 'Chemistry Laboratory (water, wastewater, food & environmental) and Medical Laboratory (clinical blood & urine testing) in Moratuwa.';
require_once __DIR__ . '/includes/header.php';

$selectedDivision = $_GET['division'] ?? 'all';
$services = getLabServices();
$chemistryServices = array_values(array_filter($services, fn($s) => $s['division_slug'] === 'chemistry-laboratory'));
$medicalServices = array_values(array_filter($services, fn($s) => $s['division_slug'] === 'medical-laboratory'));
?>

<section class="page-banner">
  <img src="assets/images/banner-services.jpg" alt="" class="page-banner__bg" width="1344" height="756" fetchpriority="high" decoding="async" aria-hidden="true">
  <div class="page-banner__overlay" aria-hidden="true"></div>
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a><span>/</span><span>Laboratory Services</span></div>
    <span class="kicker">Two Specialised Divisions</span>
    <h1 class="display-title" style="margin-top:10px;">Laboratory <em>Services</em></h1>
    <p class="lead-copy">
      Segregated Chemistry and Medical laboratories delivering validated analytical and diagnostic results.
    </p>
  </div>
</section>

<section class="section-space">
  <div class="container">
    <div class="toolbar-row reveal">
      <div class="tab-bar" role="group" aria-label="Filter Division">
        <button type="button" class="tab-btn <?= $selectedDivision === 'all' ? 'is-active' : '' ?>" data-filter-division="all">All (<?= count($services) ?>)</button>
        <button type="button" class="tab-btn <?= $selectedDivision === 'chemistry-laboratory' ? 'is-active' : '' ?>" data-filter-division="chemistry-laboratory">Chemistry Lab (<?= count($chemistryServices) ?>)</button>
        <button type="button" class="tab-btn <?= $selectedDivision === 'medical-laboratory' ? 'is-active' : '' ?>" data-filter-division="medical-laboratory">Medical Lab (<?= count($medicalServices) ?>)</button>
      </div>

      <div class="search-box">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="search" id="serviceSearch" placeholder="Search test or parameter...">
      </div>
    </div>

    <!-- DIVISION 01: CHEMISTRY LABORATORY -->
    <div id="chemistry" style="margin-bottom:64px;">
      <div class="reveal" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:16px;padding-bottom:18px;border-bottom:1px solid var(--border-strong);">
        <div>
          <span class="kicker">Division 01</span>
          <h2 class="section-heading">Chemistry <em>Laboratory</em></h2>
          <p class="lead-copy">Water, wastewater, food, and chemical &amp; environmental sample analysis.</p>
        </div>
        <a href="contact.php?division=Chemistry+Laboratory#inquiry-form" class="btn btn-primary btn-sm">Request Chemistry Test</a>
      </div>

      <?php foreach ($chemistryServices as $srv): ?>
        <div class="spec-row reveal" data-service-card data-division="chemistry-laboratory"
          style="<?= ($selectedDivision !== 'all' && $selectedDivision !== 'chemistry-laboratory') ? 'display:none;' : '' ?>">
          <div>
            <span class="spec-row__cat"><?= e($srv['category']) ?></span>
            <div class="spec-row__title"><?= e($srv['title']) ?></div>
            <div style="font-size:0.8rem;color:var(--text-muted);margin-top:4px;">Sample: <?= e($srv['sample_type']) ?></div>
          </div>
          <div class="spec-row__params"><?= e($srv['parameters']) ?></div>
          <div class="spec-row__tat"><?= e($srv['turnaround_time']) ?></div>
          <a href="contact.php?division=Chemistry+Laboratory&subject=<?= urlencode($srv['title']) ?>#inquiry-form" class="btn btn-outline btn-sm">Book</a>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- DIVISION 02: MEDICAL LABORATORY -->
    <div id="medical">
      <div class="reveal" style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:16px;padding-bottom:18px;border-bottom:1px solid var(--border-strong);">
        <div>
          <span class="kicker">Division 02</span>
          <h2 class="section-heading">Medical <em>Laboratory</em></h2>
          <p class="lead-copy">Clinical diagnostics including blood testing, biochemistry, and urinalysis.</p>
        </div>
        <a href="contact.php?division=Medical+Laboratory#inquiry-form" class="btn btn-primary btn-sm">Book Clinical Test</a>
      </div>

      <?php foreach ($medicalServices as $srv): ?>
        <div class="spec-row reveal" data-service-card data-division="medical-laboratory"
          style="<?= ($selectedDivision !== 'all' && $selectedDivision !== 'medical-laboratory') ? 'display:none;' : '' ?>">
          <div>
            <span class="spec-row__cat"><?= e($srv['category']) ?></span>
            <div class="spec-row__title"><?= e($srv['title']) ?></div>
            <div style="font-size:0.8rem;color:var(--text-muted);margin-top:4px;">Specimen: <?= e($srv['sample_type']) ?></div>
          </div>
          <div class="spec-row__params"><?= e($srv['parameters']) ?></div>
          <div class="spec-row__tat"><?= e($srv['turnaround_time']) ?></div>
          <a href="contact.php?division=Medical+Laboratory&subject=<?= urlencode($srv['title']) ?>#inquiry-form" class="btn btn-outline btn-sm">Book</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
