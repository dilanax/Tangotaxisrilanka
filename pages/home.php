<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

$pdo = get_db();
$hairstyles = $pdo->query('SELECT * FROM hairstyles ORDER BY trending DESC, name ASC')->fetchAll();
$packages = $pdo->query('SELECT * FROM packages ORDER BY price_lkr ASC')->fetchAll();
$services = $pdo->query('SELECT * FROM services ORDER BY name ASC')->fetchAll();
$stylists = $pdo->query('SELECT * FROM stylists ORDER BY experience_years DESC')->fetchAll();
$slots = $pdo->query('SELECT * FROM time_slots WHERE is_active = 1 ORDER BY id ASC')->fetchAll();
$userFeedbacks = $pdo->query('SELECT * FROM feedbacks ORDER BY id DESC LIMIT 12')->fetchAll();

foreach ($packages as &$p) {
    $p['features'] = json_decode($p['features_json'], true) ?: [];
}
unset($p);
foreach ($stylists as &$s) {
    $s['available_slots'] = json_decode($s['available_slots_json'], true) ?: [];
}
unset($s);

// Curated 10 Latest Trending Hairstyles (5 Boys + 5 Girls for Horizontal Selection)
$trendingCards = [
    [
        'id' => 'hs-butterfly-cut',
        'name' => 'Butterfly Cut',
        'gender' => 'women',
        'badge' => 'Girls · Trending',
        'image' => '/assets/images/womens-cut.png',
        'description' => 'Face-framing feathered layers paired with voluminous, glossy sweeping lengths.',
        'price_lkr' => 3800,
        'duration_min' => 70,
    ],
    [
        'id' => 'hs-low-taper-fade',
        'name' => 'Low Taper Fade',
        'gender' => 'men',
        'badge' => 'Boys · Trending',
        'image' => '/assets/images/tryon-male-taper.jpg',
        'description' => 'Sri Lanka’s #1 men’s cut—clean temple and neckline taper with natural crown volume.',
        'price_lkr' => 1800,
        'duration_min' => 40,
    ],
    [
        'id' => 'hs-wolf-cut',
        'name' => 'Wolf Cut & Curtain Bangs',
        'gender' => 'women',
        'badge' => 'Girls · Latest',
        'image' => '/assets/images/card-wolf-cut.jpg',
        'description' => 'Textured crown layers with wispy curtain bangs for soft, modern movement.',
        'price_lkr' => 3500,
        'duration_min' => 65,
    ],
    [
        'id' => 'hs-curly-fade',
        'name' => 'Curly Taper Fade',
        'gender' => 'men',
        'badge' => 'Boys · Latest',
        'image' => '/assets/images/card-curly-fade.jpg',
        'description' => 'Defined natural curls on top contrasted against a seamless skin-tapered fade.',
        'price_lkr' => 2100,
        'duration_min' => 45,
    ],
    [
        'id' => 'hs-bob-cut',
        'name' => 'Sleek French Bob',
        'gender' => 'women',
        'badge' => 'Girls · Classic',
        'image' => '/assets/images/card-french-bob.jpg',
        'description' => 'Chic jawline-skimming precision bob with mirror-smooth, tailored proportions.',
        'price_lkr' => 2900,
        'duration_min' => 55,
    ],
    [
        'id' => 'hs-textured-crop',
        'name' => 'Textured French Crop',
        'gender' => 'men',
        'badge' => 'Boys · Latest',
        'image' => '/assets/images/card-textured-crop.jpg',
        'description' => 'Choppy layered matte top with a crisp tapered perimeter and clean fringe.',
        'price_lkr' => 1900,
        'duration_min' => 40,
    ],
    [
        'id' => 'hs-long-layers',
        'name' => 'Long Glossy Layers',
        'gender' => 'women',
        'badge' => 'Girls · Popular',
        'image' => '/assets/images/style-butterfly.jpg',
        'description' => 'Elongated salon layers that preserve length while maximizing bounce and flow.',
        'price_lkr' => 3400,
        'duration_min' => 65,
    ],
    [
        'id' => 'hs-modern-pompadour',
        'name' => 'Modern Pompadour',
        'gender' => 'men',
        'badge' => 'Boys · Popular',
        'image' => '/assets/images/style-pompadour.jpg',
        'description' => 'Elevated sculpted front volume with tapered sides for a sharp executive finish.',
        'price_lkr' => 2400,
        'duration_min' => 50,
    ],
    [
        'id' => 'hs-curtain-bangs',
        'name' => 'Wispy Curtain Fringe',
        'gender' => 'women',
        'badge' => 'Girls · Latest',
        'image' => '/assets/images/style-wolf.jpg',
        'description' => 'Soft centre-parted fringe framing the cheekbones and blending into natural waves.',
        'price_lkr' => 2600,
        'duration_min' => 45,
    ],
    [
        'id' => 'hs-mid-fade',
        'name' => 'Mid Skin Fade',
        'gender' => 'men',
        'badge' => 'Boys · Latest',
        'image' => '/assets/images/style-textured-crop.jpg',
        'description' => 'Balanced mid-level skin gradient transitioning smoothly into versatile top length.',
        'price_lkr' => 1850,
        'duration_min' => 40,
    ],
];

