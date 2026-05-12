<?php
/**
 * Layout admin: header (HTML head + sidebar + topbar)
 * Variables esperadas:
 *   $pageTitle  (string)
 *   $activeNav  (string)  — clave de la sección activa
 *   $breadcrumb (array)   — opcional: [['label'=>..., 'url'=>...], ...]
 */
$pageTitle  = $pageTitle  ?? 'Admin';
$activeNav  = $activeNav  ?? '';
$breadcrumb = $breadcrumb ?? [];
$user       = Auth::user();

// Métricas para badges del nav
$newLeadsCount = (int) Database::value("SELECT COUNT(*) FROM leads WHERE status = 'new'");

$nav = [
    ['group' => 'GENERAL', 'items' => [
        ['key' => 'dashboard', 'label' => 'Dashboard',     'url' => 'index.php',       'icon' => 'layout-dashboard'],
        ['key' => 'leads',     'label' => 'Leads',          'url' => 'leads.php',       'icon' => 'inbox',          'badge' => $newLeadsCount > 0 ? $newLeadsCount : null],
    ]],
    ['group' => 'CATALOGO', 'items' => [
        ['key' => 'products',     'label' => 'Productos',       'url' => 'products.php',     'icon' => 'package'],
        ['key' => 'bulk-images',  'label' => 'Subir imágenes',  'url' => 'bulk-images.php',  'icon' => 'upload-cloud'],
    ]],
    ['group' => 'SITIO', 'items' => [
        ['key' => 'settings',     'label' => 'Configuración',   'url' => 'settings.php',     'icon' => 'sliders-horizontal'],
        ['key' => 'slider',       'label' => 'Slider del hero', 'url' => 'slider.php',       'icon' => 'images'],
        ['key' => 'quiz',         'label' => 'Quiz',            'url' => 'quiz.php',         'icon' => 'list-checks'],
    ]],
    ['group' => 'INTEGRACIONES', 'items' => [
        ['key' => 'integrations', 'label' => 'Pixel & GA',      'url' => 'integrations.php', 'icon' => 'plug-zap'],
        ['key' => 'custom-css',   'label' => 'CSS personalizado','url' => 'custom-css.php',  'icon' => 'paintbrush'],
    ]],
    ['group' => 'ACCESO', 'items' => [
        ['key' => 'users',  'label' => 'Usuarios admin', 'url' => 'users.php',  'icon' => 'users'],
        ['key' => 'logs',   'label' => 'Actividad',      'url' => 'logs.php',   'icon' => 'activity'],
    ]],
];

$initials = strtoupper(mb_substr($user['name'] ?? 'U', 0, 2));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex,nofollow" />
  <title><?= e($pageTitle) ?> · Eiso Sport Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
  <link rel="stylesheet" href="_assets/admin.css?v=1" />
</head>
<body>
  <div class="sidebar-overlay" id="sidebarOverlay"></div>
  <div class="app">

    <!-- ============ SIDEBAR ============ -->
    <aside class="sidebar" id="sidebar">
      <?php
        $sidebarLogo = trim((string) setting('logo_url'));
        $sidebarLogoFile = APP_ROOT . '/assets/eiso-logo.png';
        if (!$sidebarLogo && is_file($sidebarLogoFile)) $sidebarLogo = 'assets/eiso-logo.png';
      ?>
      <a href="index.php" class="brand" style="display:flex;align-items:center;gap:10px;padding:8px 8px 24px;">
        <?php if ($sidebarLogo): ?>
          <img src="<?= e(asset_url($sidebarLogo)) ?>" alt="Eiso Sport" style="width:32px;height:32px;object-fit:contain;">
        <?php else: ?>
          <div style="width:30px;height:30px;border-radius:50%;background:#0A0A0A;display:flex;align-items:center;justify-content:center;border:2px solid var(--gold-500);">
            <svg viewBox="0 0 24 24" fill="none" stroke="var(--gold-500)" stroke-width="2.5" style="width:18px;height:18px;">
              <path d="M6 18h12M6 6h12M9 18v-3a3 3 0 1 1 6 0v3M9 6v3a3 3 0 1 0 6 0V6"/>
            </svg>
          </div>
        <?php endif; ?>
        <span style="font-family:'Anton','Inter',sans-serif;letter-spacing:.06em;font-weight:400;font-size:1.05rem;color:var(--white);">EISO SPORT</span>
      </a>

      <nav>
        <?php foreach ($nav as $group): ?>
          <div class="nav-group"><?= e($group['group']) ?></div>
          <?php foreach ($group['items'] as $it): ?>
            <a href="<?= e($it['url']) ?>" class="<?= $activeNav === $it['key'] ? 'active' : '' ?>">
              <i data-lucide="<?= e($it['icon']) ?>"></i>
              <span><?= e($it['label']) ?></span>
              <?php if (!empty($it['badge'])): ?>
                <span class="badge"><?= (int)$it['badge'] ?></span>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </nav>

      <div class="user-card">
        <div class="avatar"><?= e($initials) ?></div>
        <div class="info">
          <strong><?= e($user['name'] ?? '—') ?></strong>
          <span><?= e($user['email'] ?? '') ?></span>
        </div>
        <a href="logout.php" title="Cerrar sesión"><i data-lucide="log-out"></i></a>
      </div>
    </aside>

    <!-- ============ MAIN ============ -->
    <div class="main">
      <header class="topbar">
        <button class="menu-btn" id="menuBtn" aria-label="Abrir menú"><i data-lucide="menu"></i></button>
        <span class="page-title"><?= e($pageTitle) ?></span>
        <?php if ($breadcrumb): ?>
          <span class="breadcrumb">
            ·
            <?php foreach ($breadcrumb as $i => $crumb): ?>
              <?php if (!empty($crumb['url'])): ?>
                <a href="<?= e($crumb['url']) ?>"><?= e($crumb['label']) ?></a>
              <?php else: ?>
                <?= e($crumb['label']) ?>
              <?php endif; ?>
              <?php if ($i < count($breadcrumb) - 1): ?> <span style="color:var(--gray-400)">/</span> <?php endif; ?>
            <?php endforeach; ?>
          </span>
        <?php endif; ?>
        <div class="ml-auto">
          <a href="../index.php" target="_blank" class="btn btn-ghost btn-sm">
            <i data-lucide="external-link"></i> Ver sitio
          </a>
        </div>
      </header>

      <main class="content">
        <?php if ($msg = flash_get('success')): ?>
          <div class="alert alert-success"><i data-lucide="check-circle-2"></i><?= e($msg) ?></div>
        <?php endif; ?>
        <?php if ($msg = flash_get('error')): ?>
          <div class="alert alert-error"><i data-lucide="alert-circle"></i><?= e($msg) ?></div>
        <?php endif; ?>
