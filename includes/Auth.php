<?php
/**
 * Clase Auth — login, logout, sesiones, CSRF
 */

class Auth
{
    /** Inicia la sesión con cookies seguras. */
    public static function startSession(array $secCfg): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) return;
        session_name($secCfg['session_name'] ?? 'mohrroce_sess');
        session_set_cookie_params([
            'lifetime' => $secCfg['session_lifetime'] ?? 7200,
            'path'     => '/',
            'secure'   => (bool)($secCfg['cookie_secure'] ?? false),
            'httponly' => true,
            'samesite' => $secCfg['cookie_samesite'] ?? 'Lax',
        ]);
        session_start();
    }

    public static function attempt(string $email, string $password): bool
    {
        $user = Database::one(
            'SELECT * FROM admin_users WHERE email = :email AND active = 1 LIMIT 1',
            [':email' => $email]
        );
        if (!$user) return false;
        if (!password_verify($password, $user['password_hash'])) return false;

        // Regenerar ID de sesión para evitar fixation
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'    => (int) $user['id'],
            'email' => $user['email'],
            'name'  => $user['name'],
            'role'  => $user['role'],
        ];

        Database::exec('UPDATE admin_users SET last_login_at = NOW() WHERE id = :id', [':id' => $user['id']]);
        self::log('login', 'admin_user', (int)$user['id'], 'Login exitoso');
        return true;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function logout(): void
    {
        if (self::check()) {
            self::log('logout', 'admin_user', (int)$_SESSION['user']['id'], 'Logout');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    /** Redirige al login si no hay sesión. */
    public static function require(string $loginUrl = 'login.php'): void
    {
        if (!self::check()) {
            header('Location: ' . $loginUrl);
            exit;
        }
    }

    // ---------------- CSRF ----------------
    public static function csrfToken(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(self::csrfToken(), ENT_QUOTES) . '">';
    }

    public static function csrfCheck(): bool
    {
        $tok = $_POST['_csrf'] ?? '';
        return is_string($tok) && hash_equals($_SESSION['_csrf'] ?? '', $tok);
    }

    public static function csrfRequire(): void
    {
        if (!self::csrfCheck()) {
            http_response_code(419);
            die('Sesión expirada o token inválido. Recarga la página e intenta de nuevo.');
        }
    }

    // ---------------- LOG ----------------
    public static function log(string $action, ?string $targetType = null, ?int $targetId = null, ?string $details = null): void
    {
        try {
            Database::exec(
                'INSERT INTO activity_log (user_id, action, target_type, target_id, details, ip_address)
                 VALUES (:uid, :a, :tt, :ti, :d, :ip)',
                [
                    ':uid' => $_SESSION['user']['id'] ?? null,
                    ':a'   => $action,
                    ':tt'  => $targetType,
                    ':ti'  => $targetId,
                    ':d'   => $details,
                    ':ip'  => $_SERVER['REMOTE_ADDR'] ?? null,
                ]
            );
        } catch (Throwable $e) {
            // log silencioso
        }
    }
}
