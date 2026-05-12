<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

// =====================================================
// EXPORT CSV
// =====================================================
if (($_GET['export'] ?? '') === 'csv') {
    $rows = Database::all('SELECT * FROM products ORDER BY category, position ASC');
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="productos-acabado-fino-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputs($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID','SKU','Nombre','Categoría','Audiencia','Largo','Ancho','Alto','M²','Cap. personas','Espacio cat.','Precio cat.','Materiales','Activo']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['id'], $r['sku'], $r['name'], $r['category'], $r['audience'],
            $r['largo_cm'], $r['ancho_cm'], $r['alto_cm'], $r['m2_ocupados'],
            $r['capacidad_personas'], $r['espacio_categoria'], $r['precio_categoria'],
            $r['materiales'], $r['active'] ? 'Sí' : 'No'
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
        $p = Database::one('SELECT imagen_principal FROM products WHERE id = :id', [':id' => $id]);
        if ($p && $p['imagen_principal'] && strpos($p['imagen_principal'], 'assets/uploads/') === 0) {
            Upload::deleteByUrl($p['imagen_principal']);
        }
        Database::exec('DELETE FROM products WHERE id = :id', [':id' => $id]);
        Auth::log('product.delete', 'products', $id);
        flash_set('success', 'Producto eliminado.');
    }
    redirect('products.php');
}

// =====================================================
// TOGGLE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
    Auth::csrfRequire();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        Database::exec('UPDATE products SET active = 1 - active WHERE id = :id', [':id' => $id]);
        Auth::log('product.toggle', 'products', $id);
    }
    redirect('products.php');
}

// =====================================================
// FILTROS
// =====================================================
$q        = trim((string) input('q', ''));
$category = trim((string) input('category', ''));
$audience = trim((string) input('audience', ''));
$goal    = trim((string) input('goal', ''));

$LABELS = quiz_labels();
$validCategories = array_keys($LABELS['category']);
$validStyles     = array_keys($LABELS['objetivo']);
unset($validStyles[array_search('', $validStyles)]);
$validStyles = array_values($validStyles);

$where = ['1=1'];
$params = [];
$joinSql = '';
if ($q !== '') {
    $where[] = '(p.name LIKE :q OR p.sku LIKE :q OR p.description_short LIKE :q)';
    $params[':q'] = '%' . $q . '%';
}
if (in_array($category, $validCategories, true)) {
    $where[] = 'p.category = :cat';
    $params[':cat'] = $category;
}
if (in_array($audience, ['B2C','B2B','Both'], true)) {
    $where[] = 'p.audience = :aud';
    $params[':aud'] = $audience;
}
if (in_array($style, $validStyles, true)) {
    $joinSql = 'INNER JOIN product_goals pg ON pg.product_id = p.id AND pg.goal = :goal';
    $params[':goal'] = $style;
}
$wsql = implode(' AND ', $where);

// Pagination
$page    = max(1, (int) input('page', 1));
$perPage = 25;
$offset  = ($page - 1) * $perPage;

$total = (int) Database::value("SELECT COUNT(DISTINCT p.id) FROM products p $joinSql WHERE $wsql", $params);
$pages = max(1, (int) ceil($total / $perPage));

$products = Database::all(
    "SELECT DISTINCT p.* FROM products p $joinSql WHERE $wsql ORDER BY p.category ASC, p.position ASC LIMIT $perPage OFFSET $offset",
    $params
);

$pageTitle = 'Productos';
$activeNav = 'products';
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1>Catálogo de productos</h1>
    <p style="margin-top:4px;font-size:.9375rem;"><?= number_format($total) ?> productos en el catálogo.</p>
  </div>
  <div style="display:flex;gap:10px;">
    <a href="?export=csv" class="btn btn-ghost"><i data-lucide="download"></i> CSV</a>
    <a href="product.php" class="btn btn-primary"><i data-lucide="plus"></i> Nuevo producto</a>
  </div>
</div>

<form method="get" class="filterbar">
  <div class="search">
    <i data-lucide="search"></i>
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Buscar por nombre, SKU o descripción..." />
  </div>
  <select name="category">
    <option value="">Todas las categorías</option>
    <?php foreach ($LABELS['category'] as $k => $v): ?>
      <option value="<?= e($k) ?>" <?= $category === $k ? 'selected' : '' ?>><?= e($v) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="audience">
    <option value="">Todas las audiencias</option>
    <option value="B2C"  <?= $audience === 'B2C'  ? 'selected' : '' ?>>B2C - Cliente final</option>
    <option value="B2B"  <?= $audience === 'B2B'  ? 'selected' : '' ?>>B2B - Negocio</option>
    <option value="Both" <?= $audience === 'Both' ? 'selected' : '' ?>>Ambos</option>
  </select>
  <select name="style">
    <option value="">Todos los objetivos</option>
    <?php foreach ($validStyles as $s): ?>
      <option value="<?= e($s) ?>" <?= $goal === $s ? 'selected' : '' ?>><?= e($LABELS['objetivo'][$s] ?? $s) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit" class="btn btn-primary"><i data-lucide="filter"></i> Filtrar</button>
  <?php if ($q !== '' || $category !== '' || $audience !== '' || $goal !== ''): ?>
    <a href="products.php" class="btn btn-ghost"><i data-lucide="x"></i> Limpiar</a>
  <?php endif; ?>
