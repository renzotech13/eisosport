<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

$FIELDS = [
    'custom_css' => [
        'label' => 'CSS personalizado',
        'icon'  => 'paintbrush',
        'desc'  => 'Se inyecta en una etiqueta <style> al final del <head>. Sobrescribe los estilos por defecto del sitio.',
        'placeholder' => "/* Ej: cambiar color de los botones */\n.btn-primary {\n  background: #B0905E !important;\n}",
        'rows' => 14,
    ],
    'custom_head_html' => [
        'label' => 'HTML adicional en <head>',
        'icon'  => 'code',
        'desc'  => 'Útil para meta tags, scripts de tracking que no soporta el módulo de Integraciones, fuentes externas, etc. NO incluyas <style> o <script> de tracking principales — usa los módulos dedicados.',
        'placeholder' => "<!-- Ej: meta tag personalizada -->\n<meta name=\"theme-color\" content=\"#C8A876\">",
        'rows' => 8,
    ],
    'custom_body_html' => [
        'label' => 'HTML antes de </body>',
        'icon'  => 'code-2',
        'desc'  => 'Para chat widgets (Tawk.to, Crisp, Intercom), pixels secundarios, scripts que deban cargar al final.',
        'placeholder' => "<!-- Ej: chat widget -->\n<script>\n  // tu script aquí\n</script>",
        'rows' => 8,
    ],
];

// Asegurar que existen
foreach ($FIELDS as $key => $_) {
    if (!Database::value('SELECT 1 FROM site_settings WHERE setting_key = :k', [':k' => $key])) {
        Database::exec(
            "INSERT INTO site_settings (setting_key, setting_value, setting_group, setting_type, label) VALUES (:k, '', 'custom', 'textarea', :l)",
            [':k' => $key, ':l' => $key]
        );
    }
}

// =====================================================
// SAVE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::csrfRequire();
    $data = $_POST['settings'] ?? [];
    $changed = 0;

    foreach (array_keys($FIELDS) as $key) {
        $val = (string)($data[$key] ?? '');
        // Normalizar finales de línea
        $val = str_replace(["\r\n", "\r"], "\n", $val);
        $current = (string) Settings::get($key, '');
        if ($val !== $current) {
            Settings::set($key, $val);
            $changed++;
        }
    }

    Auth::log('custom_css.save', 'site_settings', null, "$changed campos modificados");
    flash_set('success', "Cambios guardados ($changed bloque" . ($changed === 1 ? '' : 's') . ').');
    redirect('custom-css.php');
}

$pageTitle = 'CSS personalizado';
$activeNav = 'custom-css';
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1>CSS &amp; HTML personalizado</h1>
    <p style="margin-top:4px;font-size:.9375rem;">Inyecta tu propio código sin tocar los archivos del proyecto.</p>
  </div>
</div>

<!-- Aviso -->
<div style="display:flex;gap:12px;padding:14px 16px;background:#FEF3C7;border-left:3px solid #F59E0B;border-radius:6px;margin-bottom:18px;font-size:.875rem;color:#78350F;">
  <i data-lucide="alert-triangle" style="width:18px;height:18px;flex-shrink:0;margin-top:2px;"></i>
  <div>
    <strong>Cuidado:</strong> el HTML que inyectes acá se renderiza tal cual. Un script malformado puede romper la web.
    Cambios visibles después de un hard refresh (<code>Ctrl+Shift+R</code>) por el cache-busting de assets.
  </div>
</div>

<form method="post" style="display:grid;gap:16px;">
  <?= Auth::csrfField() ?>

  <?php foreach ($FIELDS as $key => $f):
    $val = (string) Settings::get($key, '');
    $charCount = strlen($val);
  ?>
    <div class="card">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:6px;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:12px;">
          <div style="width:36px;height:36px;border-radius:8px;background:var(--gold-50);display:flex;align-items:center;justify-content:center;color:var(--gold-600);">
            <i data-lucide="<?= e($f['icon']) ?>" style="width:18px;height:18px;"></i>
          </div>
          <div>
            <h2 style="font-size:1.0625rem;margin:0;"><?= e($f['label']) ?></h2>
            <code style="font-family:monospace;font-size:.6875rem;color:var(--gray-400);"><?= e($key) ?></code>
          </div>
        </div>
        <span id="cnt-<?= e($key) ?>" style="font-size:.75rem;color:var(--gray-400);font-family:monospace;"><?= number_format($charCount) ?> caracteres</span>
      </div>

      <p style="font-size:.8125rem;color:var(--gray-500);margin:6px 0 12px;"><?= e($f['desc']) ?></p>

      <textarea
        name="settings[<?= e($key) ?>]"
        rows="<?= (int)$f['rows'] ?>"
        placeholder="<?= e($f['placeholder']) ?>"
        oninput="document.getElementById('cnt-<?= e($key) ?>').textContent = this.value.length.toLocaleString() + ' caracteres';"
        spellcheck="false"
        style="font-family:'Menlo','Consolas',monospace;font-size:.8125rem;line-height:1.6;background:#0A0A0A;color:#E5E5E5;border:1.5px solid #1F2937;tab-size:2;"><?= e($val) ?></textarea>
    </div>
  <?php endforeach; ?>

  <div style="display:flex;justify-content:flex-end;gap:10px;">
    <a href="custom-css.php" class="btn btn-ghost"><i data-lucide="rotate-ccw"></i> Descartar</a>
    <button type="submit" class="btn btn-primary"><i data-lucide="check"></i> Guardar código</button>
  </div>
</form>

<?php require __DIR__ . '/_layout/footer.php'; ?>
