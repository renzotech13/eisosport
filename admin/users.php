<?php
require __DIR__ . '/../includes/bootstrap.php';
Auth::require('login.php');

$me = Auth::user();

// =====================================================
// CREATE / UPDATE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    Auth::csrfRequire();

    $id       = (int)($_POST['id'] ?? 0);
    $email    = trim((string)($_POST['email'] ?? ''));
    $name     = trim((string)($_POST['name'] ?? ''));
    $role     = ($_POST['role'] ?? 'admin') === 'editor' ? 'editor' : 'admin';
    $password = (string)($_POST['password'] ?? '');
    $active   = isset($_POST['active']) ? 1 : 0;

    // Validaciones
    if ($name === '' || $email === '') {
        flash_set('error', 'Nombre y email son obligatorios.');
        redirect('users.php' . ($id ? '?edit=' . $id : ''));
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash_set('error', 'Email no es válido.');
        redirect('users.php' . ($id ? '?edit=' . $id : ''));
    }
    // Email único (excepto si soy yo mismo)
    $dupe = Database::value('SELECT id FROM admin_users WHERE email = :em AND id != :id', [':em' => $email, ':id' => $id]);
    if ($dupe) {
        flash_set('error', 'Ya existe un usuario con ese email.');
        redirect('users.php' . ($id ? '?edit=' . $id : ''));
    }

    if ($id > 0) {
        // UPDATE
        $params = [':e' => $email, ':n' => $name, ':r' => $role, ':a' => $active, ':id' => $id];
        $sql = 'UPDATE admin_users SET email = :e, name = :n, role = :r, active = :a';
        if ($password !== '') {
            if (strlen($password) < 8) {
                flash_set('error', 'El password debe tener al menos 8 caracteres.');
                redirect('users.php?edit=' . $id);
            }
            $sql .= ', password_hash = :ph';
            $params[':ph'] = password_hash($password, PASSWORD_BCRYPT);
        }
        // Si es uno mismo, forzar active=1 y role=admin para no quedar bloqueado
        if ($id === (int)$me['id']) {
            $sql = preg_replace('/active = :a/', 'active = 1', $sql);
            $sql = preg_replace('/role = :r/', "role = 'admin'", $sql);
            unset($params[':a'], $params[':r']);
        }
        $sql .= ' WHERE id = :id';
        Database::exec($sql, $params);
        Auth::log('user.update', 'admin_users', $id, $email);
        flash_set('success', 'Usuario actualizado.');
    } else {
        // CREATE
        if (strlen($password) < 8) {
            flash_set('error', 'Para crear un usuario, el password debe tener al menos 8 caracteres.');
            redirect('users.php?new=1');
        }
        $hash = password_hash($password, PASSWORD_BCRYPT);
        Database::exec(
            'INSERT INTO admin_users (email, name, role, active, password_hash) VALUES (:e, :n, :r, :a, :ph)',
            [':e'=>$email, ':n'=>$name, ':r'=>$role, ':a'=>$active, ':ph'=>$hash]
        );
        $newId = (int) Database::pdo()->lastInsertId();
        Auth::log('user.create', 'admin_users', $newId, $email);
        flash_set('success', "Usuario creado: $email");
    }
    redirect('users.php');
}

// =====================================================
// DELETE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    Auth::csrfRequire();
    $id = (int)($_POST['id'] ?? 0);
    if ($id === (int)$me['id']) {
        flash_set('error', 'No puedes eliminar tu propia cuenta.');
    } elseif ($id) {
        // Si es el último admin activo, no permitir
        $activeAdmins = (int) Database::value("SELECT COUNT(*) FROM admin_users WHERE role = 'admin' AND active = 1 AND id != :id", [':id' => $id]);
        if ($activeAdmins < 1) {
            flash_set('error', 'No se puede eliminar: quedaría el sitio sin admin activo.');
        } else {
            $u = Database::one('SELECT email FROM admin_users WHERE id = :id', [':id' => $id]);
            Database::exec('DELETE FROM admin_users WHERE id = :id', [':id' => $id]);
            Auth::log('user.delete', 'admin_users', $id, $u['email'] ?? '');
            flash_set('success', 'Usuario eliminado.');
        }
    }
    redirect('users.php');
}

