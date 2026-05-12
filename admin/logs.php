<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

// =====================================================
// CLEAR (>30d, >90d, todo)
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'clear') {
    Auth::csrfRequire();
    $scope = $_POST['scope'] ?? '';
    if ($scope === '30') {
        $n = Database::exec('DELETE FROM activity_log WHERE created_at < (NOW() - INTERVAL 30 DAY)');
        flash_set('success', "Se eliminaron $n registros de más de 30 días.");
    } elseif ($scope === '90') {
        $n = Database::exec('DELETE FROM activity_log WHERE created_at < (NOW() - INTERVAL 90 DAY)');
        flash_set('success', "Se eliminaron $n registros de más de 90 días.");
    } elseif ($scope === 'all') {
        $n = Database::exec('DELETE FROM activity_log');
        flash_set('success', "Se eliminaron $n registros (todos).");
    }
    redirect('logs.php');
}

// =====================================================
// EXPORT CSV
// =====================================================
if (($_GET['export'] ?? '') === 'csv') {
    $rows = Database::all(
        'SELECT al.*, au.name AS user_name, au.email AS user_email
         FROM activity_log al
         LEFT JOIN admin_users au ON au.id = al.user_id
         ORDER BY al.created_at DESC LIMIT 5000'
    );
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="actividad-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputs($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID','Fecha','Usuario','Email','Acción','Tipo','Target ID','Detalles','IP']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['id'], $r['created_at'],
            $r['user_name'] ?? '—', $r['user_email'] ?? '—',
            $r['action'], $r['target_type'] ?? '—', $r['target_id'] ?? '—',
            $r['details'] ?? '', $r['ip_address'] ?? ''
        ]);
    }
    fclose($out);
    exit;
}

// =====================================================
// FILTROS
// =====================================================
$action  = trim((string) input('action_f', ''));   // 'action' chocaría con el POST action
$userId  = (int) input('user_id', 0);
$dateFrom= trim((string) input('from', ''));
$dateTo  = trim((string) input('to', ''));

$where = ['1=1'];
$params = [];
if ($action !== '') { $where[] = 'al.action LIKE :act'; $params[':act'] = '%' . $action . '%'; }
if ($userId > 0)    { $where[] = 'al.user_id = :uid';   $params[':uid'] = $userId; }
if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
    $where[] = 'al.created_at >= :df'; $params[':df'] = $dateFrom . ' 00:00:00';
}
if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
    $where[] = 'al.created_at <= :dt'; $params[':dt'] = $dateTo . ' 23:59:59';
}
$wsql = implode(' AND ', $where);

$page    = max(1, (int) input('page', 1));
$perPage = 30;
$offset  = ($page - 1) * $perPage;

$total = (int) Database::value("SELECT COUNT(*) FROM activity_log al WHERE $wsql", $params);
$pages = max(1, (int) ceil($total / $perPage));

$logs = Database::all(
    "SELECT al.*, au.name AS user_name, au.email AS user_email
     FROM activity_log al
     LEFT JOIN admin_users au ON au.id = al.user_id
     WHERE $wsql
     ORDER BY al.created_at DESC
     LIMIT $perPage OFFSET $offset",
    $params
);

// Para el filtro de usuario
$users = Database::all('SELECT id, name, email FROM admin_users ORDER BY name ASC');

// Acciones top (para sugerencias en el filtro)
$topActions = Database::all('SELECT action, COUNT(*) AS c FROM activity_log GROUP BY action ORDER BY c DESC LIMIT 12');

// Mapa de acciones → color/icono
function action_meta(string $action): array {
    if (preg_match('/login/i', $action))  return ['color' => '#16A34A', 'bg' => '#DCFCE7', 'icon' => 'log-in'];
    if (preg_match('/logout/i', $action)) return ['color' => '#6B7280', 'bg' => '#F5F5F5', 'icon' => 'log-out'];
    if (preg_match('/delete/i', $action)) return ['color' => '#DC2626', 'bg' => '#FEE2E2', 'icon' => 'trash-2'];
    if (preg_match('/create/i', $action)) return ['color' => '#7C3AED', 'bg' => '#EDE9FE', 'icon' => 'plus-circle'];
    if (preg_match('/update|save|toggle|reset|reorder/i', $action)) return ['color' => '#0EA5E9', 'bg' => '#E0F2FE', 'icon' => 'edit-3'];
    return ['color' => '#B0905E', 'bg' => '#FAF6EE', 'icon' => 'activity'];
}

