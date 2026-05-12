<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

$id = (int) input('id', 0);
if (!$id) redirect('leads.php');

// =====================================================
// UPDATE (status / notes)
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    Auth::csrfRequire();
    $newStatus = trim((string)($_POST['status'] ?? 'new'));
    $newNotes  = trim((string)($_POST['notes']  ?? ''));
    $valid = ['new','contacted','quoted','closed','lost'];
    if (!in_array($newStatus, $valid, true)) $newStatus = 'new';

    Database::exec(
        'UPDATE leads SET status = :s, notes = :n WHERE id = :id',
        [':s' => $newStatus, ':n' => $newNotes, ':id' => $id]
    );
    Auth::log('lead.update', 'leads', $id, "status={$newStatus}");
    flash_set('success', 'Lead actualizado.');
    redirect('lead.php?id=' . $id);
}

$lead = Database::one('SELECT * FROM leads WHERE id = :id', [':id' => $id]);
if (!$lead) {
    flash_set('error', 'Lead no encontrado.');
    redirect('leads.php');
}

$LABELS = quiz_labels();
$areas  = json_decode($lead['areas'] ?? '[]', true) ?: [];
$sm     = lead_status_meta($lead['status']);

$pageTitle = 'Lead #' . $lead['id'];
$activeNav = 'leads';
$breadcrumb = [
    ['label' => 'Leads', 'url' => 'leads.php'],
    ['label' => $lead['nombre']],
];
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1><?= e($lead['nombre']) ?></h1>
    <p style="margin-top:4px;font-size:.9375rem;">
      <?= e($lead['email']) ?>
      <?php if ($lead['telefono']): ?>
        · <a href="<?= e(whatsapp_link()) ?>" target="_blank" style="color:var(--green-600);font-weight:500;">
            <?= e($lead['telefono']) ?>
          </a>
      <?php endif; ?>
      · Recibido <?= e(time_ago($lead['created_at'])) ?>
    </p>
  </div>
  <div style="display:flex;gap:10px;">
    <a href="leads.php" class="btn btn-ghost"><i data-lucide="arrow-left"></i> Volver</a>
    <a href="mailto:<?= e($lead['email']) ?>" class="btn btn-primary"><i data-lucide="mail"></i> Enviar email</a>
  </div>
</div>

