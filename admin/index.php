<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

// Stats
$totalLeads  = (int) Database::value('SELECT COUNT(*) FROM leads');
$leads7d     = (int) Database::value('SELECT COUNT(*) FROM leads WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)');
$leadsPrev7d = (int) Database::value('SELECT COUNT(*) FROM leads WHERE created_at >= DATE_SUB(NOW(), INTERVAL 14 DAY) AND created_at < DATE_SUB(NOW(), INTERVAL 7 DAY)');
$newLeads    = (int) Database::value("SELECT COUNT(*) FROM leads WHERE status = 'new'");
$contacted   = (int) Database::value("SELECT COUNT(*) FROM leads WHERE status = 'contacted'");
$totalProducts = (int) Database::value('SELECT COUNT(*) FROM products WHERE active = 1');
$productsWithImg = (int) Database::value("SELECT COUNT(*) FROM products WHERE active = 1 AND imagen_principal IS NOT NULL AND imagen_principal != ''");

$delta7d = $leadsPrev7d > 0
    ? round((($leads7d - $leadsPrev7d) / $leadsPrev7d) * 100)
    : ($leads7d > 0 ? 100 : 0);

// Recientes
$recent = Database::all('SELECT id, nombre, email, empresa, status, created_at FROM leads ORDER BY created_at DESC LIMIT 8');

// Top objetivos solicitados (en lugar de "muebles")
$topGoalsRaw = Database::all(
    "SELECT objetivo FROM leads WHERE objetivo IS NOT NULL AND objetivo != '' AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
);
$counts = [];
foreach ($topGoalsRaw as $r) {
    $g = $r['objetivo'];
    if ($g) $counts[$g] = ($counts[$g] ?? 0) + 1;
}
arsort($counts);
$counts = array_slice($counts, 0, 5, true);
$LABELS = quiz_labels();
$goalLabels = $LABELS['objetivo'] ?? [];

$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1>¡Hola, <?= e(explode(' ', Auth::user()['name'])[0]) ?>!</h1>
    <p style="margin-top:4px;font-size:.9375rem;">Aquí está el resumen de tu sitio.</p>
  </div>
  <a href="leads.php" class="btn btn-primary"><i data-lucide="inbox"></i> Ver todos los leads</a>
</div>

<!-- Stats -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="ic"><i data-lucide="users"></i></div>
    <div class="label">Total de leads</div>
    <div class="value"><?= number_format($totalLeads) ?></div>
  </div>

  <div class="stat-card">
    <div class="ic" style="background:#FEE2E2;color:#DC2626"><i data-lucide="bell"></i></div>
    <div class="label">Sin contactar</div>
    <div class="value"><?= number_format($newLeads) ?></div>
    <?php if ($newLeads > 0): ?>
      <div class="delta down"><i data-lucide="arrow-up-right"></i> requieren atención</div>
    <?php endif; ?>
  </div>

  <div class="stat-card">
    <div class="ic" style="background:#EDE9FE;color:#7C3AED"><i data-lucide="package"></i></div>
    <div class="label">Productos activos</div>
    <div class="value"><?= number_format($totalProducts) ?></div>
    <?php if ($productsWithImg > 0): ?>
      <div class="delta up" style="color:var(--gold-700);"><i data-lucide="image"></i> <?= $productsWithImg ?> con foto</div>
    <?php endif; ?>
  </div>

  <div class="stat-card">
    <div class="ic" style="background:#E0F2FE;color:#0EA5E9"><i data-lucide="trending-up"></i></div>
    <div class="label">Últimos 7 días</div>
    <div class="value"><?= number_format($leads7d) ?></div>
    <?php if ($delta7d !== 0): ?>
      <div class="delta <?= $delta7d > 0 ? 'up' : 'down' ?>">
        <i data-lucide="<?= $delta7d > 0 ? 'arrow-up-right' : 'arrow-down-right' ?>"></i>
        <?= $delta7d > 0 ? '+' : '' ?><?= $delta7d ?>% vs semana anterior
      </div>
    <?php endif; ?>
  </div>
</div>

<div style="display:grid;grid-template-columns:1.6fr 1fr;gap:20px;align-items:start;">

  <!-- Leads recientes -->
  <div class="card no-pad">
    <div class="card-head">
      <h3>Leads recientes</h3>
      <a href="leads.php" class="ml-auto btn btn-ghost btn-sm">Ver todos <i data-lucide="arrow-right"></i></a>
    </div>
    <?php if (!$recent): ?>
      <div class="empty-state">
        <div class="ic"><i data-lucide="inbox"></i></div>
        <h3>Aún no tienes leads</h3>
        <p>Cuando alguien complete el diagnóstico, aparecerá aquí.</p>
      </div>
    <?php else: ?>
      <table class="tbl">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Empresa</th>
            <th>Estado</th>
            <th>Cuándo</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recent as $l): $sm = lead_status_meta($l['status']); ?>
            <tr>
              <td>
                <strong style="color:var(--gray-900);font-weight:600;"><?= e($l['nombre']) ?></strong>
                <div style="color:var(--gray-500);font-size:.75rem;"><?= e($l['email']) ?></div>
              </td>
              <td><?= e($l['empresa'] ?: '—') ?></td>
              <td>
                <span class="status" style="color:<?= e($sm['color']) ?>;background:<?= e($sm['bg']) ?>"><?= e($sm['label']) ?></span>
              </td>
              <td style="color:var(--gray-500);font-size:.8125rem;"><?= e(time_ago($l['created_at'])) ?></td>
              <td class="actions">
                <a href="lead.php?id=<?= (int)$l['id'] ?>" title="Ver detalle"><i data-lucide="arrow-right"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <!-- Top objetivos -->
  <div class="card">
    <h3 style="margin-bottom:6px;">Objetivos más solicitados</h3>
    <p style="font-size:.8125rem;margin-bottom:18px;">Últimos 30 días</p>
    <?php if (!$counts): ?>
      <p style="color:var(--gray-400);font-size:.875rem;">Aún sin datos suficientes.</p>
    <?php else: ?>
      <?php $max = max($counts); ?>
      <?php foreach ($counts as $key => $count): $pct = $max > 0 ? ($count / $max) * 100 : 0; ?>
        <div style="margin-bottom:14px;">
          <div style="display:flex;justify-content:space-between;font-size:.8125rem;color:var(--gray-700);font-weight:500;margin-bottom:6px;">
            <span><?= e($goalLabels[$key] ?? $key) ?></span>
            <strong style="color:var(--gray-900);"><?= (int)$count ?></strong>
          </div>
          <div style="height:6px;background:var(--gray-100);border-radius:3px;overflow:hidden;">
            <div style="height:100%;background:linear-gradient(90deg,var(--gold-500),var(--gold-600));border-radius:inherit;width:<?= round($pct) ?>%;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

</div>

<?php require __DIR__ . '/_layout/footer.php'; ?>
