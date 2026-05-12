<?php
/**
 * Clase Settings — gestiona el key-value de site_settings
 * con cache en memoria (una sola consulta por request).
 */

class Settings
{
    private static ?array $cache = null;
    private static ?array $meta  = null;

    private static function load(): void
    {
        if (self::$cache !== null) return;
        $rows = Database::all('SELECT setting_key, setting_value, setting_group, setting_type, label, description, position FROM site_settings');
        self::$cache = [];
        self::$meta  = [];
        foreach ($rows as $r) {
            self::$cache[$r['setting_key']] = $r['setting_value'];
            self::$meta[$r['setting_key']]  = $r;
        }
    }

    /** Obtiene un valor; devuelve $default si no existe. */
    public static function get(string $key, $default = null)
    {
        self::load();
        return array_key_exists($key, self::$cache) ? self::$cache[$key] : $default;
    }

    /** Igual que get() pero escapa para HTML. */
    public static function e(string $key, string $default = ''): string
    {
        return htmlspecialchars((string) self::get($key, $default), ENT_QUOTES, 'UTF-8');
    }

    /** Igual que get() pero NO escapa (úsalo solo para HTML guardado a propósito). */
    public static function raw(string $key, string $default = ''): string
    {
        return (string) self::get($key, $default);
    }

    /** Set + persistir. */
    public static function set(string $key, $value): void
    {
        Database::exec(
            'INSERT INTO site_settings (setting_key, setting_value) VALUES (:k, :v)
             ON DUPLICATE KEY UPDATE setting_value = :v2',
            [':k' => $key, ':v' => $value, ':v2' => $value]
        );
        self::$cache[$key] = $value;
    }

    /** Devuelve todos los settings agrupados por setting_group. */
    public static function grouped(): array
    {
        self::load();
        $out = [];
        foreach (self::$meta as $key => $row) {
            $g = $row['setting_group'] ?: 'general';
            $out[$g][] = $row;
        }
        // Ordenar por position dentro de cada grupo
        foreach ($out as &$items) {
            usort($items, fn($a, $b) => ($a['position'] ?? 0) <=> ($b['position'] ?? 0));
        }
        return $out;
    }

    public static function all(): array
    {
        self::load();
        return self::$cache;
    }
}
