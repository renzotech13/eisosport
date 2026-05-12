<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

$id = (int) input('id', 0);
$product = null;
$selectedGoals    = [];
$selectedBusiness = [];

$LABELS         = quiz_labels();
$VALID_GOALS    = array_keys($LABELS['objetivo']);
$VALID_BUSINESS = array_keys($LABELS['tipoNegocio']);

// =====================================================
// SAVE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    Auth::csrfRequire();
    $id = (int)($_POST['id'] ?? 0);
    try {
        $sku   = trim((string)($_POST['sku'] ?? '')) ?: null;
        $name  = trim((string)($_POST['name'] ?? ''));
        if ($name === '') throw new RuntimeException('El nombre es obligatorio.');
        $slug  = trim((string)($_POST['slug'] ?? ''));
        if ($slug === '') {
            $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
            $slug = trim(preg_replace('/-+/', '-', $slug), '-');
        }
        $category   = $_POST['category'] ?? 'bancas';
        $audience   = in_array($_POST['audience'] ?? '', ['B2C','B2B','Both'], true) ? $_POST['audience'] : 'B2C';
        $espacioCat = in_array($_POST['espacio_categoria'] ?? '', ['small','medium','large','xl'], true) ? $_POST['espacio_categoria'] : 'small';
        $precioCat  = max(1, min(5, (int)($_POST['precio_categoria'] ?? 2)));

        $largo = $_POST['largo_cm'] !== '' ? (float)$_POST['largo_cm'] : null;
        $ancho = $_POST['ancho_cm'] !== '' ? (float)$_POST['ancho_cm'] : null;
        $alto  = $_POST['alto_cm']  !== '' ? (float)$_POST['alto_cm']  : null;
        $peso  = $_POST['peso_kg']  !== '' ? (float)$_POST['peso_kg']  : null;
        $resistencia = $_POST['resistencia_kg'] !== '' ? (int)$_POST['resistencia_kg'] : null;

        $precioActual = $_POST['precio_actual'] !== '' ? (float)$_POST['precio_actual'] : null;
        $precioAntes  = $_POST['precio_antes']  !== '' ? (float)$_POST['precio_antes']  : null;
        $precioUnit   = trim((string)($_POST['precio_unitario'] ?? '')) ?: null;

        $params = [
            ':sku'=>$sku, ':slug'=>$slug, ':name'=>$name,
            ':variant'=>trim((string)($_POST['variant'] ?? '')) ?: null,
            ':desc_s'=>trim((string)($_POST['description_short'] ?? '')) ?: null,
            ':desc_l'=>trim((string)($_POST['description_long'] ?? '')) ?: null,
            ':category'=>$category, ':audience'=>$audience,
            ':largo'=>$largo, ':ancho'=>$ancho, ':alto'=>$alto, ':peso'=>$peso, ':resistencia'=>$resistencia,
            ':espacio_cat'=>$espacioCat, ':precio_cat'=>$precioCat,
            ':precio_act'=>$precioActual, ':precio_ant'=>$precioAntes, ':precio_unit'=>$precioUnit,
            ':materiales'=>trim((string)($_POST['materiales'] ?? '')) ?: null,
            ':tiempo'=>trim((string)($_POST['tiempo_entrega'] ?? '')) ?: 'Despacho a todo el Perú',
            ':icon'=>trim((string)($_POST['icon'] ?? 'dumbbell')),
            ':tag'=>trim((string)($_POST['tag'] ?? '')) ?: null,
            ':position'=>(int)($_POST['position'] ?? 0),
            ':featured'=>isset($_POST['featured']) ? 1 : 0,
            ':active'=>isset($_POST['active']) ? 1 : 0,
            ':notas'=>trim((string)($_POST['notas_internas'] ?? '')) ?: null,
        ];

        try {
            $imgUrl = Upload::image('imagen_principal_file', 'products');
            $params[':img'] = $imgUrl ?: (trim((string)($_POST['imagen_principal'] ?? '')) ?: null);
        } catch (Throwable $e) {
            flash_set('error', 'Imagen: ' . $e->getMessage());
            $params[':img'] = trim((string)($_POST['imagen_principal'] ?? '')) ?: null;
        }

        if ($id > 0) {
            $params[':id'] = $id;
            Database::exec('UPDATE products SET
                sku=:sku, slug=:slug, name=:name, variant=:variant,
                description_short=:desc_s, description_long=:desc_l,
                category=:category, audience=:audience,
                largo_cm=:largo, ancho_cm=:ancho, alto_cm=:alto, peso_kg=:peso, resistencia_kg=:resistencia,
                espacio_categoria=:espacio_cat, precio_categoria=:precio_cat,
                precio_actual=:precio_act, precio_antes=:precio_ant, precio_unitario=:precio_unit,
                materiales=:materiales, tiempo_entrega=:tiempo,
                imagen_principal=:img, icon=:icon, tag=:tag,
                position=:position, featured=:featured, active=:active, notas_internas=:notas
                WHERE id=:id', $params);
        } else {
            Database::exec('INSERT INTO products (
                sku, slug, name, variant, description_short, description_long,
                category, audience, largo_cm, ancho_cm, alto_cm, peso_kg, resistencia_kg,
                espacio_categoria, precio_categoria, precio_actual, precio_antes, precio_unitario,
                materiales, tiempo_entrega, imagen_principal, icon, tag,
                position, featured, active, notas_internas
            ) VALUES (
                :sku, :slug, :name, :variant, :desc_s, :desc_l,
                :category, :audience, :largo, :ancho, :alto, :peso, :resistencia,
                :espacio_cat, :precio_cat, :precio_act, :precio_ant, :precio_unit,
                :materiales, :tiempo, :img, :icon, :tag,
                :position, :featured, :active, :notas
            )', $params);
            $id = (int) Database::pdo()->lastInsertId();
        }

        Database::exec('DELETE FROM product_goals WHERE product_id = :id', [':id'=>$id]);
        foreach (($_POST['goals'] ?? []) as $g) {
            if (in_array($g, $VALID_GOALS, true)) {
                Database::exec('INSERT INTO product_goals (product_id, goal) VALUES (:id, :g)', [':id'=>$id, ':g'=>$g]);
            }
        }

        Database::exec('DELETE FROM product_business_types WHERE product_id = :id', [':id'=>$id]);
        if (in_array($audience, ['B2B','Both'], true)) {
            foreach (($_POST['business_types'] ?? []) as $bt) {
                if (in_array($bt, $VALID_BUSINESS, true)) {
                    Database::exec('INSERT INTO product_business_types (product_id, business_type) VALUES (:id, :bt)', [':id'=>$id, ':bt'=>$bt]);
                }
            }
        }

        Auth::log($id ? 'product.update' : 'product.create', 'products', $id, $name);
        flash_set('success', 'Producto guardado.');
        redirect('product.php?id=' . $id);
    } catch (Throwable $e) {
        flash_set('error', $e->getMessage());
    }
}

