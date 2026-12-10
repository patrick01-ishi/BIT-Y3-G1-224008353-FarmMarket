<?php use App\Support\{View, Auth}; ?>
<section class="hero">
  <div class="hero-text">
    <p class="eyebrow">Farm to table &middot; Rwanda</p>
    <h1>Fresh produce, <span class="accent">straight from the farmer.</span></h1>
    <p class="lede">FarmMarket connects local farmers with buyers. Farmers list what they grow, buyers order by the kilogram and get a printable proof of payment.</p>
    <div class="hero-actions">
      <a class="button big" href="<?= url('/produce.php') ?>">Browse produce</a>
      <?php if (!Auth::check()): ?><a class="button big secondary" href="<?= url('/register.php') ?>">Create an account</a><?php endif; ?>
    </div>
    <ul class="trust">
      <li><?= View::icon('check') ?> Direct from farmers</li>
      <li><?= View::icon('check') ?> Order by the kilogram</li>
      <li><?= View::icon('check') ?> Proof of payment</li>
    </ul>
  </div>
  <div class="hero-art" aria-hidden="true">
    <img src="<?= url('/assets/img/logo.svg') ?>" alt="" width="180" height="180">
  </div>
</section>

<section class="stats" aria-label="Marketplace statistics">
  <div class="card stat"><strong data-stat="produce"><?= (int)$stats['produce'] ?></strong><span>Produce items</span></div>
  <div class="card stat"><strong data-stat="farmers"><?= (int)$stats['farmers'] ?></strong><span>Farmers</span></div>
  <div class="card stat"><strong data-stat="orders"><?= (int)$stats['orders'] ?></strong><span>Orders</span></div>
  <div class="card stat"><strong data-stat="revenue"><?= number_format((float)$stats['revenue']) ?></strong><span>RWF sold</span></div>
</section>

<?php if (!empty($pay)): ?>
<a class="card pay-card" href="<?= url('/payments.php') ?>">
  <span class="pay-icon"><?= View::icon('receipt') ?></span>
  <span><strong><?= Auth::is('buyer') ? 'Proof of payment' : 'Payments received' ?></strong>
  <span class="muted"><?= (int)$pay['count'] ?> paid &middot; <?= number_format($pay['total']) ?> RWF &middot; view receipts</span></span>
</a>
<?php endif; ?>

<section aria-labelledby="how">
  <h2 id="how" class="section-title">How it works</h2>
  <div class="steps">
    <div class="card step"><span class="step-no">1</span><h3>Farmers list produce</h3><p class="muted">Add crops with quantity, price per kg and a photo.</p></div>
    <div class="card step"><span class="step-no">2</span><h3>Buyers place orders</h3><p class="muted">Search the live catalogue and order the exact kilograms you need.</p></div>
    <div class="card step"><span class="step-no">3</span><h3>Pay &amp; get a receipt</h3><p class="muted">Pay with MTN MoMo, Airtel Money or card and print your proof of payment.</p></div>
  </div>
</section>

<section aria-labelledby="avail">
  <div class="row"><h2 id="avail" class="section-title">Available now</h2><a href="<?= url('/produce.php') ?>">View all &rarr;</a></div>
  <div class="card-grid">
  <?php foreach ($latest as $p): ?>
    <article class="card product">
      <?= View::productImage($p) ?>
      <span class="eyebrow"><?= View::e($p['location']) ?></span>
      <h3><a href="<?= url('/produce-show.php') ?>?id=<?= (int)$p['produce_id'] ?>"><?= View::e($p['name']) ?></a></h3>
      <p class="price"><strong><?= number_format((float)$p['price_per_kg']) ?></strong> RWF/kg <span class="muted">&middot; <?= View::e($p['quantity_kg']) ?> kg left</span></p>
    </article>
  <?php endforeach; if (!$latest): ?><p>No produce available yet.</p><?php endif; ?>
  </div>
</section>
<?php $scripts = [url('/assets/js/dashboard.js')]; ?>
