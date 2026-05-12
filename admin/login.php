<?php
require __DIR__ . '/../includes/bootstrap.php';

if (Auth::check()) {
    redirect('index.php');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::csrfRequire();
    $email = trim((string)($_POST['email'] ?? ''));
    $pass  = (string)($_POST['password'] ?? '');

    if ($email === '' || $pass === '') {
        $error = 'Ingresa email y contraseña.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email inválido.';
    } elseif (!Auth::attempt($email, $pass)) {
        $error = 'Credenciales incorrectas.';
        // delay para mitigar fuerza bruta
        usleep(500000);
    } else {
        flash_set('success', 'Bienvenido, ' . Auth::user()['name']);
        redirect('index.php');
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex,nofollow" />
  <title>Ingresar · Eiso Sport Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
  <link rel="stylesheet" href="_assets/admin.css?v=1" />
</head>
<body class="login-body">
  <div class="login-card">
    <?php
      $logoUrl = trim((string) setting('logo_url'));
      $loginLogoFile = APP_ROOT . '/assets/eiso-logo.png';
      if (!$logoUrl && is_file($loginLogoFile)) $logoUrl = 'assets/eiso-logo.png';
    ?>
    <div class="brand" style="display:flex;align-items:center;justify-content:center;gap:12px;margin-bottom:8px;">
      <?php if ($logoUrl): ?>
        <img src="<?= e(asset_url($logoUrl)) ?>" alt="Eiso Sport" style="width:64px;height:64px;object-fit:contain;">
      <?php else: ?>
        <!-- Fallback: icono SVG genérico de gym + texto -->
        <div style="width:54px;height:54px;border-radius:50%;background:#0A0A0A;display:flex;align-items:center;justify-content:center;border:3px solid #FFE600;">
          <svg viewBox="0 0 24 24" fill="none" stroke="#FFE600" stroke-width="2.5" style="width:30px;height:30px;">
            <path d="M6 18h12M6 6h12M9 18v-3a3 3 0 1 1 6 0v3M9 6v3a3 3 0 1 0 6 0V6"/>
          </svg>
        </div>
      <?php endif; ?>
      <span style="font-family:'Anton','Inter',sans-serif;letter-spacing:.06em;font-weight:400;font-size:1.5rem;color:#0A0A0A;">EISO SPORT</span>
    </div>
    <h1>Panel administrativo</h1>
    <p class="sub">Ingresa con tu cuenta para gestionar el sitio.</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><i data-lucide="alert-circle"></i><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" autocomplete="on">
      <?= Auth::csrfField() ?>
      <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required autofocus value="<?= e($_POST['email'] ?? '') ?>" />
      </div>
      <div class="field">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required />
      </div>
      <button type="submit" class="btn btn-primary"><i data-lucide="log-in"></i> Ingresar</button>
    </form>

    <div class="footer-note">
      Si olvidaste tu contraseña, contacta al administrador.<br>
      &copy; <?= date('Y') ?> Eiso Sport
    </div>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>