</form>

<div class="card no-pad">
  <?php if (!$products): ?>
    <div class="empty-state">
      <div class="ic"><i data-lucide="package"></i></div>
      <h3>Sin productos</h3>
      <p><?= ($q !== '' || $category !== '' || $audience !== '') ? 'No hay productos que coincidan con tu filtro.' : 'Crea el primero con el botón "Nuevo producto".' ?></p>
    </div>
  <?php else: ?>
    <table class="tbl">
      <thead>
        <tr>
          <th style="width:60px;">Img</th>
          <th>Producto</th>
          <th style="width:100px;">Categoría</th>
          <th style="width:80px;">Audiencia</th>
          <th style="width:120px;">Dimensiones</th>
          <th style="width:90px;">Espacio</th>
          <th style="width:90px;">Activo</th>
          <th style="width:120px;text-align:right;"></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td>
              <div style="width:42px;height:42px;border-radius:6px;background:linear-gradient(135deg,var(--gold-100),var(--gold-300));display:flex;align-items:center;justify-content:center;color:rgba(74,58,34,.5);overflow:hidden;">
                <?php if ($p['imagen_principal']): ?>
                  <img src="<?= e(asset_url($p['imagen_principal'])) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
                <?php else: ?>
                  <i data-lucide="<?= e($p['icon']) ?>" style="width:18px;height:18px;"></i>
                <?php endif; ?>
              </div>
            </td>
            <td>
              <strong style="color:var(--gray-900);font-weight:600;font-size:.875rem;"><?= e($p['name']) ?></strong>
              <div style="color:var(--gray-500);font-size:.75rem;font-family:monospace;"><?= e($p['sku'] ?: '—') ?></div>
            </td>
            <td>
              <span class="status" style="background:var(--gold-50);color:var(--gold-700);">
                <?= e($LABELS['category'][$p['category']] ?? $p['category']) ?>
              </span>
            </td>
            <td>
              <span style="font-size:.75rem;font-weight:600;color:<?= $p['audience'] === 'B2B' ? 'var(--purple,#7C3AED)' : 'var(--gray-700)' ?>;">
                <?= e($p['audience']) ?>
              </span>
            </td>
            <td style="font-family:monospace;font-size:.75rem;color:var(--gray-700);">
              <?php if ($p['largo_cm'] && $p['ancho_cm']): ?>
                <?= rtrim(rtrim($p['largo_cm'], '0'), '.') ?>×<?= rtrim(rtrim($p['ancho_cm'], '0'), '.') ?><?php if ($p['alto_cm']): ?>×<?= rtrim(rtrim($p['alto_cm'], '0'), '.') ?><?php endif; ?> cm
                <?php if ($p['m2_ocupados']): ?><br><span style="color:var(--gray-500);">↳ <?= $p['m2_ocupados'] ?> m²</span><?php endif; ?>
              <?php else: ?>
                <span style="color:var(--gray-400);">—</span>
              <?php endif; ?>
            </td>
            <td>
              <span style="font-size:.6875rem;font-weight:600;text-transform:uppercase;color:var(--gray-700);">
                <?= e($p['espacio_categoria']) ?>
              </span>
            </td>
            <td>
              <form method="post" style="display:inline;">
                <?= Auth::csrfField() ?>
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button type="submit" style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:.75rem;font-weight:600;background:<?= $p['active'] ? 'var(--gold-50)' : 'var(--gray-50)' ?>;color:<?= $p['active'] ? 'var(--gold-700)' : 'var(--gray-500)' ?>;">
                  <span style="width:6px;height:6px;border-radius:50%;background:currentColor;"></span>
                  <?= $p['active'] ? 'Activo' : 'Inactivo' ?>
                </button>
              </form>
            </td>
            <td class="actions">
              <a href="product.php?id=<?= (int)$p['id'] ?>" title="Editar"><i data-lucide="edit-3"></i></a>
              <form method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar este producto?');">
                <?= Auth::csrfField() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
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
    $base = '?' . http_build_query(array_filter(['q' => $q, 'category' => $category, 'audience' => $audience]));
    for ($p = 1; $p <= $pages; $p++):
        $u = $base . ($base === '?' ? '' : '&') . 'page=' . $p;
  ?>
    <a href="<?= e($u) ?>" class="btn btn-<?= $p === $page ? 'primary' : 'ghost' ?> btn-sm"><?= $p ?></a>
  <?php endfor; ?>
</div>
<?php endif; ?>

<?php require __DIR__ . '/_layout/footer.php'; ?>
