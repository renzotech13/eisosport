<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

// =====================================================
// MAPEO DE GRUPOS → ETIQUETA E ICONO
// =====================================================
$GROUP_META = [
    'brand'        => ['label' => 'Marca',                  'icon' => 'sparkles'],
    'contact'      => ['label' => 'Contacto',               'icon' => 'phone'],
    'hero'         => ['label' => 'Hero (portada)',         'icon' => 'image'],
    'paths'        => ['label' => 'Sección dual path',      'icon' => 'split'],
    'spaces'       => ['label' => 'Sección espacios B2C',   'icon' => 'home'],
    'b2b'          => ['label' => 'Sección B2B',            'icon' => 'building-2'],
    'cta'          => ['label' => 'CTA final',              'icon' => 'send'],
    'footer'       => ['label' => 'Footer',                 'icon' => 'panel-bottom'],
];

// Excluimos integrations y custom (tienen sus propios módulos)
$EXCLUDED_GROUPS = ['integrations', 'custom'];

// =====================================================
// SAVE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::csrfRequire();

    $values = $_POST['settings'] ?? [];
    if (!is_array($values)) $values = [];

    try {
        $updated = 0;

        // 1) Texto / textarea / html / url / number / color
        foreach ($values as $key => $val) {
            $key = preg_replace('/[^a-z0-9_]/i', '', (string) $key);
            if ($key === '') continue;
            // No permitir tocar settings que pertenecen a otros módulos
            $meta = Database::one('SELECT setting_group FROM site_settings WHERE setting_key = :k', [':k' => $key]);
            if (!$meta) continue;
            if (in_array($meta['setting_group'], $EXCLUDED_GROUPS, true)) continue;
            Settings::set($key, (string)$val);
            $updated++;
        }

        // 2) Booleanos (checkboxes — los unchecked no llegan en $_POST)
        foreach ($_POST['_bool_keys'] ?? [] as $boolKey) {
            $boolKey = preg_replace('/[^a-z0-9_]/i', '', (string)$boolKey);
            if ($boolKey === '') continue;
            $meta = Database::one('SELECT setting_group FROM site_settings WHERE setting_key = :k', [':k' => $boolKey]);
            if (!$meta || in_array($meta['setting_group'], $EXCLUDED_GROUPS, true)) continue;
            $on = isset($values[$boolKey]) ? '1' : '0';
            Settings::set($boolKey, $on);
        }

        // 3) Imágenes — file uploads o URL manual
        foreach ($_FILES as $field => $info) {
            if (strpos($field, 'img_') !== 0) continue;
            $key = substr($field, 4);
            $key = preg_replace('/[^a-z0-9_]/i', '', $key);
            $meta = Database::one('SELECT setting_value, setting_group FROM site_settings WHERE setting_key = :k', [':k' => $key]);
            if (!$meta || in_array($meta['setting_group'], $EXCLUDED_GROUPS, true)) continue;

            // Si subió archivo, súbelo y reemplaza
            if (!empty($info['name']) && $info['error'] !== UPLOAD_ERR_NO_FILE) {
                $url = Upload::image($field, 'settings');
                if ($url) {
                    // Borra la imagen anterior si era nuestra
                    if (!empty($meta['setting_value']) && strpos($meta['setting_value'], 'assets/uploads/') === 0) {
                        Upload::deleteByUrl($meta['setting_value']);
                    }
                    Settings::set($key, $url);
                }
            }
        }

        // 4) Botón "Quitar imagen"
        foreach ($_POST['_remove_img'] ?? [] as $removeKey) {
            $removeKey = preg_replace('/[^a-z0-9_]/i', '', (string)$removeKey);
            $meta = Database::one('SELECT setting_value, setting_group FROM site_settings WHERE setting_key = :k', [':k' => $removeKey]);
            if (!$meta || in_array($meta['setting_group'], $EXCLUDED_GROUPS, true)) continue;
            if (!empty($meta['setting_value']) && strpos($meta['setting_value'], 'assets/uploads/') === 0) {
                Upload::deleteByUrl($meta['setting_value']);
            }
            Settings::set($removeKey, '');
        }

        Auth::log('settings.save', 'site_settings', null, "Guardadas $updated claves");
        flash_set('success', 'Configuración guardada correctamente.');
    } catch (Throwable $e) {
        flash_set('error', 'Error al guardar: ' . $e->getMessage());
    }

    redirect('settings.php' . (isset($_POST['_active_tab']) ? '#tab-' . preg_replace('/[^a-z0-9_-]/i','',$_POST['_active_tab']) : ''));
}

