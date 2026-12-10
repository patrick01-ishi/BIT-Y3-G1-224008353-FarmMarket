</main>
<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-brand"><img src="<?= url('/assets/img/logo.svg') ?>" alt="" width="30" height="30"> <strong>FarmMarket</strong>
      <span>Online Farm Produce Marketplace &middot; Rwanda</span></div>
    <nav class="footer-links" aria-label="Footer">
      <a href="<?= url('/produce.php') ?>">Produce</a><a href="<?= url('/farmers.php') ?>">Farmers</a><a href="<?= url('/login.php') ?>">Login</a>
    </nav>
  </div>
  <p class="footer-note">&copy; <?= date('Y') ?> FarmMarket &middot; payments are simulated for demonstration</p>
</footer>
<script src="<?= url('/assets/js/api.js') ?>"></script>
<script src="<?= url('/assets/js/validation.js') ?>"></script>
<?php if (!empty($scripts)): foreach ($scripts as $s): ?><script src="<?= \App\Support\View::e($s) ?>"></script><?php endforeach; endif; ?>
</body>
</html>
