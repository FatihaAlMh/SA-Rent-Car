<?php
/**
 * SA Rent Car — Secure Database-Backed Media Storage & Upload Hardening
 * ------------------------------------------------------------------
 * Stores vehicle photos inside MySQL (`vehicule_media` LONGBLOB) instead of
 * open public upload folders, validates real MIME/magic bytes, and provides
 * strict upload sanitization for all document/image upload endpoints.
 */

if (!defined('GP_MEDIA_LOADED')) {
    define('GP_MEDIA_LOADED', true);

    function gp_ensure_vehicle_media_schema(PDO $conn): void
    {
        static $ensured = false;
        if ($ensured) {
            return;
        }
        $ensured = true;
        try {
            $conn->exec("
                CREATE TABLE IF NOT EXISTS `vehicule_media` (
                    `id` INT AUTO_INCREMENT PRIMARY KEY,
                    `tenant_id` INT NOT NULL DEFAULT 1,
                    `vehicule_id` INT NOT NULL,
                    `mime_type` VARCHAR(60) NOT NULL DEFAULT 'image/jpeg',
                    `sha256` CHAR(64) NOT NULL,
                    `size_bytes` INT NOT NULL,
                    `image_data` LONGBLOB NOT NULL,
                    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY `uq_vm_vehicule` (`vehicule_id`),
                    INDEX `idx_vm_tenant` (`tenant_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        } catch (Throwable $e) {
            // Non-fatal if user lacks CREATE privilege on already-provisioned DB
        }
    }

    /**
     * Strictly validate an uploaded image (real magic bytes + getimagesize + size cap).
     * Returns ['ok' => true, 'mime' => ..., 'ext' => ..., 'bytes' => ..., 'sha256' => ...] or ['ok' => false, 'error' => ...].
     */
    function gp_media_validate_image(string $tmpPath, int $maxBytes = 5242880): array
    {
        if (!is_file($tmpPath) || !is_readable($tmpPath)) {
            return ['ok' => false, 'error' => 'Fichier image introuvable ou illisible.'];
        }
        $size = filesize($tmpPath);
        if ($size === false || $size <= 0 || $size > $maxBytes) {
            return ['ok' => false, 'error' => 'Taille d\'image invalide (max 5 Mo).'];
        }
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = (string)$finfo->file($tmpPath);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($allowed[$mime])) {
            return ['ok' => false, 'error' => 'Format non autorisé. Utilisez uniquement JPG, PNG ou WebP.'];
        }
        $info = @getimagesize($tmpPath);
        if ($info === false || empty($info[0]) || empty($info[1])) {
            return ['ok' => false, 'error' => 'Contenu d\'image corrompu ou invalide.'];
        }
        $bytes = @file_get_contents($tmpPath);
        if ($bytes === false || strlen($bytes) === 0) {
            return ['ok' => false, 'error' => 'Impossible de lire les données image.'];
        }
        return [
            'ok'     => true,
            'mime'   => $mime,
            'ext'    => $allowed[$mime],
            'bytes'  => $bytes,
            'size'   => strlen($bytes),
            'sha256' => hash('sha256', $bytes),
        ];
    }

    /**
     * Strictly validate a general uploaded document (JPG, PNG, WebP, PDF) for private client/accident/infraction docs.
     * Prevents PHP shells, SVG/HTML XSS, and path traversal.
     */
    function gp_media_validate_document(string $tmpPath, int $maxBytes = 10485760): array
    {
        if (!is_file($tmpPath) || !is_readable($tmpPath)) {
            return ['ok' => false, 'error' => 'Fichier introuvable.'];
        }
        $size = filesize($tmpPath);
        if ($size === false || $size <= 0 || $size > $maxBytes) {
            return ['ok' => false, 'error' => 'Taille de fichier invalide (max 10 Mo).'];
        }
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = (string)$finfo->file($tmpPath);
        $allowed = [
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
            'image/webp'      => 'webp',
            'application/pdf' => 'pdf',
        ];
        if (!isset($allowed[$mime])) {
            return ['ok' => false, 'error' => 'Type de fichier refusé (JPG, PNG, WebP ou PDF uniquement).'];
        }
        if (str_starts_with($mime, 'image/') && @getimagesize($tmpPath) === false) {
            return ['ok' => false, 'error' => 'Image invalide.'];
        }
        $safeName = 'doc_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        return ['ok' => true, 'mime' => $mime, 'ext' => $allowed[$mime], 'safe_name' => $safeName];
    }

    /**
     * Save or replace a vehicle's photo directly in MySQL (`vehicule_media`).
     */
    function gp_save_vehicle_photo_db(PDO $conn, int $tenantId, int $vehiculeId, string $tmpPath): array
    {
        gp_ensure_vehicle_media_schema($conn);
        $v = gp_media_validate_image($tmpPath);
        if (!$v['ok']) {
            return $v;
        }
        $st = $conn->prepare("
            INSERT INTO `vehicule_media` (tenant_id, vehicule_id, mime_type, sha256, size_bytes, image_data)
            VALUES (?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                tenant_id = VALUES(tenant_id),
                mime_type = VALUES(mime_type),
                sha256 = VALUES(sha256),
                size_bytes = VALUES(size_bytes),
                image_data = VALUES(image_data)
        ");
        $st->execute([$tenantId, $vehiculeId, $v['mime'], $v['sha256'], $v['size'], $v['bytes']]);

        // Stamp marker in vehicule.image so legacy queries know a DB photo exists
        $marker = 'db:' . substr($v['sha256'], 0, 12) . '.' . $v['ext'];
        $conn->prepare('UPDATE `vehicule` SET `image` = ? WHERE `id` = ?')->execute([$marker, $vehiculeId]);

        return ['ok' => true, 'marker' => $marker, 'sha256' => $v['sha256'], 'mime' => $v['mime']];
    }

    /**
     * Canonical secure URL for rendering any vehicle's photo.
     */
    function gp_vehicle_photo_url(int $vehiculeId, string $imageField = ''): string
    {
        $v = $imageField !== '' ? ('&v=' . rawurlencode(substr(md5($imageField), 0, 8))) : '';
        return '/api/vehicle_photo.php?id=' . $vehiculeId . $v;
    }
}
