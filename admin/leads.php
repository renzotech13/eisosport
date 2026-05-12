<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

// =====================================================
// EXPORT CSV
// =====================================================
if (($_GET['export'] ?? '') === 'csv') {
    $rows = Database::all('SELECT * FROM leads ORDER BY created_at DESC');
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="leads-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputs($out, "\xEF\xBB\xBF"); // BOM UTF-8 para Excel
    fputcsv($out, ['ID','Fecha','Nombre','Empresa','Email','Teléfono','Tipo','Áreas','Momento','Urgencia','Estado','Mensaje','Notas','IP']);
    foreach ($rows as $r) {
        $objetivo = json_decode($r['objetivo'] ?? '[]', true) ?: [];
        fputcsv($out, [
            $r['id'],
            $r['created_at'],
            $r['nombre'],
            $r['empresa'],
            $r['email'],
            $r['telefono'],
            $r['tipo_negocio'],
            implode(' | ', $objetivo),
            $r['urgencia'],
            $r['urgencia'],
            $r['status'],
            $r['mensaje'],
            $r['notes'],
            $r['ip_address'],
        ]);
    }
    fclose($out);
    exit;
}

// =====================================================
// DELETE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    Auth::csrfRequire();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        Database::exec('DELETE FROM leads WHERE id = :id', [':id' => $id]);
        Auth::log('lead.delete', 'leads', $id);
        flash_set('success', 'Lead eliminado.');
    }
    redirect('leads.php');
}

// =====================================================
// FILTROS
// =====================================================
$q       = trim((string) input('q', ''));
$status  = trim((string) input('status', ''));
$validStatus = ['new','contacted','quoted','closed','lost'];

$where = ['1=1'];
$params = [];
if ($q !== '') {
    $where[] = '(nombre LIKE :q OR email LIKE :q OR empresa LIKE :q)';
    $params[':q'] = '%' . $q . '%';
}
if (in_array($status, $validStatus, true)) {
    $where[] = 'status = :status';
    $params[':status'] = $status;
}
$wsql = implode(' AND ', $where);

// Pagination
$page    = max(1, (int) input('page', 1));
$perPage = 20;
$offset  = ($page - 1) * $perPage;

$total = (int) Database::value("SELECT COUNT(*) FROM leads WHERE $wsql", $params);
$pages = max(1, (int) ceil($total / $perPage));

$leads = Database::all(
    "SELECT id, nombre, empresa, email, telefono, path, status, created_at
     FROM leads WHERE $wsql ORDER BY created_at DESC LIMIT $perPage OFFSET $offset",
    $params
);

$pageTitle = 'Leads';
$activeNav = 'leads';
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1>Leads del diagnóstico</h1>
    <p style="margin-top:4px;font-size:.9375rem;"><?= number_format($total) ?> registros encontrados.</p>
  </div>
  <a href="?export=csv" class="btn btn-ghost"><i data-lucide="download"></i> Exportar CSV</a>
</div>

<form method="get" class="filterbar">
  <div class="search">
    <i data-lucide="search"></i>
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Buscar por nombre, email o empresa..." />
  </div>
  <select name="status">
    <option value="">Todos los estados</option>
    <?php foreach ($validStatus as $s): $sm = lead_status_meta($s); ?>
      <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($sm['label']) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit" class="btn btn-primary"><i data-lucide="filter"></i> Filtrar</button>
  <?php if ($q !== '' || $status !== ''): ?>
    <a href="leads.php" class="btn btn-ghost"><i data-lucide="x"></i> Limpiar</a>
  <?php endif; ?>
</form>

<div class="card no-pad">
  <?php if (!$leads): ?>
    <div class="empty-state">
      <div class="ic"><i data-lucide="inbox"></i></div>
      <h3>Sin resultados</h3>
      <p><?= ($q !== '' || $status !== '') ? 'No hay leads que coincidan con tu filtro.' : 'Aún no se han recibido leads.' ?></p>
    </div>
  <?php else: ?>
    <table class="tbl">
      <thead>
        <tr>
          <th>Lead</th>
          <th>Empresa</th>
          <th>Tipo</th>
          <th>Estado</th>
          <th>Recibido</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($leads as $l): $sm = lead_status_meta($l['status']); $LABELS = quiz_labels(); ?>
          <tr>
            <td>
              <strong style="color:var(--gray-900);font-weight:600;"><?= e($l['nombre']) ?></strong>
              <div style="color:var(--gray-500);font-size:.75rem;">
                <?= e($l['email']) ?>
                <?php if ($l['telefono']): ?> · <?= e($l['telefono']) ?><?php endif; ?>
              </div>
            </td>
            <td><?= e($l['empresa'] ?: '—') ?></td>
            <td>
              <?php if ($l['tipo_negocio']): ?>
                <span style="color:var(--gray-700);font-size:.8125rem;"><?= e($LABELS['tipoNegocio'][$l['tipo_negocio']] ?? $l['tipo_negocio']) ?></span>
              <?php else: ?>—<?php endif; ?>
            </td>
            <td><span class="status" style="color:<?= e($sm['color']) ?>;background:<?= e($sm['bg']) ?>"><?= e($sm['label']) ?></span></td>
            <td style="color:var(--gray-500);font-size:.8125rem;"><?= e(time_ago($l['created_at'])) ?></td>
            <td class="actions">
              <a href="lead.php?id=<?= (int)$l['id'] ?>" title="Ver detalle"><i data-lucide="eye"></i></a>
              <a href="mailto:<?= e($l['email']) ?>" title="Enviar email"><i data-lucide="mail"></i></a>
              <form method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar este lead?');">
                <?= Auth::csrfField() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$l['id'] ?>">
                <button type="submit" title="Eliminar"><i data-lucide="trash-2"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php if ($pages > 1): ?>
<div style="display:flex;justify-content:center;gap:6px;margin-top:24px;">
  <?php
    $base = '?' . http_build_query(array_filter(['q' => $q, 'status' => $status]));
    for ($p = 1; $p <= $pages; $p++):
        $u = $base . ($base === '?' ? '' : '&') . 'page=' . $p;
  ?>
    <a href="<?= e($u) ?>" class="btn btn-<?= $p === $page ? 'primary' : 'ghost' ?> btn-sm"><?= $p ?></a>
  <?php endfor; ?>
</div>
<?php endif; ?>

<?php require __DIR__ . '/_layout/footer.php'; ?>
