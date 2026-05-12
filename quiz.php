<?php
require __DIR__ . '/includes/bootstrap.php';

$siteName    = setting('site_name', 'Eiso Sport');
$logoUrl     = trim((string) setting('logo_url'));
$faviconUrl  = trim((string) setting('favicon_url'));
$ga          = trim((string) setting('ga_tracking_id'));
$pixel       = trim((string) setting('fb_pixel_id'));
$customCss   = trim((string) setting('custom_css'));
$customHead  = trim((string) setting('custom_head_html'));
$customBody  = trim((string) setting('custom_body_html'));
$calendlyUrl = trim((string) setting('calendly_url'));
$wspMessage  = (string) setting('whatsapp_message_default', 'Hola Eiso Sport, vi su web y me gustaría más información.');
$wspLink     = whatsapp_link($wspMessage);

// Cargar productos reales con sus goals y business_types
$productsRaw = Database::all(
    "SELECT id, sku, slug, name, variant, description_short, category, audience,
            espacio_categoria, precio_categoria, precio_actual, precio_antes, precio_unitario,
            tag, icon, imagen_principal
     FROM products
     WHERE active = 1
     ORDER BY featured DESC, position ASC"
);
$pgoals = Database::all('SELECT product_id, goal FROM product_goals');
$pbiz   = Database::all('SELECT product_id, business_type FROM product_business_types');
$goalsByPid = []; foreach ($pgoals as $g) { $goalsByPid[$g['product_id']][] = $g['goal']; }
$bizByPid   = []; foreach ($pbiz as $b)   { $bizByPid[$b['product_id']][] = $b['business_type']; }

