<?php
/**
 * Clase Upload — gestión segura de subida de archivos.
 */

class Upload
{
    public const ALLOWED_IMAGE = ['jpg','jpeg','png','svg','webp','gif','ico'];
    public const MAX_SIZE_MB   = 2;

    /**
     * Procesa un campo $_FILES y devuelve la URL pública del archivo guardado, o null si no se subió nada.
     *
     * @param string $field        Nombre del campo en $_FILES
     * @param string $subfolder    Subcarpeta dentro de /assets/uploads/ (ej: "logos", "slider")
     * @param array  $allowedExt   Extensiones permitidas (en minúscula, sin punto)
     * @return string|null         URL pública (relativa, ej: "assets/uploads/logos/abc.png") o null
     * @throws RuntimeException
     */
    public static function image(string $field, string $subfolder = 'general', array $allowedExt = self::ALLOWED_IMAGE): ?string
    {
        if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $f = $_FILES[$field];

        if ($f['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(self::errorMsg($f['error']));
        }

        if ($f['size'] > self::MAX_SIZE_MB * 1024 * 1024) {
            throw new RuntimeException('Archivo demasiado grande (máx ' . self::MAX_SIZE_MB . ' MB)');
        }

        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            throw new RuntimeException('Tipo de archivo no permitido. Acepta: ' . implode(', ', $allowedExt));
        }

        // Verificación adicional MIME para imágenes raster
        if (in_array($ext, ['jpg','jpeg','png','gif','webp'], true)) {
            $info = @getimagesize($f['tmp_name']);
            if (!$info) {
                throw new RuntimeException('El archivo no es una imagen válida.');
            }
        }

        // Carpeta de destino
        $destDir = APP_ROOT . '/assets/uploads/' . trim($subfolder, '/');
        if (!is_dir($destDir)) {
            if (!mkdir($destDir, 0755, true) && !is_dir($destDir)) {
                throw new RuntimeException('No se pudo crear la carpeta de destino.');
            }
        }

        // Nombre único, conservando una pista del nombre original sanitizado
        $safe = preg_replace('/[^a-z0-9_-]+/i', '-', pathinfo($f['name'], PATHINFO_FILENAME));
        $safe = trim(strtolower(substr($safe, 0, 40)), '-');
        $name = ($safe ?: 'file') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = $destDir . '/' . $name;

        if (!move_uploaded_file($f['tmp_name'], $target)) {
            throw new RuntimeException('No se pudo guardar el archivo.');
        }

        @chmod($target, 0644);

        // URL relativa al docroot (asumiendo que APP_ROOT es public_html)
        return 'assets/uploads/' . trim($subfolder, '/') . '/' . $name;
    }

    /** Borra un archivo previamente guardado, dada su URL relativa. */
    public static function deleteByUrl(?string $url): void
    {
        if (!$url) return;
        $path = APP_ROOT . '/' . ltrim($url, '/');
        if (is_file($path) && strpos(realpath($path) ?: '', APP_ROOT . '/assets/uploads/') === 0) {
            @unlink($path);
        }
    }

    private static function errorMsg(int $code): string
    {
        return [
            UPLOAD_ERR_INI_SIZE   => 'El archivo excede el tamaño máximo del servidor.',
            UPLOAD_ERR_FORM_SIZE  => 'El archivo excede el tamaño máximo del formulario.',
            UPLOAD_ERR_PARTIAL    => 'La subida fue parcial. Intenta de nuevo.',
            UPLOAD_ERR_NO_FILE    => 'No se subió ningún archivo.',
            UPLOAD_ERR_NO_TMP_DIR => 'Falta carpeta temporal en el servidor.',
            UPLOAD_ERR_CANT_WRITE => 'Error al escribir el archivo.',
            UPLOAD_ERR_EXTENSION  => 'Una extensión PHP detuvo la subida.',
        ][$code] ?? ('Error desconocido (' . $code . ')');
    }
}