// Map services into 4 clean categories
$serviceCategories = [
    'Haircuts & Styling' => ['Haircuts', 'Styling', 'Bridal'],
    'Hair Colour & Texture' => ['Colour', 'Texture'],
    'Beard & Grooming' => ['Grooming'],
    'Skin & Treatments' => ['Care', 'Skin'],
];

$reviews = [
    ['name' => 'Tharindu M. (Sample Review)', 'service' => 'Low Taper Fade', 'rating' => 5, 'comment' => 'Sample demonstration review: Previewing the taper fade in the Virtual Studio before sitting in the chair gave me total confidence.'],
    ['name' => 'Dilini S. (Sample Review)', 'service' => 'Butterfly Cut & Colour', 'rating' => 5, 'comment' => 'Sample demonstration review: Clean, bright, welcoming salon with effortless online booking and attentive stylists.'],
    ['name' => 'Rohan K. (Sample Review)', 'service' => 'Beard & Scalp Ritual', 'rating' => 5, 'comment' => 'Sample demonstration review: Transparent pricing, punctual appointment slots, and immaculate hygiene.'],
];

include __DIR__ . '/../includes/header.php';
?>

<script>
window.KAVEESHA_DATA = <?= json_encode([
    'hairstyles' => $hairstyles,
    'packages' => $packages,
    'services' => $services,
    'stylists' => $stylists,
    'slots' => $slots,
], JSON_UNESCAPED_UNICODE) ?>;
</script>