// =====================================================
// LOAD
// =====================================================
$grouped = Settings::grouped();
foreach ($EXCLUDED_GROUPS as $g) unset($grouped[$g]);

// Ordenar por nuestro orden definido en $GROUP_META
$ordered = [];
foreach ($GROUP_META as $g => $m) {
    if (isset($grouped[$g])) $ordered[$g] = $grouped[$g];
}
foreach ($grouped as $g => $items) {
    if (!isset($ordered[$g])) $ordered[$g] = $items;
}

$activeTab = $_GET['tab'] ?? array_key_first($ordered);

$pageTitle = 'Configuración general';
$activeNav = 'settings';
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1>Configuración general</h1>
    <p style="margin-top:4px;font-size:.9375rem;">Edita textos, contactos, hero, footer y CTA del sitio público.</p>
  </div>
  <a href="../index.php" target="_blank" class="btn btn-ghost"><i data-lucide="external-link"></i> Ver sitio</a>
</div>

<!-- TABS -->
<div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:20px;border-bottom:1.5px solid var(--gray-100);padding-bottom:0;">
  <?php foreach ($ordered as $g => $items):
      $meta = $GROUP_META[$g] ?? ['label' => ucfirst($g), 'icon' => 'folder'];
      $isActive = $activeTab === $g;
  ?>
    <a href="?tab=<?= e($g) ?>" id="tab-<?= e($g) ?>" style="display:inline-flex;align-items:center;gap:8px;padding:10px 16px;font-size:.875rem;font-weight:600;color:<?= $isActive ? 'var(--gold-700)' : 'var(--gray-500)' ?>;border-bottom:2px solid <?= $isActive ? 'var(--gold-500)' : 'transparent' ?>;margin-bottom:-1.5px;transition:var(--tr);">
      <i data-lucide="<?= e($meta['icon']) ?>" style="width:15px;height:15px;"></i>
      <?= e($meta['label']) ?>
      <span style="background:<?= $isActive ? 'var(--gold-100)' : 'var(--gray-50)' ?>;color:<?= $isActive ? 'var(--gold-700)' : 'var(--gray-500)' ?>;padding:1px 7px;border-radius:999px;font-size:.6875rem;font-weight:700;"><?= count($items) ?></span>
    </a>
  <?php endforeach; ?>
</div>

