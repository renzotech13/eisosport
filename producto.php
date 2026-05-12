<?php
require __DIR__ . '/includes/bootstrap.php';

$slug = trim((string) input('slug', ''));
if ($slug === '') { redirect('productos.php'); }

$product = Database::one('SELECT * FROM products WHERE slug = :slug AND active = 1', [':slug' => $slug]);
if (!$product) { http_response_code(404); echo '<h1>Producto no encontrado</h1><a href="productos.php">Ver catálogo</a>'; exit; }

$pid = (int)$product['id'];

$siteName  = setting('site_name', 'Eiso Sport');
$wspNumber = preg_replace('/\D/', '', (string) setting('whatsapp_number', '51950316207'));
$wspMsg    = "Hola Eiso Sport, vengo de la web. Estoy interesado en: " . $product['name'] . " (" . ($product['sku'] ?: '#'.$pid) . ")";
$wspLink   = 'https://wa.me/' . $wspNumber . '?text=' . urlencode($wspMsg);
$customCss = trim((string) setting('custom_css'));
$customHead= trim((string) setting('custom_head_html'));
$customBody= trim((string) setting('custom_body_html'));

$LABELS = quiz_labels();
$catLabel = $LABELS['category'][$product['category']] ?? $product['category'];

// Goals
$goals = array_column(Database::all('SELECT goal FROM product_goals WHERE product_id = :id', [':id'=>$pid]), 'goal');

// Variantes del producto (si tiene)
$variants = [];
try {
    $variants = Database::all(
        'SELECT id, sku, label, precio_actual, precio_antes, stock, is_default, is_bestseller, position
         FROM product_variants WHERE product_id = :id AND active = 1
         ORDER BY position ASC, id ASC',
        [':id' => $pid]
    );
} catch (Throwable $e) { /* tabla aún no creada */ }
$hasVariants = !empty($variants);
$defaultVariant = null;
if ($hasVariants) {
    foreach ($variants as $v) {
        if ($v['is_default']) { $defaultVariant = $v; break; }
    }
    if (!$defaultVariant) $defaultVariant = $variants[0];
}

// Reviews (las del producto + genéricas para llenar)
$reviews = Database::all(
    "SELECT * FROM product_reviews WHERE approved = 1 AND (product_id = :id OR product_id IS NULL)
     ORDER BY (product_id = :id2) DESC, created_at DESC LIMIT 12",
    [':id' => $pid, ':id2' => $pid]
);
$reviewsTotal = count($reviews);
$avgRating = $product['avg_rating'] ?: 4.7;

// Compradores recientes (random 6)
$buyers = Database::all('SELECT * FROM recent_buyers WHERE active = 1 ORDER BY RAND() LIMIT 6');

// Productos relacionados (misma categoría)
$related = Database::all(
    "SELECT id, sku, slug, name, variant, imagen_principal, icon, precio_actual, precio_antes, tag
     FROM products
     WHERE active = 1 AND category = :cat AND id != :id
     ORDER BY featured DESC, RAND() LIMIT 4",
    [':cat' => $product['category'], ':id' => $pid]
);

// Boosters: viewer count y stock badge
$stock = (int)$product['stock'];
$viewers = $stock > 0 ? max(8, $stock + rand(5, 12)) : rand(15, 30);
$urgentStock = $stock > 0 && $stock <= 5;
$mediumStock = $stock > 5 && $stock <= 12;

// Galería: imagen principal + galería extra
$gallery = Database::all('SELECT url FROM product_images WHERE product_id = :id ORDER BY position ASC LIMIT 4', [':id'=>$pid]);
$mainImg = $product['imagen_principal'] ? asset_url($product['imagen_principal']) : null;

$hasDiscount = $product['precio_antes'] && $product['precio_antes'] > $product['precio_actual'];
$discount = $hasDiscount ? round((1 - ($product['precio_actual']/$product['precio_antes'])) * 100) : 0;

