<?php
/**
 * Clase Database — wrapper PDO singleton
 */

class Database
{
    private static ?PDO $pdo = null;

    public static function init(array $cfg): void
    {
        if (self::$pdo instanceof PDO) {
            return;
        }
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $cfg['host'], $cfg['name'], $cfg['charset'] ?? 'utf8mb4'
        );
        $opts = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            self::$pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], $opts);
        } catch (PDOException $e) {
            // No exponer credenciales en producción
            http_response_code(500);
            if (defined('APP_DEBUG') && APP_DEBUG) {
                die('DB error: ' . $e->getMessage());
            }
            die('No fue posible conectar a la base de datos.');
        }
    }

    public static function pdo(): PDO
    {
        if (!self::$pdo) {
            throw new RuntimeException('Database no inicializada. Llama Database::init() primero.');
        }
        return self::$pdo;
    }

    /** Atajo SELECT que devuelve todas las filas. */
    public static function all(string $sql, array $params = []): array
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Atajo SELECT que devuelve una fila o null. */
    public static function one(string $sql, array $params = []): ?array
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Atajo SELECT que devuelve una sola columna. */
    public static function value(string $sql, array $params = [])
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        $val = $stmt->fetchColumn();
        return $val === false ? null : $val;
    }

    /** Ejecuta INSERT/UPDATE/DELETE. Retorna filas afectadas. */
    public static function exec(string $sql, array $params = []): int
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /** INSERT y devuelve el ID generado. */
    public static function insert(string $sql, array $params = []): int
    {
        self::exec($sql, $params);
        return (int) self::pdo()->lastInsertId();
    }
}
