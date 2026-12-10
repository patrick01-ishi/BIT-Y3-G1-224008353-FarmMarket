<?php use App\Support\{View, Csrf}; ?>
<h1>Create an account</h1>
<form method="post" action="<?= url('/process-registration.php') ?>" class="form" data-validate novalidate>
  <input type="hidden" name="_csrf" value="<?= View::e(Csrf::token()) ?>">
  <label>Username <input name="username" required minlength="3" maxlength="30" pattern="[A-Za-z0-9_]{3,30}" value="<?= View::e($old('username')) ?>"></label>
  <label>Email <input type="email" name="email" required value="<?= View::e($old('email')) ?>"></label>
  <label>Password <input type="password" name="password" required minlength="8"></label>
  <label>Confirm password <input type="password" name="confirm" required data-match="password"></label>
  <label>I am a
    <select name="role">
      <option value="buyer" <?= $old('role', 'buyer') === 'buyer' ? 'selected' : '' ?>>Buyer</option>
      <option value="farmer" <?= $old('role') === 'farmer' ? 'selected' : '' ?>>Farmer</option>
    </select>
  </label>
  <button class="button">Register</button>
</form>
<p>Already registered? <a href="<?= url('/login.php') ?>">Log in</a></p>
