<?php
require __DIR__ . '/includes/bootstrap.php';

$siteName    = setting('site_name', 'Eiso Sport');
$logoUrl     = trim((string) setting('logo_url'));
$faviconUrl  = trim((string) setting('favicon_url'));
$ga          = trim((string) setting('ga_tracking_id'));
$gtm         = trim((string) setting('gtm_id'));
$pixel       = trim((string) setting('fb_pixel_id'));
$customCss   = trim((string) setting('custom_css'));
$customHead  = trim((string) setting('custom_head_html'));
$customBody  = trim((string) setting('custom_body_html'));
$wspNumber   = preg_replace('/\D/', '', (string) setting('whatsapp_number', '51950316207'));
$wspMessage  = (string) setting('whatsapp_message_default', 'Hola Eiso Sport, vi su web y me gustaría más información.');
$wspLink     = whatsapp_link($wspMessage);
$slides      = Database::all('SELECT * FROM slider_items WHERE active = 1 ORDER BY position ASC LIMIT 3');

// Hero: imagen del producto destacado. Default: foto principal del primer producto featured con imagen.
$heroImageUrl = trim((string) setting('hero_image_url'));
if ($heroImageUrl === '') {
    $heroImageUrl = (string) Database::value(
        "SELECT imagen_principal FROM products
         WHERE active = 1 AND imagen_principal IS NOT NULL AND imagen_principal != ''
         ORDER BY featured DESC, position ASC LIMIT 1"
    );
}

// Galería: 6 productos variados con imagen
$galleryProducts = Database::all(
    "SELECT id, sku, name, category, imagen_principal, icon
     FROM products
     WHERE active = 1
       AND imagen_principal IS NOT NULL
       AND imagen_principal != ''
     ORDER BY featured DESC, RAND()
     LIMIT 6"
);
$LABELS = quiz_labels();

// Productos destacados para sección "lo más vendido" (8 productos featured + con foto)
$featuredProducts = Database::all(
    "SELECT id, sku, slug, name, variant, category, imagen_principal, icon,
            precio_actual, precio_antes, precio_unitario, tag, avg_rating, stock
     FROM products
     WHERE active = 1
       AND imagen_principal IS NOT NULL
       AND imagen_principal != ''
     ORDER BY featured DESC, RAND()
     LIMIT 8"
);

