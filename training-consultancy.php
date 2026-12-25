<?php
$pageTitle = 'Training & Consultancy | MedChem Laboratory';
$pageDescription = 'Technical laboratory training workshops and ISO-aligned scientific consultancy by MedChem Laboratory.';
require_once __DIR__ . '/includes/header.php';

$programs = getTrainingPrograms();
$formFeedback = null;
$formError = null;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['submit_consultancy'])) {
    $org = trim($_POST['organization_name'] ?? '');
    $person = trim($_POST['contact_person'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $ptype = ($_POST['program_type'] ?? 'Training') === 'Consultancy' ? 'Consultancy' : 'Training';
    $ptitle = trim($_POST['program_title'] ?? '');
    $participants = max(1, (int)($_POST['participants_count'] ?? 1));
    $notes = trim($_POST['notes'] ?? '');

    if ($org === '' || $person === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '') {
        $formError = 'Please complete all required fields with a valid email address.';
    } else {
        $pdo = getDbConnection();
        if ($pdo) {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO consultancy_requests
                     (organization_name, contact_person, email, phone, program_type, program_title, participants_count, notes)
                     VALUES (:org, :person, :email, :phone, :ptype, :ptitle, :participants, :notes)'
                );
                $stmt->execute([
                    ':org' => $org, ':person' => $person, ':email' => $email, ':phone' => $phone,
                    ':ptype' => $ptype, ':ptitle' => $ptitle ?: 'General Inquiry',
                    ':participants' => $participants, ':notes' => $notes,
                ]);
                $formFeedback = 'Request recorded. Our technical coordinator will contact you shortly.';
            } catch (PDOException $e) {
                $formFeedback = 'Request received. For urgent inquiries, call 011 7790140.';
            }
        } else {
            $formFeedback = 'Request received, ' . e($person) . '. (Import database/medchem.sql in phpMyAdmin to store submissions.)';
        }
    }
}
?>

<section class="page-banner">
  <img src="assets/images/banner-training.jpg" alt="" class="page-banner__bg" width="1344" height="756" fetchpriority="high" decoding="async" aria-hidden="true">
  <div class="page-banner__overlay" aria-hidden="true"></div>
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a><span>/</span><span>Training &amp; Consultancy</span></div>
    <span class="kicker">Knowledge &amp; Advisory</span>
    <h1 class="display-title" style="margin-top:10px;">Training &amp; <em>Consultancy</em></h1>
    <p class="lead-copy">
      Hands-on laboratory workshops and ISO-aligned technical advisory for industry and healthcare teams.
    </p>
  </div>
</section>

<section class="section-space">
  <div class="container">
    <div class="reveal" style="margin-bottom:56px;">
      <?php foreach ($programs as $prog): ?>
        <div class="spec-row">
          <div>
            <span class="spec-row__cat"><?= e($prog['type']) ?> &bull; <?= e($prog['duration']) ?></span>
            <div class="spec-row__title"><?= e($prog['title']) ?></div>
          </div>
          <div class="spec-row__params">
            <?= e($prog['description']) ?>
            <div style="margin-top:6px;font-size:0.8rem;color:var(--text-muted);">Audience: <?= e($prog['audience']) ?></div>
          </div>
          <div class="spec-row__tat"><?= e($prog['deliverables']) ?></div>
          <a href="#consultancy-form" class="btn btn-outline btn-sm">Inquire</a>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="form-panel reveal" id="consultancy-form">
      <span class="kicker">Custom Proposal</span>
      <h2 class="section-heading" style="margin-bottom:24px;">Request a <em>Workshop</em> or Advisory</h2>

      <?php if ($formFeedback): ?>
        <div class="form-alert"><?= $formFeedback ?></div>
      <?php elseif ($formError): ?>
        <div class="form-alert form-alert--error"><?= e($formError) ?></div>
      <?php endif; ?>

      <form method="POST" action="training-consultancy.php#consultancy-form" class="form-grid">
        <div class="form-group">
          <label for="organization_name">Organization *</label>
          <input type="text" id="organization_name" name="organization_name" class="form-control" required placeholder="Company or Institution">
        </div>
        <div class="form-group">
          <label for="contact_person">Contact Person *</label>
          <input type="text" id="contact_person" name="contact_person" class="form-control" required placeholder="Full name">
        </div>
        <div class="form-group">
          <label for="email">Email *</label>
          <input type="email" id="email" name="email" class="form-control" required placeholder="name@company.lk">
        </div>
        <div class="form-group">
          <label for="phone">Phone *</label>
          <input type="tel" id="phone" name="phone" class="form-control" required placeholder="07X XXX XXXX">
        </div>
        <div class="form-group">
          <label for="program_type">Type</label>
          <select id="program_type" name="program_type" class="form-control">
            <option value="Training">Technical Training</option>
            <option value="Consultancy">Laboratory Consultancy</option>
          </select>
        </div>
        <div class="form-group">
          <label for="participants_count">Participants</label>
          <input type="number" id="participants_count" name="participants_count" class="form-control" min="1" value="5">
        </div>
        <div class="form-group form-group--full">
          <label for="program_title">Topic of Interest</label>
          <input type="text" id="program_title" name="program_title" class="form-control" placeholder="e.g. ISO 17025 Audit / Effluent Advisory">
        </div>
        <div class="form-group form-group--full">
          <label for="notes">Notes</label>
          <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Preferred dates or scope..."></textarea>
        </div>
        <div class="form-group form-group--full">
          <button type="submit" name="submit_consultancy" class="btn btn-primary" style="justify-self:start;">Submit Request</button>
        </div>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
