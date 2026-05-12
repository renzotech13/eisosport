<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

// =====================================================
// CREATE / UPDATE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    Auth::csrfRequire();

    $id       = (int)($_POST['id'] ?? 0);
    $title    = trim((string)($_POST['title'] ?? ''));
    $subtitle = trim((string)($_POST['subtitle'] ?? ''));
    $icon     = trim((string)($_POST['icon'] ?? 'sparkles'));
    $position = (int)($_POST['position'] ?? 0);
    $active   = isset($_POST['active']) ? 1 : 0;

    if ($title === '') {
        flash_set('error', 'El título es obligatorio.');
        redirect('slider.php');
    }
    if ($icon === '') $icon = 'sparkles';

    if ($id > 0) {
        Database::exec(
            'UPDATE slider_items SET title=:t, subtitle=:s, icon=:i, position=:p, active=:a WHERE id=:id',
            [':t'=>$title, ':s'=>$subtitle, ':i'=>$icon, ':p'=>$position, ':a'=>$active, ':id'=>$id]
        );
        Auth::log('slider.update', 'slider_items', $id, $title);
        flash_set('success', 'Tarjeta actualizada.');
    } else {
        Database::exec(
            'INSERT INTO slider_items (title, subtitle, icon, position, active) VALUES (:t, :s, :i, :p, :a)',
            [':t'=>$title, ':s'=>$subtitle, ':i'=>$icon, ':p'=>$position, ':a'=>$active]
        );
        $newId = (int) Database::pdo()->lastInsertId();
        Auth::log('slider.create', 'slider_items', $newId, $title);
        flash_set('success', 'Tarjeta creada.');
    }
    redirect('slider.php');
}

// =====================================================
// DELETE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    Auth::csrfRequire();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        Database::exec('DELETE FROM slider_items WHERE id=:id', [':id'=>$id]);
        Auth::log('slider.delete', 'slider_items', $id);
        flash_set('success', 'Tarjeta eliminada.');
    }
    redirect('slider.php');
}

// =====================================================
// TOGGLE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
    Auth::csrfRequire();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        Database::exec('UPDATE slider_items SET active = 1 - active WHERE id=:id', [':id'=>$id]);
        Auth::log('slider.toggle', 'slider_items', $id);
    }
    redirect('slider.php');
}

// =====================================================
// REORDER (ajax-like POST con orden)
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reorder') {
    Auth::csrfRequire();
    $orderRaw = (string)($_POST['order'] ?? '');
    $order = json_decode($orderRaw, true) ?: [];
    $i = 10;
    foreach ($order as $sid) {
        $sid = (int)$sid;
        if ($sid > 0) {
            Database::exec('UPDATE slider_items SET position = :p WHERE id = :id', [':p'=>$i, ':id'=>$sid]);
            $i += 10;
        }
    }
    Auth::log('slider.reorder', 'slider_items', null, 'Reordenadas ' . count($order) . ' tarjetas');
    json_response(['ok'=>true]);
}

// =====================================================
// LOAD
// =====================================================
$editing = null;
if (isset($_GET['edit'])) {
    $editing = Database::one('SELECT * FROM slider_items WHERE id=:id', [':id' => (int)$_GET['edit']]);
}

$items = Database::all('SELECT * FROM slider_items ORDER BY position ASC, id ASC');

$ICON_OPTIONS = [
    'home' => 'Casa',
    'building-2' => 'Edificio',
    'sofa' => 'Sofá',
    'bed-double' => 'Cama',
    'utensils' => 'Comedor',
    'chef-hat' => 'Cocina',
    'briefcase' => 'Oficina',
    'sparkles' => 'Brillos',
    'gem' => 'Diamante',
    'hammer' => 'Martillo',
    'ruler' => 'Regla',
    'paintbrush' => 'Pincel',
    'package' => 'Paquete',
    'star' => 'Estrella',
    'heart' => 'Corazón',
    'award' => 'Premio',
];

