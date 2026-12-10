<?php use App\Support\{View, Csrf}; ?>
<a href="<?= url('/orders.php') ?>">&larr; My orders</a>
<h1>Pay for order #<?= (int)$o['order_id'] ?></h1>
<div class="card pay-summary">
  <p><strong><?= View::e($o['produce_name']) ?></strong> · <?= View::e($o['quantity_kg']) ?> kg · from <?= View::e($o['farmer_name']) ?></p>
  <p class="amount"><?= number_format((float)$o['total']) ?> <small>RWF to pay</small></p>
</div>
<form method="post" action="<?= url('/payment-save.php') ?>" class="form" novalidate>
  <input type="hidden" name="_csrf" value="<?= View::e(Csrf::token()) ?>">
  <input type="hidden" name="order_id" value="<?= (int)$o['order_id'] ?>">
  <label>Payment method
    <select name="method" id="method" required>
      <?php foreach (\App\Models\Payment::METHODS as $m): ?>
        <option value="<?= View::e($m) ?>" <?= $old('method', 'MTN MoMo') === $m ? 'selected' : '' ?>><?= View::e($m) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label id="phone-row">Mobile money number
    <input name="payer_phone" id="payer_phone" inputmode="tel" placeholder="0788123456" value="<?= View::e($old('payer_phone')) ?>">
  </label>
  <button class="button">Confirm payment of <?= number_format((float)$o['total']) ?> RWF</button>
  <p class="muted">Simulated payment: no real money moves and no card details are collected or stored.</p>
</form>