// Fechas estimadas de entrega (3-5 días desde hoy)
$entrega1 = date('d', strtotime('+3 days'));
$entrega2 = date('d', strtotime('+5 days'));
$entregaMes = ucfirst(strftime('%b', strtotime('+5 days')) ?: date('M', strtotime('+5 days')));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title><?= e($product['name']) ?> · <?= e($siteName) ?></title>
  <meta name="description" content="<?= e($product['description_short']) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
  <?= $customHead ?>
  <?php if ($customCss): ?><style><?= $customCss ?></style><?php endif; ?>
  <style>
    *,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
    :root {
      --lime-500:#FFE600; --lime-600:#E5CF00; --lime-50:#FFFDE6; --lime-100:#FFF6B3;
      --black:#0A0A0A; --gray-900:#1A1A1A; --gray-700:#404040; --gray-500:#737373; --gray-300:#B5B5B5;
      --gray-200:#E5E5E5; --gray-100:#F5F5F5; --gray-50:#FAFAFA; --white:#FFF;
      --green:#16A34A; --red:#DC2626; --orange:#F97316; --blue:#2563EB; --purple:#7C3AED;
      --r-sm:6px; --r-md:10px; --r-lg:14px;
      --shadow-sm:0 1px 3px rgba(0,0,0,.06); --shadow-md:0 8px 24px rgba(0,0,0,.08); --shadow-lg:0 24px 48px -12px rgba(0,0,0,.18);
    }
    body { font-family:'Inter',sans-serif; color:var(--gray-900); background:var(--white); -webkit-font-smoothing:antialiased; padding-bottom:90px; }
    a { color:inherit; text-decoration:none; }
    img { display:block; max-width:100%; }

    .top-strip { background:var(--black); color:var(--lime-500); text-align:center; padding:8px 16px; font-size:.8125rem; font-weight:600; letter-spacing:.02em; }

    /* HEADER */
    .header { background:var(--white); border-bottom:1px solid var(--gray-200); position:sticky; top:0; z-index:50; }
    .header-inner { max-width:1280px; margin:0 auto; padding:14px 24px; display:flex; align-items:center; gap:24px; }
    .logo { display:flex; align-items:center; gap:10px; font-family:'Anton',sans-serif; font-size:1.4rem; letter-spacing:.04em; }
    .logo .bar { width:4px; height:24px; background:var(--lime-500); border-radius:2px; }
    .logo .thin { font-weight:400; opacity:.7; }
    .nav-links { display:flex; gap:24px; list-style:none; margin-left:auto; }
    .nav-links a { font-size:.875rem; font-weight:500; color:var(--gray-700); }
    .btn-wsp-top { background:var(--black); color:var(--white); padding:10px 20px; border-radius:999px; font-weight:600; font-size:.875rem; display:inline-flex; align-items:center; gap:8px; }
    .btn-wsp-top .lucide { width:16px; height:16px; }

    .container { max-width:1280px; margin:0 auto; padding:24px; }
    .crumb { font-size:.8125rem; color:var(--gray-500); margin-bottom:18px; }
    .crumb a { color:var(--gray-700); }

    /* PRODUCT MAIN */
    .product-main { display:grid; grid-template-columns:1fr 1fr; gap:48px; align-items:start; margin-bottom:60px; }
    @media(max-width:880px) { .product-main { grid-template-columns:1fr; } }

    /* GALERÍA */
    .gallery .main-img {
      aspect-ratio:1; background:var(--gray-50); border:1px solid var(--gray-200); border-radius:var(--r-lg);
      overflow:hidden; position:relative; display:flex; align-items:center; justify-content:center;
    }
    .gallery .main-img img { width:100%; height:100%; object-fit:cover; }
    .gallery .main-img .icon-fb { color:var(--gray-300); }
    .gallery .main-img .icon-fb .lucide { width:96px; height:96px; }
    .gallery .badges { position:absolute; top:14px; left:14px; right:14px; display:flex; justify-content:space-between; pointer-events:none; }
    .badge-discount { background:var(--red); color:var(--white); padding:6px 14px; border-radius:999px; font-weight:700; font-size:.8125rem; }
    .badge-tag { background:var(--purple); color:var(--white); padding:6px 14px; border-radius:999px; font-weight:700; font-size:.8125rem; text-transform:uppercase; letter-spacing:.04em; }
    .gallery .thumbs { display:flex; gap:10px; margin-top:14px; }
    .gallery .thumbs .thumb { width:74px; height:74px; border-radius:var(--r-sm); overflow:hidden; border:2px solid var(--gray-200); cursor:pointer; }
    .gallery .thumbs .thumb.active { border-color:var(--black); }

    /* INFO PRODUCTO */
    .pinfo .rating-row { display:flex; align-items:center; gap:8px; margin-bottom:10px; font-size:.875rem; }
    .pinfo .rating-row .stars { color:#FBBF24; font-size:1rem; letter-spacing:1px; }
    .pinfo .rating-row a { color:var(--blue); font-weight:600; text-decoration:underline; }
    .pinfo h1 { font-family:'Anton',sans-serif; font-size:2.25rem; font-weight:400; line-height:1.05; letter-spacing:.01em; margin-bottom:14px; display:flex; align-items:flex-start; gap:8px; flex-wrap:wrap; }
    .pinfo h1 .check {
      display:inline-flex; align-items:center; justify-content:center;
      width:22px; height:22px; border-radius:50%; background:var(--blue); color:var(--white);
      flex-shrink:0; margin-top:8px;
    }
    .pinfo h1 .check .lucide { width:14px; height:14px; stroke-width:3; }
    .pinfo h1 small { font-size:1.1rem; color:var(--gray-500); font-family:'Inter'; font-weight:500; }

    .quote-reviews { display:flex; flex-direction:column; gap:6px; margin-bottom:14px; }
    .quote-reviews div { display:flex; align-items:center; gap:8px; font-size:.875rem; color:var(--gray-700); }
    .quote-reviews .stars-mini { color:#FBBF24; font-size:.75rem; }

    /* VIEWERS */
    .viewers {
      display:inline-flex; align-items:center; gap:8px; background:var(--lime-50); padding:8px 14px;
      border-radius:999px; margin-bottom:14px; font-size:.875rem; color:var(--gray-900); font-weight:600;
    }
    .viewers .dot { width:8px; height:8px; border-radius:50%; background:var(--red); animation:pulse 1.4s infinite; }
    @keyframes pulse { 0%,100%{opacity:1;transform:scale(1);} 50%{opacity:.4;transform:scale(1.3);} }

    /* SHIPPING CARD */
    .shipping-card {
      display:flex; align-items:center; gap:14px; padding:14px 18px;
      border:1px solid var(--lime-500); border-radius:var(--r-md); background:var(--lime-50);
      margin-bottom:18px;
    }
    .shipping-card .ic {
      width:48px; height:48px; padding:0;
      border-radius:var(--r-sm); display:flex;
      align-items:center; justify-content:center;
      background:transparent; flex-shrink:0;
      overflow:hidden;
    }
    .shipping-card .ic svg { width:100%; height:100%; display:block; border-radius:var(--r-sm); }
    .shipping-card strong { display:block; font-size:.9375rem; }
    .shipping-card span { font-size:.8125rem; color:var(--gray-700); }
    .shipping-card b { color:var(--black); }

    /* VARIANTES */
    .variants-block {
      border:1.5px solid var(--gray-200); border-radius:var(--r-md);
      padding:0; margin-bottom:18px; overflow:hidden;
    }
    .variants-head {
      display:flex; align-items:center; justify-content:center; gap:10px;
      padding:12px 14px; border-bottom:1px solid var(--gray-200); position:relative;
    }
    .variants-head::before, .variants-head::after {
      content:''; flex:1; height:1px; background:var(--gray-300);
    }
    .variants-head strong { font-size:.875rem; font-weight:700; }
    .variants-head .sub { font-size:.75rem; color:var(--gray-500); display:block; text-align:center; padding-bottom:8px; }
    .variant-option {
      display:flex; align-items:center; gap:14px; padding:14px 16px;
      cursor:pointer; transition:background .12s; border-bottom:1px solid var(--gray-100);
      position:relative;
    }
    .variant-option:last-child { border-bottom:0; }
    .variant-option:hover { background:var(--gray-50); }
    .variant-option .radio {
      width:20px; height:20px; border:2px solid var(--gray-300); border-radius:50%;
      flex-shrink:0; display:flex; align-items:center; justify-content:center;
      transition:all .12s;
    }
    .variant-option.selected .radio { border-color:#2563EB; background:#2563EB; }
    .variant-option.selected .radio::after {
      content:''; width:8px; height:8px; background:var(--white); border-radius:50%;
    }
    .variant-option.selected { background:#EFF6FF; border-left:3px solid #2563EB; padding-left:13px; }
    .variant-option .info { flex:1; }
    .variant-option .info strong { display:block; font-size:.9375rem; font-weight:700; }
    .variant-option .info .badges { display:flex; gap:6px; margin-top:4px; flex-wrap:wrap; }
    .variant-option .badge-best {
      display:inline-flex; align-items:center; gap:4px; background:#2563EB; color:var(--white);
      padding:2px 8px; border-radius:999px; font-size:.625rem; font-weight:700; text-transform:uppercase; letter-spacing:.04em;
    }
    .variant-option .badge-free {
      display:inline-flex; align-items:center; gap:4px; background:var(--lime-50); color:var(--lime-700);
      padding:2px 8px; border-radius:999px; font-size:.625rem; font-weight:700; text-transform:uppercase; letter-spacing:.04em;
    }
    .variant-option .price-col { text-align:right; flex-shrink:0; }
    .variant-option .price-col .price-now { font-size:1rem; font-weight:800; color:var(--black); }
    .variant-option .price-col .price-was { font-size:.75rem; color:var(--gray-400); text-decoration:line-through; display:block; }

    /* DROPDOWN NATIVO (cuando hay muchas opciones) */
    .variant-select-wrap {
      padding:14px 16px; background:var(--white);
    }
    .variant-select-label {
      display:block; font-size:.75rem; font-weight:700; text-transform:uppercase;
      letter-spacing:.06em; color:var(--gray-500); margin-bottom:8px;
    }
    .variant-select {
      width:100%; padding:14px 44px 14px 16px;
      border:2px solid var(--gray-200); border-radius:10px;
      background:var(--white) url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23111' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>") no-repeat right 14px center;
      font-size:.9375rem; font-weight:600; color:var(--gray-900);
      appearance:none; -webkit-appearance:none; cursor:pointer;
      transition:border-color .15s, box-shadow .15s;
    }
    .variant-select:hover { border-color:var(--gray-400); }
    .variant-select:focus { border-color:#2563EB; outline:none; box-shadow:0 0 0 3px rgba(37,99,235,.15); }
    .variant-select option { font-size:.9375rem; padding:8px; }

    /* PRECIO */
    .price-block { display:flex; align-items:baseline; gap:12px; margin-bottom:6px; flex-wrap:wrap; }
    .price-now { font-family:'Anton',sans-serif; font-size:2.75rem; font-weight:400; line-height:1; letter-spacing:.01em; }
    .price-was { font-size:1.125rem; color:var(--gray-400); text-decoration:line-through; font-weight:600; }
    .price-info { font-size:.8125rem; color:var(--gray-500); margin-bottom:18px; }
    .price-info a { color:var(--gray-700); text-decoration:underline; }

    /* STOCK BAR */
    .stock-bar { margin:18px 0; padding:14px; border:1px solid var(--gray-200); border-radius:var(--r-md); background:var(--white); }
    .stock-bar .label { display:flex; align-items:center; gap:8px; margin-bottom:8px; font-size:.875rem; font-weight:600; }
    .stock-bar .label .icon { width:18px; height:18px; background:var(--green); border-radius:50%; display:flex; align-items:center; justify-content:center; color:var(--white); flex-shrink:0; }
    .stock-bar .label .icon .lucide { width:11px; height:11px; stroke-width:3; }
    .stock-bar .label.low .icon { background:var(--red); }
    .stock-bar .qty { background:var(--gray-900); color:var(--lime-500); font-weight:800; padding:2px 10px; border-radius:999px; font-size:.75rem; }
    .stock-bar .progress { height:6px; background:var(--gray-100); border-radius:99px; overflow:hidden; }
    .stock-bar .progress .fill { height:100%; background:linear-gradient(90deg, var(--green), #4ADE80); }
    .stock-bar.low .progress .fill { background:linear-gradient(90deg, var(--red), #F87171); }

    /* CTA BUTTONS */
    .cta-row { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:14px; }
    @media(max-width:480px) { .cta-row { grid-template-columns:1fr; } }
    .btn-cta {
      padding:16px; font-weight:700; font-size:.9375rem; text-align:center;
      border-radius:var(--r-md); display:inline-flex; align-items:center; justify-content:center; gap:8px;
      cursor:pointer; border:0; font-family:inherit; transition:transform .15s, box-shadow .15s;
    }
    .btn-cta:hover { transform:translateY(-2px); box-shadow:var(--shadow-md); }
    .btn-cta.wsp { background:#25D366; color:var(--white); }
    .btn-cta.contact { background:var(--black); color:var(--lime-500); }
    .btn-cta .lucide { width:18px; height:18px; }

    /* PAGOS */
    .payments { display:flex; align-items:center; gap:6px; margin-bottom:14px; flex-wrap:wrap; }
    .payment-method { padding:6px 14px; background:var(--white); border:1px solid var(--gray-200); border-radius:var(--r-sm); font-size:.6875rem; font-weight:700; }

    /* TRUST BADGES */
    .trust-badges { display:grid; grid-template-columns:repeat(auto-fit, minmax(140px,1fr)); gap:14px; padding:18px 0; border-top:1px solid var(--gray-200); }
    .trust { text-align:center; }
    .trust .ic { width:36px; height:36px; margin:0 auto 6px; display:flex; align-items:center; justify-content:center; background:var(--lime-50); border-radius:50%; color:var(--lime-700); }
    .trust .ic .lucide { width:18px; height:18px; }
    .trust strong { display:block; font-size:.8125rem; font-weight:700; }
    .trust span { font-size:.6875rem; color:var(--gray-500); }

    /* TABS DESCRIPCIÓN */
    .desc-section { margin:60px 0; }
    .desc-section h2 { font-family:'Anton',sans-serif; font-size:1.75rem; font-weight:400; margin-bottom:16px; letter-spacing:.02em; }
    .specs { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:10px; margin-top:18px; }
    .spec { padding:14px; background:var(--gray-50); border-radius:var(--r-md); display:flex; align-items:center; gap:10px; }
    .spec .ic { color:var(--lime-700); }
    .spec strong { display:block; font-size:.8125rem; }
    .spec span { font-size:.75rem; color:var(--gray-500); }

    /* REVIEWS */
    .reviews-section { background:var(--gray-50); padding:48px 24px; margin:0 -24px; border-radius:var(--r-lg); }
    .reviews-head { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:16px; }
    .reviews-summary { display:flex; align-items:center; gap:18px; }
    .summary-num { font-family:'Anton',sans-serif; font-size:3.5rem; font-weight:400; line-height:1; }
    .summary-stars { color:#FBBF24; font-size:1.25rem; letter-spacing:2px; }
    .summary-count { font-size:.875rem; color:var(--gray-700); margin-top:4px; }
    .reviews-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(290px,1fr)); gap:14px; }
    .review-card { background:var(--white); padding:18px; border-radius:var(--r-md); border:1px solid var(--gray-200); }
    .review-head { display:flex; justify-content:space-between; margin-bottom:10px; }
    .review-author { font-weight:700; font-size:.9375rem; }
    .review-date { font-size:.75rem; color:var(--gray-500); }
    .review-stars { color:#FBBF24; font-size:.875rem; letter-spacing:1px; margin-bottom:8px; }
    .verified { display:inline-flex; align-items:center; gap:4px; font-size:.6875rem; color:var(--green); font-weight:700; margin-bottom:8px; }
    .verified .lucide { width:11px; height:11px; }
    .review-title { font-weight:700; font-size:.9375rem; margin-bottom:6px; }
    .review-comment { font-size:.875rem; color:var(--gray-700); line-height:1.55; }
    .review-foot { display:flex; justify-content:space-between; align-items:center; margin-top:12px; padding-top:12px; border-top:1px solid var(--gray-100); }
    .review-foot .helpful { font-size:.75rem; color:var(--gray-500); }
    .review-foot .helpful span { color:var(--gray-700); font-weight:600; }

    /* RELATED */
    .related-section { margin:60px 0 40px; }
    .related-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:18px; }
    .related-card { display:block; background:var(--white); border:1px solid var(--gray-200); border-radius:var(--r-md); overflow:hidden; transition:transform .15s; }
    .related-card:hover { transform:translateY(-3px); border-color:var(--lime-500); }
    .related-card .img { aspect-ratio:1; background:var(--gray-50); display:flex; align-items:center; justify-content:center; }
    .related-card .img img { width:100%; height:100%; object-fit:cover; }
    .related-card .info { padding:12px; }
    .related-card h4 { font-size:.875rem; font-weight:600; margin-bottom:6px; line-height:1.3; min-height:36px; }
    .related-card .p { font-size:.875rem; color:var(--gray-700); }
    .related-card .p strong { font-weight:800; color:var(--black); }

    /* STICKY BAR FOOTER */
    .sticky-bar {
      position:fixed; bottom:0; left:0; right:0; background:var(--black); color:var(--white);
      padding:12px 24px; display:none; align-items:center; gap:14px; z-index:40;
      border-top:2px solid var(--lime-500); transform:translateY(100%); transition:transform .3s;
    }
    .sticky-bar.visible { display:flex; transform:translateY(0); }
    .sticky-bar .img-mini { width:46px; height:46px; background:var(--gray-900); border-radius:var(--r-sm); overflow:hidden; flex-shrink:0; }
    .sticky-bar .img-mini img { width:100%; height:100%; object-fit:cover; }
    .sticky-bar .name { flex:1; font-size:.875rem; font-weight:600; line-height:1.2; }
    .sticky-bar .name small { display:block; color:var(--gray-300); font-weight:400; font-size:.75rem; }
    .sticky-bar .price { font-family:'Anton',sans-serif; font-size:1.4rem; color:var(--lime-500); }
    .sticky-bar .btn-cta { padding:10px 18px; font-size:.875rem; }

    /* TOAST RECENT BUYERS */
    .toast {
      position:fixed; bottom:100px; left:18px; max-width:300px; z-index:35;
      background:var(--white); border:1px solid var(--gray-200); border-radius:var(--r-md); box-shadow:var(--shadow-lg);
      padding:12px; display:flex; gap:10px; transform:translateX(-120%); transition:transform .4s cubic-bezier(.4,0,.2,1);
    }
    .toast.visible { transform:translateX(0); }
    .toast .avatar { width:42px; height:42px; border-radius:50%; background:linear-gradient(135deg, var(--lime-100), var(--lime-500)); display:flex; align-items:center; justify-content:center; font-weight:800; flex-shrink:0; }
    .toast .info { flex:1; font-size:.75rem; line-height:1.35; }
    .toast .info strong { display:block; font-size:.8125rem; font-weight:700; }
    .toast .info .product-line { color:var(--gray-700); font-weight:600; margin-top:2px; }
    .toast .info .meta { color:var(--gray-500); margin-top:4px; }
    .toast .check { color:var(--green); flex-shrink:0; align-self:center; }
    .toast .close { position:absolute; top:6px; right:6px; cursor:pointer; opacity:.5; font-size:.875rem; }

    /* MODAL POP-UP (formulario tipo EasySell) */
    .modal-overlay {
      position:fixed; inset:0; background:rgba(0,0,0,.6); z-index:100; display:none; align-items:flex-start; justify-content:center;
      padding:24px; overflow-y:auto;
    }
    .modal-overlay.visible { display:flex; }
    .modal {
      background:var(--white); max-width:480px; width:100%; border-radius:var(--r-lg); padding:28px;
      box-shadow:var(--shadow-lg); position:relative; margin:24px auto;
    }
    .modal h2 { font-family:'Anton',sans-serif; font-size:1.5rem; font-weight:400; letter-spacing:.02em; margin-bottom:6px; }
    .modal .sub { font-size:.875rem; color:var(--gray-500); margin-bottom:20px; }
    .modal .summary { background:var(--gray-50); padding:12px; border-radius:var(--r-sm); margin-bottom:18px; display:flex; align-items:center; gap:12px; }
    .modal .summary img { width:54px; height:54px; border-radius:var(--r-sm); object-fit:cover; }
    .modal .summary strong { display:block; font-weight:700; font-size:.875rem; }
    .modal .summary .price { color:var(--lime-700); font-weight:800; }
    .modal .field { margin-bottom:14px; }
    .modal .field label { display:block; font-size:.8125rem; font-weight:600; margin-bottom:4px; }
    .modal .field input, .modal .field textarea, .modal .field select {
      width:100%; padding:12px 14px; border:1.5px solid var(--gray-200); border-radius:var(--r-sm);
      font-family:inherit; font-size:.9375rem;
    }
    .modal .field input:focus, .modal .field textarea:focus { outline:none; border-color:var(--black); }
    .modal .submit-btn {
      width:100%; padding:16px; background:var(--black); color:var(--lime-500); font-weight:800; font-size:1rem;
      border:0; border-radius:var(--r-md); cursor:pointer; margin-top:6px; display:flex; align-items:center; justify-content:center; gap:8px;
    }
    .modal .submit-btn:hover { background:var(--gray-900); }
    .modal .modal-close { position:absolute; top:12px; right:14px; width:32px; height:32px; background:var(--gray-100); border:0; border-radius:50%; cursor:pointer; font-size:1.25rem; }
    .modal .row-2 { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
    .modal-success { text-align:center; padding:20px 0; }
    .modal-success .check-big { width:60px; height:60px; margin:0 auto 16px; background:var(--green); border-radius:50%; color:var(--white); display:flex; align-items:center; justify-content:center; }
    .modal-success .check-big .lucide { width:32px; height:32px; stroke-width:3; }
    .modal-success h3 { font-family:'Anton',sans-serif; font-size:1.5rem; font-weight:400; margin-bottom:8px; }
    .modal-success p { font-size:.875rem; color:var(--gray-700); }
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
    </ul>
    <a href="<?= e($wspLink) ?>" target="_blank" rel="noopener" class="btn-wsp-top">
      <i data-lucide="message-circle"></i> WhatsApp
    </a>
  </div>
</header>

<div class="container">
  <div class="crumb"><a href="index.php">Inicio</a> › <a href="productos.php">Catálogo</a> › <a href="productos.php?cat=<?= e($product['category']) ?>"><?= e($catLabel) ?></a> › <?= e($product['name']) ?></div>

  <div class="product-main">

    <!-- GALERÍA -->
    <div class="gallery">
      <div class="main-img" id="mainImg">
        <?php if ($mainImg): ?>
          <img id="mainImgEl" src="<?= e($mainImg) ?>" alt="<?= e($product['name']) ?>">
        <?php else: ?>
          <div class="icon-fb"><i data-lucide="<?= e($product['icon']) ?>"></i></div>
        <?php endif; ?>
        <div class="badges">
          <?php if ($hasDiscount): ?><span class="badge-discount">-<?= $discount ?>%</span><?php else: ?><span></span><?php endif; ?>
          <?php if ($product['tag']): ?><span class="badge-tag"><?= e($product['tag']) ?></span><?php endif; ?>
        </div>
      </div>
      <?php if ($gallery): ?>
        <div class="thumbs">
          <div class="thumb active" onclick="document.getElementById('mainImgEl').src='<?= e($mainImg) ?>'"><img src="<?= e($mainImg) ?>" alt=""></div>
          <?php foreach ($gallery as $g): ?>
            <div class="thumb" onclick="document.getElementById('mainImgEl').src='<?= e(asset_url($g['url'])) ?>'"><img src="<?= e(asset_url($g['url'])) ?>" alt=""></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- INFO -->
    <div class="pinfo">

      <div class="rating-row">
        <span class="stars"><?= str_repeat('★', round($avgRating)) . str_repeat('☆', 5 - round($avgRating)) ?></span>
        <strong>(<?= number_format($avgRating, 1) ?>/5)</strong> en
        <a href="#reviews">+<?= number_format(rand(800, 2400)) ?> Reseñas</a>
      </div>

      <h1>
        <?= e($product['name']) ?>
        <?php if ($product['variant']): ?><small><?= e($product['variant']) ?></small><?php endif; ?>
        <span class="check" title="Producto verificado"><i data-lucide="check"></i></span>
      </h1>

      <div class="quote-reviews">
        <div><span class="stars-mini">★★★★★</span> "Increíble calidad, llegó tal cual la foto"</div>
        <div><span class="stars-mini">★★★★★</span> "Asesoría top, me ayudaron con todas mis dudas"</div>
        <div><span class="stars-mini">★★★★★</span> "Volvería a comprar sin pensarlo"</div>
      </div>

      <div class="viewers">
        <span class="dot"></span>
        <strong id="viewerCount"><?= $viewers ?></strong> personas están viendo esto!
      </div>

      <div class="shipping-card">
        <div class="ic" title="Envío con Shalom">
          <svg viewBox="0 0 850.39 850.39" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 0h850.39v850.39H0z" fill="#e52421"/>
            <g fill="#fff">
              <path d="M435.06 468.22c101.79-17.68 217-18.75 314.83-.71-99.41-7.66-215.24-6.83-314.83.71zM49.12 450.54L57 437h68.77a22.16 22.16 0 0 0 4.88-.35 20.64 20.64 0 0 0 4-1.51 16.63 16.63 0 0 0 6.55-4.83 9 9 0 0 0 1-1.74 7.75 7.75 0 0 0 .52-4.75 2 2 0 0 0-1.9-1.56H73.83a5.79 5.79 0 0 1-4.55-2.18c-2.51-3.15-4.9-9.7 5.28-19.51 5.79-5.58 12.12-11 19.54-14.28 6.41-2.81 13.07-3.31 20-3.3h77.53l-5.62 12H157c-3.57 0-7.22-.08-10.82-.06a57.63 57.63 0 0 0-10.75.56 18.55 18.55 0 0 0-2.65.73c-5.27 1.89-14.63 5.76-17 10.09A2.4 2.4 0 0 0 118 410l45.29-.12a9.18 9.18 0 0 1 8.87 6.69c1.13 4 .6 9.76-5.67 16.87 0 0-17 17.81-35.09 17.14zM202.07 383.04l-33.08 67.52 46.34-.02 13.92-28.26h36.97l-14.2 28.26h27.86l32.14-67.5h-27.85l-12.19 26.92-37.23-.13 12.72-26.79zM397.87 383.08a8.79 8.79 0 0 0-1.06 0h-59.34l-49.29 67.5h47.15l13.26-19.42 25.31-.16-.27 19.55h25.85l4-58.93c.32-3.61-1.13-7.13-4.78-8.35a4.18 4.18 0 0 0-.83-.19zM375 419.15h-18.11L375 395zM436 383l-7.89 15.75c-4.43 8.83-9.2 17.58-13.35 26.55-2.39 5.18-3 11.57-.2 16.77 2.95 5.39 10 8.43 15.95 8.43h82l5.77-13.5h-17.15q-14.37 0-28.74.07h-4.14a10.43 10.43 0 0 1-7.31-2.94c-2.36-2.35-2.25-5.57-.92-8.44L480.91 383z"/>
              <path d="M633.06 383H579c-35 1.21-50.76 42.19-50.76 42.19-9.51 21.7 12.32 25.31 12.32 25.31h54.24c19.56-1.47 30.67-9.37 30.67-9.37s11.25-7.9 20-30.81S633.06 383 633.06 383zm-18.22 36.88c-2.66 4.83-5.17 9.45-9.74 12.75-4.06 2.94-9 4.2-14 4.63-4.48.39-10.26 1-14.33-1.24-5.47-3-4.44-9.07-1.5-15.12s7.82-12.2 10-15.35c2.24-3.32 5-6.35 8.69-8a32.43 32.43 0 0 1 18.35-2c13.85 2.32 6.76 16.68 2.53 24.37zM636.14 450.54L669.53 383h41.61s8.39 3.28 9.64 12.09c0 0 11.43-11 21.79-12.09h41.61l-33 67.5h-28.26L744 410.9l-38.4 26.43s-7.5 5.18-11.6-1.43l-11.25-25.36-18.75 40z"/>
            </g>
          </svg>
        </div>
        <div>
          <strong>Envío rápido</strong> con <span style="color:#e52421;font-weight:700;">Shalom</span> a todo el Perú.
          <span>Recibe tu producto entre el <b><?= $entrega1 ?></b> y el <b><?= $entrega2 ?> de <?= $entregaMes ?></b>.</span>
        </div>
      </div>

      <?php if ($hasVariants): ?>
        <!-- SELECTOR DE VARIANTES -->
        <?php $useDropdown = count($variants) >= 6; ?>
        <div class="variants-block">
          <div class="variants-head">
            <strong><?= $useDropdown ? 'Elige el producto que necesitas' : 'Elige tu configuración' ?></strong>
          </div>

          <?php if ($useDropdown): ?>
            <!-- DROPDOWN NATIVO (6+ opciones) -->
            <div class="variant-select-wrap">
              <label class="variant-select-label" for="variantSelect">Selecciona una opción</label>
              <select id="variantSelect" class="variant-select" onchange="selectVariantBySelect(this)">
                <?php foreach ($variants as $v):
                  $isSel = $v['id'] === $defaultVariant['id'];
                ?>
                  <option value="<?= (int)$v['id'] ?>"
                          data-variant-id="<?= (int)$v['id'] ?>"
                          data-variant-sku="<?= e($v['sku']) ?>"
                          data-variant-price="<?= e($v['precio_actual']) ?>"
                          data-variant-price-was="<?= e($v['precio_antes'] ?? '') ?>"
                          data-variant-label="<?= e($v['label']) ?>"
                          <?= $isSel ? 'selected' : '' ?>>
                    <?= e($v['label']) ?> — S/ <?= number_format((float)$v['precio_actual'], 2) ?><?= $v['is_bestseller'] ? '  ⭐ Más vendido' : '' ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <p style="font-size:.75rem;color:var(--gray-500);margin-top:8px;">
                <i data-lucide="info" style="width:12px;height:12px;display:inline-block;vertical-align:middle;"></i>
                El precio se actualiza automáticamente según la opción que elijas.
              </p>
            </div>
          <?php else: ?>
            <!-- RADIOS CARD (≤5 opciones) -->
            <span class="sub">Esta oferta es solo por tiempo limitado</span>
            <?php foreach ($variants as $i => $v):
              $isSel = $v['id'] === $defaultVariant['id'];
            ?>
              <div class="variant-option <?= $isSel ? 'selected' : '' ?>"
                   data-variant-id="<?= (int)$v['id'] ?>"
                   data-variant-sku="<?= e($v['sku']) ?>"
                   data-variant-price="<?= e($v['precio_actual']) ?>"
                   data-variant-price-was="<?= e($v['precio_antes'] ?? '') ?>"
                   data-variant-label="<?= e($v['label']) ?>"
                   onclick="selectVariant(this)">
                <span class="radio"></span>
                <div class="info">
                  <strong><?= e($v['label']) ?></strong>
                  <div class="badges">
                    <?php if ($v['is_bestseller']): ?>
                      <span class="badge-best"><i data-lucide="flame" style="width:11px;height:11px;"></i> Más vendido</span>
                    <?php endif; ?>
                    <span class="badge-free">Envío gratis</span>
                  </div>
                </div>
                <div class="price-col">
                  <span class="price-now">S/ <?= number_format((float)$v['precio_actual'], 2) ?></span>
                  <?php if ($v['precio_antes']): ?>
                    <span class="price-was">S/ <?= number_format((float)$v['precio_antes'], 2) ?></span>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="price-block">
        <?php if ($hasVariants): ?>
          <span class="price-now" id="dynamicPrice">S/ <?= number_format((float)$defaultVariant['precio_actual'], 2) ?></span>
          <span class="price-was" id="dynamicPriceWas" style="<?= empty($defaultVariant['precio_antes']) ? 'display:none;' : '' ?>">
            <?= $defaultVariant['precio_antes'] ? 'S/ ' . number_format((float)$defaultVariant['precio_antes'], 2) : '' ?>
          </span>
        <?php elseif ($product['precio_actual']): ?>
          <span class="price-now">S/ <?= number_format($product['precio_actual'], 2) ?></span>
          <?php if ($hasDiscount): ?>
            <span class="price-was">S/ <?= number_format($product['precio_antes'], 2) ?></span>
          <?php endif; ?>
        <?php else: ?>
          <span class="price-now" style="font-size:1.5rem;">Solicitar precio</span>
        <?php endif; ?>
      </div>
      <p class="price-info">
        Los <a href="#shipping">gastos de envío</a> se calculan al confirmar pedido.
        <?php if ($product['precio_unitario']): ?> · Unidad: <?= e($product['precio_unitario']) ?><?php endif; ?>
      </p>

      <!-- STOCK BAR -->
      <div class="stock-bar <?= $urgentStock ? 'low' : '' ?>">
        <div class="label <?= $urgentStock ? 'low' : '' ?>">
          <span class="icon"><i data-lucide="check"></i></span>
          <?php if ($urgentStock): ?>
            <strong style="color:var(--red);">¡Últimas <?= $stock ?> unidades!</strong>
          <?php elseif ($mediumStock): ?>
            <strong>Quedan</strong> <span class="qty"><?= $stock ?></span>
            <span style="margin-left:6px;color:var(--gray-700);">unidades</span>
          <?php else: ?>
            <span class="qty"><?= $stock ?></span>
            <span style="margin-left:6px;">¡Los artículos están en stock!</span>
          <?php endif; ?>
        </div>
        <div class="progress">
          <div class="fill" style="width:<?= max(8, min(100, $stock * 4)) ?>%;"></div>
        </div>
      </div>

      <!-- CTA -->
      <div class="cta-row">
        <a href="<?= e($wspLink) ?>" target="_blank" rel="noopener" class="btn-cta wsp">
          <i data-lucide="message-circle"></i> Comprar por WhatsApp
        </a>
        <button onclick="openModal()" class="btn-cta contact">
          <i data-lucide="zap"></i> Quiero que me contacten
        </button>
      </div>

      <div class="payments">
        <span style="font-size:.75rem;color:var(--gray-500);font-weight:600;margin-right:6px;">Métodos de pago:</span>
        <span class="payment-method">Visa</span>
        <span class="payment-method">Mastercard</span>
        <span class="payment-method">Yape</span>
        <span class="payment-method">Plin</span>
        <span class="payment-method">Transferencia</span>
      </div>

      <!-- TRUST BADGES -->
      <div class="trust-badges">
        <div class="trust">
          <div class="ic"><i data-lucide="package"></i></div>
          <strong>Envío Rápido</strong><span>A todo el Perú</span>
        </div>
        <div class="trust">
          <div class="ic"><i data-lucide="shield-check"></i></div>
          <strong>Garantía</strong><span>30 días</span>
        </div>
        <div class="trust">
          <div class="ic"><i data-lucide="message-circle"></i></div>
          <strong>Atención 24/7</strong><span>Por WhatsApp</span>
        </div>
        <div class="trust">
          <div class="ic"><i data-lucide="credit-card"></i></div>
          <strong>Pago seguro</strong><span>Yape, Plin, tarjeta</span>
        </div>
      </div>

    </div>
  </div>

  <!-- DESCRIPCIÓN + SPECS -->
  <?php if ($product['description_long'] || $product['materiales']): ?>
  <section class="desc-section">
    <h2>Descripción</h2>
    <p style="font-size:1rem;line-height:1.7;color:var(--gray-700);"><?= nl2br(e($product['description_long'] ?: $product['description_short'])) ?></p>

    <div class="specs">
      <?php if ($product['largo_cm']): ?>
        <div class="spec"><span class="ic"><i data-lucide="ruler"></i></span><div><strong><?= rtrim(rtrim($product['largo_cm'],'0'),'.') ?>×<?= rtrim(rtrim($product['ancho_cm'],'0'),'.') ?>×<?= rtrim(rtrim($product['alto_cm'],'0'),'.') ?> cm</strong><span>Dimensiones</span></div></div>
      <?php endif; ?>
      <?php if ($product['peso_kg']): ?>
        <div class="spec"><span class="ic"><i data-lucide="weight"></i></span><div><strong><?= rtrim(rtrim($product['peso_kg'],'0'),'.') ?> kg</strong><span>Peso del producto</span></div></div>
      <?php endif; ?>
      <?php if ($product['resistencia_kg']): ?>
        <div class="spec"><span class="ic"><i data-lucide="shield"></i></span><div><strong><?= (int)$product['resistencia_kg'] ?> kg</strong><span>Resistencia máxima</span></div></div>
      <?php endif; ?>
      <?php if ($product['materiales']): ?>
        <div class="spec"><span class="ic"><i data-lucide="layers"></i></span><div><strong style="line-height:1.3;"><?= e($product['materiales']) ?></strong><span>Materiales</span></div></div>
      <?php endif; ?>
      <?php if ($product['tiempo_entrega']): ?>
        <div class="spec"><span class="ic"><i data-lucide="truck"></i></span><div><strong><?= e($product['tiempo_entrega']) ?></strong><span>Entrega</span></div></div>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- REVIEWS -->
  <section class="reviews-section" id="reviews">
    <div class="reviews-head">
      <div class="reviews-summary">
        <div class="summary-num"><?= number_format($avgRating, 1) ?></div>
        <div>
          <div class="summary-stars"><?= str_repeat('★', round($avgRating)) . str_repeat('☆', 5 - round($avgRating)) ?></div>
          <div class="summary-count">Basado en <?= count($reviews) ?> reseñas verificadas</div>
        </div>
      </div>
      <a href="<?= e($wspLink) ?>" target="_blank" class="btn-cta wsp" style="padding:10px 20px;font-size:.8125rem;"><i data-lucide="edit-3"></i> Dejar reseña</a>
    </div>

    <div class="reviews-grid">
      <?php foreach ($reviews as $r): ?>
        <div class="review-card">
          <div class="review-head">
            <span class="review-author"><?= e($r['author']) ?></span>
            <span class="review-date"><?= strtoupper(date('d M Y', strtotime($r['created_at']))) ?></span>
          </div>
          <div class="review-stars"><?= str_repeat('★', (int)$r['rating']) . str_repeat('☆', 5 - (int)$r['rating']) ?></div>
          <?php if ($r['verified']): ?><span class="verified"><i data-lucide="check-circle-2"></i> Comprador verificado</span><?php endif; ?>
          <?php if ($r['title']): ?><div class="review-title"><?= e($r['title']) ?></div><?php endif; ?>
          <p class="review-comment"><?= e($r['comment']) ?></p>
          <div class="review-foot">
            <span class="helpful">¿Te fue útil? 👍 <span><?= (int)$r['helpful'] ?></span> 👎 <span><?= (int)$r['not_helpful'] ?></span></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- RELACIONADOS -->
  <?php if ($related): ?>
  <section class="related-section">
    <h2 style="font-family:'Anton',sans-serif;font-size:1.75rem;font-weight:400;margin-bottom:18px;letter-spacing:.02em;">También te puede interesar</h2>
    <div class="related-grid">
      <?php foreach ($related as $r): ?>
        <a href="producto.php?slug=<?= e($r['slug']) ?>" class="related-card">
          <div class="img">
            <?php if ($r['imagen_principal']): ?>
              <img src="<?= e(asset_url($r['imagen_principal'])) ?>" alt="<?= e($r['name']) ?>" loading="lazy">
            <?php else: ?>
              <i data-lucide="<?= e($r['icon']) ?>" style="width:48px;height:48px;color:var(--gray-300);"></i>
            <?php endif; ?>
          </div>
          <div class="info">
            <h4><?= e($r['name']) ?></h4>
            <p class="p"><?php if ($r['precio_actual']): ?>A partir de <strong>S/ <?= number_format($r['precio_actual'], 2) ?></strong><?php else: ?>Solicitar precio<?php endif; ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

</div>

<!-- STICKY BAR FOOTER -->
<div class="sticky-bar" id="stickyBar">
  <?php if ($mainImg): ?>
    <div class="img-mini"><img src="<?= e($mainImg) ?>" alt=""></div>
  <?php endif; ?>
  <div class="name">
    <?= e($product['name']) ?>
    <small><?= e($catLabel) ?></small>
  </div>
  <?php if ($product['precio_actual']): ?>
    <span class="price">S/ <?= number_format($product['precio_actual'], 0) ?></span>
  <?php endif; ?>
  <a href="<?= e($wspLink) ?>" target="_blank" class="btn-cta wsp"><i data-lucide="message-circle"></i> Comprar</a>
</div>

<!-- TOAST RECENT BUYERS -->
<div class="toast" id="toast">
  <div class="avatar" id="toastAvatar">A</div>
  <div class="info">
    <strong id="toastName"></strong>
    <div style="color:var(--green);font-size:.6875rem;font-weight:600;">acaba de comprar</div>
    <div class="product-line" id="toastProduct"></div>
    <div class="meta" id="toastMeta"></div>
  </div>
  <span class="check"><i data-lucide="check-circle-2" style="width:16px;height:16px;"></i></span>
  <span class="close" onclick="document.getElementById('toast').classList.remove('visible')">×</span>
</div>

<!-- MODAL POP-UP -->
<div class="modal-overlay" id="modal">
  <div class="modal">
    <button class="modal-close" onclick="closeModal()">×</button>
    <div id="modalForm">
      <h2>Te contactamos</h2>
      <p class="sub">Llena estos datos y te llamamos en menos de 1 hora hábil.</p>

      <div class="summary">
        <?php if ($mainImg): ?><img src="<?= e($mainImg) ?>" alt=""><?php endif; ?>
        <div>
          <strong><?= e($product['name']) ?></strong>
          <?php if ($product['precio_actual']): ?>
            <span class="price">S/ <?= number_format($product['precio_actual'], 2) ?></span>
          <?php endif; ?>
        </div>
      </div>

      <form id="contactForm" onsubmit="submitForm(event)">
        <input type="hidden" name="path" value="b2c">
        <input type="hidden" name="producto_interesado" value="<?= e($product['name']) ?> (<?= e($product['sku'] ?: '#' . $pid) ?>)">

        <div class="row-2">
          <div class="field">
            <label>Nombre *</label>
            <input type="text" name="nombre" required maxlength="80">
          </div>
          <div class="field">
            <label>Apellido</label>
            <input type="text" name="apellido" maxlength="80">
          </div>
        </div>

        <div class="field">
          <label>Teléfono / WhatsApp *</label>
          <input type="tel" name="telefono" required placeholder="+51 9XX XXX XXX">
        </div>

        <div class="field">
          <label>Email *</label>
          <input type="email" name="email" required placeholder="tu@email.com">
        </div>

        <div class="field">
          <label>Distrito / Ciudad</label>
          <input type="text" name="distrito" maxlength="100" placeholder="Ej. Miraflores, Lima">
        </div>

        <div class="field">
          <label>Mensaje (opcional)</label>
          <textarea name="mensaje" rows="2" placeholder="¿Alguna pregunta o requerimiento especial?"></textarea>
        </div>

        <button type="submit" class="submit-btn">
          <i data-lucide="send"></i> Enviar y esperar mi llamada
        </button>
      </form>
    </div>
    <div id="modalSuccess" class="modal-success" style="display:none;">
      <div class="check-big"><i data-lucide="check"></i></div>
      <h3>¡Recibido!</h3>
      <p>Te llamaremos en menos de 1 hora hábil. Mientras tanto puedes escribirnos directo al WhatsApp:</p>
      <a href="<?= e($wspLink) ?>" target="_blank" class="btn-cta wsp" style="margin-top:18px;display:inline-flex;">
        <i data-lucide="message-circle"></i> Abrir WhatsApp
      </a>
    </div>
  </div>
</div>

<?= $customBody ?>
<script>
  // Lucide
  lucide.createIcons();

  // ===== VARIANTES =====
  const PRODUCT_BASE = <?= json_encode([
      'name' => $product['name'],
      'sku'  => $product['sku'] ?: '#'.$pid,
      'wspBase' => 'https://wa.me/' . $wspNumber . '?text=',
  ], JSON_UNESCAPED_UNICODE) ?>;
  let currentVariant = <?= $hasVariants ? json_encode($defaultVariant, JSON_UNESCAPED_UNICODE) : 'null' ?>;

  function selectVariant(el) {
    // Marcar visualmente
    document.querySelectorAll('.variant-option').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');

    // Actualizar precio dinámico
    const price = parseFloat(el.dataset.variantPrice);
    const priceEl = document.getElementById('dynamicPrice');
    if (priceEl) priceEl.textContent = 'S/ ' + price.toFixed(2);

    // Actualizar currentVariant
    currentVariant = {
      id: el.dataset.variantId,
      sku: el.dataset.variantSku,
      label: el.dataset.variantLabel,
      precio_actual: price
    };

    // Actualizar precio del sticky bar
    const stickyPrice = document.querySelector('.sticky-bar .price');
    if (stickyPrice) stickyPrice.textContent = 'S/ ' + Math.round(price);

    // Actualizar links de WhatsApp con la variante elegida
    const wspMsg = `Hola Eiso Sport, vengo de la web. Estoy interesado en: ${PRODUCT_BASE.name} — ${currentVariant.label} (${currentVariant.sku})`;
    const wspUrl = PRODUCT_BASE.wspBase + encodeURIComponent(wspMsg);
    document.querySelectorAll('a.btn-cta.wsp, .sticky-bar a.btn-cta').forEach(a => {
      if (a.href.includes('wa.me')) a.href = wspUrl;
    });

    // Actualizar input hidden del modal
    const hiddenInput = document.querySelector('input[name="producto_interesado"]');
    if (hiddenInput) hiddenInput.value = `${PRODUCT_BASE.name} — ${currentVariant.label} (${currentVariant.sku})`;

    // Actualizar precio anterior tachado
    const priceWasEl = document.getElementById('dynamicPriceWas');
    if (priceWasEl) {
      const pw = parseFloat(el.dataset.variantPriceWas);
      if (pw && pw > price) {
        priceWasEl.textContent = 'S/ ' + pw.toFixed(2);
        priceWasEl.style.display = '';
      } else {
        priceWasEl.style.display = 'none';
      }
    }
  }

  // Versión para el <select> dropdown
  function selectVariantBySelect(selectEl) {
    const opt = selectEl.selectedOptions[0];
    if (!opt) return;
    // Reusar la lógica de selectVariant pasando el option como "el" simulado
    const fakeEl = {
      classList: { add: () => {}, remove: () => {} },
      dataset: {
        variantId: opt.dataset.variantId,
        variantSku: opt.dataset.variantSku,
        variantPrice: opt.dataset.variantPrice,
        variantPriceWas: opt.dataset.variantPriceWas,
        variantLabel: opt.dataset.variantLabel,
      }
    };
    selectVariant(fakeEl);
  }

  // Sticky bar al scrollear
  const stickyBar = document.getElementById('stickyBar');
  let lastY = 0;
  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    if (y > 600) stickyBar.classList.add('visible');
    else stickyBar.classList.remove('visible');
    lastY = y;
  });

  // Viewer count: variar cada 8 segundos +/- 2
  const viewerEl = document.getElementById('viewerCount');
  setInterval(() => {
    const cur = parseInt(viewerEl.textContent);
    const delta = Math.floor(Math.random() * 5) - 2;
    const next = Math.max(8, cur + delta);
    viewerEl.textContent = next;
  }, 8000);

  // Toast de compradores recientes
  const BUYERS = <?= json_encode($buyers, JSON_UNESCAPED_UNICODE) ?>;
  let buyerIdx = 0;
  function showNextToast() {
    if (!BUYERS.length) return;
    const b = BUYERS[buyerIdx % BUYERS.length];
    buyerIdx++;
    document.getElementById('toastName').textContent = b.nombre;
    document.getElementById('toastProduct').textContent = b.producto;
    document.getElementById('toastMeta').textContent = `hace ${b.tiempo_min} min · ${b.ciudad}`;
    document.getElementById('toastAvatar').textContent = b.nombre.charAt(0);
    const t = document.getElementById('toast');
    t.classList.add('visible');
    setTimeout(() => t.classList.remove('visible'), 5500);
  }
  // Mostrar el primero a los 4 segundos, después cada 18 seg
  setTimeout(() => { showNextToast(); setInterval(showNextToast, 18000); }, 4000);

  // Modal
  function openModal() {
    document.getElementById('modal').classList.add('visible');
    document.body.style.overflow = 'hidden';
    lucide.createIcons();
  }
  function closeModal() {
    document.getElementById('modal').classList.remove('visible');
    document.body.style.overflow = '';
  }
  document.getElementById('modal').addEventListener('click', e => {
    if (e.target.id === 'modal') closeModal();
  });

  // Submit form via fetch a /api/lead.php
  function submitForm(e) {
    e.preventDefault();
    const form = e.target;
    const fd = new FormData(form);
    const data = Object.fromEntries(fd.entries());
    if (data.apellido) data.nombre = data.nombre + ' ' + data.apellido;
    delete data.apellido;
    fetch('api/lead.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify(data),
    }).then(r => r.json()).then(res => {
      if (res.ok) {
        document.getElementById('modalForm').style.display = 'none';
        document.getElementById('modalSuccess').style.display = 'block';
        lucide.createIcons();
      } else {
        alert('Error: ' + (res.msg || 'No se pudo enviar. Inténtalo de nuevo.'));
      }
    }).catch(() => alert('Error de conexión. Por favor inténtalo de nuevo.'));
  }
</script>
</body>
</html>
