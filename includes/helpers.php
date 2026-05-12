<?php
/** Helpers globales — Eiso Sport */

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function setting(string $key, $default = null) { return Settings::get($key, $default); }
function setting_e(string $key, string $default = ''): string { return Settings::e($key, $default); }
function setting_raw(string $key, string $default = ''): string { return Settings::raw($key, $default); }

function redirect(string $url): void { header('Location: ' . $url); exit; }

function asset_url(?string $path, bool $bust = true): string {
    if (!$path) return '';
    $path = trim($path);
    if (preg_match('#^https?://#i', $path)) return $path;
    if (preg_match('#^//#', $path)) return $path;
    $rel = ltrim($path, '/');
    $url = '/' . $rel;
    if ($bust && defined('APP_ROOT')) {
        $disk = APP_ROOT . '/' . $rel;
        if (is_file($disk)) $url .= '?v=' . filemtime($disk);
    }
    return $url;
}

function base_url(string $path = ''): string {
    $base = rtrim(setting('site_url', ''), '/');
    if (!$base) {
        $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $base  = $proto . '://' . $host;
    }
    return $base . '/' . ltrim($path, '/');
}

function whatsapp_link(?string $message = null): string {
    $num = preg_replace('/\D+/', '', (string) setting('whatsapp_number', ''));
    if (!$num) return '#';
    $link = 'https://wa.me/' . $num;
    if ($message) $link .= '?text=' . urlencode($message);
    return $link;
}

function input(string $key, $default = null) {
    $v = $_POST[$key] ?? $_GET[$key] ?? $default;
    if (is_string($v)) $v = trim($v);
    return $v;
}

function flash_set(string $key, string $message): void { $_SESSION['_flash'][$key] = $message; }
function flash_get(string $key): ?string {
    if (!isset($_SESSION['_flash'][$key])) return null;
    $msg = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $msg;
}

function format_date(?string $datetime, bool $withTime = true): string {
    if (!$datetime) return '—';
    $t = strtotime($datetime);
    if (!$t) return '—';
    return date($withTime ? 'd/m/Y H:i' : 'd/m/Y', $t);
}

function time_ago(?string $datetime): string {
    if (!$datetime) return '—';
    $diff = time() - strtotime($datetime);
    if ($diff < 60)      return 'hace ' . $diff . 's';
    if ($diff < 3600)    return 'hace ' . floor($diff/60) . ' min';
    if ($diff < 86400)   return 'hace ' . floor($diff/3600) . ' h';
    if ($diff < 2592000) return 'hace ' . floor($diff/86400) . ' días';
    return format_date($datetime, false);
}

