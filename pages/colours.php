<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

$pdo = get_db();
$pageTitle = 'Hair Colours & Stock — Aurelia Salon';
$pageDesc = 'Browse available ammonia-free hair colours, check real-time salon stock, preview the 5-step formula process, and book your shade.';

$salonColours = [
    ['name' => 'Natural Black', 'hex' => '#171717', 'img' => '/assets/images/style-butterfly.jpg', 'tone' => 'neutral', 'stock' => 'in', 'stockLabel' => 'In Stock · Available', 'note' => 'Deep mirror-shine jet black, ammonia-free gloss.', 'price' => 4500],
    ['name' => 'Espresso Brown', 'hex' => '#3B251A', 'img' => '/assets/images/about-salon.png', 'tone' => 'warm', 'stock' => 'in', 'stockLabel' => 'In Stock · Available', 'note' => 'Rich dark roast brunette with natural dimension.', 'price' => 5200],
    ['name' => 'Caramel Brown', 'hex' => '#7A5236', 'img' => '/assets/images/tryon-female-wolf.jpg', 'tone' => 'warm', 'stock' => 'in', 'stockLabel' => 'In Stock · Available', 'note' => 'Sunlit warm caramel tones ideal for layered cuts.', 'price' => 5800],
    ['name' => 'Ash Blonde', 'hex' => '#D7B36A', 'img' => '/assets/images/stylist-nethmi.jpg', 'tone' => 'cool', 'stock' => 'low', 'stockLabel' => 'Low Stock · 2 Left', 'note' => 'Cool champagne-ash blonde with brass-neutralising toner.', 'price' => 7500],
    ['name' => 'Ash Grey', 'hex' => '#8F9399', 'img' => '/assets/images/tryon-male-taper.jpg', 'tone' => 'cool', 'stock' => 'low', 'stockLabel' => 'Low Stock · 3 Left', 'note' => 'Smoky slate-silver metallic finish with bond-repair care.', 'price' => 7800],
    ['name' => 'Copper Auburn', 'hex' => '#B4532A', 'img' => '/assets/images/tryon-female-bob.jpg', 'tone' => 'warm', 'stock' => 'in', 'stockLabel' => 'In Stock · Available', 'note' => 'Vibrant terracotta copper that glows in natural daylight.', 'price' => 6200],
    ['name' => 'Burgundy', 'hex' => '#5D192B', 'img' => '/assets/images/tryon-male-curly.jpg', 'tone' => 'warm', 'stock' => 'in', 'stockLabel' => 'In Stock · Available', 'note' => 'Velvety wine-plum tint with high-gloss keratin finish.', 'price' => 6000],
];

include __DIR__ . '/../includes/header.php';
?>

<main class="section" style="padding-top:7.5rem;min-height:80vh;">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Ammonia-Free Colour Bar</span>
      <h1 class="section-title">Available Hair Colours &amp; Stock</h1>
      <p class="section-subtitle">Explore all salon shades, check live stock availability, preview the 5-step mixing &amp; application process, or book your colour session.</p>
    </div>

    <div class="filter-pills" style="justify-content:center;margin-bottom:2.25rem;" role="tablist" aria-label="Hair Colour Filter">
      <button type="button" class="pill-btn active" data-col-filter="all">All Shades (7)</button>
      <button type="button" class="pill-btn" data-col-filter="in">In Stock</button>
      <button type="button" class="pill-btn" data-col-filter="warm">Warm Tones</button>
      <button type="button" class="pill-btn" data-col-filter="cool">Cool / Ash Tones</button>
    </div>

    <div class="colours-grid">
      <?php foreach ($salonColours as $col): ?>
        <article class="colour-card" data-col-tone="<?= h($col['tone']) ?>" data-col-stock="<?= h($col['stock']) ?>">
          <div class="colour-media">
            <img src="<?= h($col['img']) ?>" alt="<?= h($col['name']) ?> sample hair colour" loading="lazy">
            <?php if ($col['hex'] !== '#171717'): ?>
              <div class="colour-tint-layer" style="background:radial-gradient(circle at 50% 28%, <?= h($col['hex']) ?> 0%, transparent 72%);"></div>
            <?php endif; ?>
            <div class="colour-orb" style="background:<?= h($col['hex']) ?>;" aria-hidden="true"></div>
            <span class="stock-pill <?= h($col['stock']) ?>"><?= h($col['stockLabel']) ?></span>
          </div>
          <div class="colour-body">
            <div>
              <h2 style="font-family:var(--font-serif);font-size:1.3rem;margin:0 0 0.25rem;"><?= h($col['name']) ?></h2>
              <p style="font-size:0.84rem;color:var(--text-muted);margin:0;"><?= h($col['note']) ?></p>
            </div>
            <div class="card-meta" style="margin:0;padding:0.55rem 0;">
              <span class="price-tag"><?= h(format_lkr($col['price'])) ?></span>
              <span style="font-size:0.78rem;color:var(--text-muted);text-transform:capitalize;"><?= h($col['tone']) ?> Tone</span>
            </div>
            <div class="card-actions" style="margin-top:auto;">
              <button type="button" class="btn btn-outline btn-sm" data-preview-colour="<?= h($col['name']) ?>">Preview Shade</button>
              <button type="button" class="btn btn-gold btn-sm" data-book-colour="<?= h($col['name']) ?>">Book Colour</button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
