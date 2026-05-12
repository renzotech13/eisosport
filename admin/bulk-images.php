<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

if (!class_exists('ZipArchive')) {
    flash_set('error', 'La extensión ZIP de PHP no está disponible en este servidor. Pídele al hosting que active php-zip.');
    redirect('products.php');
}

$LABELS = quiz_labels();
$validCategories = array_keys($LABELS['category']);
$ALLOWED_EXT     = ['jpg','jpeg','png','webp','gif'];
$MAX_FILE_BYTES  = 5 * 1024 * 1024; // 5 MB por imagen

/**
 * Match producto: exact SKU > SKU prefix > exact slug > slug prefix
 * Usa los maps preordenados por longitud DESC (las claves más largas matchean primero).
 */
function bulk_match(string $base, array &$bySku, array &$bySlug): ?array {
    $base = strtolower($base);

    if (isset($bySku[$base])) return $bySku[$base];
    foreach ($bySku as $sku => $p) {
        $skuLen = strlen($sku);
        if ($skuLen >= 4 && strpos($base, $sku) === 0) {
            $next = $base[$skuLen] ?? '';
            if ($next === '' || $next === '-' || $next === '_' || $next === '.') return $p;
        }
    }
    if (isset($bySlug[$base])) return $bySlug[$base];
    foreach ($bySlug as $slug => $p) {
        $slugLen = strlen($slug);
        if ($slugLen >= 6 && strpos($base, $slug) === 0) {
            $next = $base[$slugLen] ?? '';
            if ($next === '' || $next === '-' || $next === '_' || $next === '.') return $p;
        }
    }
    return null;
}