function json_response($data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function lead_status_meta(string $status): array {
    return [
        'new'       => ['label' => 'Nuevo',      'color' => '#92400E', 'bg' => '#FEF3C7'],
        'contacted' => ['label' => 'Contactado', 'color' => '#0EA5E9', 'bg' => '#E0F2FE'],
        'quoted'    => ['label' => 'Cotizado',   'color' => '#7C3AED', 'bg' => '#EDE9FE'],
        'closed'    => ['label' => 'Cerrado',    'color' => '#16A34A', 'bg' => '#DCFCE7'],
        'lost'      => ['label' => 'Perdido',    'color' => '#DC2626', 'bg' => '#FEE2E2'],
    ][$status] ?? ['label' => $status, 'color' => '#6B7280', 'bg' => '#F5F5F5'];
}

/** Etiquetas del quiz — específicas de gym/fitness */
function quiz_labels_defaults(): array {
    return [
        'category' => [
            'bancas'           => 'Bancas',
            'bancas-imp'       => 'Bancas importadas',
            'racks'            => 'Racks',
            'poleas'           => 'Poleas',
            'jaulas'           => 'Jaulas',
            'mini-gyms'        => 'Mini gyms',
            'corredoras'       => 'Corredoras',
            'bicicletas'       => 'Bicicletas',
            'elipticas'        => 'Elípticas',
            'sets-pesas'       => 'Sets de pesas',
            'combos'           => 'Combos rack + saco',
            'box-mma'          => 'Box / MMA',
            'steps'            => 'Steps / Trampolines',
            'rollers'          => 'Roller AB',
            'calistenia'       => 'Calistenia',
            'yoga'             => 'Yoga / Pilates',
            'bandas'           => 'Bandas / Ligas',
            'accesorios'       => 'Accesorios',
            'barras'           => 'Barras',
            'discos'           => 'Discos / Mancuernas',
            'maletines'        => 'Maletines',
            'sogas'            => 'Sogas / TRX',
            'agilidad'         => 'Agilidad',
            'accesorios-polea' => 'Accesorios polea',
        ],
        'objetivo' => [
            'muscle'       => 'Ganar masa muscular',
            'weight-loss'  => 'Bajar de peso / quemar grasa',
            'strength'     => 'Aumentar fuerza máxima',
            'rehab'        => 'Rehabilitación / movilidad',
            'active'       => 'Mantenerme activo',
            'performance'  => 'Rendimiento deportivo',
        ],
        'experiencia' => [
            'principiante' => 'Principiante (recién empiezo)',
            'intermedio'   => 'Intermedio (entreno hace 6+ meses)',
            'avanzado'     => 'Avanzado (entreno hace años)',
        ],
        'frecuencia' => [
            '1-2'  => '1-2 veces por semana',
            '3-4'  => '3-4 veces por semana',
            '5+'   => '5 o más veces por semana',
            'diario' => 'Todos los días',
        ],
        'espacio' => [
            'small'  => 'Pequeño (rincón / 5 m²)',
            'medium' => 'Mediano (cuarto / 10-15 m²)',
            'large'  => 'Grande (cochera / 20+ m²)',
            'xl'     => 'Muy grande (sala completa / 40+ m²)',
        ],
        'presupuesto' => [
            'low'      => 'Hasta S/ 200',
            'mid'      => 'S/ 200 - 600',
            'high'     => 'S/ 600 - 1,500',
            'premium'  => 'S/ 1,500 - 3,000',
            'xl'       => 'Más de S/ 3,000',
            'unsure'   => 'A definir según opciones',
        ],
        'urgencia' => [
            'pronto'       => 'Lo más pronto posible',
            '1-2sem'       => '1-2 semanas',
            '1mes'         => 'Dentro de 1 mes',
            'planificando' => 'Planificando',
        ],
        'tipoNegocio' => [
            'gym'        => 'Gimnasio comercial',
            'hotel'      => 'Hotel / hospedaje',
            'condominio' => 'Condominio / edificio',
            'club'       => 'Club deportivo',
            'oficina'    => 'Oficina / coworking',
            'educativo'  => 'Centro educativo',
            'otro'       => 'Otro',
        ],
        'tamanoB2B' => [
            'small'  => 'Hasta 30 m²',
            'medium' => '30-100 m²',
            'large'  => '100-300 m²',
            'xl'     => 'Más de 300 m²',
        ],
        'cantidad' => [
            'small'  => '1-5 piezas',
            'medium' => '6-20 piezas',
            'large'  => '21-50 piezas',
            'xl'     => 'Más de 50 piezas',
        ],
        'etapa' => [
            'planning'    => 'Planificando',
            'design'      => 'Diseño / planos',
            'construction'=> 'Construcción / remodelación',
            'ready'       => 'Listo para equipar',
            'renovating'  => 'Renovando equipamiento existente',
        ],
    ];
}

function quiz_labels(): array {
    static $cache = null;
    if ($cache !== null) return $cache;

    $defaults = quiz_labels_defaults();
    $overridesRaw = setting('quiz_labels_overrides', '');
    if (!$overridesRaw) {
        $cache = $defaults;
        return $cache;
    }
    $overrides = json_decode((string)$overridesRaw, true);
    if (!is_array($overrides)) {
        $cache = $defaults;
        return $cache;
    }
    foreach ($defaults as $group => $items) {
        if (isset($overrides[$group]) && is_array($overrides[$group])) {
            foreach ($items as $k => $v) {
                if (isset($overrides[$group][$k]) && is_string($overrides[$group][$k]) && $overrides[$group][$k] !== '') {
                    $defaults[$group][$k] = $overrides[$group][$k];
                }
            }
        }
    }
    $cache = $defaults;
    return $cache;
}

/** Mapeos para matching coherente del quiz */
function size_rank(string $size): int { return ['small'=>1,'medium'=>2,'large'=>3,'xl'=>4][$size] ?? 2; }
function user_espacio_to_max_size(string $espacio): int { return ['small'=>1,'medium'=>2,'large'=>3,'xl'=>4][$espacio] ?? 4; }
function user_presupuesto_to_max_price(string $presupuesto): int { return ['low'=>1,'mid'=>2,'high'=>3,'premium'=>4,'xl'=>5,'unsure'=>5][$presupuesto] ?? 5; }

/** Carga producto con relaciones (goals, business_types, gallery) */
function product_with_relations(int $id): ?array {
    $p = Database::one('SELECT * FROM products WHERE id = :id', [':id' => $id]);
    if (!$p) return null;
    $p['goals']          = array_column(Database::all('SELECT goal FROM product_goals WHERE product_id = :id', [':id' => $id]), 'goal');
    $p['business_types'] = array_column(Database::all('SELECT business_type FROM product_business_types WHERE product_id = :id', [':id' => $id]), 'business_type');
    $p['gallery']        = Database::all('SELECT * FROM product_images WHERE product_id = :id ORDER BY position ASC', [':id' => $id]);
    return $p;
}

/** Formato peruano de soles */
function pen(?float $amount): string {
    if ($amount === null) return '—';
    return 'S/ ' . number_format($amount, 2);
}
