<?php
require __DIR__ . '/includes/bootstrap.php';

// Intenta leer el producto JAU-002 de la BD para precio dinámico; si no existe, usa fallback.
$product = Database::one("SELECT * FROM products WHERE sku = 'JAU-002' OR slug = 'jaula-crossover-con-smith-machine' LIMIT 1") ?: [];
$priceNow  = (float)($product['precio_actual'] ?? 2499.90);
$priceWas  = (float)($product['precio_antes']  ?? 3200.00);
$discount  = $priceWas > $priceNow ? round((1 - $priceNow/$priceWas) * 100) : 22;

$siteName  = setting('site_name', 'Eiso Sport');
$logoUrl   = setting('logo_url', 'assets/img/logo.png');
$wspNumber = preg_replace('/\D/', '', (string) setting('whatsapp_number', '51950316207'));
$wspMsg    = "Hola Eiso Sport, vengo de la landing. Quiero la Jaula Crossover con Smith Machine.";
$wspLink   = 'https://wa.me/' . $wspNumber . '?text=' . urlencode($wspMsg);
$customCss = trim((string) setting('custom_css'));
$customHead= trim((string) setting('custom_head_html'));
$customBody= trim((string) setting('custom_body_html'));

$pixel  = trim((string) setting('meta_pixel_id'));
$gaId   = trim((string) setting('ga_measurement_id'));

// Paths de fotos del producto (subir a /assets/uploads/landings/jaula-smith/)
$IMG = 'assets/uploads/landings/jaula-smith/';
$photos = [
  $IMG.'01-vista-completa.jpg'    => 'Vista frontal completa',
  $IMG.'10-vista-lateral.jpg'     => 'Vista lateral con barra olímpica',
  $IMG.'02-barras-dominadas.jpg'  => 'Barras de dominadas multi-grip',
  $IMG.'03-cables-poleas.jpg'     => 'Soporte press banca + cables',
  $IMG.'11-poleas-18niveles.jpg'  => 'Polea de 18 niveles (ambos lados)',
  $IMG.'04-pesas-bloques.jpg'     => 'Bloques de pesas integrados (73 kg × 2) + land mine',
  $IMG.'05-bench-press.jpg'       => 'Soporte de seguridad para sentadilla libre',
  $IMG.'06-plataforma-pies.jpg'   => 'Pisadera para remo bajo',
  $IMG.'07-agarres-bandas.jpg'    => 'Agarres doble asa premium',
  $IMG.'08-detalle-base.jpg'      => 'Porta discos olímpicos lateral',
  $IMG.'09-seguros-rojos.jpg'     => 'Seguros para barra Smith',
];
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Jaula Crossover con Smith Machine — Tu gimnasio completo en casa | <?= e($siteName) ?></title>
<meta name="description" content="La Jaula Smith Eiso te da un gimnasio completo en casa. 73 kg x 2 en bloques, 280 kg de carga máxima, Smith machine guiada, crossover doble polea y barra de dominadas. Envío a todo Perú.">
<meta property="og:title" content="Jaula Crossover con Smith Machine — <?= e($siteName) ?>">
<meta property="og:description" content="Tu gimnasio completo en casa con Smith machine guiada, doble polea, dominadas y bloques de pesas integrados.">
<meta property="og:image" content="<?= e($IMG.'01-vista-completa.jpg') ?>">
<meta property="og:type" content="product">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<?= $customHead ?>

<?php if ($pixel): ?>
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '<?= e($pixel) ?>'); fbq('track', 'PageView'); fbq('track','ViewContent',{content_name:'Jaula Smith Landing',value:<?= $priceNow ?>,currency:'PEN'});
</script>
<?php endif; ?>

