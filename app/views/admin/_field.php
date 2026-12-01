<?php /** @var string $name @var array $f @var callable $val @var array $errors */
$id = 'f-' . $name;
$v = $val($name);
$err = $errors[$name] ?? null;
$describedBy = trim((!empty($f['hint']) ? "$id-hint " : '') . ($err ? "$id-err" : ''));
$aria = ($describedBy ? ' aria-describedby="' . e($describedBy) . '"' : '') . ($err ? ' aria-invalid="true"' : '');
?>
<div class="field field-<?= e($f['type']) ?>">
<?php if ($f['type'] === 'checkbox'): ?>
  <label class="check"><input type="checkbox" id="<?= e($id) ?>" name="<?= e($name) ?>" value="1"<?= $v ? ' checked' : '' ?>> <?= e($f['label']) ?></label>
<?php else: ?>
  <label for="<?= e($id) ?>"><?= e($f['label']) ?><?= !empty($f['required']) ? ' <span class="req">*</span>' : '' ?></label>
  <?php switch ($f['type']):
    case 'textarea': ?>
      <textarea id="<?= e($id) ?>" name="<?= e($name) ?>" rows="<?= (int) ($f['rows'] ?? 4) ?>"<?= $aria ?>><?= e($v) ?></textarea>
      <?php break;
    case 'richtext': ?>
      <textarea id="<?= e($id) ?>" name="<?= e($name) ?>" rows="24" data-richtext<?= $aria ?>><?= e($v) ?></textarea>
      <?php break;
    case 'select': ?>
      <select id="<?= e($id) ?>" name="<?= e($name) ?>"<?= $aria ?>>
        <?php foreach ($f['options'] as $k => $label): ?><option value="<?= e($k) ?>"<?= (string) $v === (string) $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach ?>
      </select>
      <?php break;
    case 'number': ?>
      <input type="number" id="<?= e($id) ?>" name="<?= e($name) ?>" value="<?= e($v) ?>"<?= $aria ?>>
      <?php break;
    case 'datetime': ?>
      <input type="datetime-local" id="<?= e($id) ?>" name="<?= e($name) ?>" value="<?= e($v ? date('Y-m-d\TH:i', strtotime((string) $v)) : '') ?>"<?= $aria ?>>
      <?php break;
    case 'image': ?>
      <?php if ($v): ?>
        <img class="thumb" src="<?= e(image_url($v)) ?>" alt="">
        <label class="check small"><input type="checkbox" name="<?= e($name) ?>_remove" value="1"> Remove image</label>
      <?php endif ?>
      <input type="hidden" name="<?= e($name) ?>" value="<?= e($v) ?>">
      <input type="file" id="<?= e($id) ?>" name="<?= e($name) ?>_file" accept="image/jpeg,image/png,image/webp,image/gif"<?= $aria ?>>
      <?php break;
    default: ?>
      <input type="text" id="<?= e($id) ?>" name="<?= e($name) ?>" value="<?= e($v) ?>"<?= !empty($f['required']) ? ' required' : '' ?><?= $aria ?>>
  <?php endswitch ?>
<?php endif ?>
<?php if (!empty($f['hint'])): ?><p class="hint" id="<?= e($id) ?>-hint"><?= e($f['hint']) ?></p><?php endif ?>
<?php if ($err): ?><p class="field-error" id="<?= e($id) ?>-err"><?= e($err) ?></p><?php endif ?>
</div>