// Categorías destacadas con conteo (para los chips de filtro rápido)
$featuredCats = Database::all(
    "SELECT category, COUNT(*) AS n FROM products WHERE active = 1 GROUP BY category ORDER BY n DESC LIMIT 6"
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Eiso Sport · Equipamiento de gimnasio para tu casa o tu negocio. Asesoría profesional, productos de las mejores marcas y entrega en todo Perú." />
  <meta name="keywords" content="máquinas de gimnasio, equipamiento fitness, gimnasio en casa, montar gimnasio comercial, mancuernas, caminadora, eiso sport" />
  <meta property="og:title" content="Eiso Sport | Equipamiento de gimnasio para casa y negocio" />
  <meta property="og:type" content="website" />
  <title><?= e($siteName) ?> | <?= setting_e('site_tagline', 'Equipamiento de gimnasio profesional') ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

  <style>
    :root {
      --lime-50:  #FFFDE6;
      --lime-100: #FFF6B3;
      --lime-300: #FFEF66;
      --lime-500: #FFE600;   /* electric lime — accent principal */
      --lime-600: #E5CF00;
      --lime-700: #B89D00;

      --black:    #0A0A0A;
      --gray-950: #111111;
      --gray-900: #1A1A1A;
      --gray-800: #262626;
      --gray-700: #404040;
      --gray-500: #737373;
      --gray-400: #A3A3A3;
      --gray-200: #E5E5E5;
      --gray-100: #F5F5F5;
      --gray-50:  #FAFAFA;
      --white:    #FFFFFF;

      --radius-sm: 4px;
      --radius-md: 8px;
      --radius-lg: 14px;
      --radius-xl: 20px;
      --radius-pill: 999px;

      --shadow-sm: 0 1px 2px rgba(0,0,0,.06);
      --shadow-md: 0 8px 24px rgba(0,0,0,.08);
      --shadow-lg: 0 24px 48px -12px rgba(0,0,0,.18);
      --shadow-lime: 0 16px 40px -10px rgba(255,230,0,.4);

      --container: 1240px;
      --font: 'Inter', system-ui, sans-serif;
      --font-display: 'Anton', 'Inter', sans-serif;
      --tr: 220ms cubic-bezier(.4,0,.2,1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; -webkit-text-size-adjust: 100%; }
    body {
      font-family: var(--font);
      color: var(--gray-900);
      background: var(--white);
      line-height: 1.55;
      font-size: 16px;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }
    img, svg { display: block; max-width: 100%; }
    a { color: inherit; text-decoration: none; }
    button { font: inherit; cursor: pointer; border: none; background: none; color: inherit; }

    .container { width: 100%; max-width: var(--container); margin-inline: auto; padding-inline: 24px; }

    /* TIPOGRAFÍA */
    h1, h2, h3, h4 { color: var(--gray-900); font-weight: 800; line-height: 1.05; letter-spacing: -.02em; }
    .display { font-family: var(--font-display); text-transform: uppercase; letter-spacing: -.01em; line-height: .95; font-weight: 400; }
    h1 { font-size: clamp(2.5rem, 4vw + 1rem, 4.75rem); }
    h2 { font-size: clamp(1.75rem, 2.4vw + .8rem, 2.75rem); }
    h3 { font-size: 1.25rem; font-weight: 700; }
    p  { color: var(--gray-500); }
    .lime { color: var(--lime-500); }

    .eyebrow {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 5px 12px;
      border-radius: var(--radius-pill);
      font-size: .75rem; font-weight: 700;
      letter-spacing: .12em; text-transform: uppercase;
      background: rgba(255,230,0,.12);
      color: var(--lime-500);
      border: 1px solid rgba(255,230,0,.3);
    }
    .eyebrow.dark {
      background: var(--lime-50);
      color: var(--lime-700);
      border-color: var(--lime-300);
    }
    .eyebrow .dot {
      width: 6px; height: 6px; border-radius: 50%;
      background: var(--lime-500);
      animation: pulse 2s ease-in-out infinite;
    }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }

    /* BUTTONS */
    .btn {
      display: inline-flex; align-items: center; justify-content: center;
      gap: 8px;
      padding: 14px 24px;
      border-radius: var(--radius-md);
      font-weight: 700; font-size: .9375rem;
      letter-spacing: .01em;
      transition: transform var(--tr), background var(--tr), color var(--tr), border-color var(--tr), box-shadow var(--tr);
      white-space: nowrap; line-height: 1;
      text-transform: uppercase;
      border: 2px solid transparent;
    }
    .btn .lucide { width: 18px; height: 18px; stroke-width: 2.5; }
    .btn-lime { background: var(--lime-500); color: var(--black); box-shadow: var(--shadow-lime); }
    .btn-lime:hover { background: var(--lime-300); transform: translateY(-2px); }
    .btn-dark { background: var(--black); color: var(--white); }
    .btn-dark:hover { background: var(--gray-800); transform: translateY(-2px); }
    .btn-outline { background: transparent; color: var(--white); border-color: rgba(255,255,255,.3); }
    .btn-outline:hover { border-color: var(--white); background: rgba(255,255,255,.06); transform: translateY(-2px); }
    .btn-outline-dark { background: transparent; color: var(--gray-900); border-color: var(--gray-200); }
    .btn-outline-dark:hover { border-color: var(--gray-900); transform: translateY(-2px); }
    .btn-wsp { background: #25D366; color: var(--white); }
    .btn-wsp:hover { background: #1EBE5A; transform: translateY(-2px); }

    /* HEADER */
    .header {
      position: sticky; top: 0; z-index: 100;
      background: rgba(10,10,10,.85);
      backdrop-filter: saturate(180%) blur(14px);
      -webkit-backdrop-filter: saturate(180%) blur(14px);
      border-bottom: 1px solid rgba(255,255,255,.06);
      color: var(--white);
    }
    .nav {
      display: flex; align-items: center; justify-content: space-between;
      gap: 24px; height: 76px;
    }
    .logo {
      display: inline-flex; align-items: center; gap: 10px;
      font-family: var(--font-display); font-size: 1.625rem;
      letter-spacing: .02em;
      color: var(--white); text-transform: uppercase;
    }
    .logo .bar { width: 4px; height: 24px; background: var(--lime-500); border-radius: 2px; }
    .logo .thin { font-weight: 400; opacity: .7; margin-left: -2px; }
    .nav-links { display: flex; gap: 4px; list-style: none; }
    .nav-links a {
      padding: 10px 16px; border-radius: var(--radius-md);
      font-size: .875rem; font-weight: 600;
      color: rgba(255,255,255,.7);
      transition: background var(--tr), color var(--tr);
      text-transform: uppercase; letter-spacing: .04em;
    }
    .nav-links a:hover { background: rgba(255,255,255,.06); color: var(--white); }
    .nav-cta { display: inline-flex; gap: 10px; align-items: center; }
    .nav-cta .icon-btn {
      width: 42px; height: 42px;
      border-radius: var(--radius-md);
      background: rgba(255,255,255,.06);
      display: inline-flex; align-items: center; justify-content: center;
      color: var(--white);
      transition: background var(--tr), color var(--tr);
    }
    .nav-cta .icon-btn:hover { background: var(--lime-500); color: var(--black); }
    .menu-toggle {
      display: none;
      width: 42px; height: 42px;
      border-radius: var(--radius-md);
      background: rgba(255,255,255,.06);
      align-items: center; justify-content: center;
      color: var(--white);
    }

    /* HERO */
    .hero {
      position: relative;
      background: var(--black);
      color: var(--white);
      padding: 80px 0 110px;
      overflow: hidden;
    }
    .hero::before {
      content: ""; position: absolute;
      top: 10%; right: -200px;
      width: 600px; height: 600px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255,230,0,.15), transparent 65%);
      filter: blur(40px);
      pointer-events: none;
    }
    .hero::after {
      content: ""; position: absolute;
      bottom: -200px; left: -100px;
      width: 500px; height: 500px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255,230,0,.08), transparent 60%);
      filter: blur(60px);
      pointer-events: none;
    }
    .hero-grid {
      position: relative; z-index: 1;
      display: grid;
      grid-template-columns: 1.1fr .9fr;
      gap: 60px;
      align-items: center;
    }
    .hero-content { max-width: 660px; }
    .hero h1 { color: var(--white); margin: 22px 0 24px; font-family: var(--font-display); font-weight: 400; }
    .hero h1 em { color: var(--lime-500); font-style: normal; }
    .hero p.lead {
      font-size: 1.125rem;
      color: rgba(255,255,255,.7);
      max-width: 540px;
      line-height: 1.6;
    }
    .hero-actions {
      display: flex; flex-wrap: wrap; gap: 12px;
      margin-top: 36px;
    }
    .hero-meta {
      margin-top: 36px;
      display: flex; gap: 24px; flex-wrap: wrap;
      color: rgba(255,255,255,.5);
      font-size: .8125rem;
      text-transform: uppercase; letter-spacing: .06em; font-weight: 600;
    }
    .hero-meta .meta-item { display: inline-flex; align-items: center; gap: 8px; }
    .hero-meta .lucide { width: 14px; height: 14px; color: var(--lime-500); }

    /* HERO VISUAL — orb athletic */
    .hero-visual {
      position: relative;
      width: 100%;
      max-width: 440px;
      height: 440px;
      margin-left: auto;
      margin-right: 16px;
      flex-shrink: 0;
    }
    .hero-glow {
      position: absolute;
      inset: -50px;
      background: radial-gradient(circle at 50% 50%, rgba(255,230,0,.35), transparent 60%);
      filter: blur(50px);
      border-radius: 50%;
      pointer-events: none;
      z-index: 0;
    }
    .hero-orb {
      position: absolute;
      inset: 8%;
      border-radius: 50%;
      background:
        radial-gradient(circle at 30% 25%, rgba(255,255,255,.05), transparent 55%),
        var(--gray-950);
      border: 1.5px solid rgba(255,230,0,.25);
      display: flex; align-items: center; justify-content: center;
      box-shadow:
        inset 0 -30px 60px rgba(0,0,0,.5),
        0 20px 40px rgba(0,0,0,.4);
      overflow: hidden;
      z-index: 1;
    }
    .hero-orb::before {
      content: "";
      position: absolute; inset: 12%;
      border-radius: 50%;
      border: 1px dashed rgba(255,230,0,.2);
    }
    .hero-orb::after {
      content: "";
      position: absolute; inset: 28%;
      border-radius: 50%;
      border: 1px dashed rgba(255,230,0,.12);
    }
    .hero-orb .icon-big {
      color: var(--lime-500);
      position: relative;
      z-index: 2;
      animation: float 5s ease-in-out infinite;
    }
    .hero-orb .icon-big .lucide {
      width: 120px; height: 120px;
      stroke-width: 1.6;
      filter: drop-shadow(0 0 30px rgba(255,230,0,.5));
    }
    @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }

    .hero-card {
      position: absolute;
      background: var(--gray-900);
      border: 1px solid rgba(255,255,255,.1);
      border-radius: var(--radius-md);
      padding: 12px 14px;
      display: inline-flex; align-items: center; gap: 10px;
      box-shadow: var(--shadow-lg);
      min-width: 160px;
      white-space: nowrap;
      z-index: 3;
    }
    .hero-card.c1 { top: 4%;  left: -8%; animation: floatCard 5s ease-in-out infinite; }
    .hero-card.c2 { top: 50%; right: -10%; transform: translateY(-50%); animation: floatCard 5s ease-in-out 1.5s infinite; }
    .hero-card.c3 { bottom: 4%; left: 8%; animation: floatCard 5s ease-in-out 3s infinite; }
    @keyframes floatCard {
      0%,100% { transform: translateY(0); }
      50%     { transform: translateY(-8px); }
    }
    /* Re-aplicar transform centrado al c2 dentro del keyframe */
    .hero-card.c2 { animation-name: floatCardCenter; }
    @keyframes floatCardCenter {
      0%,100% { transform: translateY(-50%); }
      50%     { transform: translateY(calc(-50% - 8px)); }
    }
    .hero-card .ic {
      width: 34px; height: 34px;
      border-radius: var(--radius-sm);
      background: var(--lime-500); color: var(--black);
      display: inline-flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .hero-card .ic .lucide { width: 16px; height: 16px; stroke-width: 2.5; }
    .hero-card .body strong { display: block; font-size: .8125rem; color: var(--white); font-weight: 700; line-height: 1.15; }
    .hero-card .body span { display: block; font-size: .6875rem; color: rgba(255,255,255,.5); text-transform: uppercase; letter-spacing: .05em; margin-top: 2px; }

    /* STATS STRIP */
    .stats {
      background: var(--gray-100);
      border-block: 1px solid var(--gray-200);
    }
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      padding: 0;
    }
    .stat {
      padding: 32px 24px;
      border-right: 1px solid var(--gray-200);
      text-align: center;
    }
    .stat:last-child { border-right: none; }
    .stat .num {
      font-family: var(--font-display);
      font-size: clamp(2rem, 3vw, 3rem);
      color: var(--gray-900);
      line-height: 1;
    }
    .stat .num em { color: var(--lime-600); font-style: normal; }
    .stat .label {
      font-size: .75rem;
      color: var(--gray-500);
      text-transform: uppercase;
      letter-spacing: .08em;
      font-weight: 700;
      margin-top: 8px;
    }

    /* SPLIT PATHS */
    .paths {
      padding: 110px 0;
    }
    .paths .head {
      text-align: center;
      max-width: 700px; margin: 0 auto 56px;
    }
    .paths .head h2 { margin: 16px 0 14px; }
    .paths-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
    }
    .path-card {
      position: relative;
      border-radius: var(--radius-xl);
      padding: 48px 40px;
      overflow: hidden;
      transition: transform var(--tr);
      cursor: pointer;
      display: block;
    }
    .path-card:hover { transform: translateY(-6px); }
    .path-card.b2c {
      background: linear-gradient(135deg, var(--lime-500) 0%, var(--lime-600) 100%);
      color: var(--black);
    }
    .path-card.b2b {
      background: linear-gradient(135deg, var(--gray-950) 0%, var(--gray-900) 100%);
      color: var(--white);
    }
    .path-card .ic-big {
      width: 64px; height: 64px;
      border-radius: var(--radius-md);
      display: inline-flex; align-items: center; justify-content: center;
      margin-bottom: 24px;
    }
    .path-card.b2c .ic-big { background: var(--black); color: var(--lime-500); }
    .path-card.b2b .ic-big { background: var(--lime-500); color: var(--black); }
    .path-card .ic-big .lucide { width: 32px; height: 32px; stroke-width: 2.5; }
    .path-card h3 { font-family: var(--font-display); font-size: 2rem; line-height: 1; text-transform: uppercase; margin-bottom: 12px; }
    .path-card.b2c h3 { color: var(--black); }
    .path-card.b2b h3 { color: var(--white); }
    .path-card p { font-size: .9375rem; line-height: 1.55; margin-bottom: 24px; }
    .path-card.b2c p { color: rgba(0,0,0,.7); }
    .path-card.b2b p { color: rgba(255,255,255,.65); }
    .path-card .features {
      list-style: none;
      margin-bottom: 32px;
      display: grid; gap: 8px;
    }
    .path-card .features li {
      display: flex; align-items: center; gap: 10px;
      font-size: .875rem; font-weight: 500;
    }
    .path-card .features .lucide { width: 16px; height: 16px; flex-shrink: 0; }
    .path-card.b2c .features li { color: var(--black); }
    .path-card.b2b .features li { color: rgba(255,255,255,.85); }
    .path-card .arrow {
      display: inline-flex; align-items: center; gap: 8px;
      font-weight: 700; text-transform: uppercase; letter-spacing: .04em;
      font-size: .875rem;
      transition: gap var(--tr);
    }
    .path-card:hover .arrow { gap: 14px; }
    .path-card.b2c .arrow { color: var(--black); }
    .path-card.b2b .arrow { color: var(--lime-500); }
    .path-card .corner-shape {
      position: absolute;
      top: -60px; right: -60px;
      width: 240px; height: 240px;
      border-radius: 50%;
      opacity: .15;
    }
    .path-card.b2c .corner-shape { background: var(--black); }
    .path-card.b2b .corner-shape { background: var(--lime-500); }

    /* CATEGORÍAS B2C */
    .section { padding: 100px 0; }
    .section-head {
      text-align: center;
      max-width: 700px; margin: 0 auto 56px;
    }
    .section-head h2 { margin: 16px 0 14px; }
    .section-head p { font-size: 1.0625rem; }
    .cat-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }
    .cat-card {
      background: var(--gray-50);
      border: 1px solid var(--gray-100);
      border-radius: var(--radius-lg);
      padding: 32px 24px;
      transition: transform var(--tr), border-color var(--tr), background var(--tr);
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }
    .cat-card::before {
      content: "";
      position: absolute;
      top: -40px; right: -40px;
      width: 140px; height: 140px;
      border-radius: 50%;
      background: var(--lime-500);
      opacity: 0;
      transition: opacity var(--tr);
    }
    .cat-card:hover { transform: translateY(-4px); border-color: var(--gray-900); background: var(--white); }
    .cat-card:hover::before { opacity: .12; }
    .cat-card .ic {
      width: 56px; height: 56px;
      border-radius: var(--radius-md);
      background: var(--black); color: var(--lime-500);
      display: inline-flex; align-items: center; justify-content: center;
      margin-bottom: 20px;
      position: relative; z-index: 1;
    }
    .cat-card .ic .lucide { width: 28px; height: 28px; stroke-width: 2; }
    .cat-card h3 { font-family: var(--font-display); font-size: 1.5rem; text-transform: uppercase; margin-bottom: 8px; position: relative; z-index: 1; }
    .cat-card p { font-size: .875rem; line-height: 1.5; margin-bottom: 16px; position: relative; z-index: 1; }
    .cat-card .more {
      display: inline-flex; align-items: center; gap: 6px;
      font-size: .8125rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em;
      color: var(--gray-900); position: relative; z-index: 1;
    }
    .cat-card .more .lucide { width: 14px; height: 14px; transition: transform var(--tr); }
    .cat-card:hover .more .lucide { transform: translateX(4px); }

    /* B2B SECTION (DARK) */
    .b2b-section {
      background: var(--black);
      color: var(--white);
      padding: 110px 0;
      position: relative;
      overflow: hidden;
    }
    .b2b-section::before {
      content: "";
      position: absolute;
      top: 30%; left: -100px;
      width: 400px; height: 400px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255,230,0,.1), transparent 65%);
      filter: blur(60px);
    }
    .b2b-grid {
      position: relative; z-index: 1;
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 16px;
    }
    .b2b-section .section-head h2 { color: var(--white); }
    .b2b-section .section-head p { color: rgba(255,255,255,.6); }
    .b2b-card {
      background: var(--gray-950);
      border: 1px solid rgba(255,255,255,.08);
      border-radius: var(--radius-lg);
      padding: 28px 24px;
      transition: border-color var(--tr), transform var(--tr);
    }
    .b2b-card:hover { border-color: var(--lime-500); transform: translateY(-3px); }
    .b2b-card .ic {
      width: 48px; height: 48px;
      border-radius: var(--radius-md);
      background: rgba(255,230,0,.12);
      color: var(--lime-500);
      display: inline-flex; align-items: center; justify-content: center;
      margin-bottom: 16px;
    }
    .b2b-card .ic .lucide { width: 24px; height: 24px; stroke-width: 2; }
    .b2b-card h3 { color: var(--white); font-size: 1.0625rem; margin-bottom: 6px; }
    .b2b-card p { font-size: .875rem; color: rgba(255,255,255,.55); line-height: 1.5; }
    .b2b-cta {
      margin-top: 56px;
      text-align: center;
    }

    /* CÓMO FUNCIONA */
    .how {
      background: var(--gray-50);
      border-block: 1px solid var(--gray-100);
    }
    .steps {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      counter-reset: step;
    }
    .step {
      background: var(--white);
      border: 1px solid var(--gray-100);
      border-radius: var(--radius-lg);
      padding: 36px 32px;
      position: relative;
      counter-increment: step;
      transition: border-color var(--tr), transform var(--tr);
    }
    .step:hover { border-color: var(--gray-900); transform: translateY(-3px); }
    .step::before {
      content: counter(step, decimal-leading-zero);
      position: absolute;
      top: 24px; right: 28px;
      font-family: var(--font-display);
      font-size: 3rem;
      color: var(--lime-500);
      line-height: 1;
      opacity: .25;
    }
    .step .ic {
      width: 56px; height: 56px;
      border-radius: var(--radius-md);
      background: var(--black); color: var(--lime-500);
      display: inline-flex; align-items: center; justify-content: center;
      margin-bottom: 20px;
    }
    .step .ic .lucide { width: 26px; height: 26px; stroke-width: 2.25; }
    .step h3 { font-family: var(--font-display); font-size: 1.5rem; text-transform: uppercase; margin-bottom: 10px; }
    .step p { font-size: .9375rem; line-height: 1.55; }

    /* FEATURED PRODUCTS */
    .featured-products {
      padding: 80px 0 100px;
      background: var(--gray-50);
      border-top: 1px solid var(--gray-100);
    }
    .fp-head {
      display: flex; justify-content: space-between; align-items: flex-end; gap: 24px;
      margin-bottom: 28px; flex-wrap: wrap;
    }
    .fp-eyebrow {
      display: inline-block; font-size: .75rem; font-weight: 700; letter-spacing: .12em;
      text-transform: uppercase; color: var(--lime-700); margin-bottom: 6px;
    }
    .fp-title {
      font-family: var(--font-display); font-size: 2.5rem; font-weight: 400; letter-spacing: .02em;
      line-height: 1.05; margin-bottom: 6px;
    }
    .fp-title em { color: var(--lime-700); font-style: normal; }
    .fp-sub { color: var(--gray-500); font-size: .9375rem; max-width: 520px; }
    .fp-allbtn {
      display: inline-flex; align-items: center; gap: 8px; font-weight: 700; font-size: .875rem;
      color: var(--black); padding: 10px 18px; border: 2px solid var(--black);
      border-radius: var(--radius-pill); transition: background .15s, color .15s, transform .15s;
    }
    .fp-allbtn:hover { background: var(--black); color: var(--lime-500); transform: translateY(-2px); }
    .fp-allbtn .lucide { width: 16px; height: 16px; }

    .fp-chips {
      display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 28px; padding-bottom: 22px;
      border-bottom: 1px solid var(--gray-200);
    }
    .fp-chip {
      display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px;
      background: var(--white); border: 1.5px solid var(--gray-200); border-radius: var(--radius-pill);
      font-size: .8125rem; font-weight: 600; color: var(--gray-700); transition: all .15s;
    }
    .fp-chip:hover { border-color: var(--black); background: var(--black); color: var(--lime-500); }
    .fp-chip-n {
      background: var(--gray-100); padding: 2px 8px; border-radius: var(--radius-pill);
      font-size: .6875rem; color: var(--gray-500);
    }
    .fp-chip:hover .fp-chip-n { background: var(--lime-500); color: var(--black); }

    .fp-grid {
      display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px;
    }
    @media (max-width: 980px) { .fp-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 720px) { .fp-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px) { .fp-grid { grid-template-columns: 1fr; } }

    .fp-card {
      background: var(--white); border: 1px solid var(--gray-200); border-radius: var(--radius-md);
      overflow: hidden; transition: transform .2s, box-shadow .2s, border-color .15s;
      display: flex; flex-direction: column; position: relative;
    }
    .fp-card:hover {
      transform: translateY(-6px); box-shadow: var(--shadow-lg); border-color: var(--lime-500);
    }
    .fp-card-img {
      aspect-ratio: 1; background: var(--gray-50); position: relative; overflow: hidden;
      display: flex; align-items: center; justify-content: center;
    }
    .fp-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
    .fp-card:hover .fp-card-img img { transform: scale(1.06); }
    .fp-tag, .fp-disc, .fp-stock {
      position: absolute; padding: 3px 10px; border-radius: var(--radius-pill);
      font-size: .6875rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em;
    }
    .fp-tag { top: 10px; left: 10px; background: var(--lime-500); color: var(--black); }
    .fp-disc { top: 10px; right: 10px; background: #DC2626; color: var(--white); }
    .fp-stock { bottom: 10px; left: 10px; background: rgba(220,38,38,.95); color: var(--white); font-size: .625rem; }

    .fp-card-info { padding: 14px; flex: 1; display: flex; flex-direction: column; }
    .fp-card-cat {
      font-size: .6875rem; color: var(--gray-500); text-transform: uppercase;
      letter-spacing: .08em; margin-bottom: 6px; font-weight: 600;
    }
    .fp-card-name {
      font-size: .9375rem; font-weight: 700; line-height: 1.3; color: var(--gray-900);
      margin-bottom: 8px; min-height: 38px;
    }
    .fp-card-rating {
      display: flex; align-items: center; gap: 5px; font-size: .75rem; color: var(--gray-500); margin-bottom: 10px;
    }
    .fp-stars { color: #FBBF24; letter-spacing: 1px; }
    .fp-card-price { display: flex; align-items: baseline; gap: 8px; margin-top: auto; }
    .fp-card-price strong { font-size: 1.0625rem; font-weight: 800; color: var(--black); }
    .fp-was { font-size: .75rem; color: var(--gray-400); text-decoration: line-through; font-weight: 500; }

    .fp-cta { text-align: center; margin-top: 36px; }
    .fp-cta .btn-dark {
      display: inline-flex; align-items: center; gap: 10px; padding: 16px 32px;
      background: var(--black); color: var(--lime-500); font-weight: 800; font-size: .9375rem;
      border-radius: var(--radius-pill); transition: transform .15s, box-shadow .15s;
    }
    .fp-cta .btn-dark:hover { transform: translateY(-2px); box-shadow: var(--shadow-lime); }
    .fp-cta .btn-dark .lucide { width: 20px; height: 20px; }

    /* CTA FINAL */
    .cta {
      padding: 110px 0;
    }
    .cta-card {
      background: var(--black);
      color: var(--white);
      border-radius: var(--radius-xl);
      padding: 80px 56px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .cta-card::before {
      content: "";
      position: absolute;
      top: -150px; right: -150px;
      width: 500px; height: 500px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255,230,0,.5), transparent 65%);
      filter: blur(40px);
    }
    .cta-card::after {
      content: "";
      position: absolute;
      bottom: -200px; left: -150px;
      width: 500px; height: 500px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255,230,0,.25), transparent 65%);
      filter: blur(60px);
    }
    .cta-card > * { position: relative; z-index: 1; }
    .cta-card h2 { color: var(--white); font-family: var(--font-display); font-weight: 400; max-width: 720px; margin: 18px auto 16px; line-height: 1; }
    .cta-card h2 em { color: var(--lime-500); font-style: normal; }
    .cta-card p { color: rgba(255,255,255,.6); font-size: 1.0625rem; max-width: 520px; margin: 0 auto 36px; }
    .cta-card .actions { display: inline-flex; gap: 12px; flex-wrap: wrap; justify-content: center; }

    /* FOOTER */
    .footer {
      background: var(--gray-950);
      color: rgba(255,255,255,.7);
      padding: 80px 0 32px;
    }
    .footer-grid {
      display: grid;
      grid-template-columns: 1.6fr 1fr 1fr 1fr;
      gap: 48px;
      padding-bottom: 56px;
      border-bottom: 1px solid rgba(255,255,255,.08);
    }
    .footer h4 {
      font-size: .75rem; text-transform: uppercase; letter-spacing: .1em;
      color: rgba(255,255,255,.4);
      margin-bottom: 18px; font-weight: 700;
    }
    .footer ul { list-style: none; display: grid; gap: 10px; }
    .footer ul a { font-size: .9375rem; color: rgba(255,255,255,.7); transition: color var(--tr); }
    .footer ul a:hover { color: var(--lime-500); }
    .footer-brand .logo {
      display: flex; align-items: center; gap: 12px;
      color: var(--white); margin-bottom: 18px;
      text-decoration: none;
    }
    .footer-brand .footer-logo img {
      width: 110px; height: 110px;
      object-fit: contain;
      display: block;
    }
    .footer-brand .footer-brandtext {
      font-family: 'Anton', 'Inter', sans-serif;
      letter-spacing: .04em;
      font-weight: 400;
      font-size: 1.5rem;
      color: var(--white);
    }
    .footer-brand .footer-brandtext .thin { font-weight: 400; opacity: .7; margin-left: 2px; }
    .footer-brand p { font-size: .9375rem; max-width: 320px; margin-bottom: 22px; color: rgba(255,255,255,.55); }
    .footer-brand .socials { display: flex; gap: 8px; }
    .footer-brand .socials a {
      width: 40px; height: 40px;
      border-radius: var(--radius-sm);
      background: rgba(255,255,255,.06);
      display: inline-flex; align-items: center; justify-content: center;
      color: rgba(255,255,255,.7);
      transition: background var(--tr), color var(--tr);
    }
    .footer-brand .socials a:hover { background: var(--lime-500); color: var(--black); transform: translateY(-2px); }
    .footer-brand .socials a .lucide { width: 18px; height: 18px; stroke-width: 2; }
    .footer-brand .socials a svg:not(.lucide) { width: 18px; height: 18px; }
    .footer-bottom {
      padding-top: 24px;
      display: flex; justify-content: space-between; flex-wrap: wrap;
      gap: 12px; font-size: .8125rem;
      color: rgba(255,255,255,.4);
    }

    /* WHATSAPP FAB */
    .fab-wsp {
      position: fixed;
      right: 24px; bottom: 24px;
      width: 60px; height: 60px;
      border-radius: 50%;
      background: #25D366;
      color: var(--white);
      display: inline-flex; align-items: center; justify-content: center;
      box-shadow: 0 12px 32px -8px rgba(37,211,102,.55);
      z-index: 200;
      transition: transform var(--tr);
    }
    .fab-wsp:hover { transform: scale(1.08); }
    .fab-wsp .lucide { width: 28px; height: 28px; }
    .fab-wsp::before {
      content: ""; position: absolute; inset: -6px;
      border-radius: 50%; border: 2px solid #25D366;
      animation: ring 2.4s ease-out infinite; opacity: 0;
    }
    @keyframes ring { 0%{transform:scale(.85);opacity:.7} 80%{transform:scale(1.4);opacity:0} 100%{transform:scale(1.4);opacity:0} }

    /* MOBILE MENU */
    .mobile-menu {
      position: fixed; inset: 76px 0 0 0;
      background: var(--black);
      z-index: 90;
      transform: translateY(-100%);
      transition: transform var(--tr);
      padding: 24px;
      border-top: 1px solid rgba(255,255,255,.08);
    }
    .mobile-menu.open { transform: translateY(0); }
    .mobile-menu ul { list-style: none; display: grid; gap: 4px; margin-bottom: 20px; }
    .mobile-menu ul a {
      display: block; padding: 14px 18px;
      border-radius: var(--radius-md);
      color: rgba(255,255,255,.8);
      font-weight: 600; text-transform: uppercase; letter-spacing: .04em; font-size: .875rem;
    }
    .mobile-menu ul a:hover { background: rgba(255,255,255,.06); color: var(--white); }

    /* REVEAL */
    .reveal { opacity: 0; transform: translateY(20px); transition: opacity .6s ease, transform .6s ease; }
    .reveal.visible { opacity: 1; transform: translateY(0); }

    /* RESPONSIVE */
    @media (max-width: 1024px) {
      .hero-grid { grid-template-columns: 1fr; gap: 48px; }
      .hero-visual { margin: 0 auto; max-width: 380px; height: 380px; }
      .stats-grid { grid-template-columns: repeat(2, 1fr); }
      .stat:nth-child(2) { border-right: none; }
      .stat:nth-child(1), .stat:nth-child(2) { border-bottom: 1px solid var(--gray-200); }
      .paths-grid { grid-template-columns: 1fr; }
      .cat-grid { grid-template-columns: repeat(2, 1fr); }
      .b2b-grid { grid-template-columns: repeat(2, 1fr); }
      .footer-grid { grid-template-columns: 1fr 1fr; }

    }
    @media (max-width: 768px) {
      .nav-links, .nav-cta .btn { display: none; }
      .menu-toggle { display: inline-flex; }
      .hero { padding: 56px 0 80px; }
      .section, .b2b-section, .paths, .cta { padding: 72px 0; }
      .steps { grid-template-columns: 1fr; }
      .b2b-grid { grid-template-columns: 1fr; }
      .cat-grid { grid-template-columns: 1fr; }
      .cta-card { padding: 56px 28px; }
      .footer-grid { grid-template-columns: 1fr; gap: 32px; }

      .hero-card.c3 { display: none; }
      .path-card { padding: 36px 28px; }
    }
  </style>
  <?= $customHead ?>
  <?php if ($customCss): ?><style><?= $customCss ?></style><?php endif; ?>
  <?php if ($faviconUrl): ?><link rel="icon" href="<?= e(asset_url($faviconUrl)) ?>"><?php endif; ?>
  <?php if ($pixel): ?>
  <!-- Meta Pixel -->
  <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','<?= e($pixel) ?>');fbq('track','PageView');</script>
  <?php endif; ?>
  <?php if ($ga): ?>
  <!-- GA4 -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
  <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e($ga) ?>');</script>
  <?php endif; ?>
