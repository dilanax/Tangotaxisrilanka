<?php
require_once __DIR__ . '/../config/helpers.php';
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$isPrivacy = $uri === '/privacy-policy';
$pageTitle = ($isPrivacy ? 'Privacy Policy' : 'Terms & Conditions') . ' — Aurelia Salon';
include __DIR__ . '/../includes/header.php';
?>
<main class="section" style="padding-top:8rem;">
  <div class="container" style="max-width:800px;">
    <span class="eyebrow">Legal</span>
    <h1 class="section-title"><?= $isPrivacy ? 'Privacy Policy' : 'Terms & Conditions' ?></h1>
    <div class="booking-card">
      <?php if ($isPrivacy): ?>
        <p>Aurelia Salon respects your privacy. Customer appointment details (name, phone, email, and styling notes) are used solely to manage salon bookings and consultations.</p>
        <p>Optional photos uploaded in the Virtual Hairstyle Studio are processed strictly within your browser for local preview and cropping and are never permanently stored on our servers without explicit consent.</p>
      <?php else: ?>
        <p>Appointments are subject to stylist availability. We kindly request at least 4 hours notice for rescheduling or cancellations.</p>
        <p>Sample LKR pricing shown on the website is configurable by salon administration and confirmed at booking.</p>
      <?php endif; ?>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