$pageTitle = 'Slider del hero';
$activeNav = 'slider';
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1>Slider del hero</h1>
    <p style="margin-top:4px;font-size:.9375rem;">Tarjetas flotantes que aparecen sobre la imagen del hero. Se muestran las 3 primeras activas.</p>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start;">

  <!-- ============ LISTA ============ -->
  <div class="card no-pad">
    <?php if (!$items): ?>
      <div class="empty-state">
        <div class="ic"><i data-lucide="images"></i></div>
        <h3>Sin tarjetas</h3>
        <p>Crea la primera con el formulario de la derecha →</p>
      </div>
    <?php else: ?>
      <table class="tbl" id="sliderTbl">
        <thead>
          <tr>
            <th style="width:32px;"></th>
            <th style="width:48px;">Icon</th>
            <th>Título</th>
            <th>Subtítulo</th>
            <th style="width:80px;">Pos.</th>
            <th style="width:80px;">Activo</th>
            <th style="width:100px;text-align:right;"></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr data-id="<?= (int)$it['id'] ?>">
              <td style="cursor:grab;color:var(--gray-300);" title="Arrastra para reordenar"><i data-lucide="grip-vertical"></i></td>
              <td>
                <div style="width:36px;height:36px;border-radius:6px;background:var(--gold-50);color:var(--gold-600);display:flex;align-items:center;justify-content:center;">
                  <i data-lucide="<?= e($it['icon'] ?: 'sparkles') ?>" style="width:18px;height:18px;"></i>
                </div>
              </td>
              <td><strong style="color:var(--gray-900);font-weight:600;"><?= e($it['title']) ?></strong></td>
              <td style="color:var(--gray-500);font-size:.8125rem;"><?= e($it['subtitle'] ?: '—') ?></td>
              <td style="font-family:monospace;font-size:.8125rem;color:var(--gray-500);"><?= (int)$it['position'] ?></td>
              <td>
                <form method="post" style="display:inline;">
                  <?= Auth::csrfField() ?>
                  <input type="hidden" name="action" value="toggle">
                  <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                  <button type="submit" style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:.75rem;font-weight:600;background:<?= $it['active'] ? 'var(--gold-50)' : 'var(--gray-50)' ?>;color:<?= $it['active'] ? 'var(--gold-700)' : 'var(--gray-500)' ?>;">
                    <span style="width:6px;height:6px;border-radius:50%;background:currentColor;"></span>
                    <?= $it['active'] ? 'Sí' : 'No' ?>
                  </button>
                </form>
              </td>
              <td class="actions">
                <a href="?edit=<?= (int)$it['id'] ?>" title="Editar"><i data-lucide="edit-3"></i></a>
                <form method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar esta tarjeta?');">
                  <?= Auth::csrfField() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                  <button type="submit" title="Eliminar"><i data-lucide="trash-2"></i></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <p style="font-size:.75rem;color:var(--gray-400);padding:10px 14px;">
        <i data-lucide="info" style="width:12px;height:12px;display:inline-block;vertical-align:-2px;"></i>
        Solo las 3 primeras tarjetas activas (por posición ascendente) se muestran en el hero.
      </p>
    <?php endif; ?>
  </div>

  <!-- ============ FORMULARIO ============ -->
  <div class="card" style="position:sticky;top:90px;">
    <h2 style="font-size:1.0625rem;margin-bottom:16px;display:flex;align-items:center;gap:10px;">
      <i data-lucide="<?= $editing ? 'edit-3' : 'plus-circle' ?>" style="width:18px;height:18px;color:var(--gold-600);"></i>
      <?= $editing ? 'Editar tarjeta' : 'Nueva tarjeta' ?>
    </h2>

    <form method="post" style="display:grid;gap:14px;">
      <?= Auth::csrfField() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)($editing['id'] ?? 0) ?>">

      <div>
        <label for="f-title">Título *</label>
        <input type="text" id="f-title" name="title" required maxlength="150" value="<?= e($editing['title'] ?? '') ?>" placeholder="Ej. Para tu casa">
      </div>

      <div>
        <label for="f-subtitle">Subtítulo</label>
        <input type="text" id="f-subtitle" name="subtitle" maxlength="255" value="<?= e($editing['subtitle'] ?? '') ?>" placeholder="Ej. Residencial">
      </div>

      <div>
        <label for="f-icon">Icono (Lucide)</label>
        <select id="f-icon" name="icon" onchange="document.getElementById('iconPreview').setAttribute('data-lucide', this.value); lucide.createIcons();">
          <?php $currentIcon = $editing['icon'] ?? 'sparkles'; ?>
          <?php foreach ($ICON_OPTIONS as $k => $v): ?>
            <option value="<?= e($k) ?>" <?= $currentIcon === $k ? 'selected' : '' ?>><?= e($v) ?> · <?= e($k) ?></option>
          <?php endforeach; ?>
        </select>
        <div style="margin-top:8px;display:flex;align-items:center;gap:10px;font-size:.8125rem;color:var(--gray-500);">
          Vista previa:
          <div style="width:40px;height:40px;border-radius:8px;background:var(--gold-50);color:var(--gold-600);display:flex;align-items:center;justify-content:center;">
            <i id="iconPreview" data-lucide="<?= e($currentIcon) ?>" style="width:20px;height:20px;"></i>
          </div>
        </div>
      </div>

      <div>
        <label for="f-position">Posición</label>
        <input type="number" id="f-position" name="position" value="<?= (int)($editing['position'] ?? (count($items) + 1) * 10) ?>">
        <p style="font-size:.6875rem;color:var(--gray-400);margin-top:4px;">Menor = aparece primero</p>
      </div>

      <div>
        <label style="display:inline-flex;align-items:center;gap:10px;cursor:pointer;font-weight:500;">
          <input type="checkbox" name="active" value="1" <?= ($editing['active'] ?? 1) ? 'checked' : '' ?> style="width:auto;padding:0;margin:0;">
          <span>Activa (visible en el hero)</span>
        </label>
      </div>

      <div style="display:flex;gap:8px;margin-top:6px;">
        <button type="submit" class="btn btn-primary" style="flex:1;">
          <i data-lucide="check"></i> <?= $editing ? 'Guardar cambios' : 'Crear tarjeta' ?>
        </button>
        <?php if ($editing): ?>
          <a href="slider.php" class="btn btn-ghost"><i data-lucide="x"></i></a>
        <?php endif; ?>
      </div>
    </form>
  </div>

