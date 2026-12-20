<?php
require_once __DIR__ . '/../config/helpers.php';
$pageTitle = 'Contact Us — Aurelia Salon';
include __DIR__ . '/../includes/header.php';
?>
<main class="section" style="padding-top:8rem;">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Concierge &amp; Location</span>
      <h1 class="section-title">Contact Aurelia Salon</h1>
      <p class="section-subtitle">Reach our salon concierge for appointments, bridal consultations, or personalised styling advice.</p>
    </div>

    <div class="about-grid" style="align-items:start;">
      <div class="booking-card">
        <h2 style="font-family:var(--font-serif);font-size:1.75rem;margin-top:0;">Salon Information</h2>
        <div style="display:grid;gap:0.9rem;font-size:0.95rem;">
          <div><strong>Address:</strong> <?= h(SALON_CONTACT['address']) ?></div>
          <div><strong>Phone:</strong> <?= h(SALON_CONTACT['phone']) ?></div>
          <div><strong>WhatsApp:</strong> <a href="https://wa.me/<?= h(SALON_CONTACT['whatsapp']) ?>" target="_blank" style="color:var(--gold);"><?= h(SALON_CONTACT['whatsapp_display']) ?></a></div>
          <div><strong>Email:</strong> <?= h(SALON_CONTACT['email']) ?></div>
          <div>
            <strong>Business Hours:</strong>
            <ul style="margin:0.4rem 0 0 1.2rem;padding:0;color:var(--text-muted);">
              <?php foreach (SALON_CONTACT['hours'] as $hr): ?>
                <li><?= h($hr) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <div style="margin-top:1.5rem;padding:2rem;border-radius:14px;background:var(--bg-elevated);border:1px dashed var(--gold);text-align:center;color:var(--text-muted);">
          <strong>Google Maps Embed Placeholder</strong><br>
          Embed verified branch Google Maps iframe here once exact coordinates are provided.
        </div>
      </div>

      <form id="contact-form" class="booking-card">
        <h2 style="font-family:var(--font-serif);font-size:1.75rem;margin-top:0;">Send Us a Message</h2>
        <div style="display:grid;gap:0.9rem;">
          <input type="text" name="name" class="form-control" placeholder="Full Name *" required>
          <input type="email" name="email" class="form-control" placeholder="Email Address *" required>
          <input type="tel" name="phone" class="form-control" placeholder="Phone Number">
          <input type="text" name="subject" class="form-control" placeholder="Subject">
          <textarea name="message" rows="4" class="form-control" placeholder="Your Message *" required></textarea>
          <button type="submit" class="btn btn-gold">Send Message</button>
        </div>
      </form>
    </div>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
