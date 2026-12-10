<?php use App\Support\{View, Auth, Csrf}; $u = Auth::user();
$payCount = 0;
if ($u) { try { $payCount = \App\Models\Payment::summary($u['role'], (int)$u['user_id'])['count']; } catch (\Throwable $e) { /* payments table missing on an old DB: hide the count */ } } ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="base" content="<?= View::e(url('')) ?>">
  <meta name="csrf" content="<?= View::e(Csrf::token()) ?>">
  <title><?= View::e($title ?? 'FarmMarket') ?> · FarmMarket</title>
  <link rel="icon" type="image/svg+xml" href="<?= url('/assets/img/favicon.svg') ?>">
  <link rel="stylesheet" href="<?= url('/assets/css/style.css') ?>">
</head>
<body data-role="<?= View::e($u['role'] ?? '') ?>" data-uid="<?= (int)($u['user_id'] ?? 0) ?>">
<header class="site-header">
  <a class="brand" href="<?= url('/') ?>"><img class="brand-logo" src="<?= url('/assets/img/logo.svg') ?>" alt="" width="34" height="34"><span>Farm<b>Market</b></span></a>
  <nav aria-label="Primary">
    <a href="<?= url('/') ?>">Home</a>
    <a href="<?= url('/produce.php') ?>">Produce</a>
    <a href="<?= url('/farmers.php') ?>">Farmers</a>
    <?php if ($u): ?>
      <a href="<?= url('/orders.php') ?>">Orders</a>
      <a class="icon-link" href="<?= url('/payments.php') ?>" title="Proof of payment" aria-label="Proof of payment, <?= (int)$payCount ?> paid"><?= View::icon('receipt') ?><?php if ($payCount): ?><span class="count"><?= (int)$payCount ?></span><?php endif; ?></a>
      <?php if ($u['role'] === 'farmer'): ?><a href="<?= url('/farmer-form.php') ?>">My profile</a><?php endif; ?>
      <form method="post" action="<?= url('/logout.php') ?>" class="inline">
        <input type="hidden" name="_csrf" value="<?= View::e(Csrf::token()) ?>">
        <button class="link-button">Logout (<?= View::e($u['username']) ?>)</button>
      </form>
    <?php else: ?>
      <a href="<?= url('/login.php') ?>">Login</a>
      <a href="<?= url('/register.php') ?>">Register</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php if (!empty($success)): ?><p class="flash success" role="status"><?= View::e($success) ?></p><?php endif; ?>
<?php if (!empty($errors)): ?><ul class="flash error" role="alert"><?php foreach ($errors as $err): ?><li><?= View::e($err) ?></li><?php endforeach; ?></ul><?php endif; ?>