</head>
<body>

  <!-- HEADER -->
  <header class="header">
    <div class="container">
      <nav class="nav">
        <a href="index.php" class="logo" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
          <?php
            $headerLogo = trim((string) setting('logo_url'));
            $headerLogoFile = APP_ROOT . '/assets/eiso-logo.png';
            if (!$headerLogo && is_file($headerLogoFile)) $headerLogo = 'assets/eiso-logo.png';
          ?>
          <?php if ($headerLogo): ?>
            <img src="<?= e(asset_url($headerLogo)) ?>" alt="<?= e($siteName) ?>" style="width:42px;height:42px;object-fit:contain;">
          <?php else: ?>
            <span class="bar"></span>
          <?php endif; ?>
          <span style="font-family:'Anton','Inter',sans-serif;letter-spacing:.04em;font-weight:400;font-size:1.5rem;color:var(--black);">EISO<span class="thin">SPORT</span></span>
        </a>

        <ul class="nav-links">
          <li><a href="#inicio">Inicio</a></li>
          <li><a href="#categorias">Productos</a></li>
          <li><a href="#empresas">Para empresas</a></li>
          <li><a href="#como-funciona">Cómo funciona</a></li>
          <li><a href="#contacto">Contacto</a></li>
        </ul>

        <div class="nav-cta">
          <a href="<?= e($wspLink) ?>" class="icon-btn" target="_blank" rel="noopener" aria-label="WhatsApp">
            <i data-lucide="message-circle"></i>
          </a>
          <a href="quiz.php" class="btn btn-lime">
            Diagnóstico gratis <i data-lucide="arrow-right"></i>
          </a>
          <button class="menu-toggle" id="menuToggle" aria-label="Menú">
            <i data-lucide="menu"></i>
          </button>
        </div>
      </nav>
    </div>
  </header>

  <div class="mobile-menu" id="mobileMenu">
    <ul>
      <li><a href="#inicio">Inicio</a></li>
      <li><a href="#categorias">Productos</a></li>
      <li><a href="#empresas">Para empresas</a></li>
      <li><a href="#como-funciona">Cómo funciona</a></li>
      <li><a href="#contacto">Contacto</a></li>
    </ul>
    <a href="quiz.php" class="btn btn-lime" style="width:100%">
      Diagnóstico gratis <i data-lucide="arrow-right"></i>
    </a>
  </div>

  <!-- HERO -->
  <section class="hero" id="inicio">
    <div class="container">
      <div class="hero-grid">
        <div class="hero-content reveal">
          <span class="eyebrow"><span class="dot"></span> Equipamiento de gimnasio profesional</span>
          <h1 class="display">Tu mejor versión<br>empieza con el<br><em>equipo correcto</em></h1>
          <p class="lead">
            Asesoramos y equipamos espacios desde un rincón en tu casa hasta un gimnasio comercial completo.
            Cuéntanos qué buscas y te recomendamos exactamente lo que necesitas.
          </p>

          <div class="hero-actions">
            <a href="quiz.php" class="btn btn-lime">
              Empezar mi diagnóstico <i data-lucide="zap"></i>
            </a>
            <a href="#categorias" class="btn btn-outline">
              Ver productos <i data-lucide="arrow-right"></i>
            </a>
          </div>

          <div class="hero-meta">
            <span class="meta-item"><i data-lucide="check"></i> Asesoría sin compromiso</span>
            <span class="meta-item"><i data-lucide="truck"></i> Entrega en todo Perú</span>
            <span class="meta-item"><i data-lucide="shield-check"></i> Garantía oficial</span>
          </div>
        </div>

        <div class="hero-visual reveal">
          <div class="hero-glow"></div>
          <div class="hero-orb">
            <div class="icon-big"><i data-lucide="dumbbell"></i></div>
          </div>

          <div class="hero-card c1">
            <span class="ic"><i data-lucide="home"></i></span>
            <div class="body">
              <strong>Para tu casa</strong>
              <span>Home gym</span>
            </div>
          </div>

          <div class="hero-card c2">
            <span class="ic"><i data-lucide="building-2"></i></span>
            <div class="body">
              <strong>Para tu negocio</strong>
              <span>Comercial</span>
            </div>
          </div>

          <div class="hero-card c3">
            <span class="ic"><i data-lucide="award"></i></span>
            <div class="body">
              <strong>Marcas top</strong>
              <span>Catálogo</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- STATS -->
  <section class="stats">
    <div class="container">
      <div class="stats-grid">
        <div class="stat">
          <div class="num"><em>8</em>+</div>
          <div class="label">Años en el mercado</div>
        </div>
        <div class="stat">
          <div class="num">500<em>+</em></div>
          <div class="label">Clientes satisfechos</div>
        </div>
        <div class="stat">
          <div class="num">200<em>+</em></div>
          <div class="label">Productos en catálogo</div>
        </div>
        <div class="stat">
          <div class="num">15<em>+</em></div>
          <div class="label">Marcas top representadas</div>
        </div>
      </div>
    </div>
  </section>

  <!-- DUAL PATH -->
  <section class="paths">
    <div class="container">
      <div class="head reveal">
        <span class="eyebrow dark"><span class="dot"></span> ¿Quién eres?</span>
        <h2>Elige <span class="lime">tu camino</span></h2>
        <p>Tenemos soluciones específicas según seas un usuario final o un negocio.</p>
      </div>

      <div class="paths-grid">
        <a href="quiz.php?path=b2c" class="path-card b2c reveal">
          <div class="corner-shape"></div>
          <div class="ic-big"><i data-lucide="home"></i></div>
          <h3>Para tu casa</h3>
          <p>Equipa tu propio espacio de entrenamiento. Te recomendamos los productos perfectos según tu objetivo, espacio y presupuesto.</p>
          <ul class="features">
            <li><i data-lucide="check-circle-2"></i> Recomendación personalizada en 2 minutos</li>
            <li><i data-lucide="check-circle-2"></i> Productos para todo presupuesto</li>
            <li><i data-lucide="check-circle-2"></i> Entrega e instalación a domicilio</li>
          </ul>
          <span class="arrow">Iniciar diagnóstico <i data-lucide="arrow-right"></i></span>
        </a>

        <a href="quiz.php?path=b2b" class="path-card b2b reveal">
          <div class="corner-shape"></div>
          <div class="ic-big"><i data-lucide="building-2"></i></div>
          <h3>Para tu negocio</h3>
          <p>Vas a abrir o renovar un gimnasio, box, hotel o estudio. Te diseñamos la propuesta integral según tu m², presupuesto y tipo de espacio.</p>
          <ul class="features">
            <li><i data-lucide="check-circle-2"></i> Asesoría comercial dedicada</li>
            <li><i data-lucide="check-circle-2"></i> Layout y propuesta integral</li>
            <li><i data-lucide="check-circle-2"></i> Financiamiento empresarial disponible</li>
          </ul>
          <span class="arrow">Solicitar consulta <i data-lucide="arrow-right"></i></span>
        </a>
      </div>
    </div>
  </section>

  <!-- CATEGORÍAS B2C -->
  <section class="section" id="categorias" style="background:var(--white);">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow dark"><span class="dot"></span> Equipa tu casa</span>
        <h2>Nuestras <span class="lime">categorías</span></h2>
        <p>Productos seleccionados para cada tipo de entrenamiento y nivel.</p>
      </div>

      <div class="cat-grid">
        <div class="cat-card reveal">
          <div class="ic"><i data-lucide="heart-pulse"></i></div>
          <h3>Cardio</h3>
          <p>Caminadoras, bicicletas indoor, elípticas y remos. Pierde grasa y mejora tu resistencia.</p>
          <a href="quiz.php?path=b2c" class="more">Ver opciones <i data-lucide="arrow-right"></i></a>
        </div>

        <div class="cat-card reveal">
          <div class="ic"><i data-lucide="dumbbell"></i></div>
          <h3>Fuerza</h3>
          <p>Mancuernas, barras, discos, racks y bancos. Construye músculo y fuerza real.</p>
          <a href="quiz.php?path=b2c" class="more">Ver opciones <i data-lucide="arrow-right"></i></a>
        </div>

        <div class="cat-card reveal">
          <div class="ic"><i data-lucide="zap"></i></div>
          <h3>Funcional</h3>
          <p>Kettlebells, TRX, bandas, sandbags. Entrenamiento dinámico para todo el cuerpo.</p>
          <a href="quiz.php?path=b2c" class="more">Ver opciones <i data-lucide="arrow-right"></i></a>
        </div>

        <div class="cat-card reveal">
          <div class="ic"><i data-lucide="leaf"></i></div>
          <h3>Recovery</h3>
          <p>Foam rollers, masajeadores, esterillas. Recupera mejor para entrenar más.</p>
          <a href="quiz.php?path=b2c" class="more">Ver opciones <i data-lucide="arrow-right"></i></a>
        </div>
      </div>
    </div>
  </section>

  <!-- B2B -->
  <section class="b2b-section" id="empresas">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow"><span class="dot"></span> Equipamos tu negocio</span>
        <h2 style="color:var(--white);">Soluciones para <span class="lime">cada espacio</span></h2>
        <p>Acompañamos tu proyecto desde el plano hasta el día de inauguración.</p>
      </div>

      <div class="b2b-grid">
        <div class="b2b-card reveal">
          <div class="ic"><i data-lucide="building-2"></i></div>
          <h3>Gimnasios comerciales</h3>
          <p>Equipamiento completo para gyms de barrio o cadenas. Layouts optimizados, equipos de alto tráfico.</p>
        </div>
        <div class="b2b-card reveal">
          <div class="ic"><i data-lucide="flame"></i></div>
          <h3>Boxes de CrossFit</h3>
          <p>Racks, plataformas, barras olímpicas, kettlebells y todo lo necesario para tu box funcional.</p>
        </div>
        <div class="b2b-card reveal">
          <div class="ic"><i data-lucide="sparkles"></i></div>
          <h3>Estudios boutique</h3>
          <p>Yoga, spinning, boxing, pilates. Equipos premium para experiencias de alto valor.</p>
        </div>
        <div class="b2b-card reveal">
          <div class="ic"><i data-lucide="briefcase"></i></div>
          <h3>Gym corporativo</h3>
          <p>Equipa el gym de tu empresa. Soluciones llave en mano para amenidades del personal.</p>
        </div>
        <div class="b2b-card reveal">
          <div class="ic"><i data-lucide="hotel"></i></div>
          <h3>Hoteles y residencias</h3>
          <p>Espacios de fitness para huéspedes y residentes. Equipos compactos y de bajo mantenimiento.</p>
        </div>
        <div class="b2b-card reveal">
          <div class="ic"><i data-lucide="stethoscope"></i></div>
          <h3>Fisioterapia & rehab</h3>
          <p>Equipamiento clínico para centros de rehabilitación, fisioterapia y entrenamiento médico.</p>
        </div>
      </div>

      <div class="b2b-cta">
        <a href="quiz.php?path=b2b" class="btn btn-lime">
          Solicitar consulta empresarial <i data-lucide="arrow-right"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- CÓMO FUNCIONA -->
  <section class="section how" id="como-funciona">
    <div class="container">
      <div class="section-head reveal">
        <span class="eyebrow dark"><span class="dot"></span> El proceso</span>
        <h2>Tres pasos para tu <span class="lime">setup ideal</span></h2>
        <p>Sin complicaciones, sin compromisos. Solo recomendaciones útiles.</p>
      </div>

      <div class="steps">
        <div class="step reveal">
          <div class="ic"><i data-lucide="clipboard-list"></i></div>
          <h3>Cuéntanos</h3>
          <p>Responde un diagnóstico corto sobre tu objetivo, espacio y presupuesto. Toma menos de 2 minutos.</p>
        </div>
        <div class="step reveal">
          <div class="ic"><i data-lucide="sparkles"></i></div>
          <h3>Recibe propuesta</h3>
          <p>Te enviamos productos recomendados (o un layout completo si eres negocio) ajustados a tu caso.</p>
        </div>
        <div class="step reveal">
          <div class="ic"><i data-lucide="truck"></i></div>
          <h3>Entregamos e instalamos</h3>
          <p>Coordinamos la entrega y el montaje. Listo para que arranques a entrenar (u operar).</p>
        </div>
      </div>
    </div>
  </section>

  <!-- PRODUCTOS DESTACADOS -->
  <section class="featured-products">
    <div class="container">
      <div class="fp-head">
        <div>
          <span class="fp-eyebrow">● Lo más vendido</span>
          <h2 class="fp-title">Productos <em>destacados</em></h2>
          <p class="fp-sub">Los favoritos del último mes. Calidad probada, en stock y listos para enviar.</p>
        </div>
        <a href="productos.php" class="fp-allbtn">Ver todo el catálogo <i data-lucide="arrow-right"></i></a>
      </div>

      <!-- Chips de filtro rápido por categoría -->
      <div class="fp-chips">
        <a href="productos.php" class="fp-chip">Todos</a>
        <?php foreach ($featuredCats as $fc):
          $catLbl = $LABELS['category'][$fc['category']] ?? $fc['category']; ?>
          <a href="productos.php?cat=<?= e($fc['category']) ?>" class="fp-chip">
            <?= e($catLbl) ?> <span class="fp-chip-n"><?= (int)$fc['n'] ?></span>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- Grid de productos destacados -->
      <div class="fp-grid">
        <?php foreach ($featuredProducts as $p):
          $catLbl = $LABELS['category'][$p['category']] ?? $p['category'];
          $rating = (float)($p['avg_rating'] ?: 4.7);
          $hasDisc = $p['precio_antes'] && $p['precio_antes'] > $p['precio_actual'];
          $disc = $hasDisc ? round((1 - ($p['precio_actual']/$p['precio_antes'])) * 100) : 0;
          $stockLow = $p['stock'] > 0 && $p['stock'] <= 5;
        ?>
          <a href="producto.php?slug=<?= e($p['slug']) ?>" class="fp-card">
            <div class="fp-card-img">
              <img src="<?= e(asset_url($p['imagen_principal'])) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
              <?php if ($p['tag']): ?><span class="fp-tag"><?= e($p['tag']) ?></span><?php endif; ?>
              <?php if ($hasDisc): ?><span class="fp-disc">-<?= $disc ?>%</span><?php endif; ?>
              <?php if ($stockLow): ?><span class="fp-stock">Quedan <?= (int)$p['stock'] ?></span><?php endif; ?>
            </div>
            <div class="fp-card-info">
              <span class="fp-card-cat"><?= e($catLbl) ?></span>
              <h4 class="fp-card-name"><?= e($p['name']) ?></h4>
              <div class="fp-card-rating">
                <span class="fp-stars"><?= str_repeat('★', round($rating)) . str_repeat('☆', 5 - round($rating)) ?></span>
                <span><?= number_format($rating, 1) ?></span>
              </div>
              <div class="fp-card-price">
                <?php if ($p['precio_actual']): ?>
                  <strong>S/ <?= number_format($p['precio_actual'], 2) ?></strong>
                  <?php if ($hasDisc): ?><span class="fp-was">S/ <?= number_format($p['precio_antes'], 2) ?></span><?php endif; ?>
                <?php else: ?>
                  <strong style="font-size:.875rem;color:var(--gray-700);">Solicitar precio</strong>
                <?php endif; ?>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- CTA a catálogo completo -->
      <div class="fp-cta">
        <a href="productos.php" class="btn btn-dark">
          <i data-lucide="layout-grid"></i> Ver los 233 productos del catálogo
        </a>
      </div>
    </div>
  </section>

  <!-- CTA FINAL -->
  <section class="cta">
    <div class="container">
      <div class="cta-card reveal">
        <span class="eyebrow"><span class="dot"></span> Diagnóstico gratuito</span>
        <h2 class="display">Listo para <em>entrenar</em><br>como te lo mereces</h2>
        <p>Empieza el diagnóstico y en pocos clics te diremos exactamente qué necesitas. Sin spam, sin compromiso.</p>
        <div class="actions">
          <a href="quiz.php" class="btn btn-lime">
            Empezar diagnóstico <i data-lucide="zap"></i>
          </a>
          <a href="<?= e($wspLink) ?>" class="btn btn-outline" target="_blank" rel="noopener">
            <i data-lucide="message-circle"></i> Hablar por WhatsApp
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer" id="contacto">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <?php
            // Logo del footer: prioriza footer_logo_url, fallback al logo_url normal
            $footerLogo = trim((string) setting('footer_logo_url'));
            if ($footerLogo === '') $footerLogo = trim((string) setting('logo_url'));
            $footerLogoFile = APP_ROOT . '/assets/eiso-logo.png';
            if ($footerLogo === '' && is_file($footerLogoFile)) $footerLogo = 'assets/eiso-logo.png';

            // URLs de redes sociales desde settings (vacías o # = no se muestra el ícono)
            $instaUrl = trim((string) setting('instagram_url'));
            $fbUrl    = trim((string) setting('facebook_url'));
            $ttUrl    = trim((string) setting('tiktok_url'));
            $ytUrl    = trim((string) setting('youtube_url'));
            $valid = fn($u) => $u !== '' && $u !== '#' && $u !== 'http://#';
          ?>
          <a href="index.php" class="logo footer-logo" aria-label="<?= e($siteName) ?>">
            <?php if ($footerLogo): ?>
              <img src="<?= e(asset_url($footerLogo)) ?>" alt="<?= e($siteName) ?>">
            <?php else: ?>
              <span class="footer-brandtext">EISO<span class="thin">SPORT</span></span>
            <?php endif; ?>
          </a>
          <p>Equipamiento de gimnasio para casa y negocios. Asesoría profesional, productos curados, entrega en todo Perú.</p>
          <div class="socials">
            <?php if ($valid($instaUrl)): ?>
              <a href="<?= e($instaUrl) ?>" target="_blank" rel="noopener" aria-label="Instagram">
                <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                  <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24s3.668-.014 4.948-.072c4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/>
                </svg>
              </a>
            <?php endif; ?>
            <?php if ($valid($fbUrl)): ?>
              <a href="<?= e($fbUrl) ?>" target="_blank" rel="noopener" aria-label="Facebook">
                <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                  <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                </svg>
              </a>
            <?php endif; ?>
            <?php if ($valid($ttUrl)): ?>
              <a href="<?= e($ttUrl) ?>" target="_blank" rel="noopener" aria-label="TikTok">
                <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                  <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5.8 20.1a6.34 6.34 0 0 0 10.86-4.43V8.99a8.16 8.16 0 0 0 4.77 1.52V7.07a4.85 4.85 0 0 1-1.84-.38z"/>
                </svg>
              </a>
            <?php endif; ?>
            <?php if ($valid($ytUrl)): ?>
              <a href="<?= e($ytUrl) ?>" target="_blank" rel="noopener" aria-label="YouTube">
                <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                  <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                </svg>
              </a>
            <?php endif; ?>
            <a href="<?= e($wspLink) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
              <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
              </svg>
            </a>
          </div>
        </div>

        <div>
          <h4>Productos</h4>
          <ul>
            <li><a href="quiz.php?path=b2c">Cardio</a></li>
            <li><a href="quiz.php?path=b2c">Fuerza</a></li>
            <li><a href="quiz.php?path=b2c">Funcional</a></li>
            <li><a href="quiz.php?path=b2c">Recovery</a></li>
          </ul>
        </div>

        <div>
          <h4>Empresas</h4>
          <ul>
            <li><a href="quiz.php?path=b2b">Gimnasios comerciales</a></li>
            <li><a href="quiz.php?path=b2b">Boxes CrossFit</a></li>
            <li><a href="quiz.php?path=b2b">Hoteles & residencias</a></li>
            <li><a href="quiz.php?path=b2b">Asesoría integral</a></li>
          </ul>
        </div>

        <div>
          <h4>Contacto</h4>
          <ul>
            <li><a href="mailto:hola@eisosport.com"><i data-lucide="mail" style="width:14px;height:14px;display:inline;vertical-align:-2px;margin-right:6px;"></i>hola@eisosport.com</a></li>
            <li><a href="<?= e($wspLink) ?>" target="_blank"><i data-lucide="phone" style="width:14px;height:14px;display:inline;vertical-align:-2px;margin-right:6px;"></i><?= e(setting('phone_display', '+51 950 316 207')) ?></a></li>
            <li><a href="#"><i data-lucide="map-pin" style="width:14px;height:14px;display:inline;vertical-align:-2px;margin-right:6px;"></i>Lima, Perú</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; 2026 Eiso Sport. Todos los derechos reservados.</span>
        <div style="display:flex; gap:18px;">
          <a href="#">Privacidad</a>
          <a href="#">Términos</a>
        </div>
      </div>
    </div>
  </footer>

  <a href="<?= e($wspLink) ?>" class="fab-wsp" target="_blank" rel="noopener" aria-label="WhatsApp">
    <i data-lucide="message-circle"></i>
  </a>

  <script>
    lucide.createIcons();
    const toggle=document.getElementById('menuToggle');
    const menu=document.getElementById('mobileMenu');
    if(toggle&&menu){
      toggle.addEventListener('click',()=>{
        menu.classList.toggle('open');
        const icon=menu.classList.contains('open')?'x':'menu';
        toggle.innerHTML=`<i data-lucide="${icon}"></i>`;
        lucide.createIcons();
      });
      menu.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{
        menu.classList.remove('open');
        toggle.innerHTML=`<i data-lucide="menu"></i>`;
        lucide.createIcons();
      }));
    }
    const io=new IntersectionObserver(es=>es.forEach(e=>{
      if(e.isIntersecting){e.target.classList.add('visible');io.unobserve(e.target);}
    }),{threshold:.12});
    document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
  </script>
<?= $customBody ?>
</body>
</html>