// =====================================================
// PROCESS UPLOAD
// =====================================================
$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::csrfRequire();

    $replaceExisting = isset($_POST['replace_existing']);
    $dryRun          = isset($_POST['dry_run']);

    if (empty($_FILES['zip']['name']) || $_FILES['zip']['error'] !== UPLOAD_ERR_OK) {
        $errMsg = 'Subí un archivo ZIP válido.';
        if (!empty($_FILES['zip']['error']) && $_FILES['zip']['error'] === UPLOAD_ERR_INI_SIZE) {
            $errMsg = 'El ZIP excede el límite del servidor (post_max_size). Sube uno más chico.';
        }
        flash_set('error', $errMsg);
        redirect('bulk-images.php');
    }
    if (strtolower(pathinfo($_FILES['zip']['name'], PATHINFO_EXTENSION)) !== 'zip') {
        flash_set('error', 'El archivo debe tener extensión .zip');
        redirect('bulk-images.php');
    }

    // Cargar productos en memoria
    $allProducts = Database::all('SELECT id, sku, slug, name, category, imagen_principal FROM products');
    $bySku = []; $bySlug = [];
    foreach ($allProducts as $p) {
        if (!empty($p['sku']))  $bySku[strtolower($p['sku'])]   = $p;
        if (!empty($p['slug'])) $bySlug[strtolower($p['slug'])] = $p;
    }
    uksort($bySku,  fn($a,$b) => strlen($b) - strlen($a));
    uksort($bySlug, fn($a,$b) => strlen($b) - strlen($a));

    $zip = new ZipArchive();
    if ($zip->open($_FILES['zip']['tmp_name']) !== true) {
        flash_set('error', 'No se pudo abrir el ZIP.');
        redirect('bulk-images.php');
    }

    // 1) Recolectar entradas válidas
    $entries = [];
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $stat = $zip->statIndex($i);
        $name = $stat['name'];
        if (substr($name, -1) === '/') continue;
        if (strpos($name, '__MACOSX') !== false) continue;
        $bn = basename($name);
        if ($bn === '' || $bn[0] === '.') continue;
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, $ALLOWED_EXT, true)) continue;
        $entries[] = ['name' => $name, 'size' => $stat['size']];
    }
    sort($entries, SORT_REGULAR);
    usort($entries, fn($a,$b) => strcmp($a['name'], $b['name']));

    // 2) Match cada entrada
    $matches = [];   // pid => ['product'=>, 'files'=>[entry_paths]]
    $skipped = [];   // ['file'=>name,'reason'=>...]
    foreach ($entries as $entry) {
        $name = $entry['name'];
        if ($entry['size'] > $MAX_FILE_BYTES) {
            $skipped[] = ['file'=>$name, 'reason'=>'Archivo > 5 MB'];
            continue;
        }
        $parts = explode('/', $name);
        $category = null;
        if (count($parts) > 1) {
            $folder = strtolower($parts[0]);
            if (in_array($folder, $validCategories, true)) $category = $folder;
        }
        $base = pathinfo($name, PATHINFO_FILENAME);
        $product = bulk_match($base, $bySku, $bySlug);

        if (!$product) {
            $skipped[] = ['file'=>$name, 'reason'=>'No matchea ningún SKU ni slug'];
            continue;
        }
        // Si la carpeta indica categoría y no coincide, advertir pero igual asignar
        $catWarning = null;
        if ($category && $product['category'] !== $category) {
            $catWarning = "Carpeta '$category' ≠ categoría del producto '{$product['category']}'";
        }
        $matches[$product['id']] ??= ['product' => $product, 'files' => [], 'warnings' => []];
        $matches[$product['id']]['files'][] = $name;
        if ($catWarning) $matches[$product['id']]['warnings'][] = "$name: $catWarning";
    }

    // 3) Procesar (a menos que sea dry run)
    $stats = ['products'=>0, 'principal'=>0, 'gallery'=>0, 'errors'=>[]];

    if (!$dryRun && $matches) {
        $destBase = APP_ROOT . '/assets/uploads/products';
        if (!is_dir($destBase)) @mkdir($destBase, 0755, true);

        foreach ($matches as $pid => $group) {
            $product = $group['product'];
            $skuSlug = preg_replace('/[^a-z0-9_-]/i', '', $product['sku'] ?: ('p' . $pid));
            $skuSlug = strtolower($skuSlug ?: 'p' . $pid);
            $productDir = "$destBase/$skuSlug";
            if (!is_dir($productDir)) @mkdir($productDir, 0755, true);

            $hasPrincipal = !empty($product['imagen_principal']);
            $isFirst = true;

            foreach ($group['files'] as $entry) {
                $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
                $safe = preg_replace('/[^a-z0-9_-]+/i', '-', pathinfo($entry, PATHINFO_FILENAME));
                $safe = trim(strtolower(substr($safe, 0, 40)), '-');
                $finalName = ($safe ?: 'img') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
                $finalPath = "$productDir/$finalName";
                $relUrl    = "assets/uploads/products/$skuSlug/$finalName";

                $stream = $zip->getStream($entry);
                if (!$stream) {
                    $stats['errors'][] = "$entry: no se pudo leer del ZIP";
                    continue;
                }
                $out = @fopen($finalPath, 'w');
                if (!$out) {
                    $stats['errors'][] = "$entry: no se pudo escribir destino";
                    fclose($stream);
                    continue;
                }
                stream_copy_to_stream($stream, $out);
                fclose($out);
                fclose($stream);
                @chmod($finalPath, 0644);

                // Validar que sea imagen válida (post-extracción)
                $info = @getimagesize($finalPath);
                if (!$info) {
                    @unlink($finalPath);
                    $stats['errors'][] = "$entry: archivo no es imagen válida";
                    continue;
                }

                if ($isFirst && (!$hasPrincipal || $replaceExisting)) {
                    // Borra la imagen anterior si era nuestra
                    if ($hasPrincipal && strpos($product['imagen_principal'], 'assets/uploads/') === 0) {
                        Upload::deleteByUrl($product['imagen_principal']);
                    }
                    Database::exec('UPDATE products SET imagen_principal = :u WHERE id = :id', [':u'=>$relUrl, ':id'=>$pid]);
                    $stats['principal']++;
                } else {
                    $maxPos = (int) Database::value(
                        'SELECT COALESCE(MAX(position),0) FROM product_images WHERE product_id = :id',
                        [':id'=>$pid]
                    );
                    Database::exec(
                        'INSERT INTO product_images (product_id, url, position) VALUES (:pid, :u, :p)',
                        [':pid'=>$pid, ':u'=>$relUrl, ':p'=>$maxPos + 10]
                    );
                    $stats['gallery']++;
                }
                $isFirst = false;
            }
            $stats['products']++;
        }

        Auth::log('bulk_images.upload', 'products', null,
            "Subidas {$stats['principal']} principales + {$stats['gallery']} galería en {$stats['products']} productos");
    }

    $zip->close();

    $result = [
        'matches' => $matches,
        'skipped' => $skipped,
        'stats'   => $stats,
        'dry_run' => $dryRun,
        'replace' => $replaceExisting,
    ];
}

// Estadísticas para mostrar en la página principal
$totalProducts = (int) Database::value('SELECT COUNT(*) FROM products');
$withImg       = (int) Database::value("SELECT COUNT(*) FROM products WHERE imagen_principal != '' AND imagen_principal IS NOT NULL");
$without       = $totalProducts - $withImg;

