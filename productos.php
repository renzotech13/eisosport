<?php
require __DIR__ . '/includes/bootstrap.php';

$siteName = setting('site_name', 'Eiso Sport');
$wspLink  = whatsapp_link((string) setting('whatsapp_message_default'));
$customCss = trim((string) setting('custom_css'));
$customHead= trim((string) setting('custom_head_html'));
$customBody= trim((string) setting('custom_body_html'));

$LABELS = quiz_labels();

// Filtros
$q         = trim((string) input('q', ''));
$category  = trim((string) input('cat', ''));
$audience  = trim((string) input('aud', ''));
$priceMin  = (float) input('pmin', 0);
$priceMax  = (float) input('pmax', 0);
$sort      = trim((string) input('sort', 'featured'));

$where = ['p.active = 1'];
$params = [];
if ($q !== '') {
    $where[] = '(p.name LIKE :q OR p.sku LIKE :q OR p.description_short LIKE :q)';
    $params[':q'] = '%' . $q . '%';
}
if (in_array($category, array_keys($LABELS['category']), true)) {
    $where[] = 'p.category = :cat';
    $params[':cat'] = $category;
}
if (in_array($audience, ['B2C','B2B'], true)) {
    if ($audience === 'B2C') $where[] = "p.audience IN ('B2C','Both')";
    if ($audience === 'B2B') $where[] = "p.audience IN ('B2B','Both')";
}
if ($priceMin > 0) { $where[] = 'p.precio_actual >= :pmin'; $params[':pmin'] = $priceMin; }
if ($priceMax > 0) { $where[] = 'p.precio_actual <= :pmax'; $params[':pmax'] = $priceMax; }

$wsql = implode(' AND ', $where);
$orderBy = match($sort) {
    'price_asc'  => 'p.precio_actual ASC',
    'price_desc' => 'p.precio_actual DESC',
    'name'       => 'p.name ASC',
    'newest'     => 'p.id DESC',
    default      => 'p.featured DESC, p.position ASC',
};

$products = Database::all("SELECT p.* FROM products p WHERE $wsql ORDER BY $orderBy LIMIT 200", $params);
$total = (int) Database::value("SELECT COUNT(*) FROM products p WHERE $wsql", $params);

