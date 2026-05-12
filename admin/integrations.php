<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

// Definimos cada integración con su key, label, placeholder, validación y ayuda
$INTEGRATIONS = [
    'tracking' => [
        'label' => 'Tracking & Analytics',
        'icon'  => 'bar-chart-3',
        'fields' => [
            ['key' => 'ga_tracking_id',  'label' => 'Google Analytics 4',     'type' => 'text',     'placeholder' => 'G-XXXXXXXXXX',           'help' => 'ID de medición de GA4. Empieza con G-'],
            ['key' => 'fb_pixel_id',     'label' => 'Meta (Facebook) Pixel',   'type' => 'text',     'placeholder' => '1234567890123456',       'help' => '15-16 dígitos del Pixel ID.'],
            ['key' => 'gtm_id',          'label' => 'Google Tag Manager',      'type' => 'text',     'placeholder' => 'GTM-XXXXXXX',            'help' => 'Container ID. Empieza con GTM-'],
        ],
    ],
    'contacto' => [
        'label' => 'Canales de contacto',
        'icon'  => 'message-circle',
        'fields' => [
            ['key' => 'whatsapp_number',         'label' => 'WhatsApp (solo dígitos con código país)', 'type' => 'text', 'placeholder' => '51950316207', 'help' => 'Sin +, sin espacios. Ej: 51950316207'],
            ['key' => 'phone_display',           'label' => 'Teléfono visible (formato bonito)',       'type' => 'text', 'placeholder' => '+51 950 316 207'],
            ['key' => 'contact_email',           'label' => 'Email público de contacto',                'type' => 'text', 'placeholder' => 'contacto@eisosport.com'],
            ['key' => 'whatsapp_message_default','label' => 'Mensaje pre-armado de WhatsApp',          'type' => 'textarea', 'placeholder' => 'Hola, vi su web y me gustaría más información...', 'help' => 'Se prerrellena cuando el cliente abre WhatsApp desde la web.'],
        ],
    ],
    'agendamiento' => [
        'label' => 'Agendamiento',
        'icon'  => 'calendar',
        'fields' => [
            ['key' => 'calendly_url', 'label' => 'URL pública de Calendly', 'type' => 'url', 'placeholder' => 'https://calendly.com/usuario/evento', 'help' => 'Se incrusta en el resultado del quiz. Tiene que ser una URL completa.'],
        ],
    ],
];

// Aplanar para POST
$ALL_KEYS = [];
foreach ($INTEGRATIONS as $sec) foreach ($sec['fields'] as $f) $ALL_KEYS[] = $f['key'];

// Asegurar que todos los keys existen en site_settings (para los nuevos como whatsapp_message_default)
foreach ($ALL_KEYS as $k) {
    $exists = Database::value('SELECT 1 FROM site_settings WHERE setting_key = :k', [':k' => $k]);
    if (!$exists) {
        Database::exec(
            "INSERT INTO site_settings (setting_key, setting_value, setting_group, setting_type, label) VALUES (:k, '', 'integrations', 'text', :l)",
            [':k' => $k, ':l' => $k]
        );
    }
}

// =====================================================
// SAVE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::csrfRequire();
    $data = $_POST['settings'] ?? [];
    $errors = [];
    $changed = 0;

    foreach ($ALL_KEYS as $key) {
        $val = trim((string)($data[$key] ?? ''));

        // Validaciones suaves
        if ($key === 'whatsapp_number' && $val !== '' && !preg_match('/^\d{8,15}$/', $val)) {
            $errors[] = 'WhatsApp: solo dígitos (8 a 15).';
            continue;
        }
        if ($key === 'ga_tracking_id' && $val !== '' && !preg_match('/^(G|UA)-[A-Z0-9-]+$/i', $val)) {
            $errors[] = 'GA ID inválido. Debe empezar con G- o UA-.';
        }
        if ($key === 'gtm_id' && $val !== '' && !preg_match('/^GTM-[A-Z0-9]+$/i', $val)) {
            $errors[] = 'GTM ID inválido. Debe empezar con GTM-';
        }
        if ($key === 'fb_pixel_id' && $val !== '' && !preg_match('/^\d{10,20}$/', $val)) {
            $errors[] = 'Pixel ID inválido. Debe tener entre 10 y 20 dígitos.';
        }
        if (in_array($key, ['calendly_url'], true) && $val !== '' && !filter_var($val, FILTER_VALIDATE_URL)) {
            $errors[] = 'Calendly URL no es una URL válida.';
        }

        $current = (string) Settings::get($key, '');
        if ($val !== $current) {
            Settings::set($key, $val);
            $changed++;
        }
    }

    if ($errors) {
        flash_set('error', implode(' / ', $errors));
    } else {
        Auth::log('integrations.save', 'site_settings', null, "Modificadas $changed claves");
        flash_set('success', "Integraciones guardadas ($changed cambios).");
    }
    redirect('integrations.php');
}