$pageTitle = 'Subir imágenes en bulk';
$activeNav = 'bulk-images';
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1>Subir imágenes en bulk</h1>
    <p style="margin-top:4px;font-size:.9375rem;">Sube un ZIP con tus fotos organizadas por categoría. El sistema las asigna automáticamente.</p>
  </div>
  <a href="products.php" class="btn btn-ghost"><i data-lucide="arrow-left"></i> Volver al catálogo</a>
</div>

<!-- KPIs -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:18px;">
  <div style="padding:14px 16px;background:var(--white);border:1px solid var(--gray-100);border-radius:10px;">
    <div style="font-size:.75rem;color:var(--gray-500);font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Productos totales</div>
    <div style="font-size:1.75rem;font-weight:800;color:var(--gray-900);margin-top:4px;"><?= number_format($totalProducts) ?></div>
  </div>
  <div style="padding:14px 16px;background:var(--gold-50);border:1px solid var(--gold-300);border-radius:10px;">
    <div style="font-size:.75rem;color:var(--gold-700);font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Con imagen principal</div>
    <div style="font-size:1.75rem;font-weight:800;color:var(--gold-700);margin-top:4px;"><?= number_format($withImg) ?></div>
  </div>
  <div style="padding:14px 16px;background:#FEF3C7;border:1px solid #FCD34D;border-radius:10px;">
    <div style="font-size:.75rem;color:#92400E;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Sin imagen aún</div>
    <div style="font-size:1.75rem;font-weight:800;color:#92400E;margin-top:4px;"><?= number_format($without) ?></div>
  </div>
</div>

<?php if (!$result): ?>

<!-- INSTRUCCIONES -->
<div class="card" style="margin-bottom:18px;">
  <h2 style="font-size:1.0625rem;margin-bottom:12px;display:flex;align-items:center;gap:10px;">
    <i data-lucide="folder-tree" style="width:18px;height:18px;color:var(--gold-600);"></i>
    Estructura recomendada del ZIP
  </h2>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
    <div>
      <p style="font-size:.875rem;color:var(--gray-700);margin-bottom:10px;">Carpetas por categoría con archivos nombrados como el SKU del producto:</p>
      <pre style="font-family:'Menlo',monospace;font-size:.8125rem;background:#0A0A0A;color:#E5E5E5;padding:14px;border-radius:8px;line-height:1.7;overflow:auto;">📦 catalogo.zip
├── sala/
│   ├── SAL-001.jpg          → Sofá modular
│   ├── SAL-001-frente.jpg   → galería
│   └── SAL-002.jpg          → Sofá clásico
├── dormitorio/
│   ├── DOR-001.jpg          → Cama
│   └── DOR-001-detalle.jpg
└── comedor/
    └── COM-001.jpg</pre>
    </div>

    <div style="display:grid;gap:12px;font-size:.8125rem;color:var(--gray-700);">
      <div style="display:flex;gap:10px;padding:10px 12px;background:var(--gold-50);border-radius:8px;">
        <i data-lucide="check-circle-2" style="width:18px;height:18px;color:var(--gold-600);flex-shrink:0;margin-top:1px;"></i>
        <div><strong>Match por SKU</strong> es lo más confiable. Nombra al menos así: <code style="font-family:monospace;background:var(--white);padding:2px 6px;border-radius:4px;">SAL-001.jpg</code></div>
      </div>
      <div style="display:flex;gap:10px;padding:10px 12px;background:var(--gold-50);border-radius:8px;">
        <i data-lucide="check-circle-2" style="width:18px;height:18px;color:var(--gold-600);flex-shrink:0;margin-top:1px;"></i>
        <div><strong>Múltiples fotos por producto</strong>: usa sufijos (<code>SAL-001-frente.jpg</code>, <code>SAL-001-2.jpg</code>). La <strong>primera por orden alfabético</strong> es la principal.</div>
      </div>
      <div style="display:flex;gap:10px;padding:10px 12px;background:var(--gold-50);border-radius:8px;">
        <i data-lucide="check-circle-2" style="width:18px;height:18px;color:var(--gold-600);flex-shrink:0;margin-top:1px;"></i>
        <div><strong>También funciona por slug</strong>: <code>sofa-modular-en-l.jpg</code> matchea con el slug del producto.</div>
      </div>
      <div style="display:flex;gap:10px;padding:10px 12px;background:#FEF3C7;border-radius:8px;">
        <i data-lucide="alert-triangle" style="width:18px;height:18px;color:#B45309;flex-shrink:0;margin-top:1px;"></i>
        <div><strong>Limites:</strong> 5 MB por imagen. JPG/PNG/WEBP/GIF. Tamaño total del ZIP depende del límite del servidor (Namecheap suele permitir 50–128 MB).</div>
      </div>
    </div>
  </div>
