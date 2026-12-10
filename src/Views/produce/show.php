<?php use App\Support\{View, Csrf, Auth}; $inStock = $p['available'] && $p['quantity_kg'] > 0; ?>
<a href="<?= url('/produce.php') ?>">&larr; All produce</a>
<h1><?= View::e($p['name']) ?></h1>
<div class="card">
  <?= View::productImage($p, 'large') ?>
  <p><strong>Price:</strong> <?= number_format((float)$p['price_per_kg']) ?> RWF/kg</p>
  <p><strong>In stock:</strong> <?= View::e($p['quantity_kg']) ?> kg</p>
  <p><strong>Farmer:</strong> <?= View::e($p['farmer_name']) ?> (<?= View::e($p['location']) ?>) · <?= View::e($p['farmer_phone']) ?></p>
</div>
<?php if (Auth::is('buyer') && $inStock): ?>
<h2>Place an order</h2>
<form method="post" action="<?= url('/order-save.php') ?>" class="form" data-validate novalidate>
  <input type="hidden" name="_csrf" value="<?= View::e(Csrf::token()) ?>">
  <input type="hidden" name="produce_id" value="<?= (int)$p['produce_id'] ?>">
  <label>Quantity (kg) <input type="number" name="quantity_kg" step="0.01" min="0.01" max="<?= View::e($p['quantity_kg']) ?>" required value="<?= View::e($old('quantity_kg')) ?>"></label>
  <button class="button">Order (simulated payment)</button>
</form>
<?php elseif (!Auth::check()): ?>
<p><a href="<?= url('/login.php') ?>">Log in</a> as a buyer to order.</p>
<?php elseif (!$inStock): ?>
<p class="muted">This produce is currently unavailable.</p>
<?php endif; ?>