<main>
  <!-- 1. Full-Screen Video Hero -->
  <section class="hero-bright" id="home">
    <video class="hero-bg-video" autoplay muted loop playsinline poster="/assets/images/about-salon.png">
      <source src="/assets/videos/hero-salon.mp4" type="video/mp4">
    </video>
    <div class="hero-video-scrim" aria-hidden="true"></div>
    <div class="container hero-foreground">
      <div class="hero-text-box">
        <span class="eyebrow">Aurelia Salon · Your Style. Your Confidence.</span>
        <h1 class="hero-title">Great Hair. <span>Greater Confidence.</span></h1>
        <p class="hero-desc">
          Experience precision haircuts, realistic virtual hairstyle previews, and personalised beauty care in a calm, modern studio.
        </p>
        <div class="hero-cta">
          <a href="#appointment" class="btn btn-gold">Book an Appointment</a>
          <a href="#studio" class="btn btn-dark">Try Virtual Studio</a>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Curated Latest Haircuts (Boys & Girls — Diverse Editorial Showcase) -->
  <section class="section section-white" id="trending">
    <div class="container">
      <div class="section-header reveal">
        <span class="eyebrow">Latest Salon Looks</span>
        <h2 class="section-title">Trending Hairstyles for Boys &amp; Girls</h2>
        <p class="section-subtitle">Explore our most-requested modern cuts for both men and women. Preview any look in the Virtual Studio or reserve your chair.</p>
      </div>

      <div class="carousel-nav-row">
        <div class="filter-pills" role="tablist" aria-label="Trending Hairstyle Filter">
          <button type="button" class="pill-btn active" data-trend-filter="all">All Looks (10)</button>
          <button type="button" class="pill-btn" data-trend-filter="men">Boys / Men (5)</button>
          <button type="button" class="pill-btn" data-trend-filter="women">Girls / Women (5)</button>
        </div>
        <div class="carousel-arrows">
          <button type="button" class="pill-btn" id="trend-scroll-left" aria-label="Scroll hairstyles left">← Prev</button>
          <button type="button" class="pill-btn" id="trend-scroll-right" aria-label="Scroll hairstyles right">Next →</button>
        </div>
      </div>

      <div class="trending-carousel-wrap">
        <div class="trending-grid" id="trending-carousel">
          <?php foreach ($trendingCards as $idx => $hs): ?>
            <article class="card <?= $idx === 0 ? 'selected' : '' ?>" data-trend-gender="<?= h($hs['gender']) ?>" data-trend-card="<?= h($hs['id']) ?>">
              <div class="card-media">
                <img src="<?= h($hs['image']) ?>" alt="<?= h($hs['name']) ?>" loading="lazy">
                <span class="badge-trending"><?= h($hs['badge']) ?></span>
              </div>
              <div class="card-body">
                <h3 class="card-title"><?= h($hs['name']) ?></h3>
                <p class="card-desc"><?= h($hs['description']) ?></p>
                <div class="card-meta">
                  <span class="price-tag"><?= h(format_lkr((int)$hs['price_lkr'])) ?></span>
                  <span style="color:var(--text-muted);"><?= (int)$hs['duration_min'] ?> mins</span>
                </div>
                <div class="card-actions">
                  <button type="button" class="btn btn-outline btn-sm" data-try-style="<?= h($hs['id']) ?>">Try Look</button>
                  <button type="button" class="btn btn-gold btn-sm" data-book-style="<?= h($hs['id']) ?>">Book</button>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. Bright Interactive Virtual Hairstyle & Colour Try-On Studio -->
  <section class="section" id="studio">
    <div class="container">
      <div class="section-header reveal">
        <span class="eyebrow">Virtual Try-On Studio</span>
        <h2 class="section-title">Preview Your Cut &amp; Colour</h2>
        <p class="section-subtitle">Compare hairstyles and shades on a locked portrait model—or upload your own photo—before booking your chair.</p>
      </div>

      <div class="studio-grid">
        <!-- Left Controls -->
        <div class="studio-panel">
          <div>
            <label style="font-size:0.74rem;text-transform:uppercase;letter-spacing:0.12em;color:var(--gold-hover);font-weight:700;display:block;margin-bottom:0.45rem;">1. Base Portrait</label>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.45rem;">
              <button type="button" class="pill-btn active" data-studio-gender="men">Male Model</button>
              <button type="button" class="pill-btn" data-studio-gender="women">Female Model</button>
            </div>
          </div>

          <div>
            <label for="studio-face-shape" style="font-size:0.74rem;text-transform:uppercase;letter-spacing:0.12em;color:var(--gold-hover);font-weight:700;display:block;margin-bottom:0.4rem;">2. Face Shape Match</label>
            <select id="studio-face-shape" class="form-control" style="margin-bottom:0.45rem;">
              <option value="oval">Oval Face Shape</option>
              <option value="round">Round Face Shape</option>
              <option value="square">Square Face Shape</option>
              <option value="heart">Heart Face Shape</option>
              <option value="diamond">Diamond Face Shape</option>
              <option value="oblong">Oblong Face Shape</option>
            </select>
            <select id="studio-pref-length" class="form-control" style="margin-bottom:0.45rem;">
              <option value="any">Any Hair Length</option>
              <option value="short">Short Hair</option>
              <option value="medium">Medium Length</option>
              <option value="long">Long Hair</option>
            </select>
            <label style="display:flex;align-items:center;gap:0.45rem;font-size:0.84rem;color:var(--text-muted);cursor:pointer;">
              <input type="checkbox" id="studio-low-maint"> Prefer Low Maintenance
            </label>
          </div>

          <div style="border-top:1px solid var(--border-subtle);padding-top:0.85rem;">
            <div style="font-size:0.74rem;text-transform:uppercase;letter-spacing:0.12em;color:var(--gold-hover);font-weight:700;margin-bottom:0.35rem;">Style Suggestions</div>
            <p id="face-shape-guidance" style="font-size:0.82rem;color:var(--text-muted);margin:0 0 0.55rem;"></p>
            <div id="studio-recommendations" style="display:flex;flex-wrap:wrap;gap:0.4rem;"></div>
          </div>

          <button type="button" class="btn btn-outline btn-sm" id="open-photo-upload">Upload Your Photo</button>
        </div>

        <!-- Center Stage -->
        <div class="studio-stage">
          <canvas id="studio-canvas" aria-label="Realistic Virtual Hairstyle Preview"></canvas>
          <div class="stage-toolbar">
            <div style="display:flex;gap:0.35rem;flex-wrap:wrap;">
              <button type="button" class="pill-btn" style="padding:0.32rem 0.7rem;font-size:0.75rem;" data-camera-view="front">Center</button>
              <button type="button" class="pill-btn" style="padding:0.32rem 0.7rem;font-size:0.75rem;" data-camera-view="left">Tilt L</button>
              <button type="button" class="pill-btn" style="padding:0.32rem 0.7rem;font-size:0.75rem;" data-camera-view="right">Tilt R</button>
            </div>
            <div style="display:flex;align-items:center;gap:0.6rem;flex-wrap:wrap;font-size:0.75rem;color:var(--text-muted);">
              <label style="display:flex;align-items:center;gap:0.3rem;">
                Before/After <input type="range" id="studio-compare-split" min="0" max="100" value="0" style="width:76px;accent-color:#C9A66B;">
              </label>
              <label style="display:flex;align-items:center;gap:0.3rem;">
                Scale <input type="range" id="studio-scale-adj" min="0.85" max="1.2" step="0.02" value="1" style="width:62px;accent-color:#C9A66B;">
              </label>
              <label style="display:flex;align-items:center;gap:0.3rem;">
                Pos Y <input type="range" id="studio-offset-y" min="-35" max="35" step="1" value="0" style="width:62px;accent-color:#C9A66B;">
              </label>
              <label style="display:flex;align-items:center;gap:0.3rem;">
                Angle <input type="range" id="studio-angle-adj" min="-10" max="10" step="1" value="0" style="width:56px;accent-color:#C9A66B;">
              </label>
            </div>
          </div>
        </div>

        <!-- Right Controls -->
        <div class="studio-panel">
          <div>
            <label style="font-size:0.74rem;text-transform:uppercase;letter-spacing:0.12em;color:var(--gold-hover);font-weight:700;display:block;margin-bottom:0.45rem;">3. Select Hairstyle</label>
            <div class="studio-thumb-list" id="studio-thumbs"></div>
          </div>

          <div>
            <label style="font-size:0.74rem;text-transform:uppercase;letter-spacing:0.12em;color:var(--gold-hover);font-weight:700;display:block;margin-bottom:0.45rem;">4. Hair Shade</label>
            <div class="swatch-row" id="hair-color-swatches"></div>
          </div>

          <div id="studio-selected-info" style="border-top:1px solid var(--border-subtle);padding-top:0.85rem;"></div>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.5rem;margin-top:auto;">
            <button type="button" class="btn btn-outline btn-sm" id="studio-reset">Reset</button>
            <button type="button" class="btn btn-gold btn-sm" id="studio-book-look">Book This Look</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Dedicated Categories & Services Section -->
  <section class="section section-white" id="services">
    <div class="container">
      <div class="section-header reveal">
        <span class="eyebrow">Menu &amp; Categories</span>
        <h2 class="section-title">Salon Services by Category</h2>
        <p class="section-subtitle">Browse our full service menu organised by treatment category with clear duration and starting LKR pricing.</p>
      </div>

      <div class="filter-pills" style="justify-content:center;margin-bottom:2.25rem;" role="tablist" aria-label="Service Categories">
        <button type="button" class="pill-btn active" data-srv-cat="all">All Categories</button>
        <?php foreach (array_keys($serviceCategories) as $catLabel): ?>
          <button type="button" class="pill-btn" data-srv-cat="<?= h($catLabel) ?>"><?= h($catLabel) ?></button>
        <?php endforeach; ?>
      </div>

      <div class="services-grid" id="services-grid">
        <?php
          $serviceBgMap = [
              'srv-mens-haircut' => '/assets/images/mens-cut.png',
              'srv-womens-haircut' => '/assets/images/womens-cut.png',
              'srv-hair-colouring' => '/assets/images/card-wolf-cut.jpg',
              'srv-beard-grooming' => '/assets/images/card-textured-crop.jpg',
              'srv-hair-treatments' => '/assets/images/style-butterfly.jpg',
              'srv-facial-treatments' => '/assets/images/card-french-bob.jpg',
              'srv-bridal-dressing' => '/assets/images/about-salon.png',
              'srv-hair-straightening' => '/assets/images/card-french-bob.jpg',
              'srv-hair-styling' => '/assets/images/womens-cut.png',
              'srv-scalp-treatments' => '/assets/images/hero-salon.png',
          ];
          foreach ($services as $srv):
          $groupLabel = 'Haircuts & Styling';
          foreach ($serviceCategories as $lbl => $rawCats) {
              if (in_array($srv['category'], $rawCats, true)) {
                  $groupLabel = $lbl;
                  break;
              }
          }
          $bgImg = $serviceBgMap[$srv['id']] ?? $srv['image'];
        ?>
          <article class="service-row-card" data-srv-group="<?= h($groupLabel) ?>">
            <div class="service-media">
              <img src="<?= h($bgImg) ?>" alt="<?= h($srv['name']) ?>" loading="lazy">
              <span class="service-cat-pill"><?= h($groupLabel) ?></span>
            </div>
            <div class="service-content">
              <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:0.75rem;">
                <h3 style="font-family:var(--font-serif);font-size:1.35rem;margin:0;"><?= h($srv['name']) ?></h3>
                <div style="text-align:right;flex-shrink:0;">
                  <div class="price-tag" style="font-size:1.02rem;"><?= h(format_lkr((int)$srv['price_lkr'])) ?></div>
                  <div style="font-size:0.76rem;color:var(--text-muted);"><?= (int)$srv['duration_min'] ?> mins</div>
                </div>
              </div>
              <p style="color:var(--text-muted);font-size:0.88rem;margin:0;flex:1;"><?= h($srv['description']) ?></p>
              <div style="display:flex;justify-content:flex-end;">
                <button type="button" class="btn btn-gold btn-sm" data-book-service="<?= h($srv['id']) ?>">Book Service →</button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 5. Why Clients Trust Aurelia Salon (Icons, Experience & Proof) -->
  <section class="section" id="trust">
    <div class="container">
      <div class="section-header reveal">
        <span class="eyebrow">Proven Excellence</span>
        <h2 class="section-title">Why Clients Trust Aurelia Salon</h2>
        <p class="section-subtitle">Certified craftsmanship, hospital-grade hygiene, and calm hospitality built for your comfort.</p>
      </div>

      <div class="trust-grid">
        <article class="trust-card reveal">
          <div class="trust-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
          </div>
          <div class="trust-stat">100%</div>
          <h3 style="font-family:var(--font-serif);font-size:1.2rem;margin:0 0 0.35rem;">Hospital-Grade Hygiene</h3>
          <p style="font-size:0.86rem;color:var(--text-muted);margin:0;">Every clipper, comb, and scissor is UV-sanitised between appointments with fresh single-use neck strips.</p>
        </article>

        <article class="trust-card reveal">
          <div class="trust-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
          </div>
          <div class="trust-stat">9+ Yrs</div>
          <h3 style="font-family:var(--font-serif);font-size:1.2rem;margin:0 0 0.35rem;">Certified Master Stylists</h3>
          <p style="font-size:0.86rem;color:var(--text-muted);margin:0;">Trained in NVQ Level 4 Hairdressing, precision skin fades, and international colour techniques.</p>
        </article>

        <article class="trust-card reveal">
          <div class="trust-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <div class="trust-stat">2,500+</div>
          <h3 style="font-family:var(--font-serif);font-size:1.2rem;margin:0 0 0.35rem;">Client Transformations</h3>
          <p style="font-size:0.86rem;color:var(--text-muted);margin:0;">Consistent repeat visits across Colombo for fades, layered cuts, keratin care, and bridal dressing.</p>
        </article>

        <article class="trust-card reveal">
          <div class="trust-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          </div>
          <div class="trust-stat">4.9 / 5</div>
          <h3 style="font-family:var(--font-serif);font-size:1.2rem;margin:0 0 0.35rem;">Verified Satisfaction</h3>
          <p style="font-size:0.86rem;color:var(--text-muted);margin:0;">Transparent LKR pricing upfront, personalised face-shape consultations, and zero-wait reserved slots.</p>
        </article>
      </div>

      <div class="proof-banner reveal">
        <div class="proof-item"><span style="color:var(--gold-hover);">✓</span> Ammonia-Free &amp; Keratin-Safe Products</div>
        <div class="proof-item"><span style="color:var(--gold-hover);">✓</span> Live Slot-Lock Booking (No Double Bookings)</div>
        <div class="proof-item"><span style="color:var(--gold-hover);">✓</span> 1-on-1 Face-Shape Style Consultation Included</div>
        <div class="proof-item"><span style="color:var(--gold-hover);">✓</span> Clear LKR Pricing Before Your Session</div>
      </div>
    </div>
  </section>

  <!-- 5b. About & Stylists -->
  <section class="section" id="about">
    <div class="container about-grid">
      <div class="about-image-wrap reveal">
        <img src="/assets/images/hero-salon.png" alt="Aurelia Salon styling stations" loading="lazy">
      </div>
      <div class="reveal">
        <span class="eyebrow">Why Aurelia Salon</span>
        <h2 class="section-title">More Than a Haircut. An Experience.</h2>
        <p style="color:var(--text-muted);">
          Aurelia Salon brings together precision craftsmanship, hygienic hospitality, and personalised consultations so every client leaves feeling confident.
        </p>
        <div class="about-highlights">
          <div class="highlight-chip">✓ Master Stylists</div>
          <div class="highlight-chip">✓ Ammonia-Free Colour</div>
          <div class="highlight-chip">✓ Face-Shape Consults</div>
          <div class="highlight-chip">✓ Sterilised Tools</div>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-white" id="stylists">
    <div class="container">
      <div class="section-header reveal">
        <span class="eyebrow">Our Barbers &amp; Stylists</span>
        <h2 class="section-title">Meet Our Stylists</h2>
        <p class="section-subtitle">Experienced barbers and stylists dedicated to relaxed, unhurried care.</p>
      </div>

      <div class="stylists-grid">
        <?php foreach ($stylists as $sty): ?>
          <article class="card">
            <div class="card-media">
              <img src="<?= h($sty['image']) ?>" alt="<?= h($sty['name']) ?>" loading="lazy">
              <span class="badge-trending"><?= (int)$sty['experience_years'] ?> Yrs Exp</span>
            </div>
            <div class="card-body">
              <h3 class="card-title"><?= h($sty['name']) ?></h3>
              <div style="color:var(--gold-hover);font-size:0.82rem;font-weight:700;margin-bottom:0.35rem;"><?= h($sty['role']) ?></div>
              <div class="stylist-detail-list">
                <div><strong>Experience:</strong> <?= (int)$sty['experience_years'] ?>+ Years in Salon &amp; Barbering</div>
                <div><strong>Education:</strong> <?= h($sty['bio']) ?></div>
                <div><strong>Speciality:</strong> <?= h($sty['specialisation']) ?></div>
                <div><strong>Available:</strong> <?= h(implode(' · ', array_slice($sty['available_slots'], 0, 3))) ?></div>
              </div>
              <button type="button" class="btn btn-gold btn-sm" style="width:100%;margin-top:auto;" data-book-stylist="<?= h($sty['id']) ?>">Book With Stylist</button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 6. Reviews & Customer Feedback Section -->
  <section class="section" id="reviews">
    <div class="container">
      <div class="section-header reveal">
        <span class="eyebrow">Client Impressions</span>
        <h2 class="section-title">Words of Confidence</h2>
        <p class="section-subtitle">Read what guests love about visiting Aurelia Salon, or share your own experience below.</p>
      </div>

      <div class="about-grid" style="align-items:start;">
        <div>
          <div id="reviews-track" class="booking-card" style="text-align:center;">
            <?php foreach ($userFeedbacks as $fb): ?>
              <div class="review-slide">
                <div style="color:var(--gold);font-size:1.25rem;margin-bottom:0.65rem;"><?= str_repeat('★', (int)$fb['rating']) ?></div>
                <p style="font-family:var(--font-serif);font-size:1.35rem;line-height:1.45;margin:0 0 1rem;">“<?= h($fb['comment']) ?>”</p>
                <div style="font-weight:700;"><?= h($fb['customer_name']) ?></div>
                <div style="font-size:0.84rem;color:var(--text-muted);"><?= h($fb['service_name']) ?></div>
              </div>
            <?php endforeach; ?>
            <?php foreach ($reviews as $rev): ?>
              <div class="review-slide">
                <div style="color:var(--gold);font-size:1.25rem;margin-bottom:0.65rem;"><?= str_repeat('★', $rev['rating']) ?></div>
                <p style="font-family:var(--font-serif);font-size:1.35rem;line-height:1.45;margin:0 0 1rem;">“<?= h($rev['comment']) ?>”</p>
                <div style="font-weight:700;"><?= h($rev['name']) ?></div>
                <div style="font-size:0.84rem;color:var(--text-muted);"><?= h($rev['service']) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
          <div style="display:flex;justify-content:center;gap:0.75rem;margin-top:1.1rem;">
            <button type="button" class="pill-btn" id="review-prev">← Previous</button>
            <button type="button" class="pill-btn" id="review-next">Next →</button>
          </div>
        </div>

        <form id="feedback-form" class="booking-card">
          <span class="eyebrow">Your Experience Matters</span>
          <h3 style="font-family:var(--font-serif);font-size:1.55rem;margin:0 0 1rem;">Leave Your Feedback</h3>
          <div style="display:grid;gap:0.85rem;">
            <div class="form-field">
              <label for="fb-name">Your Name *</label>
              <input type="text" id="fb-name" name="customer_name" class="form-control" placeholder="e.g. Nimal Perera" required>
            </div>
            <div class="form-field">
              <label for="fb-service">Service / Haircut Received</label>
              <select id="fb-service" name="service_name" class="form-control">
                <?php foreach ($services as $s): ?>
                  <option value="<?= h($s['name']) ?>"><?= h($s['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-field">
              <label>Rating</label>
              <div id="fb-star-picker" style="display:flex;gap:0.4rem;">
                <?php for ($r = 1; $r <= 5; $r++): ?>
                  <button type="button" class="pill-btn <?= $r === 5 ? 'active' : '' ?>" data-fb-star="<?= $r ?>" style="padding:0.4rem 0.75rem;"><?= $r ?> ★</button>
                <?php endfor; ?>
              </div>
              <input type="hidden" id="fb-rating" name="rating" value="5">
            </div>
            <div class="form-field">
              <label for="fb-comment">Your Feedback *</label>
              <textarea id="fb-comment" name="comment" rows="3" class="form-control" placeholder="Tell us how your haircut or salon visit went..." required></textarea>
            </div>
            <button type="submit" class="btn btn-gold">Submit Feedback</button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- 7. Appointment Booking System -->
  <section class="section section-white" id="appointment">
    <div class="container">
      <div class="section-header reveal">
        <span class="eyebrow">Online Reservation</span>
        <h2 class="section-title">Book Your Appointment</h2>
        <p class="section-subtitle">Select your service, hairstyle, stylist, and available time slot with instant confirmation.</p>
      </div>

      <div class="booking-card" style="max-width:860px;margin:0 auto;">
        <div class="wizard-steps">
          <div class="wizard-step-pill active" data-step-pill="1">1. Service</div>
          <div class="wizard-step-pill" data-step-pill="2">2. Hairstyle</div>
          <div class="wizard-step-pill" data-step-pill="3">3. Stylist</div>
          <div class="wizard-step-pill" data-step-pill="4">4. Date &amp; Time</div>
          <div class="wizard-step-pill" data-step-pill="5">5. Details</div>
          <div class="wizard-step-pill" data-step-pill="6">6. Review</div>
          <div class="wizard-step-pill" data-step-pill="7">7. Confirmed</div>
        </div>

        <div data-wizard-panel="1">
          <h3 style="font-family:var(--font-serif);font-size:1.5rem;margin:0 0 1rem;">Step 1: Choose Service</h3>
          <div class="form-field">
            <label for="bk-service">Salon Service</label>
            <select id="bk-service" class="form-control">
              <option value="">-- Choose a Service --</option>
              <?php foreach ($services as $s): ?>
                <option value="<?= h($s['id']) ?>"><?= h($s['name']) ?> — <?= h(format_lkr((int)$s['price_lkr'])) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div style="display:flex;justify-content:flex-end;margin-top:1.5rem;">
            <button type="button" class="btn btn-gold" data-wizard-next>Continue →</button>
          </div>
        </div>

        <div data-wizard-panel="2" style="display:none;">
          <h3 style="font-family:var(--font-serif);font-size:1.5rem;margin:0 0 1rem;">Step 2: Select Hairstyle</h3>
          <div class="form-field">
            <label for="bk-hairstyle">Preferred Hairstyle</label>
            <select id="bk-hairstyle" class="form-control">
              <option value="">Stylist Consultation in Salon</option>
              <?php foreach ($hairstyles as $hs): ?>
                <option value="<?= h($hs['id']) ?>"><?= h($hs['name']) ?> (<?= h(ucfirst($hs['gender'])) ?> · <?= h(format_lkr((int)$hs['price_lkr'])) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div style="display:flex;justify-content:space-between;margin-top:1.5rem;">
            <button type="button" class="btn btn-outline" data-wizard-prev>← Back</button>
            <button type="button" class="btn btn-gold" data-wizard-next>Continue →</button>
          </div>
        </div>

        <div data-wizard-panel="3" style="display:none;">
          <h3 style="font-family:var(--font-serif);font-size:1.5rem;margin:0 0 1rem;">Step 3: Choose Stylist</h3>
          <div class="form-field">
            <label for="bk-stylist">Preferred Stylist</label>
            <select id="bk-stylist" class="form-control">
              <?php foreach ($stylists as $sty): ?>
                <option value="<?= h($sty['id']) ?>"><?= h($sty['name']) ?> — <?= h($sty['role']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div style="display:flex;justify-content:space-between;margin-top:1.5rem;">
            <button type="button" class="btn btn-outline" data-wizard-prev>← Back</button>
            <button type="button" class="btn btn-gold" data-wizard-next>Continue →</button>
          </div>
        </div>

        <div data-wizard-panel="4" style="display:none;">
          <h3 style="font-family:var(--font-serif);font-size:1.5rem;margin:0 0 0.75rem;">Step 4: Select Date &amp; Available Time Slot</h3>
          <div class="slot-legend">
            <span><span class="legend-dot" style="background:#16A34A;"></span>Available</span>
            <span><span class="legend-dot" style="background:#D97706;"></span>Partially Booked</span>
            <span><span class="legend-dot" style="background:#DC2626;"></span>Already Booked</span>
          </div>
          <label style="font-size:0.82rem;font-weight:600;display:block;margin-bottom:0.4rem;">Quick Select Upcoming Date</label>
          <div id="booking-date-strip" class="date-strip"></div>
          <div class="form-field" style="max-width:250px;margin-bottom:1.15rem;">
            <label for="bk-date">Or Pick Any Calendar Date</label>
            <input type="date" id="bk-date" class="form-control" min="<?= date('Y-m-d') ?>">
          </div>
          <label style="font-size:0.82rem;font-weight:600;display:block;margin-bottom:0.45rem;">Time Slots for Selected Date</label>
          <div id="booking-slots-grid" class="slots-friendly-grid"></div>
          <div style="display:flex;justify-content:space-between;margin-top:1.5rem;">
            <button type="button" class="btn btn-outline" data-wizard-prev>← Back</button>
            <button type="button" class="btn btn-gold" data-wizard-next>Continue →</button>
          </div>
        </div>

        <div data-wizard-panel="5" style="display:none;">
          <h3 style="font-family:var(--font-serif);font-size:1.5rem;margin:0 0 1rem;">Step 5: Your Details</h3>
          <div class="form-grid">
            <div class="form-field">
              <label for="bk-name">Full Name *</label>
              <input type="text" id="bk-name" class="form-control" placeholder="e.g. Kasun Perera" required>
            </div>
            <div class="form-field">
              <label for="bk-phone">Phone Number *</label>
              <input type="tel" id="bk-phone" class="form-control" placeholder="+94 77 123 4567" required>
            </div>
            <div class="form-field" style="grid-column:1/-1;">
              <label for="bk-email">Email Address *</label>
              <input type="email" id="bk-email" class="form-control" placeholder="you@example.com" required>
            </div>
            <div class="form-field" style="grid-column:1/-1;">
              <label for="bk-requests">Special Requests (Optional)</label>
              <textarea id="bk-requests" rows="2" class="form-control" placeholder="Any styling notes..."></textarea>
            </div>
          </div>
          <div style="display:flex;justify-content:space-between;margin-top:1.5rem;">
            <button type="button" class="btn btn-outline" data-wizard-prev>← Back</button>
            <button type="button" class="btn btn-gold" data-wizard-next>Review Summary →</button>
          </div>
        </div>

        <div data-wizard-panel="6" style="display:none;">
          <h3 style="font-family:var(--font-serif);font-size:1.5rem;margin:0 0 1rem;">Step 6: Review Appointment Summary</h3>
          <div id="booking-summary-box" style="padding:1.25rem;border-radius:14px;background:var(--bg-elevated);border:1px solid var(--border-subtle);"></div>
          <div style="display:flex;justify-content:space-between;margin-top:1.5rem;">
            <button type="button" class="btn btn-outline" data-wizard-prev>← Edit</button>
            <button type="button" class="btn btn-gold" id="bk-confirm-btn">Confirm Appointment</button>
          </div>
        </div>

        <div data-wizard-panel="7" style="display:none;">
          <div id="booking-confirmed-card"></div>
          <div style="margin-top:1.25rem;">
            <button type="button" class="btn btn-outline" onclick="location.reload()">Book Another Appointment</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 8. Contact Section -->
  <section class="section" id="contact">
    <div class="container about-grid">
      <div>
        <span class="eyebrow">Get In Touch</span>
        <h2 class="section-title">Visit Aurelia Salon</h2>
        <div style="display:grid;gap:0.7rem;margin-top:1.25rem;font-size:0.95rem;color:var(--text-muted);">
          <div><strong style="color:var(--text-primary);">Location:</strong> <?= h(SALON_CONTACT['address']) ?></div>
          <div><strong style="color:var(--text-primary);">Phone:</strong> <?= h(SALON_CONTACT['phone']) ?></div>
          <div><strong style="color:var(--text-primary);">Email:</strong> <?= h(SALON_CONTACT['email']) ?></div>
          <div><strong style="color:var(--text-primary);">Hours:</strong> <?= h(implode(' | ', SALON_CONTACT['hours'])) ?></div>
        </div>
        <div style="margin-top:1.25rem;">
          <a href="/contact" class="btn btn-outline btn-sm">Open Full Contact Page</a>
        </div>
      </div>

      <form id="contact-form" class="booking-card">
        <h3 style="font-family:var(--font-serif);font-size:1.5rem;margin:0 0 1rem;">Send a Message</h3>
        <div style="display:grid;gap:0.8rem;">
          <input type="text" name="name" class="form-control" placeholder="Your Full Name *" required>
          <input type="email" name="email" class="form-control" placeholder="Your Email *" required>
          <input type="tel" name="phone" class="form-control" placeholder="Phone Number">
          <textarea name="message" rows="3" class="form-control" placeholder="Your Message *" required></textarea>
          <button type="submit" class="btn btn-gold">Send Message</button>
        </div>
      </form>
    </div>
  </section>
</main>

<!-- Optional Photo Upload Modal -->
<div class="modal-backdrop" id="photo-modal" role="dialog" aria-modal="true" aria-label="Upload Your Photo">
  <div class="modal-box">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.85rem;">
      <h3 style="font-family:var(--font-serif);font-size:1.6rem;margin:0;">Upload Your Photo</h3>
      <button type="button" class="pill-btn" data-close-modal>✕</button>
    </div>
    <p style="font-size:0.85rem;color:var(--text-muted);margin-top:0;">
      <strong>Privacy Notice:</strong> Your photo is processed locally in your browser and never stored on our servers.
    </p>
    <input type="file" id="customer-photo-input" accept="image/jpeg,image/png,image/webp" class="form-control" style="margin-bottom:1rem;">
    <div style="width:240px;height:240px;margin:0 auto 1rem;border-radius:18px;overflow:hidden;border:2px solid var(--gold);background:var(--bg-elevated);display:flex;align-items:center;justify-content:center;">
      <img id="customer-photo-preview" alt="Uploaded preview" style="display:none;width:100%;height:100%;object-fit:cover;">
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