</div>

<!-- FORM -->
<form method="post" enctype="multipart/form-data" class="card" style="display:grid;gap:18px;">
  <?= Auth::csrfField() ?>

  <div>
    <label for="zip">Archivo ZIP *</label>
    <input type="file" id="zip" name="zip" accept=".zip,application/zip" required style="padding:14px;border:2px dashed var(--gold-300);background:var(--gold-50);">
    <p style="font-size:.6875rem;color:var(--gray-400);margin-top:5px;">Solo archivos .zip. Máximo lo que permita el servidor.</p>
  </div>

  <div style="display:grid;gap:10px;padding:14px 16px;background:var(--gray-50);border-radius:8px;">
    <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-weight:500;font-size:.875rem;">
      <input type="checkbox" name="dry_run" value="1" style="width:auto;padding:0;margin:3px 0 0;">
      <span>
        <strong>Solo previsualizar</strong> (no guarda nada, solo muestra qué se asignaría)
      </span>
    </label>
    <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-weight:500;font-size:.875rem;">
      <input type="checkbox" name="replace_existing" value="1" style="width:auto;padding:0;margin:3px 0 0;">
      <span>
        <strong>Reemplazar imagen principal existente</strong>
        <span style="display:block;font-weight:400;color:var(--gray-500);font-size:.8125rem;margin-top:2px;">
          Si está desmarcado y un producto ya tiene imagen principal, las nuevas van solo a galería.
        </span>
      </span>
    </label>
  </div>

  <div style="display:flex;justify-content:flex-end;gap:10px;">
    <button type="submit" class="btn btn-primary"><i data-lucide="upload-cloud"></i> Subir y procesar</button>
  </div>
</form>

<?php else: // ============ RESULT ============ ?>

<?php if ($result['dry_run']): ?>
  <div style="display:flex;gap:12px;padding:14px 16px;background:#FEF3C7;border-left:3px solid #F59E0B;border-radius:6px;margin-bottom:18px;font-size:.875rem;color:#78350F;">
    <i data-lucide="eye" style="width:18px;height:18px;flex-shrink:0;margin-top:2px;"></i>
    <div><strong>Modo previsualización:</strong> nada se guardó en la base. Desmarca "Solo previsualizar" y vuelve a subir para procesar de verdad.</div>
  </div>
<?php else: ?>
  <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:18px;">
    <div style="padding:14px;background:var(--gold-50);border:1px solid var(--gold-300);border-radius:10px;text-align:center;">
      <div style="font-size:1.75rem;font-weight:800;color:var(--gold-700);"><?= count($result['matches']) ?></div>
      <div style="font-size:.75rem;color:var(--gold-700);font-weight:600;text-transform:uppercase;">Productos actualizados</div>
    </div>
    <div style="padding:14px;background:var(--white);border:1px solid var(--gray-100);border-radius:10px;text-align:center;">
      <div style="font-size:1.75rem;font-weight:800;color:var(--gray-900);"><?= $result['stats']['principal'] ?></div>
      <div style="font-size:.75rem;color:var(--gray-500);font-weight:600;text-transform:uppercase;">Imágenes principales</div>
    </div>
    <div style="padding:14px;background:var(--white);border:1px solid var(--gray-100);border-radius:10px;text-align:center;">
      <div style="font-size:1.75rem;font-weight:800;color:var(--gray-900);"><?= $result['stats']['gallery'] ?></div>
      <div style="font-size:.75rem;color:var(--gray-500);font-weight:600;text-transform:uppercase;">A galería</div>
    </div>
    <div style="padding:14px;background:#FEF3C7;border:1px solid #FCD34D;border-radius:10px;text-align:center;">
      <div style="font-size:1.75rem;font-weight:800;color:#92400E;"><?= count($result['skipped']) ?></div>
      <div style="font-size:.75rem;color:#92400E;font-weight:600;text-transform:uppercase;">Saltadas</div>
    </div>
  </div>
<?php endif; ?>