// =====================================================
// TOGGLE
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle') {
    Auth::csrfRequire();
    $id = (int)($_POST['id'] ?? 0);
    if ($id === (int)$me['id']) {
        flash_set('error', 'No puedes desactivarte a ti mismo.');
    } elseif ($id) {
        Database::exec('UPDATE admin_users SET active = 1 - active WHERE id = :id', [':id' => $id]);
        Auth::log('user.toggle', 'admin_users', $id);
    }
    redirect('users.php');
}

// =====================================================
// LOAD
// =====================================================
$editing = null;
$creating = isset($_GET['new']);
if (isset($_GET['edit'])) {
    $editing = Database::one('SELECT * FROM admin_users WHERE id = :id', [':id' => (int)$_GET['edit']]);
    if (!$editing) { flash_set('error', 'Usuario no encontrado.'); redirect('users.php'); }
}

$users = Database::all('SELECT * FROM admin_users ORDER BY active DESC, name ASC');

$pageTitle = 'Usuarios admin';
$activeNav = 'users';
require __DIR__ . '/_layout/header.php';
?>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1>Usuarios del admin</h1>
    <p style="margin-top:4px;font-size:.9375rem;"><?= count($users) ?> usuarios registrados.</p>
  </div>
  <?php if (!$editing && !$creating): ?>
    <a href="?new=1" class="btn btn-primary"><i data-lucide="user-plus"></i> Nuevo usuario</a>
  <?php endif; ?>
</div>

<?php if ($editing || $creating): ?>
  <!-- ============ FORMULARIO ============ -->
  <div class="card">
    <h2 style="font-size:1.0625rem;margin-bottom:16px;display:flex;align-items:center;gap:10px;">
      <i data-lucide="<?= $editing ? 'edit-3' : 'user-plus' ?>" style="width:18px;height:18px;color:var(--gold-600);"></i>
      <?= $editing ? 'Editar usuario: ' . e($editing['email']) : 'Crear nuevo usuario' ?>
    </h2>

    <form method="post" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;max-width:720px;">
      <?= Auth::csrfField() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int)($editing['id'] ?? 0) ?>">

      <div>
        <label for="f-name">Nombre completo *</label>
        <input type="text" id="f-name" name="name" required maxlength="100" value="<?= e($editing['name'] ?? '') ?>" placeholder="Gabriel Pérez">
      </div>

      <div>
        <label for="f-email">Email *</label>
        <input type="email" id="f-email" name="email" required maxlength="150" value="<?= e($editing['email'] ?? '') ?>" placeholder="usuario@eisosport.com">
      </div>

      <div>
        <label for="f-password"><?= $editing ? 'Nuevo password (dejar vacío para no cambiar)' : 'Password *' ?></label>
        <input type="password" id="f-password" name="password" minlength="8" <?= $editing ? '' : 'required' ?> autocomplete="new-password" placeholder="Mínimo 8 caracteres">
        <p style="font-size:.6875rem;color:var(--gray-400);margin-top:4px;">Mínimo 8 caracteres. Mezcla letras y números.</p>
      </div>

      <div>
        <label for="f-role">Rol</label>
        <select id="f-role" name="role" <?= $editing && (int)$editing['id'] === (int)$me['id'] ? 'disabled' : '' ?>>
          <option value="admin"  <?= ($editing['role'] ?? 'admin') === 'admin'  ? 'selected' : '' ?>>Administrador (acceso total)</option>
          <option value="editor" <?= ($editing['role'] ?? '') === 'editor' ? 'selected' : '' ?>>Editor (solo contenido)</option>
        </select>
        <?php if ($editing && (int)$editing['id'] === (int)$me['id']): ?>
          <p style="font-size:.6875rem;color:var(--gray-400);margin-top:4px;">No puedes cambiar tu propio rol.</p>
        <?php endif; ?>
      </div>

      <div style="grid-column:1/-1;">
        <label style="display:inline-flex;align-items:center;gap:10px;cursor:<?= $editing && (int)$editing['id'] === (int)$me['id'] ? 'not-allowed' : 'pointer' ?>;font-weight:500;">
          <input type="checkbox" name="active" value="1" <?= ($editing['active'] ?? 1) ? 'checked' : '' ?> <?= $editing && (int)$editing['id'] === (int)$me['id'] ? 'disabled' : '' ?> style="width:auto;padding:0;margin:0;">
          <span>Cuenta activa (puede iniciar sesión)</span>
        </label>
      </div>

      <div style="grid-column:1/-1;display:flex;gap:10px;justify-content:flex-end;margin-top:6px;">
        <a href="users.php" class="btn btn-ghost"><i data-lucide="x"></i> Cancelar</a>
        <button type="submit" class="btn btn-primary"><i data-lucide="check"></i> <?= $editing ? 'Guardar cambios' : 'Crear usuario' ?></button>
      </div>
    </form>
  </div>