<style>
  :root{
    --black:#0A0A0A; --white:#fff;
    --gray-50:#FAFAFA; --gray-100:#F4F4F5; --gray-200:#E5E5E5;
    --gray-300:#D4D4D8; --gray-400:#A1A1AA; --gray-500:#71717A;
    --gray-600:#52525B; --gray-700:#3F3F46; --gray-800:#27272A; --gray-900:#18181B;
    --lime-50:#FEFCE8; --lime-300:#FFEB66; --lime-500:#FFE600; --lime-600:#FFD400; --lime-700:#A88E00;
    --red-500:#EF4444; --green-500:#22C55E; --blue-600:#2563EB;
    --r-sm:8px; --r-md:14px; --r-lg:20px;
    --shadow-sm:0 1px 2px rgba(0,0,0,.04);
    --shadow-md:0 4px 16px rgba(0,0,0,.08);
    --shadow-lg:0 12px 40px rgba(0,0,0,.12);
  }
  *{box-sizing:border-box;margin:0;padding:0}
  html{scroll-behavior:smooth}
  body{font-family:'Inter',sans-serif;color:var(--gray-900);background:var(--gray-50);line-height:1.5;-webkit-font-smoothing:antialiased}
  img{max-width:100%;display:block}
  a{color:inherit;text-decoration:none}
  .container{max-width:1240px;margin:0 auto;padding:0 20px}
  h1,h2,h3,h4,.anton{font-family:'Anton',sans-serif;font-weight:400;letter-spacing:.02em;line-height:1.05}
  h2.section-title{font-size:clamp(2rem,5vw,3.25rem);text-transform:uppercase;text-align:center;margin-bottom:14px}
  .section-sub{text-align:center;color:var(--gray-600);font-size:1.0625rem;margin-bottom:48px;max-width:680px;margin-left:auto;margin-right:auto}
  .btn{display:inline-flex;align-items:center;gap:10px;padding:16px 28px;border-radius:12px;font-weight:700;font-size:1rem;transition:transform .15s,box-shadow .15s;cursor:pointer;border:0;font-family:inherit;text-transform:uppercase;letter-spacing:.04em}
  .btn:hover{transform:translateY(-2px);box-shadow:var(--shadow-md)}
  .btn-primary{background:var(--lime-500);color:var(--black);box-shadow:0 4px 16px rgba(255,230,0,.4)}
  .btn-primary:hover{background:var(--lime-600);box-shadow:0 8px 24px rgba(255,230,0,.55)}
  .btn-wsp{background:#25D366;color:var(--white);box-shadow:0 4px 16px rgba(37,211,102,.4)}
  .btn-wsp:hover{background:#1DA851}
  .btn-ghost{background:transparent;border:2px solid var(--gray-300);color:var(--gray-900)}
  .btn-ghost:hover{border-color:var(--black);background:var(--white)}
  .btn-dark{background:var(--black);color:var(--white)}
  .btn-dark:hover{background:var(--gray-800)}

  /* TOPBAR */
  .topbar{background:var(--gray-900);color:var(--white);font-size:.8125rem;padding:8px 0;text-align:center;border-bottom:1px solid var(--gray-800)}
  .topbar strong{color:var(--lime-500)}
  header.nav{background:var(--black);border-bottom:1px solid var(--gray-800);position:sticky;top:0;z-index:50}
  header.nav .container{display:flex;align-items:center;justify-content:space-between;padding-top:14px;padding-bottom:14px;gap:24px}
  header.nav .logo{display:flex;align-items:center;flex-shrink:0}
  header.nav .logo img{height:48px;width:auto;display:block}
  header.nav .right{display:flex;align-items:center;gap:28px;margin-left:auto}
  header.nav .links{display:flex;gap:28px;font-weight:600;font-size:.9375rem;align-items:center}
  header.nav .links a{color:var(--gray-300);transition:color .15s}
  header.nav .links a:hover{color:var(--lime-500)}
  header.nav .right .btn-primary{padding:11px 22px;font-size:.8125rem}
  @media (max-width:900px){
    header.nav .links{display:none}
    header.nav .right{gap:12px}
  }

  /* HERO */
  .hero{padding:48px 0 32px;background:linear-gradient(180deg,var(--white) 0%,var(--gray-50) 100%);border-bottom:1px solid var(--gray-200);position:relative;overflow:hidden}
  .hero::before{content:'';position:absolute;top:-100px;right:-100px;width:400px;height:400px;background:radial-gradient(closest-side,var(--lime-500),transparent);opacity:.18;border-radius:50%;pointer-events:none}
  .hero .grid{display:grid;grid-template-columns:1.1fr 1fr;gap:56px;align-items:center;position:relative;z-index:1}
  @media (max-width:900px){ .hero .grid{grid-template-columns:1fr;gap:32px} }
  .hero .eyebrow{display:inline-flex;align-items:center;gap:8px;background:var(--lime-500);color:var(--black);padding:6px 14px;border-radius:999px;font-size:.75rem;font-weight:800;text-transform:uppercase;letter-spacing:.08em;margin-bottom:18px}
  .hero h1{font-size:clamp(2.5rem,6vw,4.5rem);text-transform:uppercase;margin-bottom:18px}
  .hero h1 .yellow{background:linear-gradient(180deg,transparent 60%,var(--lime-500) 60%);padding:0 4px}
  .hero p.lead{font-size:1.1875rem;color:var(--gray-700);margin-bottom:28px;max-width:560px}
  .price-block{display:flex;align-items:baseline;gap:14px;margin-bottom:8px;flex-wrap:wrap}
  .price-now{font-family:'Anton',sans-serif;font-size:3.5rem;line-height:1}
  .price-was{font-size:1.25rem;color:var(--gray-400);text-decoration:line-through;font-weight:600}
  .price-tag{background:var(--red-500);color:var(--white);padding:4px 10px;border-radius:6px;font-size:.875rem;font-weight:800}
  .price-info{font-size:.9375rem;color:var(--gray-600);margin-bottom:24px}
  .hero .ctas{display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap}
  .hero .badges{display:flex;gap:18px;font-size:.8125rem;color:var(--gray-600);flex-wrap:wrap}
  .hero .badges span{display:inline-flex;align-items:center;gap:6px}
  .hero .badges i{width:16px;height:16px;color:var(--lime-700)}
  .hero-img{position:relative;border-radius:var(--r-lg);overflow:hidden;background:var(--white);box-shadow:var(--shadow-lg);aspect-ratio:4/5}
  .hero-img img{width:100%;height:100%;object-fit:cover}
  .hero-img .badge-corner{position:absolute;top:18px;left:18px;background:var(--black);color:var(--lime-500);padding:8px 14px;border-radius:8px;font-family:'Anton',sans-serif;font-size:1rem;letter-spacing:.06em}

  /* TRUST BAR */
  .trust{background:var(--white);border-bottom:1px solid var(--gray-200);padding:18px 0}
  .trust .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;align-items:center}
  @media (max-width:780px){ .trust .grid{grid-template-columns:repeat(2,1fr)} }
  .trust .item{display:flex;align-items:center;gap:10px;justify-content:center;font-size:.875rem;font-weight:600;color:var(--gray-700)}
  .trust .item i{width:20px;height:20px;color:var(--green-500);flex-shrink:0}
  .trust .item.shalom svg{flex-shrink:0}

  /* SECCIONES */
  section.block{padding:72px 0}
  section.block.alt{background:var(--white)}

  /* BENEFICIOS */
  .benefits-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
  @media (max-width:900px){ .benefits-grid{grid-template-columns:repeat(2,1fr)} }
  @media (max-width:560px){ .benefits-grid{grid-template-columns:1fr} }
  .benefit-card{background:var(--white);padding:32px 24px;border-radius:var(--r-lg);border:1px solid var(--gray-200);transition:all .2s;position:relative;overflow:hidden}
  .benefit-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-md);border-color:var(--lime-500)}
  .benefit-card .ic{width:54px;height:54px;background:var(--lime-500);border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:18px}
  .benefit-card .ic i{width:28px;height:28px;color:var(--black);stroke-width:2.5}
  .benefit-card h3{font-family:'Inter',sans-serif;font-size:1.1875rem;font-weight:800;margin-bottom:10px}
  .benefit-card p{color:var(--gray-600);font-size:.9375rem;line-height:1.6}

  /* GALERÍA */
  .gallery{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
  @media (max-width:780px){ .gallery{grid-template-columns:repeat(2,1fr)} }
  .gal-item{position:relative;border-radius:var(--r-md);overflow:hidden;background:var(--gray-100);aspect-ratio:1;cursor:pointer;border:1px solid var(--gray-200)}
  .gal-item img{width:100%;height:100%;object-fit:cover;transition:transform .35s}
  .gal-item:hover img{transform:scale(1.06)}
  .gal-item .cap{position:absolute;left:0;right:0;bottom:0;background:linear-gradient(transparent,rgba(0,0,0,.85));color:var(--white);padding:24px 14px 12px;font-size:.8125rem;font-weight:600;opacity:0;transition:opacity .2s}
  .gal-item:hover .cap{opacity:1}
  .gal-fallback{display:flex;align-items:center;justify-content:center;width:100%;height:100%;background:var(--gray-100);color:var(--gray-400);font-size:.75rem;text-align:center;padding:8px;font-weight:500}

  /* CARACTERÍSTICAS */
  .specs-wrap{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start}
  @media (max-width:900px){ .specs-wrap{grid-template-columns:1fr} }
  .specs-table{background:var(--white);border-radius:var(--r-lg);border:1px solid var(--gray-200);overflow:hidden}
  .specs-table .row{display:grid;grid-template-columns:1fr 1fr;gap:0;border-bottom:1px solid var(--gray-100);padding:14px 22px;font-size:.9375rem}
  .specs-table .row:last-child{border-bottom:0}
  .specs-table .row strong{color:var(--gray-900);font-weight:700}
  .specs-table .row span{color:var(--gray-700)}
  .specs-side h3{font-family:'Anton',sans-serif;font-size:1.875rem;text-transform:uppercase;margin-bottom:16px}
  .specs-side p{color:var(--gray-700);font-size:1.0625rem;margin-bottom:22px}
  .specs-side ul{list-style:none}
  .specs-side ul li{padding:10px 0;display:flex;gap:12px;align-items:flex-start;color:var(--gray-700)}
  .specs-side ul li i{width:20px;height:20px;color:var(--lime-700);flex-shrink:0;margin-top:2px}

  /* EJERCICIOS */
  .exercises-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
  @media (max-width:900px){ .exercises-grid{grid-template-columns:repeat(2,1fr)} }
  @media (max-width:480px){ .exercises-grid{grid-template-columns:1fr} }
  .ex-card{background:var(--white);padding:18px;border:1px solid var(--gray-200);border-radius:var(--r-md);text-align:center;transition:all .2s}
  .ex-card:hover{border-color:var(--lime-500);background:var(--lime-50);transform:translateY(-2px)}
  .ex-card .ic{width:48px;height:48px;background:var(--gray-100);border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px}
  .ex-card .ic i{width:26px;height:26px;color:var(--gray-800);stroke-width:2}
  .ex-card strong{display:block;font-size:.9375rem;font-weight:700;margin-bottom:4px}
  .ex-card span{font-size:.75rem;color:var(--gray-500)}

  /* TESTIMONIOS */
  .testimonials{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
  @media (max-width:900px){ .testimonials{grid-template-columns:1fr} }
  .test-card{background:var(--white);padding:28px 24px;border-radius:var(--r-lg);border:1px solid var(--gray-200);position:relative}
  .test-card .stars{color:#FFD700;margin-bottom:14px;font-size:1.125rem}
  .test-card .quote{font-size:.9375rem;color:var(--gray-700);line-height:1.7;margin-bottom:20px;min-height:130px}
  .test-card .author{display:flex;align-items:center;gap:12px;border-top:1px solid var(--gray-100);padding-top:16px}
  .test-card .avatar{width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--lime-500),var(--lime-600));display:flex;align-items:center;justify-content:center;font-family:'Anton',sans-serif;color:var(--black);font-size:1.125rem;flex-shrink:0}
  .test-card .info strong{display:block;font-size:.9375rem;font-weight:700}
  .test-card .info span{font-size:.75rem;color:var(--gray-500)}
  .test-card .verified{position:absolute;top:18px;right:18px;background:var(--green-500);color:var(--white);font-size:.625rem;font-weight:800;padding:3px 8px;border-radius:999px;text-transform:uppercase;letter-spacing:.05em}

  /* COMPARATIVA */
  .compare-card{background:linear-gradient(135deg,var(--black) 0%,var(--gray-900) 100%);color:var(--white);padding:48px;border-radius:var(--r-lg);position:relative;overflow:hidden}
  .compare-card::before{content:'';position:absolute;top:-50px;right:-50px;width:300px;height:300px;background:radial-gradient(closest-side,var(--lime-500),transparent);opacity:.15;border-radius:50%}
  .compare-grid{display:grid;grid-template-columns:1fr 80px 1fr;gap:24px;align-items:center;position:relative;z-index:1}
  @media (max-width:780px){ .compare-grid{grid-template-columns:1fr;text-align:center} }
  .compare-side{padding:24px;border-radius:14px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1)}
  .compare-side.win{background:rgba(255,230,0,.12);border-color:var(--lime-500)}
  .compare-side h4{font-family:'Anton',sans-serif;font-size:1.5rem;text-transform:uppercase;margin-bottom:14px;letter-spacing:.04em}
  .compare-side .num{font-family:'Anton',sans-serif;font-size:3rem;line-height:1;color:var(--lime-500);margin-bottom:8px}
  .compare-side .num.gray{color:var(--gray-400)}
  .compare-side ul{list-style:none;margin-top:14px}
  .compare-side ul li{padding:6px 0;font-size:.9375rem;color:var(--gray-300);display:flex;gap:8px;align-items:flex-start}
  .compare-side ul li i{width:14px;height:14px;flex-shrink:0;margin-top:5px}
  .compare-side.win ul li i{color:var(--lime-500)}
  .compare-vs{font-family:'Anton',sans-serif;font-size:2rem;color:var(--lime-500);text-align:center}
  @media (max-width:780px){ .compare-vs{display:none} }

  /* FAQ */
  .faq-list{max-width:780px;margin:0 auto}
  .faq-item{background:var(--white);border:1px solid var(--gray-200);border-radius:var(--r-md);margin-bottom:12px;overflow:hidden}
  .faq-q{padding:20px 24px;cursor:pointer;display:flex;align-items:center;justify-content:space-between;font-weight:700;font-size:1rem;background:var(--white);transition:background .15s}
  .faq-q:hover{background:var(--gray-50)}
  .faq-q i{transition:transform .2s;color:var(--gray-500)}
  .faq-item.open .faq-q i{transform:rotate(180deg);color:var(--lime-700)}
  .faq-a{display:none;padding:0 24px 22px;color:var(--gray-700);font-size:.9375rem;line-height:1.7}
  .faq-item.open .faq-a{display:block}

  /* CART FORM */
  .cart-section{background:var(--black);color:var(--white);position:relative;overflow:hidden}
  .cart-section::before{content:'';position:absolute;top:-200px;left:50%;transform:translateX(-50%);width:600px;height:600px;background:radial-gradient(closest-side,var(--lime-500),transparent);opacity:.12;border-radius:50%}
  .cart-section h2.section-title{color:var(--white)}
  .cart-section .section-sub{color:var(--gray-400)}
  .cart-grid{display:grid;grid-template-columns:1fr 1.2fr;gap:48px;align-items:start;position:relative;z-index:1;background:var(--white);color:var(--gray-900);padding:42px;border-radius:var(--r-lg);box-shadow:var(--shadow-lg)}
  @media (max-width:900px){ .cart-grid{grid-template-columns:1fr;padding:28px} }
  .cart-summary{background:var(--gray-50);padding:24px;border-radius:var(--r-md);border:1px solid var(--gray-200)}
  .cart-summary h3{font-family:'Anton',sans-serif;font-size:1.5rem;text-transform:uppercase;margin-bottom:14px}
  .cart-summary .item{display:flex;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid var(--gray-200)}
  .cart-summary .item img{width:64px;height:64px;border-radius:8px;object-fit:cover;background:var(--gray-200);flex-shrink:0}
  .cart-summary .item-info{flex:1}
  .cart-summary .item-info strong{display:block;font-size:.9375rem;font-weight:700}
  .cart-summary .item-info span{font-size:.75rem;color:var(--gray-500)}
  .cart-summary .item-price{font-family:'Anton',sans-serif;font-size:1.25rem}
  .cart-totals{padding-top:16px;font-size:.9375rem}
  .cart-totals .line{display:flex;justify-content:space-between;padding:6px 0}
  .cart-totals .line.total{font-size:1.375rem;font-weight:800;border-top:2px solid var(--gray-900);padding-top:14px;margin-top:10px}
  .cart-totals .line.total strong{font-family:'Anton',sans-serif;font-size:1.875rem;font-weight:400}
  .cart-form .field{margin-bottom:14px}
  .cart-form label{display:block;font-size:.8125rem;font-weight:600;color:var(--gray-700);margin-bottom:6px}
  .cart-form input,.cart-form select,.cart-form textarea{width:100%;padding:13px 14px;border:1.5px solid var(--gray-200);border-radius:10px;font-family:inherit;font-size:.9375rem;color:var(--gray-900);background:var(--white);transition:border-color .15s,box-shadow .15s}
  .cart-form input:focus,.cart-form select:focus,.cart-form textarea:focus{outline:none;border-color:var(--blue-600);box-shadow:0 0 0 3px rgba(37,99,235,.15)}
  .cart-form textarea{resize:vertical;min-height:80px}
  .cart-form .row2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  @media (max-width:560px){ .cart-form .row2{grid-template-columns:1fr} }
  .cart-form .submit{width:100%;padding:18px;background:var(--lime-500);color:var(--black);border:0;border-radius:12px;font-family:inherit;font-weight:800;font-size:1.0625rem;text-transform:uppercase;letter-spacing:.04em;cursor:pointer;transition:background .15s,transform .15s}
  .cart-form .submit:hover{background:var(--lime-600);transform:translateY(-1px)}
  .cart-form .legal{text-align:center;font-size:.75rem;color:var(--gray-500);margin-top:14px}
  .cart-success{display:none;text-align:center;padding:40px}
  .cart-success.show{display:block}
  .cart-success .check{width:80px;height:80px;background:var(--green-500);color:var(--white);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-bottom:18px}
  .cart-success .check i{width:42px;height:42px;stroke-width:3}
  .cart-success h3{font-family:'Anton',sans-serif;font-size:2rem;text-transform:uppercase;margin-bottom:10px}

  /* STICKY BAR */
  .sticky-bar{position:fixed;left:0;right:0;bottom:0;background:var(--black);color:var(--white);padding:14px 20px;display:flex;align-items:center;gap:14px;justify-content:space-between;z-index:100;transform:translateY(100%);transition:transform .3s;box-shadow:0 -8px 24px rgba(0,0,0,.2)}
  .sticky-bar.visible{transform:translateY(0)}
  .sticky-bar .info{display:flex;align-items:center;gap:14px;min-width:0}
  .sticky-bar .info img{width:48px;height:48px;border-radius:8px;object-fit:cover;flex-shrink:0;background:var(--gray-800)}
  .sticky-bar .info strong{display:block;font-size:.9375rem;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .sticky-bar .info span{font-family:'Anton',sans-serif;font-size:1.5rem;color:var(--lime-500)}
  .sticky-bar .actions{display:flex;gap:10px;flex-shrink:0}
  .sticky-bar .actions .btn{padding:12px 20px;font-size:.875rem}
  @media (max-width:560px){
    .sticky-bar .info span{font-size:1.125rem}
    .sticky-bar .actions .btn{padding:10px 14px;font-size:.75rem}
    .sticky-bar .info img{width:40px;height:40px}
  }

  /* FAKE NOTIFICATIONS */
  .fake-notif{
    position:fixed; left:20px; bottom:90px; z-index:90;
    background:var(--white); border:1px solid var(--gray-200);
    border-radius:14px; padding:14px 36px 14px 14px;
    box-shadow:0 12px 40px rgba(0,0,0,.18);
    display:flex; align-items:center; gap:12px;
    width:340px; max-width:calc(100vw - 40px);
    transform:translateX(-110%); opacity:0;
    transition:transform .45s cubic-bezier(.16,1,.3,1), opacity .3s;
    pointer-events:none;
  }
  .fake-notif.show{ transform:translateX(0); opacity:1; pointer-events:auto; }
  .fake-notif .avatar{
    width:42px; height:42px; border-radius:50%;
    background:linear-gradient(135deg,var(--lime-500),var(--lime-600));
    display:flex; align-items:center; justify-content:center;
    font-family:'Anton',sans-serif; color:var(--black);
    font-size:1rem; flex-shrink:0; letter-spacing:.05em;
  }
  .fake-notif .content{ flex:1; min-width:0; }
  .fake-notif .content strong{
    display:block; font-size:.8125rem; font-weight:700;
    color:var(--gray-900); line-height:1.3;
  }
  .fake-notif .content .meta{
    font-size:.6875rem; color:var(--gray-500);
    margin-top:4px; display:flex; align-items:center; gap:6px; flex-wrap:wrap;
  }
  .fake-notif .content .meta .dot{
    width:6px; height:6px; border-radius:50%;
    background:var(--green-500); flex-shrink:0;
    animation:pulse-dot 1.5s ease-in-out infinite;
  }
  @keyframes pulse-dot{ 0%,100%{opacity:1} 50%{opacity:.4} }
  .fake-notif .close{
    position:absolute; top:6px; right:6px;
    width:22px; height:22px; border-radius:50%;
    background:var(--gray-100); display:flex; align-items:center; justify-content:center;
    cursor:pointer; border:0; color:var(--gray-500); transition:all .15s;
  }
  .fake-notif .close:hover{ background:var(--gray-200); color:var(--gray-900); }
  .fake-notif .close i{ width:12px; height:12px; }
  .fake-notif .verified{
    background:var(--green-500); color:var(--white);
    font-size:.5625rem; font-weight:800;
    padding:1px 6px; border-radius:999px;
    text-transform:uppercase; letter-spacing:.04em;
  }
  @media (max-width:560px){
    .fake-notif{ left:12px; bottom:80px; width:280px; padding:10px 12px; }
    .fake-notif .avatar{ width:36px; height:36px; font-size:.875rem }
  }

  /* FOOTER */
  footer{background:var(--gray-900);color:var(--gray-400);padding:48px 0 80px;text-align:center;font-size:.875rem}
  footer a{color:var(--lime-500);font-weight:600}
  <?= $customCss ?>
</style>
</head>
<body>

<div class="topbar">
  <div class="container">
    Envío gratis a Lima · Cuotas hasta 12 meses sin interés · <strong>STOCK LIMITADO</strong>
  </div>
</div>

<header class="nav">
  <div class="container">
    <a href="index.php" class="logo" aria-label="<?= e($siteName) ?>">
      <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($siteName) ?>"><?php endif; ?>
    </a>
    <div class="right">
      <nav class="links">
        <a href="#beneficios">Beneficios</a>
        <a href="#caracteristicas">Características</a>
        <a href="#testimonios">Testimonios</a>
        <a href="#faq">FAQ</a>
      </nav>
      <a href="#comprar" class="btn btn-primary"><i data-lucide="shopping-cart" style="width:14px;height:14px"></i> Comprar</a>
    </div>
  </div>
</header>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="grid">
      <div>
        <span class="eyebrow"><i data-lucide="zap" style="width:14px;height:14px"></i> Producto estrella · Top ventas 2026</span>
        <h1>Tu <span class="yellow">gimnasio completo</span> en una sola máquina</h1>
        <p class="lead">La <strong>Jaula Crossover con Smith Machine</strong> Eiso es la máquina más completa para entrenar en casa. Smith machine guiada, doble polea, dominadas y bloques de pesas integrados. Más de 24 ejercicios sin necesidad de spotter.</p>

        <div class="price-block">
          <span class="price-now">S/ <?= number_format($priceNow, 2) ?></span>
          <?php if ($priceWas > $priceNow): ?>
            <span class="price-was">S/ <?= number_format($priceWas, 2) ?></span>
            <span class="price-tag">-<?= $discount ?>%</span>
          <?php endif; ?>
        </div>
        <p class="price-info">o desde <strong>S/ <?= number_format($priceNow / 12, 2) ?></strong> al mes en 12 cuotas sin interés</p>

        <div class="ctas">
          <a href="#comprar" class="btn btn-primary"><i data-lucide="shopping-cart"></i> Lo quiero</a>
          <a href="<?= e($wspLink) ?>" target="_blank" class="btn btn-wsp"><i data-lucide="message-circle"></i> Hablar por WhatsApp</a>
        </div>

        <div class="badges">
          <span><i data-lucide="truck"></i> Envío Shalom a todo Perú</span>
          <span><i data-lucide="shield-check"></i> Garantía 1 año</span>
          <span><i data-lucide="credit-card"></i> Pago seguro</span>
        </div>
      </div>
      <div class="hero-img">
        <span class="badge-corner">PRO</span>
        <img src="<?= e($IMG.'01-vista-completa.jpg') ?>" alt="Jaula Crossover con Smith Machine"
             onerror="this.style.display='none';this.parentNode.innerHTML+='<div style=\'display:flex;align-items:center;justify-content:center;height:100%;background:var(--gray-100);color:var(--gray-400);font-weight:600;text-align:center;padding:24px\'>Sube la foto a<br><code>/assets/uploads/landings/jaula-smith/01-vista-completa.jpg</code></div>'">
      </div>
    </div>
  </div>
</section>

<!-- TRUST BAR -->
<div class="trust">
  <div class="container">
    <div class="grid">
      <div class="item shalom">
        <svg width="24" height="20" viewBox="0 0 80 60" xmlns="http://www.w3.org/2000/svg"><rect x="0" y="14" width="55" height="32" rx="3" fill="#003DA5"/><polygon points="55,14 68,14 80,30 68,46 55,46" fill="#003DA5"/><circle cx="20" cy="50" r="8" fill="#fff" stroke="#000" stroke-width="3"/><circle cx="60" cy="50" r="8" fill="#fff" stroke="#000" stroke-width="3"/><text x="6" y="36" font-family="Arial Black,sans-serif" font-size="14" fill="#FFD700" font-weight="900">SHALOM</text></svg>
        Envío seguro Shalom
      </div>
      <div class="item"><i data-lucide="credit-card"></i> 12 cuotas sin interés</div>
      <div class="item"><i data-lucide="shield-check"></i> Garantía 1 año</div>
      <div class="item"><i data-lucide="award"></i> +273 unidades vendidas</div>
    </div>
  </div>
</div>

<!-- BENEFICIOS -->
<section id="beneficios" class="block alt">
  <div class="container">
    <h2 class="section-title">¿Por qué elegir la Jaula Smith?</h2>
    <p class="section-sub">Una sola máquina reemplaza a 9 equipos del gimnasio. Trabaja todo el cuerpo de forma segura, en cualquier momento, sin salir de casa.</p>
    <div class="benefits-grid">
      <div class="benefit-card">
        <div class="ic"><i data-lucide="shield"></i></div>
        <h3>Entrena seguro sin spotter</h3>
        <p>La barra Smith guiada te permite hacer sentadillas y press de banca pesados sin riesgo de quedarte atrapado. Tu vida y tu técnica van primero.</p>
      </div>
      <div class="benefit-card">
        <div class="ic"><i data-lucide="layers"></i></div>
        <h3>146 kg en bloques integrados</h3>
        <p>Doble columna de pesas: 73 kg + 73 kg. Crossover desde alta y baja, sin necesidad de discos sueltos para los ejercicios de polea.</p>
      </div>
      <div class="benefit-card">
        <div class="ic"><i data-lucide="dumbbell"></i></div>
        <h3>Soporta hasta 280 kg</h3>
        <p>Construcción profesional en tubería de acero 50 x 50 x 2 mm. Diseñada para resistir el uso diario de toda la familia o un gym pequeño.</p>
      </div>
      <div class="benefit-card">
        <div class="ic"><i data-lucide="grid-3x3"></i></div>
        <h3>+24 ejercicios diferentes</h3>
        <p>Smith, crossover doble polea, dominadas, paralelas, soporte de discos y barra libre olímpica. Trabaja pecho, espalda, pierna, hombro y core.</p>
      </div>
      <div class="benefit-card">
        <div class="ic"><i data-lucide="home"></i></div>
        <h3>Diseño compacto</h3>
        <p>2.20 × 1.80 × 1.20 m ensamblada. Cabe en una habitación, garaje o terraza. Sin cuotas mensuales, sin desplazamientos al gym.</p>
      </div>
      <div class="benefit-card">
        <div class="ic"><i data-lucide="award"></i></div>
        <h3>Calidad premium garantizada</h3>
        <p>Cojinetes lineales, varillas guía de acero inoxidable, cables aeronáuticos de alta tracción y ganchos J de acero sólido. 1 año de garantía.</p>
      </div>
    </div>
  </div>
</section>

<!-- GALERÍA -->
<section class="block">
  <div class="container">
    <h2 class="section-title">Detalles que marcan la diferencia</h2>
    <p class="section-sub">Cada componente está pensado para el uso intensivo. Mira de cerca lo que vas a recibir en tu casa.</p>
    <div class="gallery">
      <?php foreach ($photos as $src => $caption): ?>
        <div class="gal-item">
          <img src="<?= e($src) ?>" alt="<?= e($caption) ?>" loading="lazy"
               onerror="this.style.display='none';this.parentNode.innerHTML='<div class=gal-fallback>📷 Sube foto:<br><code style=font-size:.65rem><?= e(basename($src)) ?></code></div>'">
          <span class="cap"><?= e($caption) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CARACTERÍSTICAS TÉCNICAS -->
<section id="caracteristicas" class="block alt">
  <div class="container">
    <h2 class="section-title">Características técnicas</h2>
    <p class="section-sub">Todos los datos que necesitas saber antes de comprar.</p>

    <div class="specs-wrap">
      <div class="specs-side">
        <h3>Construcción profesional</h3>
        <p>Diseñada para uso diario intensivo. Cada componente está calculado para soportar el peso de un atleta avanzado durante años.</p>
        <ul>
          <li><i data-lucide="check-circle-2"></i> Perfil estructural <strong>50 × 50 × 2 mm</strong></li>
          <li><i data-lucide="check-circle-2"></i> Cojinetes lineales sobre <strong>varillas de acero inoxidable</strong></li>
          <li><i data-lucide="check-circle-2"></i> <strong>Cables aeronáuticos</strong> alta resistencia a la tracción</li>
          <li><i data-lucide="check-circle-2"></i> Ganchos J de <strong>acero sólido</strong> ajustables en altura</li>
          <li><i data-lucide="check-circle-2"></i> Barra Smith con <strong>cierre de seguridad</strong> incorporado</li>
          <li><i data-lucide="check-circle-2"></i> Admite <strong>discos olímpicos</strong> estándar</li>
          <li><i data-lucide="check-circle-2"></i> Compatible con <strong>banco de abdominales</strong> opcional</li>
        </ul>
      </div>

      <div class="specs-table">
        <div class="row"><strong>Peso máximo de carga</strong><span>280 kg</span></div>
        <div class="row"><strong>Bloques de pesas integrados</strong><span>73 kg × 2 = 146 kg</span></div>
        <div class="row"><strong>Peso de la máquina</strong><span>260 kg</span></div>
        <div class="row"><strong>Dimensiones ensamblada</strong><span>220 × 180 × 120 cm</span></div>
        <div class="row"><strong>Perfil estructural</strong><span>50 × 50 × 2 mm</span></div>
        <div class="row"><strong>Funciones de entrenamiento</strong><span>+24 ejercicios</span></div>
        <div class="row"><strong>Material varillas guía</strong><span>Acero inoxidable</span></div>
        <div class="row"><strong>Sistema de cables</strong><span>Aeronáutico alta tracción</span></div>
        <div class="row"><strong>Embalaje</strong><span>8 paquetes</span></div>
        <div class="row"><strong>Garantía</strong><span>1 año</span></div>
        <div class="row"><strong>Espacio recomendado</strong><span>Mínimo 3 × 3 m</span></div>
      </div>
    </div>
  </div>
</section>

<!-- EJERCICIOS -->
<section class="block">
  <div class="container">
    <h2 class="section-title">+24 ejercicios en una sola máquina</h2>
    <p class="section-sub">Estos son solo algunos de los movimientos que puedes hacer desde el primer día.</p>
    <div class="exercises-grid">
      <!-- PIERNA / GLÚTEO -->
      <div class="ex-card"><div class="ic"><i data-lucide="trending-down"></i></div><strong>Sentadilla Smith</strong><span>Cuádriceps · glúteo</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="chevrons-down"></i></div><strong>Sentadilla frontal</strong><span>Cuádriceps · core</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="footprints"></i></div><strong>Zancadas Smith</strong><span>Pierna · glúteo</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="circle"></i></div><strong>Hip thrust Smith</strong><span>Glúteo · isquios</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="arrow-down-from-line"></i></div><strong>Peso muerto rumano</strong><span>Isquios · lumbar</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="chevrons-up"></i></div><strong>Pantorrillas Smith</strong><span>Gemelos</span></div>

      <!-- PECHO -->
      <div class="ex-card"><div class="ic"><i data-lucide="minus"></i></div><strong>Press de banca</strong><span>Pectoral · tríceps</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="trending-up"></i></div><strong>Press inclinado</strong><span>Pectoral superior</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="move-down-right"></i></div><strong>Press declinado</strong><span>Pectoral inferior</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="x"></i></div><strong>Crossover pectoral</strong><span>Pectoral interno</span></div>

      <!-- HOMBRO -->
      <div class="ex-card"><div class="ic"><i data-lucide="arrow-up"></i></div><strong>Press militar</strong><span>Hombro · tríceps</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="move-horizontal"></i></div><strong>Elevaciones laterales</strong><span>Deltoides medio</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="move-vertical"></i></div><strong>Face pull polea</strong><span>Hombro posterior</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="chevron-up"></i></div><strong>Shrugs (encogimientos)</strong><span>Trapecio</span></div>

      <!-- ESPALDA -->
      <div class="ex-card"><div class="ic"><i data-lucide="arrow-down"></i></div><strong>Pull down dorsal</strong><span>Espalda alta · dorsal</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="rows-3"></i></div><strong>Remo bajo polea</strong><span>Espalda media</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="rows-2"></i></div><strong>Remo alto polea</strong><span>Romboides · trapecio</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="user"></i></div><strong>Dominadas</strong><span>Espalda · brazos</span></div>

      <!-- BRAZO -->
      <div class="ex-card"><div class="ic"><i data-lucide="biceps-flexed"></i></div><strong>Bíceps polea</strong><span>Brazo anterior</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="hand"></i></div><strong>Curl predicador</strong><span>Bíceps aislado</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="git-pull-request"></i></div><strong>Tríceps polea</strong><span>Brazo posterior</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="zap"></i></div><strong>Curl de muñeca</strong><span>Antebrazo · agarre</span></div>

      <!-- PIERNA INTERIOR / CORE -->
      <div class="ex-card"><div class="ic"><i data-lucide="square-arrow-up"></i></div><strong>Aductores polea</strong><span>Pierna interior</span></div>
      <div class="ex-card"><div class="ic"><i data-lucide="shield"></i></div><strong>Crunch polea</strong><span>Abdomen · core</span></div>
    </div>
  </div>
</section>

<!-- TESTIMONIOS -->
<section id="testimonios" class="block alt">
  <div class="container">
    <h2 class="section-title">Lo que dicen quienes ya la tienen</h2>
    <p class="section-sub">Más de 273 personas en Perú confían en su Jaula Smith Eiso desde 2024.</p>
    <div class="testimonials">
      <div class="test-card">
        <span class="verified">Verificado</span>
        <div class="stars">★★★★★</div>
        <p class="quote">"Llevaba años pagando gym y nunca era constante. Compré la Jaula Smith hace 8 meses y ahora entreno todos los días. Pagué la máquina en 9 meses con lo que ahorré. La calidad es de gimnasio comercial."</p>
        <div class="author">
          <div class="avatar">CM</div>
          <div class="info"><strong>Carlos Mendoza</strong><span>Surco, Lima · Compra ago. 2025</span></div>
        </div>
      </div>
      <div class="test-card">
        <span class="verified">Verificado</span>
        <div class="stars">★★★★★</div>
        <p class="quote">"Soy entrenadora personal y atiendo a clientes en mi cochera. Esta máquina me permite ofrecer el mismo servicio que un gym pequeño. Los cables y poleas son súper suaves, la barra Smith desliza perfecto."</p>
        <div class="author">
          <div class="avatar">DP</div>
          <div class="info"><strong>Diana Pacheco</strong><span>Trujillo · Compra mar. 2025</span></div>
        </div>
      </div>
      <div class="test-card">
        <span class="verified">Verificado</span>
        <div class="stars">★★★★★</div>
        <p class="quote">"La armé yo solo en 4 horas con instructivo. La estructura es robustísima, ya he hecho sentadillas con 180 kg y ni se mueve. Eiso me asesoró por WhatsApp toda la compra y me llegó en 5 días a Arequipa."</p>
        <div class="author">
          <div class="avatar">JR</div>
          <div class="info"><strong>Jorge Ramírez</strong><span>Arequipa · Compra ene. 2026</span></div>
        </div>
      </div>
      <div class="test-card">
        <span class="verified">Verificado</span>
        <div class="stars">★★★★★</div>
        <p class="quote">"Compré la jaula para mi hijo que entrena CrossFit y yo terminé entrenando también. Las dominadas multi-grip son perfectas, los bloques de 146 kg me alcanzan para todos mis ejercicios de espalda y pierna."</p>
        <div class="author">
          <div class="avatar">RV</div>
          <div class="info"><strong>Rosa Velásquez</strong><span>Lima Norte · Compra dic. 2025</span></div>
        </div>
      </div>
      <div class="test-card">
        <span class="verified">Verificado</span>
        <div class="stars">★★★★★</div>
        <p class="quote">"Tengo un mini box de CrossFit y compré 2 jaulas para mis alumnos. La inversión se pagó sola en 6 meses. La calidad-precio no la encuentras en ninguna marca importada por menos de S/5,000."</p>
        <div class="author">
          <div class="avatar">AS</div>
          <div class="info"><strong>Andrés Salazar</strong><span>Cusco · Compra jul. 2025</span></div>
        </div>
      </div>
      <div class="test-card">
        <span class="verified">Verificado</span>
        <div class="stars">★★★★★</div>
        <p class="quote">"Excelente compra. La envío llegó perfecto en cajas selladas. El servicio postventa de Eiso es muy bueno, me cambiaron una polea que vino con un detalle sin preguntas. Recomendadísima."</p>
        <div class="author">
          <div class="avatar">LF</div>
          <div class="info"><strong>Luis Flores</strong><span>Piura · Compra oct. 2025</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- COMPARATIVA VS GIMNASIO -->
<section class="block">
  <div class="container">
    <div class="compare-card">
      <h2 class="section-title" style="color:#fff;margin-bottom:8px">Esta máquina se paga sola</h2>
      <p class="section-sub" style="color:#a1a1aa;margin-bottom:36px">Comparado con una membresía promedio de gym premium en Lima:</p>
      <div class="compare-grid">
        <div class="compare-side">
          <h4>Gym mensual</h4>
          <div class="num gray">S/ 1,440</div>
          <span style="color:var(--gray-400);font-size:.8125rem">al año (S/120/mes)</span>
          <ul>
            <li><i data-lucide="x"></i> Pagas todos los meses para siempre</li>
            <li><i data-lucide="x"></i> Tiempos de espera en máquinas</li>
            <li><i data-lucide="x"></i> Tienes que desplazarte</li>
            <li><i data-lucide="x"></i> Horarios limitados</li>
          </ul>
        </div>
        <div class="compare-vs">VS</div>
        <div class="compare-side win">
          <h4>Jaula Smith Eiso</h4>
          <div class="num">S/ <?= number_format($priceNow, 0) ?></div>
          <span style="color:var(--gray-300);font-size:.8125rem">una sola vez · pago en 12 cuotas</span>
          <ul>
            <li><i data-lucide="check"></i> Se paga en menos de 2 años</li>
            <li><i data-lucide="check"></i> Sin esperas, siempre disponible</li>
            <li><i data-lucide="check"></i> En tu casa 24/7</li>
            <li><i data-lucide="check"></i> La usa toda la familia</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section id="faq" class="block alt">
  <div class="container">
    <h2 class="section-title">Preguntas frecuentes</h2>
    <p class="section-sub">Las dudas más comunes sobre la compra y armado de tu Jaula Smith.</p>
    <div class="faq-list">
      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">¿Cómo es el envío y cuánto demora? <i data-lucide="chevron-down"></i></div>
        <div class="faq-a">Enviamos a todo Perú con Shalom Empresarial. Lima Metropolitana en 24-48 horas. Provincias entre 3 y 7 días hábiles. El costo de envío a provincia se cotiza al confirmar pedido (suele ser entre S/80 y S/180 según región). Lima envío gratis.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">¿Necesito comprar más cosas? ¿Viene completa? <i data-lucide="chevron-down"></i></div>
        <div class="faq-a">Sí, viene completa con bloques de pesas integrados (146 kg total), barra Smith, accesorios de polea (mango cuerda, asa sencilla), barra de dominadas y plataforma para pies. Lo único opcional es el banco interno (S/249.90 aparte) y los discos olímpicos sueltos si quieres usar la barra libre.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">¿Cuánto espacio necesito en mi casa? <i data-lucide="chevron-down"></i></div>
        <div class="faq-a">Las dimensiones ensambladas son 220 × 180 × 120 cm. Recomendamos un espacio mínimo de 3 × 3 metros para poder moverte cómodamente alrededor de la máquina, hacer dominadas y operar el crossover doble. Necesitas mínimo 220 cm de altura libre.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">¿Yo solo puedo armarla? <i data-lucide="chevron-down"></i></div>
        <div class="faq-a">La máquina viene en 8 paquetes y pesa 260 kg en total. Recomendamos hacerlo entre 2 personas. El armado completo demora entre 4 y 6 horas con el manual incluido. Si vives en Lima Metropolitana, ofrecemos servicio de armado opcional por S/300.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">¿Qué garantía tiene? <i data-lucide="chevron-down"></i></div>
        <div class="faq-a">1 año completo contra defectos de fábrica en estructura, cables y poleas. Si algo falla por fabricación, lo reponemos sin costo. La pintura, tornillería y consumibles se cubren los primeros 3 meses.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">¿Aceptan cuotas? ¿Cuántas? <i data-lucide="chevron-down"></i></div>
        <div class="faq-a">Sí. Hasta 12 cuotas sin interés con tarjetas Visa, Mastercard, American Express y Diners. También aceptamos transferencia bancaria, Yape, Plin y depósito BCP/BBVA/Interbank. Para cuotas, simplemente elige el plan en el checkout.</div>
      </div>
      <div class="faq-item">
        <div class="faq-q" onclick="toggleFaq(this)">¿Puedo verla antes de comprar? <i data-lucide="chevron-down"></i></div>
        <div class="faq-a">Sí. Tenemos showroom en Lima donde puedes probarla. Coordina una cita por WhatsApp al <?= e('+' . $wspNumber) ?>. También enviamos video llamada en vivo para mostrarte la máquina si vives en provincia.</div>
      </div>
    </div>
  </div>
</section>

<!-- CART / FORMULARIO -->
<section id="comprar" class="block cart-section">
  <div class="container">
    <h2 class="section-title">Lleva tu Jaula Smith hoy</h2>
    <p class="section-sub">Completa tus datos y un asesor te llamará en menos de 1 hora hábil para coordinar pago y envío.</p>

    <div class="cart-grid">
      <!-- RESUMEN -->
      <aside class="cart-summary">
        <h3>Tu pedido</h3>
        <div class="item">
          <img src="<?= e($IMG.'01-vista-completa.jpg') ?>" alt="Jaula Smith" onerror="this.style.background='var(--gray-200)';this.removeAttribute('src')">
          <div class="item-info">
            <strong>Jaula Crossover con Smith Machine</strong>
            <span>SKU: JAU-002 · Color negro/rojo</span>
          </div>
          <div class="item-price">S/ <?= number_format($priceNow, 0) ?></div>
        </div>
        <div class="cart-totals">
          <div class="line"><span>Subtotal</span><span>S/ <?= number_format($priceNow, 2) ?></span></div>
          <div class="line"><span>Envío Lima</span><span style="color:var(--green-500);font-weight:700">GRATIS</span></div>
          <?php if ($priceWas > $priceNow): ?>
            <div class="line"><span>Descuento (-<?= $discount ?>%)</span><span style="color:var(--red-500)">- S/ <?= number_format($priceWas - $priceNow, 2) ?></span></div>
          <?php endif; ?>
          <div class="line total"><span>Total</span><strong>S/ <?= number_format($priceNow, 2) ?></strong></div>
          <p style="font-size:.8125rem;color:var(--gray-600);margin-top:10px">o <strong>12 cuotas de S/ <?= number_format($priceNow / 12, 2) ?></strong> sin interés</p>
        </div>
        <div style="margin-top:20px;padding:14px;background:#FEF3C7;border-radius:10px;font-size:.8125rem;color:#92400E;border-left:3px solid #F59E0B">
          <strong>⏰ Stock limitado:</strong> Solo quedan <strong>4 unidades</strong> disponibles a este precio. Lote nuevo en 3 semanas.
        </div>
      </aside>

      <!-- FORMULARIO -->
      <form class="cart-form" id="cartForm" onsubmit="submitCart(event)">
        <div id="cartFields">
          <input type="hidden" name="producto_interesado" value="Jaula Crossover con Smith Machine (JAU-002) — S/ <?= number_format($priceNow, 2) ?>">
          <input type="hidden" name="origen" value="Landing Jaula Smith">

          <div class="row2">
            <div class="field">
              <label>Nombre completo *</label>
              <input type="text" name="nombre" required maxlength="100" placeholder="Carlos Mendoza">
            </div>
            <div class="field">
              <label>Teléfono / WhatsApp *</label>
              <input type="tel" name="telefono" required maxlength="20" placeholder="987 654 321">
            </div>
          </div>

          <div class="field">
            <label>Email *</label>
            <input type="email" name="email" required maxlength="120" placeholder="tu@correo.com">
          </div>

          <div class="row2">
            <div class="field">
              <label>Departamento *</label>
              <input type="text" name="departamento" required maxlength="60" placeholder="Lima">
            </div>
            <div class="field">
              <label>Distrito *</label>
              <input type="text" name="distrito" required maxlength="80" placeholder="Surco">
            </div>
          </div>

          <div class="field">
            <label>Forma de pago preferida</label>
            <select name="forma_pago">
              <option value="">Elegir...</option>
              <option value="contado">Contado (descuento adicional)</option>
              <option value="tarjeta-12">Tarjeta — 12 cuotas sin interés</option>
              <option value="tarjeta-6">Tarjeta — 6 cuotas sin interés</option>
              <option value="tarjeta-3">Tarjeta — 3 cuotas sin interés</option>
              <option value="transferencia">Transferencia / Yape / Plin</option>
              <option value="otra">Otra (te llamamos para coordinar)</option>
            </select>
          </div>

          <div class="field">
            <label>Comentarios (opcional)</label>
            <textarea name="mensaje" rows="2" placeholder="¿Necesitas servicio de armado? ¿Alguna pregunta antes de la compra?"></textarea>
          </div>

          <button type="submit" class="submit"><i data-lucide="lock" style="width:18px;height:18px;display:inline-block;vertical-align:middle"></i> Confirmar mi pedido</button>

          <p class="legal">🔒 Tus datos están seguros. No te llenamos de mails. Te llama un asesor en menos de 1 hora hábil.</p>
        </div>

        <div class="cart-success" id="cartSuccess">
          <div class="check"><i data-lucide="check"></i></div>
          <h3>¡Pedido recibido!</h3>
          <p style="margin-bottom:24px">En menos de 1 hora hábil te llamamos para confirmar pago y coordinar envío. Mientras tanto puedes contactarnos directo:</p>
          <a href="<?= e($wspLink) ?>" target="_blank" class="btn btn-wsp"><i data-lucide="message-circle"></i> Abrir WhatsApp</a>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- FAKE NOTIFICATIONS -->
<div class="fake-notif" id="fakeNotif" role="status" aria-live="polite">
  <div class="avatar" id="fnAvatar">RM</div>
  <div class="content">
    <strong id="fnText">Raúl M. compró una Jaula Smith</strong>
    <div class="meta" id="fnMeta">
      <span class="dot"></span>
      <span>Envío a Arequipa · hace 3 min</span>
      <span class="verified">Verificado</span>
    </div>
  </div>
  <button class="close" onclick="closeFakeNotif()" aria-label="Cerrar"><i data-lucide="x"></i></button>
</div>

<!-- STICKY BAR -->
<div class="sticky-bar" id="stickyBar">
  <div class="info">
    <img src="<?= e($IMG.'01-vista-completa.jpg') ?>" alt="" onerror="this.style.visibility='hidden'">
    <div>
      <strong>Jaula Crossover con Smith Machine</strong>
      <span>S/ <?= number_format($priceNow, 0) ?></span>
    </div>
  </div>
  <div class="actions">
    <a href="<?= e($wspLink) ?>" target="_blank" class="btn btn-wsp"><i data-lucide="message-circle"></i> WhatsApp</a>
    <a href="#comprar" class="btn btn-primary"><i data-lucide="shopping-cart"></i> Comprar</a>
  </div>
</div>

<footer>
  <div class="container">
    <p>© <?= date('Y') ?> <?= e($siteName) ?>. Todos los derechos reservados. ·
      <a href="index.php">Volver al sitio</a> ·
      <a href="<?= e($wspLink) ?>" target="_blank">WhatsApp</a>
    </p>
  </div>
</footer>

<?= $customBody ?>

<script>
  lucide.createIcons();

  // FAQ toggle
  function toggleFaq(el){
    el.parentElement.classList.toggle('open');
  }

  // Sticky bar
  const stickyBar = document.getElementById('stickyBar');
  let stickyShown = false;
  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    if (y > 700 && y < (document.body.scrollHeight - 1400)) {
      stickyBar.classList.add('visible'); stickyShown = true;
    } else {
      stickyBar.classList.remove('visible');
    }
  });

  // Submit cart form
  function submitCart(ev){
    ev.preventDefault();
    const form = ev.target;
    const data = new FormData(form);
    const payload = Object.fromEntries(data);

    fetch('api/lead.php', {
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify(payload)
    })
    .then(r => r.json())
    .then(res => {
      document.getElementById('cartFields').style.display = 'none';
      document.getElementById('cartSuccess').classList.add('show');
      lucide.createIcons();
      if (typeof fbq !== 'undefined') fbq('track', 'Lead', {value:<?= $priceNow ?>, currency:'PEN'});
      if (typeof gtag !== 'undefined') gtag('event','generate_lead',{currency:'PEN',value:<?= $priceNow ?>});
    })
    .catch(err => {
      alert('Hubo un problema al enviar. Por favor escríbenos por WhatsApp.');
      console.error(err);
    });
  }

  // Pixel ViewContent fired in head

  // ===== FAKE NOTIFICATIONS =====
  const FN_NAMES = [
    'Raúl M.','Diana P.','Carlos M.','Jorge R.','Rosa V.','Andrés S.','Luis F.',
    'Patricia C.','Miguel A.','Sandra L.','Fernando G.','Karla H.','José T.',
    'Mónica B.','Eduardo Q.','Vanessa O.','Ricardo I.','Lucía D.','Gabriel U.',
    'Pamela N.','Hugo Z.','Cecilia E.','Renato A.','Ximena P.','Daniel O.',
    'Alessandra V.','Bruno M.','Camila R.','Iván L.','Tatiana S.'
  ];
  const FN_CITIES = [
    'Arequipa','Trujillo','Cusco','Piura','Chiclayo','Iquitos','Tacna',
    'Huancayo','Cajamarca','Puno','Ayacucho','Pucallpa','Tarapoto','Chimbote',
    'Ica','Lima','Lima Norte','Lima Sur','Surco','San Borja','La Molina',
    'Miraflores','San Isidro','Callao','Huaraz','Tumbes','Moquegua','Sullana',
    'Huánuco','Juliaca','Abancay'
  ];
  const FN_PRODUCTS = [
    {t:'compró una Jaula Smith', v:true},
    {t:'compró una Jaula Smith con banco', v:true},
    {t:'reservó una Jaula Smith', v:true},
    {t:'pagó su Jaula Smith en 12 cuotas', v:true},
    {t:'recibió su Jaula Smith hoy', v:true},
    {t:'agendó visita al showroom', v:false},
    {t:'separó su Jaula Smith', v:true},
  ];
  const FN_TIMES = [
    'hace 2 min','hace 4 min','hace 7 min','hace 12 min','hace 18 min',
    'hace 25 min','hace 32 min','hace 45 min','hace 1 hora','hace 1.5 horas',
    'hace 2 horas','hace 3 horas'
  ];

  const fnEl = document.getElementById('fakeNotif');
  const fnAvatar = document.getElementById('fnAvatar');
  const fnText = document.getElementById('fnText');
  const fnMeta = document.getElementById('fnMeta');
  let fnTimer = null;
  let fnHidden = false;

  function pick(arr){ return arr[Math.floor(Math.random()*arr.length)]; }
  function initials(name){
    return name.split(/\s+/).map(p => p[0]).slice(0,2).join('').toUpperCase();
  }

  function showFakeNotif(){
    if (fnHidden) return;
    const name = pick(FN_NAMES);
    const city = pick(FN_CITIES);
    const prod = pick(FN_PRODUCTS);
    const time = pick(FN_TIMES);

    fnAvatar.textContent = initials(name);
    fnText.textContent = name + ' ' + prod.t;
    // Rebuilds the entire .meta line — un solo "Verificado", sin duplicar
    fnMeta.innerHTML =
      '<span class="dot"></span>' +
      '<span>Envío a ' + city + ' · ' + time + '</span>' +
      (prod.v ? '<span class="verified">Verificado</span>' : '');
    fnEl.classList.add('show');

    // Auto-hide después de 6 segundos
    setTimeout(() => { fnEl.classList.remove('show'); }, 6000);
  }

  function closeFakeNotif(){
    fnEl.classList.remove('show');
    fnHidden = true;
    if (fnTimer) clearInterval(fnTimer);
  }

  // Primera notif después de 8 segundos, luego cada 18-28 segundos
  setTimeout(() => {
    showFakeNotif();
    fnTimer = setInterval(showFakeNotif, 18000 + Math.floor(Math.random()*10000));
  }, 8000);
</script>

</body>
</html>