</div>

<script>
// ============ Drag & drop reorder (vanilla) ============
(function(){
  const tbody = document.querySelector('#sliderTbl tbody');
  if (!tbody) return;

  let dragRow = null;

  tbody.querySelectorAll('tr').forEach(row => {
    row.draggable = true;
    row.addEventListener('dragstart', e => {
      dragRow = row;
      row.style.opacity = '0.4';
    });
    row.addEventListener('dragend', () => {
      row.style.opacity = '';
      // POST nuevo orden
      const order = [...tbody.querySelectorAll('tr')].map(r => r.dataset.id);
      const fd = new FormData();
      fd.append('action', 'reorder');
      fd.append('_csrf', '<?= e(Auth::csrfToken()) ?>');
      fd.append('order', JSON.stringify(order));
      fetch('slider.php', { method: 'POST', body: fd })
        .then(r => r.json()).then(() => {
          // re-pintar columna de posición
          [...tbody.querySelectorAll('tr')].forEach((r, i) => {
            const posTd = r.children[4];
            if (posTd) posTd.textContent = (i + 1) * 10;
          });
        });
    });
    row.addEventListener('dragover', e => {
      e.preventDefault();
      if (dragRow && dragRow !== row) {
        const rect = row.getBoundingClientRect();
        const next = (e.clientY - rect.top) > rect.height / 2;
        tbody.insertBefore(dragRow, next ? row.nextSibling : row);
      }
    });
  });
})();
</script>

<?php require __DIR__ . '/_layout/footer.php'; ?>