<form method="post" enctype="multipart/form-data">
  <?= Auth::csrfField() ?>
  <input type="hidden" name="_active_tab" value="<?= e($activeTab) ?>">

  <?php foreach ($ordered as $g => $items):
      if ($g !== $activeTab) continue;
      $meta = $GROUP_META[$g] ?? ['label' => ucfirst($g), 'icon' => 'folder'];
  ?>
    <div class="card" style="margin-bottom:16px;">
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:6px;">
        <div style="width:36px;height:36px;border-radius:8px;background:var(--gold-50);display:flex;align-items:center;justify-content:center;color:var(--gold-600);">
          <i data-lucide="<?= e($meta['icon']) ?>" style="width:18px;height:18px;"></i>
        </div>
        <div>
          <h2 style="font-size:1.0625rem;margin:0;"><?= e($meta['label']) ?></h2>
          <p style="font-size:.8125rem;margin:2px 0 0;"><?= count($items) ?> ajustes</p>
        </div>
      </div>

      <div style="display:grid;gap:18px;margin-top:18px;">
        <?php foreach ($items as $row):
            $key   = $row['setting_key'];
            $val   = $row['setting_value'] ?? '';
            $type  = $row['setting_type'] ?? 'text';
            $label = $row['label'] ?: $key;
            $desc  = $row['description'] ?? '';
            $id    = 'f-' . $key;
        ?>
          <div>
            <label for="<?= e($id) ?>" style="display:flex;justify-content:space-between;align-items:baseline;gap:8px;">
              <span><?= e($label) ?></span>
              <span style="font-family:monospace;font-size:.6875rem;color:var(--gray-400);font-weight:500;"><?= e($key) ?></span>
            </label>

            <?php if ($type === 'textarea' || $type === 'html'): ?>
              <textarea id="<?= e($id) ?>" name="settings[<?= e($key) ?>]" rows="<?= $type === 'html' ? 4 : 3 ?>" <?= $type === 'html' ? 'style="font-family:monospace;font-size:.8125rem;"' : '' ?>><?= e($val) ?></textarea>
              <?php if ($type === 'html'): ?>
                <p style="font-size:.6875rem;color:var(--gray-400);margin-top:4px;font-style:italic;">Acepta HTML. Etiquetas como &lt;em&gt;, &lt;br&gt;, &lt;span class="gold italic"&gt; funcionan.</p>
              <?php endif; ?>

            <?php elseif ($type === 'boolean'): ?>
              <input type="hidden" name="_bool_keys[]" value="<?= e($key) ?>">
              <label style="display:inline-flex;align-items:center;gap:10px;cursor:pointer;font-weight:500;">
                <input type="checkbox" id="<?= e($id) ?>" name="settings[<?= e($key) ?>]" value="1" <?= $val ? 'checked' : '' ?> style="width:auto;padding:0;margin:0;">
                <span>Activado</span>
              </label>

            <?php elseif ($type === 'color'): ?>
              <div style="display:flex;gap:10px;align-items:center;">
                <input type="color" id="<?= e($id) ?>" name="settings[<?= e($key) ?>]" value="<?= e($val ?: '#000000') ?>" style="width:60px;height:42px;padding:4px;cursor:pointer;">
                <input type="text" value="<?= e($val) ?>" placeholder="#HEX" style="flex:1;font-family:monospace;" oninput="this.previousElementSibling.value=this.value;" onchange="this.previousElementSibling.value=this.value;">
              </div>

            <?php elseif ($type === 'number'): ?>
              <input type="number" id="<?= e($id) ?>" name="settings[<?= e($key) ?>]" value="<?= e($val) ?>">

            <?php elseif ($type === 'image'): ?>
              <div style="display:grid;grid-template-columns:120px 1fr;gap:14px;align-items:start;border:1.5px dashed var(--gray-100);border-radius:8px;padding:12px;">
                <div style="width:120px;height:120px;border-radius:6px;background:var(--gray-50);display:flex;align-items:center;justify-content:center;overflow:hidden;border:1px solid var(--gray-100);">
                  <?php if ($val): ?>
                    <img src="<?= e(asset_url($val)) ?>" alt="" style="width:100%;height:100%;object-fit:contain;">
                  <?php else: ?>
                    <i data-lucide="image-off" style="width:32px;height:32px;color:var(--gray-300);"></i>
                  <?php endif; ?>
                </div>
                <div style="display:grid;gap:8px;">
                  <div>
                    <label style="font-size:.75rem;margin-bottom:4px;color:var(--gray-500);">Subir nueva imagen</label>
                    <input type="file" name="img_<?= e($key) ?>" accept="image/*" style="font-size:.8125rem;padding:6px;">
                  </div>
                  <div>
                    <label style="font-size:.75rem;margin-bottom:4px;color:var(--gray-500);">…o pegar URL manual</label>
                    <input type="text" id="<?= e($id) ?>" name="settings[<?= e($key) ?>]" value="<?= e($val) ?>" placeholder="https://… o assets/uploads/…" style="font-size:.8125rem;">
                  </div>
                  <?php if ($val && strpos($val, 'assets/uploads/') === 0): ?>
                    <label style="display:inline-flex;align-items:center;gap:6px;font-size:.75rem;color:var(--red);cursor:pointer;font-weight:500;">
                      <input type="checkbox" name="_remove_img[]" value="<?= e($key) ?>" style="width:auto;padding:0;margin:0;">
                      Eliminar imagen actual al guardar
                    </label>
                  <?php endif; ?>
                </div>
              </div>

            <?php elseif ($type === 'url'): ?>
              <input type="url" id="<?= e($id) ?>" name="settings[<?= e($key) ?>]" value="<?= e($val) ?>" placeholder="https://…">

            <?php else: ?>
              <input type="text" id="<?= e($id) ?>" name="settings[<?= e($key) ?>]" value="<?= e($val) ?>">
            <?php endif; ?>

            <?php if ($desc): ?>
              <p style="font-size:.75rem;color:var(--gray-400);margin-top:5px;"><?= e($desc) ?></p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>

  <div style="display:flex;justify-content:flex-end;gap:10px;position:sticky;bottom:0;background:linear-gradient(180deg,transparent,var(--gray-25) 30%);padding:18px 0 6px;margin-top:8px;">
    <a href="settings.php?tab=<?= e($activeTab) ?>" class="btn btn-ghost"><i data-lucide="rotate-ccw"></i> Descartar</a>
    <button type="submit" class="btn btn-primary"><i data-lucide="check"></i> Guardar cambios</button>
  </div>
</form>

<?php require __DIR__ . '/_layout/footer.php'; ?>
