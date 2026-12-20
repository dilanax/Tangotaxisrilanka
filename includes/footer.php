  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <?= render_logo('dark') ?>
          <p style="color:rgba(250,247,242,0.72);margin:1rem 0 1.25rem;max-width:320px;">
            Your Style. Your Confidence. Luxury precision haircuts, 3D virtual style previews, and bespoke beauty care in Sri Lanka.
          </p>
          <div style="display:flex;gap:0.6rem;">
            <a href="#contact" class="icon-btn" aria-label="Instagram">IG</a>
            <a href="#contact" class="icon-btn" aria-label="Facebook">FB</a>
            <a href="#contact" class="icon-btn" aria-label="TikTok">TT</a>
          </div>
        </div>

        <div>
          <h4 class="footer-heading">Quick Links</h4>
          <ul class="footer-links">
            <li><a href="/#home">Home</a></li>
            <li><a href="/#haircuts">Popular Haircuts</a></li>
            <li><a href="/#studio">3D Hairstyle Studio</a></li>
            <li><a href="/#packages">Salon Packages</a></li>
            <li><a href="/#appointment">Book Appointment</a></li>
            <li><a href="/admin">Admin Dashboard</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer-heading">Popular Services</h4>
          <ul class="footer-links">
            <li><a href="/#services">Men's Haircuts &amp; Fades</a></li>
            <li><a href="/#services">Women's Layered Cuts</a></li>
            <li><a href="/#services">Hair Colouring</a></li>
            <li><a href="/#services">Beard Grooming</a></li>
            <li><a href="/#services">Bridal Dressing</a></li>
            <li><a href="/#services">Scalp Treatments</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer-heading">Visit &amp; Hours</h4>
          <ul class="footer-links" style="color:rgba(250,247,242,0.75);font-size:0.88rem;">
            <li><?= h(SALON_CONTACT['address']) ?></li>
            <li>Phone: <?= h(SALON_CONTACT['phone']) ?></li>
            <li>Email: <?= h(SALON_CONTACT['email']) ?></li>
            <?php foreach (SALON_CONTACT['hours'] as $hr): ?>
              <li><?= h($hr) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <div>
          &copy; <?= date('Y') ?> Aurelia Salon. All rights reserved.
          &nbsp;·&nbsp; <a href="/privacy-policy">Privacy Policy</a>
          &nbsp;·&nbsp; <a href="/terms">Terms &amp; Conditions</a>
        </div>
        <div style="color:#C9A66B;font-weight:600;">
          Designed &amp; Developed by KodeFlow – Software Solutions
        </div>
      </div>
    </div>
  </footer>

  <button type="button" class="scroll-top-btn" id="scroll-top-btn" aria-label="Back to top" title="Back to top">↑</button>

  <div class="fab-stack" aria-label="Quick Contact Actions">
    <button type="button" class="fab-btn fab-chat" id="chat-launcher" aria-label="Chat with AI" data-tooltip="Chat with AI">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        <path d="M8 10h.01"/><path d="M12 10h.01"/><path d="M16 10h.01"/>
      </svg>
    </button>

    <a href="https://wa.me/<?= h(SALON_CONTACT['whatsapp']) ?>?text=Hello%20Aurelia%20Salon%2C%20I%20would%20like%20to%20book%20an%20appointment." target="_blank" rel="noopener" class="fab-btn fab-whatsapp" aria-label="WhatsApp" data-tooltip="WhatsApp">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.08c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.14-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.93-4.37-.15-.19-1.18-1.57-1.18-3 0-1.43.75-2.13 1.01-2.42.27-.29.58-.36.77-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.19-.15.31-.29.48-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.26 1.63 2.03 1.12 1 2.07 1.31 2.36 1.46.29.15.46.12.63-.07.17-.19.73-.85.92-1.14.19-.29.39-.24.65-.14.27.1 1.69.8 1.98.94.29.15.48.22.55.34.07.12.07.7-.17 1.38z"/></svg>
    </a>
  </div>

  <aside class="chat-drawer" id="chat-drawer" aria-label="Aurelia Salon Concierge">
    <div class="chat-header">
      <div>
        <div style="font-family:var(--font-serif);font-size:1.05rem;font-weight:700;color:#C9A66B;">Aurelia Salon Desk</div>
        <div style="font-size:0.72rem;color:rgba(255,255,255,0.72);">Quick Answers &amp; Booking Help</div>
      </div>
      <button type="button" id="chat-close" style="background:none;border:none;color:#FFFFFF;font-size:1.1rem;cursor:pointer;" aria-label="Close chat">✕</button>
    </div>
    <div class="chat-messages" id="chat-messages">
      <div class="chat-msg bot">
        Welcome to <strong>Aurelia Salon</strong>! Ask me about haircut prices, services, stylists, salon hours, or booking your appointment.
      </div>
    </div>
    <div class="chat-chips">
      <button type="button" class="pill-btn" style="font-size:0.72rem;padding:0.3rem 0.65rem;" data-chat-q="What are your haircut prices?">Haircut Prices</button>
      <button type="button" class="pill-btn" style="font-size:0.72rem;padding:0.3rem 0.65rem;" data-chat-q="What services do you offer?">Services</button>
      <button type="button" class="pill-btn" style="font-size:0.72rem;padding:0.3rem 0.65rem;" data-chat-q="Where are you located and hours?">Location &amp; Hours</button>
      <button type="button" class="pill-btn" style="font-size:0.72rem;padding:0.3rem 0.65rem;" data-chat-q="How do I book an appointment?">How to Book</button>
    </div>
    <form class="chat-input-row" id="chat-form">
      <input type="text" id="chat-input" class="form-control" style="padding:0.5rem 0.75rem;font-size:0.84rem;" placeholder="Ask anything about Aurelia Salon..." required>
      <button type="submit" class="btn btn-gold btn-sm">Send</button>
    </form>
  </aside>

  <div class="mobile-sticky-book">
    <a href="/#appointment" class="btn btn-gold" style="width:100%;">Book Appointment Now</a>
  </div>

  <!-- Modular 5-Step Hair-Colour Preview Modal -->
  <div class="modal-backdrop" id="colour-process-modal" role="dialog" aria-modal="true" aria-label="Hair Colour Process Preview">
    <div class="modal-box" style="max-width:780px;">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
        <div style="display:flex;align-items:center;gap:0.75rem;">
          <span id="cp-shade-orb" style="width:36px;height:36px;border-radius:50%;border:2px solid var(--gold);display:inline-block;"></span>
          <div>
            <h3 id="cp-shade-title" style="font-family:var(--font-serif);font-size:1.6rem;margin:0;">Espresso Brown</h3>
            <div id="cp-shade-meta" style="font-size:0.8rem;color:var(--text-muted);"></div>
          </div>
        </div>
        <button type="button" class="pill-btn" data-close-colour-modal>✕</button>
      </div>

      <div id="cp-shade-switcher" class="swatch-row" style="margin-bottom:1rem;"></div>
      <div id="cp-step-bar" class="wizard-steps" style="margin-bottom:1rem;"></div>

      <div class="about-grid" style="gap:1.25rem;align-items:stretch;">
        <div style="border-radius:14px;overflow:hidden;border:1px solid var(--border-subtle);background:#111;position:relative;min-height:220px;">
          <video autoplay muted loop playsinline style="width:100%;height:100%;object-fit:cover;display:block;">
            <source src="/assets/videos/hero-salon.mp4" type="video/mp4">
          </video>
          <span style="position:absolute;bottom:0.6rem;left:0.6rem;background:rgba(17,17,17,0.78);color:#FAF7F2;font-size:0.72rem;padding:0.25rem 0.6rem;border-radius:999px;">Salon Application Loop</span>
        </div>

        <div style="display:flex;flex-direction:column;justify-content:space-between;gap:0.85rem;">
          <div id="cp-step-detail" style="padding:1rem;border-radius:12px;background:var(--bg-elevated);border:1px solid var(--border-subtle);font-size:0.9rem;line-height:1.5;"></div>

          <div style="display:flex;align-items:center;gap:0.85rem;padding:0.85rem 1rem;border-radius:12px;border:1px solid var(--border-subtle);">
            <img id="cp-result-img" src="/assets/images/about-salon.png" alt="Shade result preview" style="width:54px;height:54px;border-radius:10px;object-fit:cover;">
            <div style="flex:1;">
              <div style="font-size:0.74rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted);font-weight:700;">Processing Timer</div>
              <div id="cp-timer-display" style="font-family:var(--font-serif);font-size:1.6rem;font-weight:700;">30:00</div>
            </div>
            <div style="display:flex;gap:0.35rem;">
              <button type="button" class="pill-btn" id="cp-timer-toggle" style="padding:0.4rem 0.75rem;font-size:0.76rem;">Start Timer</button>
              <button type="button" class="pill-btn" id="cp-timer-reset" style="padding:0.4rem 0.75rem;font-size:0.76rem;">Reset</button>
            </div>
          </div>

          <button type="button" class="btn btn-gold" id="cp-book-btn" style="width:100%;">Book This Shade</button>
        </div>
      </div>
    </div>
  </div>

  <script src="/assets/js/studio3d.js"></script>
  <script src="/assets/js/colourPreviewModal.js"></script>
  <script src="/assets/js/app.js"></script>
</body>
</html>
