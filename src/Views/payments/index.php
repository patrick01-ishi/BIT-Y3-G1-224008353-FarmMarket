<?php use App\Support\{View, Auth};
$heading = Auth::is('buyer') ? 'My proofs of payment' : (Auth::is('farmer') ? 'Payments received' : 'All payments'); ?>
<h1><?= View::icon('receipt') ?> <?= View::e($heading) ?></h1>
<p class="lede"><?= (int)$summary['count'] ?> paid · <?= number_format($summary['total']) ?> RWF</p>
<div class="table-wrap">
<table class="table">
  <thead><tr><th>Receipt no.</th><th>Date</th><th>Order</th><th>Produce</th><th><?= Auth::is('buyer') ? 'Farmer' : 'Buyer' ?></th><th>Method</th><th>Amount (RWF)</th><th>Status</th><th>Proof</th></tr></thead>
  <tbody>
  <?php foreach ($payments as $p): ?>
    <tr>
      <td><?= View::e($p['reference']) ?></td><td><?= View::e(substr((string)$p['paid_at'], 0, 10)) ?></td>
      <td>#<?= (int)$p['order_id'] ?></td><td><?= View::e($p['produce_name']) ?></td>
      <td><?= View::e(Auth::is('buyer') ? $p['farmer_name'] : $p['buyer_name']) ?></td>
      <td><?= View::e($p['method']) ?></td><td><?= number_format((float)$p['amount']) ?></td>
      <td><span class="badge pay-<?= strtolower(View::e($p['status'])) ?>"><?= View::e($p['status']) ?></span></td>
      <td><a class="icon-btn" href="<?= url('/receipt.php') ?>?id=<?= (int)$p['order_id'] ?>" title="View proof of payment" aria-label="View proof of payment for order <?= (int)$p['order_id'] ?>"><?= View::icon('receipt') ?></a></td>
    </tr>
  <?php endforeach; if (!$payments): ?><tr><td colspan="9">No payments yet.<?= Auth::is('buyer') ? ' Pay for an order from <a href="' . url('/orders.php') . '">My orders</a>.' : '' ?></td></tr><?php endif; ?>
  </tbody>
</table>
</div>
