<?php use App\Support\{View, Csrf}; $v = fn($k) => $old($k, $f ? (string)$f[$k] : ''); ?>
<h1><?= $f ? 'Edit farmer profile' : 'Create farmer profile' ?></h1>
<form method="post" action="<?= url('/farmer-save.php') ?>" class="form" data-validate novalidate>
  <input type="hidden" name="_csrf" value="<?= View::e(Csrf::token()) ?>">
  <input type="hidden" name="id" value="<?= (int)($f['farmer_id'] ?? 0) ?>">
  <label>Full name <input name="full_name" required minlength="3" value="<?= View::e($v('full_name')) ?>"></label>
  <label>Phone <input name="phone" required pattern="\+?[0-9]{9,15}" value="<?= View::e($v('phone')) ?>"></label>
  <label>Location <input name="location" required minlength="2" value="<?= View::e($v('location')) ?>"></label>
  <button class="button">Save</button>
</form>
