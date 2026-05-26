<?php header('Cache-Control: no-cache, must-revalidate'); ?><!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Polea Multifuncional Eiso | Eiso Sport</title>
<meta name="description" content="La máquina más completa para entrenar en casa. Smith machine guiada, doble polea, dominadas y 140 kg en bloques integrados. +24 ejercicios. Envío a todo el Perú." />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1028470776419832');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1028470776419832&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; }
  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background: #0a0a0a;
    color: #f5f5f5;
    line-height: 1.6;
    overflow-x: clip;
    -webkit-font-smoothing: antialiased;
  }
  img { max-width: 100%; display: block; }
  a { color: inherit; text-decoration: none; }
  button { font-family: inherit; cursor: pointer; border: none; }

  :root {
    --bg: #0a0a0a;
    --bg-2: #131313;
    --bg-3: #1a1a1a;
    --yellow: #ffcc00;
    --yellow-dark: #e6b800;
    --yellow-soft: rgba(255, 204, 0, 0.15);
    --yellow-glow: rgba(255, 204, 0, 0.45);
    --white: #ffffff;
    --gray: #9a9a9a;
    --gray-light: #d4d4d4;
    --border: rgba(255, 255, 255, 0.08);
    --border-yellow: rgba(255, 204, 0, 0.25);
    --max: 1280px;
  }

  ::-webkit-scrollbar { width: 10px; }
  ::-webkit-scrollbar-track { background: #0a0a0a; }
  ::-webkit-scrollbar-thumb { background: #2a2a2a; border-radius: 5px; }
  ::-webkit-scrollbar-thumb:hover { background: var(--yellow); }

  /* ===== TOP STRIP ===== */
  .top-strip {
    background: var(--yellow);
    color: #0a0a0a;
    text-align: center;
    padding: 8px 16px;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    position: relative;
    z-index: 1001;
  }
  .top-strip span { margin: 0 12px; opacity: 0.7; }

  /* ===== NAV ===== */
  .nav {
    position: fixed;
    top: 36px;
    left: 0; right: 0;
    z-index: 1000;
    padding: 16px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(10, 10, 10, 0);
    transition: background 0.3s ease, backdrop-filter 0.3s ease, top 0.3s ease, padding 0.3s ease;
  }
  .nav.scrolled {
    top: 0;
    background: rgba(10, 10, 10, 0.92);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border-bottom: 1px solid var(--border);
    padding: 12px 32px;
  }
  .nav-logo {
    display: inline-flex;
    align-items: center;
  }
  .nav-logo-img {
    width: 149px;
    height: 51px;
    object-fit: contain;
    display: inline-block;
}
  .nav-logo span { color: var(--yellow); }
  .nav-links {
    display: flex;
    gap: 32px;
    list-style: none;
  }
  .nav-links a {
    font-size: 0.82rem;
    font-weight: 600;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: var(--gray-light);
    transition: color 0.2s;
    position: relative;
  }
  .nav-links a::after {
    content: '';
    position: absolute;
    bottom: -6px; left: 0;
    width: 0; height: 2px;
    background: var(--yellow);
    transition: width 0.3s ease;
  }
  .nav-links a:hover { color: var(--white); }
  .nav-links a:hover::after { width: 100%; }
  .nav-cta {
    background: var(--yellow);
    color: #0a0a0a;
    padding: 11px 22px;
    font-size: 0.82rem;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    border-radius: 4px;
    transition: background 0.2s, transform 0.2s, box-shadow 0.3s;
  }
  .nav-cta:hover {
    background: var(--yellow-dark);
    transform: translateY(-1px);
    box-shadow: 0 8px 24px var(--yellow-glow);
  }
  .nav-burger {
    display: none;
    background: transparent;
    color: var(--white);
    font-size: 1.6rem;
  }

  /* ===== HERO SCROLL VIDEO ===== */
  .scroll-video-hero {
    min-height: 92vh;
    height: auto;
    position: relative;
    margin-top: 0;
    padding: 0; /* override section { padding: 120px } — el padding rompe el sticky */
  }
  .scroll-video-sticky {
    position: relative;
    top: auto;
    min-height: 112vh;
    height: auto;
    width: 100%;
    overflow: hidden;
}
  
  .scroll-video-sticky video {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    object-fit: cover;
  }
  .hero-content {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    z-index: 2;
    background: linear-gradient(180deg, rgba(10,10,10,0.6) 0%, rgba(10,10,10,0.45) 50%, rgba(10,10,10,0.85) 100%);
    color: white;
    text-align: center;
    padding: 110px 24px 24px;
  }
  .hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 7px 18px;
    background: var(--yellow-soft);
    border: 1px solid var(--border-yellow);
    color: var(--yellow);
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    border-radius: 100px;
    margin-bottom: 24px;
    backdrop-filter: blur(8px);
  }
  .hero-tag::before {
    content: '';
    width: 8px; height: 8px;
    background: var(--yellow);
    border-radius: 50%;
    box-shadow: 0 0 8px var(--yellow-glow);
    animation: pulse 1.6s ease-in-out infinite;
  }
  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
  }
  .hero-title {
    font-family: 'Anton', sans-serif;
    font-size: clamp(1.8rem, 2.5vw, 2.5rem);
    line-height: 1.15;
    letter-spacing: 0.4px;
    text-transform: uppercase;
    max-width: 560px;
    margin: 0 auto 18px;
    text-shadow: 0 3px 18px rgba(0,0,0,0.55);
    white-space: normal;
    word-break: break-word;
  }
  .hero-title .accent { color: var(--yellow); }
  .hero-subtitle {
    font-size: clamp(0.95rem, 1.4vw, 1.05rem);
    font-weight: 300;
    max-width: 620px;
    margin-bottom: 24px;
    color: #ececec;
    text-shadow: 0 2px 12px rgba(0,0,0,0.8);
  }
  .hero-price-block {
    display: flex;
    align-items: stretch;
    gap: 12px;
    margin-bottom: 24px;
  }
  .price-card {
    padding: 18px 26px;
    border-radius: 8px;
    backdrop-filter: blur(10px);
    text-align: left;
    min-width: 200px;
    position: relative;
  }
  .price-card.regular {
    background: rgba(0,0,0,0.5);
    border: 1px solid rgba(255,255,255,0.15);
    opacity: 0.85;
  }
  .price-card.offer {
    background: linear-gradient(135deg, rgba(255,204,0,0.18), rgba(255,204,0,0.06));
    border: 1.5px solid var(--yellow);
    box-shadow: 0 12px 40px rgba(255,204,0,0.2);
  }
  .price-card .label {
    font-size: 0.7rem;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 6px;
    font-weight: 700;
  }
  .price-card.regular .label { color: var(--gray); }
  .price-card.offer .label { color: var(--yellow); }
  .price-card .value {
    font-family: 'Anton', sans-serif;
    font-size: 2.2rem;
    line-height: 1;
    letter-spacing: 0.5px;
  }
  .price-card.regular .value {
    color: var(--gray-light);
    text-decoration: line-through;
    text-decoration-color: rgba(255,255,255,0.4);
    text-decoration-thickness: 2px;
  }
  .price-card.offer .value { color: var(--white); }
  .price-card .value .cur {
    color: var(--yellow);
    font-size: 1.4rem;
    vertical-align: top;
    margin-right: 4px;
  }
  .price-card.regular .value .cur { color: var(--gray); }
  .price-card .sub {
    font-size: 0.75rem;
    color: var(--gray-light);
    margin-top: 6px;
    letter-spacing: 0.5px;
  }
  .price-card.offer .sub { color: #ffe066; font-weight: 600; }
  .offer-badge {
    position: absolute;
    top: -10px; right: 14px;
    background: var(--yellow);
    color: #0a0a0a;
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 1.5px;
    padding: 4px 10px;
    border-radius: 4px;
    box-shadow: 0 4px 12px var(--yellow-glow);
    animation: pulse 1.6s ease-in-out infinite;
  }
  .hero-cta-group {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    justify-content: center;
  }
  .before-after-section {
    padding-top: 90px;
    padding-bottom: 90px;
    background: linear-gradient(180deg, rgba(10,10,10,0.95) 0%, rgba(10,10,10,0.92) 100%);
  }
  .before-after-wrap {
    max-width: 1180px;
    margin: 0 auto;
  }
  .before-after-section .container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 30px;
  }
  .before-after-section .section-header {
    max-width: 760px;
    margin: 0 auto 28px;
    text-align: center;
  }
  .before-after-wrap {
    width: 100%;
    max-width: 1180px;
    margin: 0 auto;
  }
  .before-after-section .container {
    display: block;
  }
  .before-after-wrap {
    display: grid;
    grid-template-columns: minmax(280px, 1fr) minmax(420px, 1.8fr);
    gap: 38px;
    align-items: center;
  }
  .before-after-copy {
    display: flex;
    align-items: flex-start;
  }
  .before-after-copy .section-header {
    text-align: left;
    margin-bottom: 0;
  }
  .before-after-panel {
    display: flex;
    flex-direction: column;
    gap: 22px;
  }
  .before-after-frame {
    position: relative;
    overflow: hidden;
    border-radius: 24px;
    border: 1px solid rgba(255,255,255,0.12);
    background: #090909;
    min-height: 560px;
    cursor: ew-resize;
    touch-action: none;
    user-select: none;
  }
  .before-after-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .before-after-frame .after-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 50%;
    height: 100%;
    overflow: hidden;
    pointer-events: none;
  }
  .before-after-frame .after-overlay img {
    position: relative;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .before-after-handle {
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 6px;
    height: 100%;
    background: rgba(255,255,255,0.95);
    pointer-events: auto;
    touch-action: none;
  }
  .before-after-handle::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 2px solid #fff;
    background: rgba(0,0,0,0.45);
    box-shadow: 0 0 0 8px rgba(255,255,255,0.08);
    pointer-events: none;
  }
  .before-after-controls {
    margin-top: 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
  }
  .before-after-controls span {
    flex: 0 0 auto;
  }
  .before-after-controls input {
    flex: 1 1 100%;
    min-width: 220px;
  }
  .before-after-controls span {
    color: rgba(255,255,255,0.78);
    font-size: 0.92rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.14em;
  }
  .before-after-range {
    width: min(100%, 520px);
    appearance: none;
    height: 4px;
    border-radius: 999px;
    background: rgba(255,255,255,0.16);
    outline: none;
    cursor: pointer;
  }
  .before-after-range::-webkit-slider-thumb {
    appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: var(--yellow);
    border: 2px solid #fff;
    box-shadow: 0 0 0 6px rgba(255,204,0,0.14);
  }
  .before-after-range::-moz-range-thumb {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: var(--yellow);
    border: 2px solid #fff;
    box-shadow: 0 0 0 6px rgba(255,204,0,0.14);
  }
  .before-after-range::-webkit-slider-runnable-track,
  .before-after-range::-moz-range-track {
    height: 4px;
    border-radius: 999px;
    background: rgba(255,255,255,0.14);
  }
  .before-after-section .section-header { margin-bottom: 0; }
  @media (max-width: 1020px) {
    .before-after-wrap {
      grid-template-columns: 1fr;
    }
    .before-after-copy {
      text-align: center;
      align-items: center;
    }
    .before-after-copy .section-header {
      margin-bottom: 24px;
    }
    .before-after-panel {
      width: 100%;
    }
  }
  @media (max-width: 860px) {
    .before-after-section { padding-top: 70px; padding-bottom: 70px; }
    .before-after-frame { min-height: 320px; }
    .before-after-controls { gap: 12px; }
    .before-after-range { width: 100%; }
  }

  .hero-savings-block {
    margin: 18px auto 0;
    max-width: 720px;
    text-align: center;
  }
  .hero-hook {
    font-size: 1rem;
    color: #f8f7e9;
    margin-bottom: 16px;
    letter-spacing: 0.02em;
    font-weight: 600;
  }
  .hero-savings-grid {
    display: grid;
    grid-template-columns: auto auto auto;
    gap: 10px;
    align-items: center;
    justify-content: center;
    justify-items: center;
    margin-bottom: 18px;
  }
  .save-card {
    width: 260px;
    max-width: 100%;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px;
    padding: 22px 20px;
    color: var(--gray-light);
    min-height: 148px;
  }
  .save-card strong {
    display: block;
    font-size: 1rem;
    color: var(--white);
    margin-bottom: 6px;
  }
  .save-card span {
    display: block;
    font-size: 0.9rem;
    margin-bottom: 16px;
  }
  .save-value {
    font-family: 'Anton', sans-serif;
    font-size: 2rem;
    color: var(--yellow);
    line-height: 1;
  }
  .save-card.bad {
    opacity: 0.85;
  }
  .save-card.good {
    border-color: rgba(255,204,0,0.35);
    background: rgba(255,204,0,0.07);
  }
  .save-vs {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    color: var(--yellow);
    font-weight: 800;
  }
  .hero-hook-sub {
    color: #ece8d6;
    font-size: 1rem;
    max-width: 760px;
    margin: 0 auto 32px;
    line-height: 1.6;
  }
  .hero-cta-group {
    margin-top: 8px;
  }
  .scroll-progress-bar {
    display: none;
  }
  .scroll-hint {
    display: none;
  }
  .btn-primary {
    background: var(--yellow);
    color: #0a0a0a;
    padding: 17px 40px;
    font-size: 0.95rem;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    border-radius: 4px;
    transition: all 0.25s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
  }
  .btn-primary:hover {
    background: var(--yellow-dark);
    transform: translateY(-2px);
    box-shadow: 0 14px 36px var(--yellow-glow);
  }
  .btn-whatsapp {
    background: linear-gradient(180deg, #25d366 0%, #1aa74a 100%) !important;
    color: #fff !important;
    padding: 17px 40px;
    font-size: 0.95rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    border: 2px solid #1ed760 !important;
    border-radius: 4px;
    transition: all 0.25s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 14px 32px rgba(37, 211, 102, 0.32) !important;
    animation: float-btn 2.6s ease-in-out infinite;
  }
  .btn-whatsapp:hover {
    background: linear-gradient(180deg, #1ed760 0%, #1aa75f 100%) !important;
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow: 0 18px 44px rgba(37, 211, 102, 0.55) !important;
  }
  .btn-whatsapp .btn-icon {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.12);
    box-shadow: 0 0 24px rgba(37, 211, 102, 0.75) !important;
  }
  .btn-whatsapp .btn-icon svg {
    width: 16px;
    height: 16px;
    color: #fff;
  }
  .btn-cart {
    background: var(--yellow) !important;
    color: #0a0a0a !important;
    border-color: transparent !important;
    box-shadow: 0 16px 40px rgba(255, 204, 0, 0.25) !important;
    animation: float-btn 2.6s ease-in-out infinite;
  }
  .scroll-progress-bar {
    position: absolute;
    bottom: 0; left: 0;
    width: 100%; height: 3px;
    background: rgba(255, 255, 255, 0.1);
    z-index: 3;
  }
  .scroll-progress-fill {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, var(--yellow-dark), var(--yellow));
    transition: width 0.05s linear;
    box-shadow: 0 0 10px var(--yellow-glow);
  }
  .scroll-hint {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 3;
    font-size: 0.65rem;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.6);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    animation: bounce 2s ease-in-out infinite;
  }
  .hero-cta-group .btn-primary,
  .hero-cta-group .btn-whatsapp,
  .whatsapp-float,
  .btn-cart {
    animation: float-btn 2.6s ease-in-out infinite;
  }
  @keyframes float-btn {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-4px); }
  }
  .scroll-hint::after {
    content: '';
    width: 1px;
    height: 30px;
    background: linear-gradient(180deg, rgba(255,255,255,0.6), transparent);
  }
  @keyframes bounce {
    0%, 100% { transform: translate(-50%, 0); }
    50% { transform: translate(-50%, 6px); }
  }

  /* ===== SECTION BASE ===== */
  section {
    padding: 120px 32px;
    position: relative;
  }
  .container {
    max-width: var(--max);
    margin: 0 auto;
  }
  .section-header {
    text-align: center;
    margin-bottom: 70px;
  }
  .section-eyebrow {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--yellow);
    margin-bottom: 16px;
  }
  .section-eyebrow::before { content: '— '; }
  .section-title {
    font-family: 'Anton', sans-serif;
    font-size: clamp(2.1rem, 5vw, 4rem);
    line-height: 1;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 20px;
  }
  .section-title .accent { color: var(--yellow); }
  .section-subtitle {
    color: var(--gray-light);
    max-width: 720px;
    margin: 0 auto;
    font-size: 1.05rem;
  }

  /* ===== BENEFICIOS ===== */
  #beneficios {
    background: var(--bg-2);
    overflow: hidden;
    position: relative;
  }
  #beneficios::before {
    content: '';
    position: absolute;
    top: 10%; right: -10%;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(255,204,0,0.06) 0%, transparent 70%);
    pointer-events: none;
  }
  .ben-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }
  .ben-card {
    background: var(--bg-3);
    border: 1px solid var(--border);
    padding: 40px 32px;
    border-radius: 8px;
    transition: transform 0.4s cubic-bezier(0.2, 0.8, 0.2, 1), border-color 0.3s, background 0.3s;
    position: relative;
    overflow: hidden;
  }
  .ben-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 3px;
    background: var(--yellow);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
  }
  .ben-card:hover {
    transform: translateY(-6px);
    border-color: var(--border-yellow);
  }
  .ben-card:hover::before { transform: scaleX(1); }
  .ben-icon-wrap {
    width: 60px; height: 60px;
    background: var(--yellow-soft);
    border: 1px solid var(--border-yellow);
    color: var(--yellow);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 1.7rem;
    margin-bottom: 24px;
  }
  .ben-icon-wrap i { width: 28px; height: 28px; stroke-width: 1.75; color: var(--yellow);
    font-weight: 800;
    font-family: 'Anton', sans-serif;
  }
  .ben-card h3 {
    font-family: 'Anton', sans-serif;
    font-size: 1.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 14px;
    color: var(--white);
  }
  .ben-card h3 .num {
    color: var(--yellow);
    margin-right: 8px;
  }
  .ben-card p {
    color: var(--gray-light);
    font-size: 0.95rem;
    line-height: 1.65;
  }

  /* ===== CARACTERISTICAS ===== */
  #caracteristicas {
    background: var(--bg);
  }
  .specs-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 70px;
    align-items: start;
  }
  .specs-list h3,
  .specs-table-wrap h3 {
    font-family: 'Anton', sans-serif;
    font-size: 1.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 28px;
    color: var(--white);
  }
  .specs-list ul {
    list-style: none;
  }
  .specs-list li {
    padding: 16px 0;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: flex-start;
    gap: 14px;
    font-size: 0.98rem;
    color: var(--gray-light);
  }
  .specs-list li::before {
    content: '▸';
    color: var(--yellow);
    font-weight: 800;
    font-size: 1rem;
    margin-top: 2px;
  }
  .specs-list li strong { color: var(--white); }
  .specs-table {
    width: 100%;
    border-collapse: collapse;
    background: var(--bg-2);
    border: 1px solid var(--border);
    border-radius: 8px;
    overflow: hidden;
  }
  .specs-table tr { border-bottom: 1px solid var(--border); }
  .specs-table tr:last-child { border-bottom: none; }
  .specs-table tr:hover { background: rgba(255,204,0,0.03); }
  .specs-table td {
    padding: 14px 20px;
    font-size: 0.93rem;
  }
  .specs-table td:first-child {
    color: var(--gray);
    width: 55%;
  }
  .specs-table td:last-child {
    color: var(--white);
    font-weight: 600;
    text-align: right;
  }
  .specs-table td:last-child .hl { color: var(--yellow); }

  /* ===== EJERCICIOS ===== */
  #ejercicios {
    background: var(--bg-2);
    overflow: hidden;
    position: relative;
  }
  #ejercicios::before {
    content: '';
    position: absolute;
    top: 20%; left: -5%;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(255,204,0,0.07) 0%, transparent 70%);
    pointer-events: none;
  }
  .ej-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
  }
  .ej-card {
    background: var(--bg-3);
    border: 1px solid var(--border);
    padding: 20px;
    border-radius: 6px;
    transition: all 0.25s;
    display: flex;
    align-items: flex-start;
    gap: 14px;
  }
  .ej-card:hover {
    transform: translateY(-3px);
    border-color: var(--border-yellow);
    background: var(--bg-3);
  }
  .ej-num {
    font-family: 'Anton', sans-serif;
    color: var(--yellow);
    font-size: 1.2rem;
    flex-shrink: 0;
    min-width: 28px;
    letter-spacing: 1px;
  }
  .ej-content h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--white);
    margin-bottom: 4px;
  }
  .ej-content span {
    font-size: 0.78rem;
    color: var(--gray);
  }
  .ej-card {
    cursor: pointer;
    display: grid;
    grid-template-columns: auto 70px minmax(0, 1fr);
    align-items: center;
    gap: 14px;
  }
  .ej-card:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(255, 204, 0, 0.24);
  }
  .ej-figure {
    width: 70px;
    min-width: 70px;
    height: 98px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 6px;
    border-radius: 16px;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.08);
  }
  .ej-figure svg {
    width: 100%;
    height: auto;
  }
  .ej-figure .outline {
    fill: none;
    stroke: rgba(255,255,255,0.16);
    stroke-width: 1.5;
  }
  .ej-figure .muscle {
    fill: transparent;
    stroke: rgba(255,255,255,0.3);
    stroke-width: 1.2;
    transition: fill 0.2s ease, stroke 0.2s ease;
  }
  .ej-figure .active {
    fill: rgba(255, 204, 0, 0.35);
    stroke: rgba(255, 204, 0, 0.95);
  }

  .anatomy-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    justify-items: stretch;
    align-items: stretch;
  }
  .anatomy-card {
    width: 100%;
    max-width: none;
    text-align: left;
  }
  .anatomy-box {
    min-height: 140px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 12px;
    padding: 24px;
    border-radius: 24px;
    border: 1px solid rgba(255,255,255,0.12);
    background: rgba(255,255,255,0.04);
    transition: transform 0.18s ease, background 0.18s ease, border-color 0.18s ease;
  }
  .anatomy-box:hover,
  .anatomy-box:focus-within {
    transform: translateY(-2px);
    background: rgba(255,255,255,0.1);
    border-color: rgba(255,255,255,0.2);
  }
  .anatomy-num {
    font-size: 2rem;
    font-weight: 900;
    color: var(--yellow);
    letter-spacing: 0.1em;
  }
  .anatomy-copy strong {
    display: block;
    font-size: 1rem;
    line-height: 1.2;
    margin-bottom: 6px;
    color: #fff;
  }
  .anatomy-copy span {
    display: block;
    color: rgba(255,255,255,0.75);
    font-size: 0.95rem;
    line-height: 1.4;
  }
  .anatomy-label,
  .anatomy-figure,
  .anatomy-image,
  .anatomy-region {
    display: none;
  }

  @media (max-width: 860px) {
    .anatomy-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .anatomy-card {
      max-width: 100%;
    }
  }

  /* Tooltip for muscle hover */
  .muscle-tooltip {
    position: fixed;
    pointer-events: none;
    background: rgba(22,22,22,0.95);
    color: #fff;
    padding: 8px 10px;
    font-size: 13px;
    border-radius: 6px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.6);
    z-index: 1100;
    transform: translate(-50%, -110%);
    white-space: nowrap;
    opacity: 0;
    transition: opacity 160ms ease, transform 160ms ease;
  }
  .muscle-tooltip.show {
    opacity: 1;
    transform: translate(-50%, -120%);
  }
  .muscle-tooltip .tip-entry { display:flex; gap:8px; align-items:flex-start; padding:6px 0; border-bottom:1px solid rgba(255,255,255,0.04); }
  .muscle-tooltip .tip-entry:last-child { border-bottom: none; }
  .muscle-tooltip .tip-num { color: #ffd100; font-weight:700; width:36px; text-align:center; }
  .muscle-tooltip .tip-body { display:flex; flex-direction:column; max-width:280px; }
  .muscle-tooltip .tip-title { font-weight:700; font-size:13px; }
  .muscle-tooltip .tip-muscles { font-size:12px; color: rgba(255,255,255,0.8); margin-top:4px; }
  .ej-card:hover,
  .ej-card:focus-within {
    transform: translateY(-3px);
    border-color: var(--border-yellow);
    background: var(--bg-3);
  }

  /* ===== COMPARATIVA ===== */
  #comparativa {
    background: var(--bg);
    overflow: hidden;
  }
  .comp-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    max-width: 820px;
    margin: 0 auto;
    align-items: center;
  }
  .comp-card {
    background: var(--bg-2);
    border: 1px solid var(--border);
    padding: 44px 36px;
    border-radius: 12px;
    position: relative;
    transition: transform 0.4s, border-color 0.3s;
  }
  .comp-card.bad {
    opacity: 0.85;
  }
  .comp-card.good {
    border-color: var(--border-yellow);
    background: linear-gradient(180deg, var(--bg-3), var(--bg-2));
    box-shadow: 0 20px 60px rgba(255,204,0,0.08);
  }
  .comp-card.good::before {
    content: 'RECOMENDADO';
    position: absolute;
    top: -12px; left: 50%;
    transform: translateX(-50%);
    background: var(--yellow);
    color: #0a0a0a;
    padding: 5px 16px;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 2px;
    border-radius: 100px;
  }
  .comp-card h3 {
    font-family: 'Anton', sans-serif;
    font-size: 1.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 16px;
  }
  .comp-card.bad h3 { color: var(--gray-light); }
  .comp-card.good h3 { color: var(--white); }
  .comp-card.good h3 .accent { color: var(--yellow); }
  .comp-price {
    font-family: 'Anton', sans-serif;
    font-size: 2.6rem;
    margin-bottom: 6px;
    letter-spacing: 1px;
  }
  .comp-card.bad .comp-price { color: var(--gray-light); }
  .comp-card.good .comp-price { color: var(--yellow); }
  .comp-price-sub {
    font-size: 0.85rem;
    color: var(--gray);
    margin-bottom: 28px;
  }
  .comp-list {
    list-style: none;
  }
  .comp-list li {
    padding: 12px 0;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: flex-start;
    gap: 12px;
    color: var(--gray-light);
    font-size: 0.95rem;
  }
  .comp-list li:last-child { border-bottom: none; }
  .comp-card.bad .comp-list li::before {
    content: '✕';
    color: #ff5555;
    font-weight: 800;
  }
  .comp-card.good .comp-list li::before {
    content: '✓';
    color: var(--yellow);
    font-weight: 800;
    font-size: 1.05rem;
  }

  /* ===== TESTIMONIOS ===== */
  #testimonios {
    background: var(--bg-2);
    overflow: hidden;
  }
  .test-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }
  .test-card {
    background: var(--bg-3);
    border: 1px solid var(--border);
    padding: 32px 28px;
    border-radius: 8px;
    transition: transform 0.3s, border-color 0.3s;
    position: relative;
  }
  .test-card:hover {
    transform: translateY(-4px);
    border-color: var(--border-yellow);
  }
  .test-stars {
    display: flex;
    gap: 3px;
    margin-bottom: 18px;
  }
  .test-stars i {
    width: 16px;
    height: 16px;
    color: var(--yellow) !important;
    fill: var(--yellow) !important;
    stroke: var(--yellow) !important;
    stroke-width: 1;
  }
  .test-stars i svg {
    width: 16px;
    height: 16px;
    fill: currentColor;
    stroke: currentColor;
  }
  .test-text {
    color: var(--gray-light);
    font-size: 0.95rem;
    line-height: 1.7;
    margin-bottom: 24px;
    font-style: italic;
  }
  .test-text::before { content: '"'; color: var(--yellow); font-size: 1.4rem; margin-right: 2px; }
  .test-text::after { content: '"'; color: var(--yellow); font-size: 1.4rem; margin-left: 2px; }
  .test-author {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-top: 20px;
    border-top: 1px solid var(--border);
  }
  .test-author-info strong {
    display: block;
    color: var(--white);
    font-size: 0.95rem;
    margin-bottom: 2px;
  }
  .test-author-info span {
    font-size: 0.78rem;
    color: var(--gray);
  }
  .test-verified {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.7rem;
    color: var(--yellow);
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 4px 10px;
    background: var(--yellow-soft);
    border-radius: 100px;
    border: 1px solid var(--border-yellow);
  }
  .test-verified i { width: 13px; height: 13px; stroke-width: 2; }

  /* ===== GARANTIAS / TRUST ===== */
  #trust {
    background: var(--bg);
    padding: 80px 32px;
  }
  .trust-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 28px;
  }
  .trust-card {
    text-align: center;
    padding: 32px 24px;
  }
  .trust-icon {
    width: 64px; height: 64px;
    background: var(--yellow-soft);
    border: 1px solid var(--border-yellow);
    color: var(--yellow);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 1.7rem;
    margin: 0 auto 18px;
    font-weight: 800;
    font-family: 'Anton', sans-serif;
  }
  .trust-icon i { width: 28px; height: 28px; stroke-width: 1.75; color: var(--yellow);
  }
  .trust-card h4 {
    font-family: 'Anton', sans-serif;
    font-size: 1.15rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
    color: var(--white);
  }
  .trust-card p {
    font-size: 0.85rem;
    color: var(--gray);
  }

  /* ===== PARALLAX BANNER ===== */
  .parallax-banner {
    height: 77vh;
    min-height: 440px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--bg);
  }
  .parallax-bg {
    position: absolute;
    inset: -10%;
    z-index: 0;
    background:
      radial-gradient(circle at 30% 50%, rgba(255,204,0,0.25) 0%, transparent 50%),
      radial-gradient(circle at 70% 50%, rgba(255,204,0,0.12) 0%, transparent 50%),
      linear-gradient(135deg, #0a0a0a 0%, #1a1500 50%, #0a0a0a 100%);
    will-change: transform;
  }
  .parallax-img {
    position: absolute;
    inset: 0;
    z-index: 1;
    overflow: hidden;
  }
  .parallax-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    opacity: 0.35;
    mix-blend-mode: luminosity;
  }
  .parallax-text {
    position: relative;
    z-index: 3;
    text-align: center;
    padding: 90px 32px;
    max-width: 880px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0;
  }
  .parallax-text h2 {
    font-family: 'Anton', sans-serif;
    font-size: clamp(2.4rem, 7vw, 5.4rem);
    text-transform: uppercase;
    line-height: 0.95;
    letter-spacing: 2px;
    margin-bottom: 22px;
    color: var(--white);
    text-shadow: 0 4px 40px rgba(255,204,0,0.3);
  }
  .parallax-text h2 .accent { color: var(--yellow); }
  .parallax-text p {
    font-size: 1.1rem;
    color: var(--gray-light);
    max-width: 620px;
    margin: 0 auto 28px;
  }
  .parallax-stock {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(0,0,0,0.4);
    border: 1px solid var(--border-yellow);
    padding: 8px 20px;
    border-radius: 100px;
    margin-top: 18px;
    font-size: 0.8rem;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--yellow);
    font-weight: 700;
    backdrop-filter: blur(10px);
  }
  .parallax-stock::before {
    content: '';
    width: 8px; height: 8px;
    background: var(--yellow);
    border-radius: 50%;
    box-shadow: 0 0 10px var(--yellow-glow);
    animation: pulse 1.4s ease-in-out infinite;
  }

  /* ===== FAQ ===== */
  #faq {
    background: var(--bg-2);
  }
  .faq-wrapper {
    max-width: 880px;
    margin: 0 auto;
  }
  .faq-item {
    background: var(--bg-3);
    border: 1px solid var(--border);
    border-radius: 6px;
    margin-bottom: 12px;
    overflow: hidden;
    transition: border-color 0.3s;
  }
  .faq-item:hover { border-color: var(--border-yellow); }
  .faq-q {
    width: 100%;
    background: transparent;
    color: var(--white);
    padding: 22px 28px;
    text-align: left;
    font-size: 1rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    transition: color 0.2s;
  }
  .faq-q:hover { color: var(--yellow); }
  .faq-q-icon {
    flex-shrink: 0;
    width: 28px; height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--yellow);
    transition: transform 0.3s;
    font-weight: 800;
    font-size: 1.3rem;
  }
  .faq-item.open .faq-q-icon { transform: rotate(45deg); }
  .faq-a {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .faq-a-inner {
    padding: 0 28px 24px;
    color: var(--gray-light);
    font-size: 0.95rem;
    line-height: 1.75;
  }

  /* ===== COMPRA / CTA FINAL ===== */
  #comprar {
    background: var(--bg);
    padding: 120px 32px;
    position: relative;
    overflow: hidden;
  }
  #comprar::before {
    content: '';
    position: absolute;
    top: -20%; left: -10%;
    width: 600px; height: 600px;
    background: radial-gradient(circle, rgba(255,204,0,0.08) 0%, transparent 60%);
    pointer-events: none;
  }
  .buy-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    position: relative;
  }
  .buy-visual {
    aspect-ratio: 4/5;
    border-radius: 10px;
    overflow: hidden;
    background: linear-gradient(135deg, #131313, #1f1f1f);
    border: 1px solid var(--border-yellow);
    position: relative;
  }
  .buy-visual img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.6s cubic-bezier(0.2, 0.8, 0.2, 1);
  }
  .buy-visual:hover img { transform: scale(1.04); }
  .buy-badge {
    position: absolute;
    top: 22px; right: 22px;
    background: var(--yellow);
    color: #0a0a0a;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 8px 14px;
    border-radius: 4px;
    box-shadow: 0 8px 20px var(--yellow-glow);
    z-index: 2;
  }
  .buy-content h2 {
    font-family: 'Anton', sans-serif;
    font-size: clamp(2.2rem, 4.8vw, 3.4rem);
    line-height: 1.05;
    text-transform: uppercase;
    margin-bottom: 20px;
  }
  .buy-content h2 .accent { color: var(--yellow); }
  .buy-content > p {
    color: var(--gray-light);
    margin-bottom: 32px;
    font-size: 1rem;
  }
  .buy-pricing {
    background: var(--bg-2);
    border: 1px solid var(--border);
    padding: 28px 32px;
    border-radius: 10px;
    margin-bottom: 32px;
  }
  .buy-price-main {
    display: flex;
    align-items: baseline;
    gap: 14px;
    margin-bottom: 8px;
  }
  .buy-price-main .currency {
    color: var(--yellow);
    font-family: 'Anton', sans-serif;
    font-size: 1.6rem;
  }
  .buy-price-main .amount {
    font-family: 'Anton', sans-serif;
    font-size: 3.2rem;
    color: var(--white);
    line-height: 1;
  }
  .buy-price-main .strike {
    color: var(--gray);
    text-decoration: line-through;
    font-size: 1rem;
  }
  .buy-price-main .off {
    background: var(--yellow);
    color: #0a0a0a;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 800;
    letter-spacing: 1px;
  }
  .buy-installment {
    color: var(--gray-light);
    font-size: 0.95rem;
    margin-bottom: 16px;
  }
  .buy-installment strong { color: var(--yellow); }
  .buy-perks {
    list-style: none;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid var(--border);
  }
  .buy-perks li {
    padding: 6px 0;
    color: var(--gray-light);
    font-size: 0.88rem;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .buy-perks li::before {
    content: '✓';
    color: var(--yellow);
    font-weight: 800;
  }
  .buy-cta-group {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }
  .buy-cta-group .btn-primary,
  .buy-cta-group .btn-whatsapp { flex: 1; min-width: 200px; justify-content: center; }

  /* ===== FOOTER ===== */
  footer {
    background: #050505;
    padding: 60px 32px 30px;
    border-top: 1px solid var(--border);
  }
  .footer-grid {
    max-width: var(--max);
    margin: 0 auto;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 50px;
    margin-bottom: 50px;
  }
  .footer-brand .nav-logo {
    font-size: 2.1rem;
    margin-bottom: 16px;
    display: inline-block;
  }
  .footer-brand p {
    color: var(--gray);
    font-size: 0.9rem;
    max-width: 340px;
  }
  .footer-col h4 {
    font-family: 'Anton', sans-serif;
    font-size: 1rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: var(--white);
    margin-bottom: 18px;
  }
  .footer-col ul { list-style: none; }
  .footer-col li { margin-bottom: 10px; }
  .footer-col a, .footer-col span {
    color: var(--gray);
    font-size: 0.88rem;
    transition: color 0.2s;
  }
  .footer-col a:hover { color: var(--yellow); }
  .footer-bottom {
    max-width: var(--max);
    margin: 0 auto;
    padding-top: 24px;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
  }
  .footer-bottom p {
    color: var(--gray);
    font-size: 0.82rem;
  }
  .footer-bottom .accent { color: var(--yellow); }

  /* ===== STICKY WHATSAPP ===== */
  .whatsapp-float {
    position: fixed;
    bottom: 24px; right: 24px;
    z-index: 999;
    background: #25d366;
    color: white;
    width: 60px; height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(37, 211, 102, 0.4);
    transition: transform 0.2s, box-shadow 0.3s;
  }
  .whatsapp-float i { width: 28px; height: 28px; stroke-width: 2; color: white; }
  .whatsapp-float:hover {
    transform: scale(1.08);
    box-shadow: 0 12px 32px rgba(37, 211, 102, 0.55);
  }

  /* ===== REVEAL ANIMATIONS ===== */
  .reveal {
    opacity: 0;
    transform: translateY(40px);
    transition: opacity 0.8s cubic-bezier(0.2, 0.8, 0.2, 1), transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
  }
  .reveal.visible {
    opacity: 1;
    transform: translateY(0);
  }
  .reveal-left {
    opacity: 0;
    transform: translateX(-50px);
    transition: opacity 0.8s cubic-bezier(0.2, 0.8, 0.2, 1), transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
  }
  .reveal-left.visible {
    opacity: 1;
    transform: translateX(0);
  }
  .reveal-right {
    opacity: 0;
    transform: translateX(50px);
    transition: opacity 0.8s cubic-bezier(0.2, 0.8, 0.2, 1), transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
  }
  .reveal-right.visible {
    opacity: 1;
    transform: translateX(0);
  }
  .reveal-scale {
    opacity: 0;
    transform: scale(0.92);
    transition: opacity 0.8s cubic-bezier(0.2, 0.8, 0.2, 1), transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
  }
  .reveal-scale.visible {
    opacity: 1;
    transform: scale(1);
  }
  .stagger > * {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.7s cubic-bezier(0.2, 0.8, 0.2, 1), transform 0.7s cubic-bezier(0.2, 0.8, 0.2, 1);
  }
  .stagger.visible > * {
    opacity: 1;
    transform: translateY(0);
  }
  .stagger.visible > *:nth-child(1) { transition-delay: 0.04s; }
  .stagger.visible > *:nth-child(2) { transition-delay: 0.10s; }
  .stagger.visible > *:nth-child(3) { transition-delay: 0.16s; }
  .stagger.visible > *:nth-child(4) { transition-delay: 0.22s; }
  .stagger.visible > *:nth-child(5) { transition-delay: 0.28s; }
  .stagger.visible > *:nth-child(6) { transition-delay: 0.34s; }
  .stagger.visible > *:nth-child(7) { transition-delay: 0.40s; }
  .stagger.visible > *:nth-child(8) { transition-delay: 0.46s; }
  .stagger.visible > *:nth-child(n+9) { transition-delay: 0.50s; }

  /* ===== RESPONSIVE ===== */
  @media (max-width: 1024px) {
    .ben-grid { grid-template-columns: repeat(2, 1fr); }
    .test-grid { grid-template-columns: repeat(2, 1fr); }
    .trust-grid { grid-template-columns: repeat(2, 1fr); }
    .ej-grid { grid-template-columns: repeat(3, 1fr); }
    .ej-panel { grid-template-columns: 1fr; }
    .footer-grid { grid-template-columns: 1fr 1fr; }
  }
  @media (max-width: 768px) {
    .top-strip { display: none; }
    .nav {
      position: relative;
      top: auto;
      padding: 14px 18px;
      background: rgba(10, 10, 10, 1) !important;
      backdrop-filter: none;
      border-bottom: 1px solid var(--border);
    }
    .nav-links { display: none; }
    .nav-links.mobile-open {
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 57px; left: 0; right: 0;
      background: rgba(10, 10, 10, 0.98);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      padding: 20px 24px 28px;
      gap: 6px;
      border-bottom: 1px solid var(--border);
      z-index: 999;
    }
    .nav-links.mobile-open a {
      padding: 14px 0;
      font-size: 1rem;
      border-bottom: 1px solid var(--border);
    }
    .nav-links.mobile-open a:last-child { border-bottom: none; }
    .nav-burger { display: block; }
    .nav-cta { padding: 8px 14px; font-size: 0.72rem; }
    section { padding: 80px 20px; }
    .scroll-video-hero {
      height: auto;
      min-height: 100vh;
      padding-bottom: 24px;
    }
    .scroll-video-sticky {
      position: relative;
      top: auto;
      height: auto;
      min-height: 110vh;
      width: 100%;
    }
    .scroll-progress-bar { display: none; }
    .scroll-hint { display: none; }
    .hero-content {
      position: relative;
      inset: auto;
      justify-content: flex-start;
      align-items: center;
      min-height: 100vh;
      padding: 120px 18px 30px;
    }
    .hero-title {
      font-size: clamp(1.7rem, 5vw, 2rem);
      max-width: 100%;
      letter-spacing: 0.4px;
      line-height: 1.2;
      margin: 0 auto 18px;
    }
    .hero-subtitle {
      font-size: 1rem;
      max-width: 100%;
      margin-bottom: 24px;
    }
    .hero-price-block {
      flex-direction: column;
      gap: 14px;
      width: 100%;
      max-width: 360px;
    }
    .hero-savings-grid {
      grid-template-columns: 1fr;
    }
    .price-card { min-width: auto; width: 100%; text-align: center; }
    .offer-badge { right: 50%; transform: translateX(50%); }
    .specs-grid,
    .comp-grid,
    .buy-grid { grid-template-columns: 1fr; gap: 36px; }
    .ben-grid { grid-template-columns: 1fr; }
    .ej-grid { grid-template-columns: repeat(2, 1fr); }
    .test-grid { grid-template-columns: 1fr; }
    .trust-grid { grid-template-columns: repeat(2, 1fr); gap: 18px; }
    .footer-grid { grid-template-columns: 1fr; gap: 36px; }
    .buy-visual { aspect-ratio: 4/3; }
    .buy-cta-group .btn-primary,
    .buy-cta-group .btn-whatsapp { width: 100%; min-width: auto; }
  }
  @media (max-width: 480px) {
    .hero-cta-group { flex-direction: column; width: 100%; }
    .btn-primary, .btn-whatsapp { width: 100%; justify-content: center; padding: 15px 28px; }
    .trust-grid { grid-template-columns: 1fr; }
    .whatsapp-float { width: 52px; height: 52px; font-size: 1.5rem; }
  }
  @media (prefers-reduced-motion: reduce) {
    .scroll-video-hero { height: 100vh; }
    .reveal, .reveal-left, .reveal-right, .reveal-scale,
    .stagger > * {
      opacity: 1;
      transform: none;
      transition: none;
    }
    * { animation-duration: 0.01s !important; }
  }

  /* ===== PRODUCTO SHOWCASE ===== */
  #producto {
    background: var(--bg-2);
    padding: 100px 32px;
    overflow: hidden;
  }
  .showcase-grid {
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    gap: 70px;
    align-items: center;
    max-width: var(--max);
    margin: 0 auto;
  }
  .showcase-img-wrap {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--border-yellow);
    cursor: zoom-in;
    box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 40px rgba(255,204,0,0.1);
    transition: box-shadow 0.3s, transform 0.3s;
  }
  .showcase-img-wrap:hover {
    transform: scale(1.01);
    box-shadow: 0 28px 80px rgba(0,0,0,0.6), 0 0 60px rgba(255,204,0,0.2);
  }
  .showcase-img-wrap img {
    width: 100%;
    display: block;
    object-fit: cover;
  }
  .showcase-zoom-hint {
    position: absolute;
    bottom: 16px; right: 16px;
    background: rgba(0,0,0,0.7);
    color: var(--yellow);
    border: 1px solid var(--border-yellow);
    border-radius: 6px;
    padding: 6px 12px;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    gap: 6px;
    backdrop-filter: blur(8px);
    transition: opacity 0.2s;
  }
  .showcase-img-wrap:hover .showcase-zoom-hint { opacity: 0; }
  .showcase-zoom-hint i { width: 13px; height: 13px; }
  .showcase-content h2 {
    font-family: 'Anton', sans-serif;
    font-size: clamp(2rem, 4vw, 3rem);
    text-transform: uppercase;
    letter-spacing: 1px;
    line-height: 1.05;
    margin-bottom: 16px;
  }
  .showcase-content h2 .accent { color: var(--yellow); }
  .showcase-content p {
    color: var(--gray-light);
    font-size: 1.05rem;
    line-height: 1.7;
    margin-bottom: 28px;
  }
  .showcase-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 32px;
  }
  .showcase-tag {
    background: var(--yellow-soft);
    border: 1px solid var(--border-yellow);
    color: var(--yellow);
    padding: 6px 14px;
    border-radius: 100px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
  }
  @media (max-width: 768px) {
    .showcase-grid { grid-template-columns: 1fr; gap: 32px; }
    #producto { padding: 70px 20px; }
  }

  /* ===== LIGHTBOX ===== */
  .lightbox {
    position: fixed;
    inset: 0;
    z-index: 3000;
    background: rgba(0,0,0,0.95);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s, visibility 0.3s;
    cursor: zoom-out;
  }
  .lightbox.open { opacity: 1; visibility: visible; }
  .lightbox img {
    max-width: 100%;
    max-height: 90vh;
    object-fit: contain;
    border-radius: 8px;
    transform: scale(0.9);
    transition: transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
    box-shadow: 0 30px 80px rgba(0,0,0,0.8);
  }
  .lightbox.open img { transform: scale(1); }
  .lightbox-close {
    position: fixed;
    top: 20px; right: 20px;
    width: 44px; height: 44px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    color: var(--white);
    border-radius: 50%;
    font-size: 1.4rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.2s, transform 0.2s;
    z-index: 3001;
  }
  .lightbox-close:hover { background: var(--yellow); color: #0a0a0a; transform: rotate(90deg); }

  /* ===== CHECKOUT INLINE ===== */
  #comprar { background: var(--bg); padding: 120px 32px; }
  .checkout-grid {
    display: grid;
    grid-template-columns: 1fr 1.3fr;
    gap: 40px;
    align-items: start;
    max-width: var(--max);
    margin: 0 auto;
  }
  .checkout-summary {
    background: var(--bg-2);
    border: 1px solid var(--border-yellow);
    border-radius: 12px;
    padding: 32px;
    position: sticky;
    top: 80px;
  }
  .checkout-summary h2 {
    font-family: 'Anton', sans-serif;
    font-size: 1.4rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .checkout-summary h2 i { width: 20px; height: 20px; color: var(--yellow); }
  .order-product {
    display: flex;
    gap: 16px;
    align-items: center;
    padding: 16px 0;
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    margin-bottom: 20px;
  }
  .order-product img {
    width: 72px; height: 72px;
    object-fit: cover;
    border-radius: 8px;
    flex-shrink: 0;
    border: 1px solid var(--border);
  }
  .order-product-info { flex: 1; }
  .order-product-info strong {
    display: block;
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--white);
    margin-bottom: 4px;
  }
  .order-product-info span { font-size: 0.78rem; color: var(--gray); }
  .order-product-price {
    font-family: 'Anton', sans-serif;
    font-size: 1.4rem;
    color: var(--white);
    flex-shrink: 0;
  }
  .order-breakdown { list-style: none; margin-bottom: 16px; }
  .order-breakdown li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    font-size: 0.92rem;
    border-bottom: 1px solid var(--border);
    color: var(--gray-light);
  }
  .order-breakdown li:last-child { border-bottom: none; }
  .order-breakdown .free { color: #22c55e; font-weight: 700; }
  .order-breakdown .discount { color: #f87171; }
  .order-total {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    padding: 16px 0 12px;
    border-top: 2px solid var(--border-yellow);
    margin-top: 4px;
  }
  .order-total span:first-child {
    font-family: 'Anton', sans-serif;
    font-size: 1.2rem;
    text-transform: uppercase;
    letter-spacing: 1px;
  }
  .order-total .total-price {
    font-family: 'Anton', sans-serif;
    font-size: 2rem;
    color: var(--white);
  }
  .order-total .total-price .cur { color: var(--yellow); font-size: 1.2rem; margin-right: 3px; }
  .order-installment {
    font-size: 0.82rem;
    color: var(--gray);
    margin-bottom: 16px;
  }
  .order-installment strong { color: var(--yellow); }
  .stock-alert {
    background: rgba(255, 204, 0, 0.08);
    border: 1px solid rgba(255, 204, 0, 0.3);
    border-radius: 8px;
    padding: 12px 16px;
    font-size: 0.85rem;
    color: var(--gray-light);
    display: flex;
    gap: 10px;
    align-items: flex-start;
  }
  .stock-alert i { color: var(--yellow); flex-shrink: 0; width: 16px; height: 16px; margin-top: 1px; }
  .stock-alert strong { color: var(--yellow); }

  /* Checkout form */
  .checkout-form-wrap {
    background: var(--bg-2);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 36px;
  }
  .checkout-form-wrap h3 {
    font-family: 'Anton', sans-serif;
    font-size: 1.4rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 24px;
    color: var(--white);
  }
  .cf-error {
    background: rgba(255, 85, 85, 0.1);
    border: 1px solid rgba(255, 85, 85, 0.3);
    color: #ff8a8a;
    padding: 12px 16px;
    border-radius: 6px;
    font-size: 0.88rem;
    margin-bottom: 16px;
    display: none;
  }
  .cf-error.show { display: block; }
  .cf-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
  .cf-group { margin-bottom: 14px; }
  .cf-group label {
    display: block;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--gray);
    margin-bottom: 6px;
  }
  .cf-group label .req { color: var(--yellow); }
  .cf-group input,
  .cf-group select,
  .cf-group textarea {
    width: 100%;
    background: var(--bg);
    border: 1px solid var(--border);
    color: var(--white);
    padding: 13px 15px;
    border-radius: 6px;
    font-size: 0.95rem;
    font-family: inherit;
    transition: border-color 0.2s;
  }
  .cf-group input:focus,
  .cf-group select:focus,
  .cf-group textarea:focus {
    outline: none;
    border-color: var(--yellow);
  }
  .cf-group textarea { resize: vertical; min-height: 90px; }
  .cf-group select {
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ffcc00'%3e%3cpath d='M7 10l5 5 5-5z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 10px center;
    padding-right: 36px;
  }
  .cf-submit {
    width: 100%;
    margin-top: 8px;
    background: var(--yellow);
    color: #0a0a0a;
    padding: 18px 28px;
    font-size: 1rem;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.25s;
    font-family: inherit;
  }
  .cf-submit i { width: 20px; height: 20px; stroke-width: 2.5; }
  .cf-submit:hover:not(:disabled) {
    background: var(--yellow-dark);
    transform: translateY(-2px);
    box-shadow: 0 12px 28px var(--yellow-glow);
  }
  .cf-submit:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
  .cf-submit .spinner {
    width: 18px; height: 18px;
    border: 2px solid rgba(10,10,10,0.3);
    border-top-color: #0a0a0a;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    display: none;
  }
  .cf-loading .cf-submit .spinner { display: inline-block; }
  .cf-disclaimer {
    font-size: 0.75rem;
    color: var(--gray);
    text-align: center;
    margin-top: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }
  .cf-disclaimer i { width: 13px; height: 13px; }
  .cf-success {
    display: none;
    text-align: center;
    padding: 40px 20px;
  }
  .cf-success.show { display: block; }
  .cf-success-icon {
    width: 80px; height: 80px;
    background: var(--yellow);
    color: #0a0a0a;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    box-shadow: 0 12px 40px var(--yellow-glow);
    animation: successPop 0.5s cubic-bezier(0.2, 0.8, 0.2, 1.4);
  }
  .cf-success-icon i { width: 40px; height: 40px; stroke-width: 2.5; }
  .cf-success h3 {
    font-family: 'Anton', sans-serif;
    font-size: 1.8rem;
    text-transform: uppercase;
    margin-bottom: 12px;
  }
  .cf-success p { color: var(--gray-light); margin-bottom: 24px; font-size: 0.95rem; }

  @media (max-width: 768px) {
    .checkout-grid { grid-template-columns: 1fr; gap: 24px; }
    .checkout-summary { position: static; }
    .checkout-form-wrap { padding: 24px; }
    .cf-row { grid-template-columns: 1fr; gap: 0; }
    #comprar { padding: 60px 20px; }
  }

  /* === ANTIGUA MODAL (solo mantiene el keyframe que se reutiliza) === */
  .modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 2000;
    background: rgba(0,0,0,0.82);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0.3s ease;
    overflow-y: auto;
  }
  .modal-overlay.open {
    opacity: 1;
    visibility: visible;
  }
  .modal-card {
    background: var(--bg-2);
    border: 1px solid var(--border-yellow);
    border-radius: 12px;
    width: 100%;
    max-width: 560px;
    max-height: calc(100vh - 48px);
    overflow-y: auto;
    position: relative;
    transform: translateY(30px) scale(0.96);
    transition: transform 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
    box-shadow: 0 30px 80px rgba(0,0,0,0.6), 0 0 0 1px var(--border-yellow), 0 0 60px rgba(255,204,0,0.12);
  }
  .modal-overlay.open .modal-card { transform: translateY(0) scale(1); }

  .modal-header {
    padding: 32px 36px 20px;
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 0;
    background: var(--bg-2);
    z-index: 2;
  }
  .modal-eyebrow {
    display: inline-block;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    color: var(--yellow);
    margin-bottom: 10px;
  }
  .modal-title {
    font-family: 'Anton', sans-serif;
    font-size: 1.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    line-height: 1.05;
    color: var(--white);
    margin-bottom: 6px;
  }
  .modal-title .accent { color: var(--yellow); }
  .modal-sub {
    font-size: 0.9rem;
    color: var(--gray-light);
  }
  .modal-close {
    position: absolute;
    top: 18px; right: 18px;
    width: 36px; height: 36px;
    background: rgba(255,255,255,0.05);
    border: 1px solid var(--border);
    color: var(--white);
    border-radius: 50%;
    font-size: 1.3rem;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s, transform 0.2s, color 0.2s;
  }
  .modal-close:hover {
    background: var(--yellow);
    color: #0a0a0a;
    transform: rotate(90deg);
  }

  .modal-body { padding: 24px 36px 32px; }

  .modal-form .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin-bottom: 14px;
  }
  .modal-form .form-group {
    margin-bottom: 14px;
  }
  .modal-form .form-group label {
    display: block;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--gray);
    margin-bottom: 6px;
  }
  .modal-form .form-group label .req { color: var(--yellow); }
  .modal-form .form-group input,
  .modal-form .form-group select,
  .modal-form .form-group textarea {
    width: 100%;
    background: var(--bg);
    border: 1px solid var(--border);
    color: var(--white);
    padding: 12px 14px;
    border-radius: 5px;
    font-size: 0.95rem;
    font-family: inherit;
    transition: border-color 0.2s, background 0.2s;
  }
  .modal-form .form-group input:focus,
  .modal-form .form-group select:focus,
  .modal-form .form-group textarea:focus {
    outline: none;
    border-color: var(--yellow);
    background: #050505;
  }
  .modal-form .form-group textarea { resize: vertical; min-height: 80px; }
  .modal-form .form-group select {
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ffcc00'%3e%3cpath d='M7 10l5 5 5-5z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 10px center;
    padding-right: 36px;
  }
  .modal-form .submit-btn {
    width: 100%;
    margin-top: 8px;
    background: var(--yellow);
    color: #0a0a0a;
    padding: 16px 28px;
    font-size: 0.95rem;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    border-radius: 5px;
    transition: all 0.25s;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
  }
  .modal-form .submit-btn:hover:not(:disabled) {
    background: var(--yellow-dark);
    transform: translateY(-2px);
    box-shadow: 0 12px 28px var(--yellow-glow);
  }
  .modal-form .submit-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
  }
  .modal-form .submit-btn .spinner {
    width: 16px; height: 16px;
    border: 2px solid rgba(10,10,10,0.3);
    border-top-color: #0a0a0a;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    display: none;
  }
  .modal-form.loading .submit-btn .spinner { display: inline-block; }
  .modal-form.loading .submit-btn .btn-label { opacity: 0.7; }
  @keyframes spin { to { transform: rotate(360deg); } }

  .modal-disclaimer {
    font-size: 0.75rem;
    color: var(--gray);
    text-align: center;
    margin-top: 16px;
    line-height: 1.5;
  }

  .modal-error {
    background: rgba(255, 85, 85, 0.1);
    border: 1px solid rgba(255, 85, 85, 0.3);
    color: #ff8a8a;
    padding: 12px 16px;
    border-radius: 5px;
    font-size: 0.88rem;
    margin-bottom: 16px;
    display: none;
  }
  .modal-error.show { display: block; }

  .modal-success {
    display: none;
    text-align: center;
    padding: 20px 0 4px;
  }
  .modal-success.show { display: block; }
  .modal-form.hidden { display: none; }
  .success-icon {
    width: 80px; height: 80px;
    background: var(--yellow);
    color: #0a0a0a;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 24px;
    box-shadow: 0 12px 40px var(--yellow-glow);
    animation: successPop 0.5s cubic-bezier(0.2, 0.8, 0.2, 1.4);
  }
  .success-icon i { width: 40px; height: 40px; stroke-width: 2.5; color: #0a0a0a; }
  @keyframes successPop {
    0% { transform: scale(0); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
  }
  .modal-success h3 {
    font-family: 'Anton', sans-serif;
    font-size: 1.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 12px;
    color: var(--white);
  }
  .modal-success p {
    color: var(--gray-light);
    margin-bottom: 24px;
    font-size: 0.95rem;
  }
  .modal-success .btn-primary {
    width: 100%;
    justify-content: center;
  }

  @media (max-width: 540px) {
    .modal-card { max-height: calc(100vh - 24px); }
    .modal-header { padding: 24px 24px 16px; }
    .modal-body { padding: 20px 24px 28px; }
    .modal-title { font-size: 1.5rem; }
    .modal-form .form-row { grid-template-columns: 1fr; gap: 0; }
  }

  body.modal-open { overflow: hidden; }
</style>
</head>
<body>

<!-- TOP STRIP -->
<div class="top-strip">
  Envío gratis a Lima <span>·</span> Garantía 1 año <span>·</span> STOCK LIMITADO
</div>

<!-- NAV -->
<nav class="nav" id="nav">
  <a href="#" class="nav-logo">
    <img src="assets/eiso-logo.png" alt="EISO SPORT" class="nav-logo-img">
  </a>
  <ul class="nav-links">
    <li><a href="#beneficios">Beneficios</a></li>
    <li><a href="#caracteristicas">Características</a></li>
    <li><a href="#ejercicios">Ejercicios</a></li>
    <li><a href="#testimonios">Testimonios</a></li>
    <li><a href="#faq">FAQ</a></li>
  </ul>
  <a href="#comprar" class="nav-cta">Arma tu gimnasio hoy</a>
  <button class="nav-burger" aria-label="Menú">≡</button>
</nav>

<!-- HERO SCROLL VIDEO -->
<section class="scroll-video-hero" id="scroll-hero">
  <div class="scroll-video-sticky">
    <video id="heroVideo" src="assets/polea-hero.mp4" playsinline muted preload="auto"></video>
    <div class="hero-content">
      <div class="hero-tag">Lo que gastas en el gym en un año, lo pagas una sola vez</div>
      <h1 class="hero-title">
        Lo que pagas en el gym<br>
        en un año, lo pagas una sola <span class="accent">vez</span>
      </h1>
      <p class="hero-subtitle">
        12 meses de mensualidad, traslado y horarios que no controlas. Esta polea la pagas una sola vez y la tienes para siempre en tu casa.
      </p>
      <div class="hero-price-block">
        <div class="price-card regular">
          <div class="label">Precio regular</div>
          <div class="value"><span class="cur">S/</span>1,290.00</div>
          <div class="sub">Lista normal</div>
        </div>
        <div class="price-card offer">
          <span class="offer-badge">EISO SPORT · -23%</span>
          <div class="label">Precio especial</div>
          <div class="value"><span class="cur">S/</span>990.00</div>
          <div class="sub">Ahorra S/ 300.00 · Stock limitado</div>
        </div>
      </div>
      <div class="hero-savings-block">
        <p class="hero-hook">¿Cuánto llevas pagando de mensualidad en el gym este año? Suma eso.</p>
        <div class="hero-savings-grid">
          <div class="save-card bad">
            <strong>Gym 12 meses</strong>
            <span>120 soles al mes</span>
            <div class="save-value">S/ 1,440</div>
          </div>
          <div class="save-vs">vs.</div>
          <div class="save-card good">
            <strong>Polea Multifuncional Eiso</strong>
            <span>Pago único</span>
            <div class="save-value">S/ 990</div>
          </div>
        </div>
        <p class="hero-hook-sub">12 meses de gimnasio — y la máquina no es tuya, los horarios no son tuyos, el espacio no es tuyo. Esta polea la pagas una sola vez y la tienes para siempre en tu casa.</p>
      </div>
      <div class="hero-cta-group">
        <a href="#comprar" class="btn-primary">Arma tu gimnasio hoy →</a>
        <a href="https://wa.me/51914270693?text=Hola%20Eiso%20Sport%2C%20vengo%20de%20la%20web%20y%20quiero%20coordinar%20mi%20polea%20multifuncional" class="btn-whatsapp btn-whatsapp--green" target="_blank" rel="noopener" style="background: linear-gradient(180deg, #25d366 0%, #1aa74a 100%) !important; color: #fff !important; border-color: #1ed760 !important; box-shadow: 0 14px 32px rgba(37, 211, 102, 0.32) !important;">
          <span class="btn-icon whatsapp-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="20" height="20"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          </span>
          Escríbenos y coordina
        </a>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIOS: aseguramos prueba social temprano -->
<section id="testimonios">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-eyebrow">Reseñas verificadas</span>
      <h2 class="section-title">Lo dicen <span class="accent">nuestros clientes</span></h2>
      <p class="section-subtitle">
        +273 unidades vendidas en Perú. Reseñas reales de compradores verificados.
      </p>
    </div>
    <div class="test-grid stagger">
      <article class="test-card">
        <div class="test-stars"><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i></div>
        <p class="test-text">Llevaba años pagando gym y nunca era constante. Compré la Polea Multifuncional Eiso hace 8 meses y ahora entreno todos los días. Pagué la máquina en 9 meses con lo que ahorré. La calidad es de gimnasio comercial.</p>
        <div class="test-author">
          <div class="test-author-info">
            <strong>Carlos Mendoza</strong>
            <span>Surco, Lima · ago. 2025</span>
          </div>
          <span class="test-verified"><i data-lucide="badge-check"></i> Verificado</span>
        </div>
      </article>
      <article class="test-card">
        <div class="test-stars"><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i></div>
        <p class="test-text">Soy entrenadora personal y atiendo a clientes en mi cochera. Esta máquina me permite ofrecer el mismo servicio que un gym pequeño. Los cables y poleas son súper suaves, la barra Smith desliza perfecto.</p>
        <div class="test-author">
          <div class="test-author-info">
            <strong>Diana Pacheco</strong>
            <span>Trujillo · mar. 2025</span>
          </div>
          <span class="test-verified"><i data-lucide="badge-check"></i> Verificado</span>
        </div>
      </article>
      <article class="test-card">
        <div class="test-stars"><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i></div>
        <p class="test-text">La armé yo solo en 4 horas con instructivo. La estructura es robustísima, ya he hecho sentadillas con 180 kg y ni se mueve. Eiso me asesoró por WhatsApp toda la compra y me llegó en 5 días a Arequipa.</p>
        <div class="test-author">
          <div class="test-author-info">
            <strong>Jorge Ramírez</strong>
            <span>Arequipa · ene. 2026</span>
          </div>
          <span class="test-verified"><i data-lucide="badge-check"></i> Verificado</span>
        </div>
      </article>
      <article class="test-card">
        <div class="test-stars"><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i></div>
        <p class="test-text">Compré la polea multifuncional para mi hijo que entrena CrossFit y yo terminé entrenando también. Las dominadas multi-grip son perfectas, los bloques de 140 kg me alcanzan para todos mis ejercicios de espalda y pierna.</p>
        <div class="test-author">
          <div class="test-author-info">
            <strong>Rosa Velásquez</strong>
            <span>Lima Norte · dic. 2025</span>
          </div>
          <span class="test-verified"><i data-lucide="badge-check"></i> Verificado</span>
        </div>
      </article>
      <article class="test-card">
        <div class="test-stars"><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i></div>
        <p class="test-text">Tengo un mini box de CrossFit y compré 2 poleas multifuncionales para mis alumnos. La inversión se pagó sola en 6 meses. La calidad-precio no la encuentras en ninguna marca importada por menos de S/5,000.</p>
        <div class="test-author">
          <div class="test-author-info">
            <strong>Andrés Salazar</strong>
            <span>Cusco · jul. 2025</span>
          </div>
          <span class="test-verified"><i data-lucide="badge-check"></i> Verificado</span>
        </div>
      </article>
      <article class="test-card">
        <div class="test-stars"><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i><i data-lucide="star"></i></div>
        <p class="test-text">Excelente compra. El envío llegó perfecto en cajas selladas. El servicio postventa de Eiso es muy bueno, me cambiaron una polea que vino con un detalle sin preguntas. Recomendadísima.</p>
        <div class="test-author">
          <div class="test-author-info">
            <strong>Luis Flores</strong>
            <span>Piura · oct. 2025</span>
          </div>
          <span class="test-verified"><i data-lucide="badge-check"></i> Verificado</span>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ANTES Y DESPUÉS -->
<section id="antes-despues" class="before-after-section reveal">
  <div class="container">
    <div class="before-after-wrap">
      <div class="before-after-copy">
        <div class="section-header">
          <span class="section-eyebrow">Antes y después</span>
          <h2 class="section-title">Mira el cambio real con la polea Eiso</h2>
          <p class="section-subtitle">Desliza la línea para comparar el espacio y el ambiente antes y después de instalar la polea multifuncional.</p>
        </div>
      </div>
      <div class="before-after-panel">
        <div class="before-after-frame">
          <img src="assets/foto-despues.jpg" alt="Después de usar la polea Eiso" />
          <div class="after-overlay">
            <img src="assets/foto-antes.jpg" alt="Antes de usar la polea Eiso" />
          </div>
          <div class="before-after-handle"></div>
        </div>
        <div class="before-after-controls">
          <span>Antes</span>
          <input type="range" min="0" max="100" value="50" id="beforeAfterRange" class="before-after-range" aria-label="Comparar antes y después" />
          <span>Después</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PRODUCTO SHOWCASE -->
<section id="producto">
  <div class="showcase-grid">
    <div class="showcase-img-wrap reveal-left" id="showcaseImg">
      <img src="assets/foto-polea.jpg" alt="Polea Multifuncional Eiso — vista completa" />
      <div class="showcase-zoom-hint">
        <i data-lucide="zoom-in"></i> Ver ampliada
      </div>
    </div>
    <div class="showcase-content reveal-right">
      <span class="section-eyebrow">El producto</span>
      <h2>Polea <span class="accent">Multifuncional</span><br>Eiso Sport</h2>
      <p>
        Desde el entrenamiento de fuerza hasta los entrenamientos funcionales, las posibilidades son ilimitadas.
        Con su sistema vertical de 14 alturas y ajustes prácticos además de 80 kilos en placas,
        tienes el poder de personalizar tu entrenamiento de acuerdo con tu nivel y objetivos.
      </p>
      <div class="showcase-tags">
        <span class="showcase-tag">14 alturas</span>
        <span class="showcase-tag">80 kg en placas</span>
        <span class="showcase-tag">Doble polea</span>
        <span class="showcase-tag">Barra dominadas</span>
        <span class="showcase-tag">Base antideslizante</span>
        <span class="showcase-tag">Acero 50×70×2mm</span>
      </div>
      <a href="#comprar" class="btn-primary">Lo quiero →</a>
    </div>
  </div>
</section>

<!-- BENEFICIOS -->
<section id="beneficios">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-eyebrow">Por qué elegirla</span>
      <h2 class="section-title">¿Por qué la <span class="accent">Polea Eiso</span>?</h2>
      <p class="section-subtitle">
        Desde el entrenamiento de fuerza hasta los entrenamientos funcionales, las posibilidades son ilimitadas.
      </p>
    </div>
    <div class="ben-grid stagger">
      <div class="ben-card">
        <div class="ben-icon-wrap"><i data-lucide="sliders-horizontal"></i></div>
        <h3><span class="num">01</span>14 alturas de regulación</h3>
        <p>Sistema vertical de 14 posiciones para ajuste preciso según cada ejercicio. Adaptable a cualquier nivel de condición física y objetivos.</p>
      </div>
      <div class="ben-card">
        <div class="ben-icon-wrap"><i data-lucide="dumbbell"></i></div>
        <h3><span class="num">02</span>80 kg en placas incluidos</h3>
        <p>Pila de peso de 5 a 80 kg integrada. Suficiente para principiantes y avanzados sin necesidad de comprar discos adicionales.</p>
      </div>
      <div class="ben-card">
        <div class="ben-icon-wrap"><i data-lucide="zap"></i></div>
        <h3><span class="num">03</span>Doble polea multifuncional</h3>
        <p>Sistema de doble fila de poleas regulable. Trabaja jalones altos, remos bajos, chest fly y patadas de glúteos en la misma máquina.</p>
      </div>
      <div class="ben-card">
        <div class="ben-icon-wrap"><i data-lucide="package"></i></div>
        <h3><span class="num">04</span>Accesorios incluidos</h3>
        <p>Soga de tríceps, 2 asas de polea, 1 barra corta cromada, barra de dominadas en la parte alta y reposapiés para remo sentado.</p>
      </div>
      <div class="ben-card">
        <div class="ben-icon-wrap"><i data-lucide="maximize-2"></i></div>
        <h3><span class="num">05</span>Base antideslizante</h3>
        <p>Base de soporte triangular antideslizante. No requiere hacer huecos en el piso. Instálala en cualquier espacio sin obras.</p>
      </div>
      <div class="ben-card">
        <div class="ben-icon-wrap"><i data-lucide="badge-check"></i></div>
        <h3><span class="num">06</span>Garantía 18 meses en chasis</h3>
        <p>18 meses en chasis y estructura, 6 meses en accesorios. Servicio de repuestos exclusivo para clientes Eiso. Armado por técnicos.</p>
      </div>
    </div>
  </div>
</section>

<!-- CARACTERISTICAS -->
<section id="caracteristicas">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-eyebrow">Ingeniería</span>
      <h2 class="section-title">Características <span class="accent">técnicas</span></h2>
      <p class="section-subtitle">
        Acero, precisión y diseño funcional para el uso diario en home gym o studio profesional.
      </p>
    </div>
    <div class="specs-grid">
      <div class="specs-list reveal-left">
        <h3>Construcción y accesorios</h3>
        <ul>
          <li><span>Tubo de acero <strong>50 × 70 × 2 mm</strong></span></li>
          <li><span>Diseño de <strong>polea de doble fila</strong></span></li>
          <li><span>Base de soporte <strong>triangular antideslizante</strong></span></li>
          <li><span><strong>Barra de dominadas</strong> integrada en la parte alta</span></li>
          <li><span><strong>Reposapiés</strong> en la parte inferior para remo sentado</span></li>
          <li><span>Incluye soga tríceps, <strong>2 asas</strong> y barra corta cromada</span></li>
          <li><span>Producto <strong>importado</strong> con armado por técnicos Eiso</span></li>
        </ul>
      </div>
      <div class="specs-table-wrap reveal-right">
        <h3>Especificaciones</h3>
        <table class="specs-table">
          <tr><td>Pila de peso</td><td><span class="hl">5 – 80 kg</span></td></tr>
          <tr><td>Alturas de regulación</td><td><span class="hl">14 posiciones</span></td></tr>
          <tr><td>Peso neto máquina</td><td>130 kg</td></tr>
          <tr><td>Medidas del tubo</td><td>50 × 70 × 2 mm</td></tr>
          <tr><td>Material</td><td>Acero estructural</td></tr>
          <tr><td>Sistema de polea</td><td>Doble fila</td></tr>
          <tr><td>Base</td><td>Triangular antideslizante</td></tr>
          <tr><td>Garantía chasis</td><td><span class="hl">18 meses</span></td></tr>
          <tr><td>Garantía accesorios</td><td><span class="hl">6 meses</span></td></tr>
          <tr><td>Repuestos</td><td>Exclusivo para clientes</td></tr>
        </table>
      </div>
    </div>
  </div>
</section>
<!-- EJERCICIOS: recuadros numerados -->
<section id="ejercicios">
  <div class="container">
    <div class="ej-panel stagger">
      <div class="section-header reveal-left">
        <span class="section-eyebrow">Ejercicios</span>
        <h2 class="section-title">Qué músculos trabaja cada ejercicio</h2>
        <p class="section-subtitle">Encuentra rápido el número, el nombre del ejercicio y el grupo muscular que se activa en cada movimiento.</p>
      </div>
      <div class="panel-figures reveal-right anatomy">
        <div class="anatomy-grid">
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">01</span>
              <div class="anatomy-copy"><strong>Jalón alto</strong><span>Dorsal · espalda alta</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">02</span>
              <div class="anatomy-copy"><strong>Remo sentado</strong><span>Espalda media · bíceps</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">03</span>
              <div class="anatomy-copy"><strong>Remo inclinado polea</strong><span>Romboides · trapecio</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">04</span>
              <div class="anatomy-copy"><strong>Extensión de tríceps</strong><span>Tríceps (soga)</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">05</span>
              <div class="anatomy-copy"><strong>Curl de bíceps polea</strong><span>Bíceps · antebrazo</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">06</span>
              <div class="anatomy-copy"><strong>Patada de glúteos</strong><span>Glúteo · isquios</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">07</span>
              <div class="anatomy-copy"><strong>Chest fly</strong><span>Pectoral interno</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">08</span>
              <div class="anatomy-copy"><strong>Elevación de hombros</strong><span>Deltoides · trapecio</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">09</span>
              <div class="anatomy-copy"><strong>Face pull</strong><span>Hombro posterior · manguito</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">10</span>
              <div class="anatomy-copy"><strong>Dominadas</strong><span>Dorsal · bíceps (barra alta)</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">11</span>
              <div class="anatomy-copy"><strong>Pullover polea</strong><span>Dorsal · serrato</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">12</span>
              <div class="anatomy-copy"><strong>Encogimiento de hombros</strong><span>Trapecio superior</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">13</span>
              <div class="anatomy-copy"><strong>Curl de bíceps barra</strong><span>Bíceps (barra corta)</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">14</span>
              <div class="anatomy-copy"><strong>Press francés polea</strong><span>Tríceps larga</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">15</span>
              <div class="anatomy-copy"><strong>Aductores polea</strong><span>Pierna interior</span></div>
            </div>
          </div>
          <div class="anatomy-card">
            <div class="anatomy-box">
              <span class="anatomy-num">16</span>
              <div class="anatomy-copy"><strong>Abducción de cadera</strong><span>Glúteo medio</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- COMPARATIVA -->
<section id="comparativa">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-eyebrow">Compara</span>
      <h2 class="section-title">Lo que pagas de gym <span class="accent">vs.</span> lo que inviertes en Eiso</h2>
      <p class="section-subtitle">
        Haz números: 12 meses de cuota, viaje y horarios que no controlas vs. una sola polea que es tuya para siempre.
      </p>
    </div>
    <div class="comp-grid">
      <div class="comp-card bad reveal-left">
        <h3>Membresía de gym</h3>
        <div class="comp-price">S/ 1,440 <small style="font-size: 0.5em; color: var(--gray);">/ año</small></div>
        <div class="comp-price-sub">S/ 120 al mes, para siempre</div>
        <ul class="comp-list">
          <li>Pagas mes a mes y no es tuyo</li>
          <li>Dependes de horarios y aforo</li>
          <li>Gastas tiempo y dinero en traslado</li>
          <li>Usas un espacio que no controlas</li>
          <li>Solo entrenas cuando hay lugar</li>
        </ul>
      </div>
      <div class="comp-card good reveal-right">
        <h3>Polea <span class="accent">Eiso</span></h3>
        <div class="comp-price">S/ 990.00</div>
        <div class="comp-price-sub">Pago único · cuotas disponibles</div>
        <ul class="comp-list">
          <li>La pagas una sola vez y es tuya</li>
          <li>Entrenas cuando quieras, sin horarios</li>
          <li>Espacio propio en tu casa</li>
          <li>Trabaja espalda, brazos, hombros y más</li>
          <li>Ideal para uso personal y familiar</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- PARALLAX BANNER -->
<section class="parallax-banner">
  <div class="parallax-bg" id="parallaxBg"></div>
  <div class="parallax-img">
    <img src="assets/parallax-polea.jpg" alt="" loading="lazy" />
  </div>
  <div class="parallax-text reveal">
    <h2>Entrena sin límites.<br><span class="accent">Desde casa o tu studio.</span></h2>
    <p>Doble polea regulable en 14 alturas. Instalada en home gyms y studios de todo el Perú.</p>
    <div class="parallax-stock" style="margin-bottom:28px">Stock disponible · Envíos a todo el Perú</div>
    <a href="#comprar" class="btn-primary">Arma tu gimnasio hoy →</a>
  </div>
</section>

<!-- TRUST / GARANTIA / ENVIO -->
<section id="trust">
  <div class="container">
    <div class="trust-grid stagger">
      <div class="trust-card">
        <div class="trust-icon"><i data-lucide="shield-check"></i></div>
        <h4>1 año de garantía</h4>
        <p>Defectos de fábrica en estructura, cables y poleas. Sin letra chica.</p>
      </div>
      <div class="trust-card">
        <div class="trust-icon"><i data-lucide="truck"></i></div>
        <h4>Envío gratis a Lima</h4>
        <p>24-48h en Lima. 3-7 días a provincias vía Shalom Empresarial.</p>
      </div>
      <div class="trust-card">
        <div class="trust-icon"><i data-lucide="credit-card"></i></div>
        <h4>12 cuotas sin interés</h4>
        <p>Visa, Mastercard, Amex, Diners. También Yape, Plin y transferencia.</p>
      </div>
      <div class="trust-card">
        <div class="trust-icon"><i data-lucide="wrench"></i></div>
        <h4>Soporte real</h4>
        <p>Asesoría por WhatsApp y servicio de armado opcional en Lima.</p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section id="faq">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-eyebrow">Preguntas frecuentes</span>
      <h2 class="section-title">Resolvemos tus <span class="accent">dudas</span></h2>
    </div>
    <div class="faq-wrapper stagger">
      <div class="faq-item">
        <button class="faq-q">¿Cómo es el envío y cuánto demora? <span class="faq-q-icon">+</span></button>
        <div class="faq-a"><div class="faq-a-inner">Enviamos a todo Perú. Lima Metropolitana en 24-48 horas. Provincias entre 3 y 7 días hábiles vía Shalom Empresarial. El costo de envío a provincia se cotiza al confirmar pedido (entre S/80 y S/180 según región). Lima envío gratis.</div></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">¿Qué accesorios incluye? <span class="faq-q-icon">+</span></button>
        <div class="faq-a"><div class="faq-a-inner">Viene completa con: pila de peso 5-80 kg, soga de tríceps, 2 asas de polea, 1 barra corta cromada, barra de dominadas integrada en la parte alta y reposapiés en la parte inferior para remo sentado. No necesitas comprar nada adicional para empezar a entrenar.</div></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">¿Cuánto espacio necesito? <span class="faq-q-icon">+</span></button>
        <div class="faq-a"><div class="faq-a-inner">La base triangular es compacta y antideslizante. No requiere hacer huecos en el piso. Consulta las dimensiones exactas por WhatsApp para verificar que encaja en tu espacio.</div></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">¿El armado lo hago yo solo? <span class="faq-q-icon">+</span></button>
        <div class="faq-a"><div class="faq-a-inner">El producto incluye armado por técnicos de Eiso Sport como parte del servicio. Garantizamos el correcto ensamblaje y la calibración de los cables y poleas para que funcione desde el primer día.</div></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">¿Qué garantía tiene? <span class="faq-q-icon">+</span></button>
        <div class="faq-a"><div class="faq-a-inner">18 meses de garantía en chasis y estructura, 6 meses en accesorios (cables, poleas, accesorios). Además contamos con servicio de repuestos exclusivo para clientes Eiso. Si algo falla por fabricación, lo solucionamos sin costo.</div></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">¿Aceptan pagos en cuotas? <span class="faq-q-icon">+</span></button>
        <div class="faq-a"><div class="faq-a-inner">Sí. Aceptamos tarjetas Visa, Mastercard, American Express y Diners en cuotas. También transferencia bancaria, Yape, Plin y depósito BCP/BBVA/Interbank. Consulta las opciones de cuotas disponibles al momento de tu pedido.</div></div>
      </div>
      <div class="faq-item">
        <button class="faq-q">¿Puedo verla antes de comprar? <span class="faq-q-icon">+</span></button>
        <div class="faq-a"><div class="faq-a-inner">Sí. Puedes visitar nuestro showroom en Lima para verla en persona. Coordina una cita por WhatsApp al +51 914 270 693. Si estás en provincia, también hacemos video llamada en vivo para mostrarte el producto funcionando.</div></div>
      </div>
    </div>
  </div>
</section>

<!-- COMPRAR / CHECKOUT INLINE -->
<section id="comprar">
  <div class="checkout-grid">

    <!-- RESUMEN DEL PEDIDO -->
    <div class="checkout-summary reveal-left">
      <h2><i data-lucide="shopping-cart"></i> Tu pedido</h2>
      <div class="order-product">
        <img src="assets/foto-polea.jpg" alt="Polea Multifuncional Eiso" loading="lazy" class="open-lightbox" style="cursor:zoom-in" title="Ver imagen completa" />
        <div class="order-product-info">
          <strong>Polea Multifuncional Eiso</strong>
          <span>SKU: POL-001 · Color negro/rojo</span>
        </div>
        <div class="order-product-price"><span style="color:var(--yellow);font-size:1rem">S/</span> 990.00</div>
      </div>
      <ul class="order-breakdown">
        <li><span>Subtotal</span><span>S/ 990.00</span></li>
        <li><span>Envío Lima</span><span class="free">GRATIS</span></li>
        <li><span>Envío provincia</span><span>Desde S/ 80</span></li>
        <li><span>Descuento (-23%)</span><span class="discount">- S/ 300.00</span></li>
      </ul>
      <div class="order-total">
        <span>Total</span>
        <span class="total-price"><span class="cur">S/</span>990.00</span>
      </div>
      <p class="order-installment">o <strong>12 cuotas de S/ 82.50</strong> sin interés</p>
      <div class="stock-alert">
        <i data-lucide="alert-triangle"></i>
        <span><strong>Stock limitado:</strong> Producto <strong>importado disponible</strong>. Armado por técnicos especializados Eiso.</span>
      </div>
    </div>

    <!-- FORMULARIO -->
    <div class="checkout-form-wrap reveal-right">
      <h3>Solicita tu polea</h3>
      <div class="cf-error" id="cfError">Por favor completa los campos obligatorios.</div>

      <form id="checkoutForm" novalidate>
        <input type="hidden" name="producto_interesado" value="Polea Multifuncional Eiso (POL-001) — S/ 990.00" />
        <input type="hidden" name="origen" value="Landing Polea Multifuncional Eiso" />

        <div class="cf-row">
          <div class="cf-group">
            <label>Nombre completo <span class="req">*</span></label>
            <input type="text" name="nombre" required autocomplete="name" placeholder="Carlos Mendoza" maxlength="100" />
          </div>
          <div class="cf-group">
            <label>Teléfono / WhatsApp <span class="req">*</span></label>
            <input type="tel" name="telefono" required autocomplete="tel" placeholder="987 654 321" maxlength="20" />
          </div>
        </div>

        <div class="cf-group">
          <label>Email <span class="req">*</span></label>
          <input type="email" name="email" required autocomplete="email" placeholder="tu@correo.com" maxlength="120" />
        </div>

        <div class="cf-row">
          <div class="cf-group">
            <label>Departamento <span class="req">*</span></label>
            <input type="text" name="departamento" required placeholder="Lima" maxlength="60" />
          </div>
          <div class="cf-group">
            <label>Distrito <span class="req">*</span></label>
            <input type="text" name="distrito" required placeholder="Surco" maxlength="80" />
          </div>
        </div>

        <div class="cf-group">
          <label>Forma de pago preferida</label>
          <select name="forma_pago">
            <option value="">Elegir...</option>
            <option value="contado">Contado (con descuento adicional)</option>
            <option value="tarjeta-12">Tarjeta — 12 cuotas sin interés</option>
            <option value="tarjeta-6">Tarjeta — 6 cuotas sin interés</option>
            <option value="tarjeta-3">Tarjeta — 3 cuotas sin interés</option>
            <option value="transferencia">Transferencia / Yape / Plin</option>
            <option value="otra">Otra</option>
          </select>
        </div>

        <div class="cf-group">
          <label>Comentarios (opcional)</label>
          <textarea name="mensaje" placeholder="¿Necesitas armado? ¿Consulta sobre talla o espacio?"></textarea>
        </div>

        <button type="submit" class="cf-submit">
          <span class="spinner"></span>
          <i data-lucide="lock"></i>
          <span class="btn-label">Solicitar mi Polea</span>
        </button>
        <p class="cf-disclaimer">
          <i data-lucide="lock"></i>
          Tus datos están seguros. No te llenamos de mails. Te llama un asesor en menos de 1 hora hábil.
        </p>
      </form>

      <div class="cf-success" id="cfSuccess">
        <div class="cf-success-icon"><i data-lucide="check"></i></div>
        <h3>¡Pedido recibido!</h3>
        <p>Gracias por confiar en Eiso Sport. Un asesor te contactará en menos de 1 hora hábil para coordinar tu Polea Multifuncional Eiso.</p>
        <a href="https://wa.me/51914270693?text=Hola%2C%20acabo%20de%20hacer%20un%20pedido%20de%20la%20Polea%20Multifuncional" class="btn-primary" target="_blank" rel="noopener">Hablar con un asesor →</a>
      </div>
    </div>

  </div>
</section>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox" aria-hidden="true">
  <button class="lightbox-close" id="lightboxClose" aria-label="Cerrar">×</button>
  <img id="lightboxImg" src="" alt="Polea Multifuncional Eiso" />
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-bottom">
    <p>© <span id="year"></span> <span class="accent">EISO SPORT</span> · Todos los derechos reservados</p>
    <p>Polea Multifuncional Eiso · Hecho en Perú</p>
  </div>
</footer>

<!-- WHATSAPP FLOAT -->
<a href="https://wa.me/51914270693?text=Hola%20Eiso%20Sport%2C%20vengo%20de%20la%20web" class="whatsapp-float" target="_blank" rel="noopener" aria-label="WhatsApp"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="28" height="28"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg></a>

<!-- MODAL ELIMINADO: CHECKOUT AHORA ES INLINE EN #comprar -->
<div style="display:none" aria-hidden="true">
  <div>
    <button class="modal-close" type="button" id="modalClose" aria-label="Cerrar">×</button>
    <div class="modal-header">
      <span class="modal-eyebrow">Precio especial · Cyber Eiso</span>
      <h2 class="modal-title" id="modalTitle">Asegura tu <span class="accent">Polea Multifuncional Eiso</span></h2>
      <p class="modal-sub">Déjanos tus datos y un asesor te contacta en menos de 24h para coordinar tu pedido.</p>
    </div>
    <div class="modal-body">
      <div class="modal-error" id="modalError">Hubo un problema al enviar. Inténtalo de nuevo o escríbenos por WhatsApp.</div>

      <form class="modal-form" id="orderForm" novalidate>
        <input type="hidden" name="producto_interesado" value="Polea Multifuncional Eiso (POL-001) — S/ 990.00" />
        <input type="hidden" name="origen" value="Landing Polea Multifuncional Eiso" />

        <div class="form-group">
          <label for="m-nombre">Nombre completo <span class="req">*</span></label>
          <input type="text" id="m-nombre" name="nombre" maxlength="100" required autocomplete="name" placeholder="Tu nombre" />
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="m-telefono">Teléfono <span class="req">*</span></label>
            <input type="tel" id="m-telefono" name="telefono" maxlength="20" required autocomplete="tel" placeholder="+51 999 999 999" />
          </div>
          <div class="form-group">
            <label for="m-email">Email <span class="req">*</span></label>
            <input type="email" id="m-email" name="email" maxlength="120" required autocomplete="email" placeholder="tu@correo.com" />
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="m-departamento">Departamento <span class="req">*</span></label>
            <input type="text" id="m-departamento" name="departamento" maxlength="60" required placeholder="Lima" />
          </div>
          <div class="form-group">
            <label for="m-distrito">Distrito / Ciudad <span class="req">*</span></label>
            <input type="text" id="m-distrito" name="distrito" maxlength="80" required placeholder="Surco" />
          </div>
        </div>

        <div class="form-group">
          <label for="m-forma-pago">Forma de pago preferida</label>
          <select id="m-forma-pago" name="forma_pago">
            <option value="">Selecciona una opción</option>
            <option value="contado">Contado (con descuento adicional)</option>
            <option value="tarjeta-12">Tarjeta — 12 cuotas sin interés</option>
            <option value="tarjeta-6">Tarjeta — 6 cuotas sin interés</option>
            <option value="tarjeta-3">Tarjeta — 3 cuotas sin interés</option>
            <option value="transferencia">Transferencia / Yape / Plin</option>
            <option value="otra">Otra</option>
          </select>
        </div>

        <div class="form-group">
          <label for="m-mensaje">Mensaje (opcional)</label>
          <textarea id="m-mensaje" name="mensaje" placeholder="¿Alguna pregunta o detalle adicional?"></textarea>
        </div>

        <button type="submit" class="submit-btn">
          <span class="spinner"></span>
          <span class="btn-label">Asegurar mi Polea Multifuncional Eiso →</span>
        </button>

        <p class="modal-disclaimer">
          Al enviar aceptas que un asesor de Eiso Sport te contacte por WhatsApp, llamada o email.
        </p>
      </form>

      <div class="modal-success" id="modalSuccess">
        <div class="success-icon"><i data-lucide="check"></i></div>
        <h3>¡Pedido recibido!</h3>
        <p>Gracias por confiar en Eiso Sport. Un asesor te contactará en menos de 24 horas para coordinar tu Polea Multifuncional Eiso.</p>
        <a href="https://wa.me/51914270693?text=Hola%20Eiso%20Sport%2C%20vengo%20de%20la%20web%20y%20acabo%20de%20llenar%20el%20formulario" class="btn-primary" target="_blank" rel="noopener">Hablar con un asesor →</a>
      </div>
    </div>
  </div>
</div>

<script>
  // === NAV SCROLL ===
  const nav = document.getElementById('nav');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 60) nav.classList.add('scrolled');
    else nav.classList.remove('scrolled');
  }, { passive: true });

  // === HAMBURGER MENU ===
  const burger = document.querySelector('.nav-burger');
  const navLinks = document.querySelector('.nav-links');
  if (burger && navLinks) {
    burger.addEventListener('click', () => {
      const isOpen = navLinks.classList.toggle('mobile-open');
      burger.textContent = isOpen ? '✕' : '≡';
      burger.setAttribute('aria-expanded', isOpen);
    });
    navLinks.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('mobile-open');
        burger.textContent = '≡';
      });
    });
  }

  const beforeAfterRange = document.getElementById('beforeAfterRange');
  const beforeAfterFrame = document.querySelector('.before-after-frame');
  const afterOverlay = document.querySelector('.before-after-frame .after-overlay');
  const beforeAfterHandle = document.querySelector('.before-after-frame .before-after-handle');
  let isDraggingBeforeAfter = false;

  function updateBeforeAfter(value) {
    const percent = Math.min(100, Math.max(0, Number(value)));
    afterOverlay.style.width = percent + '%';
    beforeAfterHandle.style.left = percent + '%';
    if (beforeAfterRange) beforeAfterRange.value = percent;
  }

  function updateBeforeAfterFromEvent(event) {
    if (!beforeAfterFrame) return;
    const rect = beforeAfterFrame.getBoundingClientRect();
    const percent = ((event.clientX - rect.left) / rect.width) * 100;
    updateBeforeAfter(percent);
  }

  function startBeforeAfterDrag(event) {
    event.preventDefault();
    isDraggingBeforeAfter = true;
    if (beforeAfterFrame && event.pointerId != null && beforeAfterFrame.setPointerCapture) {
      try { beforeAfterFrame.setPointerCapture(event.pointerId); } catch (e) {}
    }
    updateBeforeAfterFromEvent(event);
  }

  function stopBeforeAfterDrag() {
    isDraggingBeforeAfter = false;
  }

  if (beforeAfterRange && afterOverlay && beforeAfterHandle && beforeAfterFrame) {
    beforeAfterRange.addEventListener('input', (event) => updateBeforeAfter(event.target.value));
    beforeAfterFrame.addEventListener('pointerdown', startBeforeAfterDrag);
    beforeAfterHandle.addEventListener('pointerdown', startBeforeAfterDrag);
    document.addEventListener('pointermove', (event) => {
      if (!isDraggingBeforeAfter) return;
      updateBeforeAfterFromEvent(event);
    });
    document.addEventListener('pointerup', stopBeforeAfterDrag);
    document.addEventListener('pointercancel', stopBeforeAfterDrag);
    beforeAfterFrame.addEventListener('click', updateBeforeAfterFromEvent);
    updateBeforeAfter(beforeAfterRange.value);
  }

  // === YEAR ===
  document.getElementById('year').textContent = new Date().getFullYear();

  // === REVEAL ON SCROLL ===
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

  document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale, .stagger')
    .forEach(el => revealObserver.observe(el));

  // === FAQ ACCORDION ===
  document.querySelectorAll('.faq-q').forEach(btn => {
    btn.addEventListener('click', () => {
      const item = btn.parentElement;
      const answer = item.querySelector('.faq-a');
      const isOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item.open').forEach(o => {
        if (o !== item) {
          o.classList.remove('open');
          o.querySelector('.faq-a').style.maxHeight = '0';
        }
      });
      if (isOpen) {
        item.classList.remove('open');
        answer.style.maxHeight = '0';
      } else {
        item.classList.add('open');
        answer.style.maxHeight = answer.scrollHeight + 'px';
      }
    });
  });

  // === PARALLAX BANNER ===
  const parallaxBg = document.getElementById('parallaxBg');
  if (parallaxBg) {
    let ticking = false;
    function updateParallax() {
      const banner = parallaxBg.parentElement;
      const rect = banner.getBoundingClientRect();
      const offset = (rect.top + rect.height / 2 - window.innerHeight / 2) * -0.15;
      parallaxBg.style.transform = `translateY(${offset}px)`;
      ticking = false;
    }
    window.addEventListener('scroll', () => {
      if (!ticking) {
        requestAnimationFrame(updateParallax);
        ticking = true;
      }
    }, { passive: true });
  }

  // === CHECKOUT INLINE ===
  (function() {
    const form = document.getElementById('checkoutForm');
    const success = document.getElementById('cfSuccess');
    const errorBox = document.getElementById('cfError');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      errorBox.classList.remove('show');

      const data = {};
      new FormData(form).forEach((value, key) => { data[key] = value.toString().trim(); });

      if (!data.nombre || !data.email || !data.telefono || !data.departamento || !data.distrito) {
        errorBox.textContent = 'Por favor completa los campos obligatorios (*)';
        errorBox.classList.add('show');
        form.querySelector('[name="nombre"]').focus();
        return;
      }

      const wrap = form.closest('.checkout-form-wrap');
      wrap.classList.add('cf-loading');
      const submitBtn = form.querySelector('.cf-submit');
      submitBtn.disabled = true;

      try {
        const res = await fetch('api/lead.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify(data)
        });
        const json = await res.json().catch(() => ({}));
        if (!res.ok || !json.ok) throw new Error(json.msg || 'No se pudo enviar el pedido.');
        form.style.display = 'none';
        success.classList.add('show');
        lucide.createIcons();
        if (typeof fbq === 'function') {
          fbq('track', 'Lead');
          fbq('trackCustom', 'PedidoPoleaRecibido');
        }
        if (typeof gtag === 'function') gtag('event', 'generate_lead', { event_category: 'form', event_label: 'polea-multifuncional-landing' });
      } catch (err) {
        errorBox.textContent = err.message || 'Error al enviar. Inténtalo de nuevo o escríbenos por WhatsApp.';
        errorBox.classList.add('show');
      } finally {
        wrap.classList.remove('cf-loading');
        submitBtn.disabled = false;
      }
    });
  })();

  // === SCROLL-DRIVEN HERO VIDEO ===
  (function() {
    const video = document.getElementById('heroVideo');
    const hero = document.getElementById('scroll-hero');
    const progressFill = document.getElementById('progressFill');
    if (!video || !hero) return;

    // Solo desactivar si el usuario pidió reducir movimiento
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      video.autoplay = true; video.loop = true;
      video.play().catch(() => {});
      return;
    }

    let isReady = false;
    let lastProgress = -1;

    // Buscar dentro del rango seekable para evitar error en iOS
    function trySeek(time) {
      if (!video.duration) return;
      const t = (video.seekable && video.seekable.length)
        ? Math.min(time, video.seekable.end(video.seekable.length - 1))
        : time;
      if (Math.abs(video.currentTime - t) > 0.01) video.currentTime = t;
    }

    function updateVideo() {
      if (!isReady || !video.duration) return;
      const rect = hero.getBoundingClientRect();
      const vh = document.documentElement.clientHeight || window.innerHeight;
      const scrollable = hero.offsetHeight - vh;
      if (scrollable <= 0) return;
      const progress = Math.max(0, Math.min(1, -rect.top / scrollable));
      if (Math.abs(progress - lastProgress) < 0.001) return;
      lastProgress = progress;
      trySeek(progress * video.duration);
      if (progressFill) progressFill.style.width = (progress * 100) + '%';
    }

    // iOS Safari requiere play() para desbloquear el seeking en video pausado
    function unlock() {
      if (isReady) return;
      const p = video.play();
      if (p && p.then) {
        p.then(() => { video.pause(); video.currentTime = 0; isReady = true; })
         .catch(() => { isReady = true; });
      } else {
        video.pause(); video.currentTime = 0; isReady = true;
      }
    }

    video.addEventListener('canplay', unlock, { once: true });
    video.addEventListener('loadedmetadata', () => { if (!isReady) unlock(); });
    setTimeout(() => { if (!isReady) isReady = true; }, 3000); // fallback
    video.load();

    // rAF loop: se ejecuta cada frame aunque el scroll sea momentum (iOS)
    (function loop() { updateVideo(); requestAnimationFrame(loop); })();

    window.addEventListener('resize', () => { lastProgress = -1; });
  })();

  // === EJERCICIOS: icono muscular por tarjeta + tooltip por músculo ===
  (function() {
    const cards = document.querySelectorAll('#ejercicios .ej-card[data-muscle]');
    if (!cards.length) return;

    // Construir mapa músculo -> array de {num, title, muscles}
    const muscleMap = {};
    cards.forEach(card => {
      const muscles = (card.dataset.muscle || '').split(',').map(s => s.trim()).filter(Boolean);
      const numEl = card.querySelector('.ej-num');
      const num = numEl ? numEl.textContent.trim() : '';
      const titleEl = card.querySelector('h4');
      const title = titleEl ? titleEl.textContent.trim() : ((card.dataset.label || '').split('·')[0].trim());
      const musclesText = (card.dataset.label || '').split('·').slice(1).join('·').trim() || (card.dataset.muscle || '');
      muscles.forEach(m => {
        muscleMap[m] = muscleMap[m] || [];
        muscleMap[m].push({ num, title, muscles: musclesText });
      });
    });

    // Tooltip DOM
    const tooltip = document.createElement('div');
    tooltip.className = 'muscle-tooltip';
    tooltip.setAttribute('role', 'tooltip');
    document.body.appendChild(tooltip);

    function showTooltip(textOrEntries, x, y) {
      // accept either prebuilt html or array of entries
      if (Array.isArray(textOrEntries)) {
        tooltip.innerHTML = textOrEntries.map(e => `
          <div class="tip-entry">
            <div class="tip-num">${e.num}</div>
            <div class="tip-body"><div class="tip-title">${e.title}</div><div class="tip-muscles">${e.muscles}</div></div>
          </div>
        `).join('');
      } else {
        tooltip.textContent = String(textOrEntries);
      }
      // ajustar dentro de viewport
      const pad = 12;
      const left = Math.max(pad, Math.min(window.innerWidth - pad, x));
      tooltip.style.left = left + 'px';
      tooltip.style.top = (Math.max(pad, y - 12)) + 'px';
      tooltip.classList.add('show');
    }
    function hideTooltip() {
      tooltip.classList.remove('show');
      setTimeout(() => { if (!tooltip.classList.contains('show')) tooltip.textContent = ''; }, 200);
    }

    // comportamiento por tarjeta y por músculo
    cards.forEach(card => {
      const muscleData = card.dataset.muscle || '';
      const icon = card.querySelector('.ej-figure svg');
      if (!icon) return;
      const muscles = muscleData.split(',').map(name => name.trim()).filter(Boolean);
      const targets = muscles.map(name => icon.querySelector(`.muscle-${name}`)).filter(Boolean);

      const clear = () => { icon.querySelectorAll('.muscle.active').forEach(el => el.classList.remove('active')); };
      const activate = () => { clear(); targets.forEach(el => el.classList.add('active')); };

      card.addEventListener('mouseenter', activate);
      card.addEventListener('mouseleave', clear);
      card.addEventListener('focus', activate);
      card.addEventListener('blur', clear);

      // listeners por cada elemento .muscle dentro del svg
      icon.querySelectorAll('.muscle').forEach(mEl => {
        // hacer enfocables para teclado
        try { mEl.setAttribute('tabindex', '0'); } catch (e) {}
        const cls = Array.from(mEl.classList).find(c => c.indexOf('muscle-') === 0);
        const mName = cls ? cls.replace('muscle-', '') : null;
        if (!mName) return;

        function onEnter(e) {
          e.stopPropagation();
          clear();
          mEl.classList.add('active');
          const entries = muscleMap[mName] ? muscleMap[mName] : [];
          const text = entries.length ? entries : [{ num: '', title: mName, muscles: '' }];
          const x = (e && e.clientX) ? e.clientX : (mEl.getBoundingClientRect().left + mEl.getBoundingClientRect().width / 2);
          const y = (e && e.clientY) ? e.clientY : mEl.getBoundingClientRect().top;
          showTooltip(text, x, y - 6);
        }

        function onLeave(e) {
          e && e.stopPropagation();
          mEl.classList.remove('active');
          hideTooltip();
        }

        mEl.addEventListener('mouseenter', onEnter);
        mEl.addEventListener('mouseleave', onLeave);
        mEl.addEventListener('focus', onEnter);
        mEl.addEventListener('blur', onLeave);
        mEl.addEventListener('touchstart', function(e) { onEnter(e); }, { passive: true });
      });
    });

    // También añadir listeners a las siluetas globales en la sección Anatomía
    document.querySelectorAll('.anatomy .muscle').forEach(mEl => {
      try { mEl.setAttribute('tabindex', '0'); } catch (e) {}
      const cls = Array.from(mEl.classList).find(c => c.indexOf('muscle-') === 0);
      const mName = cls ? cls.replace('muscle-', '') : null;
      if (!mName) return;

      function onEnter(e) {
        e.stopPropagation();
        // activar solo la forma en esta silueta
        document.querySelectorAll('.anatomy .muscle').forEach(el => el.classList.remove('active'));
        mEl.classList.add('active');
        const entries = muscleMap[mName] ? muscleMap[mName] : [{ num: '', title: mName, muscles: '' }];
        const x = (e && e.clientX) ? e.clientX : (mEl.getBoundingClientRect().left + mEl.getBoundingClientRect().width / 2);
        const y = (e && e.clientY) ? e.clientY : mEl.getBoundingClientRect().top;
        showTooltip(entries, x, y - 6);
      }
      function onLeave(e) { e && e.stopPropagation(); mEl.classList.remove('active'); hideTooltip(); }
      mEl.addEventListener('mouseenter', onEnter);
      mEl.addEventListener('mouseleave', onLeave);
      mEl.addEventListener('focus', onEnter);
      mEl.addEventListener('blur', onLeave);
      mEl.addEventListener('touchstart', function(e) { onEnter(e); }, { passive: true });
    });

    window.addEventListener('scroll', hideTooltip, { passive: true });
    window.addEventListener('resize', hideTooltip);
  })();

  lucide.createIcons();

  // === LIGHTBOX ===
  (function() {
    const lb = document.getElementById('lightbox');
    const lbImg = document.getElementById('lightboxImg');
    const lbClose = document.getElementById('lightboxClose');
    if (!lb) return;

    function openLightbox(src) {
      lbImg.src = src;
      lb.classList.add('open');
      lb.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }
    function closeLightbox() {
      lb.classList.remove('open');
      lb.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }

    // Showcase principal
    const showcaseImg = document.getElementById('showcaseImg');
    if (showcaseImg) {
      showcaseImg.addEventListener('click', () => {
        openLightbox(showcaseImg.querySelector('img').src);
      });
    }

    // Thumbnail del checkout
    document.querySelectorAll('.open-lightbox').forEach(img => {
      img.addEventListener('click', () => openLightbox(img.src));
    });

    lbClose.addEventListener('click', closeLightbox);
    lb.addEventListener('click', e => { if (e.target === lb || e.target === lbImg) closeLightbox(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
  })();
</script>

</body>
</html>
