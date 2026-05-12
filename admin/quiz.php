<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

$GROUPS_META = [
    'objetivo'    => ['label' => 'Objetivos del cliente',   'icon' => 'target',       'desc' => 'Qué quiere lograr el cliente con el equipamiento.'],
    'experiencia' => ['label' => 'Nivel de experiencia',    'icon' => 'trending-up',  'desc' => 'Hace cuánto entrena el cliente.'],
    'frecuencia'  => ['label' => 'Frecuencia',              'icon' => 'calendar',     'desc' => 'Cuántas veces a la semana entrena.'],
    'espacio'     => ['label' => 'Espacio disponible',      'icon' => 'maximize-2',   'desc' => 'Tamaño del espacio donde irá el equipo.'],
    'presupuesto' => ['label' => 'Presupuesto',             'icon' => 'wallet',       'desc' => 'Rango de inversión del cliente.'],
    'urgencia'    => ['label' => 'Urgencia',                'icon' => 'clock',        'desc' => 'Cuándo necesita el equipamiento.'],
    'tipoNegocio' => ['label' => 'Tipo de negocio (B2B)',   'icon' => 'building-2',   'desc' => 'Sector del cliente empresarial.'],
    'tamanoB2B'   => ['label' => 'Tamaño del local B2B',    'icon' => 'square',       'desc' => 'm² del local comercial.'],
    'cantidad'    => ['label' => 'Cantidad de piezas',      'icon' => 'package',      'desc' => 'Volumen estimado del proyecto B2B.'],
    'etapa'       => ['label' => 'Etapa del proyecto',      'icon' => 'milestone',    'desc' => 'Fase actual del local.'],
    'category'    => ['label' => 'Categorías de producto',  'icon' => 'tag',          'desc' => 'Categorías que se muestran en el admin de productos.'],
];

$defaults = quiz_labels_defaults();
$overridesRaw = (string) setting('quiz_labels_overrides', '');
$overrides = $overridesRaw ? (json_decode($overridesRaw, true) ?: []) : [];

// =====================================================
// SAVE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    Auth::csrfRequire();
    $newOverrides = [];
    $posted = $_POST['labels'] ?? [];
    if (is_array($posted)) {
        foreach ($defaults as $group => $items) {
            if (!isset($posted[$group]) || !is_array($posted[$group])) continue;
            foreach ($items as $k => $defVal) {
                $v = trim((string)($posted[$group][$k] ?? ''));
                // solo guardar si difiere del default
                if ($v !== '' && $v !== $defVal) {
                    $newOverrides[$group][$k] = $v;
                }
            }
        }
    }
    Settings::set('quiz_labels_overrides', $newOverrides ? json_encode($newOverrides, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '');
    Auth::log('quiz.labels_save', 'site_settings', null, count($newOverrides) . ' grupos personalizados');
    flash_set('success', 'Etiquetas del quiz guardadas.');
    redirect('quiz.php' . (isset($_POST['_active_tab']) ? '?tab=' . urlencode($_POST['_active_tab']) : ''));
}

// =====================================================
// RESET (todo o un grupo)
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reset') {
    Auth::csrfRequire();
    $group = $_POST['group'] ?? '';
    if ($group === '_all') {
        Settings::set('quiz_labels_overrides', '');
        flash_set('success', 'Todas las etiquetas restauradas.');
    } elseif (isset($overrides[$group])) {
        unset($overrides[$group]);
        Settings::set('quiz_labels_overrides', $overrides ? json_encode($overrides, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '');
        flash_set('success', 'Grupo "' . htmlspecialchars($group) . '" restaurado.');
    }
    Auth::log('quiz.labels_reset', 'site_settings', null, $group);
    redirect('quiz.php');
}

$activeTab = $_GET['tab'] ?? 'objetivo';
if (!isset($defaults[$activeTab])) $activeTab = 'objetivo';

$pageTitle = 'Quiz / Diagnóstico';
$activeNav = 'quiz';
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1>Editor del Quiz</h1>
    <p style="margin-top:4px;font-size:.9375rem;">Personaliza los textos visibles de cada opción. Las claves técnicas se mantienen — solo cambias lo que el cliente ve.</p>
  </div>
  <form method="post" onsubmit="return confirm('¿Restaurar TODAS las etiquetas a los valores por defecto?');" style="display:inline;">
    <?= Auth::csrfField() ?>
    <input type="hidden" name="action" value="reset">
    <input type="hidden" name="group" value="_all">
    <button type="submit" class="btn btn-ghost"><i data-lucide="rotate-ccw"></i> Restaurar todo</button>
  </form>
</div>

