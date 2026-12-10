<?php use App\Support\{View, Csrf, Auth}; ?>
<h1>Orders</h1>
<div class="table-wrap">
<table class="table">
  <thead><tr><th>#</th><th>Produce</th><th>Buyer</th><th>Farmer</th><th>Qty (kg)</th><th>Total (RWF)</th><th>Status</th><th>Payment</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr>
      <td><?= (int)$o['order_id'] ?></td><td><?= View::e($o['produce_name']) ?></td>
      <td><?= View::e($o['buyer_name']) ?></td><td><?= View::e($o['farmer_name']) ?></td>
      <td><?= View::e($o['quantity_kg']) ?></td><td><?= number_format((float)$o['total']) ?></td>
      <td><span class="badge <?= strtolower(View::e($o['status'])) ?>"><?= View::e($o['status']) ?></span></td>
      <td>
        <?php if (!empty($o['payment_id'])): ?>
          <span class="badge pay-<?= strtolower(View::e($o['payment_status'])) ?>"><?= View::e($o['payment_status']) ?></span>
          <a class="icon-btn" href="<?= url('/receipt.php') ?>?id=<?= (int)$o['order_id'] ?>" title="View proof of payment" aria-label="View proof of payment for order <?= (int)$o['order_id'] ?>"><?= View::icon('receipt') ?></a>
        <?php elseif ($o['status'] === 'Cancelled'): ?><span class="muted">—</span>
        <?php elseif (Auth::is('buyer')): ?><a class="button" href="<?= url('/payment.php') ?>?order=<?= (int)$o['order_id'] ?>">Pay now</a>
        <?php else: ?><span class="badge">Unpaid</span><?php endif; ?>
      </td>
      <td>
        <?php
          $next = ['Pending' => ['Confirmed', 'Cancelled'], 'Confirmed' => ['Delivered', 'Cancelled']][$o['status']] ?? [];
          foreach ($next as $s):
            if (Auth::is('buyer') && !($s === 'Cancelled' && $o['status'] === 'Pending')) continue; ?>
          <form method="post" action="<?= url('/order-status.php') ?>" class="inline">
            <input type="hidden" name="_csrf" value="<?= View::e(Csrf::token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$o['order_id'] ?>">
            <input type="hidden" name="status" value="<?= View::e($s) ?>">
            <button class="button <?= $s === 'Cancelled' ? 'danger' : 'secondary' ?>"><?= View::e($s) ?></button>
          </form>
        <?php endforeach; ?>
      </td>
    </tr>
  <?php endforeach; if (!$orders): ?><tr><td colspan="9">No orders yet.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