$products = [];
foreach ($productsRaw as $p) {
    $products[] = [
        'id'         => (int)$p['id'],
        'sku'        => $p['sku'],
        'slug'       => $p['slug'],
        'name'       => $p['name'],
        'variant'    => $p['variant'],
        'cat'        => $p['category'],
        'aud'        => $p['audience'],
        'space'      => $p['espacio_categoria'],
        'price'      => (int)$p['precio_categoria'],
        'priceVal'   => $p['precio_actual'] !== null ? (float)$p['precio_actual'] : null,
        'priceBefore'=> $p['precio_antes'] !== null ? (float)$p['precio_antes'] : null,
        'priceUnit'  => $p['precio_unitario'],
        'goals'      => $goalsByPid[$p['id']] ?? [],
        'biz'        => $bizByPid[$p['id']] ?? [],
        'icon'       => $p['icon'] ?: 'dumbbell',
        'tag'        => $p['tag'],
        'image'      => $p['imagen_principal'] ? asset_url($p['imagen_principal']) : null,
    ];
}
$LABELS = quiz_labels();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Diagnóstico Eiso Sport — Encuentra el equipamiento ideal para tu casa o tu negocio en 2 minutos." />
  <title>Diagnóstico | Eiso Sport</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
  <link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet" />
  <script src="https://assets.calendly.com/assets/external/widget.js" async></script>

  <style>
    :root {
      --lime-50:#FFFDE6;--lime-100:#FFF6B3;--lime-300:#FFEF66;
      --lime-500:#FFE600;--lime-600:#E5CF00;--lime-700:#B89D00;
      --black:#0A0A0A;--gray-950:#111111;--gray-900:#1A1A1A;--gray-800:#262626;
      --gray-700:#404040;--gray-500:#737373;--gray-400:#A3A3A3;--gray-200:#E5E5E5;
      --gray-100:#F5F5F5;--gray-50:#FAFAFA;--white:#FFFFFF;
      --r-sm:4px;--r-md:8px;--r-lg:14px;--r-xl:20px;--r-pill:999px;
      --shadow-sm:0 1px 2px rgba(0,0,0,.04);--shadow-md:0 8px 24px rgba(0,0,0,.06);
      --shadow-lg:0 24px 48px -12px rgba(0,0,0,.18);--shadow-lime:0 16px 40px -10px rgba(255,230,0,.4);
      --container:1200px;
      --font:'Inter',system-ui,sans-serif;
      --font-display:'Anton','Inter',sans-serif;
      --tr:220ms cubic-bezier(.4,0,.2,1);
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: var(--font);
      color: var(--gray-900);
      background: var(--gray-50);
      line-height: 1.55;
      font-size: 16px;
      -webkit-font-smoothing: antialiased;
      min-height: 100vh;
      display: flex; flex-direction: column;
    }
    img, svg { display: block; max-width: 100%; }
    a { color: inherit; text-decoration: none; }
    button { font: inherit; cursor: pointer; border: none; background: none; color: inherit; }
    input, textarea, select {
      font: inherit; width: 100%;
      padding: 14px 16px;
      border: 1.5px solid var(--gray-200);
      border-radius: var(--r-md);
      background: var(--white);
      color: var(--gray-900);
      transition: border-color var(--tr), box-shadow var(--tr);
    }
    input:focus, textarea:focus, select:focus {
      outline: none; border-color: var(--gray-900);
      box-shadow: 0 0 0 4px rgba(255,230,0,.18);
    }
    input::placeholder, textarea::placeholder { color: var(--gray-400); }

    .container { width: 100%; max-width: 800px; margin-inline: auto; padding-inline: 24px; }
    .container-wide { max-width: 1100px; }

    h1, h2, h3 { color: var(--gray-900); letter-spacing: -.015em; line-height: 1.2; }
    .display { font-family: var(--font-display); text-transform: uppercase; line-height: 1; font-weight: 400; letter-spacing: 0; }
    h1 { font-size: clamp(1.75rem, 3vw + 1rem, 2.5rem); font-weight: 800; }
    h2 { font-size: clamp(1.5rem, 2vw + .5rem, 2rem); font-weight: 800; }
    h3 { font-size: 1.125rem; font-weight: 700; }
    p { color: var(--gray-500); }

    /* HEADER */
    .header { background: var(--white); border-bottom: 1px solid var(--gray-100); }
    .nav {
      display: flex; align-items: center; justify-content: space-between;
      gap: 24px; height: 76px;
      max-width: var(--container); margin-inline: auto; padding-inline: 24px;
    }
    .logo {
      display: inline-flex; align-items: center; gap: 10px;
      font-family: var(--font-display); font-size: 1.5rem;
      letter-spacing: .02em; color: var(--gray-900); text-transform: uppercase;
    }
    .logo .bar { width: 4px; height: 24px; background: var(--lime-500); border-radius: 2px; }
    .logo .thin { font-weight: 400; opacity: .55; margin-left: -2px; }
    .header-back {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 10px 16px; border-radius: var(--r-md);
      font-size: .8125rem; font-weight: 600; color: var(--gray-700);
      transition: background var(--tr); text-transform: uppercase; letter-spacing: .04em;
    }
    .header-back:hover { background: var(--gray-100); color: var(--gray-900); }
    .header-back .lucide { width: 14px; height: 14px; }

    main { flex: 1; padding: 48px 0 80px; }

    /* PROGRESS */
    .progress { margin-bottom: 32px; }
    .progress-meta {
      display: flex; justify-content: space-between; align-items: center;
      margin-bottom: 12px; font-size: .75rem;
      color: var(--gray-500); font-weight: 600;
      text-transform: uppercase; letter-spacing: .08em;
    }
    .progress-meta .step-label {
      display: inline-flex; align-items: center; gap: 8px;
      color: var(--gray-900); font-weight: 700;
    }
    .progress-meta .step-label .lucide { width: 14px; height: 14px; color: var(--lime-600); }
    .progress-bar {
      height: 4px; background: var(--gray-200);
      border-radius: var(--r-pill); overflow: hidden;
    }
    .progress-fill {
      height: 100%;
      background: var(--lime-500);
      border-radius: inherit;
      width: 0%; transition: width .4s cubic-bezier(.4,0,.2,1);
    }

    /* CARD */
    .quiz-card {
      background: var(--white);
      border: 1px solid var(--gray-100);
      border-radius: var(--r-xl);
      padding: 40px;
    }

    .step-eyebrow {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 5px 12px;
      border: 1px solid var(--lime-300);
      background: var(--lime-50);
      color: var(--lime-700);
      border-radius: var(--r-pill);
      font-size: .6875rem; font-weight: 700;
      letter-spacing: .12em; text-transform: uppercase;
      margin-bottom: 14px;
    }
    .step-eyebrow .lucide { width: 12px; height: 12px; }
    .quiz-card h2 { margin-bottom: 8px; }
    .step-help { font-size: .9375rem; color: var(--gray-500); margin-bottom: 28px; }

    /* OPTIONS GRID */
    .options { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .options.cols-1 { grid-template-columns: 1fr; }
    .options.cols-3 { grid-template-columns: repeat(3, 1fr); }

    .opt {
      position: relative;
      display: flex; align-items: flex-start; gap: 14px;
      padding: 18px 20px;
      border: 2px solid var(--gray-200);
      border-radius: var(--r-md);
      background: var(--white);
      cursor: pointer;
      transition: border-color var(--tr), background var(--tr);
      text-align: left; width: 100%;
    }
    .opt:hover { border-color: var(--gray-900); }
    .opt .opt-ic {
      flex-shrink: 0;
      width: 40px; height: 40px;
      border-radius: var(--r-sm);
      background: var(--gray-100);
      color: var(--gray-700);
      display: inline-flex; align-items: center; justify-content: center;
      transition: background var(--tr), color var(--tr);
    }
    .opt .opt-ic .lucide { width: 20px; height: 20px; stroke-width: 2; }
    .opt .opt-body strong {
      display: block; font-size: .9375rem;
      color: var(--gray-900); font-weight: 700;
      margin-bottom: 2px;
    }
    .opt .opt-body span { display: block; font-size: .8125rem; color: var(--gray-500); line-height: 1.45; }
    .opt .opt-check {
      position: absolute; top: 14px; right: 14px;
      width: 22px; height: 22px;
      border-radius: 50%;
      border: 2px solid var(--gray-200);
      display: inline-flex; align-items: center; justify-content: center;
      transition: border-color var(--tr), background var(--tr);
    }
    .opt .opt-check .lucide {
      width: 12px; height: 12px;
      color: var(--black); opacity: 0;
      stroke-width: 3; transition: opacity var(--tr);
    }
    .opt.selected {
      border-color: var(--lime-500);
      background: var(--lime-50);
    }
    .opt.selected .opt-ic { background: var(--lime-500); color: var(--black); }
    .opt.selected .opt-check { border-color: var(--lime-500); background: var(--lime-500); }
    .opt.selected .opt-check .lucide { opacity: 1; }

    /* SPLIT (step 0) — special look */
    .options.split {
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }
    .options.split .opt {
      flex-direction: column;
      align-items: flex-start;
      padding: 32px 28px;
      min-height: 260px;
      justify-content: space-between;
    }
    .options.split .opt .opt-ic { width: 56px; height: 56px; margin-bottom: 8px; }
    .options.split .opt .opt-ic .lucide { width: 28px; height: 28px; }
    .options.split .opt .opt-body strong { font-size: 1.125rem; font-family: var(--font-display); text-transform: uppercase; }
    .options.split .opt .opt-body span { font-size: .875rem; line-height: 1.5; }
    .options.split .opt .opt-check { display: none; }

    /* FORM */
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .field { display: grid; gap: 6px; }
    .field.full { grid-column: 1/-1; }
    .field label {
      font-size: .75rem; font-weight: 700; color: var(--gray-700);
      text-transform: uppercase; letter-spacing: .08em;
    }
    .field label .req { color: var(--lime-700); }

    /* QUIZ ACTIONS */
    .quiz-actions {
      display: flex; justify-content: space-between; align-items: center;
      gap: 12px; margin-top: 32px;
    }
    .btn {
      display: inline-flex; align-items: center; justify-content: center;
      gap: 8px;
      padding: 14px 24px;
      border-radius: var(--r-md);
      font-weight: 700; font-size: .875rem;
      transition: transform var(--tr), background var(--tr), color var(--tr), border-color var(--tr);
      white-space: nowrap; line-height: 1;
      text-transform: uppercase; letter-spacing: .04em;
      border: 2px solid transparent;
    }
    .btn:disabled { opacity: .35; cursor: not-allowed; transform: none !important; }
    .btn .lucide { width: 16px; height: 16px; stroke-width: 2.5; }
    .btn-lime { background: var(--lime-500); color: var(--black); box-shadow: var(--shadow-lime); }
    .btn-lime:not(:disabled):hover { background: var(--lime-300); transform: translateY(-2px); }
    .btn-dark { background: var(--black); color: var(--white); }
    .btn-dark:not(:disabled):hover { background: var(--gray-800); transform: translateY(-2px); }
    .btn-ghost { background: var(--white); color: var(--gray-700); border-color: var(--gray-200); }
    .btn-ghost:not(:disabled):hover { border-color: var(--gray-900); color: var(--gray-900); transform: translateY(-2px); }
    .btn-link {
      color: var(--gray-500);
      font-size: .8125rem; padding: 10px 14px;
      border-radius: var(--r-md);
    }
    .btn-link:hover { background: var(--gray-100); color: var(--gray-900); }

    .step-section { display: none; animation: fadeSlide .4s ease; }
    .step-section.active { display: block; }
    @keyframes fadeSlide {
      from { opacity: 0; transform: translateY(8px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* RESULT — comun */
    .result { display: none; animation: fadeSlide .4s ease; }
    .result.active { display: block; }
    .result-hero { text-align: center; margin-bottom: 40px; }
    .success-icon {
      width: 72px; height: 72px;
      border-radius: 16px;
      background: var(--lime-500);
      color: var(--black);
      display: inline-flex; align-items: center; justify-content: center;
      margin-bottom: 20px;
      box-shadow: var(--shadow-lime);
    }
    .success-icon .lucide { width: 36px; height: 36px; stroke-width: 2.5; }
    .result-hero h1 { margin-bottom: 12px; font-family: var(--font-display); font-weight: 400; text-transform: uppercase; }
    .result-hero h1 em { color: var(--lime-600); font-style: normal; }
    .result-hero p { font-size: 1.0625rem; max-width: 560px; margin-inline: auto; }

    /* SUMMARY (B2C/B2B) */
    .summary-grid {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 16px; margin-bottom: 40px;
    }
    .summary-card {
      background: var(--white);
      border: 1px solid var(--gray-100);
      border-radius: var(--r-lg);
      padding: 28px;
    }
    .summary-card h3 {
      display: flex; align-items: center; gap: 10px;
      font-size: 1rem; margin-bottom: 18px; color: var(--gray-900);
    }
    .summary-card h3 .lucide { width: 18px; height: 18px; color: var(--lime-600); }
    .summary-list { list-style: none; display: grid; gap: 12px; }
    .summary-list li {
      display: flex; align-items: flex-start; gap: 10px;
      font-size: .9375rem; color: var(--gray-700);
    }
    .summary-list li .ic {
      flex-shrink: 0; width: 22px; height: 22px;
      border-radius: var(--r-sm);
      background: var(--lime-50); color: var(--lime-700);
      display: inline-flex; align-items: center; justify-content: center;
    }
    .summary-list li .ic .lucide { width: 12px; height: 12px; stroke-width: 3; }
    .summary-list li .label-soft {
      display: block; font-size: .6875rem;
      text-transform: uppercase; letter-spacing: .06em;
      color: var(--gray-400); font-weight: 700;
    }

    /* PRODUCTS GRID (B2C) */
    .products-section {
      background: var(--white);
      border: 1px solid var(--gray-100);
      border-radius: var(--r-xl);
      padding: 40px;
      margin-bottom: 32px;
    }
    .products-head { margin-bottom: 28px; text-align: center; }
    .products-head h2 { margin-bottom: 8px; font-family: var(--font-display); font-weight: 400; text-transform: uppercase; }
    .products-head p { font-size: .9375rem; }
    .products-grid {
      display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;
    }
    .product-card {
      border: 1.5px solid var(--gray-200);
      border-radius: var(--r-lg);
      padding: 20px;
      transition: border-color var(--tr), transform var(--tr);
      position: relative;
    }
    .product-card:hover { border-color: var(--gray-900); transform: translateY(-3px); }
    .product-card .badge-top {
      position: absolute; top: 14px; right: 14px;
      background: var(--lime-500); color: var(--black);
      font-size: .625rem; font-weight: 800;
      padding: 3px 8px; border-radius: var(--r-pill);
      text-transform: uppercase; letter-spacing: .06em;
    }
    .product-card .product-img {
      aspect-ratio: 16/10;
      border-radius: var(--r-md);
      background: linear-gradient(135deg, var(--gray-100), var(--gray-50));
      display: flex; align-items: center; justify-content: center;
      color: var(--gray-700);
      margin-bottom: 16px;
      position: relative;
      overflow: hidden;
    }
    .product-card .product-img img {
      width: 100%; height: 100%;
      object-fit: cover;
      position: relative; z-index: 2;
    }
    .product-card .product-img .icon-placeholder {
      position: absolute; inset: 0;
      display: flex; align-items: center; justify-content: center;
    }
    .product-card .product-img::after {
      content: ""; position: absolute;
      bottom: -50px; right: -50px;
      width: 140px; height: 140px;
      border-radius: 50%;
      background: var(--lime-500);
      opacity: .12;
    }
    .product-card .product-img .lucide { width: 64px; height: 64px; stroke-width: 1.5; position: relative; z-index: 1; }
    .product-card .price-was { text-decoration: line-through; color: var(--gray-400); font-size: .8125rem; font-weight: 500; margin-right: 6px; }
    .product-card .price-unit { font-size: .75rem; color: var(--gray-500); font-weight: 500; }
    .product-card .meta {
      display: flex; gap: 6px; flex-wrap: wrap;
      margin-bottom: 8px;
    }
    .product-card .tag {
      font-size: .625rem; font-weight: 700;
      padding: 3px 8px; border-radius: var(--r-pill);
      background: var(--gray-100); color: var(--gray-700);
      text-transform: uppercase; letter-spacing: .06em;
    }
    .product-card h3 { font-size: 1rem; margin-bottom: 6px; line-height: 1.3; }
    .product-card .reason {
      font-size: .8125rem; color: var(--gray-500);
      margin-bottom: 12px; line-height: 1.5;
    }
    .product-card .price-row {
      display: flex; justify-content: space-between; align-items: center;
      padding-top: 12px; border-top: 1px solid var(--gray-100);
    }
    .product-card .price {
      font-family: var(--font-display);
      font-size: 1.125rem;
      color: var(--gray-900);
    }
    .product-card .ask-btn {
      display: inline-flex; align-items: center; gap: 4px;
      font-size: .75rem; font-weight: 700;
      color: var(--lime-700);
      text-transform: uppercase; letter-spacing: .04em;
      padding: 6px 10px; border-radius: var(--r-sm);
      background: var(--lime-50);
    }
    .product-card .ask-btn:hover { background: var(--lime-100); }
    .product-card .ask-btn .lucide { width: 12px; height: 12px; }

    /* CALENDLY (B2B) */
    .calendly-section {
      background: var(--white);
      border: 1px solid var(--gray-100);
      border-radius: var(--r-xl);
      padding: 40px;
      margin-bottom: 32px;
    }
    .calendly-head { text-align: center; margin-bottom: 28px; }
    .calendly-head h2 { margin-bottom: 8px; font-family: var(--font-display); font-weight: 400; text-transform: uppercase; }
    .calendly-inline-widget {
      min-width: 320px; height: 660px;
      border-radius: var(--r-md);
      overflow: hidden;
    }
    .calendly-fallback {
      text-align: center;
      padding: 40px 24px;
      background: var(--gray-50);
      border: 1px dashed var(--gray-200);
      border-radius: var(--r-md);
    }
    .calendly-fallback p { margin-bottom: 18px; }

    /* RECOMMEND CARD (B2B) */
    .recommend {
      background: var(--black);
      border-radius: var(--r-xl);
      padding: 40px;
      color: var(--white);
      margin-bottom: 32px;
      position: relative; overflow: hidden;
    }
    .recommend::before {
      content: "";
      position: absolute; top: -100px; right: -100px;
      width: 320px; height: 320px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255,230,0,.4), transparent 70%);
      filter: blur(40px);
    }
    .recommend > * { position: relative; z-index: 1; }
    .recommend .step-eyebrow { background: rgba(255,230,0,.15); border-color: rgba(255,230,0,.3); color: var(--lime-500); margin-bottom: 14px; }
    .recommend h2 { color: var(--white); margin-bottom: 8px; font-family: var(--font-display); font-weight: 400; text-transform: uppercase; }
    .recommend .lead { color: rgba(255,255,255,.7); font-size: .9375rem; margin-bottom: 24px; }

    .reco-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .reco-item {
      display: flex; align-items: flex-start; gap: 12px;
      padding: 16px;
      background: rgba(255,255,255,.05);
      border: 1px solid rgba(255,255,255,.08);
      border-radius: var(--r-md);
    }
    .reco-item .ic {
      flex-shrink: 0; width: 36px; height: 36px;
      border-radius: var(--r-sm);
      background: var(--lime-500); color: var(--black);
      display: inline-flex; align-items: center; justify-content: center;
    }
    .reco-item .ic .lucide { width: 18px; height: 18px; }
    .reco-item strong { display: block; font-size: .9375rem; color: var(--white); margin-bottom: 2px; }
    .reco-item span { display: block; font-size: .8125rem; color: rgba(255,255,255,.6); }

    .secondary-actions { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; }

    .submit-error {
      background: #FEE2E2; color: #991B1B;
      border: 1px solid #FECACA;
      border-radius: var(--r-md);
      padding: 14px 18px; margin-top: 16px;
      font-size: .9375rem; display: none;
    }
    .submit-error.show { display: block; }

    footer.mini-footer {
      padding: 24px 0; text-align: center;
      font-size: .75rem; color: var(--gray-500);
      text-transform: uppercase; letter-spacing: .06em; font-weight: 600;
      border-top: 1px solid var(--gray-100); background: var(--white);
    }

    @media (max-width: 768px) {
      main { padding: 24px 0 40px; }
      .quiz-card, .products-section, .calendly-section, .recommend { padding: 28px 22px; border-radius: var(--r-lg); }
      .options, .options.cols-3 { grid-template-columns: 1fr; }
      .options.split { grid-template-columns: 1fr; }
      .form-grid { grid-template-columns: 1fr; }
      .summary-grid { grid-template-columns: 1fr; }
      .products-grid { grid-template-columns: 1fr; }
      .reco-grid { grid-template-columns: 1fr; }
      .nav { height: 64px; }
      .header-back span { display: none; }
    }
  </style>
  <?= $customHead ?>
  <?php if ($customCss): ?><style><?= $customCss ?></style><?php endif; ?>
  <?php if ($faviconUrl): ?><link rel="icon" href="<?= e(asset_url($faviconUrl)) ?>"><?php endif; ?>
</head>
<body>

  <header class="header">
    <nav class="nav">
      <a href="index.php" class="logo">
        <span class="bar"></span>
        EISO<span class="thin">SPORT</span>
      </a>
      <a href="index.php" class="header-back">
        <i data-lucide="arrow-left"></i>
        <span>Volver al inicio</span>
      </a>
    </nav>
  </header>

  <main>
    <div class="container">

      <!-- ============ QUIZ ============ -->
      <div id="quizWrap">
        <div class="progress" id="progressWrap">
          <div class="progress-meta">
            <span class="step-label">
              <i data-lucide="zap"></i>
              <span><span id="currentStepLabel">1</span> de <span id="totalStepsLabel">6</span></span>
            </span>
            <span><span id="progressPct">17</span>%</span>
          </div>
          <div class="progress-bar"><div class="progress-fill" id="progressFill"></div></div>
        </div>

        <div class="quiz-card">
          <!-- Las preguntas se inyectan dinámicamente -->
          <div id="stepContainer"></div>

          <div class="quiz-actions">
            <button type="button" class="btn btn-link" id="btnPrev" style="visibility:hidden">
              <i data-lucide="arrow-left"></i> Anterior
            </button>
            <button type="button" class="btn btn-lime" id="btnNext" disabled>
              Continuar <i data-lucide="arrow-right"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- ============ RESULT B2C ============ -->
      <div id="resultB2C" class="result">
        <div class="result-hero">
          <div class="success-icon"><i data-lucide="check"></i></div>
          <h1 class="display">Tu set <em>recomendado</em>, <span id="b2cName">amigo</span></h1>
          <p>Estos son los productos que mejor encajan con tu objetivo, espacio y presupuesto. Pídenos cotización por WhatsApp y nuestro equipo te asesora.</p>
        </div>

        <!-- Resumen B2C -->
        <div class="summary-grid">
          <div class="summary-card">
            <h3><i data-lucide="target"></i> Tu plan</h3>
            <ul class="summary-list">
              <li><span class="ic"><i data-lucide="check"></i></span><span><span class="label-soft">Objetivo</span><span id="b2cObjetivo">—</span></span></li>
              <li><span class="ic"><i data-lucide="check"></i></span><span><span class="label-soft">Tipo de entrenamiento</span><span id="b2cTipo">—</span></span></li>
            </ul>
          </div>
          <div class="summary-card">
            <h3><i data-lucide="ruler"></i> Tu setup</h3>
            <ul class="summary-list">
              <li><span class="ic"><i data-lucide="check"></i></span><span><span class="label-soft">Espacio disponible</span><span id="b2cEspacio">—</span></span></li>
              <li><span class="ic"><i data-lucide="check"></i></span><span><span class="label-soft">Presupuesto</span><span id="b2cPresupuesto">—</span></span></li>
            </ul>
          </div>
        </div>

        <!-- Productos recomendados -->
        <div class="products-section">
          <div class="products-head">
            <span class="step-eyebrow"><i data-lucide="sparkles"></i> Recomendado para ti</span>
            <h2 class="display">Productos que <em style="color:var(--lime-600);font-style:normal;">se ajustan</em></h2>
            <p>Selección hecha en base a tus respuestas. Toca cualquiera para pedir cotización por WhatsApp.</p>
          </div>
          <div class="products-grid" id="productsGrid"></div>
        </div>

        <div class="secondary-actions">
          <a href="<?= e($wspLink) ?>" id="b2cWspBtn" class="btn btn-lime" target="_blank" rel="noopener">
            <i data-lucide="message-circle"></i> Hablar con un asesor
          </a>
          <button type="button" class="btn btn-link" onclick="restartQuiz()">
            <i data-lucide="rotate-ccw"></i> Reiniciar
          </button>
        </div>
      </div>

      <!-- ============ RESULT B2B ============ -->
      <div id="resultB2B" class="result">
        <div class="result-hero">
          <div class="success-icon"><i data-lucide="check"></i></div>
          <h1 class="display">Listo, <span id="b2bName">socio</span>. <em>Hablemos</em></h1>
          <p>Hemos preparado un resumen de tu proyecto. Reserva una consulta y te presentaremos una propuesta integral con layout, equipos y cotización.</p>
        </div>

        <div class="summary-grid">
          <div class="summary-card">
            <h3><i data-lucide="building-2"></i> Tu proyecto</h3>
            <ul class="summary-list">
              <li><span class="ic"><i data-lucide="check"></i></span><span><span class="label-soft">Tipo de espacio</span><span id="b2bTipo">—</span></span></li>
              <li><span class="ic"><i data-lucide="check"></i></span><span><span class="label-soft">Tamaño</span><span id="b2bTamano">—</span></span></li>
              <li><span class="ic"><i data-lucide="check"></i></span><span><span class="label-soft">Presupuesto</span><span id="b2bPresupuesto">—</span></span></li>
            </ul>
          </div>
          <div class="summary-card">
            <h3><i data-lucide="rocket"></i> Tu timing</h3>
            <ul class="summary-list">
              <li><span class="ic"><i data-lucide="check"></i></span><span><span class="label-soft">Etapa</span><span id="b2bEtapa">—</span></span></li>
              <li><span class="ic"><i data-lucide="check"></i></span><span><span class="label-soft">Operatividad</span><span id="b2bOperatividad">—</span></span></li>
              <li><span class="ic"><i data-lucide="check"></i></span><span><span class="label-soft">Empresa</span><span id="b2bEmpresa">—</span></span></li>
            </ul>
          </div>
        </div>

        <div class="recommend">
          <span class="step-eyebrow"><i data-lucide="sparkles"></i> Qué te ofreceremos</span>
          <h2 class="display">En tu reunión <em style="color:var(--lime-500);font-style:normal;">vas a recibir</em></h2>
          <p class="lead">Acompañamiento integral según el alcance de tu proyecto.</p>
          <div class="reco-grid">
            <div class="reco-item">
              <span class="ic"><i data-lucide="layout-grid"></i></span>
              <span><strong>Layout 3D</strong><span>Distribución óptima de tu espacio</span></span>
            </div>
            <div class="reco-item">
              <span class="ic"><i data-lucide="package-check"></i></span>
              <span><strong>Lista de equipos</strong><span>Curada y cotizada</span></span>
            </div>
            <div class="reco-item">
              <span class="ic"><i data-lucide="dollar-sign"></i></span>
              <span><strong>Plan financiero</strong><span>Opciones de pago empresarial</span></span>
            </div>
            <div class="reco-item">
              <span class="ic"><i data-lucide="truck"></i></span>
              <span><strong>Logística completa</strong><span>Entrega + instalación + capacitación</span></span>
            </div>
          </div>
        </div>

        <div class="calendly-section">
          <div class="calendly-head">
            <h2 class="display">Agenda tu <em style="color:var(--lime-600);font-style:normal;">consulta</em></h2>
            <p>30 minutos con un asesor comercial. Sin compromiso.</p>
          </div>
          <div class="calendly-inline-widget" id="calendlyEmbed" data-url="https://calendly.com/eisosport/consulta-comercial?hide_event_type_details=1&hide_gdpr_banner=1"></div>
          <div class="calendly-fallback" id="calendlyFallback" style="display:none">
            <p>¿Prefieres contactarnos directamente?</p>
            <div class="secondary-actions">
              <a href="<?= e($wspLink) ?>" class="btn btn-lime" target="_blank" rel="noopener">
                <i data-lucide="message-circle"></i> WhatsApp comercial
              </a>
            </div>
          </div>
        </div>

        <div class="secondary-actions">
          <a href="<?= e($wspLink) ?>" id="b2bWspBtn" class="btn btn-ghost" target="_blank" rel="noopener">
            <i data-lucide="message-circle"></i> Hablar por WhatsApp
          </a>
          <button type="button" class="btn btn-link" onclick="restartQuiz()">
            <i data-lucide="rotate-ccw"></i> Reiniciar
          </button>
        </div>
      </div>

    </div>
  </main>

  <footer class="mini-footer">
    &copy; 2026 Eiso Sport · Tus datos son privados y solo los usamos para tu propuesta
  </footer>

  <script>
    lucide.createIcons();

    /* =====================================================
       DEFINICIÓN DE PREGUNTAS
       ===================================================== */
    const QUESTIONS_B2C = [
      {
        key: 'objetivo', type: 'single',
        eyebrow: 'Tu meta', icon: 'target',
        title: '¿Cuál es tu objetivo principal?',
        help: 'Esto nos ayuda a orientar tu setup correctamente.',
        options: [
          { v: 'weight-loss', t: 'Perder grasa / definir', d: 'Quemar calorías y bajar de peso',     i: 'flame' },
          { v: 'muscle',      t: 'Ganar músculo',          d: 'Hipertrofia y volumen',                i: 'dumbbell' },
          { v: 'active',      t: 'Mantenerme activo',      d: 'Entrenamiento general y salud',        i: 'heart-pulse' },
          { v: 'rehab',       t: 'Rehabilitación / movilidad', d: 'Bajo impacto, recuperación', i: 'leaf' },
          { v: 'performance', t: 'Mejorar rendimiento',    d: 'Atlético, deportivo, intenso',         i: 'rocket' }
        ]
      },
      {
        key: 'tipo', type: 'single',
        eyebrow: 'Tu estilo', icon: 'activity',
        title: '¿Qué tipo de entrenamiento prefieres?',
        help: 'Elige el que más disfrutas; podemos combinar después.',
        options: [
          { v: 'cardio',    t: 'Cardio',         d: 'Correr, bici, remo',           i: 'heart-pulse' },
          { v: 'fuerza',    t: 'Fuerza con pesas', d: 'Mancuernas, barras, racks',   i: 'dumbbell' },
          { v: 'funcional', t: 'Funcional',      d: 'Kettlebells, TRX, bandas',     i: 'zap' },
          { v: 'mixto',     t: 'Mixto / variado', d: 'Un poco de todo',              i: 'shuffle' }
        ]
      },
      {
        key: 'espacio', type: 'single',
        eyebrow: 'Tu lugar', icon: 'ruler',
        title: '¿Cuánto espacio tienes disponible?',
        help: 'Si tienes dudas, mide aproximadamente.',
        cols: 1,
        options: [
          { v: 'small',  t: 'Un rincón',                 d: 'Menos de 4 m² · cabe en una esquina',         i: 'square' },
          { v: 'medium', t: 'Una habitación',            d: '4 a 12 m² · un cuarto pequeño',                i: 'home' },
          { v: 'large',  t: 'Un cuarto completo / garage', d: '12+ m² · espacio dedicado',                  i: 'warehouse' }
        ]
      },
      {
        key: 'presupuesto', type: 'single',
        eyebrow: 'Tu presupuesto', icon: 'wallet',
        title: '¿Cuál es tu presupuesto aproximado?',
        help: 'Para mostrarte productos que se ajusten a lo que tienes pensado invertir.',
        options: [
          { v: 'low',     t: 'Hasta S/ 1,500',     d: 'Empezar con lo esencial',     i: 'banknote' },
          { v: 'mid',     t: 'S/ 1,500 a 5,000',   d: 'Setup intermedio',            i: 'banknote' },
          { v: 'high',    t: 'S/ 5,000 a 15,000',  d: 'Setup completo y duradero',   i: 'banknote' },
          { v: 'premium', t: 'Más de S/ 15,000',   d: 'Home gym premium',            i: 'gem' },
          { v: 'unsure',  t: 'Aún no estoy seguro/a', d: 'Muéstrame opciones',       i: 'help-circle' }
        ]
      },
      {
        key: 'contacto', type: 'form',
        eyebrow: 'Casi listo', icon: 'user-circle',
        title: '¿A dónde te enviamos tu propuesta?',
        help: 'Tus datos solo se usan para enviarte la cotización personalizada.',
        fields: [
          { name: 'nombre',   label: 'Nombre',          type: 'text',  required: true,  placeholder: 'Tu nombre' },
          { name: 'email',    label: 'Email',           type: 'email', required: true,  placeholder: 'tu@email.com' },
          { name: 'telefono', label: 'WhatsApp',        type: 'tel',   required: false, placeholder: '<?= e(setting('phone_display', '+51 950 316 207')) ?>' },
          { name: 'distrito', label: 'Distrito (opcional)', type: 'text', required: false, placeholder: 'Ej. Miraflores' }
        ]
      }
    ];

    const QUESTIONS_B2B = [
      {
        key: 'tipoEspacio', type: 'single',
        eyebrow: 'Tu negocio', icon: 'building-2',
        title: '¿Qué tipo de espacio quieres equipar?',
        cols: 1,
        options: [
          { v: 'gym',        t: 'Gimnasio comercial',           d: 'Gym tradicional con membresías',         i: 'building-2' },
          { v: 'crossfit',   t: 'Box de CrossFit / funcional',  d: 'Entrenamiento de alta intensidad',       i: 'flame' },
          { v: 'boutique',   t: 'Estudio boutique',             d: 'Yoga, pilates, spinning, boxing',        i: 'sparkles' },
          { v: 'corporate',  t: 'Gimnasio corporativo',         d: 'Para empleados de tu empresa',           i: 'briefcase' },
          { v: 'hotel',      t: 'Hotel / spa / residencia',     d: 'Para huéspedes o residentes',            i: 'hotel' },
          { v: 'rehab',      t: 'Fisioterapia / rehabilitación', d: 'Centro clínico o terapéutico',          i: 'stethoscope' }
        ]
      },
      {
        key: 'tamano', type: 'single',
        eyebrow: 'Tu local', icon: 'ruler',
        title: '¿Qué tamaño tiene tu local?',
        help: 'Si está en construcción, indica el área prevista.',
        options: [
          { v: 'small',  t: 'Hasta 50 m²',     d: 'Espacio compacto',         i: 'square' },
          { v: 'medium', t: '50 - 150 m²',     d: 'Tamaño estándar',          i: 'layout-grid' },
          { v: 'large',  t: '150 - 400 m²',    d: 'Local amplio',             i: 'building' },
          { v: 'xlarge', t: 'Más de 400 m²',   d: 'Gran superficie',          i: 'warehouse' }
        ]
      },
      {
        key: 'presupuesto', type: 'single',
        eyebrow: 'Tu inversión', icon: 'wallet',
        title: '¿Presupuesto estimado para equipamiento?',
        help: 'Solo para orientación inicial, no es vinculante.',
        options: [
          { v: 'low',      t: 'Hasta S/ 30,000',          d: 'Setup esencial',                 i: 'banknote' },
          { v: 'mid',      t: 'S/ 30,000 a 100,000',      d: 'Setup completo de calidad',      i: 'banknote' },
          { v: 'high',     t: 'S/ 100,000 a 300,000',     d: 'Operación profesional',          i: 'banknote' },
          { v: 'premium',  t: 'Más de S/ 300,000',        d: 'Equipamiento premium full',      i: 'gem' },
          { v: 'unsure',   t: 'Aún definiendo',           d: 'Necesito orientación',           i: 'help-circle' }
        ]
      },
      {
        key: 'etapa', type: 'single',
        eyebrow: 'Tu proyecto', icon: 'layers',
        title: '¿En qué etapa está tu proyecto?',
        cols: 1,
        options: [
          { v: 'planning',     t: 'Planificando / investigando', d: 'Aún definiendo viabilidad y conceptos',       i: 'lightbulb' },
          { v: 'design',       t: 'Diseño / planos',             d: 'Trabajando en arquitectura del local',        i: 'pencil-ruler' },
          { v: 'construction', t: 'Construcción / acondicionando', d: 'Local en obra',                              i: 'hard-hat' },
          { v: 'ready',        t: 'Listo para equipar',          d: 'Local terminado, esperando equipos',          i: 'check-circle-2' },
          { v: 'renovating',   t: 'Renovando equipos',           d: 'Operación activa, actualizando equipos',      i: 'refresh-cw' }
        ]
      },
      {
        key: 'urgencia', type: 'single',
        eyebrow: 'Tu timing', icon: 'clock',
        title: '¿Cuándo necesitas estar operativo?',
        options: [
          { v: 'now',     t: 'Inmediato',         d: 'Este mes',              i: 'zap' },
          { v: '2-3m',    t: 'En 2 a 3 meses',    d: 'Trimestre actual',      i: 'calendar-clock' },
          { v: '4-6m',    t: 'En 4 a 6 meses',    d: 'Próximo semestre',      i: 'calendar' },
          { v: '6m+',     t: 'Más de 6 meses',    d: 'Planificando a futuro', i: 'calendar-range' }
        ]
      },
      {
        key: 'contacto', type: 'form',
        eyebrow: 'Tu información', icon: 'user-circle',
        title: 'Cuéntanos cómo contactarte',
        help: 'Te derivamos al asesor comercial especializado en tu tipo de proyecto.',
        fields: [
          { name: 'nombre',   label: 'Nombre completo *', type: 'text',  required: true,  placeholder: 'Tu nombre' },
          { name: 'cargo',    label: 'Cargo',             type: 'text',  required: false, placeholder: 'Ej. Director, Gerente, Dueño' },
          { name: 'empresa',  label: 'Empresa *',         type: 'text',  required: true,  placeholder: 'Nombre de tu empresa' },
          { name: 'email',    label: 'Email *',           type: 'email', required: true,  placeholder: 'tu@empresa.com' },
          { name: 'telefono', label: 'WhatsApp / Teléfono', type: 'tel', required: false, placeholder: '<?= e(setting('phone_display', '+51 950 316 207')) ?>' },
          { name: 'mensaje',  label: 'Notas adicionales (opcional)', type: 'textarea', required: false, placeholder: 'Algo específico que debamos saber...', full: true }
        ]
      }
    ];

    /* =====================================================
       LABELS PARA RESÚMENES
       ===================================================== */
    const LABELS = {
      objetivo: { 'weight-loss':'Perder grasa / definir','muscle':'Ganar músculo','active':'Mantenerse activo','rehab':'Rehabilitación / movilidad','performance':'Mejorar rendimiento' },
      tipo:     { cardio:'Cardio', fuerza:'Fuerza con pesas', funcional:'Funcional', mixto:'Mixto / variado' },
      espacio:  { small:'Un rincón (<4 m²)', medium:'Una habitación (4-12 m²)', large:'Un cuarto completo (12+ m²)' },
      presupuestoB2C: { low:'Hasta S/ 1,500', mid:'S/ 1,500 a 5,000', high:'S/ 5,000 a 15,000', premium:'Más de S/ 15,000', unsure:'Por definir' },
      tipoEspacio: { gym:'Gimnasio comercial', crossfit:'Box CrossFit', boutique:'Estudio boutique', corporate:'Gym corporativo', hotel:'Hotel / spa', rehab:'Fisio / rehab' },
      tamano:   { small:'Hasta 50 m²', medium:'50-150 m²', large:'150-400 m²', xlarge:'Más de 400 m²' },
      presupuestoB2B: { low:'Hasta S/ 30,000', mid:'S/ 30,000 - 100,000', high:'S/ 100,000 - 300,000', premium:'Más de S/ 300,000', unsure:'Por definir' },
      etapa:    { planning:'Planificando', design:'Diseño / planos', construction:'Construcción', ready:'Listo para equipar', renovating:'Renovando' },
      urgencia: { now:'Inmediato', '2-3m':'2-3 meses', '4-6m':'4-6 meses', '6m+':'Más de 6 meses' }
    };

    /* =====================================================
       CATÁLOGO DE PRODUCTOS (B2C)
       ===================================================== */
    const PRODUCTS = <?= json_encode(array_values($products), JSON_UNESCAPED_UNICODE) ?>;

    // Mapeo: tipo de entrenamiento del quiz → categorías reales de productos
    const TIPO_TO_CATS = {
      fuerza:    ['bancas','bancas-imp','racks','jaulas','mini-gyms','sets-pesas','barras','discos','maletines','calistenia','poleas','accesorios-polea'],
      cardio:    ['corredoras','bicicletas','elipticas','steps','sogas'],
      funcional: ['combos','box-mma','rollers','yoga','bandas','accesorios','sogas','agilidad'],
      mixto:     [], // mixto = no filtra por categoría, deja pasar todo
    };

    function recommendProducts(answers) {
      const spaceRank = { small:1, medium:2, large:3, xl:4 };
      const userSpace = spaceRank[answers.espacio] || 4;

      const priceCap = { low:1, mid:2, high:3, premium:4, xl:5, unsure:5 }[answers.presupuesto] || 5;

      const allowedCats = TIPO_TO_CATS[answers.tipo] || [];

      let candidates = PRODUCTS.filter(p => {
        // 1. Filtro duro: espacio
        if ((spaceRank[p.space] || 1) > userSpace) return false;
        // 2. Filtro duro: presupuesto
        if (p.price > priceCap) return false;
        // 3. Filtro duro: si elige tipo específico, solo esas categorías
        if (allowedCats.length > 0 && !allowedCats.includes(p.cat)) return false;
        // 4. Filtro duro: audiencia (en B2C solo mostrar B2C o Both)
        if (p.aud === 'B2B') return false;
        return true;
      });

      // Scoring para ordenar los que pasaron el filtro
      candidates = candidates.map(p => {
        let score = 1;
        // Coincidencia de objetivo (lo más importante)
        if (answers.objetivo && p.goals.includes(answers.objetivo)) score += 5;
        // Producto destacado
        if (p.tag === 'Bestseller' || p.tag === 'Pro') score += 1.5;
        // Versátil (cubre varios objetivos)
        if (p.goals && p.goals.length >= 3) score += 0.8;
        // Tiene foto real
        if (p.image) score += 0.5;
        return { ...p, score };
      });

      candidates.sort((a,b) => b.score - a.score);

      // Diversificar: tomar 6 productos pero distribuidos por categoría cuando sea posible
      const top = [];
      const seenCats = new Set();
      for (const p of candidates) {
        if (top.length >= 6) break;
        // Si ya tenemos esta categoría y aún hay diversidad disponible, saltar
        if (seenCats.has(p.cat) && seenCats.size < Math.min(4, candidates.length)) continue;
        top.push(p);
        seenCats.add(p.cat);
      }
      // Completar si quedamos cortos
      if (top.length < 6) {
        for (const p of candidates) {
          if (top.length >= 6) break;
          if (!top.find(t => t.id === p.id)) top.push(p);
        }
      }
      return top.slice(0, 6);
    }

    // Helper: formatear precio del producto
    function formatPrice(p) {
      if (p.priceVal === null || p.priceVal === undefined) return 'Cotizar';
      const main = `S/ ${p.priceVal.toFixed(2).replace(/\.00$/, '')}`;
      if (p.priceUnit) return `${main} ${p.priceUnit.toLowerCase()}`;
      return main;
    }

    /* =====================================================
       ESTADO Y NAVEGACIÓN
       ===================================================== */
    let path = null;            // 'b2c' | 'b2b' | null (= showing splitter)
    let pathPreselected = false;
    let currentStep = 0;        // 0 = splitter, 1+ = preguntas
    let answers = {};

    const stepContainer = document.getElementById('stepContainer');
    const btnNext       = document.getElementById('btnNext');
    const btnPrev       = document.getElementById('btnPrev');
    const progressFill  = document.getElementById('progressFill');
    const currentLbl    = document.getElementById('currentStepLabel');
    const totalLbl      = document.getElementById('totalStepsLabel');
    const pctLbl        = document.getElementById('progressPct');
    const progressWrap  = document.getElementById('progressWrap');

    function getQuestions() {
      return path === 'b2c' ? QUESTIONS_B2C : path === 'b2b' ? QUESTIONS_B2B : [];
    }

    function totalSteps() {
      const q = getQuestions();
      return q.length;
    }

    function renderSplitter() {
      stepContainer.innerHTML = `
        <span class="step-eyebrow"><i data-lucide="users"></i> Empezamos</span>
        <h2>¿Para quién es?</h2>
        <p class="step-help">Elige tu camino para personalizar las preguntas y la propuesta.</p>
        <div class="options split">
          <button type="button" class="opt" data-pathchoice="b2c">
            <span class="opt-ic"><i data-lucide="home"></i></span>
            <div class="opt-body">
              <strong>Para mí / mi casa</strong>
              <span>Quiero entrenar en casa o equipar mi espacio personal. Verás productos recomendados.</span>
            </div>
          </button>
          <button type="button" class="opt" data-pathchoice="b2b">
            <span class="opt-ic"><i data-lucide="building-2"></i></span>
            <div class="opt-body">
              <strong>Para mi negocio</strong>
              <span>Voy a abrir o renovar un gimnasio, hotel, estudio o centro. Verás propuesta integral.</span>
            </div>
          </button>
        </div>
      `;
      lucide.createIcons();

      stepContainer.querySelectorAll('.opt').forEach(o => {
        o.addEventListener('click', () => {
          stepContainer.querySelectorAll('.opt').forEach(x => x.classList.remove('selected'));
          o.classList.add('selected');
          path = o.dataset.pathchoice;
          btnNext.disabled = false;
        });
      });

      // Hide progress on splitter
      progressWrap.style.display = 'none';
      btnPrev.style.visibility = 'hidden';
      btnNext.disabled = true;
      btnNext.innerHTML = `Continuar <i data-lucide="arrow-right"></i>`;
      lucide.createIcons();
    }

    function renderQuestion(idx) {
      const questions = getQuestions();
      const q = questions[idx];
      if (!q) return;

      progressWrap.style.display = '';
      const total = questions.length;
      currentLbl.textContent = idx + 1;
      totalLbl.textContent = total;
      const pct = Math.round(((idx + 1) / total) * 100);
      pctLbl.textContent = pct;
      progressFill.style.width = pct + '%';

      let html = `
        <span class="step-eyebrow"><i data-lucide="${q.icon}"></i> ${q.eyebrow}</span>
        <h2>${q.title}</h2>
        ${q.help ? `<p class="step-help">${q.help}</p>` : ''}
      `;

      if (q.type === 'form') {
        html += `<div class="form-grid">`;
        for (const f of q.fields) {
          const id = `f-${f.name}`;
          const val = (answers.contacto && answers.contacto[f.name]) || '';
          html += `<div class="field${f.full ? ' full' : ''}">
            <label for="${id}">${f.label}${f.required ? ' <span class="req">*</span>' : ''}</label>`;
          if (f.type === 'textarea') {
            html += `<textarea id="${id}" name="${f.name}" rows="3" placeholder="${f.placeholder || ''}" ${f.required?'required':''}>${val}</textarea>`;
          } else {
            html += `<input id="${id}" name="${f.name}" type="${f.type}" value="${val}" placeholder="${f.placeholder || ''}" ${f.required?'required':''} />`;
          }
          html += `</div>`;
        }
        html += `</div><div class="submit-error" id="submitError"></div>`;
      } else {
        const colsClass = q.cols === 1 ? 'cols-1' : '';
        html += `<div class="options ${colsClass}">`;
        const sel = answers[q.key];
        for (const o of q.options) {
          const isSel = sel === o.v ? 'selected' : '';
          html += `
            <button type="button" class="opt ${isSel}" data-value="${o.v}">
              <span class="opt-ic"><i data-lucide="${o.i || 'circle'}"></i></span>
              <div class="opt-body">
                <strong>${o.t}</strong>
                ${o.d ? `<span>${o.d}</span>` : ''}
              </div>
              <span class="opt-check"><i data-lucide="check"></i></span>
            </button>
          `;
        }
        html += `</div>`;
      }

      stepContainer.innerHTML = html;
      lucide.createIcons();

      // bindings
      if (q.type === 'form') {
        if (!answers.contacto) answers.contacto = {};
        stepContainer.querySelectorAll('input, textarea').forEach(input => {
          input.addEventListener('input', () => {
            answers.contacto[input.name] = input.value.trim();
            validate();
          });
        });
      } else {
        stepContainer.querySelectorAll('.opt').forEach(o => {
          o.addEventListener('click', () => {
            stepContainer.querySelectorAll('.opt').forEach(x => x.classList.remove('selected'));
            o.classList.add('selected');
            answers[q.key] = o.dataset.value;
            validate();
          });
        });
      }

      btnPrev.style.visibility = (idx === 0 && pathPreselected) ? 'hidden' : 'visible';
      btnNext.innerHTML = (idx === total - 1)
        ? `Ver mi diagnóstico <i data-lucide="zap"></i>`
        : `Continuar <i data-lucide="arrow-right"></i>`;
      lucide.createIcons();
      validate();
    }

    function validate() {
      const questions = getQuestions();
      const q = questions[currentStep - 1];
      if (!q) {
        // splitter
        btnNext.disabled = !path;
        return;
      }
      if (q.type === 'form') {
        const c = answers.contacto || {};
        let ok = true;
        for (const f of q.fields) {
          if (f.required && !c[f.name]) { ok = false; break; }
        }
        if (ok && c.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(c.email)) ok = false;
        btnNext.disabled = !ok;
      } else {
        btnNext.disabled = !answers[q.key];
      }
    }

    function goNext() {
      if (currentStep === 0) {
        // splitter selected → go to step 1
        if (!path) return;
        currentStep = 1;
        renderQuestion(0);
        return;
      }
      const total = totalSteps();
      if (currentStep < total) {
        currentStep++;
        renderQuestion(currentStep - 1);
      } else {
        // submit
        showResult();
      }
    }

    function goPrev() {
      if (currentStep <= 1) {
        if (pathPreselected) {
          window.location.href = 'index.php';
          return;
        }
        currentStep = 0;
        path = null;
        renderSplitter();
        return;
      }
      currentStep--;
      renderQuestion(currentStep - 1);
    }

    btnNext.addEventListener('click', goNext);
    btnPrev.addEventListener('click', goPrev);

    /* =====================================================
       RESULT
       ===================================================== */
    function showResult() {
      // Persist
      try { localStorage.setItem('eiso_lead', JSON.stringify({ path, ...answers, ts: Date.now() })); } catch(e){}

      // ENVIAR LEAD AL BACKEND (admin)
      sendLeadToBackend();

      document.getElementById('quizWrap').style.display = 'none';

      if (path === 'b2c') showResultB2C();
      else                showResultB2B();

      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function sendLeadToBackend() {
      const c = answers.contacto || {};

      // Mapeo de campos del quiz a los que espera /api/lead.php
      const payload = {
        path: path,
        // Contacto
        nombre:   (c.nombre   || '').trim(),
        email:    (c.email    || '').trim(),
        telefono: (c.telefono || '').trim() || null,
        distrito: (c.distrito || '').trim() || null,
        mensaje:  (c.mensaje  || '').trim() || null,
        cargo:    (c.cargo    || '').trim() || null,
        empresa:  (c.empresa  || '').trim() || null,
        // B2C
        objetivo:    answers.objetivo    || null,
        experiencia: answers.experiencia || null,
        frecuencia:  answers.frecuencia  || null,
        espacio:     answers.espacio     || null,
        presupuesto: answers.presupuesto || null,
        urgencia:    answers.urgencia    || null,
        // B2B (mapeo: tipoEspacio→tipoNegocio, tamano→tamanoNegocio)
        tipoNegocio:   answers.tipoEspacio || answers.tipoNegocio   || null,
        tamanoNegocio: answers.tamano      || answers.tamanoNegocio || null,
        cantidad:      answers.cantidad    || null,
        etapa:         answers.etapa       || null,
        // UTM (los lee de la URL si vienen del anuncio)
        utm_source:   new URLSearchParams(window.location.search).get('utm_source')   || null,
        utm_medium:   new URLSearchParams(window.location.search).get('utm_medium')   || null,
        utm_campaign: new URLSearchParams(window.location.search).get('utm_campaign') || null,
      };

      // Validación mínima — el backend exige nombre + email
      if (!payload.nombre || !payload.email) {
        console.warn('Quiz lead: faltan nombre o email, no se envía.');
        return;
      }

      fetch('api/lead.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
        credentials: 'same-origin',
        keepalive: true
      })
      .then(r => r.json().catch(() => ({})))
      .then(res => {
        if (res && res.error) {
          console.warn('Quiz lead API:', res);
        } else {
          console.log('Quiz lead enviado OK', res);
        }
        // Tracking de conversión
        if (typeof fbq !== 'undefined') fbq('track', 'Lead', { content_name: 'Quiz ' + path.toUpperCase() });
        if (typeof gtag !== 'undefined') gtag('event', 'generate_lead', { method: 'quiz_' + path });
      })
      .catch(err => console.error('Quiz lead error:', err));
    }

    function showResultB2C() {
      const c = answers.contacto || {};
      const firstName = (c.nombre || '').split(' ')[0] || 'amigo';
      document.getElementById('b2cName').textContent = firstName;
      document.getElementById('b2cObjetivo').textContent     = LABELS.objetivo[answers.objetivo] || '—';
      document.getElementById('b2cTipo').textContent         = LABELS.tipo[answers.tipo] || '—';
      document.getElementById('b2cEspacio').textContent      = LABELS.espacio[answers.espacio] || '—';
      document.getElementById('b2cPresupuesto').textContent  = LABELS.presupuestoB2C[answers.presupuesto] || '—';

      // Productos
      const recs = recommendProducts(answers);
      const grid = document.getElementById('productsGrid');
      grid.innerHTML = '';
      // LABELS.category viene del PHP con los nombres bonitos de las 24 categorías
      const CATEGORY_LABELS = <?= json_encode($LABELS['category']) ?>;
      const ESPACIO_LABELS  = { small:'Espacio chico', medium:'Espacio medio', large:'Espacio amplio', xl:'Espacio grande' };

      recs.forEach(p => {
        const objetivoLabel = (answers.objetivo && LABELS.objetivo) ? (LABELS.objetivo[answers.objetivo] || '') : '';
        const wspMsg = encodeURIComponent(`Hola Eiso Sport, vengo del diagnóstico web. Me interesa: ${p.name} (${p.sku || ''}). ${objetivoLabel ? 'Objetivo: ' + objetivoLabel : ''}`);
        const wspUrl = `<?= e($wspLink) ?>${'<?= str_contains($wspLink, "?") ? "&" : "?" ?>'}text=${wspMsg}`.replace(/\?[^?]*\?/, '?');

        const reasonParts = [];
        if (answers.objetivo && p.goals && p.goals.includes(answers.objetivo) && objetivoLabel) {
          reasonParts.push(`Ideal para ${objetivoLabel.toLowerCase()}`);
        }
        if (p.tag) reasonParts.push(p.tag);
        if (!reasonParts.length) reasonParts.push('Recomendado para tu setup');
        const reason = reasonParts.slice(0, 1).join(' · ');

        // Imagen: foto real si existe, fallback a icono
        const imgHtml = p.image
          ? `<img src="${p.image}" alt="${p.name}" loading="lazy">`
          : `<div class="icon-placeholder"><i data-lucide="${p.icon || 'dumbbell'}"></i></div>`;

        // Precio formateado
        let priceHtml = 'Cotizar';
        if (p.priceVal !== null && p.priceVal !== undefined) {
          const priceFmt = `S/ ${Number(p.priceVal).toFixed(2).replace(/\.00$/, '')}`;
          if (p.priceBefore && p.priceBefore > p.priceVal) {
            priceHtml = `<span class="price-was">S/ ${Number(p.priceBefore).toFixed(2).replace(/\.00$/, '')}</span> <strong>${priceFmt}</strong>`;
          } else {
            priceHtml = `<strong>${priceFmt}</strong>`;
          }
          if (p.priceUnit) priceHtml += ` <span class="price-unit">${p.priceUnit.toLowerCase()}</span>`;
        }

        const catLabel = CATEGORY_LABELS[p.cat] || p.cat;

        const div = document.createElement('div');
        div.className = 'product-card';
        div.innerHTML = `
          ${p.tag ? `<span class="badge-top">${p.tag}</span>` : ''}
          <div class="product-img">${imgHtml}</div>
          <div class="meta">
            <span class="tag">${catLabel}</span>
            <span class="tag">${ESPACIO_LABELS[p.space] || ''}</span>
          </div>
          <h3>${p.name}${p.variant ? ` <small style="font-weight:400;color:#666;">(${p.variant})</small>` : ''}</h3>
          <p class="reason">${reason}</p>
          <div class="price-row">
            <span class="price">${priceHtml}</span>
            <a href="${wspUrl}" target="_blank" rel="noopener" class="ask-btn">Cotizar <i data-lucide="message-circle"></i></a>
          </div>
        `;
        grid.appendChild(div);
      });
      lucide.createIcons();

      // CTA WhatsApp con resumen
      const wspMsgGeneral = encodeURIComponent(
        `Hola Eiso Sport, soy ${c.nombre || ''}. Vengo del diagnóstico web.\n\n` +
        `Objetivo: ${LABELS.objetivo[answers.objetivo] || '—'}\n` +
        `Tipo: ${LABELS.tipo[answers.tipo] || '—'}\n` +
        `Espacio: ${LABELS.espacio[answers.espacio] || '—'}\n` +
        `Presupuesto: ${LABELS.presupuestoB2C[answers.presupuesto] || '—'}\n` +
        (c.distrito ? `Distrito: ${c.distrito}\n` : '') +
        `\nMe gustaría asesoría sobre los productos recomendados.`
      );
      document.getElementById('b2cWspBtn').href = `<?= e($wspLink) ?>?text=${wspMsgGeneral}`;

      document.getElementById('resultB2C').classList.add('active');
      lucide.createIcons();
    }

    function showResultB2B() {
      const c = answers.contacto || {};
      const firstName = (c.nombre || '').split(' ')[0] || 'socio';
      document.getElementById('b2bName').textContent = firstName;
      document.getElementById('b2bTipo').textContent          = LABELS.tipoEspacio[answers.tipoEspacio] || '—';
      document.getElementById('b2bTamano').textContent        = LABELS.tamano[answers.tamano] || '—';
      document.getElementById('b2bPresupuesto').textContent   = LABELS.presupuestoB2B[answers.presupuesto] || '—';
      document.getElementById('b2bEtapa').textContent         = LABELS.etapa[answers.etapa] || '—';
      document.getElementById('b2bOperatividad').textContent  = LABELS.urgencia[answers.urgencia] || '—';
      document.getElementById('b2bEmpresa').textContent       = c.empresa || '—';

      // Calendly prefill
      const noteParts = [
        `Tipo: ${LABELS.tipoEspacio[answers.tipoEspacio] || '—'}`,
        `Tamaño: ${LABELS.tamano[answers.tamano] || '—'}`,
        `Presupuesto: ${LABELS.presupuestoB2B[answers.presupuesto] || '—'}`,
        `Etapa: ${LABELS.etapa[answers.etapa] || '—'}`,
        `Operatividad: ${LABELS.urgencia[answers.urgencia] || '—'}`,
        c.empresa ? `Empresa: ${c.empresa}` : '',
        c.cargo ? `Cargo: ${c.cargo}` : '',
        c.telefono ? `Tel: ${c.telefono}` : '',
        c.mensaje ? `Notas: ${c.mensaje}` : ''
      ].filter(Boolean).join(' | ');

      const baseUrl = 'https://calendly.com/eisosport/consulta-comercial?hide_event_type_details=1&hide_gdpr_banner=1';
      const params = new URLSearchParams({ name: c.nombre || '', email: c.email || '', a1: noteParts });
      const calUrl = baseUrl + '&' + params.toString();
      document.getElementById('calendlyEmbed').setAttribute('data-url', calUrl);

      // CTA WhatsApp para B2B
      const wspMsg = encodeURIComponent(
        `Hola Eiso Sport, soy ${c.nombre || ''}${c.empresa ? ` de ${c.empresa}` : ''}. Vengo del diagnóstico empresarial.\n\n` +
        `Tipo de espacio: ${LABELS.tipoEspacio[answers.tipoEspacio] || '—'}\n` +
        `Tamaño: ${LABELS.tamano[answers.tamano] || '—'}\n` +
        `Presupuesto: ${LABELS.presupuestoB2B[answers.presupuesto] || '—'}\n` +
        `Etapa: ${LABELS.etapa[answers.etapa] || '—'}\n` +
        `Operatividad: ${LABELS.urgencia[answers.urgencia] || '—'}\n` +
        `\nMe gustaría agendar una consulta comercial.`
      );
      document.getElementById('b2bWspBtn').href = `<?= e($wspLink) ?>?text=${wspMsg}`;

      document.getElementById('resultB2B').classList.add('active');
      lucide.createIcons();

      if (window.Calendly && window.Calendly.initInlineWidget) {
        const embed = document.getElementById('calendlyEmbed');
        embed.innerHTML = '';
        window.Calendly.initInlineWidget({ url: calUrl, parentElement: embed });
      }

      setTimeout(() => {
        const embed = document.getElementById('calendlyEmbed');
        if (!embed.querySelector('iframe')) {
          embed.style.display = 'none';
          document.getElementById('calendlyFallback').style.display = 'block';
        }
      }, 4500);
    }

    function restartQuiz() {
      path = null;
      pathPreselected = false;
      currentStep = 0;
      answers = {};
      document.getElementById('resultB2C').classList.remove('active');
      document.getElementById('resultB2B').classList.remove('active');
      document.getElementById('quizWrap').style.display = '';
      // Reset URL ?path
      try { history.replaceState({}, '', 'quiz.php'); } catch(e){}
      renderSplitter();
    }

    /* =====================================================
       INIT
       ===================================================== */
    (function init() {
      const params = new URLSearchParams(window.location.search);
      const p = params.get('path');
      if (p === 'b2c' || p === 'b2b') {
        path = p;
        pathPreselected = true;
        currentStep = 1;
        renderQuestion(0);
      } else {
        renderSplitter();
      }
    })();
  </script>
<?= $customBody ?>
</body>
</html>
