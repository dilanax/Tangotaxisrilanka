<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
get_db();
$loggedIn = is_admin_logged_in();
$pageTitle = 'Admin Dashboard — Aurelia Salon';
include __DIR__ . '/../includes/header.php';
?>
<main class="section" style="padding-top:8rem;min-height:80vh;">
  <div class="container">
    <?php if (!$loggedIn): ?>
      <div class="booking-card" style="max-width:440px;margin:2rem auto;">
        <span class="eyebrow">Secure Access</span>
        <h1 style="font-family:var(--font-serif);font-size:2rem;margin:0 0 0.5rem;">Admin Sign In</h1>
        <p style="font-size:0.86rem;color:var(--text-muted);margin-bottom:1.25rem;">Demo Credentials: <code>admin@aureliasalon.lk</code> / <code>Aurelia@2026</code></p>
        <form id="admin-login-form" style="display:grid;gap:0.9rem;">
          <input type="email" name="email" class="form-control" value="admin@aureliasalon.lk" required>
          <input type="password" name="password" class="form-control" value="Aurelia@2026" required>
          <button type="submit" class="btn btn-gold">Sign In to Dashboard</button>
        </form>
      </div>
      <script>
        document.getElementById('admin-login-form').addEventListener('submit', async (e) => {
          e.preventDefault();
          const data = Object.fromEntries(new FormData(e.target).entries());
          const res = await fetch('/api/admin/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data),
          });
          if (res.ok) location.reload();
          else alert('Invalid admin credentials.');
        });
      </script>
    <?php else: ?>
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:2rem;">
        <div>
          <span class="eyebrow">Management Portal</span>
          <h1 class="section-title" style="margin:0;">Aurelia Salon Admin</h1>
        </div>
        <button type="button" class="btn btn-outline btn-sm" id="admin-logout-btn">Sign Out</button>
      </div>

      <div id="admin-stats-grid" class="packages-grid" style="margin-bottom:2rem;"></div>

      <div class="booking-card" style="margin-bottom:2rem;">
        <h2 style="font-family:var(--font-serif);margin-top:0;">Appointments Management</h2>
        <div style="overflow-x:auto;">
          <table style="width:100%;border-collapse:collapse;font-size:0.88rem;" id="admin-appointments-table"></table>
        </div>
      </div>

      <div class="about-grid" style="align-items:start;">
        <div class="booking-card">
          <h2 style="font-family:var(--font-serif);margin-top:0;">Package &amp; Service Pricing</h2>
          <div id="admin-pricing-list" style="display:grid;gap:0.75rem;"></div>
        </div>
        <div class="booking-card">
          <h2 style="font-family:var(--font-serif);margin-top:0;">Time-Slot Availability &amp; Customers</h2>
          <div id="admin-slots-list" style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:1.5rem;"></div>
          <h3 style="font-family:var(--font-serif);">Top Customers</h3>
          <div id="admin-customers-list" style="font-size:0.86rem;display:grid;gap:0.45rem;"></div>
        </div>
      </div>

      <script>
        async function loadAdmin() {
          const res = await fetch('/api/admin/overview');
          if (!res.ok) return;
          const d = await res.json();

          document.getElementById('admin-stats-grid').innerHTML = `
            <div class="package-card"><span class="eyebrow">Total Revenue</span><div class="metric-val">LKR ${Number(d.stats.total_revenue_lkr).toLocaleString()}</div></div>
            <div class="package-card"><span class="eyebrow">Today's Bookings</span><div class="metric-val">${d.stats.today_bookings}</div></div>
            <div class="package-card"><span class="eyebrow">Monthly Bookings</span><div class="metric-val">${d.stats.month_bookings}</div></div>
            <div class="package-card"><span class="eyebrow">Total Appointments</span><div class="metric-val">${d.stats.total_appointments}</div></div>
          `;

          document.getElementById('admin-appointments-table').innerHTML = `
            <thead><tr style="text-align:left;border-bottom:1px solid var(--border-subtle);">
              <th style="padding:0.6rem;">Ref</th><th>Customer</th><th>Stylist</th><th>Date &amp; Slot</th><th>Total</th><th>Status</th><th>Actions</th>
            </tr></thead>
            <tbody>
              ${d.appointments.map(a => `
                <tr style="border-bottom:1px solid var(--border-subtle);">
                  <td style="padding:0.6rem;font-weight:700;">${a.reference_code}</td>
                  <td>${a.customer_name}<br><small>${a.customer_phone}</small></td>
                  <td>${a.stylist_name}</td>
                  <td>${a.appointment_date} · ${a.time_slot}</td>
                  <td>LKR ${Number(a.total_price_lkr).toLocaleString()}</td>
                  <td><strong>${a.status}</strong></td>
                  <td style="display:flex;gap:0.35rem;padding:0.6rem 0;">
                    <button class="pill-btn" onclick="updateApp(${a.id}, 'completed')">Complete</button>
                    <button class="pill-btn" onclick="updateApp(${a.id}, 'cancelled')">Cancel</button>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          `;

          document.getElementById('admin-pricing-list').innerHTML = d.packages.map(p => `
            <div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;">
              <span>${p.name}</span>
              <div style="display:flex;gap:0.4rem;">
                <input type="number" id="pkg-price-${p.id}" value="${p.price_lkr}" class="form-control" style="width:110px;padding:0.4rem;">
                <button class="pill-btn" onclick="savePkgPrice('${p.id}')">Save</button>
              </div>
            </div>
          `).join('');

          document.getElementById('admin-slots-list').innerHTML = d.slots.map(s => `
            <button class="pill-btn ${Number(s.is_active) ? 'active' : ''}" onclick="toggleSlot(${s.id}, ${Number(s.is_active) ? 0 : 1})">${s.slot_label}</button>
          `).join('');

          document.getElementById('admin-customers-list').innerHTML = d.customers.map(c => `
            <div><strong>${c.customer_name}</strong> (${c.customer_email}) — ${c.visits} visit(s) · LKR ${Number(c.spent).toLocaleString()}</div>
          `).join('');
        }

        async function updateApp(id, status) {
          await fetch('/api/admin/appointments/' + id, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ status })
          });
          loadAdmin();
        }
        async function savePkgPrice(id) {
          const price = document.getElementById('pkg-price-' + id).value;
          await fetch('/api/admin/packages', {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, price_lkr: Number(price) })
          });
          loadAdmin();
        }
        async function toggleSlot(id, is_active) {
          await fetch('/api/admin/slots', {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, is_active })
          });
          loadAdmin();
        }
        document.getElementById('admin-logout-btn').addEventListener('click', async () => {
          await fetch('/api/admin/logout', { method: 'POST' });
          location.reload();
        });
        loadAdmin();
      </script>
    <?php endif; ?>
  </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