<!-- MATCHES -->
<?php if ($result['matches']): ?>
  <div class="card no-pad" style="margin-bottom:18px;">
    <div style="padding:14px 18px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;gap:10px;">
      <i data-lucide="check-circle-2" style="width:18px;height:18px;color:var(--gold-600);"></i>
      <h2 style="font-size:1rem;margin:0;">Asignaciones (<?= count($result['matches']) ?> productos · <?= array_sum(array_map(fn($m) => count($m['files']), $result['matches'])) ?> imágenes)</h2>
    </div>
    <table class="tbl">
      <thead>
        <tr>
          <th>Producto</th>
          <th style="width:80px;">SKU</th>
          <th style="width:90px;">Categoría</th>
          <th>Archivos del ZIP</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($result['matches'] as $pid => $g): ?>
          <tr>
            <td>
              <strong style="color:var(--gray-900);font-weight:600;font-size:.875rem;"><?= e($g['product']['name']) ?></strong>
              <?php if (!empty($g['warnings'])): ?>
                <div style="font-size:.6875rem;color:#B45309;margin-top:4px;">
                  <i data-lucide="alert-triangle" style="width:11px;height:11px;display:inline-block;vertical-align:-2px;"></i>
                  <?= e(implode(' · ', $g['warnings'])) ?>
                </div>
              <?php endif; ?>
            </td>
            <td><code style="font-family:monospace;font-size:.75rem;color:var(--gray-500);"><?= e($g['product']['sku'] ?: '—') ?></code></td>
            <td>
              <span class="status" style="background:var(--gold-50);color:var(--gold-700);"><?= e($LABELS['category'][$g['product']['category']] ?? $g['product']['category']) ?></span>
            </td>
            <td>
              <div style="display:flex;flex-wrap:wrap;gap:6px;">
                <?php foreach ($g['files'] as $i => $f): ?>
                  <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:6px;background:<?= $i === 0 ? 'var(--gold-50)' : 'var(--gray-50)' ?>;color:<?= $i === 0 ? 'var(--gold-700)' : 'var(--gray-700)' ?>;font-size:.75rem;font-family:monospace;">
                    <?php if ($i === 0): ?><i data-lucide="star" style="width:11px;height:11px;"></i><?php endif; ?>
                    <?= e(basename($f)) ?>
                  </span>
                <?php endforeach; ?>
              </div>
              <p style="font-size:.6875rem;color:var(--gray-400);margin-top:6px;">
                <i data-lucide="star" style="width:10px;height:10px;display:inline-block;vertical-align:-1px;color:var(--gold-500);"></i>
                = imagen principal · resto va a galería
              </p>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<!-- SKIPPED -->
<?php if ($result['skipped']): ?>
  <div class="card no-pad" style="margin-bottom:18px;">
    <div style="padding:14px 18px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;gap:10px;background:#FEF3C7;">
      <i data-lucide="alert-triangle" style="width:18px;height:18px;color:#B45309;"></i>
      <h2 style="font-size:1rem;margin:0;color:#78350F;">Archivos ignorados (<?= count($result['skipped']) ?>)</h2>
    </div>
    <table class="tbl">
      <thead>
        <tr><th>Archivo</th><th style="width:300px;">Razón</th></tr>
      </thead>
      <tbody>
        <?php foreach ($result['skipped'] as $s): ?>
          <tr>
            <td style="font-family:monospace;font-size:.8125rem;color:var(--gray-700);"><?= e($s['file']) ?></td>
            <td style="color:#B45309;font-size:.8125rem;"><?= e($s['reason']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p style="padding:10px 18px;font-size:.75rem;color:var(--gray-500);">
      <i data-lucide="lightbulb" style="width:12px;height:12px;display:inline-block;vertical-align:-2px;"></i>
      Para arreglar: renombra esos archivos para que empiecen con el SKU exacto del producto (ej. <code>SAL-001-foo.jpg</code>) y vuelve a subir.
    </p>
  </div>
<?php endif; ?>

<!-- ERRORS -->
<?php if (!empty($result['stats']['errors'])): ?>
  <div class="card no-pad" style="margin-bottom:18px;">
    <div style="padding:14px 18px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;gap:10px;background:#FEE2E2;">
      <i data-lucide="x-circle" style="width:18px;height:18px;color:var(--red);"></i>
      <h2 style="font-size:1rem;margin:0;color:#7F1D1D;">Errores al procesar</h2>
    </div>
    <ul style="padding:14px 18px;margin:0;list-style:none;font-family:monospace;font-size:.8125rem;color:var(--red);">
      <?php foreach ($result['stats']['errors'] as $err): ?>
        <li>· <?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div style="display:flex;justify-content:flex-end;gap:10px;">
  <a href="bulk-images.php" class="btn btn-ghost"><i data-lucide="upload-cloud"></i> Subir otro ZIP</a>
  <a href="products.php" class="btn btn-primary"><i data-lucide="package"></i> Ver catálogo</a>
</div>

<?php endif; // /result ?>

<?php require __DIR__ . '/_layout/footer.php'; ?>