// Categorías con conteo (para sidebar)
$categoriesWithCount = Database::all(
    "SELECT category, COUNT(*) AS n FROM products WHERE active = 1 GROUP BY category ORDER BY n DESC"
);
$catCounts = [];
foreach ($categoriesWithCount as $row) $catCounts[$row['category']] = (int)$row['n'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Catálogo · <?= e($siteName) ?></title>
  <meta name="description" content="Catálogo completo de equipamiento de gimnasio. Más de 230 productos para casa y negocio." />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
  <?= $customHead ?>
  <?php if ($customCss): ?><style><?= $customCss ?></style><?php endif; ?>
  <style>
    *,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
    :root {
      --lime-500:#FFE600; --lime-600:#E5CF00; --lime-700:#B89D00; --lime-50:#FFFDE6; --lime-100:#FFF6B3;
      --black:#0A0A0A; --gray-900:#1A1A1A; --gray-700:#404040; --gray-500:#737373; --gray-300:#B5B5B5;
      --gray-200:#E5E5E5; --gray-100:#F5F5F5; --gray-50:#FAFAFA; --white:#FFF;
      --green:#16A34A; --red:#DC2626; --orange:#F97316;
      --r-sm:6px; --r-md:10px; --r-lg:14px;
      --shadow-sm:0 1px 3px rgba(0,0,0,.06); --shadow-md:0 8px 24px rgba(0,0,0,.08); --shadow-lg:0 24px 48px -12px rgba(0,0,0,.12);
    }
    html,body { background:var(--gray-50); font-family:'Inter',sans-serif; color:var(--gray-900); -webkit-font-smoothing:antialiased; }
    a { color:inherit; text-decoration:none; }
    img { display:block; max-width:100%; }

    /* TOP STRIP — scarcity */
    .top-strip { background:var(--black); color:var(--lime-500); text-align:center; padding:8px 16px; font-size:.8125rem; font-weight:600; letter-spacing:.02em; }

    /* HEADER */
    .header { background:var(--white); border-bottom:1px solid var(--gray-200); position:sticky; top:0; z-index:50; }
    .header-inner { max-width:1280px; margin:0 auto; padding:14px 24px; display:flex; align-items:center; gap:24px; }
    .logo { display:flex; align-items:center; gap:10px; font-family:'Anton',sans-serif; font-size:1.4rem; letter-spacing:.04em; }
    .logo .bar { width:4px; height:24px; background:var(--lime-500); border-radius:2px; }
    .logo .thin { font-weight:400; opacity:.7; }
    .nav-links { display:flex; gap:24px; list-style:none; margin-left:auto; }
    .nav-links a { font-size:.875rem; font-weight:500; color:var(--gray-700); transition:color .15s; }
    .nav-links a:hover { color:var(--black); }
    .btn-wsp { background:var(--black); color:var(--white); padding:10px 20px; border-radius:999px; font-weight:600; font-size:.875rem; display:inline-flex; align-items:center; gap:8px; transition:transform .15s; }
    .btn-wsp:hover { transform:translateY(-1px); }
    .btn-wsp .lucide { width:16px; height:16px; }

    /* CONTAINER */
    .container { max-width:1280px; margin:0 auto; padding:32px 24px 80px; }

    /* HEAD */
    .head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; margin-bottom:24px; flex-wrap:wrap; }
    .head h1 { font-family:'Anton',sans-serif; font-size:2.5rem; font-weight:400; letter-spacing:.02em; line-height:1; margin-bottom:8px; }
    .head p { color:var(--gray-500); font-size:.9375rem; }
    .crumb { font-size:.8125rem; color:var(--gray-500); margin-bottom:12px; }
    .crumb a { color:var(--gray-700); }

    /* GRID PRINCIPAL */
    .grid { display:grid; grid-template-columns:260px 1fr; gap:32px; align-items:start; }
    @media(max-width:880px){ .grid { grid-template-columns:1fr; } .sidebar { position:static !important; } }

    /* SIDEBAR FILTROS */
    .sidebar { position:sticky; top:88px; background:var(--white); border:1px solid var(--gray-200); border-radius:var(--r-lg); padding:18px 16px; }
    .sidebar h3 { font-size:.875rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:var(--gray-700); margin-bottom:10px; }
    .filter-block { padding-bottom:16px; margin-bottom:16px; border-bottom:1px solid var(--gray-100); }
    .filter-block:last-child { border:0; margin:0; padding:0; }
    .cat-list { list-style:none; max-height:320px; overflow:auto; }
    .cat-list li a { display:flex; justify-content:space-between; align-items:center; padding:7px 8px; font-size:.875rem; border-radius:var(--r-sm); transition:background .12s; color:var(--gray-700); }
    .cat-list li a:hover { background:var(--gray-50); }
    .cat-list li a.active { background:var(--lime-100); color:var(--black); font-weight:600; }
    .cat-list li a .count { font-size:.6875rem; color:var(--gray-500); background:var(--gray-100); padding:2px 7px; border-radius:999px; }
    .cat-list li a.active .count { background:var(--lime-500); color:var(--black); }
    .filter-block input[type="text"], .filter-block select, .filter-block input[type="number"] {
      width:100%; padding:9px 12px; border:1.5px solid var(--gray-200); border-radius:var(--r-sm); font-size:.875rem; font-family:inherit;
    }
    .filter-block input:focus, .filter-block select:focus { outline:none; border-color:var(--black); }
    .price-row { display:flex; gap:8px; }
    .aud-toggle { display:flex; gap:6px; }
    .aud-toggle a { flex:1; text-align:center; padding:8px 0; font-size:.75rem; font-weight:600; border:1.5px solid var(--gray-200); border-radius:var(--r-sm); }
    .aud-toggle a.active { border-color:var(--black); background:var(--black); color:var(--lime-500); }
    .clear-btn { display:block; width:100%; text-align:center; padding:8px; background:var(--gray-100); border-radius:var(--r-sm); font-size:.8125rem; font-weight:600; margin-top:8px; }

    /* TOOLBAR */
    .toolbar { display:flex; align-items:center; justify-content:space-between; margin-bottom:18px; flex-wrap:wrap; gap:12px; }
    .toolbar .count { font-size:.875rem; color:var(--gray-700); }
    .toolbar .count strong { color:var(--black); font-weight:700; }
    .toolbar select { padding:8px 12px; border:1.5px solid var(--gray-200); border-radius:var(--r-sm); font-size:.875rem; background:var(--white); }

    /* CARDS GRID */
    .products-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:18px; }
    .card-product {
      background:var(--white); border:1px solid var(--gray-200); border-radius:var(--r-md); overflow:hidden;
      display:flex; flex-direction:column; transition:transform .2s, box-shadow .2s;
      position:relative;
    }
    .card-product:hover { transform:translateY(-4px); box-shadow:var(--shadow-lg); border-color:var(--lime-500); }
    .card-img { aspect-ratio:1; background:var(--gray-50); display:flex; align-items:center; justify-content:center; overflow:hidden; position:relative; }
    .card-img img { width:100%; height:100%; object-fit:cover; }
    .card-img .icon-fb { color:var(--gray-300); }
    .card-img .icon-fb .lucide { width:48px; height:48px; }
    .card-info { padding:14px; flex:1; display:flex; flex-direction:column; }
    .card-cat { font-size:.6875rem; color:var(--gray-500); text-transform:uppercase; letter-spacing:.08em; margin-bottom:6px; }
    .card-name { font-size:.9375rem; font-weight:600; line-height:1.3; color:var(--gray-900); margin-bottom:8px; min-height:38px; }
    .card-rating { display:flex; align-items:center; gap:5px; font-size:.75rem; color:var(--gray-500); margin-bottom:10px; }
    .card-rating .stars { color:#FBBF24; letter-spacing:1px; }
    .card-price-row { display:flex; align-items:center; gap:8px; margin-top:auto; }
    .card-price { font-size:1.125rem; font-weight:800; color:var(--black); }
    .card-price-was { font-size:.8125rem; color:var(--gray-400); text-decoration:line-through; font-weight:500; }
    .card-tag { position:absolute; top:10px; left:10px; background:var(--lime-500); color:var(--black); padding:3px 10px; border-radius:999px; font-size:.6875rem; font-weight:700; text-transform:uppercase; letter-spacing:.04em; }
    .card-discount { position:absolute; top:10px; right:10px; background:var(--red); color:var(--white); padding:3px 10px; border-radius:999px; font-size:.6875rem; font-weight:700; }
    .card-stock-low { position:absolute; bottom:10px; left:10px; background:rgba(220,38,38,.95); color:var(--white); padding:3px 10px; border-radius:999px; font-size:.625rem; font-weight:700; text-transform:uppercase; }

    .empty { text-align:center; padding:80px 24px; color:var(--gray-500); }
    .empty .lucide { width:48px; height:48px; margin-bottom:12px; color:var(--gray-300); }
  </style>
</head>
<body>

<div class="top-strip">🔥 ENVÍO GRATIS por compras desde S/ 500 · Stock limitado</div>

<header class="header">
  <div class="header-inner">
    <a href="index.php" class="logo">
      <span class="bar"></span>
      <span>EISO<span class="thin">SPORT</span></span>
    </a>
    <ul class="nav-links">
      <li><a href="index.php">Inicio</a></li>
      <li><a href="productos.php" style="color:var(--black);font-weight:600;">Catálogo</a></li>
      <li><a href="quiz.php">Diagnóstico</a></li>
      <li><a href="index.php#contacto">Contacto</a></li>
    </ul>
    <a href="<?= e($wspLink) ?>" target="_blank" rel="noopener" class="btn-wsp">
      <i data-lucide="message-circle"></i> WhatsApp
    </a>
  </div>
</header>

<div class="container">
  <div class="crumb"><a href="index.php">Inicio</a> › Catálogo</div>
  <div class="head">
    <div>
      <h1>Catálogo</h1>
      <p><?= number_format($total) ?> productos disponibles</p>
    </div>
  </div>

  <div class="grid">

    <!-- SIDEBAR FILTROS -->
    <aside class="sidebar">
      <form method="get" id="filterForm">

        <div class="filter-block">
          <h3>Buscar</h3>
          <input type="text" name="q" value="<?= e($q) ?>" placeholder="Banca, rack, polea...">
        </div>

        <div class="filter-block">
          <h3>Audiencia</h3>
          <div class="aud-toggle">
            <a href="?<?= e(http_build_query(array_merge($_GET, ['aud'=>''])))?>" class="<?= $audience === '' ? 'active' : '' ?>">Todos</a>
            <a href="?<?= e(http_build_query(array_merge($_GET, ['aud'=>'B2C'])))?>" class="<?= $audience === 'B2C' ? 'active' : '' ?>">Casa</a>
            <a href="?<?= e(http_build_query(array_merge($_GET, ['aud'=>'B2B'])))?>" class="<?= $audience === 'B2B' ? 'active' : '' ?>">Negocio</a>
          </div>
        </div>

        <div class="filter-block">
          <h3>Categoría</h3>
          <ul class="cat-list">
            <li><a href="?<?= e(http_build_query(array_merge($_GET, ['cat'=>''])))?>" class="<?= $category === '' ? 'active' : '' ?>">
              Todas <span class="count"><?= number_format(array_sum($catCounts)) ?></span>
            </a></li>
            <?php foreach ($LABELS['category'] as $catKey => $catLabel): if (!isset($catCounts[$catKey])) continue; ?>
              <li><a href="?<?= e(http_build_query(array_merge($_GET, ['cat'=>$catKey])))?>" class="<?= $category === $catKey ? 'active' : '' ?>">
                <?= e($catLabel) ?> <span class="count"><?= $catCounts[$catKey] ?></span>
              </a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="filter-block">
          <h3>Precio (S/)</h3>
          <div class="price-row">
            <input type="number" name="pmin" value="<?= $priceMin > 0 ? (int)$priceMin : '' ?>" placeholder="Min" min="0">
            <input type="number" name="pmax" value="<?= $priceMax > 0 ? (int)$priceMax : '' ?>" placeholder="Max" min="0">
          </div>
          <button type="submit" style="margin-top:8px;width:100%;padding:8px;background:var(--black);color:var(--lime-500);border:0;border-radius:var(--r-sm);font-weight:600;cursor:pointer;">Aplicar</button>
        </div>

        <?php if ($q || $category || $audience || $priceMin || $priceMax || $sort !== 'featured'): ?>
          <a href="productos.php" class="clear-btn">↻ Limpiar filtros</a>
        <?php endif; ?>

        <input type="hidden" name="sort" value="<?= e($sort) ?>">
      </form>
    </aside>

    <!-- LISTADO -->
    <main>
      <div class="toolbar">
        <span class="count"><strong><?= number_format($total) ?></strong> productos</span>
        <select onchange="window.location.href='?<?= e(http_build_query(array_diff_key($_GET, ['sort'=>1])))?>&sort='+this.value">
          <option value="featured"  <?= $sort==='featured'  ? 'selected' : '' ?>>Destacados</option>
          <option value="newest"    <?= $sort==='newest'    ? 'selected' : '' ?>>Nuevos primero</option>
          <option value="price_asc" <?= $sort==='price_asc' ? 'selected' : '' ?>>Precio: menor a mayor</option>
          <option value="price_desc"<?= $sort==='price_desc'? 'selected' : '' ?>>Precio: mayor a menor</option>
          <option value="name"      <?= $sort==='name'      ? 'selected' : '' ?>>Nombre A-Z</option>
        </select>
      </div>

      <?php if (!$products): ?>
        <div class="empty">
          <i data-lucide="search-x"></i>
          <h3 style="margin-top:8px;">Sin resultados</h3>
          <p>Prueba con otros filtros o limpia la búsqueda.</p>
        </div>
      <?php else: ?>
        <div class="products-grid">
          <?php foreach ($products as $p):
            $catLabel = $LABELS['category'][$p['category']] ?? $p['category'];
            $rating = (float)($p['avg_rating'] ?? 4.7);
            $stockLow = $p['stock'] > 0 && $p['stock'] <= 5;
            $hasDiscount = $p['precio_antes'] && $p['precio_antes'] > $p['precio_actual'];
            $discount = $hasDiscount ? round((1 - ($p['precio_actual']/$p['precio_antes'])) * 100) : 0;
          ?>
            <a href="producto.php?slug=<?= e($p['slug']) ?>" class="card-product">
              <div class="card-img">
                <?php if ($p['imagen_principal']): ?>
                  <img src="<?= e(asset_url($p['imagen_principal'])) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
                <?php else: ?>
                  <div class="icon-fb"><i data-lucide="<?= e($p['icon']) ?>"></i></div>
                <?php endif; ?>
                <?php if ($p['tag']): ?><span class="card-tag"><?= e($p['tag']) ?></span><?php endif; ?>
                <?php if ($hasDiscount): ?><span class="card-discount">-<?= $discount ?>%</span><?php endif; ?>
                <?php if ($stockLow): ?><span class="card-stock-low">Quedan <?= (int)$p['stock'] ?></span><?php endif; ?>
              </div>
              <div class="card-info">
                <div class="card-cat"><?= e($catLabel) ?></div>
                <div class="card-name"><?= e($p['name']) ?><?= $p['variant'] ? ' <small style="color:var(--gray-500);font-weight:400;">'.e($p['variant']).'</small>' : '' ?></div>
                <div class="card-rating">
                  <span class="stars"><?= str_repeat('★', round($rating)) . str_repeat('☆', 5 - round($rating)) ?></span>
                  <span><?= number_format($rating, 1) ?></span>
                </div>
                <div class="card-price-row">
                  <?php if ($p['precio_actual']): ?>
                    <span class="card-price">S/ <?= number_format($p['precio_actual'], 2) ?></span>
                    <?php if ($hasDiscount): ?>
                      <span class="card-price-was">S/ <?= number_format($p['precio_antes'], 2) ?></span>
                    <?php endif; ?>
                    <?php if ($p['precio_unitario']): ?><span style="font-size:.75rem;color:var(--gray-500);"><?= e(strtolower($p['precio_unitario'])) ?></span><?php endif; ?>
                  <?php else: ?>
                    <span class="card-price" style="font-size:.875rem;color:var(--gray-700);font-weight:600;">Solicitar precio</span>
                  <?php endif; ?>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </main>

  </div>
</div>

<?= $customBody ?>
<script>lucide.createIcons();</script>
</body>
</html>