<!-- Aviso -->
<div style="display:flex;gap:12px;padding:14px 16px;background:var(--gold-50);border-left:3px solid var(--gold-500);border-radius:6px;margin-bottom:18px;font-size:.875rem;color:var(--gray-700);">
  <i data-lucide="info" style="width:18px;height:18px;color:var(--gold-600);flex-shrink:0;margin-top:2px;"></i>
  <div>
    Para <strong>agregar o quitar opciones</strong> del quiz hay que editar el código (afecta el schema de la BD).
    Acá solo cambias el <strong>texto que ve el cliente</strong>. Si dejas un campo vacío, se usa el valor por defecto.
  </div>
</div>

<!-- TABS -->
<div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:20px;border-bottom:1.5px solid var(--gray-100);">
  <?php foreach ($GROUPS_META as $g => $meta):
      if (!isset($defaults[$g])) continue;
      $isActive = $activeTab === $g;
      $hasOverrides = !empty($overrides[$g]);
  ?>
    <a href="?tab=<?= e($g) ?>" style="display:inline-flex;align-items:center;gap:8px;padding:10px 14px;font-size:.8125rem;font-weight:600;color:<?= $isActive ? 'var(--gold-700)' : 'var(--gray-500)' ?>;border-bottom:2px solid <?= $isActive ? 'var(--gold-500)' : 'transparent' ?>;margin-bottom:-1.5px;transition:var(--tr);">
      <i data-lucide="<?= e($meta['icon']) ?>" style="width:14px;height:14px;"></i>
      <?= e($meta['label']) ?>
      <?php if ($hasOverrides): ?>
        <span style="width:6px;height:6px;border-radius:50%;background:var(--gold-500);" title="Tiene cambios personalizados"></span>
      <?php endif; ?>
    </a>
  <?php endforeach; ?>
</div>

<form method="post">
  <?= Auth::csrfField() ?>
  <input type="hidden" name="action" value="save">
  <input type="hidden" name="_active_tab" value="<?= e($activeTab) ?>">

  <?php
    $meta = $GROUPS_META[$activeTab];
    $items = $defaults[$activeTab];
  ?>
  <div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:6px;flex-wrap:wrap;">
      <div style="display:flex;align-items:center;gap:12px;">
        <div style="width:36px;height:36px;border-radius:8px;background:var(--gold-50);display:flex;align-items:center;justify-content:center;color:var(--gold-600);">
          <i data-lucide="<?= e($meta['icon']) ?>" style="width:18px;height:18px;"></i>
        </div>
        <div>
          <h2 style="font-size:1.0625rem;margin:0;"><?= e($meta['label']) ?></h2>
          <p style="font-size:.8125rem;margin:2px 0 0;"><?= e($meta['desc']) ?></p>
        </div>
      </div>
      <?php if (!empty($overrides[$activeTab])): ?>
        <button type="submit" name="action" value="reset" formaction="quiz.php" onclick="this.form.querySelector('input[name=action]').value='reset';this.form.appendChild(Object.assign(document.createElement('input'),{type:'hidden',name:'group',value:'<?= e($activeTab) ?>'}));return confirm('¿Restaurar este grupo?');" class="btn btn-ghost btn-sm">
          <i data-lucide="rotate-ccw"></i> Restaurar este grupo
        </button>
      <?php endif; ?>
    </div>

    <table class="tbl" style="margin-top:18px;">
      <thead>
        <tr>
          <th style="width:200px;">Clave técnica</th>
          <th style="width:36%;">Etiqueta por defecto</th>
          <th>Etiqueta personalizada (opcional)</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $key => $defaultLabel):
            $current = $overrides[$activeTab][$key] ?? '';
        ?>
          <tr>
            <td>
              <code style="font-family:monospace;font-size:.75rem;color:var(--gray-500);background:var(--gray-50);padding:3px 8px;border-radius:4px;"><?= e($key) ?></code>
            </td>
            <td style="color:var(--gray-700);font-size:.875rem;"><?= e($defaultLabel) ?></td>
            <td style="padding:6px 14px;">
              <input type="text" name="labels[<?= e($activeTab) ?>][<?= e($key) ?>]" value="<?= e($current) ?>" placeholder="<?= e($defaultLabel) ?>" style="padding:8px 12px;font-size:.875rem;">
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
    <a href="quiz.php?tab=<?= e($activeTab) ?>" class="btn btn-ghost"><i data-lucide="rotate-ccw"></i> Descartar</a>
    <a href="../quiz.php" target="_blank" class="btn btn-ghost"><i data-lucide="external-link"></i> Ver quiz</a>
    <button type="submit" class="btn btn-primary"><i data-lucide="check"></i> Guardar etiquetas</button>
  </div>
</form>

<?php require __DIR__ . '/_layout/footer.php'; ?>