<div style="display:grid;grid-template-columns:1.6fr 1fr;gap:20px;align-items:start;">

  <!-- Detalles del diagnóstico -->
  <div style="display:grid;gap:20px;">

    <div class="card">
      <h3 style="display:flex;align-items:center;gap:10px;margin-bottom:18px;"><i data-lucide="clipboard-list" style="width:18px;height:18px;color:var(--green-600);"></i> Diagnóstico</h3>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px 24px;">
        <div>
          <div style="font-size:.6875rem;text-transform:uppercase;letter-spacing:.04em;color:var(--gray-400);font-weight:600;margin-bottom:4px;">Tipo de empresa</div>
          <strong style="font-size:.9375rem;color:var(--gray-900);font-weight:600;"><?= e($LABELS['tipoNegocio'][$lead['tipo_negocio']] ?? '—') ?></strong>
        </div>
        <div>
          <div style="font-size:.6875rem;text-transform:uppercase;letter-spacing:.04em;color:var(--gray-400);font-weight:600;margin-bottom:4px;">Momento actual</div>
          <strong style="font-size:.9375rem;color:var(--gray-900);font-weight:600;"><?= e($LABELS['momento'][$lead['momento']] ?? '—') ?></strong>
        </div>
        <div>
          <div style="font-size:.6875rem;text-transform:uppercase;letter-spacing:.04em;color:var(--gray-400);font-weight:600;margin-bottom:4px;">Urgencia</div>
          <strong style="font-size:.9375rem;color:var(--gray-900);font-weight:600;"><?= e($LABELS['urgencia'][$lead['urgencia']] ?? '—') ?></strong>
        </div>
        <div>
          <div style="font-size:.6875rem;text-transform:uppercase;letter-spacing:.04em;color:var(--gray-400);font-weight:600;margin-bottom:4px;">Empresa</div>
          <strong style="font-size:.9375rem;color:var(--gray-900);font-weight:600;"><?= e($lead['empresa'] ?: '—') ?></strong>
        </div>
      </div>

      <hr style="border:none;border-top:1px solid var(--gray-100);margin:20px 0;">

      <div style="font-size:.6875rem;text-transform:uppercase;letter-spacing:.04em;color:var(--gray-400);font-weight:600;margin-bottom:10px;">Muebles solicitados</div>
      <?php if (!$areas): ?>
        <p style="color:var(--gray-400);font-size:.875rem;">No se indicaron áreas.</p>
      <?php else: ?>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
          <?php foreach ($areas as $a): ?>
            <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;background:var(--green-50);color:var(--green-700);border-radius:999px;font-size:.8125rem;font-weight:600;border:1px solid var(--green-300);">
              <i data-lucide="check" style="width:12px;height:12px;"></i><?= e($LABELS['areas'][$a] ?? $a) ?>
            </span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($lead['mensaje']): ?>
        <hr style="border:none;border-top:1px solid var(--gray-100);margin:20px 0;">
        <div style="font-size:.6875rem;text-transform:uppercase;letter-spacing:.04em;color:var(--gray-400);font-weight:600;margin-bottom:8px;">Comentarios del lead</div>
        <div style="background:var(--gray-25);border-radius:var(--r-md);padding:14px 16px;font-size:.9375rem;color:var(--gray-700);line-height:1.6;"><?= nl2br(e($lead['mensaje'])) ?></div>
      <?php endif; ?>
    </div>

    <!-- Edit -->
    <div class="card">
      <h3 style="display:flex;align-items:center;gap:10px;margin-bottom:18px;"><i data-lucide="edit-3" style="width:18px;height:18px;color:var(--green-600);"></i> Gestión interna</h3>
      <form method="post">
        <?= Auth::csrfField() ?>
        <input type="hidden" name="action" value="update">
        <div class="form-grid">
          <div class="field">
            <label for="status">Estado</label>
            <select id="status" name="status">
              <?php foreach (['new','contacted','quoted','closed','lost'] as $s): $sm2 = lead_status_meta($s); ?>
                <option value="<?= e($s) ?>" <?= $lead['status'] === $s ? 'selected' : '' ?>><?= e($sm2['label']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label>Última actualización</label>
            <input type="text" value="<?= e(format_date($lead['updated_at'])) ?>" disabled>
          </div>
          <div class="field full">
            <label for="notes">Notas internas</label>
            <textarea id="notes" name="notes" rows="4" placeholder="Anota llamadas, próximos pasos, observaciones..."><?= e($lead['notes'] ?? '') ?></textarea>
          </div>
        </div>
        <div class="form-actions">
          <a href="leads.php" class="btn btn-ghost">Cancelar</a>
          <button type="submit" class="btn btn-primary"><i data-lucide="save"></i> Guardar cambios</button>
        </div>
      </form>
    </div>

  </div>

  <!-- Sidebar derecho -->
  <div style="display:grid;gap:20px;">

    <div class="card">
      <h3 style="display:flex;align-items:center;gap:10px;margin-bottom:14px;"><i data-lucide="info" style="width:18px;height:18px;color:var(--green-600);"></i> Estado</h3>
      <span class="status" style="color:<?= e($sm['color']) ?>;background:<?= e($sm['bg']) ?>;font-size:.8125rem;padding:6px 14px;"><?= e($sm['label']) ?></span>
      <div style="margin-top:18px;display:grid;gap:8px;">
        <a href="<?= e(whatsapp_link('Hola ' . explode(' ', $lead['nombre'])[0] . ', vimos tu diagnóstico en mohrroce.com.')) ?>" target="_blank" class="btn btn-ghost" style="justify-content:flex-start;">
          <i data-lucide="message-circle"></i> Contactar por WhatsApp
        </a>
        <a href="mailto:<?= e($lead['email']) ?>" class="btn btn-ghost" style="justify-content:flex-start;">
          <i data-lucide="mail"></i> Enviar email
        </a>
      </div>
    </div>

    <div class="card">
      <h3 style="display:flex;align-items:center;gap:10px;margin-bottom:14px;"><i data-lucide="globe" style="width:18px;height:18px;color:var(--green-600);"></i> Origen</h3>
      <div style="display:grid;gap:10px;font-size:.8125rem;">
        <div style="display:flex;justify-content:space-between;gap:10px;">
          <span style="color:var(--gray-500);">Recibido</span>
          <strong style="color:var(--gray-900);font-weight:500;text-align:right;"><?= e(format_date($lead['created_at'])) ?></strong>
        </div>
        <div style="display:flex;justify-content:space-between;gap:10px;">
          <span style="color:var(--gray-500);">IP</span>
          <strong style="color:var(--gray-900);font-weight:500;font-family:monospace;"><?= e($lead['ip_address'] ?: '—') ?></strong>
        </div>
        <?php if ($lead['utm_source']): ?>
          <div style="display:flex;justify-content:space-between;gap:10px;">
            <span style="color:var(--gray-500);">UTM source</span>
            <strong style="color:var(--gray-900);font-weight:500;"><?= e($lead['utm_source']) ?></strong>
          </div>
        <?php endif; ?>
        <?php if ($lead['utm_medium']): ?>
          <div style="display:flex;justify-content:space-between;gap:10px;">
            <span style="color:var(--gray-500);">UTM medium</span>
            <strong style="color:var(--gray-900);font-weight:500;"><?= e($lead['utm_medium']) ?></strong>
          </div>
        <?php endif; ?>
        <?php if ($lead['utm_campaign']): ?>
          <div style="display:flex;justify-content:space-between;gap:10px;">
            <span style="color:var(--gray-500);">UTM campaign</span>
            <strong style="color:var(--gray-900);font-weight:500;"><?= e($lead['utm_campaign']) ?></strong>
          </div>
        <?php endif; ?>
        <?php if ($lead['referer']): ?>
          <div>
            <div style="color:var(--gray-500);margin-bottom:4px;">Referer</div>
            <div style="color:var(--gray-700);word-break:break-all;font-size:.75rem;font-family:monospace;background:var(--gray-25);padding:6px 8px;border-radius:6px;"><?= e($lead['referer']) ?></div>
          </div>
        <?php endif; ?>
      </div>
    </div>

  </div>

</div>

<?php require __DIR__ . '/_layout/footer.php'; ?>
