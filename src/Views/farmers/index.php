<?php use App\Support\{View, Csrf, Auth}; ?>
<h1>Farmers</h1>
<table class="table">
  <thead><tr><th>Name</th><th>Location</th><th>Phone</th><th>Produce</th><?php if (Auth::is('admin')): ?><th></th><?php endif; ?></tr></thead>
  <tbody>
  <?php foreach ($farmers as $f): ?>
    <tr>
      <td><?= View::e($f['full_name']) ?></td><td><?= View::e($f['location']) ?></td>
      <td><?= View::e($f['phone']) ?></td><td><?= (int)$f['produce_count'] ?></td>
      <?php if (Auth::is('admin')): ?>
      <td>
        <a class="button secondary" href="<?= url('/farmer-form.php') ?>?id=<?= (int)$f['farmer_id'] ?>">Edit</a>
        <form method="post" action="<?= url('/farmer-delete.php') ?>" class="inline" onsubmit="return confirm('Delete this farmer and their produce?');">
          <input type="hidden" name="_csrf" value="<?= View::e(Csrf::token()) ?>">
          <input type="hidden" name="id" value="<?= (int)$f['farmer_id'] ?>">
          <button class="button danger">Delete</button>
        </form>
      </td>
      <?php endif; ?>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
