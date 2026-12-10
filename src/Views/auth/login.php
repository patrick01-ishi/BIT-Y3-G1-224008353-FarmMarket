<?php use App\Support\{View, Csrf}; ?>
<h1>Log in</h1>
<form method="post" action="<?= url('/process-login.php') ?>" class="form" data-validate novalidate>
  <input type="hidden" name="_csrf" value="<?= View::e(Csrf::token()) ?>">
  <label>Username <input name="username" required autocomplete="username"></label>
  <label>Password <input type="password" name="password" required autocomplete="current-password"></label>
  <button class="button">Log in</button>
</form>
<p>No account? <a href="<?= url('/register.php') ?>">Register</a></p>
