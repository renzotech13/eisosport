<?php
/**
 * Endpoint POST /api/lead.php — recibe leads del quiz de Eiso Sport.
 * Espera JSON con los campos del quiz B2C o B2B.
 */
require __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'method_not_allowed'], 405);
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    json_response(['error' => 'invalid_json'], 400);
}

// Path B2C / B2B
$path = strtolower((string)($data['path'] ?? 'b2c'));
if (!in_array($path, ['b2c', 'b2b'], true)) $path = 'b2c';

// Campos comunes obligatorios
$nombre   = trim((string)($data['nombre'] ?? ''));
$email    = trim((string)($data['email'] ?? ''));
if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['error' => 'invalid_basic_fields', 'msg' => 'Nombre y email válidos son obligatorios.'], 422);
}

$telefono = trim((string)($data['telefono'] ?? '')) ?: null;
$distrito = trim((string)($data['distrito'] ?? '')) ?: null;
$mensaje  = trim((string)($data['mensaje'] ?? '')) ?: null;
$cargo    = trim((string)($data['cargo'] ?? '')) ?: null;
$empresa  = trim((string)($data['empresa'] ?? '')) ?: null;

$LABELS = quiz_labels();

// Helper: validar valor contra grupo de labels
$validate = function ($value, $groupKey) use ($LABELS) {
    if ($value === null || $value === '') return null;
    $v = strtolower((string)$value);
    $valid = isset($LABELS[$groupKey]) ? array_keys($LABELS[$groupKey]) : [];
    return in_array($v, $valid, true) ? $v : null;
};

// Campos B2C
$objetivo    = $validate($data['objetivo']    ?? null, 'objetivo');
$experiencia = $validate($data['experiencia'] ?? null, 'experiencia');
$frecuencia  = $validate($data['frecuencia']  ?? null, 'frecuencia');
$espacio     = $validate($data['espacio']     ?? null, 'espacio');
$presupuesto = $validate($data['presupuesto'] ?? null, 'presupuesto');
$urgencia    = $validate($data['urgencia']    ?? null, 'urgencia');

// Campos B2B
$tipoNegocio   = $validate($data['tipoNegocio']   ?? $data['tipo_negocio']   ?? null, 'tipoNegocio');
$tamanoNegocio = $validate($data['tamanoNegocio'] ?? $data['tamano_negocio'] ?? null, 'tamanoB2B');
$cantidad      = $validate($data['cantidad']      ?? null, 'cantidad');
$etapa         = $validate($data['etapa']         ?? null, 'etapa');

$producto = trim((string)($data['producto_interesado'] ?? $data['producto'] ?? '')) ?: null;

// UTM
$utmSource   = trim((string)($data['utm_source']   ?? '')) ?: null;
$utmMedium   = trim((string)($data['utm_medium']   ?? '')) ?: null;
$utmCampaign = trim((string)($data['utm_campaign'] ?? '')) ?: null;

// Insertar
try {
    Database::exec(
        'INSERT INTO leads (
            path, nombre, cargo, empresa, email, telefono, distrito, mensaje,
            objetivo, experiencia, frecuencia, espacio, presupuesto, urgencia,
            tipo_negocio, tamano_negocio, cantidad, etapa,
            producto_interesado,
            ip_address, user_agent, referer, utm_source, utm_medium, utm_campaign
        ) VALUES (
            :path, :nombre, :cargo, :empresa, :email, :telefono, :distrito, :mensaje,
            :objetivo, :experiencia, :frecuencia, :espacio, :presupuesto, :urgencia,
            :tipo_negocio, :tamano_negocio, :cantidad, :etapa,
            :producto,
            :ip, :ua, :ref, :utm_source, :utm_medium, :utm_campaign
        )',
        [
            ':path'           => $path,
            ':nombre'         => $nombre,
            ':cargo'          => $cargo,
            ':empresa'        => $empresa,
            ':email'          => $email,
            ':telefono'       => $telefono,
            ':distrito'       => $distrito,
            ':mensaje'        => $mensaje,
            ':objetivo'       => $objetivo,
            ':experiencia'    => $experiencia,
            ':frecuencia'     => $frecuencia,
            ':espacio'        => $espacio,
            ':presupuesto'    => $presupuesto,
            ':urgencia'       => $urgencia,
            ':tipo_negocio'   => $tipoNegocio,
            ':tamano_negocio' => $tamanoNegocio,
            ':cantidad'       => $cantidad,
            ':etapa'          => $etapa,
            ':producto'       => $producto,
            ':ip'             => $_SERVER['REMOTE_ADDR'] ?? null,
            ':ua'             => substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500) ?: null,
            ':ref'            => substr((string)($_SERVER['HTTP_REFERER'] ?? ''), 0, 500) ?: null,
            ':utm_source'     => $utmSource,
            ':utm_medium'     => $utmMedium,
            ':utm_campaign'   => $utmCampaign,
        ]
    );

    $newId = (int) Database::pdo()->lastInsertId();
    json_response(['ok' => true, 'id' => $newId]);
} catch (Throwable $e) {
    json_response(['error' => 'db_error', 'msg' => APP_DEBUG ? $e->getMessage() : 'Error guardando el lead.'], 500);
}
