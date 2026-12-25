<?php
$pageTitle = 'Contact Us | MedChem Laboratory';
$pageDescription = 'Contact MedChem Laboratory in Moratuwa, Sri Lanka. Call 011 7790140. Open Monday – Sunday 7.00 a.m to 7.00 p.m.';
require_once __DIR__ . '/includes/header.php';

$prefillDivision = $_GET['division'] ?? 'General Inquiry';
$prefillSubject = $_GET['subject'] ?? '';
$contactSuccess = null;
$contactError = null;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['submit_contact'])) {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $division = trim($_POST['division'] ?? 'General Inquiry');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $message === '') {
        $contactError = 'Please complete all required fields with a valid email address.';
    } else {
        $pdo = getDbConnection();
        if ($pdo) {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO contact_inquiries (full_name, email, phone, division, subject, message)
                     VALUES (:full_name, :email, :phone, :division, :subject, :message)'
                );
                $stmt->execute([
                    ':full_name' => $fullName, ':email' => $email, ':phone' => $phone,
                    ':division' => $division, ':subject' => $subject ?: 'Laboratory Inquiry',
                    ':message' => $message,
                ]);
                $contactSuccess = 'Thank you, ' . e($fullName) . '! Your inquiry has been recorded.';
            } catch (PDOException $e) {
                $contactSuccess = 'Inquiry received. For immediate assistance, call 011 7790140.';
            }
        } else {
            $contactSuccess = 'Thank you, ' . e($fullName) . '! Inquiry received. (Import database/medchem.sql in phpMyAdmin to store submissions.)';
        }
    }
}
?>

<section class="page-banner">
  <img src="assets/images/banner-contact.jpg" alt="" class="page-banner__bg" width="1344" height="756" fetchpriority="high" decoding="async" aria-hidden="true">
  <div class="page-banner__overlay" aria-hidden="true"></div>
  <div class="container">
    <div class="breadcrumb"><a href="index.php">Home</a><span>/</span><span>Contact</span></div>
    <span class="kicker">Moratuwa, Sri Lanka</span>
    <h1 class="display-title" style="margin-top:10px;">Contact <em>MedChem</em></h1>
    <p class="lead-copy">
      Sample drop-off, test bookings, and quotations. Open Monday – Sunday, 7.00 a.m to 7.00 p.m.
    </p>
  </div>
</section>

<section class="section-space">
  <div class="container">
    <div class="arch-grid-3 reveal" style="margin-bottom:48px;">
      <div class="arch-cell" style="border:1px solid var(--border-hairline);">
        <span class="kicker">Lab Hotline</span>
        <div style="font-size:1.55rem;font-weight:700;margin-top:10px;">
          <a href="tel:0117790140" style="color:var(--accent-primary);">011 7790140</a>
        </div>
      </div>
      <div class="arch-cell" style="border:1px solid var(--border-hairline);">
        <span class="kicker">Open Hours</span>
        <div style="font-size:1.15rem;font-weight:700;margin-top:10px;">Monday – Sunday</div>
        <div style="color:var(--text-secondary);font-size:0.9rem;">7.00 a.m to 7.00 p.m</div>
      </div>
      <div class="arch-cell" style="border:1px solid var(--border-hairline);">
        <span class="kicker">Location</span>
        <div style="font-size:1.15rem;font-weight:700;margin-top:10px;">Moratuwa, Sri Lanka</div>
        <div style="color:var(--text-secondary);font-size:0.9rem;">Chemistry &amp; Medical Divisions</div>
      </div>
    </div>

    <div class="split-editorial" style="align-items:start;">
      <div class="form-panel reveal" id="inquiry-form">
        <span class="kicker">Test Booking &amp; Inquiry</span>
        <h2 class="section-heading" style="margin-bottom:20px;">Send a <em>Message</em></h2>

        <?php if ($contactSuccess): ?>
          <div class="form-alert"><?= $contactSuccess ?></div>
        <?php elseif ($contactError): ?>
          <div class="form-alert form-alert--error"><?= e($contactError) ?></div>
        <?php endif; ?>

        <form method="POST" action="contact.php#inquiry-form" class="form-grid">
          <div class="form-group">
            <label for="full_name">Full Name *</label>
            <input type="text" id="full_name" name="full_name" class="form-control" required placeholder="Your name">
          </div>
          <div class="form-group">
            <label for="phone">Phone *</label>
            <input type="tel" id="phone" name="phone" class="form-control" required placeholder="07X XXX XXXX">
          </div>
          <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" class="form-control" required placeholder="you@example.com">
          </div>
          <div class="form-group">
            <label for="division">Division</label>
            <select id="division" name="division" class="form-control">
              <option value="Chemistry Laboratory" <?= $prefillDivision === 'Chemistry Laboratory' ? 'selected' : '' ?>>Chemistry Laboratory</option>
              <option value="Medical Laboratory" <?= $prefillDivision === 'Medical Laboratory' ? 'selected' : '' ?>>Medical Laboratory</option>
              <option value="Training & Consultancy" <?= $prefillDivision === 'Training & Consultancy' ? 'selected' : '' ?>>Training &amp; Consultancy</option>
              <option value="General Inquiry" <?= $prefillDivision === 'General Inquiry' ? 'selected' : '' ?>>General Inquiry</option>
            </select>
          </div>
          <div class="form-group form-group--full">
            <label for="subject">Test / Subject</label>
            <input type="text" id="subject" name="subject" class="form-control" value="<?= e($prefillSubject) ?>" placeholder="e.g. Drinking Water Analysis / FBC">
          </div>
          <div class="form-group form-group--full">
            <label for="message">Message *</label>
            <textarea id="message" name="message" rows="4" class="form-control" required placeholder="Test details or preferred visit time..."></textarea>
          </div>
          <div class="form-group form-group--full">
            <button type="submit" name="submit_contact" class="btn btn-primary" style="justify-self:start;">Send Inquiry</button>
          </div>
        </form>
      </div>

      <div class="reveal" style="border:1px solid var(--border-hairline);background:var(--bg-surface);">
        <iframe
          title="MedChem Laboratory Moratuwa Map"
          src="https://www.google.com/maps?q=Moratuwa,Sri+Lanka&output=embed"
          width="100%"
          height="510"
          style="border:0;display:block;"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