if ($id > 0) {
    $product = Database::one('SELECT * FROM products WHERE id = :id', [':id'=>$id]);
    if (!$product) { flash_set('error', 'Producto no encontrado.'); redirect('products.php'); }
    $selectedGoals    = array_column(Database::all('SELECT goal FROM product_goals WHERE product_id = :id', [':id'=>$id]), 'goal');
    $selectedBusiness = array_column(Database::all('SELECT business_type FROM product_business_types WHERE product_id = :id', [':id'=>$id]), 'business_type');
}

$suggestedIcons = ['dumbbell','heart-handshake','frame','cable','package','footprints','bike','activity','shield','square','square-stack','circle','circle-dot','cylinder','infinity','triangle','minus','grip','briefcase','hexagon','rows-3','sparkles','scale'];

$pageTitle = $product ? ('Editar: ' . $product['name']) : 'Nuevo producto';
$activeNav = 'products';
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1><?= $product ? 'Editar producto' : 'Nuevo producto' ?></h1>
    <p style="margin-top:4px;font-size:.9375rem;">Las dimensiones, objetivos y categorización afectan el matching del quiz.</p>
  </div>
  <a href="products.php" class="btn btn-ghost"><i data-lucide="arrow-left"></i> Volver</a>
</div>

<form method="post" enctype="multipart/form-data">
  <?= Auth::csrfField() ?>
  <input type="hidden" name="action" value="save">
  <input type="hidden" name="id" value="<?= (int)($product['id'] ?? 0) ?>">

  <div style="display:grid;grid-template-columns:1.6fr 1fr;gap:20px;align-items:start;">
    <div style="display:grid;gap:20px;">

      <div class="card">
        <h2 style="font-size:1.0625rem;margin-bottom:16px;">Datos básicos</h2>
        <div class="form-grid">
          <div class="field">
            <label for="f-name">Nombre *</label>
            <input type="text" id="f-name" name="name" required maxlength="200" value="<?= e($product['name'] ?? '') ?>">
          </div>
          <div class="field">
            <label for="f-sku">SKU *</label>
            <input type="text" id="f-sku" name="sku" maxlength="50" value="<?= e($product['sku'] ?? '') ?>">
          </div>
          <div class="field full">
            <label for="f-variant">Variante (opcional)</label>
            <input type="text" id="f-variant" name="variant" maxlength="200" value="<?= e($product['variant'] ?? '') ?>" placeholder="Ej. C/ 20 KG, 220cm">
          </div>
          <div class="field full">
            <label for="f-slug">Slug</label>
            <input type="text" id="f-slug" name="slug" maxlength="200" value="<?= e($product['slug'] ?? '') ?>" placeholder="Auto-generado del nombre">
          </div>
          <div class="field full">
            <label for="f-desc-short">Descripción corta</label>
            <textarea id="f-desc-short" name="description_short" rows="2" maxlength="500"><?= e($product['description_short'] ?? '') ?></textarea>
          </div>
          <div class="field full">
            <label for="f-desc-long">Descripción larga</label>
            <textarea id="f-desc-long" name="description_long" rows="4"><?= e($product['description_long'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

      <div class="card">
        <h2 style="font-size:1.0625rem;margin-bottom:16px;">Categorización</h2>
        <div class="form-grid">
          <div class="field">
            <label for="f-category">Categoría *</label>
            <select id="f-category" name="category" required>
              <?php foreach ($LABELS['category'] as $k => $v): ?>
                <option value="<?= e($k) ?>" <?= ($product['category'] ?? 'bancas') === $k ? 'selected' : '' ?>><?= e($v) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label for="f-audience">Audiencia *</label>
            <select id="f-audience" name="audience" required onchange="document.getElementById('bizField').style.display=this.value==='B2C'?'none':'block';">
              <option value="B2C"  <?= ($product['audience'] ?? 'B2C') === 'B2C'  ? 'selected' : '' ?>>B2C - Cliente final</option>
              <option value="B2B"  <?= ($product['audience'] ?? '') === 'B2B'  ? 'selected' : '' ?>>B2B - Negocio</option>
              <option value="Both" <?= ($product['audience'] ?? '') === 'Both' ? 'selected' : '' ?>>Ambos</option>
            </select>
          </div>
          <div class="field full">
            <label>Objetivos (multi-select) — para matching del quiz</label>
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
              <?php foreach ($LABELS['objetivo'] as $k => $v): ?>
                <label style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border:1.5px solid var(--gray-100);border-radius:6px;cursor:pointer;font-size:.8125rem;background:var(--white);">
                  <input type="checkbox" name="goals[]" value="<?= e($k) ?>" <?= in_array($k, $selectedGoals, true) ? 'checked' : '' ?> style="width:auto;padding:0;margin:0;">
                  <?= e($v) ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="field full" id="bizField" style="<?= ($product['audience'] ?? 'B2C') === 'B2C' ? 'display:none;' : '' ?>">
            <label>Tipos de negocio (B2B)</label>
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
              <?php foreach ($LABELS['tipoNegocio'] as $k => $v): ?>
                <label style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border:1.5px solid var(--gray-100);border-radius:6px;cursor:pointer;font-size:.8125rem;background:var(--white);">
                  <input type="checkbox" name="business_types[]" value="<?= e($k) ?>" <?= in_array($k, $selectedBusiness, true) ? 'checked' : '' ?> style="width:auto;padding:0;margin:0;">
                  <?= e($v) ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="card" style="border-left:3px solid var(--gold-500);">
        <h2 style="font-size:1.0625rem;margin-bottom:6px;display:flex;align-items:center;gap:10px;">
          <i data-lucide="ruler" style="width:18px;height:18px;color:var(--gold-600);"></i>
          Dimensiones y matching
        </h2>
        <div class="form-grid" style="margin-top:14px;">
          <div class="field"><label>Largo (cm)</label><input type="number" step="0.1" name="largo_cm" value="<?= e($product['largo_cm'] ?? '') ?>"></div>
          <div class="field"><label>Ancho (cm)</label><input type="number" step="0.1" name="ancho_cm" value="<?= e($product['ancho_cm'] ?? '') ?>"></div>
          <div class="field"><label>Alto (cm)</label><input type="number" step="0.1" name="alto_cm" value="<?= e($product['alto_cm'] ?? '') ?>"></div>
          <div class="field"><label>Peso (kg)</label><input type="number" step="0.01" name="peso_kg" value="<?= e($product['peso_kg'] ?? '') ?>"></div>
          <div class="field"><label>Resistencia (kg)</label><input type="number" name="resistencia_kg" value="<?= e($product['resistencia_kg'] ?? '') ?>" placeholder="Ej. 350"></div>
          <div class="field">
            <label>Espacio que necesita</label>
            <select name="espacio_categoria">
              <option value="small"  <?= ($product['espacio_categoria'] ?? 'small') === 'small'  ? 'selected' : '' ?>>Pequeño (rincón)</option>
              <option value="medium" <?= ($product['espacio_categoria'] ?? '') === 'medium' ? 'selected' : '' ?>>Mediano (cuarto)</option>
              <option value="large"  <?= ($product['espacio_categoria'] ?? '') === 'large'  ? 'selected' : '' ?>>Grande (cochera)</option>
              <option value="xl"     <?= ($product['espacio_categoria'] ?? '') === 'xl'     ? 'selected' : '' ?>>Muy grande (sala)</option>
            </select>
          </div>
          <div class="field full">
            <label>Tier de precio</label>
            <select name="precio_categoria">
              <option value="1" <?= (int)($product['precio_categoria'] ?? 2) === 1 ? 'selected' : '' ?>>1 — Hasta S/ 200</option>
              <option value="2" <?= (int)($product['precio_categoria'] ?? 2) === 2 ? 'selected' : '' ?>>2 — S/ 200-600</option>
              <option value="3" <?= (int)($product['precio_categoria'] ?? 2) === 3 ? 'selected' : '' ?>>3 — S/ 600-1,500</option>
              <option value="4" <?= (int)($product['precio_categoria'] ?? 2) === 4 ? 'selected' : '' ?>>4 — S/ 1,500-3,000</option>
              <option value="5" <?= (int)($product['precio_categoria'] ?? 2) === 5 ? 'selected' : '' ?>>5 — Más de S/ 3,000</option>
            </select>
          </div>
        </div>
      </div>

      <div class="card">
        <h2 style="font-size:1.0625rem;margin-bottom:16px;">Precios y materiales</h2>
        <div class="form-grid">
          <div class="field">
            <label>Precio actual (S/)</label>
            <input type="number" step="0.01" name="precio_actual" value="<?= e($product['precio_actual'] ?? '') ?>" placeholder="319.90">
          </div>
          <div class="field">
            <label>Precio antes (S/) — tachado</label>
            <input type="number" step="0.01" name="precio_antes" value="<?= e($product['precio_antes'] ?? '') ?>" placeholder="400.00">
          </div>
          <div class="field full">
            <label>Unidad de precio (opcional)</label>
            <input type="text" name="precio_unitario" maxlength="50" value="<?= e($product['precio_unitario'] ?? '') ?>" placeholder='Ej. "POR KG", "PAR"'>
          </div>
          <div class="field full">
            <label>Materiales</label>
            <textarea name="materiales" rows="2" maxlength="300" placeholder="Ej. Acero pintura al horno, cuero sintético"><?= e($product['materiales'] ?? '') ?></textarea>
          </div>
          <div class="field full">
            <label>Tiempo de entrega</label>
            <input type="text" name="tiempo_entrega" maxlength="50" value="<?= e($product['tiempo_entrega'] ?? 'Despacho a todo el Perú') ?>">
          </div>
        </div>
      </div>

      <div class="card">
        <h2 style="font-size:1.0625rem;margin-bottom:14px;">Notas internas</h2>
        <textarea name="notas_internas" rows="3" placeholder="Para tu uso interno: proveedor, stock..."><?= e($product['notas_internas'] ?? '') ?></textarea>
      </div>
    </div>

    <div style="display:grid;gap:20px;position:sticky;top:90px;">
      <div class="card">
        <h2 style="font-size:1.0625rem;margin-bottom:14px;">Imagen principal</h2>
        <div style="border:1.5px dashed var(--gray-100);border-radius:8px;padding:14px;text-align:center;margin-bottom:12px;">
          <?php if (!empty($product['imagen_principal'])): ?>
            <img src="<?= e(asset_url($product['imagen_principal'])) ?>" alt="" style="max-width:100%;max-height:240px;border-radius:6px;">
          <?php else: ?>
            <div style="height:140px;display:flex;align-items:center;justify-content:center;color:var(--gray-300);"><i data-lucide="image-off" style="width:48px;height:48px;"></i></div>
          <?php endif; ?>
        </div>
        <div class="field"><label>Subir imagen</label><input type="file" name="imagen_principal_file" accept="image/*"></div>
        <div class="field"><label>O pegar URL</label><input type="text" name="imagen_principal" value="<?= e($product['imagen_principal'] ?? '') ?>" placeholder="assets/uploads/products/..."></div>
      </div>

      <div class="card">
        <h2 style="font-size:1.0625rem;margin-bottom:14px;">Visualización</h2>
        <div class="form-grid">
          <div class="field">
            <label>Icono Lucide</label>
            <select name="icon">
              <?php foreach ($suggestedIcons as $ic): ?>
                <option value="<?= e($ic) ?>" <?= ($product['icon'] ?? 'dumbbell') === $ic ? 'selected' : '' ?>><?= e($ic) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field"><label>Tag</label><input type="text" name="tag" maxlength="50" value="<?= e($product['tag'] ?? '') ?>" placeholder="Bestseller, Pro..."></div>
          <div class="field"><label>Posición</label><input type="number" name="position" value="<?= (int)($product['position'] ?? 0) ?>"></div>
          <div class="field full">
            <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;font-weight:500;">
              <input type="checkbox" name="featured" value="1" <?= ($product['featured'] ?? 0) ? 'checked' : '' ?> style="width:auto;padding:0;margin:0;">
              <span>Destacado</span>
            </label>
          </div>
          <div class="field full">
            <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;font-weight:500;">
              <input type="checkbox" name="active" value="1" <?= ($product['active'] ?? 1) ? 'checked' : '' ?> style="width:auto;padding:0;margin:0;">
              <span>Activo</span>
            </label>
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;padding:16px;">
        <i data-lucide="check"></i> <?= $product ? 'Guardar cambios' : 'Crear producto' ?>
      </button>
    </div>
  </div>
</form>

<?php require __DIR__ . '/_layout/footer.php'; ?>