$pageTitle = 'Registro de actividad';
$activeNav = 'logs';
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1>Registro de actividad</h1>
    <p style="margin-top:4px;font-size:.9375rem;"><?= number_format($total) ?> eventos registrados.</p>
  </div>
  <div style="display:flex;gap:8px;">
    <a href="?export=csv<?= $action || $userId || $dateFrom || $dateTo ? '&' . http_build_query(array_filter(['action_f'=>$action,'user_id'=>$userId,'from'=>$dateFrom,'to'=>$dateTo])) : '' ?>" class="btn btn-ghost"><i data-lucide="download"></i> CSV</a>
    <details style="position:relative;">
      <summary style="list-style:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:8px;background:var(--white);color:var(--gray-700);font-weight:600;font-size:.875rem;border:1.5px solid var(--gray-100);">
        <i data-lucide="trash-2" style="width:14px;height:14px;"></i> Limpiar
      </summary>
      <div style="position:absolute;right:0;top:calc(100% + 6px);z-index:10;background:var(--white);border:1px solid var(--gray-100);border-radius:8px;box-shadow:var(--shadow-md);padding:8px;min-width:220px;display:flex;flex-direction:column;gap:4px;">
        <form method="post" onsubmit="return confirm('¿Borrar registros de más de 30 días?');">
          <?= Auth::csrfField() ?>
          <input type="hidden" name="action" value="clear">
          <input type="hidden" name="scope" value="30">
          <button type="submit" style="display:flex;width:100%;align-items:center;gap:8px;padding:8px 12px;font-size:.8125rem;border-radius:6px;color:var(--gray-700);text-align:left;">
            <i data-lucide="calendar-minus" style="width:14px;height:14px;"></i> Más de 30 días
          </button>
        </form>
        <form method="post" onsubmit="return confirm('¿Borrar registros de más de 90 días?');">
          <?= Auth::csrfField() ?>
          <input type="hidden" name="action" value="clear">
          <input type="hidden" name="scope" value="90">
          <button type="submit" style="display:flex;width:100%;align-items:center;gap:8px;padding:8px 12px;font-size:.8125rem;border-radius:6px;color:var(--gray-700);text-align:left;">
            <i data-lucide="calendar-minus" style="width:14px;height:14px;"></i> Más de 90 días
          </button>
        </form>
        <form method="post" onsubmit="return confirm('¿BORRAR TODOS los registros? Esta acción no se puede deshacer.');">
          <?= Auth::csrfField() ?>
          <input type="hidden" name="action" value="clear">
          <input type="hidden" name="scope" value="all">
          <button type="submit" style="display:flex;width:100%;align-items:center;gap:8px;padding:8px 12px;font-size:.8125rem;border-radius:6px;color:var(--red);text-align:left;">
            <i data-lucide="trash-2" style="width:14px;height:14px;"></i> Borrar todo
          </button>
        </form>
      </div>
    </details>
  </div>
</div>