$pageTitle = 'Integraciones';
$activeNav = 'integrations';
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1>Integraciones</h1>
    <p style="margin-top:4px;font-size:.9375rem;">Conecta el sitio con Google Analytics, Meta Pixel, Tag Manager, WhatsApp y Calendly.</p>
  </div>
</div>

<form method="post" style="display:grid;gap:18px;">
  <?= Auth::csrfField() ?>

  <?php foreach ($INTEGRATIONS as $secKey => $sec): ?>
    <div class="card">
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:18px;">
        <div style="width:36px;height:36px;border-radius:8px;background:var(--gold-50);display:flex;align-items:center;justify-content:center;color:var(--gold-600);">
          <i data-lucide="<?= e($sec['icon']) ?>" style="width:18px;height:18px;"></i>
        </div>
        <h2 style="font-size:1.0625rem;margin:0;"><?= e($sec['label']) ?></h2>
      </div>

      <div style="display:grid;gap:14px;">
        <?php foreach ($sec['fields'] as $f):
          $val = (string) Settings::get($f['key'], '');
        ?>
          <div>
            <label for="f-<?= e($f['key']) ?>" style="display:flex;justify-content:space-between;align-items:baseline;gap:8px;">
              <span><?= e($f['label']) ?></span>
              <span style="font-family:monospace;font-size:.6875rem;color:var(--gray-400);"><?= e($f['key']) ?></span>
            </label>

            <?php if (($f['type'] ?? 'text') === 'textarea'): ?>
              <textarea id="f-<?= e($f['key']) ?>" name="settings[<?= e($f['key']) ?>]" rows="3" placeholder="<?= e($f['placeholder'] ?? '') ?>"><?= e($val) ?></textarea>
            <?php elseif ($f['type'] === 'url'): ?>
              <input type="url" id="f-<?= e($f['key']) ?>" name="settings[<?= e($f['key']) ?>]" value="<?= e($val) ?>" placeholder="<?= e($f['placeholder'] ?? '') ?>">
            <?php else: ?>
              <input type="text" id="f-<?= e($f['key']) ?>" name="settings[<?= e($f['key']) ?>]" value="<?= e($val) ?>" placeholder="<?= e($f['placeholder'] ?? '') ?>">
            <?php endif; ?>

            <?php if (!empty($f['help'])): ?>
              <p style="font-size:.6875rem;color:var(--gray-400);margin-top:5px;"><?= e($f['help']) ?></p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>

  <!-- ESTADO ACTUAL -->
  <div class="card">
    <h2 style="font-size:1.0625rem;margin-bottom:14px;display:flex;align-items:center;gap:10px;">
      <i data-lucide="check-circle-2" style="width:18px;height:18px;color:var(--gold-600);"></i>
      Estado de conexiones
    </h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:10px;">
      <?php
        $checks = [
          ['key' => 'ga_tracking_id',  'label' => 'GA4'],
          ['key' => 'fb_pixel_id',     'label' => 'Meta Pixel'],
          ['key' => 'gtm_id',          'label' => 'GTM'],
          ['key' => 'whatsapp_number', 'label' => 'WhatsApp'],
          ['key' => 'calendly_url',    'label' => 'Calendly'],
        ];
        foreach ($checks as $c):
          $on = trim((string) Settings::get($c['key'], '')) !== '';
      ?>
        <div style="display:flex;align-items:center;gap:10px;padding:10px 12px;border:1px solid <?= $on ? 'var(--gold-300)' : 'var(--gray-100)' ?>;border-radius:8px;background:<?= $on ? 'var(--gold-50)' : 'var(--white)' ?>;">
          <span style="width:8px;height:8px;border-radius:50%;background:<?= $on ? '#16A34A' : 'var(--gray-300)' ?>;"></span>
          <strong style="font-size:.875rem;font-weight:600;color:var(--gray-700);"><?= e($c['label']) ?></strong>
          <span style="margin-left:auto;font-size:.75rem;color:var(--gray-400);"><?= $on ? 'Conectado' : 'Vacío' ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div style="display:flex;justify-content:flex-end;gap:10px;">
    <a href="integrations.php" class="btn btn-ghost"><i data-lucide="rotate-ccw"></i> Descartar</a>
    <button type="submit" class="btn btn-primary"><i data-lucide="check"></i> Guardar integraciones</button>
  </div>
</form>

<?php require __DIR__ . '/_layout/footer.php'; ?>
