<?php

$rootDir = dirname(__DIR__);

require_once $rootDir . '/config/Database.php';
require_once $rootDir . '/app/Core.php';

require_once $rootDir . '/app/Models/BaseModel.php';
require_once $rootDir . '/app/Models/AuthModel.php';
require_once $rootDir . '/app/Models/MuridModel.php';
require_once $rootDir . '/app/Models/KehadiranModel.php';
require_once $rootDir . '/app/Models/JurnalModel.php';
require_once $rootDir . '/app/Models/PembayaranModel.php';

require_once $rootDir . '/app/Controllers/BaseController.php';
require_once $rootDir . '/app/Controllers/AuthController.php';
require_once $rootDir . '/app/Controllers/AdminController.php';
require_once $rootDir . '/app/Controllers/OrtuController.php';

Auth::mulaiSesi();

if (PHP_SAPI !== 'cli') {
    set_exception_handler(function (Throwable $e): void {
        ViewHelper::logError($e);
        if (!headers_sent()) {
            http_response_code(500);
        }
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Terjadi Kesalahan</title></head><body>';
        echo '<h3>Terjadi Kesalahan Sistem</h3>';
        echo '<p>Permintaan Anda tidak dapat diproses saat ini. Silakan coba beberapa saat lagi.</p>';
        echo '</body></html>';
    });
}