<form method="get" class="filterbar">
  <div class="search">
    <i data-lucide="search"></i>
    <input type="text" name="action_f" value="<?= e($action) ?>" placeholder="Filtrar por acción (ej. product, login)..." list="actions-list" />
    <datalist id="actions-list">
      <?php foreach ($topActions as $a): ?>
        <option value="<?= e($a['action']) ?>"><?= e($a['action']) ?> (<?= (int)$a['c'] ?>)</option>
      <?php endforeach; ?>
    </datalist>
  </div>
  <select name="user_id">
    <option value="0">Todos los usuarios</option>
    <?php foreach ($users as $u): ?>
      <option value="<?= (int)$u['id'] ?>" <?= $userId === (int)$u['id'] ? 'selected' : '' ?>><?= e($u['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <input type="date" name="from" value="<?= e($dateFrom) ?>" style="max-width:160px;">
  <input type="date" name="to"   value="<?= e($dateTo) ?>"   style="max-width:160px;">
  <button type="submit" class="btn btn-primary"><i data-lucide="filter"></i> Filtrar</button>
  <?php if ($action || $userId || $dateFrom || $dateTo): ?>
    <a href="logs.php" class="btn btn-ghost"><i data-lucide="x"></i> Limpiar</a>
  <?php endif; ?>
</form>

<div class="card no-pad">
  <?php if (!$logs): ?>
    <div class="empty-state">
      <div class="ic"><i data-lucide="activity"></i></div>
      <h3>Sin actividad</h3>
      <p><?= ($action || $userId || $dateFrom || $dateTo) ? 'No hay eventos que coincidan con tu filtro.' : 'El registro está vacío.' ?></p>
    </div>
  <?php else: ?>
    <table class="tbl">
      <thead>
        <tr>
          <th style="width:160px;">Fecha</th>
          <th style="width:200px;">Usuario</th>
          <th style="width:160px;">Acción</th>
          <th>Detalles</th>
          <th style="width:130px;">IP</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($logs as $l):
          $am = action_meta($l['action']);
        ?>
          <tr>
            <td>
              <div style="font-size:.8125rem;color:var(--gray-700);"><?= e(format_date($l['created_at'])) ?></div>
              <div style="font-size:.6875rem;color:var(--gray-400);"><?= e(time_ago($l['created_at'])) ?></div>
            </td>
            <td>
              <?php if ($l['user_name']): ?>
                <strong style="color:var(--gray-900);font-size:.875rem;font-weight:600;"><?= e($l['user_name']) ?></strong>
                <div style="font-size:.6875rem;color:var(--gray-400);"><?= e($l['user_email']) ?></div>
              <?php else: ?>
                <span style="color:var(--gray-400);font-size:.8125rem;">— sin usuario —</span>
              <?php endif; ?>
            </td>
            <td>
              <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:.6875rem;font-weight:600;background:<?= e($am['bg']) ?>;color:<?= e($am['color']) ?>;font-family:monospace;">
                <i data-lucide="<?= e($am['icon']) ?>" style="width:11px;height:11px;"></i>
                <?= e($l['action']) ?>
              </span>
            </td>
            <td style="font-size:.8125rem;color:var(--gray-700);">
              <?php if ($l['target_type']): ?>
                <code style="font-family:monospace;font-size:.6875rem;color:var(--gray-500);"><?= e($l['target_type']) ?>#<?= (int)$l['target_id'] ?></code>
                <?php if ($l['details']): ?> · <?php endif; ?>
              <?php endif; ?>
              <?= e($l['details'] ?: '') ?>
            </td>
            <td style="font-family:monospace;font-size:.75rem;color:var(--gray-500);"><?= e($l['ip_address'] ?: '—') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php if ($pages > 1): ?>
<div style="display:flex;justify-content:center;gap:6px;margin-top:24px;flex-wrap:wrap;">
  <?php
    $base = '?' . http_build_query(array_filter(['action_f'=>$action,'user_id'=>$userId,'from'=>$dateFrom,'to'=>$dateTo]));
    // Mostrar máximo 10 páginas con elipsis
    $start = max(1, $page - 4);
    $end   = min($pages, $start + 9);
    if ($start > 1) {
        echo '<a href="' . e($base . ($base === '?' ? '' : '&') . 'page=1') . '" class="btn btn-ghost btn-sm">1</a>';
        if ($start > 2) echo '<span style="padding:8px;color:var(--gray-400);">…</span>';
    }
    for ($p = $start; $p <= $end; $p++):
        $u = $base . ($base === '?' ? '' : '&') . 'page=' . $p;
  ?>
    <a href="<?= e($u) ?>" class="btn btn-<?= $p === $page ? 'primary' : 'ghost' ?> btn-sm"><?= $p ?></a>
  <?php endfor;
    if ($end < $pages) {
        if ($end < $pages - 1) echo '<span style="padding:8px;color:var(--gray-400);">…</span>';
        echo '<a href="' . e($base . ($base === '?' ? '' : '&') . 'page=' . $pages) . '" class="btn btn-ghost btn-sm">' . $pages . '</a>';
    }
  ?>
</div>
<?php endif; ?>

<?php require __DIR__ . '/_layout/footer.php'; ?>
