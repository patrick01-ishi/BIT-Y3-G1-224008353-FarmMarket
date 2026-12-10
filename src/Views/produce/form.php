<?php use App\Support\{View, Csrf}; $v = fn($k, $d = '') => $old($k, $p ? (string)$p[$k] : $d); ?>
<h1><?= $p ? 'Edit produce' : 'New produce' ?></h1>
<form method="post" action="<?= url('/produce-save.php') ?>" enctype="multipart/form-data" class="form" data-validate novalidate>
  <input type="hidden" name="_csrf" value="<?= View::e(Csrf::token()) ?>">
  <input type="hidden" name="id" value="<?= (int)($p['produce_id'] ?? 0) ?>">
  <label>Name <input name="name" required minlength="2" maxlength="100" value="<?= View::e($v('name')) ?>"></label>
  <label>Quantity (kg) <input type="number" name="quantity_kg" step="0.01" min="0" required value="<?= View::e($v('quantity_kg')) ?>"></label>
  <label>Price per kg (RWF) <input type="number" name="price_per_kg" step="0.01" min="0.01" required value="<?= View::e($v('price_per_kg')) ?>"></label>
  <?php if (\App\Support\Upload::exists($p['image_path'] ?? null)): ?>
    <div><p><strong>Current image</strong></p>
      <img class="thumb" src="<?= url('/') ?><?= View::e($p['image_path']) ?>" alt="<?= View::e($p['name']) ?>">
      <label class="check"><input type="checkbox" name="remove_image" value="1"> Remove current image</label></div>
  <?php endif; ?>
  <label>Product image (JPG, PNG or WEBP, max 2 MB)
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
  </label>
  <p class="muted">Choose a photo of this product, then click Save. To replace it later, edit the product and choose a new file.</p>
  <img id="image-preview" class="thumb" alt="" hidden>
  <label class="check"><input type="checkbox" name="available" value="1" <?= ($p ? $p['available'] : 1) || $old('available') ? 'checked' : '' ?>> Available for sale</label>
  <button class="button">Save</button> <a href="<?= url('/produce.php') ?>">Cancel</a>
</form>
<script>
document.getElementById('image').addEventListener('change', function () {
  const f = this.files[0], img = document.getElementById('image-preview');
  if (f && f.size > 2 * 1024 * 1024) { alert('Image is larger than 2 MB.'); this.value = ''; img.hidden = true; return; }
  if (f) { img.src = URL.createObjectURL(f); img.hidden = false; } else { img.hidden = true; }
});
</script>