<?php else: ?>

  <!-- ============ LISTA ============ -->
  <div class="card no-pad">
    <table class="tbl">
      <thead>
        <tr>
          <th style="width:48px;"></th>
          <th>Nombre</th>
          <th>Email</th>
          <th style="width:100px;">Rol</th>
          <th style="width:100px;">Estado</th>
          <th style="width:140px;">Último ingreso</th>
          <th style="width:120px;text-align:right;"></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u):
          $isMe = (int)$u['id'] === (int)$me['id'];
          $initials = strtoupper(mb_substr($u['name'] ?: $u['email'], 0, 2));
        ?>
          <tr>
            <td>
              <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--gold-100),var(--gold-300));color:var(--gold-700);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8125rem;">
                <?= e($initials) ?>
              </div>
            </td>
            <td>
              <strong style="color:var(--gray-900);font-weight:600;"><?= e($u['name']) ?></strong>
              <?php if ($isMe): ?> <span style="font-size:.6875rem;color:var(--gold-700);background:var(--gold-50);padding:2px 6px;border-radius:4px;margin-left:6px;font-weight:600;">TÚ</span><?php endif; ?>
            </td>
            <td style="color:var(--gray-700);font-size:.8125rem;"><?= e($u['email']) ?></td>
            <td>
              <span style="font-size:.75rem;font-weight:600;color:<?= $u['role'] === 'admin' ? 'var(--gold-700)' : 'var(--gray-500)' ?>;text-transform:uppercase;">
                <?= e($u['role']) ?>
              </span>
            </td>
            <td>
              <?php if ($isMe): ?>
                <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:.75rem;font-weight:600;background:var(--gold-50);color:var(--gold-700);">
                  <span style="width:6px;height:6px;border-radius:50%;background:currentColor;"></span> Activo
                </span>
              <?php else: ?>
                <form method="post" style="display:inline;">
                  <?= Auth::csrfField() ?>
                  <input type="hidden" name="action" value="toggle">
                  <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                  <button type="submit" style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:.75rem;font-weight:600;background:<?= $u['active'] ? 'var(--gold-50)' : 'var(--gray-50)' ?>;color:<?= $u['active'] ? 'var(--gold-700)' : 'var(--gray-500)' ?>;">
                    <span style="width:6px;height:6px;border-radius:50%;background:currentColor;"></span>
                    <?= $u['active'] ? 'Activo' : 'Inactivo' ?>
                  </button>
                </form>
              <?php endif; ?>
            </td>
            <td style="color:var(--gray-500);font-size:.75rem;">
              <?= $u['last_login_at'] ? e(time_ago($u['last_login_at'])) : '<span style="color:var(--gray-300);">nunca</span>' ?>
            </td>
            <td class="actions">
              <a href="?edit=<?= (int)$u['id'] ?>" title="Editar"><i data-lucide="edit-3"></i></a>
              <?php if (!$isMe): ?>
                <form method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar usuario <?= e(addslashes($u['email'])) ?>? Esta acción no se puede deshacer.');">
                  <?= Auth::csrfField() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                  <button type="submit" title="Eliminar"><i data-lucide="trash-2"></i></button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Tip -->
  <div style="display:flex;gap:12px;padding:14px 16px;background:var(--gold-50);border-left:3px solid var(--gold-500);border-radius:6px;margin-top:18px;font-size:.8125rem;color:var(--gray-700);">
    <i data-lucide="shield-check" style="width:18px;height:18px;color:var(--gold-600);flex-shrink:0;margin-top:2px;"></i>
    <div>
      <strong>Buenas prácticas:</strong> usa un password fuerte (12+ caracteres), no compartas tu cuenta. Para invitar a alguien crea su propia cuenta. Los administradores tienen acceso total; los editores solo a contenido (productos, leads, slider).
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/_layout/footer.php'; ?>
