<?php use App\Support\{View, Csrf, Auth}; use App\Controllers\ProduceController; ?>
<div class="row"><h1>Produce</h1>
<?php if (Auth::is('farmer', 'admin')): ?><a class="button" href="<?= url('/produce-form.php') ?>">+ Add produce</a><?php endif; ?></div>
<form method="get" action="<?= url('/produce.php') ?>" class="search">
  <input id="produce-search" type="search" name="q" value="<?= View::e($q) ?>" placeholder="Search name, farmer or location" aria-label="Search produce">
  <button class="button">Search</button>
</form>
<p id="async-status" aria-live="polite" class="muted"></p>
<p class="muted"><span id="produce-count"><?= count($produce) ?></span> item(s)</p>
<div id="produce-grid" class="card-grid">
<?php foreach ($produce as $p): ?>
  <article class="card" data-id="<?= (int)$p['produce_id'] ?>">
    <?= View::productImage($p) ?>
    <span class="eyebrow"><?= $p['available'] && $p['quantity_kg'] > 0 ? 'Available' : 'Sold out' ?></span>
    <h3><a href="<?= url('/produce-show.php') ?>?id=<?= (int)$p['produce_id'] ?>"><?= View::e($p['name']) ?></a></h3>
    <p><?= number_format((float)$p['price_per_kg']) ?> RWF/kg · <?= View::e($p['quantity_kg']) ?> kg</p>
    <p class="muted"><?= View::e($p['farmer_name']) ?> — <?= View::e($p['location']) ?></p>
    <?php if (Auth::check() && ProduceController::canManage($p)): ?>
    <div class="card-actions">
      <a class="button secondary" href="<?= url('/produce-form.php') ?>?id=<?= (int)$p['produce_id'] ?>">Edit</a>
      <form method="post" action="<?= url('/produce-delete.php') ?>" class="inline">
        <input type="hidden" name="_csrf" value="<?= View::e(Csrf::token()) ?>">
        <input type="hidden" name="id" value="<?= (int)$p['produce_id'] ?>">
        <button class="button danger js-delete" data-id="<?= (int)$p['produce_id'] ?>">Delete</button>
      </form>
    </div>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
<?php if (!$produce): ?><p>No produce matches.</p><?php endif; ?>
</div>
<?php $scripts = [url('/assets/js/produce-live.js')]; ?>
